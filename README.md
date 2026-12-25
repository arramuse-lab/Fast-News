# Fast News — Classic Editorial WordPress Theme

[![WordPress](https://img.shields.io/badge/WordPress-6.4%20--%207.1-1d3557?style=flat-square)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-66625b?style=flat-square)](https://www.php.net/)
[![WCAG AA](https://img.shields.io/badge/WCAG%20AA-%E2%89%A5%205.2%3A1-15803d?style=flat-square)](#accessibility--core-web-vitals)
[![License](https://img.shields.io/badge/License-GPLv2%2B-161615?style=flat-square)](LICENSE)

**Fast News** is a lightweight, standalone, **SEO (Search Engine Optimization) friendly**, WordPress.org-compliant classic editorial and news WordPress theme by **Komara**. Built with clean semantic HTML5 markup, strict heading hierarchy, and a warm newsprint default aesthetic (`#F9F8F5` paper canvas, hairline rules, `Newsreader` serif headlines, `IBM Plex Sans` body copy, and `IBM Plex Mono` section kickers), it delivers crisp newsroom readability with zero external font requests and native WordPress Customizer controls.

- **Theme Homepage:** [https://www.digitaluna.co.id/fast-news/](https://www.digitaluna.co.id/fast-news/)
- **Interactive Live Preview:** [https://arramuse-lab.github.io/Ultra-Fast/](https://arramuse-lab.github.io/Ultra-Fast/)
- **Download Clean ZIP (`fast-news.zip`):** [Latest Release (`v1.0.0`)](https://github.com/arramuse-lab/Ultra-Fast/releases/latest) · [Direct Download](https://github.com/arramuse-lab/Ultra-Fast/raw/downloads/fast-news.zip)
- **Author:** [Komara](https://www.digitaluna.co.id/)

![Fast News Editorial Newsprint Preview](screenshot.png)

---

## Key Features

- **Warm Newsprint Editorial Default:** Warm `#F9F8F5` newsprint canvas, `#161615` charcoal ink, `#B91C1C` editorial crimson accents, solid sticky header with a `1px` bottom rule, hairline dividers between feed articles, `2px` top rules on sidebar headings, sharp `4px` media corners, and a pure typographic wordmark.
- **Self-Hosted Editorial Typography (Zero External CDN):** Locally bundled `Newsreader` (variable optical-size serif), `IBM Plex Sans` (variable sans), and `IBM Plex Mono` (`500`/`600` uppercase section kickers & timestamps) `.woff2` fonts with official SIL OFL 1.1 license files (`assets/fonts/*-OFL.txt`) and priority preloading.
- **Native WordPress Customizer (`Appearance → Customize → Fast News Options`):** 4 one-click presets with live preview, sidebar layout (`Right`, `Left`, `No Sidebar`), corner radius (`0–24px`), surface opacity (`5–100%`), backdrop blur (`0–32px`), 7 WCAG AA color pickers, editorial toggles, optional footer theme credit toggle, fallback author avatar media control, and optional newsroom contact/social settings.
- **Accessible Featured Articles Slideshow:** GPU-accelerated carousel for sticky & featured stories with keyboard arrow controls, touch swipe gestures, hover/focus pause, `inert` off-screen slides, and `prefers-reduced-motion` support.
- **Block Editor & WooCommerce Ready:** Full `wp-block-styles`, `editor-style` (`assets/css/editor-style.css`), custom block styles, prefixed editorial block patterns, `custom-background`, `custom-header`, `custom-logo`, and responsive WooCommerce content wrappers.
- **100% Standalone & Presentational:** No bundled companion plugin, no activation redirects, no admin nags, and no external telemetry.

---

## 4 Curated Customizer Presets

| Preset | Canvas | Surface | Accent | Radius | Blur | Min Contrast (WCAG AA) |
| --- | --- | --- | --- | --- | --- | --- |
| **Editorial Newsprint** *(Default)* | `#F9F8F5` | `#FFFFFF` | `#B91C1C` | `4px` | `0px` | `5.24:1` – `17.05:1` |
| **Business Navy** | `#FFFFFF` | `#FFFFFF` | `#1D3557` | `4px` | `0px` | `5.81:1` – `18.11:1` |
| **White Liquid Glass** *(Optional)* | `#F5F8FC` | `rgba(255,255,255,0.22)` | `#1D3557` | `12px` | `24px` | `5.68:1` – `17.00:1` |
| **Dark Charcoal** | `#141413` | `#1E1D1B` | `#EF6B6B` | `4px` | `0px` | `5.60:1` – `16.47:1` |

---

## Accessibility & Core Web Vitals

- Visible skip-to-content link with WordPress Admin Bar offset (`32px` desktop / `46px` mobile).
- Keyboard `Tab` / `Shift+Tab` focus trap on both the mobile navigation drawer and search popover, `Escape` focus restoration, `focusin` outside auto-close, and `.is-focused` 3-level desktop dropdowns.
- Underlined links inside post content, comments, and text widgets; high-contrast `:focus-visible` outlines across light and dark modes; single `<h1>` per page including search results.
- Overflow protection (`minmax(0, ...)`, `overflow-wrap: anywhere`, `max-width: 300px` desktop submenus, scrollable `pre`/`table`) verified down to `320px` viewports.
- Slideshow-aware LCP image preloading (`fetchpriority="high"`) and `font-display: optional` for zero layout shift.

---

## Installation

1. Download [`fast-news.zip`](https://github.com/arramuse-lab/Ultra-Fast/raw/downloads/fast-news.zip) (or from the [latest GitHub Release](https://github.com/arramuse-lab/Ultra-Fast/releases/latest)).
2. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload `fast-news.zip`, click **Install Now**, and **Activate**.
4. Open **Appearance → Customize → Fast News Options** to select a preset, adjust sidebar layout, or configure colors, editorial elements, and contact/social channels.
5. Assign menus under **Appearance → Menus** for **Primary Navigation**, **Social Links Menu**, and **Footer Navigation**.

---

## Repository Branches

| Branch | Purpose |
| --- | --- |
| `main` | WordPress.org-ready **Fast News** classic theme source (clean, no ZIP archives) |
| `gh-pages` | Interactive static live preview with sample New York newsroom content |
| `downloads` | Verified release package (`fast-news.zip` & `SHA256SUMS.txt`) |

---

## License & Credits

- **Fast News WordPress Theme:** Copyright 2026 [Komara](https://www.digitaluna.co.id/) — licensed under [GNU General Public License v2 or later](LICENSE).
- **Bundled Fonts:**
  - **Newsreader** (`assets/fonts/newsreader-variable-latin.woff2`, `assets/fonts/newsreader-OFL.txt`) — Copyright 2020 The Newsreader Project Authors, SIL Open Font License 1.1.
  - **IBM Plex Sans & IBM Plex Mono** (`assets/fonts/ibm-plex-*.woff2`, `assets/fonts/ibm-plex-*-OFL.txt`) — Copyright 2017 IBM Corp., SIL Open Font License 1.1.
