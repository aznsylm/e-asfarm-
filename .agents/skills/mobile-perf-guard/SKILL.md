---
name: mobile-perf-guard
description: >-
  Guards mobile-first usability (360px+) and fast page performance for E-Asfarm
  public pages. Prevents heavy CSS/JS regressions, blocking preloaders,
  unoptimized images, Lenis scroll conflicts, and Service Worker stale caches.
  Use before shipping any public frontend or asset change.
---

# Mobile-First & Performance Guard

E-Asfarm is primarily accessed on mobile phones (`360px–430px`) over variable mobile networks. Enforce these rules on every public frontend change.

## Performance Guardrails

1. **Zero Heavy Legacy Bloat:** Never re-import jQuery, `assets/css/styles.css`, extra icon libraries, or full-screen blocking preloaders in `app/Views/layouts/app.php`.
2. **Image Budget:**
   - Static hero/banner images must be WebP (`< 150 KB`), logos/icons `< 30 KB`.
   - Uploaded images must pass through `App\Libraries\ImageOptimizer::optimize()`.
   - Above-the-fold hero image uses `fetchpriority="high"`; all below-the-fold images use `loading="lazy" decoding="async"`.
3. **Scroll Smoothness:**
   - Keep `html { scroll-behavior: auto !important; }` and `body { overflow-x: clip; }` so Lenis never fights Bootstrap 5's smooth-scroll rule.
   - Lenis must run ONLY on desktop pointers (`pointer: fine`); mobile must use native touch scrolling.
   - Respect `prefers-reduced-motion` for all GSAP and CSS animations.
4. **Mobile Touch & Layout (`360px`):**
   - Minimum tap target `44px × 44px`; body font `>= 15px`; zero horizontal overflow.
   - Multi-item filter tabs must use horizontal scroll (`.filter-pills`) instead of wrapping into 3+ rows.
5. **PWA Cache Hygiene:** Whenever changing public CSS/JS/icons, increment `CACHE_NAME` in `public/sw.js` and keep HTML navigation routes strictly **Network-First** (never cache `/admin`, `/pengguna`, `/login`, `/logout`, `/auth`, `/api`).
