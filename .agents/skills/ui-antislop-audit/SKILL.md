---
name: ui-antislop-audit
description: >-
  Audits HTML, PHP views, and CSS in this project to detect generic AI-generated
  UI patterns ("AI slop") such as neon purple gradients, excessive glassmorphism,
  emoji-stuffed headings, uniform 3-card icon grids, fake testimonials, heavy
  shadows, and inline style sprawl. Use whenever reviewing, redesigning, or
  building any public UI page or component.
---

# UI Anti-Slop Audit Skill

Use this skill whenever reviewing or authoring public UI views (`app/Views/**`) or stylesheets (`public/assets/css/public/**`) to ensure the interface looks like deliberate human studio craft—never generic AI output.

## Red-Flag Checklist (AI Slop Patterns to Detect & Reject)

1. **Color & Surface Clichés**
   - Generic purple-indigo-cyan gradients (`linear-gradient(135deg, #6366f1, #a855f7)`), glowing neon accents, or decorative background blobs.
   - Heavy `backdrop-filter: blur(...)` glassmorphism stacked on every card.
   - Thick uniform drop-shadows on every box instead of subtle `1px` hairline borders and restrained elevation.
2. **Layout & Component Clichés**
   - Repetitive identical 3-column feature cards with colorful circular icon badges centered on top.
   - Centered-everything walls of text instead of varied editorial rhythm (split hero, Bento grid, horizontal filter pills, scannable lists).
   - Decorative fake metrics, fabricated patient testimonials, or stock placeholder quotes.
3. **Emoji & Icon Pollution**
   - Emojis (`🚀`, `✨`, `💡`, `🎉`, `🔥`) inside UI headings, navbar items, badges, or CTA buttons.
   - Mixing multiple icon libraries (use **Bootstrap Icons** only on public pages).
4. **Typography & Code Hygiene**
   - More than 2 font families on public pages (must stick to `Red Hat Display` + `Nunito Sans`).
   - Inline `<style>` blocks or scattered hardcoded hex colors bypassing `public/assets/css/public/tokens.css`.
   - Unconstrained images without `aspect-ratio` + `object-fit: cover` or missing fallback states.

## Audit Procedure

1. Scan target view/CSS files for:
   - Hardcoded hex colors not defined in `tokens.css`
   - Inline `<style>` tags or excessive `style="..."` attributes
   - Emojis in headings/buttons/nav
   - Generic gradients, heavy shadows, or unguarded `<img>` tags
2. Report findings with exact `file:line` references grouped by severity (`High` / `Medium` / `Low`).
3. Propose or apply concrete replacements aligned with E-Asfarm's editorial Design System (`tokens.css`, `components.css`, `pages.css`).
