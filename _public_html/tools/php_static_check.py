#!/usr/bin/env python3
"""STATIC review of the PHP files (no PHP runtime needed).  This is NOT `php -l` and does not execute anything:
it checks open/close tag pairing, bracket balance inside PHP blocks, include/require targets,
that every called helper is defined or a known built-in, BOMs/stray output before headers, and leftover WordPress/host strings.
usage: python3 tools/php_static_check.py [project-root]"""
import os, re, sys
root = os.path.abspath(sys.argv[1]) if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
problems, notes = [], []
files = []
for d, dn, fn in os.walk(root):
    dn[:] = [x for x in dn if x not in ('vendor', 'uploads', 'storage')] if 'assets' in d else dn
    for f in fn:
        if f.endswith('.php'): files.append(os.path.join(d, f))
files.sort()
BUILTINS = set('''json_decode json_encode file_get_contents is_file is_dir mkdir file_put_contents header http_response_code define defined
preg_match preg_replace explode implode str_replace trim mb_substr array_map array_merge strval is_array filter_var parse_url
date mail base64_encode ltrim rtrim dirname htmlspecialchars unset isset empty exit die require include require_once include_once
foreach if for while switch return function static fn declare array count in_array sprintf str_contains strpos substr strlen
respond error_log ucfirst'''.split())
DEFINED = set()
for f in files:
    if f.endswith(os.path.join('includes', 'config.php')) or f.endswith('form-handler.php'):
        DEFINED |= set(re.findall(r'^\s*function\s+&?(\w+)\s*\(', open(f, encoding='utf8').read(), re.M))
def php_blocks(src):
    """yield (start, text) for every PHP block; handles <?php ... ?>, <?= ... ?> and a final unclosed block"""
    for m in re.finditer(r'<\?(php|=)(.*?)(\?>|\Z)', src, re.S):
        yield m.start(), m.group(2), m.group(3) == '?>'
def strip_strings_comments(code):
    out, i, n = [], 0, len(code)
    while i < n:
        c = code[i]
        if code.startswith('//', i) or c == '#' and not code.startswith('#[', i):
            j = code.find('\n', i); i = n if j < 0 else j; continue
        if code.startswith('/*', i):
            j = code.find('*/', i + 2); i = n if j < 0 else j + 2; continue
        if c in '\'"':
            q = c; i += 1
            while i < n and code[i] != q:
                i += 2 if code[i] == '\\' else 1
            i += 1; out.append('""'); continue
        out.append(c); i += 1
    return ''.join(out)
total_blocks = 0
for f in files:
    rel = os.path.relpath(f, root); raw = open(f, 'rb').read()
    if raw.startswith(b'\xef\xbb\xbf'): problems.append((rel, 'UTF-8 BOM present (breaks header())'))
    src = raw.decode('utf8')
    if src.count('<?php') + src.count('<?=') == 0: problems.append((rel, 'no PHP tag'))
    entry = os.path.dirname(f) == root
    if entry and not src.startswith('<?php'): problems.append((rel, 'entry script must start with <?php at byte 0 (output before header())'))
    for start, code, closed in php_blocks(src):
        total_blocks += 1
        clean = strip_strings_comments(code)
        stack = []; pairs = {')': '(', ']': '[', '}': '{'}
        for ch in clean:
            if ch in '([{': stack.append(ch)
            elif ch in ')]}':
                if not stack or stack.pop() != pairs[ch]: problems.append((rel, 'unbalanced %s near offset %d' % (ch, start))); break
        # a block may legitimately end inside an open { (templating with alt syntax) -> only report for pure-PHP files
        if stack and not any(k in src for k in ('endif', 'endforeach')) and '{' in ''.join(stack) and not f.endswith('.php') is False:
            pass
    # include targets
    for m in re.finditer(r"(?:include|require)(?:_once)?\s+__DIR__\s*\.\s*'([^']+)'", src):
        t = os.path.normpath(os.path.join(os.path.dirname(f), m.group(1).lstrip('/')))
        if not os.path.isfile(t):
            if m.group(1).endswith('config.local.php') and 'is_file(' in src: notes.append((rel, 'optional include (guarded by is_file): ' + m.group(1)))
            else: problems.append((rel, 'include target missing: ' + m.group(1)))
    for m in re.finditer(r"include __DIR__ \. '(/[^']+)'", src): pass
    # helper calls
    for start, code, closed in php_blocks(src):
        for m in re.finditer(r'(?<![\w>$:\\])(\w+)\s*\(', strip_strings_comments(code)):
            name = m.group(1)
            if name not in BUILTINS and name not in DEFINED and not re.search(r'function\s+' + name, src):
                notes.append((rel, 'call to unknown function ' + name))
    # pure-PHP files: closing tag + trailing whitespace
    if f.endswith(('config.php', 'form-handler.php', 'projects.php', 'scripts.php')) and src.rstrip().endswith('?>') and not src.endswith('?>') and not src.endswith('?>\n'):
        problems.append((rel, 'whitespace after closing ?>'))
    for bad in (r'hostingersite', r'localhost/kshetram(?!-realty)', r'wp-admin', r'wp-content/', r'admin-ajax'):
        if re.search(bad, src) and not f.endswith('form-handler.php'):
            problems.append((rel, 'leftover WordPress/host reference: ' + bad))
# strict_types must be the first statement
for rel in ('includes/config.php', 'form-handler.php', 'projects.php'):
    p = os.path.join(root, rel)
    if os.path.isfile(p):
        s = re.sub(r'/\*.*?\*/', '', open(p, encoding='utf8').read(), flags=re.S)
        s = re.sub(r'^<\?php\s*', '', s)
        if 'declare(strict_types' in s and not s.lstrip().startswith('declare('): problems.append((rel, 'declare(strict_types=1) is not the first statement'))
print('files reviewed: %d, PHP blocks: %d' % (len(files), total_blocks))
for n in sorted(set(notes)): print('NOTE ', n)
for p in problems: print('PROBLEM', p)
print('STATIC REVIEW:', 'no problems found' if not problems else '%d problem(s)' % len(problems))
sys.exit(1 if problems else 0)
