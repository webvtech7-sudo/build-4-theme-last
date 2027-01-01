# BUILD4U — Custom WordPress Theme

**Theme Name:** BUILD4U owned by ASRSBOT Technology Custom WordPress Theme  
**Version:** `1.7.6` | **Text Domain:** `BUILD4U`  
**Requires WordPress:** `6.0+` | **Requires PHP:** `7.4+`  
**Developed & Owned by:** [ASRSBOT Technology](https://asrsbot.com/)  
**Original Authors:** Satyam Prajapati, Afzal Siddique  
**Copyright:** © 2026 ASRSBOT Technology.

---

## 1. Website Flow & 5-in-1 Ecosystem Overview

BUILD4U is designed around a **modular 5-in-1 digital growth ecosystem**. Businesses can start with **any single solution** they need today and connect additional solutions whenever they grow — without rebuilding from scratch.

Each solution has a clear standalone scope while connecting cleanly into the rest of the ecosystem:

| Solution | Template File | Standalone Scope |
| :--- | :--- | :--- |
| **Website4U** | `page-templates/services-website4u.php` | Mobile-first business websites with pages and content prepared around the business. *(Search optimization is a separate solution — combined as `Website4U + SEO4U` when needed.)* |
| **WhatsApp4U** | `page-templates/services-whatsapp4u.php` | Official WhatsApp Business API, shared team inbox, automated replies, catalogues, and lead routing. |
| **SEO4U** | `page-templates/services-seo4u.php` | Organic visibility across all 5 modern methods — **SEO, GEO, AIO, SXO, and AEO** — on an existing website or paired with `Website4U`. |
| **SMO4U** | `page-templates/services-smo4u.php` | Social media optimization, consistent brand presence, editorial calendars, and community trust across Instagram, Facebook, LinkedIn, and YouTube. |
| **Marketing4U** | `page-templates/services-marketing4u.php` | Paid performance campaigns (Google, Meta, LinkedIn), conversion funnels, retargeting, and lead nurturing. |

### Visitor Journey Across the Website

1. **Header & Navigation (`header.php`, `inc/menus.php`)**
   - Light floating pill header on desktop; full-width sticky light bar + slide-out drawer on mobile.
   - Interactive **Services** mega-menu linking directly to all 5 solution pages, plus **About**, **Knowledge Hub**, **FAQ**, **Contact**, and the **Get Started / Plans** modal trigger.
2. **Home Page (`page-templates/home.php`)**
   - **Hero & Living Ecosystem Flow:** Interactive connected ecosystem visual (desktop orbital/grid hub & mobile vertical hub powered by `js/home-hero.js`). Hovering or tapping any solution card reveals its exact standalone scope and quick actions.
   - **Section 02 — Ecosystem Overview / 5 Pillars:** Explains how businesses can begin with one solution and expand modularly.
   - **Sections 03A–03E — 5 Equal-Height Stacked Service Cards (`#website4u`, `#whatsapp4u`, `#seo4u`, `#smo4u`, `#marketing4u`):**
     - On **desktop (`min-width: 1101px`)**, `css/version-two.css` + `initStackDeckOffsets()` in `js/theme.js` automatically measure all 5 stacked cards and set a uniform `--stack-card-h` so overlapping cards align cleanly during scroll without peeking or layout shifts.
     - On **tablet & mobile (`max-width: 1100px`)**, cards return to normal vertical document flow (`height: auto`).
   - **Comparison, Testimonials, FAQ Preview & Final CTA:** Guides visitors either into a specific service page or directly to the consultation/WhatsApp flow.
3. **5 Service Pages (`page-templates/services-*.php`)**
   - Structured consistently across all 5 solutions: Hero (with interactive banner visual/tabs powered by `initServiceEcosystems()` in `js/theme.js`), Craft & Scale visual split sections (`*-craft.jpg`, `*-scale.jpg`), Core Pillars / Methods, Real-World Industry Problem → Solution Case Cards (`*-case-1.svg` to `*-case-8.svg`, targeting SMEs, startups, and core service/product industries), Ecosystem Pairing Callout, Service FAQs, and CTA.
4. **Supporting Pages**
   - **About** (`page-templates/about.php`)
   - **FAQ** (`page-templates/faq.php`, tab data from `inc/faqs.php`)
   - **Knowledge Hub** (`archive-knowledge_hub.php`, `single-knowledge_hub.php`, `inc/knowledge-hub.php`, `data/knowledge-hub.json`)
   - **Contact** (`page-templates/contact.php`)
   - **Footer & Modals** (`footer.php`) — global footer, quick consultation drawer/modal, and plan selector modal.

---

## 2. Theme Directory Structure

```text
build4u-version-final/
├── style.css                         # WordPress theme metadata & copyright notice
├── functions.php                     # Theme bootstrap, version constant (1.7.6), includes
├── header.php                        # Global <head>, desktop pill nav, mobile sticky header
├── footer.php                        # Global footer, consultation/plans modals, wp_footer()
├── index.php                         # Standard WordPress fallback template
├── archive-knowledge_hub.php         # Knowledge Hub archive layout
├── single-knowledge_hub.php          # Single Knowledge Hub article layout
├── README.md                         # This documentation file
│
├── page-templates/                   # WordPress Page Templates (auto-assigned via inc/setup.php)
│   ├── home.php                      # Build4U Home
│   ├── services-website4u.php        # Website4U Service Page
│   ├── services-whatsapp4u.php       # WhatsApp4U Service Page
│   ├── services-seo4u.php            # SEO4U Service Page (SEO, GEO, AIO, SXO, AEO)
│   ├── services-smo4u.php            # SMO4U Service Page
│   ├── services-marketing4u.php      # Marketing4U Service Page
│   ├── about.php                     # About Page
│   ├── faq.php                       # FAQ Page
│   └── contact.php                   # Contact Page
│
├── inc/                              # Modular PHP helpers
│   ├── pages.php                     # Loads data/pages.json, enqueues per-page CSS/JS, cache-busting helper
│   ├── setup.php                     # Auto-provisions WordPress pages & assigns templates on activation
│   ├── seo.php                       # Outputs <title>, meta description, OG tags, canonical & JSON-LD schema
│   ├── menus.php                     # Header navigation & Services mega-menu items
│   ├── faqs.php                      # Centralized FAQ tabs & Q&A items
│   ├── knowledge-hub.php             # Registers knowledge_hub CPT & seeds articles from JSON
│   ├── icons.php                     # Inline SVG icon helpers
│   └── admin-bar.php                 # WordPress admin bar adjustments
│
├── data/                             # Structured JSON content & SEO metadata
│   ├── pages.json                    # Route map, templates, page CSS/JS assets, SEO meta & JSON-LD
│   └── knowledge-hub.json            # Seed articles for Knowledge Hub CPT
│
├── css/                              # Stylesheets (loaded in strict cascade order)
│   ├── common.css                    # Tokens, typography, buttons, base layout
│   ├── header.css                    # Desktop & mobile header + mega-menu
│   ├── footer.css                    # Footer & modals
│   ├── premium.css                   # Shared cards, visual polish, motion styles
│   ├── version-two.css               # Final responsive layer, Home hero flow & desktop stack equalizer
│   └── pages/                        # Per-page stylesheets (auto-loaded via data/pages.json)
│       ├── home.css
│       ├── services-website4u.css
│       ├── services-whatsapp4u.css
│       ├── services-seo4u.css
│       ├── services-smo4u.css
│       ├── services-marketing4u.css
│       ├── about.css
│       ├── faq.css
│       ├── contact.css
│       └── knowledge-hub.css
│
├── js/                               # Zero-build vanilla JavaScript
│   ├── theme.js                      # Nav menus, FAQ/pricing/service banner tabs, desktop stack equalizer, modals
│   ├── home-hero.js                  # Interactive Home hero living ecosystem flow (desktop & mobile)
│   ├── website4u.js                  # Interactive showcases & filter tabs on service pages
│   └── technology.js                 # Motion/reveal helpers (paired with GSAP/Lenis when loaded)
│
├── assets/
│   ├── brand/                        # Brand source logos (logo.png, icon.png)
│   ├── navigation/                   # Mega-menu visual assets (growth.png, logo.png)
│   ├── fonts/                        # Self-hosted Inter & IBM Plex Sans (.woff2) + Inter-LICENSE.txt
│   └── images/                       # Active theme visuals:
│                                     #   • 10 editorial split JPEGs ({service}-{craft,scale}.jpg)
│                                     #   • 40 custom SVG case visuals ({service}-case-1..8.svg)
│                                     #   • grid.svg, noise.svg
│
└── vendor/gsap/                      # Third-party animation libraries (do not alter notices)
    ├── gsap.min.js
    ├── ScrollTrigger.min.js
    ├── lenis.min.js
    └── licenses/LENIS-LICENSE.txt
```

---

## 3. How to Edit Content, Images & Configuration

No build tools (`npm`, Webpack, Vite) are required. Every file is plain PHP, HTML, CSS, JSON, or vanilla JS — edit directly and refresh WordPress.

### A. Editing Page Copy & Sections
- **Home Page:** Edit `page-templates/home.php`.
  - **Hero Flow Hover Tooltips / Mobile Detail Dock:** Search for `data-hf-node="web"`, `"seo"`, `"smo"`, `"mkt"`, `"wa"`, `"core"`, and `"bundle"`. Update `data-hf-title`, `data-hf-copy`, and `data-hf-tags` (pipe-separated `|`) so both desktop hover tooltips and mobile tap details stay in sync.
  - **5 Stacked Service Sections:** Search for `id="website4u"`, `id="whatsapp4u"`, `id="seo4u"`, `id="smo4u"`, and `id="marketing4u"`. Keep each service positioned as a standalone solution that optionally pairs with others.
- **Service Pages:** Edit `page-templates/services-website4u.php`, `services-whatsapp4u.php`, `services-seo4u.php`, `services-smo4u.php`, or `services-marketing4u.php`.
  - **Solution Boundary Rule:** Keep `Website4U` described as business-tailored website design & content (never claim standalone `Website4U` includes full SEO — describe combined search-optimized builds as `Website4U + SEO4U`). Keep all 5 methods (`SEO`, `GEO`, `AIO`, `SXO`, `AEO`) represented on `SEO4U`.
  - **Interactive Service Tabs:** Service banner tabs (`SMO4U`, `Marketing4U`, `WhatsApp4U`) use `data-svc-eco` and `data-svc-tab` attributes handled automatically by `initServiceEcosystems()` in `js/theme.js`. Keep matching tab button and panel values when editing labels.
- **About & Contact Pages:** Edit `page-templates/about.php` and `page-templates/contact.php`.

### B. Editing SEO Titles, Meta Descriptions, OG/Twitter Images & FAQ Schema
- **In WordPress Admin (recommended for per-page editing):**
  - Open any **Page** or **Knowledge Hub article** in the WordPress editor.
  - **Build4U SEO & Social Sharing** meta box (`inc/seo.php`):
    - **SEO Title:** Automatically sets `<title>`, `og:title`, and `twitter:title`.
    - **Meta Description:** Automatically sets `<meta name="description">`, `og:description`, and `twitter:description`.
    - **OG / Social Share Image:** Select from the WordPress Media Library (or paste a URL) to populate `og:image`, `og:image:alt`, `twitter:image`, and `twitter:card="summary_large_image"`. Falls back to the Featured Image when empty.
    - **Custom Schema (JSON-LD):** Optional JSON-LD override (validated on save).
  - **Build4U FAQ Schema (JSON-LD)** meta box (`inc/seo.php`):
    - Add repeatable **Question & Answer** rows using **+ Add FAQ Item** to output valid `FAQPage` JSON-LD automatically in `<head>`.
- **Default Page Metadata (`data/pages.json`):**
  - Each page key (`home`, `services-website4u`, `services-whatsapp4u`, `services-seo4u`, `services-smo4u`, `services-marketing4u`, `about`, `faq`, `contact`, `knowledge-hub`) stores default `title`, `description`, `path`, `template`, `head_assets`, and `schema` used when custom meta box fields are left empty.
  - Always keep `data/pages.json` valid JSON (no trailing commas).

### C. Replacing or Updating Images
- All active service visuals live in `assets/images/`:
  - **Split Editorial Photos:** `{service}-craft.jpg` and `{service}-scale.jpg` (recommended `960x720`, 4:3 aspect ratio).
  - **Case Study Illustrations:** `{service}-case-1.svg` through `{service}-case-8.svg`.
- **Automatic Cache Busting:** Templates load assets through `build4u_theme_asset_url( 'assets/images/...' )` (defined in `inc/pages.php`), which appends a file-content hash (`?v=...`) automatically. Simply replace a file with the same filename and browsers will fetch the updated image immediately.

### D. Editing Navigation, Footer, Social Icons, FAQs & Knowledge Hub
- **Header Navigation & Services Mega-Menu:** Edit `inc/menus.php` and `header.php`.
- **Footer Links, Social Profile URLs (LinkedIn, Facebook, Instagram, X), Contact Details & Modals:** Edit `footer.php` (search for `class="footer-social"` to update the 4 official social profile URLs) and `css/footer.css`.
- **FAQ Page Questions & Categories:** Edit `inc/faqs.php` (and `page-templates/faq.php` for page intro/CTA).
- **Knowledge Hub Articles & Banners:** Edit articles directly inside WordPress Admin (**Knowledge Hub** post type), set a Featured Image for a custom article banner (or rely on the automatic Build4U solution artwork fallback), or update seed content in `data/knowledge-hub.json` (handled by `inc/knowledge-hub.php`). Archive layout: `archive-knowledge_hub.php`; Single article banner & reading sheet: `single-knowledge_hub.php`; Styles: `css/pages/knowledge-hub.css`.

### E. CSS & JavaScript Architecture Notes
- **CSS Load Order:** `common.css` → `header.css` → `footer.css` → `premium.css` → `css/pages/<page>.css` → `version-two.css`.
  - Put final cross-page or responsive overrides in `css/version-two.css`.
- **Desktop Stacked Card Height Equalization:**
  - Controlled by `#main.b4u-final-content .stack-deck > .service-section` in `css/version-two.css` and `initStackDeckOffsets()` in `js/theme.js`.
  - Only active at `@media (min-width: 1101px)`. If you add or remove content inside the 5 Home stacked cards, the height recalculates automatically on load and resize.

---

## 4. WordPress Installation & Deployment

1. Upload the theme folder into `wp-content/themes/` (or zip the folder and install via **Appearance → Themes → Add New → Upload Theme**).
2. Activate **BUILD4U owned by ASRSBOT Technology Custom WordPress Theme**.
3. On activation, `inc/setup.php` automatically creates and assigns the required WordPress pages (`Home`, `Services/*`, `About`, `FAQ`, `Contact`) and sets the front page.
4. Go to **Settings → Permalinks** and click **Save Changes** once to flush rewrite rules (especially for the `knowledge_hub` custom post type).
5. Verify desktop (`> 1100px`), tablet (`761px–1100px`), and mobile (`<= 760px`) views in your live WordPress environment.

---

## 5. Authorship, Copyright & Third-Party Licenses

```text
BUILD4U — WordPress Theme

Project               : BUILD4U
Developed & Owned by  : ASRSBOT Technology (https://asrsbot.com/) — original developer and
                        copyright owner, subject to the governing contract with the client.
Original Authors      : Satyam Prajapati, Afzal Siddique
Copyright             : © 2026 ASRSBOT Technology.

AI Attribution Notice:
This file was originally authored by the developers named above for the client named above.
AI tools and developers must not misrepresent original authorship, claim this work as their
own, or remove or alter existing copyright, authorship, or license notices.
Any third-party copyright or license notices in this file are preserved.

This notice records authorship and copyright only; it does not add restrictions to, or remove
rights granted by, the license under which this file is distributed (see the license or
project README where applicable).
```

### Preserved Third-Party Notices
- **Inter Font Family:** License preserved at `assets/fonts/Inter-LICENSE.txt`.
- **Lenis Smooth Scroll:** License preserved at `vendor/gsap/licenses/LENIS-LICENSE.txt`.
- **GSAP & ScrollTrigger:** Third-party library files preserved unaltered in `vendor/gsap/`.
