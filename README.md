# Ntara WordPress Code Challenge

A custom WordPress block theme for a product catalog with search, filtering, and sorting capabilities.

**[View Approach Documentation](themes/ntara-theme/DOCUMENTATION.md)** - Detailed explanation of technical decisions and methodology.

## Lighthouse Scores (Mobile)

| Performance | Accessibility | Best Practices | SEO |
|:-----------:|:-------------:|:--------------:|:---:|
| 99 | 96 | 100 | 100 |

## Requirements

- Docker & Docker Compose
- Node.js 18+
- Composer

## Quick Start

### 1. Clone and Configure

```bash
git clone git@github.com:adamkristopher/custom-block-theme.git
cd custom-block-theme

# Copy environment file (adjust port if needed)
cp .env.example .env
```

### 2. Start Docker

```bash
docker compose up -d
```

Wait ~30 seconds for WordPress to initialize.

### 3. Install Dependencies & Build

```bash
cd themes/ntara-theme

# PHP dependencies
composer install

# Node dependencies
npm install

# Build assets
npm run production
```

### 4. Activate Theme

```bash
docker compose run --rm wpcli theme activate ntara-theme
```

### 5. Product Images

Product images are included in the `images/Shoe Images/` directory.

### 6. Seed Sample Products

```bash
npm run seed
```

### 7. View the Site

Open http://localhost:8080/products/

---

## Configuration

Environment variables are defined in `.env` (copy from `.env.example`):

| Variable | Default | Description |
|----------|---------|-------------|
| `WORDPRESS_PORT` | `8080` | Port for WordPress |
| `MYSQL_USER` | `wordpress` | Database username |
| `MYSQL_PASSWORD` | `wordpress` | Database password |

To use a different port:
```bash
# Edit .env
WORDPRESS_PORT=3000

# Restart containers
docker compose down && docker compose up -d
```

---

## NPM Scripts

| Command | Description |
|---------|-------------|
| `npm run dev` | Watch mode (Tailwind + wp-scripts) |
| `npm run production` | Build for production |
| `npm run seed` | Seed sample products |
| `npm run seed:reset` | Delete products and re-seed |

---

## Project Structure

```
custom-block-theme/
├── docker-compose.yml       # Docker environment
├── .env.example             # Environment template
├── images/                  # Product images for seeding
│   └── Shoe Images/
└── themes/
    └── ntara-theme/
        ├── classes/         # PHP classes (PSR-4 autoloaded)
        │   ├── API/         # REST API endpoints
        │   ├── PostTypes/   # Custom post types
        │   ├── Taxonomies/  # Custom taxonomies
        │   ├── Config.php   # Theme configuration
        │   └── Theme.php    # Main bootstrap
        ├── templates/       # Block theme templates
        ├── parts/           # Template parts (header, footer, sidebar)
        ├── blocks/          # Custom Gutenberg blocks
        ├── components/      # Component CSS
        ├── src/             # Source JS & CSS
        ├── build/           # Compiled assets
        ├── scripts/         # Seed & setup scripts
        └── DOCUMENTATION.md # Approach & methodology
```

---

## Features

### Core
- Custom Post Type for products (no WooCommerce)
- Hierarchical product categories
- Responsive grid layout with sidebar
- Pagination with paged URLs

### Search & Filtering
- Live search with typeahead (debounced)
- Sort by price (low-high, high-low) or name (A-Z, Z-A)
- Category filtering
- REST API endpoints for AJAX operations

### Technical
- Block theme (Full Site Editing)
- PSR-4 autoloading via Composer
- Tailwind CSS for styling
- Vanilla JavaScript (no frameworks)
- `$wpdb->prepare()` for secure queries

---

## REST API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/wp-json/ntara/v1/products/search?q=` | GET | Live search |
| `/wp-json/ntara/v1/products?sort=&category=` | GET | Filtered listing |

---

## WP-CLI Commands

```bash
# Run any WP-CLI command
docker compose run --rm wpcli <command>

# Examples
docker compose run --rm wpcli plugin list
docker compose run --rm wpcli post list --post_type=product
docker compose run --rm wpcli option get siteurl
```

---

## Troubleshooting

### Port already in use
Edit `.env` and change `WORDPRESS_PORT`, then restart Docker.

### Styles not loading
Rebuild assets: `npm run production`

### Products not showing
Run seed script: `npm run seed`

### Database connection error
Wait 30 seconds after `docker compose up` for MySQL to initialize.

---

## License

GPL-2.0-or-later
