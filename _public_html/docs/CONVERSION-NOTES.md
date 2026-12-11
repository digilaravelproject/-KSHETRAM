# Conversion notes
- Excluded: dummy, final, hello-world, post1, author and category pages.
- No Projects page existed; `projects.php` redirects to home `#partner-projects`.
- Titles use "Kshetram Realty" instead of the old Hostinger domain; `noindex` kept (`NOINDEX` constant).
- Added missing anchor ids: `#philosophy` (about), `#partners-list` (channel-partners), `#contact-details`, `#location` (contact). "Request a call" links go to the home form from all pages.
- 12 links target pages not in the export (privacy policy, disclaimer, terms, admin, 8 partner detail pages): inert `#` links (`data-unavailable`).
- Contact form: `form-handler.php` replaces admin-ajax. Pro popups disabled (none exist); Lottie config removed.
- Google Fonts retained via the original stylesheet links plus preconnect.
