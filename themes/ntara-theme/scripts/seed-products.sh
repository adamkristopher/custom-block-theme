#!/bin/bash
#
# Seed Products Script
# Imports product images and creates product posts with meta data
#
# Usage: npm run seed (from theme directory)
#        npm run seed:reset (delete existing products first)
#

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# WP-CLI command prefix for Docker
WPCLI="docker compose run --rm wpcli"

# Image source directory (mounted in Docker)
# Can be overridden via SEED_IMAGE_DIR environment variable
IMAGE_DIR="${SEED_IMAGE_DIR:-/var/www/html/wp-content/seed-images/Shoe Images}"

# WordPress port (from .env or default)
WP_PORT="${WORDPRESS_PORT:-8080}"

# Parse arguments
RESET=false
for arg in "$@"; do
    case $arg in
        --reset)
            RESET=true
            shift
            ;;
    esac
done

echo -e "${YELLOW}Starting product seed...${NC}"

# Handle reset flag
if [ "$RESET" = true ]; then
    echo -e "${YELLOW}Resetting: Deleting existing products and media...${NC}"

    # Get all product IDs
    PRODUCT_IDS=$($WPCLI post list --post_type=product --field=ID --format=csv 2>/dev/null || echo "")

    if [ -n "$PRODUCT_IDS" ]; then
        for pid in $PRODUCT_IDS; do
            # Get and delete the featured image attachment
            THUMB_ID=$($WPCLI post meta get "$pid" _thumbnail_id 2>/dev/null || echo "")
            if [ -n "$THUMB_ID" ]; then
                $WPCLI post delete "$THUMB_ID" --force > /dev/null 2>&1 || true
            fi
            # Delete the product
            $WPCLI post delete "$pid" --force > /dev/null 2>&1 || true
        done
        echo -e "${GREEN}Deleted existing products and media${NC}"
    else
        echo -e "${YELLOW}No existing products to delete${NC}"
    fi
fi

# Create Shoes category if it doesn't exist
echo -e "${YELLOW}Creating product categories...${NC}"
SHOES_TERM_ID=$($WPCLI term list product_category --name="Shoes" --field=term_id 2>/dev/null || echo "")

if [ -z "$SHOES_TERM_ID" ]; then
    SHOES_TERM_ID=$($WPCLI term create product_category "Shoes" --slug=shoes --porcelain)
    echo -e "${GREEN}Created Shoes category (ID: $SHOES_TERM_ID)${NC}"
else
    echo -e "${GREEN}Shoes category already exists (ID: $SHOES_TERM_ID)${NC}"
fi

# Product data array: "name|price|sku|image_file"
PRODUCTS=(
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

echo -e "${YELLOW}Creating ${#PRODUCTS[@]} products...${NC}"

for product_data in "${PRODUCTS[@]}"; do
    # Parse product data
    IFS='|' read -r name price sku image_file <<< "$product_data"

    # Check if product already exists by SKU
    EXISTING_ID=$($WPCLI post list --post_type=product --meta_key=_sku --meta_value="$sku" --field=ID 2>/dev/null || echo "")

    if [ -n "$EXISTING_ID" ]; then
        echo -e "${YELLOW}Skipping '$name' - already exists (ID: $EXISTING_ID)${NC}"
        continue
    fi

    # Import image and get attachment ID
    echo -e "${YELLOW}Importing image: $image_file${NC}"
    ATTACHMENT_ID=$($WPCLI media import "$IMAGE_DIR/$image_file" --title="$name" --porcelain 2>/dev/null || echo "")

    if [ -z "$ATTACHMENT_ID" ]; then
        echo -e "${RED}Failed to import image for '$name'${NC}"
        continue
    fi

    # Create product post
    POST_ID=$($WPCLI post create \
        --post_type=product \
        --post_title="$name" \
        --post_status=publish \
        --post_content="High-quality $name. Perfect for any occasion." \
        --post_excerpt="$name - \$$price" \
        --porcelain)

    if [ -z "$POST_ID" ]; then
        echo -e "${RED}Failed to create product '$name'${NC}"
        continue
    fi

    # Set featured image
    $WPCLI post meta update "$POST_ID" _thumbnail_id "$ATTACHMENT_ID" > /dev/null

    # Set product meta
    $WPCLI post meta update "$POST_ID" _price "$price" > /dev/null
    $WPCLI post meta update "$POST_ID" _sku "$sku" > /dev/null

    # Assign to Shoes category
    $WPCLI post term set "$POST_ID" product_category shoes > /dev/null

    echo -e "${GREEN}Created: $name (ID: $POST_ID, Price: \$$price, SKU: $sku)${NC}"
done

# Flush rewrite rules
echo -e "${YELLOW}Flushing rewrite rules...${NC}"
$WPCLI rewrite flush > /dev/null

echo -e "${GREEN}Seed complete!${NC}"
echo -e "${GREEN}View products at: http://localhost:${WP_PORT}/products/${NC}"
