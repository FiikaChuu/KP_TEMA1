/**
 * KP TEMA 1 — Modern Oceanic Sans Interactive Scripts
 */
(function () {
  'use strict';

  /* 1. Sticky Header Scroll State */
  const header = document.getElementById('ws-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* 2. Accessible Desktop Dropdowns */
  const dropdownItems = document.querySelectorAll('[data-dropdown]');
  dropdownItems.forEach((item) => {
    const btn = item.querySelector('button');
    if (!btn) return;
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const willOpen = !item.classList.contains('is-open');
      dropdownItems.forEach((other) => {
        other.classList.remove('is-open');
        const ob = other.querySelector('button');
        if (ob) ob.setAttribute('aria-expanded', 'false');
      });
      if (willOpen) {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  document.addEventListener('click', (e) => {
    if (!e.target.closest('[data-dropdown]')) {
      dropdownItems.forEach((item) => {
        item.classList.remove('is-open');
        const btn = item.querySelector('button');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });
    }
  });

  /* 3. Mobile Off-Canvas Drawer (M2) */
  const drawer = document.getElementById('ws-mobile-drawer');
  const backdrop = document.getElementById('ws-drawer-backdrop');
  const openDrawer = () => {
    if (!drawer || !backdrop) return;
    drawer.classList.add('is-open');
    backdrop.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('drawer-open');
  };
  const closeDrawer = () => {
    if (!drawer || !backdrop) return;
    drawer.classList.remove('is-open');
    backdrop.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('drawer-open');
  };

  document.querySelectorAll('[data-drawer-open]').forEach((el) => {
    el.addEventListener('click', openDrawer);
  });
  document.querySelectorAll('[data-drawer-close]').forEach((el) => {
    el.addEventListener('click', closeDrawer);
  });

  document.querySelectorAll('[data-acc-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const parent = btn.closest('.ws-drawer-acc');
      if (parent) parent.classList.toggle('is-open');
    });
  });

  /* Drawer Quick NISN Checker */
  const drawerNisnForm = document.getElementById('ws-drawer-nisn-form');
  if (drawerNisnForm) {
    drawerNisnForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const val = (document.getElementById('ws-drawer-nisn-val')?.value || '').trim();
      const out = document.getElementById('ws-drawer-nisn-out');
      if (out && /^\d{10}$/.test(val)) {
        const span = out.querySelector('span');
        if (span) span.textContent = `NISN ${val} · LULUS TP 2025/2026 · Unduh SKL ↓`;
        showToast(`Status kelulusan NISN ${val}: DINYATAKAN LULUS.`);
      } else {
        showToast('Masukkan 10 digit NISN yang valid.');
      }
    });
  }

  /* 4. Toast Notification Helper */
  let toastTimer = null;
  function showToast(msg) {
    const toast = document.getElementById('ws-toast');
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 3200);
  }
  window.wsShowToast = showToast;

  document.querySelectorAll('[data-toast]').forEach((el) => {
    el.addEventListener('click', (e) => {
      if (el.getAttribute('href') === '#') e.preventDefault();
      showToast(el.getAttribute('data-toast'));
    });
  });

  /* 5. Shared Modals (Video Profil & Gallery Lightbox) */
  const videoModal = document.getElementById('ws-video-modal');
  const lbModal = document.getElementById('ws-lightbox-modal');

  const closeAllModals = () => {
    [videoModal, lbModal].forEach((m) => {
      if (m) {
        m.classList.remove('is-open');
        m.setAttribute('aria-hidden', 'true');
      }
    });
    document.body.classList.remove('modal-open');
  };

  document.querySelectorAll('[data-open-video]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (!videoModal) return;
      videoModal.classList.add('is-open');
      videoModal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
    });
  });

  document.querySelectorAll('[data-modal-close]').forEach((btn) => {
    btn.addEventListener('click', closeAllModals);
  });

  [videoModal, lbModal].forEach((m) => {
    if (!m) return;
    m.addEventListener('click', (e) => {
      if (e.target === m) closeAllModals();
    });
  });

  /* Photo Album Lightbox */
  let lbItems = [];
  let lbIndex = 0;

  const renderLightbox = () => {
    if (!lbItems.length) return;
    const item = lbItems[lbIndex];
    const img = document.getElementById('ws-lb-img');
    const title = document.getElementById('ws-lb-title');
    const caption = document.getElementById('ws-lb-caption');
    const counter = document.getElementById('ws-lb-counter');
    if (img) {
      img.src = item.src;
      img.alt = item.title;
    }
    if (title) title.textContent = item.title;
    if (caption) caption.textContent = item.caption || '';
    if (counter) counter.textContent = `${lbIndex + 1} / ${lbItems.length}`;
  };

  const galleryTriggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));
  if (galleryTriggers.length && lbModal) {
    lbItems = galleryTriggers.map((el) => ({
      src: el.getAttribute('data-lightbox-src'),
      title: el.getAttribute('data-lightbox-title') || 'Dokumentasi SMAN 1 Namakota',
      caption: el.getAttribute('data-lightbox-caption') || '',
    }));

    galleryTriggers.forEach((el, idx) => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        lbIndex = idx;
        renderLightbox();
        lbModal.classList.add('is-open');
        lbModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
      });
    });

    document.getElementById('ws-lb-prev')?.addEventListener('click', () => {
      lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
      renderLightbox();
    });

    document.getElementById('ws-lb-next')?.addEventListener('click', () => {
      lbIndex = (lbIndex + 1) % lbItems.length;
      renderLightbox();
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeDrawer();
      closeAllModals();
    }
    if (lbModal && lbModal.classList.contains('is-open')) {
      if (e.key === 'ArrowRight') {
        lbIndex = (lbIndex + 1) % lbItems.length;
        renderLightbox();
      } else if (e.key === 'ArrowLeft') {
        lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
        renderLightbox();
      }
    }
  });

  /* 6. Generic Filter Pills + Search Input Engine */
  document.querySelectorAll('[data-filter-group]').forEach((groupEl) => {
    const targetId = groupEl.getAttribute('data-filter-group');
    const container = document.getElementById(targetId);
    if (!container) return;

    const buttons = groupEl.querySelectorAll('[data-filter]');
    const searchInput = document.querySelector(`[data-search-target="${targetId}"]`);
    const emptyEl = document.getElementById(`${targetId}-empty`);
    let activeCat = 'all';

    const applyFilter = () => {
      const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
      const items = container.querySelectorAll('[data-cat]');
      let visibleCount = 0;

      items.forEach((item) => {
        const cats = (item.getAttribute('data-cat') || '').toLowerCase().split(/\s+/);
        const text = (item.textContent || '').toLowerCase();
        const catOk = activeCat === 'all' || cats.includes(activeCat);
        const searchOk = !q || text.includes(q);
        const show = catOk && searchOk;
        item.style.display = show ? '' : 'none';
        if (show) visibleCount++;
      });

      if (emptyEl) {
        emptyEl.style.display = visibleCount === 0 ? 'block' : 'none';
      }
    };

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.getAttribute('data-filter');
        if (val === 'calendar-toggle') {
          const calCard = document.getElementById('ws-home-calendar');
          if (calCard) calCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
          showToast('Menampilkan Kalender Akademik Juli 2026.');
          return;
        }
        activeCat = val;
        buttons.forEach((b) => {
          if (b.getAttribute('data-filter') !== 'calendar-toggle') {
            b.classList.toggle('is-active', b === btn);
          }
        });
        applyFilter();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilter);
    }
  });

  /* 7. Interactive Mini Calendar Notes (Beranda & Agenda) */
  document.querySelectorAll('[data-cal-note]').forEach((cell) => {
    cell.addEventListener('click', () => {
      const note = cell.getAttribute('data-cal-note');
      const target = document.getElementById('ws-cal-note-text');
      if (target && note) target.textContent = note;
    });
  });

  /* 8. Facility Detail Thumbnail Switcher (P17) */
  const mainDetailImg = document.getElementById('ws-detail-main-img');
  if (mainDetailImg) {
    const thumbs = document.querySelectorAll('.ws-detail-thumb');
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const src = btn.getAttribute('data-src');
        if (src) mainDetailImg.src = src;
        thumbs.forEach((t) => t.classList.toggle('is-active', t === btn));
      });
    });
  }

  /* 9. Scroll Reveal Animation */
  const reveals = document.querySelectorAll('.reveal-up');
  if ('IntersectionObserver' in window && reveals.length) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
    );
    reveals.forEach((el) => observer.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-visible'));
  }
})();
