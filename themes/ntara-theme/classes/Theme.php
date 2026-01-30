<?php
/**
 * Main Theme class.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme;

use Ntara\Ntara_Theme\API\ProductSearch;
use Ntara\Ntara_Theme\PostTypes\Products;
use Ntara\Ntara_Theme\Taxonomies\ProductCategory;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme bootstrap class.
 */
class Theme {

	/**
	 * Singleton instance.
	 *
	 * @var Theme|null
	 */
	private static ?Theme $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Theme
	 */
	public static function instance(): Theme {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->load_components();
		$this->register_content_types();
		$this->init_hooks();
		$this->init_seo();
		$this->init_favicon();
		$this->init_api();
	}

	/**
	 * Load component PHP files.
	 *
	 * @return void
	 */
	private function load_components(): void {
		$components_dir = Config::path( 'components' );

		if ( ! is_dir( $components_dir ) ) {
			return;
		}

		// Load component PHP files from subdirectories.
		$php_files = glob( $components_dir . '/*/*.php' );

		foreach ( $php_files as $php_file ) {
			require_once $php_file;
		}
	}

	/**
	 * Initialize favicon.
	 *
	 * @return void
	 */
	private function init_favicon(): void {
		( new Favicon() )->init();
	}

	/**
	 * Initialize REST API endpoints.
	 *
	 * @return void
	 */
	private function init_api(): void {
		( new ProductSearch() )->init();
	}

	/**
	 * Initialize SEO functionality.
	 *
	 * @return void
	 */
	private function init_seo(): void {
		( new SEO() )->init();
	}

	/**
	 * Register custom post types and taxonomies.
	 *
	 * @return void
	 */
	private function register_content_types(): void {
		( new Products() )->init();
		( new ProductCategory() )->init();
	}

	/**
	 * Initialize hooks.
	 *
	 * @return void
	 */
	private function init_hooks(): void {
		add_action( 'after_setup_theme', [ $this, 'setup_theme' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_action( 'init', [ $this, 'register_blocks' ] );
	}

	/**
	 * Setup theme.
	 *
	 * @return void
	 */
	public function setup_theme(): void {
		load_theme_textdomain( Config::TEXT_DOMAIN, Config::path( 'languages' ) );

		// Block theme supports.
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'post-thumbnails' );
	}

	/**
	 * Enqueue frontend assets.
	 *
	 * @return void
	 */
	public function enqueue_assets(): void {
		// Main theme CSS.
		if ( Config::assetExists( 'main.css' ) ) {
			wp_enqueue_style(
				'ntara-main',
				Config::asset( 'main.css' ),
				[ 'wp-block-library' ],
				Config::assetVersion( 'main.css' )
			);
		}

		// Component CSS.
		$this->enqueue_components();

		// Frontend JS.
		if ( Config::assetExists( 'main.js' ) ) {
			wp_enqueue_script(
				'ntara-main',
				Config::asset( 'main.js' ),
				[],
				Config::assetVersion( 'main.js' ),
				true
			);

			// Pass theme data to JavaScript.
			wp_localize_script(
				'ntara-main',
				'ntaraTheme',
				self::get_js_data()
			);
		}
	}

	/**
	 * Get data to pass to JavaScript.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_js_data(): array {
		return [
			'logos'     => [
				'icon' => Config::logo( 'ntara-logo.svg' ),
				'text' => Config::logo( 'ntara--text-logo.svg' ),
			],
			'homeUrl'   => home_url( '/' ),
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'restUrl'   => rest_url( 'ntara/v1/' ),
			'restNonce' => wp_create_nonce( 'wp_rest' ),
			'version'   => Config::VERSION,
		];
	}

	/**
	 * Enqueue component styles.
	 *
	 * @return void
	 */
	private function enqueue_components(): void {
		$components_dir = Config::path( 'components' );

		if ( ! is_dir( $components_dir ) ) {
			return;
		}

		// Enqueue CSS files from component subdirectories.
		$css_files = glob( $components_dir . '/*/*.css' );

		foreach ( $css_files as $css_file ) {
			$name        = basename( dirname( $css_file ) );
			$handle      = 'ntara-component-' . $name;
			$relative    = str_replace( Config::path(), '', $css_file );
			$uri         = Config::uri( ltrim( $relative, '/' ) );
			$version     = file_exists( $css_file ) ? (string) filemtime( $css_file ) : Config::VERSION;

			wp_enqueue_style( $handle, $uri, [ 'ntara-main' ], $version );
		}
	}

	/**
	 * Register custom blocks.
	 *
	 * @return void
	 */
	public function register_blocks(): void {
		$blocks_dir = Config::path( 'blocks' );

		if ( ! is_dir( $blocks_dir ) ) {
			return;
		}

		$blocks = glob( $blocks_dir . '/*/block.json' );

		foreach ( $blocks as $block ) {
			register_block_type( dirname( $block ) );
		}
	}
}
