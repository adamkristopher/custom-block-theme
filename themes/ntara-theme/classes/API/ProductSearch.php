<?php
/**
 * Product Search REST API endpoint.
 *
 * @package Ntara\Ntara_Theme\API
 */

namespace Ntara\Ntara_Theme\API;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST API endpoint for live product search.
 */
class ProductSearch {

	/**
	 * Initialize the API endpoint.
	 *
	 * @return void
	 */
	public function init(): void {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
	}

	/**
	 * Register REST API routes.
	 *
	 * @return void
	 */
	public function register_routes(): void {
		register_rest_route( 'ntara/v1', '/products/search', [
			'methods'             => 'GET',
			'callback'            => [ $this, 'search_products' ],
			'permission_callback' => '__return_true',
			'args'                => [
				'q'     => [
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				],
				'limit' => [
					'default'           => 5,
					'sanitize_callback' => 'absint',
				],
			],
		] );

		register_rest_route( 'ntara/v1', '/products', [
			'methods'             => 'GET',
			'callback'            => [ $this, 'list_products' ],
			'permission_callback' => '__return_true',
			'args'                => [
				'sort'     => [
					'default'           => 'price-asc',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'category' => [
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'search'   => [
					'default'           => '',
					'sanitize_callback' => 'sanitize_text_field',
				],
				'per_page' => [
					'default'           => 9,
					'sanitize_callback' => 'absint',
				],
				'page'     => [
					'default'           => 1,
					'sanitize_callback' => 'absint',
				],
			],
		] );
	}

	/**
	 * Search products by title.
	 *
	 * @param \WP_REST_Request $request The REST request.
	 * @return \WP_REST_Response
	 */
	public function search_products( \WP_REST_Request $request ): \WP_REST_Response {
		global $wpdb;

		$search = $request->get_param( 'q' );
		$limit  = min( $request->get_param( 'limit' ), 10 );

		// Secure query with prepare().
		$results = $wpdb->get_results( $wpdb->prepare(
			"SELECT ID, post_title
			 FROM {$wpdb->posts}
			 WHERE post_type = 'product'
			 AND post_status = 'publish'
			 AND post_title LIKE %s
			 ORDER BY post_title ASC
			 LIMIT %d",
			'%' . $wpdb->esc_like( $search ) . '%',
			$limit
		) );

		$products = array_map( function( $post ) {
			$price = get_post_meta( $post->ID, '_price', true );
			$image = get_the_post_thumbnail_url( $post->ID, 'thumbnail' );

			return [
				'id'    => $post->ID,
				'title' => $post->post_title,
				'url'   => get_permalink( $post->ID ),
				'price' => $price ? '$' . number_format( (float) $price, 2 ) : null,
				'image' => $image ?: null,
			];
		}, $results );

		return new \WP_REST_Response( $products, 200 );
	}

	/**
	 * List products with sorting and filtering.
	 *
	 * @param \WP_REST_Request $request The REST request.
	 * @return \WP_REST_Response
	 */
	public function list_products( \WP_REST_Request $request ): \WP_REST_Response {
		$sort     = $request->get_param( 'sort' );
		$category = $request->get_param( 'category' );
		$search   = $request->get_param( 'search' );
		$per_page = min( $request->get_param( 'per_page' ), 24 );
		$page     = $request->get_param( 'page' );

		// Parse sort parameter.
		$order_map = [
			'price-asc'  => [ 'meta_key' => '_price', 'orderby' => 'meta_value_num', 'order' => 'ASC' ],
			'price-desc' => [ 'meta_key' => '_price', 'orderby' => 'meta_value_num', 'order' => 'DESC' ],
			'title-asc'  => [ 'orderby' => 'title', 'order' => 'ASC' ],
			'title-desc' => [ 'orderby' => 'title', 'order' => 'DESC' ],
			'name-asc'   => [ 'orderby' => 'title', 'order' => 'ASC' ],
			'name-desc'  => [ 'orderby' => 'title', 'order' => 'DESC' ],
		];

		$sort_args = $order_map[ $sort ] ?? $order_map['price-asc'];

		// Build query args.
		$args = [
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $per_page,
			'paged'          => $page,
			'orderby'        => $sort_args['orderby'],
			'order'          => $sort_args['order'],
		];

		if ( isset( $sort_args['meta_key'] ) ) {
			$args['meta_key'] = $sort_args['meta_key'];
		}

		// Filter by category.
		if ( $category ) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'product_category',
					'field'    => 'slug',
					'terms'    => $category,
				],
			];
		}

		// Search filter.
		if ( $search ) {
			$args['s'] = $search;
		}

		$query = new \WP_Query( $args );

		$products = array_map( function( $post ) {
			$price          = get_post_meta( $post->ID, '_price', true );
			$featured_image = get_the_post_thumbnail_url( $post->ID, 'medium' );

			return [
				'id'    => $post->ID,
				'title' => $post->post_title,
				'url'   => get_permalink( $post->ID ),
				'price' => $price ? '$' . number_format( (float) $price, 2 ) : null,
				'image' => $featured_image ?: null,
			];
		}, $query->posts );

		return new \WP_REST_Response( [
			'products'    => $products,
			'total'       => $query->found_posts,
			'total_pages' => $query->max_num_pages,
			'page'        => $page,
		], 200 );
	}
}
