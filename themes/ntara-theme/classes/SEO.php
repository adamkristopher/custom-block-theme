<?php
/**
 * SEO functionality.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme;

use Ntara\Ntara_Theme\PostTypes\Products;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SEO class for meta descriptions and structured data.
 */
class SEO {

	/**
	 * Initialize SEO hooks.
	 *
	 * @return void
	 */
	public function init(): void {
		add_action( 'wp_head', [ $this, 'output_meta_description' ], 1 );
		add_action( 'wp_head', [ $this, 'output_product_schema' ], 2 );
	}

	/**
	 * Output meta description tag.
	 *
	 * @return void
	 */
	public function output_meta_description(): void {
		$description = $this->get_meta_description();

		if ( $description ) {
			printf(
				'<meta name="description" content="%s">' . "\n",
				esc_attr( $description )
			);
		}
	}

	/**
	 * Get meta description based on current page.
	 *
	 * @return string
	 */
	private function get_meta_description(): string {
		if ( is_front_page() ) {
			return get_bloginfo( 'description' ) ?: 'Shop quality products at Ntara. Browse our collection of shoes, clothing, and accessories.';
		}

		if ( is_singular( Products::SLUG ) ) {
			$excerpt = get_the_excerpt();
			if ( $excerpt ) {
				return wp_strip_all_tags( $excerpt );
			}
			$price = get_post_meta( get_the_ID(), '_price', true );
			return sprintf(
				'%s - $%s. Shop now at Ntara.',
				get_the_title(),
				number_format( (float) $price, 2 )
			);
		}

		if ( is_post_type_archive( Products::SLUG ) ) {
			return 'Browse our full collection of products. Quality shoes, clothing, and accessories at great prices.';
		}

		if ( is_tax( 'product_category' ) ) {
			$term = get_queried_object();
			return sprintf(
				'Shop %s at Ntara. Browse our selection and find great deals.',
				$term->name
			);
		}

		if ( is_singular() ) {
			$excerpt = get_the_excerpt();
			if ( $excerpt ) {
				return wp_strip_all_tags( $excerpt );
			}
		}

		if ( is_archive() ) {
			return get_the_archive_description() ?: '';
		}

		return '';
	}

	/**
	 * Output product JSON-LD schema.
	 *
	 * @return void
	 */
	public function output_product_schema(): void {
		if ( ! is_singular( Products::SLUG ) ) {
			return;
		}

		$post_id     = get_the_ID();
		$price       = get_post_meta( $post_id, '_price', true );
		$sale_price  = get_post_meta( $post_id, '_sale_price', true );
		$sku         = get_post_meta( $post_id, '_sku', true );
		$image       = get_the_post_thumbnail_url( $post_id, 'large' );
		$categories  = get_the_terms( $post_id, 'product_category' );
		$category    = $categories && ! is_wp_error( $categories ) ? $categories[0]->name : '';

		$schema = [
			'@context'    => 'https://schema.org',
			'@type'       => 'Product',
			'name'        => get_the_title(),
			'description' => wp_strip_all_tags( get_the_excerpt() ?: get_the_content() ),
			'image'       => $image ?: '',
			'sku'         => $sku ?: '',
			'brand'       => [
				'@type' => 'Brand',
				'name'  => 'Ntara',
			],
			'offers'      => [
				'@type'           => 'Offer',
				'url'             => get_permalink(),
				'priceCurrency'   => 'USD',
				'price'           => $sale_price ? (float) $sale_price : (float) $price,
				'availability'    => 'https://schema.org/InStock',
				'itemCondition'   => 'https://schema.org/NewCondition',
				'seller'          => [
					'@type' => 'Organization',
					'name'  => 'Ntara',
				],
			],
		];

		// Add category if available.
		if ( $category ) {
			$schema['category'] = $category;
		}

		// Add sale price as original price if on sale.
		if ( $sale_price && $price ) {
			$schema['offers']['priceValidUntil'] = gmdate( 'Y-12-31' );
		}

		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT )
		);
	}
}
