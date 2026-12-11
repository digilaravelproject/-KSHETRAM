/* Small, WordPress-independent helpers. Elementor/Astra behaviour itself comes from their own scripts. */
(function () {
  'use strict';
  // Links to pages that were not part of the exported site (privacy policy, partner detail pages ...)
  // keep their styling but must not jump to the top of the page.
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[data-unavailable]');
    if (a) { e.preventDefault(); }
  });
})();
