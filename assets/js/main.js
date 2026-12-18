(function () {
  'use strict';

  var root = document.documentElement;
  var STORAGE_KEY = 'lang';
  var META = {
    en: {
      title: 'Ahsanul Furqon: Software Engineer (Full-stack Web)',
      description:
        'Computer Engineering student at Universitas Brawijaya building full-stack web apps and back-end systems. Open to paid internships (remote).',
    },
    id: {
      title: 'Ahsanul Furqon: Software Engineer (Full-stack Web)',
      description:
        'Mahasiswa Teknik Komputer Universitas Brawijaya yang membangun aplikasi web full-stack dan sistem back-end. Terbuka untuk paid internship (remote).',
    },
  };

  // ---- Language -----------------------------------------------------------
  function setLang(lang, persist) {
    if (lang !== 'en' && lang !== 'id') lang = 'en';
    root.lang = lang;
    document.title = META[lang].title;
    var desc = document.querySelector('meta[name="description"]');
    if (desc) desc.setAttribute('content', META[lang].description);

    document.querySelectorAll('[data-set-lang]').forEach(function (btn) {
      btn.setAttribute('aria-pressed', String(btn.getAttribute('data-set-lang') === lang));
    });
    // Attributes that cannot hold two spans (aria-label, alt).
    document.querySelectorAll('[data-' + lang + '-label]').forEach(function (el) {
      el.setAttribute('aria-label', el.getAttribute('data-' + lang + '-label'));
    });
    document.querySelectorAll('[data-' + lang + '-alt]').forEach(function (el) {
      el.setAttribute('alt', el.getAttribute('data-' + lang + '-alt'));
    });
    if (persist) {
      try { localStorage.setItem(STORAGE_KEY, lang); } catch (e) { /* storage blocked */ }
    }
  }

  var saved = null;
  try { saved = localStorage.getItem(STORAGE_KEY); } catch (e) { /* storage blocked */ }
  setLang(saved || 'en', false);

  document.querySelectorAll('[data-set-lang]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      setLang(btn.getAttribute('data-set-lang'), true);
    });
  });

  // ---- Mobile menu --------------------------------------------------------
  var menuBtn = document.getElementById('menu-btn');
  var menu = document.getElementById('mobile-menu');
  if (menuBtn && menu) {
    var toggle = function (open) {
      menu.classList.toggle('hidden', !open);
      menuBtn.setAttribute('aria-expanded', String(open));
      menuBtn.querySelector('[data-icon="open"]').classList.toggle('hidden', open);
      menuBtn.querySelector('[data-icon="close"]').classList.toggle('hidden', !open);
    };
    menuBtn.addEventListener('click', function () {
      toggle(menuBtn.getAttribute('aria-expanded') !== 'true');
    });
    menu.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { toggle(false); });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') toggle(false);
    });
  }

  // ---- Reveal on scroll ---------------------------------------------------
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '0px 0px -8% 0px', threshold: 0.05 }
    );
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-visible'); });
  }

  // ---- Footer year ----------------------------------------------------------
  var year = document.getElementById('year');
  if (year) year.textContent = String(new Date().getFullYear());
})();
