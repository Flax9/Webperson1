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

  // ---- Screenshot gallery -------------------------------------------------
  var GALLERIES = {
    pertamina: [
      { en: 'AI procurement assistant: chat home', id: 'Asisten AI pengadaan: beranda chat' },
      { en: 'Generate RKS form', id: 'Formulir Generate RKS' },
      { en: 'Knowledge base synced from Google Drive (sensitive data blurred)', id: 'Knowledge base tersinkron dari Google Drive (data sensitif diblur)' },
      { en: 'Login page', id: 'Halaman login' },
    ],
    ekinerja: [
      { en: 'Data management (dark mode)', id: 'Manajemen data (mode gelap)' },
      { en: 'Data management (light mode)', id: 'Manajemen data (mode terang)' },
      { en: 'Restricted access for data entry', id: 'Akses terbatas untuk entri data' },
    ],
    filkomhub: [
      { en: 'Smart Facility: room search with live availability', id: 'Smart Facility: cari ruang dengan ketersediaan real-time' },
      { en: "Login page with today's room availability", id: 'Halaman login dengan ketersediaan ruang hari ini' },
    ],
  };
  var dialog = document.getElementById('lightbox');
  if (dialog && typeof dialog.showModal === 'function') {
    var lbImg = document.getElementById('lb-img');
    var lbCaption = document.getElementById('lb-caption');
    var lbCount = document.getElementById('lb-count');
    var current = { slug: null, index: 0 };

    var render = function () {
      var items = GALLERIES[current.slug];
      var item = items[current.index];
      var lang = root.lang === 'id' ? 'id' : 'en';
      lbImg.src = 'assets/img/projects/' + current.slug + '-' + (current.index + 1) + '.webp';
      lbImg.alt = item[lang];
      lbCaption.textContent = item[lang];
      lbCount.textContent = (current.index + 1) + ' / ' + items.length;
      var multi = items.length > 1;
      document.getElementById('lb-prev').classList.toggle('hidden', !multi);
      document.getElementById('lb-next').classList.toggle('hidden', !multi);
    };
    var step = function (d) {
      var n = GALLERIES[current.slug].length;
      current.index = (current.index + d + n) % n;
      render();
    };

    document.querySelectorAll('[data-gallery]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        current = { slug: btn.getAttribute('data-gallery'), index: 0 };
        render();
        dialog.showModal();
      });
    });
    document.getElementById('lb-prev').addEventListener('click', function () { step(-1); });
    document.getElementById('lb-next').addEventListener('click', function () { step(1); });
    document.getElementById('lb-close').addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') step(-1);
      if (e.key === 'ArrowRight') step(1);
    });
    document.querySelectorAll('[data-set-lang]').forEach(function (btn) {
      btn.addEventListener('click', function () { if (dialog.open) render(); });
    });
  }

  // ---- Footer year ----------------------------------------------------------
  var year = document.getElementById('year');
  if (year) year.textContent = String(new Date().getFullYear());
})();
