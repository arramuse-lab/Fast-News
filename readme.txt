=== Fast News ===
Contributors: arramuse
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, news, one-column, two-columns, left-sidebar, right-sidebar, block-patterns, block-styles, custom-background, custom-colors, custom-header, custom-logo, custom-menu, editor-style, featured-images, sticky-post, theme-options, threaded-comments, translation-ready

Fast News is a lightweight, SEO-friendly classic news WordPress theme with warm newsprint typography, four Customizer presets, and accessibility.

== Description ==

Fast News is a lightweight, SEO (Search Engine Optimization) friendly classic editorial and news WordPress theme designed for publications, newsrooms, and content-first websites. Built around semantic HTML5 landmarks, clean heading hierarchy, and a warm newsprint default aesthetic (`#f9f8f5` canvas, hairline rules, `Newsreader` serif headlines, `IBM Plex Sans` body copy, and `IBM Plex Mono` section kickers), it keeps templates fast and readable without third-party font requests or unnecessary bloat.

Key features:

* **Four 1-Click Customizer Presets (`Appearance > Customize > Fast News Options`):** Switch between **Editorial Newsprint** *(default warm newsprint with crimson accents)*, **Business Navy** *(crisp white with deep navy accents)*, **White Liquid Glass** *(optional frosted glass surfaces)*, and **Dark Charcoal** *(warm charcoal dark mode with ivory typography)*.
* **Native WordPress Customizer Controls:** Configure sidebar placement (`Right`, `Left`, or `No Sidebar`), corner radius, surface opacity, backdrop blur, seven WCAG AA color tokens, editorial display toggles, optional footer theme credit visibility, and optional newsroom contact/social channels with real-time preview.
* **Featured Articles Slideshow:** Keyboard-accessible horizontal slideshow for sticky and featured posts with arrow keys, touch swipe, hover/focus pause, inert off-screen slides, and `prefers-reduced-motion` support.
* **Self-Hosted Editorial Typography:** Locally bundled `Newsreader`, `IBM Plex Sans`, and `IBM Plex Mono` WOFF2 fonts with zero external CDN requests.
* **Accessibility & Responsive Design:** Visible skip-to-content link (with WP Admin Bar offset), focus-trapped mobile menu and search popover, keyboard-navigable multi-level dropdowns, underlined content links, and long-title overflow protection down to 320px viewports.
* **Block Editor & WooCommerce Ready:** Supports `wp-block-styles`, `editor-style`, custom block styles, editorial block patterns, and clean WooCommerce content wrappers.

AI assistance disclosure: The draft was reviewed and edited by a human before submission.

== Installation ==

1. In your admin panel, go to Appearance > Themes and click the Add New button.
2. Click Upload Theme and Choose File, then select `fast-news.zip`. Click Install Now.
3. Click Activate to use Fast News right away.
4. Go to Appearance > Customize > Fast News Options to choose a preset, adjust sidebar layout, or customize colors and editorial elements.
5. Assign menus under Appearance > Menus for Primary Navigation, Social Links Menu, and Footer Navigation.

== Frequently Asked Questions ==

= Does Fast News load external Google Fonts or third-party scripts? =

No. All bundled WOFF2 font files (`Newsreader`, `IBM Plex Sans`, and `IBM Plex Mono`) and inline SVG icons are hosted locally inside the theme with zero external network requests.

= How do I add social profile icons? =

Go to Appearance > Menus, create a menu with Custom Links to your social profiles, and assign it to the Social Links Menu location. Icons are detected automatically from each URL host. You can also enter direct profile URLs under Appearance > Customize > Fast News Options > Contact & Social Links.

= Can I hide the footer theme credit? =

Yes. Go to Appearance > Customize > Fast News Options > Editorial Elements & Footer and uncheck "Show footer theme credit".

= Can I use Fast News with WooCommerce? =

Yes. Fast News declares WooCommerce support and wraps shop and product pages inside its responsive layout automatically.

== Privacy ==

Fast News does not collect, store, or transmit personal visitor data. It includes zero analytics, zero telemetry, zero remote font requests, and zero third-party tracking scripts.

== Changelog ==

= 1.0.1 =
* Compressed `screenshot.png` (1200x900 PNG) from 648 KB to 195 KB to reduce package size and clear the Theme Check file size warning.

= 1.0.0 =
* Initial release of Fast News with Warm Newsprint editorial design as default, four 1-click Customizer presets, self-hosted Newsreader and IBM Plex WOFF2 fonts, Featured Articles slideshow, full keyboard focus-trap accessibility, WooCommerce layout wrappers, and native WordPress Customizer controls.

== Copyright & License ==

Fast News WordPress Theme, Copyright 2026 Komara
Fast News is distributed under the terms of the GNU General Public License v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

* Newsreader font (`assets/fonts/newsreader-variable-latin.woff2`, license text in `assets/fonts/newsreader-OFL.txt`): Copyright 2020 The Newsreader Project Authors, SIL Open Font License 1.1, https://github.com/productiontype/Newsreader
* IBM Plex Sans font (`assets/fonts/ibm-plex-sans-variable-latin.woff2`, license text in `assets/fonts/ibm-plex-sans-OFL.txt`): Copyright 2017 IBM Corp., SIL Open Font License 1.1, https://github.com/IBM/plex
* IBM Plex Mono font (`assets/fonts/ibm-plex-mono-500-latin.woff2`, `assets/fonts/ibm-plex-mono-600-latin.woff2`, license text in `assets/fonts/ibm-plex-mono-OFL.txt`): Copyright 2017 IBM Corp., SIL Open Font License 1.1, https://github.com/IBM/plex
* Default author avatar (`assets/images/default-avatar.svg`): Copyright 2026 Komara, original vector work bundled with the theme, GNU General Public License v2 or later.
* Inline UI and social SVG icons (`inc/setup.php`): Copyright 2026 Komara, original stroke icons bundled with the theme, GNU General Public License v2 or later.
* Theme screenshot (`screenshot.png`): Copyright 2026 Komara, original 1200x900 px capture of Fast News templates, GNU General Public License v2 or later.
