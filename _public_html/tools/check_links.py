#!/usr/bin/env python3
"""Crawl every page, then check each same-site link, image, script, stylesheet, srcset entry and CSS url()
returns HTTP 200 and that every #fragment points at an existing id.  Works against real PHP or the simulator.
usage: python3 tools/check_links.py http://localhost/kshetram-realty"""
import re, sys, urllib.request, urllib.error
from urllib.parse import urljoin, urlparse, unquote
base = sys.argv[1].rstrip('/') + '/'
PAGES = ['', 'index.php', 'about.php', 'channel-partners.php', 'projects.php', 'services.php', 'how-we-work.php', 'packages.php', 'contact.php']
host = urlparse(base).netloc
cache = {}
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k): return None
opener = urllib.request.build_opener(NoRedirect)
def get(u):
    if u in cache: return cache[u]
    try:
        r = opener.open(urllib.request.Request(u, headers={'User-Agent': 'linkcheck'}), timeout=20); res = (r.status, r.read(), r.headers.get('Content-Type', ''), None)
    except urllib.error.HTTPError as e:
        res = (e.code, b'', '', e.headers.get('Location'))
    except Exception as e:
        res = (0, b'', '', str(e))
    cache[u] = res; return res
bad, checked, ids_by_page = [], 0, {}
def refs(html):
    out = set()
    for m in re.finditer(r'''(?:href|src|data-src|poster)=["']([^"']+)["']''', html): out.add(m.group(1))
    for m in re.finditer(r'''srcset=["']([^"']+)["']''', html):
        for part in m.group(1).split(','): 
            if part.strip(): out.add(part.strip().split()[0])
    return out
for p in PAGES:
    u = urljoin(base, p); st, body, ct, loc = get(u)
    if p == 'projects.php':
        print('projects.php ->', st, loc); 
        if st not in (301, 302) or '#partner-projects' not in (loc or ''): bad.append((u, st, 'expected redirect to home #partner-projects')); 
        continue
    if st != 200: bad.append((u, st, 'page')); continue
    html = body.decode('utf8', 'replace'); ids_by_page[urlparse(u).path] = set(re.findall(r'\bid=["\']([^"\']+)["\']', html))
    for r in refs(html):
        if r.startswith(('mailto:', 'tel:', 'javascript:', 'data:')) : continue
        full = urljoin(u, r); pu = urlparse(full)
        if pu.netloc != host: continue            # external (fonts, maps, wa.me ...) are out of scope offline
        if r == '#' : continue
        target = full.split('#')[0]
        if target.rstrip('/') == u.rstrip('/') or pu.path.endswith('/') and pu.path == urlparse(base).path:  # same-page / home anchor
            pass
        s2, b2, c2, _ = get(target); checked += 1
        if s2 != 200: bad.append((u + ' -> ' + r, s2, 'asset/link')); continue
        if pu.fragment:
            tid = pu.path
            if tid not in ids_by_page:
                s3, b3, _, _ = get(target); ids_by_page[tid] = set(re.findall(r'\bid=["\']([^"\']+)["\']', b3.decode('utf8', 'replace')))
            if unquote(pu.fragment) not in ids_by_page[tid]: bad.append((u + ' -> ' + r, 200, 'missing fragment id'))
        if 'css' in c2:
            for m in re.finditer(r'url\(\s*["\']?([^)"\']+)["\']?\s*\)', b2.decode('utf8', 'replace')):
                cu = m.group(1)
                if cu.startswith(('data:', '#')) : continue
                cf = urljoin(target, cu); 
                if urlparse(cf).netloc != host: continue
                s4, _, _, _ = get(cf.split('#')[0].split('?')[0]); checked += 1
                if s4 != 200: bad.append((target + ' css-> ' + cu, s4, 'css url()'))
print('checked', checked, 'unique urls', len(cache))
for b in sorted(set(bad)): print('BAD', b)
print('RESULT:', 'PASS' if not bad else 'FAIL (%d)' % len(set(bad)))
sys.exit(1 if bad else 0)
