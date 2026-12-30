/* WordPress-independent behaviour used by every frontend page. */
(function () {
  'use strict';

  // Keep the theme's delegated anchor animation from overriding the sticky-header offset.
  document.querySelectorAll('.pg-pillars-inner a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
      var target = document.getElementById(link.hash.slice(1));
      if (!target) return;
      event.preventDefault();
      event.stopImmediatePropagation();
      var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      target.scrollIntoView({block: 'start', behavior: reducedMotion ? 'instant' : 'smooth'});
      if (location.hash !== link.hash) history.pushState(null, '', link.hash);
    }, true);
  });

  document.addEventListener('click', function (event) {
    var unavailable = event.target.closest && event.target.closest('a[data-unavailable]');
    if (unavailable) event.preventDefault();
  });

  function setMenu(widget, open) {
    var toggle = widget.querySelector('.elementor-menu-toggle');
    var dropdown = widget.querySelector('.elementor-nav-menu--dropdown');
    if (!toggle || !dropdown) return;

    widget.classList.toggle('kshetram-menu-open', open);
    toggle.classList.toggle('elementor-active', open);
    toggle.setAttribute('aria-expanded', String(open));
    dropdown.setAttribute('aria-hidden', String(!open));
    dropdown.querySelectorAll('a').forEach(function (link) {
      link.setAttribute('tabindex', open ? '0' : '-1');
    });
  }

  document.querySelectorAll('.elementor-location-header .elementor-widget-nav-menu').forEach(function (widget) {
    var toggle = widget.querySelector('.elementor-menu-toggle');
    if (!toggle || toggle.dataset.kshetramReady) return;
    toggle.dataset.kshetramReady = '1';

    function activate(event) {
      event.preventDefault();
      event.stopImmediatePropagation();
      setMenu(widget, !widget.classList.contains('kshetram-menu-open'));
    }

    toggle.addEventListener('click', activate, true);
    toggle.addEventListener('keydown', function (event) {
      if (event.key === 'Enter' || event.key === ' ') activate(event);
    }, true);

    widget.querySelectorAll('.elementor-nav-menu--dropdown a').forEach(function (link) {
      link.addEventListener('click', function () { setMenu(widget, false); });
    });
  });

  document.addEventListener('click', function (event) {
    document.querySelectorAll('.elementor-location-header .kshetram-menu-open').forEach(function (widget) {
      if (!widget.contains(event.target)) setMenu(widget, false);
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      document.querySelectorAll('.elementor-location-header .kshetram-menu-open').forEach(function (widget) {
        setMenu(widget, false);
      });
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 767) {
      document.querySelectorAll('.elementor-location-header .kshetram-menu-open').forEach(function (widget) {
        setMenu(widget, false);
      });
    }
  });
})();
