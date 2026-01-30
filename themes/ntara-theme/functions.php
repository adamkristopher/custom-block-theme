<?php
/**
 * Ntara Theme functions and definitions.
 *
 * @package Ntara\Ntara_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load Composer autoloader.
$autoloader = get_template_directory() . '/vendor/autoload.php';

if ( ! file_exists( $autoloader ) ) {
	add_action( 'admin_notices', function () {
		echo '<div class="error"><p>';
		echo esc_html__( 'Ntara Theme: Please run "composer install" in the theme directory.', 'ntara-theme' );
		echo '</p></div>';
	} );
	return;
}

require_once $autoloader;

// Bootstrap the theme.
Ntara\Ntara_Theme\Theme::instance();
