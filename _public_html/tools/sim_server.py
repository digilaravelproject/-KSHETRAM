#!/usr/bin/env python3
"""
SIMULATOR - NOT PHP.  Renders this project's templates with a small Python re-implementation of the
handful of PHP constructs they use (url(), nav_*(), includes, the two config objects) and serves the
result plus the static assets.  It exists only so browser tests can run on machines without PHP.
A pass here does NOT prove the PHP executes; run the XAMPP procedure in docs/TESTING.md for that.

usage: python3 tools/sim_server.py [--base /kshetram-realty] [--port 8099]
"""
import argparse, json, mimetypes, os, re, sys
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from urllib.parse import urlparse

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ARGS = None
SITE_NAME = 'Kshetram Realty'

def rd(rel):
    with open(os.path.join(ROOT, rel), encoding='utf8') as f:
        return f.read()

class Ctx:
    def __init__(self, base, origin):
        self.base, self.origin, self.page = base, origin, {}
    def url(self, p=''):
        return self.base + '/' + p.lstrip('/')
    def abs_url(self, p=''):
        return self.origin + self.url(p)

def esc(s):
    return (str(s).replace('&', '&amp;').replace('"', '&quot;').replace("'", '&#039;').replace('<', '&lt;').replace('>', '&gt;'))

def page_title(t):
    return t if t == SITE_NAME else t + ' – ' + SITE_NAME

def expand(tpl, c):
    """expand the <?= fn('arg') ?> forms used in header/footer/page bodies"""
    k = c.page.get('key')
    def sub(m):
        fn, arg = m.group(1), m.group(2) or ''
        if fn == 'url':   return c.url(arg)
        if fn == 'nav_li':   return ' current-menu-item page_item current_page_item' if arg == k else ''
        if fn == 'nav_a':    return ' elementor-item-active' if arg == k else ''
        if fn == 'nav_aria': return ' aria-current="page"' if arg == k else ''
        raise ValueError('unsupported template call ' + fn)
    out = re.sub(r"<\?= (url|nav_li|nav_a|nav_aria)\((?:'([^']*)')?\) \?>", sub, tpl)
    if '<?=' in out.replace("<?= '<?' ?>", ''):
        left = re.findall(r'<\?=.{0,60}', out)[:3]
        raise ValueError('unexpanded PHP in output: %r' % left)
    return out

def strip_php_head(s):
    s = re.sub(r"^<\?php /\*.*?\*/ \?>\n", '', s, flags=re.S)
    s = re.sub(r"<\?php include __DIR__ \. '/_post\.html'; \?>\n?", '', s)
    return s

def render(php_file, base, origin):
    src = rd(php_file)
    c = Ctx(base, origin)
    m = re.search(r"'key'\s*=>\s*'([^']*)',\s*'title'\s*=>\s*'([^']*)',\s*'post_id'\s*=>\s*(\d+),\s*'body_class'\s*=>\s*'([^']*)',\s*'styles'\s*=>\s*require __DIR__ \. '/includes/styles/([^']+)\.php'", src)
    key, title, post_id, body_class, sname = m.groups()
    c.page = dict(key=key, title=title, post_id=post_id, body_class=body_class)
    styles = re.findall(r"\['(local|external)', '((?:[^'\\]|\\.)*)', '([^']*)'\]", rd('includes/styles/%s.php' % sname))
    body = src.split("?>\n", 1)[1]
    body = body.rsplit("<?php\ninclude __DIR__ . '/includes/footer.php';", 1)[0]
    # head (port of includes/head.php)
    h = ['<!DOCTYPE html>\n<html lang="en-US">\n<head><meta charset="UTF-8">\n<meta name="viewport" content="width=device-width, initial-scale=1">',
         '<title>%s</title>' % esc(page_title(title)), '<meta name="robots" content="noindex, nofollow">',
         '<link rel="preconnect" href="https://fonts.googleapis.com">', '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>']
    for kind, href, sid in styles:
        h.append('<link rel="stylesheet" id="%s" href="%s" media="all">' % (esc(sid), esc(c.url(href)) if kind == 'local' else esc(href.replace("\\'", "'"))))
    h.append('<link rel="stylesheet" id="kshetram-site-css" href="%s" media="all">' % esc(c.url('assets/css/site.css?v=1')))
    h.append('<script id="jquery-core-js" src="%s"></script>' % esc(c.url('assets/vendor/wp-includes/js/jquery/jquery.min.js?ver=3.7.1')))
    h.append('<script id="jquery-migrate-js" src="%s"></script>' % esc(c.url('assets/vendor/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1')))
    h.append('</head>\n<body itemtype="https://schema.org/WebPage" itemscope="itemscope" class="%s">' % esc(body_class))
    out = '\n'.join(h) + '\n' + rd('includes/_pre.html')
    out += expand(strip_php_head(rd('includes/header.php')), c)
    out += expand(body, c)
    out += expand(strip_php_head(rd('includes/footer.php')), c)
    out += rd('includes/_post.html')
    out += scripts(c)
    return out

def scripts(c):
    """port of includes/scripts.php"""
    cfg = json.loads(rd('includes/elementor-config.json'))
    cfg['urls']['assets'] = c.abs_url('assets/vendor/elementor/assets/')
    cfg['urls']['ajaxurl'] = c.abs_url('form-handler.php')
    cfg['urls']['uploadUrl'] = c.abs_url('assets/uploads')
    cfg['post'] = dict(id=c.page['post_id'], title=page_title(c.page['title']), excerpt='', featuredImage=False)
    cfg['nonces'] = {}
    pro = json.loads(rd('includes/elementor-pro-config.json'))
    pro['ajaxurl'] = c.abs_url('form-handler.php'); pro['nonce'] = ''
    pro['urls']['assets'] = c.abs_url('assets/vendor/elementor-pro/assets/'); pro['urls']['rest'] = c.abs_url('')
    pro['popup'] = {'hasPopUps': False}; pro.pop('lottie', None)
    src = rd('includes/scripts.php')
    body = src.split("?>\n", 1)[1]
    def js(m): return esc(c.url('assets/vendor/' + m.group(1)))
    body = re.sub(r"<\?= \$js\('([^']*)'\) \?>", js, body)
    body = body.replace("<?= e(url('assets/js/site.js?v=1')) ?>", esc(c.url('assets/js/site.js?v=1')))
    body = body.replace('<?= json_encode($cfg, $flags) ?>', json.dumps(cfg, separators=(',', ':'), ensure_ascii=False))
    body = body.replace('<?= json_encode($pro, $flags) ?>', json.dumps(pro, separators=(',', ':'), ensure_ascii=False))
    assert '<?' not in body, 'unexpanded php in scripts'
    return body

PAGES = {'index.php': 'index.php', 'about.php': 'about.php', 'channel-partners.php': 'channel-partners.php',
         'projects.php': None, 'services.php': 'services.php', 'how-we-work.php': 'how-we-work.php',
         'packages.php': 'packages.php', 'contact.php': 'contact.php'}

class H(BaseHTTPRequestHandler):
    def log_message(self, *a): pass
    def send(self, code, body, ctype, extra=None):
        b = body if isinstance(body, bytes) else body.encode('utf8')
        self.send_response(code); self.send_header('Content-Type', ctype); self.send_header('Content-Length', str(len(b)))
        for k, v in (extra or {}).items(): self.send_header(k, v)
        self.end_headers(); self.wfile.write(b)
    def route(self):
        base = ARGS.base
        p = urlparse(self.path).path
        if base and not (p == base or p.startswith(base + '/')):
            return self.send(404, 'not found', 'text/plain')
        rel = p[len(base):].lstrip('/')
        origin = 'http://' + self.headers.get('Host', 'localhost')
        if rel in ('', 'index.html'): rel = 'index.php'
        if rel == 'projects.php':
            return self.send(302, '', 'text/plain', {'Location': base + '/#partner-projects'})
        if rel in PAGES and PAGES[rel]:
            return self.send(200, render(rel, base, origin), 'text/html; charset=UTF-8')
        if rel == 'form-handler.php':
            return self.form()
        if re.match(r'^(includes|storage|tools|docs)(/|$)', rel) or '..' in rel or rel.startswith('.'):
            return self.send(403, 'forbidden', 'text/plain')
        fp = os.path.join(ROOT, rel)
        if os.path.isfile(fp):
            ct = mimetypes.guess_type(fp)[0] or 'application/octet-stream'
            with open(fp, 'rb') as f: return self.send(200, f.read(), ct)
        return self.send(404, 'not found: ' + rel, 'text/plain')
    def form(self):
        n = int(self.headers.get('Content-Length') or 0); raw = self.rfile.read(n).decode('utf8', 'replace')
        from urllib.parse import parse_qs
        q = parse_qs(raw); f = {k[12:-1]: v[0] for k, v in q.items() if k.startswith('form_fields[')}
        errs = {}
        for k in ('name', 'mobile'):
            if not f.get(k, '').strip(): errs[k] = 'This field is required.'
        if errs: body = {'success': False, 'data': {'message': 'Please check the form and try again.', 'errors': errs, 'data': []}}
        else: body = {'success': True, 'data': {'message': 'Your submission was successful.', 'data': []}}
        self.send(200, json.dumps(body), 'application/json')
    def do_GET(self):
        try: self.route()
        except Exception as ex: self.send(500, 'sim error: %r' % ex, 'text/plain')
    do_POST = do_GET
    def do_HEAD(self): self.do_GET()

if __name__ == '__main__':
    ap = argparse.ArgumentParser(); ap.add_argument('--base', default=''); ap.add_argument('--port', type=int, default=8099)
    ARGS = ap.parse_args(); ARGS.base = ARGS.base.rstrip('/')
    print('SIMULATOR (not PHP) on http://localhost:%d%s/' % (ARGS.port, ARGS.base)); sys.stdout.flush()
    ThreadingHTTPServer(('127.0.0.1', ARGS.port), H).serve_forever()
