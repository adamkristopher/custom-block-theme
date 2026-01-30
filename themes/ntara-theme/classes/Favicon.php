<?php
/**
 * Favicon functionality.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Favicon class for outputting favicon meta tags.
 */
class Favicon {

	/**
	 * Favicon directory path relative to theme.
	 *
	 * @var string
	 */
	private const FAVICON_DIR = 'assets/favicon';

	/**
	 * Initialize favicon hooks.
	 *
	 * @return void
	 */
	public function init(): void {
		// Remove default WordPress site icon (allows theme to control favicons).
		add_filter( 'site_icon_meta_tags', '__return_empty_array' );

		// Output favicon tags.
		add_action( 'wp_head', [ $this, 'output_favicon_tags' ], 1 );
	}

	/**
	 * Output favicon meta tags.
	 *
	 * @return void
	 */
	public function output_favicon_tags(): void {
		$favicon_url = Config::uri( self::FAVICON_DIR );
		?>
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $favicon_url . '/apple-touch-icon.png' ); ?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $favicon_url . '/favicon-32x32.png' ); ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $favicon_url . '/favicon-16x16.png' ); ?>">
<link rel="manifest" href="<?php echo esc_url( $favicon_url . '/site.webmanifest' ); ?>">
<link rel="shortcut icon" href="<?php echo esc_url( $favicon_url . '/favicon.ico' ); ?>">
<meta name="theme-color" content="#5296C5">
		<?php
	}
}
