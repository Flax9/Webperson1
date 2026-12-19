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
    capstone: [
      { en: 'System architecture: HAProxy, gRPC services, Kafka workers, PgBouncer, PostgreSQL + Redis (CQRS)', id: 'Arsitektur sistem: HAProxy, layanan gRPC, worker Kafka, PgBouncer, PostgreSQL + Redis (CQRS)' },
      { en: 'Grafana during the k6 test: server-side throughput, zero gRPC errors, p95 latency', id: 'Grafana saat uji k6: throughput sisi server, nol error gRPC, latency p95' },
      { en: 'k6 client-side results: 1,009,693 iterations, 100% checks passed. The 16,667/s target exceeded what one laptop could generate', id: 'Hasil k6 sisi klien: 1.009.693 iterasi, 100% check lolos. Target 16.667/detik melebihi kemampuan satu laptop' },
      { en: 'Go runtime under load: goroutines and heap memory per service', id: 'Runtime Go saat dibebani: goroutine dan memori heap per layanan' },
    ],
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
    edgeai: [
      { en: 'Sensor data recorded by the team: acceleration |a| (blue) and rotation |g| (orange) while standing, walking, and running, on the wrist (top) and waist (bottom)', id: 'Data sensor rekaman tim: percepatan |a| (biru) dan rotasi |g| (oranye) saat diam, jalan, dan lari, di pergelangan (atas) dan pinggang (bawah)' },
      { en: 'Confusion matrix on an unseen test subject: every wrist window correct; small walk/run mix-ups at the waist', id: 'Confusion matrix pada subjek uji yang belum pernah dilihat: semua jendela pergelangan benar; sedikit tertukar jalan/lari di pinggang' },
    ],
    etl: [
      { en: 'Architecture: CSV sources, pandas ETL into SQLite, monthly aggregate, Streamlit dashboard, orchestrated by Airflow in Docker Compose', id: 'Arsitektur: sumber CSV, ETL pandas ke SQLite, agregat bulanan, dashboard Streamlit, diorkestrasi Airflow di Docker Compose' },
      { en: 'Streamlit dashboard: KPIs, monthly waste trend, and filters by year, region, and source', id: 'Dashboard Streamlit: KPI, tren sampah bulanan, dan filter tahun, wilayah, serta sumber data' },
      { en: 'Automated insight: peak-month detection and a data-driven policy note', id: 'Insight otomatis: deteksi bulan puncak dan catatan rekomendasi kebijakan berbasis data' },
      { en: 'Airflow: the climate_etl DAG, scheduled daily', id: 'Airflow: DAG climate_etl, terjadwal harian' },
      { en: 'Airflow: DAG details (BashOperator task run_etl_scripts)', id: 'Airflow: detail DAG (task BashOperator run_etl_scripts)' },
    ],
    eticket: [
      { en: 'Dashboard: active SLA alerts, ticket KPIs, and charts by status and category', id: 'Dashboard: alert SLA aktif, KPI tiket, serta grafik per status dan kategori' },
      { en: 'Ticket queue with search, filters, and Excel/PDF export', id: 'Antrean tiket dengan pencarian, filter, serta ekspor Excel/PDF' },
      { en: 'Two-step login: one-time code valid for 5 minutes (shown on screen in local demo mode)', id: 'Login dua langkah: kode sekali pakai berlaku 5 menit (ditampilkan di layar pada mode demo lokal)' },
      { en: 'SLA alerts raised by a scheduled check every minute', id: 'Alert SLA dari pemeriksaan terjadwal setiap menit' },
      { en: 'User management with three roles: admin, agent, requester (demo data)', id: 'Manajemen pengguna dengan tiga peran: admin, petugas, pemohon (data demo)' },
      { en: 'Statistics slideshow for service presentations', id: 'Tayangan statistik untuk presentasi layanan' },
    ],
    filkomhub: [
      { en: 'Smart Facility: room search with live availability', id: 'Smart Facility: cari ruang dengan ketersediaan real-time' },
      { en: "Login page with today's room availability", id: 'Halaman login dengan ketersediaan ruang hari ini' },
    ],
  };
  var dialog = document.getElementById('lightbox');
  if (dialog && typeof dialog.showModal === 'function') {
    var lbImg = document.getElementById('lb-img');
    var lbFrame = document.getElementById('lb-frame');
    var lbCaption = document.getElementById('lb-caption');
    var lbCount = document.getElementById('lb-count');
    var current = { slug: null, index: 0 };

    var render = function () {
      var items = GALLERIES[current.slug];
      var item = items[current.index];
      var lang = root.lang === 'id' ? 'id' : 'en';
      lbImg.src = 'assets/img/projects/' + current.slug + '-' + (current.index + 1) + '.webp';
      lbFrame.classList.toggle('is-tall', !!item.tall);
      lbFrame.scrollTop = 0;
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

  // ---- CV language picker ---------------------------------------------------
  var cvDialog = document.getElementById('cv-dialog');
  if (cvDialog && typeof cvDialog.showModal === 'function') {
    document.querySelectorAll('[data-cv]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        if (typeof toggle === 'function') toggle(false);
        cvDialog.showModal();
        var preferred = cvDialog.querySelector('[data-cv-lang="' + (root.lang === 'id' ? 'id' : 'en') + '"]');
        cvDialog.querySelectorAll('.cv-option').forEach(function (o) {
          o.classList.toggle('!border-amber-500/60', o === preferred);
          o.classList.toggle('!bg-amber-500/5', o === preferred);
        });
        if (preferred) preferred.focus();
      });
    });
    cvDialog.querySelectorAll('.cv-option').forEach(function (o) {
      o.addEventListener('click', function () { setTimeout(function () { cvDialog.close(); }, 150); });
    });
    document.getElementById('cv-close').addEventListener('click', function () { cvDialog.close(); });
    cvDialog.addEventListener('click', function (e) { if (e.target === cvDialog) cvDialog.close(); });
  }

  // ---- Footer year ----------------------------------------------------------
  var year = document.getElementById('year');
  if (year) year.textContent = String(new Date().getFullYear());
})();
