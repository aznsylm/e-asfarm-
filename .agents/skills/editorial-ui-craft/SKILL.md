---
name: editorial-ui-craft
description: >-
  Enforces E-Asfarm's editorial public Design System (Enamel-inspired layout,
  Bright Cerulean Blue tokens, Red Hat Display + Nunito Sans typography, hairline
  borders, Bento Grid, and strict separation from AdminLTE dashboards). Use when
  creating or modifying any public-facing page or component.
---

# Editorial UI Craft (E-Asfarm Public Design System)

Follow these standards for all public-facing pages (`app/Views/home.php`, `app/Views/pages/*`, `app/Views/post/*`, `app/Views/search/*`, `app/Views/auth/login.php`, `app/Views/layouts/partials/*`).

## Hard Boundaries

- **Never modify AdminLTE dashboards** (`adminlte_layout.php`, `user_layout.php`, `app/Views/admin/*`, `app/Views/users/*`) when working on public UI updates.
- **Single Design System Source:** Always use CSS variables from `public/assets/css/public/tokens.css` (`--background-color`, `--surface-color`, `--heading-color`, `--default-color`, `--accent-color`, `--accent-soft`, `--border-color`).

## Visual Craft Principles

1. **Hierarchy & Whitespace:** Let typography and generous spacing (`section` padding `56px–80px`) separate content rather than heavy boxes or borders.
2. **Hairline Structure:** Prefer `1px solid var(--border-color)` with `20px` card radius (`--radius-card`) and subtle hover lift (`translateY(-2px)` to `-3px`).
3. **Asymmetric Composition:** Use split editorial headers and Bento grids (`.bento-grid`) instead of monotonous symmetrical card rows.
4. **Media Discipline:** Every card thumbnail must enforce `aspect-ratio` + `object-fit: cover` + a clean `.media-fallback` placeholder if missing or broken.
5. **Complete States:** Every interactive view must define loading (`.skeleton-card`), empty (`.empty-state`), and error states.
