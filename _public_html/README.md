# Kshetram Realty – Core PHP site

Converted from the WordPress (Astra + Elementor/Elementor Pro) Simply Static export. Requires PHP 8.1+ (target 8.2+), `mbstring`.

## Run locally (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\kshetram-realty` (or `/opt/lampp/htdocs/`).
2. Start Apache in the XAMPP control panel. PHP 8.2+ is needed (check `http://localhost/dashboard/phpinfo.php`).
3. Open `http://localhost/kshetram-realty/`.
4. Optional: copy `includes/config.local.php.example` to `includes/config.local.php` and set `FORM_TO_EMAIL`, `NOINDEX`.

Deploy to a domain root or any subfolder by uploading the folder; URLs are computed automatically. Make `storage/` writable by PHP.

## Layout
- `index.php about.php channel-partners.php services.php how-we-work.php packages.php contact.php` – pages
- `projects.php` – the original site has no Projects page; this redirects to `/#partner-projects` (home section)
- `includes/` – config/helpers, head, header, footer, scripts (Elementor config), per-page style lists
- `form-handler.php` – replaces WordPress admin-ajax for the contact form (logs to `storage/submissions.jsonl`, mails if configured)
- `assets/vendor` – Elementor, Elementor Pro and Astra static files; `assets/uploads` – images; `assets/css/pages` – per-page Elementor CSS
- `tools/` – test helpers (see docs/TESTING.md). Safe to delete in production.

See `docs/ELEMENTOR-FIX.md`, `docs/TESTING.md`, `docs/CONVERSION-NOTES.md`.
