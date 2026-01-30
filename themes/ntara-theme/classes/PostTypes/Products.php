<?php
/**
 * Products custom post type.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Products post type registration.
 */
class Products {

	/**
	 * Post type slug.
	 *
	 * @var string
	 */
	public const SLUG = 'product';

	/**
	 * Initialize the post type.
	 *
	 * @return void
	 */
	public function init(): void {
		add_action( 'init', [ $this, 'register' ] );
		add_action( 'init', [ $this, 'register_meta' ] );
	}

	/**
	 * Register the post type.
	 *
	 * @return void
	 */
	public function register(): void {
		$labels = [
			'name'                  => _x( 'Products', 'Post type general name', 'ntara-theme' ),
			'singular_name'         => _x( 'Product', 'Post type singular name', 'ntara-theme' ),
			'menu_name'             => _x( 'Products', 'Admin Menu text', 'ntara-theme' ),
			'name_admin_bar'        => _x( 'Product', 'Add New on Toolbar', 'ntara-theme' ),
			'add_new'               => __( 'Add New', 'ntara-theme' ),
			'add_new_item'          => __( 'Add New Product', 'ntara-theme' ),
			'new_item'              => __( 'New Product', 'ntara-theme' ),
			'edit_item'             => __( 'Edit Product', 'ntara-theme' ),
			'view_item'             => __( 'View Product', 'ntara-theme' ),
			'all_items'             => __( 'All Products', 'ntara-theme' ),
			'search_items'          => __( 'Search Products', 'ntara-theme' ),
			'parent_item_colon'     => __( 'Parent Product:', 'ntara-theme' ),
			'not_found'             => __( 'No products found.', 'ntara-theme' ),
			'not_found_in_trash'    => __( 'No products found in Trash.', 'ntara-theme' ),
			'featured_image'        => _x( 'Product Image', 'Overrides the "Featured Image" phrase', 'ntara-theme' ),
			'set_featured_image'    => _x( 'Set product image', 'Overrides the "Set featured image" phrase', 'ntara-theme' ),
			'remove_featured_image' => _x( 'Remove product image', 'Overrides the "Remove featured image" phrase', 'ntara-theme' ),
			'use_featured_image'    => _x( 'Use as product image', 'Overrides the "Use as featured image" phrase', 'ntara-theme' ),
			'archives'              => _x( 'Product Archives', 'The post type archive label', 'ntara-theme' ),
			'insert_into_item'      => _x( 'Insert into product', 'Overrides the "Insert into post" phrase', 'ntara-theme' ),
			'uploaded_to_this_item' => _x( 'Uploaded to this product', 'Overrides the "Uploaded to this post" phrase', 'ntara-theme' ),
			'filter_items_list'     => _x( 'Filter products list', 'Screen reader text', 'ntara-theme' ),
			'items_list_navigation' => _x( 'Products list navigation', 'Screen reader text', 'ntara-theme' ),
			'items_list'            => _x( 'Products list', 'Screen reader text', 'ntara-theme' ),
		];

		$args = [
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => [ 'slug' => 'products', 'with_front' => false ],
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => true,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-products',
			'supports'           => [
				'title',
				'editor',
				'author',
				'thumbnail',
				'excerpt',
				'page-attributes',
				'custom-fields',
				'revisions',
			],
		];

		register_post_type( self::SLUG, $args );
	}

	/**
	 * Register product meta fields.
	 *
	 * @return void
	 */
	public function register_meta(): void {
		register_post_meta( self::SLUG, '_price', [
			'type'              => 'number',
			'description'       => __( 'Product price', 'ntara-theme' ),
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => function ( $value ) {
				return round( (float) $value, 2 );
			},
		] );

		register_post_meta( self::SLUG, '_sku', [
			'type'              => 'string',
			'description'       => __( 'Product SKU', 'ntara-theme' ),
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
		] );

		register_post_meta( self::SLUG, '_sale_price', [
			'type'              => 'number',
			'description'       => __( 'Product sale price', 'ntara-theme' ),
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => function ( $value ) {
				return $value ? round( (float) $value, 2 ) : null;
			},
		] );
	}
}
