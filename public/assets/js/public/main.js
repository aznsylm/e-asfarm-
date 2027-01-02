/* ==========================================================================
   E-Asfarm Public Main JS (Vanilla JS + GSAP + Desktop-Only Lenis)
   ========================================================================== */

(function () {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isDesktopPointer = window.matchMedia('(pointer: fine)').matches;

  // 1. Global CSRF helper for fetch() and POST forms
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const csrfName = document.querySelector('meta[name="csrf-name"]')?.content || '';

  if (window.fetch && csrfToken) {
    const origFetch = window.fetch;
    window.fetch = function (input, init) {
      init = init || {};
      const method = (init.method || 'GET').toUpperCase();
      if (method !== 'GET' && method !== 'HEAD') {
        init.headers = new Headers(init.headers || {});
        if (!init.headers.has('X-CSRF-TOKEN')) {
          init.headers.set('X-CSRF-TOKEN', csrfToken);
        }
      }
      return origFetch(input, init);
    };
  }

  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (
      form &&
      form.method &&
      form.method.toLowerCase() === 'post' &&
      csrfName &&
      !form.querySelector('input[name="' + csrfName + '"]')
    ) {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = csrfName;
      input.value = csrfToken;
      form.appendChild(input);
    }
  }, true);

  // 2. Sticky Header, Scroll-to-Top & Reading Progress Bar
  const header = document.getElementById('siteHeader');
  const scrollTopBtn = document.getElementById('scrollTopBtn');
  const readingBar = document.getElementById('readingProgressBar');

  function onScroll() {
    const y = window.scrollY || 0;
    const isHomeHero = document.body.classList.contains('page-home-hero');
    const threshold = isHomeHero ? 40 : 16;
    if (header) header.classList.toggle('is-scrolled', y > threshold);
    if (scrollTopBtn) scrollTopBtn.classList.toggle('active', y > 320);

    if (readingBar) {
      const docHeight = document.documentElement.scrollHeight - window.innerHeight;
      const pct = docHeight > 0 ? Math.min(100, Math.max(0, (y / docHeight) * 100)) : 0;
      readingBar.style.width = pct + '%';
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Pastikan navbar langsung solid saat drawer/dropdown dibuka di posisi atas
  if (header) {
    document.addEventListener('show.bs.dropdown', function (e) {
      if (header.contains(e.target)) header.classList.add('is-drawer-open');
    });
    document.addEventListener('hide.bs.dropdown', function (e) {
      if (header.contains(e.target)) header.classList.remove('is-drawer-open');
    });
    const moreSheet = document.getElementById('pubMoreSheet');
    if (moreSheet) {
      const obs = new MutationObserver(function () {
        header.classList.toggle('is-drawer-open', moreSheet.classList.contains('is-open'));
      });
      obs.observe(moreSheet, { attributes: true, attributeFilter: ['class'] });
    }
  }

  // 3. Announcement bar gentle rotation
  const annItems = document.querySelectorAll('[data-ann-item]');
  if (annItems.length > 1) {
    let idx = 0;
    let paused = false;
    const bar = document.getElementById('announcementBar');
    if (bar) {
      bar.addEventListener('mouseenter', () => { paused = true; });
      bar.addEventListener('mouseleave', () => { paused = false; });
    }
    setInterval(() => {
      if (paused) return;
      annItems[idx].classList.add('d-none');
      idx = (idx + 1) % annItems.length;
      annItems[idx].classList.remove('d-none');
    }, 4500);
  }

  // 4. Lightweight Animated Counters
  const counters = document.querySelectorAll('[data-counter]');
  if (counters.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseInt(el.dataset.counter, 10) || 0;
        const duration = 750;
        const start = performance.now();
        function tick(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = Math.floor(eased * target).toLocaleString('id-ID');
          if (progress < 1) requestAnimationFrame(tick);
          else el.textContent = target.toLocaleString('id-ID');
        }
        requestAnimationFrame(tick);
        obs.unobserve(el);
      });
    }, { threshold: 0.3 });
    counters.forEach((c) => io.observe(c));
  }

  // 5. Desktop-only Lenis Smooth Scroll + GSAP ScrollTrigger Stagger Animations
  document.addEventListener('DOMContentLoaded', function () {
    let lenis = null;

    if (!prefersReducedMotion && isDesktopPointer && typeof window.Lenis === 'function') {
      lenis = new window.Lenis({
        lerp: 0.14,
        wheelMultiplier: 1.0,
        smoothWheel: true
      });

      if (window.gsap && window.ScrollTrigger) {
        lenis.on('scroll', window.ScrollTrigger.update);
        window.gsap.ticker.add((time) => { lenis.raf(time * 1000); });
        window.gsap.ticker.lagSmoothing(0);
      } else {
        function raf(time) {
          lenis.raf(time);
          requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);
      }
    }

    if (scrollTopBtn) {
      scrollTopBtn.addEventListener('click', function (e) {
        e.preventDefault();
        if (lenis) lenis.scrollTo(0);
        else window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    if (!prefersReducedMotion && window.gsap) {
      const gsap = window.gsap;
      if (window.ScrollTrigger) {
        gsap.registerPlugin(window.ScrollTrigger);
      }

      // Hero crisp entrance
      const heroTargets = document.querySelectorAll('.hero-enamel .hero-head > *, .hero-enamel .plate, .hero-enamel .hero-dock');
      if (heroTargets.length) {
        gsap.from(heroTargets, {
          y: 22,
          opacity: 0,
          duration: 0.65,
          stagger: 0.09,
          ease: 'power2.out',
          clearProps: 'transform,opacity'
        });
      }

      // Scroll-triggered stagger groups
      if (window.ScrollTrigger) {
        const groups = [
          { container: '.editorial-stats', items: '.editorial-stat' },
          { container: '.ruled-list', items: '.ruled-row' },
          { container: '.bento-grid', items: '.bento-card' },
          { container: '.enamel-accordion', items: '.accordion-item' }
        ];

        groups.forEach(({ container, items }) => {
          document.querySelectorAll(container).forEach((wrap) => {
            const children = wrap.querySelectorAll(items);
            if (!children.length) return;
            gsap.from(children, {
              y: 20,
              opacity: 0,
              duration: 0.55,
              stagger: 0.07,
              ease: 'power2.out',
              clearProps: 'transform,opacity',
              scrollTrigger: {
                trigger: wrap,
                start: 'top 86%',
                once: true
              }
            });
          });
        });

        // Section titles gentle fade
        document.querySelectorAll('.section-title').forEach((el) => {
          gsap.from(el, {
            y: 16,
            opacity: 0,
            duration: 0.5,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
              trigger: el,
              start: 'top 88%',
              once: true
            }
          });
        });
      }
    }
  });

  // 6. PWA Service Worker + Subtle Install Trigger
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
  }

  let deferredPrompt = null;
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    document.querySelectorAll('[data-pwa-install]').forEach((btn) => {
      btn.classList.remove('d-none');
    });
  });

  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-pwa-install]');
    if (!btn || !deferredPrompt) return;
    deferredPrompt.prompt();
    await deferredPrompt.userChoice;
    deferredPrompt = null;
    document.querySelectorAll('[data-pwa-install]').forEach((b) => b.classList.add('d-none'));
  });

  // 7. Copy Article Link Helper
  document.addEventListener('click', (e) => {
    const copyBtn = e.target.closest('[data-copy-url]');
    if (!copyBtn) return;
    const url = copyBtn.dataset.copyUrl || window.location.href;
    navigator.clipboard?.writeText(url).then(() => {
      const orig = copyBtn.innerHTML;
      copyBtn.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
      setTimeout(() => { copyBtn.innerHTML = orig; }, 2000);
    });
  });

  // 8. Lightweight Poster Lightbox
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-lightbox-src]');
    const lb = document.getElementById('posterLightbox');
    if (trigger && lb) {
      e.preventDefault();
      document.getElementById('lbImage').src = trigger.dataset.lightboxSrc;
      document.getElementById('lbTitle').textContent = trigger.dataset.lightboxTitle || '';
      const dl = document.getElementById('lbDriveLink');
      if (dl) dl.href = trigger.dataset.lightboxLink || '#';
      lb.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      return;
    }
    if (lb && (e.target === lb || e.target.closest('[data-lb-close]'))) {
      lb.classList.remove('is-open');
      document.body.style.overflow = '';
    }
  });

  document.addEventListener('keydown', (e) => {
    const lb = document.getElementById('posterLightbox');
    if (e.key === 'Escape' && lb && lb.classList.contains('is-open')) {
      lb.classList.remove('is-open');
      document.body.style.overflow = '';
    }
  });

  // 9. Live Search in Global Search Modal (250ms debounce + abort previous request)
  document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('searchModal');
    const input = document.getElementById('globalSearchInput');
    const resultsBox = document.getElementById('liveSearchResults');
    if (!input || !resultsBox) return;

    const liveUrl = input.dataset.liveUrl || '/cari/live';
    const searchPage = input.dataset.searchPage || '/cari';
    let timer = null;
    let controller = null;

    function esc(str) {
      const d = document.createElement('div');
      d.textContent = str || '';
      return d.innerHTML;
    }

    async function runLiveSearch(q) {
      q = (q || '').trim();
      if (q.length < 2) {
        resultsBox.innerHTML = '';
        return;
      }

      if (controller) controller.abort();
      controller = new AbortController();

      resultsBox.innerHTML = '<div class="py-3 text-center small text-muted"><div class="spinner-border spinner-border-sm me-2" role="status"></div>Mencari...</div>';

      try {
        const res = await fetch(liveUrl + '?q=' + encodeURIComponent(q), { signal: controller.signal });
        const data = await res.json();
        const items = data.results || [];

        if (items.length === 0) {
          resultsBox.innerHTML = `<div class="empty-state py-4"><i class="bi bi-search" style="font-size: 1.6rem;"></i><p class="small text-muted mb-0">Tidak ditemukan hasil untuk "<strong>${esc(q)}</strong>".</p></div>`;
          return;
        }

        const listHtml = items.map((item) => `
          <a href="${esc(item.url)}" class="d-block p-3 rounded-3 border mb-2 text-decoration-none text-dark" style="transition: border-color 0.15s ease, background-color 0.15s ease;">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
              <span class="tag-pill">${esc(item.type)}</span>
              <small class="text-muted">${esc(item.category || '')}</small>
            </div>
            <div class="fw-bold small mb-1">${esc(item.title)}</div>
            <div class="small text-muted" style="font-size: 13px;">${esc(item.excerpt || '')}</div>
          </a>
        `).join('');

        const moreHtml = data.total > items.length
          ? `<div class="text-center pt-2"><a href="${esc(searchPage)}?q=${encodeURIComponent(q)}" class="btn-enamel-ghost btn-enamel-sm">Lihat semua ${data.total} hasil <i class="bi bi-arrow-right"></i></a></div>`
          : '';

        resultsBox.innerHTML = listHtml + moreHtml;
      } catch (err) {
        if (err.name !== 'AbortError') {
          resultsBox.innerHTML = '<div class="small text-danger text-center py-3">Gagal memuat hasil pencarian.</div>';
        }
      }
    }

    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => runLiveSearch(input.value), 250);
    });

    document.querySelectorAll('[data-search-chip]').forEach((chip) => {
      chip.addEventListener('click', () => {
        input.value = chip.dataset.searchChip;
        input.focus();
        runLiveSearch(input.value);
      });
    });

    if (modalEl) {
      modalEl.addEventListener('shown.bs.modal', () => input.focus());
    }
  });

  // 10. Bookmarks (LocalStorage — Offline-Friendly)
  const BM_KEY = 'easfarm_bookmarks_v1';

  function getBookmarks() {
    try {
      const parsed = JSON.parse(localStorage.getItem(BM_KEY) || '[]');
      return Array.isArray(parsed) ? parsed : [];
    } catch {
      return [];
    }
  }

  function saveBookmarks(list) {
    try {
      localStorage.setItem(BM_KEY, JSON.stringify(list));
    } catch {}
  }

  function syncBookmarkUI() {
    const list = getBookmarks();
    const slugs = new Set(list.map((b) => String(b.slug)));

    // Update badge counts
    document.querySelectorAll('[data-bookmark-count]').forEach((badge) => {
      badge.textContent = list.length;
      badge.classList.toggle('d-none', list.length === 0);
    });

    // Update toggle buttons
    document.querySelectorAll('[data-bookmark-toggle]').forEach((btn) => {
      const saved = slugs.has(String(btn.dataset.bmSlug));
      const icon = btn.querySelector('i');
      const label = btn.querySelector('span');
      if (icon) icon.className = saved ? 'bi bi-bookmark-fill text-primary' : 'bi bi-bookmark';
      if (label) label.textContent = saved ? 'Tersimpan' : 'Simpan';
    });

    // Render modal list
    const body = document.getElementById('bookmarksModalBody');
    if (body) {
      if (list.length === 0) {
        body.innerHTML = '<div class="empty-state py-4"><i class="bi bi-bookmark" style="font-size: 1.8rem;"></i><h6 class="mb-1">Belum ada bacaan tersimpan</h6><p class="small text-muted mb-0">Ketuk ikon simpan pada artikel agar mudah dibaca kembali kapan saja.</p></div>';
      } else {
        const esc = (s) => { const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; };
        body.innerHTML = list.map((item) => `
          <div class="d-flex align-items-start justify-content-between gap-2 p-3 rounded-3 border mb-2">
            <div>
              <span class="tag-pill mb-1">${esc(item.category)}</span>
              <a href="${esc(item.url)}" class="d-block fw-bold small text-dark">${esc(item.title)}</a>
            </div>
            <button type="button" class="btn btn-sm btn-link text-danger p-1 flex-shrink-0" data-bookmark-remove="${esc(item.slug)}" aria-label="Hapus">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        `).join('');
      }
    }
  }

  document.addEventListener('click', (e) => {
    const toggleBtn = e.target.closest('[data-bookmark-toggle]');
    if (toggleBtn) {
      e.preventDefault();
      const slug = String(toggleBtn.dataset.bmSlug || '');
      if (!slug) return;
      let list = getBookmarks();
      const exists = list.some((b) => String(b.slug) === slug);
      if (exists) {
        list = list.filter((b) => String(b.slug) !== slug);
      } else {
        list.unshift({
          slug,
          title: toggleBtn.dataset.bmTitle || 'Artikel',
          category: toggleBtn.dataset.bmCategory || 'Umum',
          url: toggleBtn.dataset.bmUrl || window.location.href,
          savedAt: Date.now()
        });
      }
      saveBookmarks(list);
      syncBookmarkUI();
      return;
    }

    const removeBtn = e.target.closest('[data-bookmark-remove]');
    if (removeBtn) {
      const slug = String(removeBtn.dataset.bookmarkRemove);
      saveBookmarks(getBookmarks().filter((b) => String(b.slug) !== slug));
      syncBookmarkUI();
    }
  });

  // 11. Article Reader Font-Size Controls (A- / A / A+)
  const FONT_KEY = 'easfarm_font_size';
  const FONT_STEPS = [
    { px: 15,   label: 'Kecil' },
    { px: 16.5, label: 'Normal' },
    { px: 18.5, label: 'Besar' },
    { px: 20.5, label: 'Sangat Besar' }
  ];

  function applyFontIndex(idx) {
    const prose = document.getElementById('articleProse');
    const lbl = document.getElementById('fontSizeLabel');
    if (!prose) return;
    const clamped = Math.max(0, Math.min(FONT_STEPS.length - 1, idx));
    prose.style.fontSize = FONT_STEPS[clamped].px + 'px';
    if (lbl) lbl.textContent = FONT_STEPS[clamped].label;
    try { localStorage.setItem(FONT_KEY, String(clamped)); } catch {}
  }

  document.addEventListener('DOMContentLoaded', () => {
    syncBookmarkUI();

    const prose = document.getElementById('articleProse');
    if (prose) {
      const savedIdx = parseInt(localStorage.getItem(FONT_KEY) ?? '1', 10);
      applyFontIndex(isNaN(savedIdx) ? 1 : savedIdx);

      document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-font-action]');
        if (!btn) return;
        const curr = parseInt(localStorage.getItem(FONT_KEY) ?? '1', 10) || 1;
        if (btn.dataset.fontAction === 'inc') applyFontIndex(curr + 1);
        else if (btn.dataset.fontAction === 'dec') applyFontIndex(curr - 1);
        else applyFontIndex(1);
      });
    }

    // Public Mobile Bottom Sheet ("Lainnya")
    const pubMoreBtn  = document.getElementById('pubMoreBtn');
    const pubSheet    = document.getElementById('pubBottomSheet');
    const pubBackdrop = document.getElementById('pubSheetBackdrop');
    const pubClose    = document.getElementById('pubSheetClose');

    function setPubSheetOpen(open) {
      if (!pubSheet || !pubBackdrop) return;
      pubSheet.classList.toggle('open', open);
      pubBackdrop.classList.toggle('open', open);
      pubSheet.setAttribute('aria-hidden', open ? 'false' : 'true');
      if (pubMoreBtn) pubMoreBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    }

    if (pubMoreBtn) {
      pubMoreBtn.addEventListener('click', () => {
        setPubSheetOpen(!(pubSheet && pubSheet.classList.contains('open')));
      });
    }
    if (pubClose) pubClose.addEventListener('click', () => setPubSheetOpen(false));
    if (pubBackdrop) pubBackdrop.addEventListener('click', () => setPubSheetOpen(false));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && pubSheet && pubSheet.classList.contains('open')) {
        setPubSheetOpen(false);
      }
    });
  });
})();
