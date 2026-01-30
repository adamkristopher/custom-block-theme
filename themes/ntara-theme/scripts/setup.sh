#!/bin/bash
#
# Initial Setup Script
# Waits for WordPress, activates theme, and seeds products
#
# Usage: docker compose --profile setup up setup
#

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration (can be overridden via environment variables)
IMAGE_DIR="${SEED_IMAGE_DIR:-/var/www/html/wp-content/seed-images/Shoe Images}"
WP_PORT="${WORDPRESS_PORT:-8080}"

echo -e "${YELLOW}Waiting for WordPress to be ready...${NC}"

# Wait for WordPress to be accessible
max_attempts=30
attempt=0
until wp core is-installed --allow-root 2>/dev/null; do
    attempt=$((attempt + 1))
    if [ $attempt -ge $max_attempts ]; then
        echo -e "${RED}WordPress not ready after $max_attempts attempts. Exiting.${NC}"
        exit 1
    fi
    echo -e "${YELLOW}Attempt $attempt/$max_attempts - WordPress not ready yet...${NC}"
    sleep 5
done

echo -e "${GREEN}WordPress is ready!${NC}"

# Activate theme
echo -e "${YELLOW}Activating ntara-theme...${NC}"
wp theme activate ntara-theme --allow-root
echo -e "${GREEN}Theme activated!${NC}"

# Check if products already exist
PRODUCT_COUNT=$(wp post list --post_type=product --format=count --allow-root 2>/dev/null || echo "0")

if [ "$PRODUCT_COUNT" -gt "0" ]; then
    echo -e "${YELLOW}Found $PRODUCT_COUNT existing products. Skipping seed.${NC}"
    echo -e "${YELLOW}Run 'npm run seed:reset' to re-seed with fresh data.${NC}"
else
    # Run seed
    echo -e "${YELLOW}Seeding products...${NC}"

    # Create Shoes category
    SHOES_TERM_ID=$(wp term list product_category --name="Shoes" --field=term_id --allow-root 2>/dev/null || echo "")
    if [ -z "$SHOES_TERM_ID" ]; then
        SHOES_TERM_ID=$(wp term create product_category "Shoes" --slug=shoes --porcelain --allow-root)
        echo -e "${GREEN}Created Shoes category (ID: $SHOES_TERM_ID)${NC}"
    fi

    # Product data
    declare -a PRODUCTS=(
        "Teal High-Top Sneaker|29.95|THS-001|istockphoto-495204892-612x612.jpg"
        "Blue Running Shoes|30.00|BRS-002|istockphoto-1249496770-612x612.jpg"
        "Colorful Sneaker|62.00|CFS-003|pair-of-colorful-sports-shoes-for-active-lifestyle-png.png"
        "Brown Oxford|40.00|BOX-004|istockphoto-523113015-612x612.jpg"
        "White Infant Shoes|10.00|WIS-005|white-cross-christening-baptism-baby-shoes.webp"
        "Gray Running Sneaker|49.00|GRS-006|running-shoes-new-unbranded-sneakers-trainers-white-43240434.webp"
        "Tan Leather Sneaker|26.00|TLS-007|25-001-12_main_1.webp"
        "Black Canvas Sneaker|10.00|BCS-008|istockphoto-166000301-612x612.jpg"
        "Brown Slip-On Dress Shoe|68.00|SDS-009|brown_genuine_leather_slip-on-shoes_44241_brown_1.webp"
        "Red Chuck Taylor|52.00|RCT-010|depositphotos_9473512-stock-photo-vintage-red-shoes.jpg"
        "Red Stiletto|27.00|RST-011|depositphotos_11194329-stock-photo-high-heel-shoes.jpg"
        "Pink Walking Sneaker|41.00|PWS-012|istockphoto-1168124826-612x612.jpg"
    )

    for product_data in "${PRODUCTS[@]}"; do
        IFS='|' read -r name price sku image_file <<< "$product_data"

        # Import image
        ATTACHMENT_ID=$(wp media import "$IMAGE_DIR/$image_file" --title="$name" --porcelain --allow-root 2>/dev/null || echo "")

        if [ -z "$ATTACHMENT_ID" ]; then
            echo -e "${RED}Failed to import image for '$name'${NC}"
            continue
        fi

        # Create product
        POST_ID=$(wp post create \
            --post_type=product \
            --post_title="$name" \
            --post_status=publish \
            --post_content="High-quality $name. Perfect for any occasion." \
            --post_excerpt="$name - \$$price" \
            --porcelain \
            --allow-root)

        # Set meta
        wp post meta update "$POST_ID" _thumbnail_id "$ATTACHMENT_ID" --allow-root > /dev/null
        wp post meta update "$POST_ID" _price "$price" --allow-root > /dev/null
        wp post meta update "$POST_ID" _sku "$sku" --allow-root > /dev/null
        wp post term set "$POST_ID" product_category shoes --allow-root > /dev/null

        echo -e "${GREEN}Created: $name (ID: $POST_ID)${NC}"
    done

    # Flush rewrite rules
    wp rewrite flush --allow-root > /dev/null
    echo -e "${GREEN}Seed complete!${NC}"
fi

echo -e "${GREEN}========================================${NC}"
echo -e "${GREEN}Setup complete!${NC}"
echo -e "${GREEN}View site at: http://localhost:${WP_PORT}${NC}"
echo -e "${GREEN}View products at: http://localhost:${WP_PORT}/products/${NC}"
echo -e "${GREEN}========================================${NC}"
