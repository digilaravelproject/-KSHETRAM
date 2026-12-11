#!/usr/bin/env python3
"""
Browser test harness (Playwright/Chromium).  Works against ANY running server (real PHP/XAMPP or the
simulator in sim_server.py) and can also replay the ORIGINAL static export for before/after comparison.

  python3 tools/browser_test.py --url http://localhost:8099/kshetram-realty --out /tmp/shots
  python3 tools/browser_test.py --original-export /path/to/kshetram --original-mode ref --out /tmp/ref
Modes for the original export (served through request interception, no network needed):
  asis : untouched HTML - reproduces what the broken copy does (config points to http://localhost/kshetram/)
  ref  : same HTML but with Elementor's config URLs pointed at the original host => visual reference
"""
import argparse, json, os, re, sys, time
from urllib.parse import urlparse, urljoin
from playwright.sync_api import sync_playwright

WIDTHS = [(1920, 1080), (1440, 900), (768, 1024), (390, 844), (375, 667)]
PAGES = [('index.php', ''), ('about.php', 'about-us/'), ('channel-partners.php', 'channel-partner/'), ('services.php', 'our-services/'),
         ('how-we-work.php', 'how-we-work/'), ('packages.php', 'packages/'), ('contact.php', 'contact-us/')]
OLDHOST = 'https://placid-orchid-lapwing-40.hostingersite.com'

def install_original_routes(ctx, export, mode):
    def handler(route):
        u = urlparse(route.request.url)
        if u.hostname == 'localhost' and u.path.startswith('/kshetram/'):
            return route.abort('connectionrefused')           # nothing listens there
        path = u.path
        fp = os.path.join(export, path.lstrip('/'))
        if path.endswith('/') or path == '':
            fp = os.path.join(export, path.lstrip('/'), 'index.html')
        if not os.path.isfile(fp):
            return route.fulfill(status=404, body='missing in export')
        body = open(fp, 'rb').read()
        ct = {'.html': 'text/html', '.css': 'text/css', '.js': 'application/javascript', '.png': 'image/png', '.svg': 'image/svg+xml',
              '.woff2': 'font/woff2', '.json': 'application/json'}.get(os.path.splitext(fp)[1], 'application/octet-stream')
        if fp.endswith('.html') and mode == 'ref':
            body = body.replace(b'http:\\/\\/localhost\\/kshetram\\/', OLDHOST.replace('/', '\\/').encode() + b'\\/')
        route.fulfill(status=200, body=body, content_type=ct)
    ctx.route(OLDHOST + '/**', handler)
    ctx.route('http://localhost/kshetram/**', handler)

JS_METRICS = """() => {
  const q = s => Array.from(document.querySelectorAll(s));
  const vis = el => { const r = el.getBoundingClientRect(), cs = getComputedStyle(el);
      return r.width > 0 && r.height > 0 && cs.visibility !== 'hidden' && cs.display !== 'none'; };
  const inv = q('.elementor-invisible').filter(el => el.getClientRects().length > 0 && !el.closest('.elementor-sticky__spacer'));  // rendered ones only; display:none responsive variants and the visibility:hidden sticky spacer clone can never be revealed
  const imgs = q('img').filter(i => i.complete && i.naturalWidth === 0 && i.getAttribute('src'));
  const sections = q('.elementor-location-header ~ * .e-parent, .site-content .e-parent, main .e-parent').filter(el => el.closest('header,footer') === null);
  const blank = sections.filter(el => { const r = el.getBoundingClientRect(); if (r.height < 40) return false;
      const t = el.innerText.trim(); const hasImg = el.querySelector('img,svg,iframe'); 
      const hid = Array.from(el.querySelectorAll('*')).filter(x => parseFloat(getComputedStyle(x).opacity) === 0 && x.children.length === 0 && (x.innerText||'').trim()).length;
      return (!t && !hasImg) || (t && hid > 0 && hid >= el.querySelectorAll('*').length / 2); }).map(e => e.dataset.id);
  const links = q('a[href]').map(a => a.getAttribute('href')).filter(h => h && !h.startsWith('mailto:') && !h.startsWith('tel:') && !h.startsWith('javascript:'));
  return { invisibleLeft: inv.length, invisibleIds: inv.slice(0, 5).map(e => e.dataset.id),
           overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
           brokenImgs: imgs.map(i => i.currentSrc || i.src).slice(0, 8), blankSections: blank,
           stickyActive: q('.elementor-sticky--active').length, stickyEls: q('.elementor-sticky').length,
           links, elementorInit: !!(window.elementorFrontend && elementorFrontend.isInitialized && elementorFrontend.isInitialized && elementorFrontend.isInitialized()),
           title: document.title };
}"""

def run_page(ctx, url, out_png, w, h, is_mobile_menu):
    page = ctx.new_page(); page.set_viewport_size({'width': w, 'height': h})
    errs, failed = [], []
    page.on('console', lambda m: errs.append(m.text[:200]) if m.type == 'error' else None)
    page.on('pageerror', lambda e: errs.append('PAGEERROR ' + str(e)[:200]))
    page.on('requestfailed', lambda r: failed.append(r.url[:140]))
    page.on('response', lambda r: failed.append('%d %s' % (r.status, r.url[:140])) if r.status >= 400 else None)
    page.goto(url, wait_until='load'); page.wait_for_timeout(1200)
    total = page.evaluate('document.documentElement.scrollHeight')
    y = 0
    while y < total:                         # scroll slowly so IntersectionObserver based reveals fire
        y += 350; page.evaluate('window.scrollTo(0,%d)' % y); page.wait_for_timeout(110)
        total = page.evaluate('document.documentElement.scrollHeight')
    page.wait_for_timeout(1400)
    m_bottom = page.evaluate(JS_METRICS)     # sticky state at the bottom of the page
    page.evaluate('window.scrollTo(0,0)'); page.wait_for_timeout(500)
    res = page.evaluate(JS_METRICS); res['stickyActiveWhenScrolled'] = m_bottom['stickyActive']
    # keep the mid-scroll sticky check explicit
    page.evaluate('window.scrollTo(0,700)'); page.wait_for_timeout(600)
    res['stickyActiveAt700'] = page.evaluate("document.querySelectorAll('.elementor-sticky--active').length")
    res['headerFixedAt700'] = page.evaluate("(() => { const e=[...document.querySelectorAll('.elementor-location-header .elementor-sticky')].filter(x=>x.getBoundingClientRect().height>0)[0]; return e ? getComputedStyle(e).position : null })()")
    res['invisibleLeft'] = m_bottom['invisibleLeft']; res['invisibleIds'] = m_bottom['invisibleIds']
    res['brokenImgs'] = m_bottom['brokenImgs']; res['blankSections'] = m_bottom['blankSections']
    page.evaluate('window.scrollTo(0,0)'); page.wait_for_timeout(500)
    if is_mobile_menu:
        tog = page.locator('.elementor-location-header .elementor-menu-toggle:visible').first
        try:
            tog.click(timeout=3000); page.wait_for_timeout(600)
            res['mobileMenuOpen'] = page.evaluate("(() => { const t=[...document.querySelectorAll('.elementor-location-header .elementor-menu-toggle')].find(x=>x.getBoundingClientRect().width>0); const d=t && t.closest('.elementor-widget').querySelector('.elementor-nav-menu--dropdown'); return !!(t && t.getAttribute('aria-expanded')==='true' && d && d.getBoundingClientRect().height>20); })()")
            page.screenshot(path=out_png.replace('.png', '-menu.png'))
            tog.click(timeout=3000); page.wait_for_timeout(300)
        except Exception as ex:
            res['mobileMenuOpen'] = 'ERROR ' + str(ex)[:80]
    page.evaluate('window.scrollTo(0,0)'); page.wait_for_timeout(300)
    page.screenshot(path=out_png, full_page=True)
    res['consoleErrors'] = errs; res['failedRequests'] = failed
    page.close(); return res

def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--url'); ap.add_argument('--original-export'); ap.add_argument('--original-mode', default='ref')
    ap.add_argument('--out', required=True); ap.add_argument('--pages'); ap.add_argument('--widths')
    a = ap.parse_args(); os.makedirs(a.out, exist_ok=True)
    widths = WIDTHS if not a.widths else [x for x in WIDTHS if str(x[0]) in a.widths.split(',')]
    pages = PAGES if not a.pages else [p for p in PAGES if p[0] in a.pages.split(',')]
    report = {}
    with sync_playwright() as pw:
        br = pw.chromium.launch()
        for w, h in widths:
            ctx = br.new_context(viewport={'width': w, 'height': h}, device_scale_factor=1, is_mobile=False)
            # Google Fonts are unreachable in an offline sandbox: block them in every mode so the comparison is fair
            ctx.route(re.compile(r'https://fonts\.(googleapis|gstatic)\.com/.*'), lambda r: r.abort('internetdisconnected'))
            if a.original_export: install_original_routes(ctx, a.original_export, a.original_mode)
            for php, orig in pages:
                url = (OLDHOST + '/' + orig) if a.original_export else a.url.rstrip('/') + '/' + php
                png = os.path.join(a.out, '%s-%d.png' % (php[:-4], w))
                try: r = run_page(ctx, url, png, w, h, w <= 921)
                except Exception as ex: r = {'fatal': str(ex)[:300]}
                report['%s@%d' % (php, w)] = r
                print('%-24s %5d  invis=%s ovf=%s imgs=%s sticky@700=%s blank=%s err=%d fail=%d menu=%s' % (php, w,
                      r.get('invisibleLeft'), r.get('overflow'), len(r.get('brokenImgs', [])), r.get('stickyActiveAt700'), len(r.get('blankSections', [])),
                      len(r.get('consoleErrors', [])), len(r.get('failedRequests', [])), r.get('mobileMenuOpen', '-'))); sys.stdout.flush()
            ctx.close()
        br.close()
    json.dump(report, open(os.path.join(a.out, 'report.json'), 'w'), indent=1)
if __name__ == '__main__':
    main()
