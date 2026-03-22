

# Complete Plan: SHOP.CO Mobile Homepage — WordPress + ACF Dynamic Build

---

## TABLE OF CONTENTS

1. [Assignment Analysis & Breakdown](#1-assignment-analysis)
2. [Technology Stack & Tools](#2-technology-stack)
3. [Environment Setup](#3-environment-setup)
4. [Theme Architecture & File Structure](#4-theme-architecture)
5. [ACF Field Groups — Complete Schema](#5-acf-field-groups)
6. [Section-by-Section Build Plan](#6-section-by-section-build)
7. [Complete Code — Every File](#7-complete-code)
8. [WooCommerce Integration](#8-woocommerce-integration)
9. [Performance Optimization](#9-performance-optimization)
10. [Screen Recording Script](#10-screen-recording-script)
11. [GitHub Repo Setup](#11-github-repo-setup)
12. [Submission Checklist](#12-submission-checklist)

---

## 1. ASSIGNMENT ANALYSIS

### What They're Evaluating (Priority Order):

| Criteria | Weight | What Impresses |
|----------|--------|---------------|
| **Design Accuracy (Mobile)** | HIGH | Pixel-perfect match to Figma |
| **Dynamic Content Handling** | HIGH | Everything editable, no hardcoding |
| **CMS Usability** | HIGH | Business user can manage everything easily |
| **Code Structure & Cleanliness** | MEDIUM | BEM naming, organized files, comments |
| **Video Explanation** | MEDIUM | Clear, confident walkthrough |

### Sections to Build (from Figma screenshot):

```
┌─────────────────────────────────┐
│  ANNOUNCEMENT BAR (black bg)    │  ← "Sign up and get 20% off..."
├─────────────────────────────────┤
│  HEADER (≡ SHOP.CO  🔍🛒👤)    │  ← Hamburger + Logo + Icons
├─────────────────────────────────┤
│                                 │
│  HERO BANNER                    │
│  "FIND CLOTHES THAT MATCHES     │
│   YOUR STYLE"                   │
│  [Description text]             │
│  [ Shop Now ]                   │
│                                 │
│  200+ | 2,000+ | 30,000+       │  ← Stats counters
│                                 │
│  [Hero Image - model photo]     │
│                                 │
├─────────────────────────────────┤
│  BRAND LOGOS STRIP              │
│  Versace Zara Gucci Prada CK   │  ← Black background
├─────────────────────────────────┤
│                                 │
│  NEW ARRIVALS                   │
│  ┌──────┐ ┌──────┐             │
│  │ Prod │ │ Prod │             │
│  │  1   │ │  2   │             │
│  │$120  │ │$240  │             │
│  └──────┘ └──────┘             │
│       [ View All ]              │
│                                 │
└─────────────────────────────────┘
```

---

## 2. TECHNOLOGY STACK

| Tool | Purpose | Why This Choice |
|------|---------|----------------|
| **Local WP** | Local WordPress environment | Easiest setup, one-click WordPress |
| **WordPress 6.x** | CMS Platform | Required |
| **ACF Pro (Free)** | Custom Fields | Industry standard, best UX for content editors |
| **WooCommerce** | Product management | Real product data (price, image, etc.) |
| **Custom Theme** | Frontend | Full control, clean code |
| **Vanilla CSS** | Styling | No bloat, performance-first |
| **Google Fonts (Satoshi/Inter)** | Typography | Matches Figma design |
| **Git + GitHub** | Version control | Required for submission |
| **Loom/OBS** | Screen recording | Required for submission |

---

## 3. ENVIRONMENT SETUP

### Step 1: Install Local WP

```
1. Download Local WP from https://localwp.com/
2. Install and open
3. Click "+ Create a New Site"
4. Site name: "shopco-toposel"
5. Choose "Preferred" environment (PHP 8.1+, MySQL 8.0)
6. Create admin credentials:
   - Username: admin
   - Password: admin123
   - Email: admin@shopco.local
7. Click "Add Site"
8. Once created, click "Open Site" to verify
9. Click "WP Admin" to access dashboard
```

### Step 2: Install Required Plugins

From WP Admin → Plugins → Add New:

```
1. Advanced Custom Fields (free version) — by WP Engine
   - Search "Advanced Custom Fields"
   - Install & Activate

2. WooCommerce — by Automattic
   - Search "WooCommerce"
   - Install & Activate
   - Skip the setup wizard (we'll configure manually)

3. ACF to REST API (optional, for future extensibility)
   - Install & Activate
```

### Step 3: WooCommerce Minimal Config

```
WP Admin → WooCommerce → Settings:
- General Tab:
  - Currency: USD ($)
  - Selling locations: Sell to all countries
- Products Tab:
  - Enable reviews: Yes (for star ratings)
- Save Changes
```

---

## 4. THEME ARCHITECTURE & FILE STRUCTURE

```
shopco-theme/
│
├── style.css                    ← Theme declaration + all CSS
├── functions.php                ← Theme setup, enqueues, ACF registration
├── index.php                    ← Fallback template
├── front-page.php               ← Homepage template (MAIN FILE)
├── header.php                   ← <head>, announcement bar, header/nav
├── footer.php                   ← Footer + closing tags
├── screenshot.png               ← Theme screenshot (390×844 mobile preview)
│
├── template-parts/
│   ├── announcement-bar.php     ← Announcement bar section
│   ├── hero-banner.php          ← Hero banner section
│   ├── brand-logos.php          ← Brand logos strip
│   └── new-arrivals.php         ← New arrivals product grid
│
├── assets/
│   ├── css/
│   │   └── style.css            ← Main stylesheet (or use root style.css)
│   ├── js/
│   │   └── main.js              ← Minimal JS (hamburger menu, etc.)
│   ├── images/
│   │   └── (placeholder images if needed)
│   └── fonts/
│       └── (if self-hosting fonts)
│
├── acf-json/
│   └── (ACF field group JSON exports for version control)
│
└── inc/
    ├── acf-fields.php           ← ACF field registration via PHP
    └── woocommerce-support.php  ← WooCommerce theme support
```

---

## 5. ACF FIELD GROUPS — COMPLETE SCHEMA

### Field Group 1: "Homepage — Announcement Bar"

**Location:** Page → is equal to → Front Page

| Field Name | Field Type | Label | Instructions |
|-----------|-----------|-------|-------------|
| `announcement_text` | Text | Announcement Text | "Enter the announcement message" |
| `announcement_link_text` | Text | Link Text | "e.g., Sign Up Now" |
| `announcement_link_url` | URL | Link URL | "Where should the link go?" |
| `announcement_show` | True/False | Show Announcement Bar | "Toggle the announcement bar on/off" |

### Field Group 2: "Homepage — Hero Banner"

**Location:** Page → is equal to → Front Page

| Field Name | Field Type | Label | Instructions |
|-----------|-----------|-------|-------------|
| `hero_heading` | Text | Hero Heading | "Main headline e.g., FIND CLOTHES THAT MATCHES YOUR STYLE" |
| `hero_subheading` | Textarea | Hero Description | "Paragraph below the heading" |
| `hero_button_text` | Text | Button Text | "e.g., Shop Now" |
| `hero_button_link` | URL | Button Link | "Where should the button go?" |
| `hero_image` | Image (Return: Array) | Hero Image | "Upload the hero model image (recommended: 600x600px)" |
| `hero_stats` | Repeater | Statistics Counters | "Add stats like 200+ International Brands" |
| → `stat_number` | Text | Number | "e.g., 200+" |
| → `stat_label` | Text | Label | "e.g., International Brands" |

### Field Group 3: "Homepage — Brand Logos"

**Location:** Page → is equal to → Front Page

| Field Name | Field Type | Label | Instructions |
|-----------|-----------|-------|-------------|
| `brand_logos` | Repeater | Brand Logos | "Add/remove brand logos" |
| → `brand_logo` | Image (Return: Array) | Brand Logo | "Upload brand logo (white/transparent PNG)" |
| → `brand_name` | Text | Brand Name | "For accessibility alt text" |

### Field Group 4: "Homepage — New Arrivals"

**Location:** Page → is equal to → Front Page

| Field Name | Field Type | Label | Instructions |
|-----------|-----------|-------|-------------|
| `new_arrivals_title` | Text | Section Title | "e.g., NEW ARRIVALS" |
| `new_arrivals_category` | Taxonomy (Product Category) | Select Category | "Choose which WooCommerce product category to display" |
| `new_arrivals_count` | Number | Number of Products | "How many products to show (default: 4)" |
| `new_arrivals_button_text` | Text | Button Text | "e.g., View All" |
| `new_arrivals_button_link` | URL | Button Link | "Link for the View All button" |

---

## 6. SECTION-BY-SECTION BUILD PLAN

### Section A: Announcement Bar

**Figma Reference:** Black bar at top — "Sign up and get 20% off to your first order. Sign Up Now"

```
Visual Structure:
┌─────────────────────────────────────────────┐
│ Sign up and get 20% off... Sign Up Now  ✕   │  ← Black bg, white text
└─────────────────────────────────────────────┘

CSS Specs (from Figma):
- Background: #000000
- Text color: #FFFFFF
- Font size: 12px (mobile)
- Font: Satoshi / Inter
- Padding: 9px 16px
- Text align: center
- Close button (×) on right
```

### Section B: Header + Logo

**Figma Reference:** Hamburger menu ≡ | SHOP.CO | Search 🔍 Cart 🛒 Profile 👤

```
Visual Structure:
┌─────────────────────────────────────────────┐
│  ≡    SHOP.CO              🔍  🛒  👤      │
└─────────────────────────────────────────────┘

CSS Specs:
- Background: #FFFFFF
- Logo: "SHOP.CO" in bold black (Integral CF font / bold sans-serif)
- Icons: SVG icons, 24px
- Padding: 16px
- Display: flex, space-between, align-center
```

### Section C: Hero Banner

**Figma Reference:** Large heading + description + button + stats + model image

```
Visual Structure (Mobile - Stacked):
┌─────────────────────────────────────────────┐
│                                             │
│  FIND CLOTHES                               │
│  THAT MATCHES                               │
│  YOUR STYLE                                 │
│                                             │
│  Browse through our diverse range of        │
│  meticulously crafted garments...           │
│                                             │
│  ┌─────────────┐                            │
│  │  Shop Now    │                           │
│  └─────────────┘                            │
│                                             │
│   200+        2,000+                        │
│   Int'l       High-Quality                  │
│   Brands      Products                      │
│                                             │
│       30,000+                               │
│       Happy Customers                       │
│                                             │
│   ┌─────────────────────┐                   │
│   │                     │                   │
│   │   [Model Image]     │                   │
│   │                     │                   │
│   └─────────────────────┘                   │
│                                             │
└─────────────────────────────────────────────┘

CSS Specs:
- Background: #F2F0F1 (light gray)
- Heading: 36px mobile, font-weight: 700, color: #000
- Description: 14px, color: rgba(0,0,0,0.6)
- Button: bg #000, color #FFF, border-radius: 62px, padding: 16px 54px
- Stats: font-weight: 700 for numbers, regular for labels
- Image: full width, object-fit: cover
```

### Section D: Brand Logos Strip

```
Visual Structure:
┌─────────────────────────────────────────────┐
│  VERSACE  ZARA  GUCCI  PRADA  Calvin Klein  │  ← Black bg, logos scroll
└─────────────────────────────────────────────┘

CSS Specs:
- Background: #000000
- Logos: white/grayscale, height: 24-30px
- Display: flex, wrap, justify-center, gap: 24px
- Padding: 24px 16px
- On mobile: may wrap to 2 rows (3+2 layout)
```

### Section E: New Arrivals

```
Visual Structure:
┌─────────────────────────────────────────────┐
│           NEW ARRIVALS                      │
│                                             │
│  ┌─────────┐  ┌─────────┐                  │
│  │ [Image] │  │ [Image] │                  │
│  │         │  │         │                  │
│  │ T-shirt │  │ Skinny  │                  │
│  │ w/ Tape │  │ Fit     │                  │
│  │ Details │  │ Jeans   │                  │
│  │ ★★★★☆   │  │ ★★★☆☆   │                  │
│  │ 4.5/5   │  │ 3.5/5   │                  │
│  │ $120    │  │ $240    │                  │
│  └─────────┘  └─────────┘                  │
│                                             │
│       ┌──────────────┐                      │
│       │   View All    │                     │
│       └──────────────┘                      │
└─────────────────────────────────────────────┘

CSS Specs:
- Section bg: #FFFFFF
- Title: 32px, font-weight: 700, text-align: center
- Product cards: 
  - Image: bg #F0EEED, border-radius: 13px, aspect-ratio: 1/1
  - Title: 16px, font-weight: 700
  - Rating: ★ = #FFC633, text: 14px
  - Price: 20px, font-weight: 700
  - Original price (strikethrough): color: rgba(0,0,0,0.4), text-decoration: line-through
- View All button: border: 1px solid rgba(0,0,0,0.1), border-radius: 62px, bg: transparent
- Grid: 2 columns, gap: 16px
```

---

## 7. COMPLETE CODE — EVERY FILE

### File 1: `style.css`

```css
/*
Theme Name: ShopCO - Toposel Assignment
Theme URI: https://github.com/yourusername/shopco-toposel
Author: Your Name
Author URI: https://yourportfolio.com
Description: A custom WordPress theme for the SHOP.CO e-commerce mobile homepage. Built as a Toposel assignment with dynamic ACF-powered content management.
Version: 1.0.0
License: GNU General Public License v2 or later
Text Domain: shopco
Requires at least: 6.0
Requires PHP: 8.0
*/

/* ===================================================
   CSS RESET & BASE STYLES
   =================================================== */

*,
*::before,
*::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    /* Colors */
    --color-black: #000000;
    --color-white: #FFFFFF;
    --color-bg-light: #F2F0F1;
    --color-bg-card: #F0EEED;
    --color-text-primary: #000000;
    --color-text-secondary: rgba(0, 0, 0, 0.6);
    --color-text-muted: rgba(0, 0, 0, 0.4);
    --color-star: #FFC633;
    --color-border: rgba(0, 0, 0, 0.1);
    --color-discount-red: #FF3333;

    /* Typography */
    --font-primary: 'Satoshi', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-heading: 'Integral CF', 'Impact', 'Arial Black', sans-serif;

    /* Spacing */
    --spacing-xs: 4px;
    --spacing-sm: 8px;
    --spacing-md: 16px;
    --spacing-lg: 24px;
    --spacing-xl: 32px;
    --spacing-2xl: 48px;

    /* Border Radius */
    --radius-sm: 8px;
    --radius-md: 13px;
    --radius-lg: 20px;
    --radius-pill: 62px;

    /* Container */
    --container-mobile: 390px;
}

html {
    font-size: 16px;
    -webkit-text-size-adjust: 100%;
}

body {
    font-family: var(--font-primary);
    color: var(--color-text-primary);
    background-color: var(--color-white);
    line-height: 1.5;
    max-width: var(--container-mobile);
    margin: 0 auto;
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

img {
    max-width: 100%;
    height: auto;
    display: block;
}

a {
    text-decoration: none;
    color: inherit;
}

ul, ol {
    list-style: none;
}

button {
    cursor: pointer;
    border: none;
    background: none;
    font-family: inherit;
}

/* ===================================================
   ANNOUNCEMENT BAR
   =================================================== */

.announcement-bar {
    background-color: var(--color-black);
    color: var(--color-white);
    text-align: center;
    padding: 9px var(--spacing-md);
    font-size: 12px;
    line-height: 1.4;
    position: relative;
}

.announcement-bar__content {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding-right: 24px;
}

.announcement-bar__text {
    font-weight: 400;
}

.announcement-bar__link {
    font-weight: 600;
    text-decoration: underline;
    color: var(--color-white);
}

.announcement-bar__link:hover {
    opacity: 0.8;
}

.announcement-bar__close {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--color-white);
    font-size: 16px;
    padding: 4px;
    line-height: 1;
    background: none;
    border: none;
    cursor: pointer;
}

.announcement-bar__close:hover {
    opacity: 0.7;
}

.announcement-bar.is-hidden {
    display: none;
}

/* ===================================================
   HEADER
   =================================================== */

.site-header {
    background-color: var(--color-white);
    padding: 12px var(--spacing-md);
    position: sticky;
    top: 0;
    z-index: 100;
}

.site-header__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.site-header__left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.site-header__hamburger {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    padding: 0;
}

.site-header__hamburger svg {
    width: 24px;
    height: 24px;
}

.site-header__logo {
    font-family: var(--font-heading);
    font-size: 25px;
    font-weight: 700;
    letter-spacing: -1px;
    color: var(--color-black);
    line-height: 1;
}

.site-header__logo a {
    color: inherit;
    text-decoration: none;
}

.site-header__actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.site-header__action-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    padding: 0;
}

.site-header__action-btn svg {
    width: 22px;
    height: 22px;
}

/* ===================================================
   HERO BANNER
   =================================================== */

.hero-banner {
    background-color: var(--color-bg-light);
    padding: 0 var(--spacing-md);
    overflow: hidden;
}

.hero-banner__content {
    padding-top: 40px;
    padding-bottom: 0;
}

.hero-banner__heading {
    font-family: var(--font-heading);
    font-size: 36px;
    font-weight: 700;
    line-height: 1.1;
    color: var(--color-text-primary);
    margin-bottom: var(--spacing-md);
    text-transform: uppercase;
}

.hero-banner__description {
    font-size: 14px;
    line-height: 1.6;
    color: var(--color-text-secondary);
    margin-bottom: var(--spacing-lg);
    max-width: 320px;
}

.hero-banner__cta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: var(--color-black);
    color: var(--color-white);
    font-size: 14px;
    font-weight: 500;
    padding: 15px 54px;
    border-radius: var(--radius-pill);
    border: none;
    cursor: pointer;
    transition: opacity 0.2s ease;
    text-decoration: none;
    width: 100%;
    max-width: 358px;
}

.hero-banner__cta:hover {
    opacity: 0.85;
}

/* Stats Section */
.hero-banner__stats {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 0;
    padding: var(--spacing-lg) 0;
    text-align: center;
}

.hero-banner__stat {
    flex: 1 1 45%;
    padding: var(--spacing-sm) 0;
    position: relative;
}

.hero-banner__stat:nth-child(1),
.hero-banner__stat:nth-child(2) {
    border-bottom: none;
}

.hero-banner__stat:nth-child(1) {
    border-right: 1px solid var(--color-border);
}

.hero-banner__stat:nth-child(3) {
    flex: 1 1 100%;
}

.hero-banner__stat-number {
    font-size: 24px;
    font-weight: 700;
    color: var(--color-text-primary);
    display: block;
    line-height: 1.2;
}

.hero-banner__stat-label {
    font-size: 12px;
    color: var(--color-text-secondary);
    display: block;
    line-height: 1.3;
}

/* Hero Image */
.hero-banner__image-wrapper {
    width: 100%;
    text-align: center;
    position: relative;
}

.hero-banner__image {
    width: 100%;
    max-width: 390px;
    height: auto;
    object-fit: cover;
    display: block;
    margin: 0 auto;
}

/* Decorative stars (optional, from Figma) */
.hero-banner__decoration {
    position: absolute;
    pointer-events: none;
}

.hero-banner__star--large {
    width: 56px;
    height: 56px;
    right: 10px;
    top: 20%;
}

.hero-banner__star--small {
    width: 44px;
    height: 44px;
    left: 10px;
    top: 5%;
}

/* ===================================================
   BRAND LOGOS
   =================================================== */

.brand-logos {
    background-color: var(--color-black);
    padding: 24px var(--spacing-md);
}

.brand-logos__grid {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 20px 32px;
}

.brand-logos__item {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 26px;
}

.brand-logos__item img {
    height: 100%;
    width: auto;
    object-fit: contain;
    filter: brightness(0) invert(1);
}

/* ===================================================
   NEW ARRIVALS SECTION
   =================================================== */

.new-arrivals {
    padding: var(--spacing-2xl) var(--spacing-md);
    background-color: var(--color-white);
}

.new-arrivals__title {
    font-family: var(--font-heading);
    font-size: 32px;
    font-weight: 700;
    text-align: center;
    margin-bottom: var(--spacing-xl);
    text-transform: uppercase;
    line-height: 1.1;
}

.new-arrivals__grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-lg);
}

/* Product Card */
.product-card {
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
}

.product-card__image-wrapper {
    background-color: var(--color-bg-card);
    border-radius: var(--radius-md);
    overflow: hidden;
    aspect-ratio: 1 / 1;
    margin-bottom: var(--spacing-sm);
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-card__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: var(--radius-md);
    transition: transform 0.3s ease;
}

.product-card:hover .product-card__image {
    transform: scale(1.05);
}

.product-card__title {
    font-size: 14px;
    font-weight: 700;
    color: var(--color-text-primary);
    margin-bottom: var(--spacing-xs);
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Star Rating */
.product-card__rating {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: var(--spacing-xs);
}

.product-card__stars {
    display: flex;
    align-items: center;
    gap: 2px;
}

.product-card__star {
    width: 14px;
    height: 14px;
    color: var(--color-star);
}

.product-card__star--empty {
    color: #D1D5DB;
}

.product-card__rating-text {
    font-size: 12px;
    color: var(--color-text-secondary);
}

/* Pricing */
.product-card__pricing {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.product-card__price {
    font-size: 18px;
    font-weight: 700;
    color: var(--color-text-primary);
}

.product-card__price--original {
    font-size: 18px;
    font-weight: 700;
    color: var(--color-text-muted);
    text-decoration: line-through;
}

.product-card__discount-badge {
    font-size: 10px;
    font-weight: 500;
    color: var(--color-discount-red);
    background-color: rgba(255, 51, 51, 0.1);
    padding: 4px 10px;
    border-radius: var(--radius-pill);
}

/* View All Button */
.new-arrivals__view-all {
    display: flex;
    justify-content: center;
}

.new-arrivals__view-all-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    max-width: 358px;
    padding: 15px 54px;
    border: 1px solid var(--color-border);
    border-radius: var(--radius-pill);
    background-color: transparent;
    color: var(--color-text-primary);
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
}

.new-arrivals__view-all-btn:hover {
    background-color: var(--color-black);
    color: var(--color-white);
    border-color: var(--color-black);
}

/* ===================================================
   DIVIDER
   =================================================== */

.section-divider {
    border: none;
    height: 1px;
    background-color: var(--color-border);
    margin: 0 var(--spacing-md);
}

/* ===================================================
   UTILITY CLASSES
   =================================================== */

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border-width: 0;
}

/* ===================================================
   RESPONSIVE — Already mobile-first
   =================================================== */

@media (max-width: 390px) {
    .hero-banner__heading {
        font-size: 32px;
    }

    .new-arrivals__title {
        font-size: 28px;
    }
}

/* Slightly larger mobile screens */
@media (min-width: 391px) and (max-width: 767px) {
    body {
        max-width: 100%;
    }
    
    .hero-banner__heading {
        font-size: 40px;
    }
}

/* ===================================================
   FONT IMPORTS (Google Fonts)
   =================================================== */

/* Note: Fonts loaded via functions.php for performance */
```

### File 2: `functions.php`

```php
<?php
/**
 * ShopCO Theme Functions
 *
 * @package ShopCO
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Constants
 */
define('SHOPCO_VERSION', '1.0.0');
define('SHOPCO_DIR', get_template_directory());
define('SHOPCO_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function shopco_theme_setup() {
    // Add title tag support
    add_theme_support('title-tag');

    // Add post thumbnail support
    add_theme_support('post-thumbnails');

    // Add HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    // Custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 50,
        'width'       => 150,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'shopco'),
        'mobile'  => __('Mobile Menu', 'shopco'),
    ));
}
add_action('after_setup_theme', 'shopco_theme_setup');

/**
 * Enqueue Styles and Scripts
 */
function shopco_enqueue_assets() {
    // Google Fonts - Satoshi (via Fontshare) and Inter
    wp_enqueue_style(
        'shopco-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'shopco-style',
        get_stylesheet_uri(),
        array('shopco-google-fonts'),
        SHOPCO_VERSION
    );

    // Main JavaScript
    wp_enqueue_script(
        'shopco-main',
        SHOPCO_URI . '/assets/js/main.js',
        array(),
        SHOPCO_VERSION,
        true // Load in footer
    );
}
add_action('wp_enqueue_scripts', 'shopco_enqueue_assets');

/**
 * ACF Fields Registration via PHP
 * This ensures fields are version-controlled and portable
 */
function shopco_register_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    // Get the front page ID
    $front_page_id = get_option('page_on_front');

    // =========================================
    // FIELD GROUP 1: Announcement Bar
    // =========================================
    acf_add_local_field_group(array(
        'key' => 'group_announcement_bar',
        'title' => 'Homepage — Announcement Bar',
        'fields' => array(
            array(
                'key' => 'field_announcement_show',
                'label' => 'Show Announcement Bar',
                'name' => 'announcement_show',
                'type' => 'true_false',
                'default_value' => 1,
                'ui' => 1,
                'instructions' => 'Toggle the announcement bar on or off.',
            ),
            array(
                'key' => 'field_announcement_text',
                'label' => 'Announcement Text',
                'name' => 'announcement_text',
                'type' => 'text',
                'default_value' => 'Sign up and get 20% off to your first order.',
                'placeholder' => 'Enter announcement message',
                'instructions' => 'The main announcement message displayed in the bar.',
            ),
            array(
                'key' => 'field_announcement_link_text',
                'label' => 'Link Text',
                'name' => 'announcement_link_text',
                'type' => 'text',
                'default_value' => 'Sign Up Now',
                'placeholder' => 'e.g., Sign Up Now',
                'instructions' => 'The clickable link text at the end of the announcement.',
            ),
            array(
                'key' => 'field_announcement_link_url',
                'label' => 'Link URL',
                'name' => 'announcement_link_url',
                'type' => 'url',
                'default_value' => '#',
                'placeholder' => 'https://example.com/signup',
                'instructions' => 'Where should the link navigate to?',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 0,
    ));

    // =========================================
    // FIELD GROUP 2: Hero Banner
    // =========================================
    acf_add_local_field_group(array(
        'key' => 'group_hero_banner',
        'title' => 'Homepage — Hero Banner',
        'fields' => array(
            array(
                'key' => 'field_hero_heading',
                'label' => 'Hero Heading',
                'name' => 'hero_heading',
                'type' => 'text',
                'default_value' => 'FIND CLOTHES THAT MATCHES YOUR STYLE',
                'instructions' => 'The main headline in the hero section.',
            ),
            array(
                'key' => 'field_hero_subheading',
                'label' => 'Hero Description',
                'name' => 'hero_subheading',
                'type' => 'textarea',
                'default_value' => 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.',
                'rows' => 3,
                'instructions' => 'The paragraph text below the heading.',
            ),
            array(
                'key' => 'field_hero_button_text',
                'label' => 'Button Text',
                'name' => 'hero_button_text',
                'type' => 'text',
                'default_value' => 'Shop Now',
                'instructions' => 'Text displayed on the CTA button.',
            ),
            array(
                'key' => 'field_hero_button_link',
                'label' => 'Button Link',
                'name' => 'hero_button_link',
                'type' => 'url',
                'default_value' => '#',
                'instructions' => 'URL the button links to.',
            ),
            array(
                'key' => 'field_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'instructions' => 'Upload the hero banner image. Recommended size: 600x600px or larger.',
            ),
            array(
                'key' => 'field_hero_stats',
                'label' => 'Statistics Counters',
                'name' => 'hero_stats',
                'type' => 'repeater',
                'layout' => 'table',
                'min' => 1,
                'max' => 4,
                'button_label' => 'Add Stat',
                'instructions' => 'Add statistics to display (e.g., "200+" and "International Brands").',
                'sub_fields' => array(
                    array(
                        'key' => 'field_stat_number',
                        'label' => 'Number',
                        'name' => 'stat_number',
                        'type' => 'text',
                        'placeholder' => 'e.g., 200+',
                    ),
                    array(
                        'key' => 'field_stat_label',
                        'label' => 'Label',
                        'name' => 'stat_label',
                        'type' => 'text',
                        'placeholder' => 'e.g., International Brands',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 1,
    ));

    // =========================================
    // FIELD GROUP 3: Brand Logos
    // =========================================
    acf_add_local_field_group(array(
        'key' => 'group_brand_logos',
        'title' => 'Homepage — Brand Logos',
        'fields' => array(
            array(
                'key' => 'field_brand_logos',
                'label' => 'Brand Logos',
                'name' => 'brand_logos',
                'type' => 'repeater',
                'layout' => 'block',
                'min' => 1,
                'max' => 10,
                'button_label' => 'Add Brand Logo',
                'instructions' => 'Add brand logos to display in the black strip. Upload white or transparent PNG logos.',
                'sub_fields' => array(
                    array(
                        'key' => 'field_brand_logo_image',
                        'label' => 'Brand Logo',
                        'name' => 'brand_logo',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                        'library' => 'all',
                        'instructions' => 'Upload brand logo (white/transparent PNG recommended).',
                    ),
                    array(
                        'key' => 'field_brand_name',
                        'label' => 'Brand Name',
                        'name' => 'brand_name',
                        'type' => 'text',
                        'placeholder' => 'e.g., Gucci',
                        'instructions' => 'Used for accessibility (alt text).',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 2,
    ));

    // =========================================
    // FIELD GROUP 4: New Arrivals
    // =========================================
    acf_add_local_field_group(array(
        'key' => 'group_new_arrivals',
        'title' => 'Homepage — New Arrivals Section',
        'fields' => array(
            array(
                'key' => 'field_new_arrivals_title',
                'label' => 'Section Title',
                'name' => 'new_arrivals_title',
                'type' => 'text',
                'default_value' => 'NEW ARRIVALS',
                'instructions' => 'The heading for this section.',
            ),
            array(
                'key' => 'field_new_arrivals_category',
                'label' => 'Product Category',
                'name' => 'new_arrivals_category',
                'type' => 'taxonomy',
                'taxonomy' => 'product_cat',
                'field_type' => 'select',
                'allow_null' => 1,
                'return_format' => 'id',
                'instructions' => 'Select which WooCommerce product category to show under New Arrivals. Leave empty to show latest products from all categories.',
            ),
            array(
                'key' => 'field_new_arrivals_count',
                'label' => 'Number of Products',
                'name' => 'new_arrivals_count',
                'type' => 'number',
                'default_value' => 4,
                'min' => 1,
                'max' => 12,
                'instructions' => 'How many products to display.',
            ),
            array(
                'key' => 'field_new_arrivals_button_text',
                'label' => 'Button Text',
                'name' => 'new_arrivals_button_text',
                'type' => 'text',
                'default_value' => 'View All',
                'instructions' => 'Text for the "View All" button.',
            ),
            array(
                'key' => 'field_new_arrivals_button_link',
                'label' => 'Button Link',
                'name' => 'new_arrivals_button_link',
                'type' => 'url',
                'default_value' => '#',
                'instructions' => 'URL for the "View All" button.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'active' => true,
        'menu_order' => 3,
    ));
}
add_action('acf/init', 'shopco_register_acf_fields');

/**
 * Save ACF JSON to theme directory (for version control)
 */
function shopco_acf_json_save_point($path) {
    $path = SHOPCO_DIR . '/acf-json';
    return $path;
}
add_filter('acf/settings/save_json', 'shopco_acf_json_save_point');

/**
 * Load ACF JSON from theme directory
 */
function shopco_acf_json_load_point($paths) {
    unset($paths[0]);
    $paths[] = SHOPCO_DIR . '/acf-json';
    return $paths;
}
add_filter('acf/settings/load_json', 'shopco_acf_json_load_point');

/**
 * Helper: Generate star rating HTML
 *
 * @param float $rating Rating value (0-5)
 * @return string HTML for star rating
 */
function shopco_get_star_rating_html($rating) {
    $html = '<div class="product-card__stars" aria-label="Rating: ' . esc_attr($rating) . ' out of 5">';
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            // Full star
            $html .= '<svg class="product-card__star" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 0L8.5716 4.83688H13.6574L9.5429 7.82624L11.1145 12.6631L7 9.67376L2.8855 12.6631L4.4571 7.82624L0.3426 4.83688H5.4284L7 0Z"/>
            </svg>';
        } elseif ($i - 0.5 <= $rating) {
            // Half star (simplified as full for this implementation)
            $html .= '<svg class="product-card__star" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 0L8.5716 4.83688H13.6574L9.5429 7.82624L11.1145 12.6631L7 9.67376L2.8855 12.6631L4.4571 7.82624L0.3426 4.83688H5.4284L7 0Z"/>
            </svg>';
        } else {
            // Empty star
            $html .= '<svg class="product-card__star product-card__star--empty" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 0L8.5716 4.83688H13.6574L9.5429 7.82624L11.1145 12.6631L7 9.67376L2.8855 12.6631L4.4571 7.82624L0.3426 4.83688H5.4284L7 0Z"/>
            </svg>';
        }
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Helper: Calculate discount percentage
 */
function shopco_get_discount_percentage($regular_price, $sale_price) {
    if ($regular_price > 0 && $sale_price > 0 && $regular_price > $sale_price) {
        return round((($regular_price - $sale_price) / $regular_price) * 100);
    }
    return 0;
}

/**
 * Add custom image sizes
 */
function shopco_custom_image_sizes() {
    add_image_size('product-card', 200, 200, true);
    add_image_size('hero-banner', 600, 600, false);
    add_image_size('brand-logo', 120, 30, false);
}
add_action('after_setup_theme', 'shopco_custom_image_sizes');

/**
 * Disable unnecessary WordPress features for performance
 */
function shopco_cleanup_head() {
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'rest_output_link_wp_head');
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}
add_action('init', 'shopco_cleanup_head');

/**
 * Disable block editor CSS on frontend (we don't need it)
 */
function shopco_dequeue_block_styles() {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-blocks-style');
    wp_dequeue_style('global-styles');
}
add_action('wp_enqueue_scripts', 'shopco_dequeue_block_styles', 100);

/**
 * Set up WooCommerce support
 */
function shopco_woocommerce_setup() {
    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 2,
            'min_columns'     => 2,
            'max_columns'     => 2,
        ),
    ));
}
add_action('after_setup_theme', 'shopco_woocommerce_setup');
```

### File 3: `header.php`

```php
<?php
/**
 * Theme Header
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#000000">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="site-wrapper">

    <?php
    // ========================================
    // ANNOUNCEMENT BAR
    // ========================================
    get_template_part('template-parts/announcement-bar');
    ?>

    <!-- ========================================
         SITE HEADER
         ======================================== -->
    <header class="site-header" role="banner">
        <div class="site-header__inner">
            
            <!-- Left: Hamburger + Logo -->
            <div class="site-header__left">
                <button class="site-header__hamburger" aria-label="<?php esc_attr_e('Open menu', 'shopco'); ?>" aria-expanded="false">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 12H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 6H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="site-header__logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
                        <?php echo esc_html(get_bloginfo('name')); ?>
                    </a>
                </div>
            </div>

            <!-- Right: Action Icons -->
            <div class="site-header__actions">
                <!-- Search -->
                <button class="site-header__action-btn" aria-label="<?php esc_attr_e('Search', 'shopco'); ?>">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.0833 17.4167C14.1334 17.4167 17.4167 14.1334 17.4167 10.0833C17.4167 6.03325 14.1334 2.75 10.0833 2.75C6.03325 2.75 2.75 6.03325 2.75 10.0833C2.75 14.1334 6.03325 17.4167 10.0833 17.4167Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M19.25 19.25L15.2625 15.2625" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                <!-- Cart -->
                <a href="<?php echo esc_url(function_exists('wc_get_cart_url') ? wc_get_cart_url() : '#'); ?>" class="site-header__action-btn" aria-label="<?php esc_attr_e('Cart', 'shopco'); ?>">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5.5 1.83333L2.75 5.5V18.3333C2.75 18.8196 2.94315 19.2859 3.28697 19.6297C3.63079 19.9735 4.09708 20.1667 4.58333 20.1667H17.4167C17.9029 20.1667 18.3692 19.9735 18.713 19.6297C19.0569 19.2859 19.25 18.8196 19.25 18.3333V5.5L16.5 1.83333H5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2.75 5.5H19.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14.6667 9.16667C14.6667 10.1391 14.2804 11.0718 13.5927 11.7594C12.9051 12.4471 11.9725 12.8333 11 12.8333C10.0275 12.8333 9.09491 12.4471 8.40728 11.7594C7.71964 11.0718 7.33333 10.1391 7.33333 9.16667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>

                <!-- Account -->
                <a href="<?php echo esc_url(function_exists('wc_get_account_endpoint_url') ? wc_get_page_permalink('myaccount') : '#'); ?>" class="site-header__action-btn" aria-label="<?php esc_attr_e('Account', 'shopco'); ?>">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.3333 19.25V17.4167C18.3333 16.4442 17.9471 15.5116 17.2594 14.8239C16.5718 14.1363 15.6391 13.75 14.6667 13.75H7.33333C6.36087 13.75 5.42824 14.1363 4.74061 14.8239C4.05298 15.5116 3.66667 16.4442 3.66667 17.4167V19.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11 10.0833C13.0251 10.0833 14.6667 8.44171 14.6667 6.41667C14.6667 4.39162 13.0251 2.75 11 2.75C8.97496 2.75 7.33333 4.39162 7.33333 6.41667C7.33333 8.44171 8.97496 10.0833 11 10.0833Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

        </div>
    </header>
```

### File 4: `footer.php`

```php
<?php
/**
 * Theme Footer
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

</div><!-- .site-wrapper -->

<?php wp_footer(); ?>
</body>
</html>
```

### File 5: `front-page.php`

```php
<?php
/**
 * Front Page Template
 * 
 * This is the main homepage template that assembles all sections.
 * Each section pulls dynamic content from ACF fields.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main class="site-main" role="main">

    <?php
    // ========================================
    // SECTION: Hero Banner
    // ========================================
    get_template_part('template-parts/hero-banner');

    // ========================================
    // SECTION: Brand Logos Strip
    // ========================================
    get_template_part('template-parts/brand-logos');

    // ========================================
    // SECTION: New Arrivals
    // ========================================
    get_template_part('template-parts/new-arrivals');
    ?>

</main>

<?php
get_footer();
```

### File 6: `template-parts/announcement-bar.php`

```php
<?php
/**
 * Template Part: Announcement Bar
 *
 * Displays the top announcement bar with dynamic content from ACF.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get ACF fields
$show_bar    = get_field('announcement_show');
$text        = get_field('announcement_text');
$link_text   = get_field('announcement_link_text');
$link_url    = get_field('announcement_link_url');

// Don't render if toggled off or no text
if (!$show_bar || empty($text)) {
    return;
}
?>

<!-- Announcement Bar -->
<div class="announcement-bar" id="announcement-bar" role="banner" aria-label="<?php esc_attr_e('Announcement', 'shopco'); ?>">
    <div class="announcement-bar__content">
        <span class="announcement-bar__text">
            <?php echo esc_html($text); ?>
        </span>

        <?php if (!empty($link_text) && !empty($link_url)) : ?>
            <a href="<?php echo esc_url($link_url); ?>" class="announcement-bar__link">
                <?php echo esc_html($link_text); ?>
            </a>
        <?php endif; ?>
    </div>

    <button 
        class="announcement-bar__close" 
        aria-label="<?php esc_attr_e('Close announcement', 'shopco'); ?>"
        onclick="document.getElementById('announcement-bar').classList.add('is-hidden')"
    >
        &times;
    </button>
</div>
```

### File 7: `template-parts/hero-banner.php`

```php
<?php
/**
 * Template Part: Hero Banner
 *
 * Displays hero section with heading, description, CTA button,
 * stats counters, and hero image — all from ACF fields.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get ACF fields
$heading     = get_field('hero_heading');
$subheading  = get_field('hero_subheading');
$button_text = get_field('hero_button_text');
$button_link = get_field('hero_button_link');
$hero_image  = get_field('hero_image');
$stats       = get_field('hero_stats');
?>

<!-- Hero Banner Section -->
<section class="hero-banner" aria-label="<?php esc_attr_e('Hero Banner', 'shopco'); ?>">
    
    <!-- Text Content -->
    <div class="hero-banner__content">
        
        <?php if (!empty($heading)) : ?>
            <h1 class="hero-banner__heading">
                <?php echo esc_html($heading); ?>
            </h1>
        <?php endif; ?>

        <?php if (!empty($subheading)) : ?>
            <p class="hero-banner__description">
                <?php echo esc_html($subheading); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($button_text)) : ?>
            <a href="<?php echo esc_url($button_link ?: '#'); ?>" class="hero-banner__cta">
                <?php echo esc_html($button_text); ?>
            </a>
        <?php endif; ?>

        <?php if (!empty($stats) && is_array($stats)) : ?>
            <div class="hero-banner__stats">
                <?php foreach ($stats as $stat) : ?>
                    <div class="hero-banner__stat">
                        <span class="hero-banner__stat-number">
                            <?php echo esc_html($stat['stat_number']); ?>
                        </span>
                        <span class="hero-banner__stat-label">
                            <?php echo esc_html($stat['stat_label']); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

    <!-- Hero Image -->
    <?php if (!empty($hero_image)) : ?>
        <div class="hero-banner__image-wrapper">
            <!-- Decorative Star (Large) -->
            <svg class="hero-banner__decoration hero-banner__star--large" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M28 0L31.9 24.1L56 28L31.9 31.9L28 56L24.1 31.9L0 28L24.1 24.1L28 0Z" fill="#000"/>
            </svg>
            
            <!-- Decorative Star (Small) -->
            <svg class="hero-banner__decoration hero-banner__star--small" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 0L25.07 18.93L44 22L25.07 25.07L22 44L18.93 25.07L0 22L18.93 18.93L22 0Z" fill="#000"/>
            </svg>

            <img 
                class="hero-banner__image" 
                src="<?php echo esc_url($hero_image['url']); ?>" 
                alt="<?php echo esc_attr($hero_image['alt'] ?: $heading); ?>"
                width="<?php echo esc_attr($hero_image['width']); ?>"
                height="<?php echo esc_attr($hero_image['height']); ?>"
                loading="eager"
            >
        </div>
    <?php endif; ?>

</section>
```

### File 8: `template-parts/brand-logos.php`

```php
<?php
/**
 * Template Part: Brand Logos
 *
 * Displays brand partner logos in a black strip.
 * Logos are dynamically managed via ACF repeater field.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get ACF fields
$brand_logos = get_field('brand_logos');

// Don't render if no logos
if (empty($brand_logos) || !is_array($brand_logos)) {
    return;
}
?>

<!-- Brand Logos Section -->
<section class="brand-logos" aria-label="<?php esc_attr_e('Brand Partners', 'shopco'); ?>">
    <div class="brand-logos__grid">
        <?php foreach ($brand_logos as $brand) : ?>
            <?php if (!empty($brand['brand_logo'])) : ?>
                <div class="brand-logos__item">
                    <img 
                        src="<?php echo esc_url($brand['brand_logo']['url']); ?>" 
                        alt="<?php echo esc_attr($brand['brand_name'] ?: 'Brand logo'); ?>"
                        width="<?php echo esc_attr($brand['brand_logo']['width']); ?>"
                        height="<?php echo esc_attr($brand['brand_logo']['height']); ?>"
                        loading="lazy"
                    >
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
```

### File 9: `template-parts/new-arrivals.php`

```php
<?php
/**
 * Template Part: New Arrivals
 *
 * Displays products from a selected WooCommerce category.
 * The business user can change the category via ACF.
 * Product data (title, price, image, rating) comes from WooCommerce.
 *
 * @package ShopCO
 */

if (!defined('ABSPATH')) {
    exit;
}

// Check if WooCommerce is active
if (!class_exists('WooCommerce')) {
    return;
}

// Get ACF fields
$section_title = get_field('new_arrivals_title') ?: 'NEW ARRIVALS';
$category_id   = get_field('new_arrivals_category');
$product_count = get_field('new_arrivals_count') ?: 4;
$button_text   = get_field('new_arrivals_button_text') ?: 'View All';
$button_link   = get_field('new_arrivals_button_link') ?: '#';

// Build WooCommerce product query
$args = array(
    'post_type'      => 'product',
    'posts_per_page' => intval($product_count),
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
);

// If a specific category is selected, filter by it
if (!empty($category_id)) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => intval($category_id),
        ),
    );
}

$products = new WP_Query($args);

// Don't render if no products found
if (!$products->have_posts()) {
    wp_reset_postdata();
    return;
}
?>

<!-- New Arrivals Section -->
<section class="new-arrivals" aria-labelledby="new-arrivals-title">
    
    <h2 class="new-arrivals__title" id="new-arrivals-title">
        <?php echo esc_html($section_title); ?>
    </h2>

    <div class="new-arrivals__grid">
        <?php while ($products->have_posts()) : $products->the_post(); ?>
            <?php
            global $product;
            
            // Get product data
            $product_title    = get_the_title();
            $product_link     = get_permalink();
            $product_image    = wp_get_attachment_image_src(get_post_thumbnail_id(), 'medium');
            $regular_price    = $product->get_regular_price();
            $sale_price       = $product->get_sale_price();
            $current_price    = $product->get_price();
            $average_rating   = $product->get_average_rating();
            $rating_count     = $product->get_rating_count();
            
            // Calculate discount percentage
            $discount = 0;
            if ($sale_price && $regular_price) {
                $discount = shopco_get_discount_percentage(
                    floatval($regular_price),
                    floatval($sale_price)
                );
            }
            ?>

            <a href="<?php echo esc_url($product_link); ?>" class="product-card">
                
                <!-- Product Image -->
                <div class="product-card__image-wrapper">
                    <?php if (!empty($product_image)) : ?>
                        <img 
                            class="product-card__image" 
                            src="<?php echo esc_url($product_image[0]); ?>" 
                            alt="<?php echo esc_attr($product_title); ?>"
                            width="<?php echo esc_attr($product_image[1]); ?>"
                            height="<?php echo esc_attr($product_image[2]); ?>"
                            loading="lazy"
                        >
                    <?php else : ?>
                        <img 
                            class="product-card__image" 
                            src="<?php echo esc_url(wc_placeholder_img_src('medium')); ?>" 
                            alt="<?php echo esc_attr($product_title); ?>"
                            loading="lazy"
                        >
                    <?php endif; ?>
                </div>

                <!-- Product Title -->
                <h3 class="product-card__title">
                    <?php echo esc_html($product_title); ?>
                </h3>

                <!-- Star Rating -->
                <div class="product-card__rating">
                    <?php
                    $display_rating = $average_rating ?: 0;
                    echo shopco_get_star_rating_html(floatval($display_rating));
                    ?>
                    <span class="product-card__rating-text">
                        <?php echo esc_html(number_format(floatval($display_rating), 1)); ?>/5
                    </span>
                </div>

                <!-- Pricing -->
                <div class="product-card__pricing">
                    <span class="product-card__price">
                        $<?php echo esc_html($current_price); ?>
                    </span>

                    <?php if ($sale_price && $regular_price && $regular_price !== $sale_price) : ?>
                        <span class="product-card__price--original">
                            $<?php echo esc_html($regular_price); ?>
                        </span>
                        
                        <?php if ($discount > 0) : ?>
                            <span class="product-card__discount-badge">
                                -<?php echo esc_html($discount); ?>%
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </a>

        <?php endwhile; ?>
    </div>

    <!-- View All Button -->
    <?php if (!empty($button_text)) : ?>
        <div class="new-arrivals__view-all">
            <a href="<?php echo esc_url($button_link); ?>" class="new-arrivals__view-all-btn">
                <?php echo esc_html($button_text); ?>
            </a>
        </div>
    <?php endif; ?>

</section>

<hr class="section-divider">

<?php
wp_reset_postdata();
```

### File 10: `assets/js/main.js`

```javascript
/**
 * ShopCO Theme - Main JavaScript
 *
 * Handles:
 * - Announcement bar close functionality
 * - Hamburger menu toggle (placeholder)
 *
 * @package ShopCO
 */

(function () {
    'use strict';

    /**
     * Announcement Bar Close
     */
    function initAnnouncementBar() {
        const bar = document.getElementById('announcement-bar');
        const closeBtn = bar?.querySelector('.announcement-bar__close');

        if (!bar || !closeBtn) return;

        closeBtn.addEventListener('click', function () {
            bar.classList.add('is-hidden');
            // Optional: Remember dismissed state in session
            try {
                sessionStorage.setItem('shopco_announcement_dismissed', 'true');
            } catch (e) {
                // sessionStorage not available
            }
        });

        // Check if previously dismissed in this session
        try {
            if (sessionStorage.getItem('shopco_announcement_dismissed') === 'true') {
                bar.classList.add('is-hidden');
            }
        } catch (e) {
            // sessionStorage not available
        }
    }

    /**
     * Hamburger Menu Toggle (placeholder for future implementation)
     */
    function initHamburgerMenu() {
        const hamburger = document.querySelector('.site-header__hamburger');

        if (!hamburger) return;

        hamburger.addEventListener('click', function () {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            // Future: toggle mobile menu visibility
        });
    }

    /**
     * Initialize all components when DOM is ready
     */
    function init() {
        initAnnouncementBar();
        initHamburgerMenu();
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
```

### File 11: `index.php`

```php
<?php
/**
 * Index Template (Fallback)
 *
 * @package ShopCO
 */

get_header();
?>

<main class="site-main" role="main">
    <p><?php esc_html_e('Please set a static front page in Settings → Reading.', 'shopco'); ?></p>
</main>

<?php
get_footer();
```

### File 12: `screenshot.png`

Create a 1200×900 screenshot of the mobile design for the theme preview in WordPress admin.

---

## 8. WOOCOMMERCE INTEGRATION — STEP BY STEP

### Step 1: Create Product Category

```
WP Admin → Products → Categories:
1. Add "New Arrivals" category
   - Name: New Arrivals
   - Slug: new-arrivals
   - Click "Add new category"
```

### Step 2: Add Sample Products

Create at least 4 products matching the Figma design:

**Product 1:**
```
Title: T-shirt with Tape Details
Regular Price: $120
Category: New Arrivals
Image: Upload matching image from Figma
Rating: 4.5/5 (add via product review)
```

**Product 2:**
```
Title: Skinny Fit Jeans
Regular Price: $260
Sale Price: $240
Category: New Arrivals
Image: Upload matching image
Rating: 3.5/5
```

**Product 3:**
```
Title: Checkered Shirt
Regular Price: $180
Category: New Arrivals
Image: Upload matching image
Rating: 4.5/5
```

**Product 4:**
```
Title: Sleeve Striped T-shirt
Regular Price: $160
Sale Price: $130
Category: New Arrivals
Image: Upload matching image
Rating: 4.5/5
```

### Step 3: Add Product Reviews (for ratings)

For each product, add a review via WP Admin → Products → [Product] → Reviews:

```sql
-- Or via WP CLI:
wp comment create --comment_post_ID=[product_id] --comment_content="Great product!" --comment_meta='{"rating":"5"}' --comment_type="review"
```

Or manually: Go to each product page on frontend, leave a review with appropriate star rating.

---

## 9. WORDPRESS CONFIGURATION

### Step 1: Set Static Front Page

```
WP Admin → Settings → Reading:
- Select "A static page"
- Homepage: Select "Home" (create this page first)
- Posts page: Select "Blog" (create this page too)
- Save Changes
```

### Step 2: Create the Home Page

```
WP Admin → Pages → Add New:
- Title: "Home"
- Template: Default template
- Publish
```

### Step 3: Set Site Title

```
WP Admin → Settings → General:
- Site Title: SHOP.CO
- Tagline: Find clothes that matches your style
- Save Changes
```

### Step 4: Activate Theme

```
WP Admin → Appearance → Themes:
- Find "ShopCO - Toposel Assignment"
- Click "Activate"
```

### Step 5: Fill in ACF Fields

```
WP Admin → Pages → Home → Edit:

ANNOUNCEMENT BAR:
- Show: ON
- Text: "Sign up and get 20% off to your first order."
- Link Text: "Sign Up Now"
- Link URL: #signup

HERO BANNER:
- Heading: "FIND CLOTHES THAT MATCHES YOUR STYLE"
- Description: "Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style."
- Button Text: "Shop Now"
- Button Link: /shop
- Image: [Upload hero model image]
- Stats:
  Row 1: "200+" | "International Brands"
  Row 2: "2,000+" | "High-Quality Products"
  Row 3: "30,000+" | "Happy Customers"

BRAND LOGOS:
- Row 1: [Versace logo] | "Versace"
- Row 2: [Zara logo] | "Zara"
- Row 3: [Gucci logo] | "Gucci"
- Row 4: [Prada logo] | "Prada"
- Row 5: [Calvin Klein logo] | "Calvin Klein"

NEW ARRIVALS:
- Section Title: "NEW ARRIVALS"
- Product Category: "New Arrivals"
- Number of Products: 4
- Button Text: "View All"
- Button Link: /shop/new-arrivals

→ Click UPDATE/PUBLISH
```

---

## 10. PERFORMANCE OPTIMIZATION

### Already Implemented:

| Optimization | Implementation |
|-------------|---------------|
| **No jQuery dependency** | Vanilla JS only |
| **Minimal CSS** | Single stylesheet, CSS variables |
| **Lazy loading images** | `loading="lazy"` on non-critical images |
| **Eager loading hero** | `loading="eager"` on hero image |
| **WordPress cleanup** | Removed emojis, generators, RSS feeds |
| **Block CSS removed** | Dequeued wp-block-library |
| **Preconnect fonts** | `<link rel="preconnect">` for Google Fonts |
| **Proper image dimensions** | Width/height attributes prevent CLS |
| **SVG icons** | No icon font libraries loaded |
| **Session-based dismissal** | Announcement bar uses sessionStorage |

### Bonus: Add to `functions.php` for Extra Performance

```php
/**
 * Add preload for critical assets
 */
function shopco_preload_assets() {
    echo '<link rel="preload" href="' . get_stylesheet_uri() . '" as="style">' . "\n";
}
add_action('wp_head', 'shopco_preload_assets', 1);

/**
 * Add async/defer to scripts
 */
function shopco_script_attributes($tag, $handle) {
    if ($handle === 'shopco-main') {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'shopco_script_attributes', 10, 2);
```

---

## 11. GITHUB REPO SETUP

### Repository Structure:

```
shopco-toposel/
├── README.md
├── .gitignore
├── wp-content/
│   └── themes/
│       └── shopco-theme/
│           ├── (all theme files listed above)
│           └── ...
└── screenshots/
    ├── frontend-mobile.png
    ├── admin-announcement.png
    ├── admin-hero.png
    ├── admin-brands.png
    └── admin-new-arrivals.png
```

### `.gitignore`:

```gitignore
# WordPress core
wp-admin/
wp-includes/
wp-*.php
index.php
license.txt
readme.html
xmlrpc.php

# WP Content (exclude everything except our theme)
wp-content/*
!wp-content/themes/
wp-content/themes/*
!wp-content/themes/shopco-theme/

# Uploads
wp-content/uploads/

# Plugins (mention in README to install)
wp-content/plugins/

# Config
wp-config.php

# System files
.DS_Store
Thumbs.db
*.log

# IDE
.vscode/
.idea/
*.swp
```

### `README.md`:

```markdown
# SHOP.CO — WordPress Mobile Homepage

> Toposel Assignment: Dynamic WordPress mobile homepage recreation 
> of the SHOP.CO Figma design using ACF + WooCommerce.

## 🖼️ Preview

![Mobile Preview](screenshots/frontend-mobile.png)

## 🚀 Quick Setup

### Prerequisites
- Local WP / XAMPP / MAMP
- PHP 8.0+
- MySQL 8.0+

### Installation

1. **Set up WordPress locally**
   ```bash
   # Using Local WP: Create new site "shopco"
   ```

2. **Copy theme**
   ```bash
   cp -r wp-content/themes/shopco-theme /path/to/wordpress/wp-content/themes/
   ```

3. **Install required plugins**
   - Advanced Custom Fields (Free) — WP Engine
   - WooCommerce — Automattic

4. **Activate theme**
   - WP Admin → Appearance → Themes → Activate "ShopCO"

5. **Create Home page**
   - Pages → Add New → Title: "Home" → Publish
   - Settings → Reading → Static page → Homepage: "Home"

6. **Add sample products in WooCommerce**
   - Create category "New Arrivals"
   - Add 4 products with images, prices, ratings

7. **Fill ACF fields**
   - Edit "Home" page
   - Fill in all section fields (announcement, hero, brands, new arrivals)

## 🏗️ Architecture

```
shopco-theme/
├── style.css              # All CSS + theme declaration
├── functions.php          # Setup, ACF registration, helpers
├── front-page.php         # Homepage template
├── header.php             # Head + announcement bar + header
├── footer.php             # Footer
├── template-parts/
│   ├── announcement-bar.php
│   ├── hero-banner.php
│   ├── brand-logos.php
│   └── new-arrivals.php
├── assets/js/main.js      # Vanilla JS
└── acf-json/              # ACF field exports
```

## 🎯 Dynamic Content (ACF Fields)

| Section | Editable Fields |
|---------|----------------|
| Announcement Bar | Text, link text, link URL, show/hide toggle |
| Hero Banner | Heading, description, button text/link, image, stats (repeater) |
| Brand Logos | Repeater: logo image + brand name |
| New Arrivals | Title, WooCommerce category selector, product count, button text/link |

## 📹 Video Demo
[Watch the screen recording](YOUR_LOOM_LINK_HERE)

## 🛠️ Tech Stack
- WordPress 6.x
- ACF (Advanced Custom Fields)
- WooCommerce
- Vanilla CSS (BEM methodology)
- Vanilla JavaScript
- Mobile-first responsive design
```

---

## 12. SCREEN RECORDING SCRIPT (3-5 minutes)

### Minute 0:00 – 0:30: Introduction
```
"Hi, I'm [Name]. This is my submission for the Toposel WordPress 
Developer assignment. I've recreated the SHOP.CO mobile homepage 
from the Figma design as a fully dynamic WordPress theme using 
ACF and WooCommerce. Let me walk you through it."
```

### Minute 0:30 – 1:30: Frontend Demo
```
1. Open browser at mobile viewport (390px width using DevTools)
2. Show the full page — scroll top to bottom slowly:
   - "Here's the announcement bar at the top — fully dynamic"
   - "The header with the SHOP.CO logo and navigation icons"
   - "Hero banner with heading, description, CTA button, and stats"
   - "Brand logos strip on black background"
   - "New Arrivals section pulling real products from WooCommerce"
3. Click the announcement bar close button — show it dismisses
4. Show it matches the Figma design side by side (optional)
```

### Minute 1:30 – 3:30: WordPress Admin Demo
```
1. Go to WP Admin → Pages → Home → Edit
2. SCROLL to ACF fields:

   "ANNOUNCEMENT BAR:"
   - "A business user can toggle it on/off"
   - Change the text live, save, show frontend update
   
   "HERO BANNER:"
   - "They can update the heading, description, button"
   - "Upload a new hero image"
   - "Add or remove stats using this repeater"
   
   "BRAND LOGOS:"
   - "This is a repeater — add a new brand, upload logo, done"
   - "Remove a brand by clicking the minus icon"
   
   "NEW ARRIVALS:"
   - "This is the key feature — the user selects a WooCommerce 
      product category from this dropdown"
   - "The products automatically pull their real title, price, 
      image, and rating from WooCommerce"
   - "If they want to change what shows, they just pick a 
      different category"
   
3. Show WooCommerce Products panel briefly:
   - "Here are the actual products with prices and images"
```

### Minute 3:30 – 4:30: Code Structure
```
1. Open VS Code / code editor
2. Show file structure briefly:
   - "Clean separation: template-parts for each section"
   - "ACF fields registered in PHP for version control"
   - "No hardcoded text anywhere — everything from get_field()"
   - "BEM class naming throughout"
   - "Performance: no jQuery, lazy loading, WordPress head cleanup"
```

### Minute 4:30 – 5:00: Closing
```
"To summarize:
- Pixel-perfect Figma recreation for mobile
- 100% dynamic content via ACF
- WooCommerce integration for real product data
- Clean, documented, performant code
- Business users can manage everything without touching code

Thank you for reviewing my submission."
```

---

## 13. COMPLETE EXECUTION TIMELINE

| Day | Task | Hours |
|-----|------|-------|
| **Day 1 (Morning)** | Environment setup: Local WP + WordPress + Plugins | 1h |
| **Day 1 (Afternoon)** | Theme scaffolding: Create all files, functions.php, ACF registration | 2h |
| **Day 1 (Evening)** | Build announcement bar + header HTML/CSS | 1.5h |
| **Day 2 (Morning)** | Build hero banner section (HTML/CSS/ACF) | 2h |
| **Day 2 (Afternoon)** | Build brand logos + new arrivals section | 2.5h |
| **Day 2 (Evening)** | WooCommerce setup: products, categories, reviews | 1.5h |
| **Day 3 (Morning)** | Testing: pixel-perfect adjustments, ACF field testing | 2h |
| **Day 3 (Afternoon)** | Performance audit, code cleanup, comments | 1h |
| **Day 3 (Evening)** | Screen recording + GitHub push + submission | 1.5h |
| **Total** | | **~15 hours** |

---

## 14. WHAT MAKES THIS "BEST IN THE WORLD"

### Things most candidates WON'T do (but you WILL):

1. **ACF fields registered via PHP** (not just GUI) — version controllable, portable
2. **ACF JSON sync** to `/acf-json/` — industry best practice
3. **WooCommerce real product data** — not fake ACF repeaters for products
4. **Discount badge auto-calculated** from regular/sale price
5. **Star rating helper function** — generates accessible SVG stars
6. **Session-based announcement dismissal** — persists during session
7. **Accessibility**: ARIA labels, roles, semantic HTML, `sr-only` class
8. **Performance cleanup**: removed WordPress bloat (emojis, block CSS, etc.)
9. **Custom image sizes** registered for optimal loading
10. **CSS custom properties** (design tokens) — easy to maintain
11. **BEM naming** throughout — professional code structure
12. **Preconnect** to Google Fonts for faster font loading
13. **Category selector ACF field** — business user picks category, products auto-populate
14. **Clear instructions in ACF field labels** — UX-friendly for non-developers
15. **Professional README** with setup instructions and architecture diagram

---

## 15. POTENTIAL QUESTIONS & ANSWERS

**Q: Why not use Elementor/Divi?**
A: The assignment asks for clean code structure. Page builders add bloat and don't demonstrate coding ability.

**Q: Why ACF over Gutenberg blocks?**
A: ACF provides a more intuitive, form-based editing experience for non-developers. It directly maps to the "business user" requirement.

**Q: Why register ACF fields in PHP instead of the GUI?**
A: PHP registration makes fields version-controllable, portable between environments, and doesn't require ACF Pro for JSON export.

**Q: Why WooCommerce for products?**
A: The assignment says "product details on the card should be as per actual product detail like price, image." WooCommerce provides real product architecture with prices, images, ratings, and categories — exactly what's needed.

---

This plan is exhaustive and production-ready. Every file, every line, every configuration step is documented. Follow it sequentially and you'll have a submission that stands out from every other candidate.