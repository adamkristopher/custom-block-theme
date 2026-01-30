<?php
/**
 * Product Category taxonomy.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme\Taxonomies;

use Ntara\Ntara_Theme\PostTypes\Products;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product Category taxonomy registration.
 */
class ProductCategory {

	/**
	 * Taxonomy slug.
	 *
	 * @var string
	 */
	public const SLUG = 'product_category';

	/**
	 * Initialize the taxonomy.
	 *
	 * @return void
	 */
	public function init(): void {
		add_action( 'init', [ $this, 'register' ] );
	}

	/**
	 * Register the taxonomy.
	 *
	 * @return void
	 */
	public function register(): void {
		$labels = [
			'name'                       => _x( 'Product Categories', 'Taxonomy general name', 'ntara-theme' ),
			'singular_name'              => _x( 'Product Category', 'Taxonomy singular name', 'ntara-theme' ),
			'search_items'               => __( 'Search Categories', 'ntara-theme' ),
			'popular_items'              => __( 'Popular Categories', 'ntara-theme' ),
			'all_items'                  => __( 'All Categories', 'ntara-theme' ),
			'parent_item'                => __( 'Parent Category', 'ntara-theme' ),
			'parent_item_colon'          => __( 'Parent Category:', 'ntara-theme' ),
			'edit_item'                  => __( 'Edit Category', 'ntara-theme' ),
			'view_item'                  => __( 'View Category', 'ntara-theme' ),
			'update_item'                => __( 'Update Category', 'ntara-theme' ),
			'add_new_item'               => __( 'Add New Category', 'ntara-theme' ),
			'new_item_name'              => __( 'New Category Name', 'ntara-theme' ),
			'separate_items_with_commas' => __( 'Separate categories with commas', 'ntara-theme' ),
			'add_or_remove_items'        => __( 'Add or remove categories', 'ntara-theme' ),
			'choose_from_most_used'      => __( 'Choose from the most used categories', 'ntara-theme' ),
			'not_found'                  => __( 'No categories found.', 'ntara-theme' ),
			'no_terms'                   => __( 'No categories', 'ntara-theme' ),
			'items_list_navigation'      => __( 'Categories list navigation', 'ntara-theme' ),
			'items_list'                 => __( 'Categories list', 'ntara-theme' ),
			'back_to_items'              => __( '&larr; Back to Categories', 'ntara-theme' ),
		];

		$args = [
			'labels'             => $labels,
			'hierarchical'       => true,
			'public'             => true,
			'show_ui'            => true,
			'show_admin_column'  => true,
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'show_tagcloud'      => false,
			'rewrite'            => [ 'slug' => 'product-category', 'with_front' => false, 'hierarchical' => true ],
		];

		register_taxonomy( self::SLUG, Products::SLUG, $args );
	}
}
