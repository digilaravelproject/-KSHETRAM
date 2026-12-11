# Testing
## 1. Real PHP (XAMPP) – NOT yet run by the author
1. Install per README. Open every page; check the browser console is clean (Google Fonts need internet).
2. `php -l` each file: `for f in *.php includes/*.php; do php -l $f; done` (XAMPP: `C:\xampp\php\php.exe -l file.php`).
3. Submit the contact form; confirm a line appears in `storage/submissions.jsonl`.
4. Repeat from a subfolder and from a virtual host at the domain root.
## 2. Helper tools (need Python 3; Playwright for browser tests)
- `python3 tools/check_links.py http://localhost/kshetram-realty` – works against real PHP.
- `python3 tools/browser_test.py --url http://localhost/kshetram-realty --out shots` – 5 widths x 7 pages.
- `python3 tools/php_static_check.py .` – static review only (not php -l).
- `python3 tools/sim_server.py --base /kshetram-realty --port 8099` – SIMULATOR, not PHP; use only where PHP is unavailable.
## Results recorded by the author (simulator, not PHP)
35/35 page-width runs clean (no overflow, blank sections, broken images, local failures; sticky + mobile menu work); 641 links/assets OK at subfolder and root; screenshots differ from the original reference by 0–1.7% pixels. Google Fonts/Maps could not load offline, so typography was not verified with real fonts.
