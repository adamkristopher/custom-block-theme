# Ntara WordPress Code Challenge

A custom WordPress block theme for a product catalog with live search, filtering, and sorting.

## Project Structure

```
wordpress-tests-environment/
├── themes/ntara-theme/          # Main theme directory
│   ├── classes/                 # PHP classes (PSR-4 autoloaded)
│   │   ├── API/                 # REST API endpoints
│   │   ├── PostTypes/           # Custom post types
│   │   ├── Taxonomies/          # Custom taxonomies
│   │   ├── Config.php           # Static configuration
│   │   └── Theme.php            # Main bootstrap (singleton)
│   ├── templates/               # Block theme templates (HTML)
│   ├── parts/                   # Template parts (header, footer, sidebar)
│   ├── blocks/                  # Custom Gutenberg blocks
│   ├── components/              # Component CSS files
│   ├── src/js/                  # Frontend JavaScript
│   ├── src/css/                 # Tailwind CSS source
│   ├── build/                   # Compiled assets
│   └── scripts/                 # Shell scripts (seed, setup)
├── images/                      # Product images for seeding
├── docker-compose.yml           # Docker environment
└── .env                         # Environment configuration
```

## Tech Stack

- **WordPress 6.7** - Block theme (Full Site Editing)
- **PHP 8.x** - PSR-4 autoloading via Composer
- **Tailwind CSS** - Utility-first styling
- **Vanilla JavaScript** - No frameworks
- **Docker** - Local development environment
- **MariaDB** - Database

## Key Commands

```bash
# Start Docker environment
docker compose up -d

# Install dependencies (from themes/ntara-theme/)
composer install
npm install

# Build assets
npm run production      # Full build
npm run dev            # Watch mode

# Seed products
npm run seed           # Add sample products
npm run seed:reset     # Reset and re-seed

# WP-CLI
docker compose run --rm wpcli <command>
```

## Architecture Patterns

### PHP Classes
- **Namespace:** `Ntara\Ntara_Theme`
- **Autoloading:** Composer PSR-4 from `classes/`
- **Config:** Static `Config` class for constants and paths
- **Theme:** Singleton pattern in `Theme.php`

### REST API
- **Base URL:** `/wp-json/ntara/v1/`
- **Endpoints:**
  - `GET /products/search?q=` - Live search
  - `GET /products?sort=&category=` - Filtered listing
- **Security:** `$wpdb->prepare()` for all queries

### JavaScript
- Module pattern (LiveSearch, ProductSort, MobileNav)
- Data from PHP via `wp_localize_script()` → `ntaraTheme` global
- Debounced inputs, fetch API for REST calls

### CSS
- Component files in `components/{name}/{name}.css`
- Auto-enqueued by Theme.php
- Tailwind for utilities, custom CSS for components

## Custom Post Types

| Type | Slug | Archive |
|------|------|---------|
| Products | `product` | `/products/` |
| Product Category | `product_category` | `/product-category/{slug}/` |

## Environment Variables

Defined in `.env` (copy from `.env.example`):
- `WORDPRESS_PORT` - Default: 8080
- `MYSQL_*` - Database credentials
- `SEED_IMAGE_DIR` - Docker path for product images

## Common Tasks

### Adding a new PHP class
1. Create file in `classes/` with proper namespace
2. Run `composer dump-autoload`
3. Instantiate in `Theme.php` if needed

### Adding a new block
1. Create folder in `blocks/{block-name}/`
2. Add `block.json`, `render.php`, `style.css`
3. Blocks auto-register from `block.json`

### Adding a new template
1. Create HTML file in `templates/`
2. Use WordPress block markup
3. Reference parts with `<!-- wp:template-part {"slug":"name"} /-->`

### Modifying REST API
- Edit `classes/API/ProductSearch.php`
- Register new routes in `register_routes()`
- Use `$wpdb->prepare()` for queries

## Code Style

- WordPress Coding Standards for PHP
- ESLint defaults for JavaScript
- Tabs for indentation in PHP
- Always escape output: `esc_html()`, `esc_attr()`, `esc_url()`
