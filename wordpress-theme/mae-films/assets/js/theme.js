/* Mae Films: header, mobile menu, active link, reveals, hero lines, footer year. */
(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Scroll reveals (also used by the video gallery) ---------- */
  var revealObserver = ('IntersectionObserver' in window && !reducedMotion)
    ? new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { en.target.classList.add('is-visible'); revealObserver.unobserve(en.target); }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' })
    : null;
  function watchReveals(root) {
    (root || document).querySelectorAll('.reveal:not(.is-visible)').forEach(function (el) {
      if (revealObserver) revealObserver.observe(el); else el.classList.add('is-visible');
    });
  }
  window.maeFilmsReveal = watchReveals;

  /* ---------- Hero title: each line (split at line breaks) slides up ---------- */
  document.querySelectorAll('.hero__title').forEach(function (h) {
    var parts = h.innerHTML.split(/<br\s*\/?>/i).map(function (s) { return s.trim(); }).filter(Boolean);
    h.innerHTML = parts.map(function (p) { return '<span class="line"><span>' + p + '</span></span>'; }).join('');
    h.classList.add('is-split');
  });
  requestAnimationFrame(function () { requestAnimationFrame(function () { document.body.classList.add('is-loaded'); }); });

  /* ---------- Header: scrolled state, mobile menu, active link ---------- */
  var header = document.querySelector('.site-header');
  if (header) {
    var nav = header.querySelector('.nav');
    var ticking = false;
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 24); ticking = false; };
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
    onScroll();

    if (nav) {
      if (!nav.id) nav.id = 'site-nav';
      var toggle = document.createElement('button');
      toggle.type = 'button';
      toggle.className = 'nav-toggle';
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-controls', nav.id);
      toggle.textContent = 'Menu';
      nav.parentNode.insertBefore(toggle, nav);

      var setMenu = function (open) {
        header.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.textContent = open ? 'Close' : 'Menu';
      };
      toggle.addEventListener('click', function () { setMenu(!header.classList.contains('is-open')); });
      nav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && header.classList.contains('is-open')) { setMenu(false); toggle.focus(); }
      });
      window.matchMedia('(min-width: 720px)').addEventListener('change', function () { setMenu(false); });

      // Highlight the link of the section in view.
      if ('IntersectionObserver' in window) {
        var links = {};
        nav.querySelectorAll('a[href*="#"]').forEach(function (a) {
          var id = a.getAttribute('href').split('#')[1];
          if (id) links[id] = a;
        });
        var spy = new IntersectionObserver(function (entries) {
          entries.forEach(function (en) {
            var link = links[en.target.id];
            if (!link) return;
            if (en.isIntersecting) {
              Object.keys(links).forEach(function (k) { links[k].removeAttribute('aria-current'); });
              link.setAttribute('aria-current', 'true');
            } else if (link.getAttribute('aria-current')) {
              link.removeAttribute('aria-current');
            }
          });
        }, { rootMargin: '-45% 0px -50% 0px' });
        Object.keys(links).forEach(function (id) { var s = document.getElementById(id); if (s) spy.observe(s); });
      }
    }
  }

  /* ---------- Footer year: keeps "© 2026" current ---------- */
  document.querySelectorAll('.footer-year').forEach(function (p) {
    p.innerHTML = p.innerHTML.replace(/(©\s*)\d{4}/, '$1' + new Date().getFullYear());
  });

  watchReveals(document);
})();
