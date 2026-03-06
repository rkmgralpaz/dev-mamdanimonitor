# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Build Commands

```bash
# Install dependencies
npm install

# Start development with BrowserSync live reload (proxies localhost:10022)
npx gulp watch

# Build compiled CSS and minified JS
npx gulp build

# Compile SCSS only
npx gulp sass

# Minify JS only
npx gulp scripts
```

BrowserSync proxies `http://localhost:10022/` (Local by Flywheel). The compiled output is `style.css` and `main.min.js` / `utils.min.js` in the theme root.

## Architecture Overview

This is a WordPress theme using **ACF Pro** for flexible content page building, **Gulp 5 + Dart Sass** for assets, and an ES6 dynamic module loading system for JavaScript.

### Template Structure

- **Archive templates**: `archive-{post-type}.php` — each custom post type has its own archive
- **Single templates**: `single.php` is universal; it resolves to `partials/single/{post-type}.php` based on CPT
  - Supports a dual mode: normal (full page with header/footer) and `?mode=fetch` (content only, for AJAX overlays)
- **Page templates**: `page-home.php`, `page-postcards.php`, `page-personnel-ticker.php` etc.
- **Global module pages**: `page.php` delegates to `partials/global-modules.php` for ACF flex content

### Custom Post Types

`blog`, `civic-record`, `new-yorkers`, `personnel`, `policies-programs`, `statements`

### Partials Organization (`/partials/`)

- `blocks/` — 17 ACF flexible content block partials (accordion, banner, hero-dashboard, media-slideshow, stats, testimonial variants, etc.)
- `components/` — 22 reusable UI components (blog-card, buttons, CTA, archive-search, filter-radios, media, etc.)
- `single/` — one template per CPT for single post display
- `new-yorkers/` — special testimonial archive with 5 layout combinations (see `NEW_YORKERS_LAYOUTS.md`)
- `header/`, `footer/` — sectional header/footer components

### PHP Functions Organization (`/functions-includes/`)

28 modular PHP files loaded by `functions-custom.php`. Key files:
- `search-indexing.php` — automatic real-time search index (see `SEARCH-SYSTEM.md`)
- `webp-conversion.php` — auto-converts uploaded images to WebP
- `acf-flex-title.php` — generates admin titles for flex layout rows
- `save-delete-civic-records.php` / `save-personnel.php` — CRUD hooks for CPTs
- `duplicate-post-validator.php` — prevents duplicate entries
- `buttons.php` — centralized button component renderer
- `svg-icons.php` — SVG icon loader from `/assets/general-icons/`
- `acf-video-poster.php` + `video-file-auto-poster.php` — video poster handling

### JavaScript Module System (`/js/`)

`main.js` dynamically loads page-specific modules based on CSS classes on `<body>` or page elements. ~70 modules are registered; only those whose selector matches the current page are loaded.

- `globals.js` — navigation, animations, archive filters, search, scroll effects, typewriter, custom cursor
- `utils.js` — browser/OS detection, zoom detection, tab focus management
- `layouts/pages/` — archive page logic (filters, AJAX load-more)
- `layouts/blocks/` — block-specific interactivity
- `acf/` — ACF field handlers and custom TinyMCE plugins

To add a new module: register it in the `config.jsModules` array in `main.js` with a selector and file path.

### SCSS Architecture (`/scss/`)

- `framework/` — CSS variables (design tokens), font-face, reset, general base styles
  - `variables/root.scss` — primary design tokens (colors, spacing, typography)
  - Responsive variable overrides at `min-width-md.scss`, `min-width-lg.scss`, `min-width-xl.scss`
- `main/` — component, block, page, and theme-specific styles
  - `main/new-yorkers/` — 5 layout variants for the New Yorkers archive
  - `main/themes/` — color mode variants (bright, light, neutral)

Mobile breakpoint: **699px** (max-width). Design tokens use CSS custom properties throughout.

### ACF Configuration

- Field groups are synced from `assets/acf/` (PHP sync via `acf-global-settings-sync.php`)
- Full export available at `assets/acf/acf-export-2026-01-26.json`
- The flexible content system uses layouts defined in ACF; block partials in `partials/blocks/` correspond 1:1 to ACF layout names

### New Yorkers Feature

A specialized testimonial system with:
- 3 testimonial types: video, image, text — auto-assigned via `filter-type-ny` taxonomy
- 5 archive layout combinations dispatched by `partials/new-yorkers/archive-layout-dispatcher.php`
- Sequential 4-color palette rotation per card
- Custom cursor behavior per theme color mode
- See `NEW_YORKERS_LAYOUTS.md` for grid structure details

### Constants (`constants.php`)

`TEMPLATE_DIR`, `IS_HOME`, `BASE_URL`, `PATH`, `PHONE_MEDIA_QUERY` (767px), `POSTS_PER_PAGE` (12)

### Theme Version

Managed in `functions.php` as `$theme_version = '1.0.070'`. Used for cache-busting enqueued assets.
