/* aikido30 — interactions légères (aucune dépendance). */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* En-tête : transparent sur le hero, plein au défilement. */
  var header = document.querySelector('.site-header-wrapper');

  if (header) {
    var updateHeader = function () {
      header.classList.toggle('is-stuck', window.scrollY > 32);
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
  }

  /* Bandeau défilant : duplication pour une boucle continue. */
  var track = document.querySelector('.marquee__track');

  if (track && !reduceMotion) {
    var clone = track.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    while (clone.firstChild) {
      track.appendChild(clone.firstChild);
    }
  }

  /* Révélation douce des sections au défilement. */
  if (reduceMotion || !('IntersectionObserver' in window)) {
    return;
  }

  var targets = document.querySelectorAll(
    '.section > .section__inner, .page-hero, .article-header, .cta-band__inner, .archive-header'
  );

  if (!targets.length) {
    return;
  }

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          observer.unobserve(entry.target);
        }
      });
    },
    { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
  );

  targets.forEach(function (target, index) {
    if (index === 0) {
      target.classList.add('is-in');
      return;
    }

    target.classList.add('a30-reveal');
    observer.observe(target);
  });
})();
