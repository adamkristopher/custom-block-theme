# Ntara WordPress Code Challenge - Documentation

**Candidate:** Adam Carter
**Date:** January 2026
**Estimated Coding Time:** ~8 hours

---

## Project Overview

This project implements a custom WordPress theme for a product catalog/store layout. The theme displays products in a responsive grid with search, filtering, and sorting capabilities - all built without page builders or WooCommerce.

## Lighthouse Scores (Mobile)

| Metric | Score |
|--------|-------|
| Performance | 99 |
| Accessibility | 96 |
| Best Practices | 100 |
| SEO | 100 |

---

## Technical Approach & Decisions

### 1. Block Theme Architecture

**Decision:** Built as a WordPress Block Theme (Full Site Editing) rather than a classic PHP theme.

**Rationale:**
- **Performance:** Block themes render faster with less PHP overhead, contributing to the 99 Performance score
- **Future-proof:** Block themes are WordPress's direction; classic themes are legacy
- **Native SEO:** Built-in semantic HTML structure and JSON-LD schema support
- **Editor Experience:** Site layouts are editable in the WordPress admin without code changes
- **Reduced JavaScript:** No need for heavy JS frameworks; WordPress handles block rendering

### 2. Custom Post Type vs WooCommerce

**Decision:** Used a lightweight Custom Post Type (`product`) instead of WooCommerce.

**Rationale:**
- **Simplicity:** WooCommerce adds 50+ database tables and significant overhead for a display-only catalog
- **Performance:** Custom CPT queries are faster without WooCommerce's cart/checkout logic
- **Control:** Direct control over data structure and meta fields
- **Challenge Requirements:** Instructions specifically discouraged WooCommerce

**Implementation:**
```php
// classes/PostTypes/Products.php
register_post_type('product', [
    'public' => true,
    'show_in_rest' => true,  // Enable Gutenberg & REST API
    'hierarchical' => true,  // Parent/child products
    'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
]);
```

### 3. Database Queries with $wpdb->prepare()

**Decision:** Used `$wpdb->prepare()` for all custom database queries in the REST API endpoints.

**Rationale:**
- **SQL Injection Prevention:** Prepared statements escape all user input
- **WordPress Standard:** Following WordPress coding standards for database access
- **Performance:** Direct queries are faster than WP_Query for simple lookups

**Implementation:**
```php
// classes/API/ProductSearch.php
$results = $wpdb->get_results($wpdb->prepare(
    "SELECT ID, post_title FROM {$wpdb->posts}
     WHERE post_type = 'product'
     AND post_status = 'publish'
     AND post_title LIKE %s
     ORDER BY post_title ASC
     LIMIT %d",
    '%' . $wpdb->esc_like($search) . '%',
    $limit
));
```

### 4. REST API for Live Search & Sorting

**Decision:** Created custom REST API endpoints for search and product listing.

**Rationale:**
- **User Experience:** Instant search results without page reloads
- **Performance:** Lightweight JSON responses (no full HTML)
- **Separation of Concerns:** API handles data, JavaScript handles UI
- **Cacheable:** REST responses can be cached by browser or CDN

**Endpoints:**
| Endpoint | Purpose |
|----------|---------|
| `GET /wp-json/ntara/v1/products/search?q=` | Live search with typeahead |
| `GET /wp-json/ntara/v1/products?sort=&category=` | Filtered/sorted product listing |

### 5. Vanilla JavaScript (No Framework)

**Decision:** Used vanilla JavaScript with module pattern instead of React/Vue/jQuery.

**Rationale:**
- **Performance:** No framework overhead (React alone is 40KB+ gzipped)
- **Simplicity:** Features required (debounced search, DOM updates) don't need a framework
- **Lighthouse Scores:** Minimal JS bundle contributes to 99 Performance score
- **Maintainability:** Standard JS is readable by any developer

**Implementation Pattern:**
```javascript
const LiveSearch = {
    debounceMs: 300,
    init() { /* ... */ },
    async fetchResults(query) { /* ... */ },
    renderResults(products) { /* ... */ },
};
```

### 6. Composer Autoloading with PSR-4

**Decision:** Used Composer for PHP class autoloading with PSR-4 standard.

**Rationale:**
- **Organization:** Classes organized by responsibility (PostTypes, Taxonomies, API)
- **No Manual Includes:** No `require_once` statements scattered through code
- **Industry Standard:** PSR-4 is the PHP community standard
- **Scalability:** Easy to add new classes without modifying autoloader

**Structure:**
```
classes/
├── Config.php          # Static configuration class
├── Theme.php           # Main bootstrap (singleton)
├── API/
│   └── ProductSearch.php
├── PostTypes/
│   └── Products.php
└── Taxonomies/
    └── ProductCategory.php
```

### 7. Static Configuration Class

**Decision:** Created a static `Config` class for theme constants and utilities.

**Rationale:**
- **Single Source of Truth:** Version, text domain, paths in one location
- **Type Safety:** Constants prevent typos (`Config::VERSION` vs `'1.0.0'`)
- **IDE Support:** Autocomplete for all configuration values
- **Easy Updates:** Change version/paths in one file

**Usage:**
```php
Config::VERSION        // '1.1.0'
Config::TEXT_DOMAIN    // 'ntara-theme'
Config::asset('main.js')  // Full URL to built asset
Config::path('blocks')    // Absolute filesystem path
```

### 8. Component-Based CSS Architecture

**Decision:** Organized CSS as reusable components in separate files.

**Rationale:**
- **Maintainability:** Each component's styles are isolated
- **Reusability:** Components can be used across templates
- **Performance:** Only load CSS for components actually used
- **Developer Experience:** Easy to find and modify styles

**Structure:**
```
components/
├── search/
│   └── search.css      # Search input, live results dropdown
├── sort-filter/
│   └── sort-filter.css # Sort dropdown component
├── sidebar/
│   └── sidebar.css     # Sidebar layout and widgets
└── pagination/
    └── pagination.css  # Pagination links
```

### 9. Block-Based Templates

**Decision:** Used block templates (HTML files) for all page layouts.

**Rationale:**
- **Visual Editing:** Layouts editable in WordPress Site Editor
- **Consistency:** Same components render in editor and frontend
- **Performance:** Pre-rendered HTML, minimal PHP processing
- **Flexibility:** Non-developers can adjust layouts

**Templates:**
| Template | Purpose |
|----------|---------|
| `archive-product.html` | Product listing page with sidebar |
| `taxonomy-product_category.html` | Category archive (inherits query) |
| `search.html` | Search results page |
| `single-product.html` | Individual product detail |

### 10. Dynamic JSON-LD Structured Data (Schema.org)

**Decision:** Implemented dynamic JSON-LD structured data for products using Schema.org vocabulary.

**Rationale:**
- **SEO:** Search engines use structured data to understand page content (contributes to 100 SEO score)
- **Rich Snippets:** Enables product information in search results (price, availability, images)
- **Standards Compliance:** Schema.org is the universal vocabulary supported by Google, Bing, Yahoo
- **Dynamic:** Product data (title, price, image, SKU) pulled from WordPress at render time

**Implementation:**
```php
// schema/product-schema.php
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => get_the_title(),
    'image' => get_the_post_thumbnail_url($post_id, 'large'),
    'sku' => get_post_meta($post_id, '_sku', true),
    'offers' => [
        '@type' => 'Offer',
        'price' => get_post_meta($post_id, '_price', true),
        'priceCurrency' => 'USD',
    ],
];
```

**Output (in page head):**
```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Brown Oxford",
    "sku": "BOX-004",
    "offers": { "@type": "Offer", "price": "40.00", "priceCurrency": "USD" }
}
</script>
```

### 11. PHP-to-JavaScript Data Localization

**Decision:** Used `wp_localize_script()` to pass PHP variables to frontend JavaScript.

**Rationale:**
- **Security:** No hardcoded URLs or sensitive data in JavaScript files
- **Dynamic Configuration:** REST API URLs generated by WordPress functions
- **Nonce Support:** CSRF protection for authenticated requests
- **Environment Agnostic:** URLs work in any environment (local, staging, production)

**Implementation:**
```php
// classes/Theme.php
wp_localize_script('ntara-main', 'ntaraTheme', [
    'restUrl'   => rest_url('ntara/v1/'),
    'restNonce' => wp_create_nonce('wp_rest'),
    'homeUrl'   => home_url('/'),
    'ajaxUrl'   => admin_url('admin-ajax.php'),
]);
```

**Usage in JavaScript:**
```javascript
// src/js/main.js
const response = await fetch(
    `${ntaraTheme.restUrl}products/search?q=${query}`
);
```

**Benefits:**
- REST URLs automatically include site path (works in subdirectory installs)
- Nonce available for authenticated API calls
- No JavaScript changes needed when moving between environments

---

## Features Implemented

### Required Features
- [x] Custom WordPress theme (no page builders)
- [x] Header, left sidebar, product grid, footer layout
- [x] Responsive design (mobile-first)
- [x] Products via Custom Post Type
- [x] Product cards with image, name, price, "View More" button
- [x] Pagination with paged URLs (`/products/page/2/`)
- [x] Search functionality
- [x] Sorting (price low-high, high-low, A-Z, Z-A)
- [x] Category filtering

### Bonus Features
- [x] Live search with debounced typeahead
- [x] AJAX sorting without page reload
- [x] Excellent Lighthouse scores (99/96/100/100)
- [x] REST API endpoints
- [x] JSON-LD structured data (Schema.org) for SEO
- [x] PHP-to-JS data localization for dynamic configuration
- [x] Docker development environment
- [x] Automated seed script for sample data

---

## AI Usage Disclosure

As permitted by the challenge instructions, AI tools (Claude) were used to:

1. **Accelerate boilerplate code** - Initial class structure, DocBlocks
2. **Debug Docker configuration** - Container networking issues
3. **CSS refinements** - Component styling consistency
4. **Documentation** - This document's structure and formatting

All architectural decisions, code patterns, and implementation approaches are my own. AI was used as a productivity tool, similar to IDE autocomplete or Stack Overflow, not as a replacement for understanding the code.

---

## Setup Instructions

See `README.md` for complete setup instructions. Quick start:

```bash
# Clone and start Docker
git clone <repository>
cd wordpress-tests-environment
cp .env.example .env
docker compose up -d

# Install dependencies and build
cd themes/ntara-theme
composer install
npm install
npm run production

# Activate theme and seed data
docker compose run --rm wpcli theme activate ntara-theme
npm run seed
```

Visit `http://localhost:8080/products/` to view the product catalog.

---

## File Structure

```
ntara-theme/
├── classes/                 # PHP classes (PSR-4 autoloaded)
│   ├── API/                 # REST API endpoints
│   ├── PostTypes/           # Custom post type registrations
│   ├── Taxonomies/          # Custom taxonomy registrations
│   ├── Config.php           # Theme configuration
│   └── Theme.php            # Main bootstrap
├── templates/               # Block theme templates
├── parts/                   # Template parts (header, footer, sidebar)
├── blocks/                  # Custom Gutenberg blocks
├── components/              # Component CSS files
├── src/                     # Source files (JS, CSS)
├── build/                   # Compiled assets
├── scripts/                 # Utility scripts (seed, setup)
└── functions.php            # Autoloader initialization
```

---

## Contact

Adam Carter
adamkristopher@gmail.com
