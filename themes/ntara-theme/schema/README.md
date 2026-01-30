# Schema.org Structured Data Templates

JSON-LD templates for structured data to improve SEO and enable rich search results.

## Files

| File | Description |
|------|-------------|
| `product.json` | Template with placeholder variables |
| `product-example.json` | Complete example with real values |

## Product Schema

Based on [schema.org/Product](https://schema.org/Product).

### Required Fields

| Field | Description |
|-------|-------------|
| `name` | Product name |
| `image` | Product image URL(s) |
| `offers.price` | Product price |
| `offers.priceCurrency` | Currency code (USD, EUR, etc.) |

### Recommended Fields

| Field | Description |
|-------|-------------|
| `description` | Product description |
| `sku` | Stock Keeping Unit |
| `brand.name` | Brand name |
| `offers.availability` | Stock status |
| `aggregateRating` | Average rating and review count |

### Availability Values

```
https://schema.org/InStock
https://schema.org/OutOfStock
https://schema.org/PreOrder
https://schema.org/BackOrder
https://schema.org/Discontinued
https://schema.org/LimitedAvailability
```

### Item Condition Values

```
https://schema.org/NewCondition
https://schema.org/UsedCondition
https://schema.org/RefurbishedCondition
https://schema.org/DamagedCondition
```

## Usage in WordPress

Output in `<head>` via `wp_head` hook:

```php
add_action( 'wp_head', function () {
    if ( ! is_singular( 'product' ) ) {
        return;
    }

    $product_id = get_the_ID();

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => get_the_title(),
        'description' => get_the_excerpt(),
        'image'       => get_the_post_thumbnail_url( $product_id, 'large' ),
        'sku'         => get_post_meta( $product_id, '_sku', true ),
        'offers'      => [
            '@type'         => 'Offer',
            'price'         => get_post_meta( $product_id, '_price', true ),
            'priceCurrency' => 'USD',
            'availability'  => 'https://schema.org/InStock',
            'url'           => get_permalink(),
        ],
    ];

    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>';
} );
```

## Validation

Test structured data at:
- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema.org Validator](https://validator.schema.org/)

## References

- [Schema.org Product](https://schema.org/Product)
- [Schema.org Offer](https://schema.org/Offer)
- [Google Product Structured Data](https://developers.google.com/search/docs/appearance/structured-data/product)
