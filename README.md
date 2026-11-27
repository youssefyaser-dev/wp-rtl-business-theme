# wp-rtl-business-theme

A small classic WordPress theme with real right-to-left support. It is a portfolio sample (no client, no live site behind it).

## What it covers
- `rtl.css` holds only the direction-sensitive rules and loads automatically when the site language is RTL (Arabic, Hebrew, Persian). Flex and grid layouts flip on their own, so the file stays short.
- Logical fixes that are easy to miss: list indents, blockquote border side, image alignment classes, and keeping code and Latin text left-to-right inside Arabic paragraphs.
- `template-landing-ar.php`: a page template ("Landing page (Arabic RTL)") with Arabic hero, services and contact sections.
- `front-page.php` for the default home page, with a `rtlb_services` filter so a plugin or child theme can change the service cards.
- Translation-ready strings (`rtl-business` text domain), a primary menu, and basic mobile CSS.

## Install
1. Copy this folder into `wp-content/themes/rtl-business-theme`.
2. Activate it under Appearance > Themes.
3. Set Settings > General > Site Language to Arabic to see RTL mode.
4. Create a page, choose the template "Landing page (Arabic RTL)".

## Files
`style.css`, `rtl.css`, `functions.php`, `header.php`, `footer.php`, `index.php`, `front-page.php`, `template-landing-ar.php`

## Status
Written against WordPress 6.x theme conventions. It has not been run through a live WordPress install or the Theme Check plugin yet, and the Arabic copy is sample text.
