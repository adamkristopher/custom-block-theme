<?php
/**
 * Theme configuration.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Static configuration class for theme constants and paths.
 */
class Config {

	/**
	 * Theme version.
	 *
	 * @var string
	 */
	public const VERSION = '1.1.0';

	/**
	 * Text domain for translations.
	 *
	 * @var string
	 */
	public const TEXT_DOMAIN = 'ntara-theme';

	/**
	 * Get theme directory path.
	 *
	 * @param string $path Optional path to append.
	 * @return string
	 */
	public static function path( string $path = '' ): string {
		return get_template_directory() . ( $path ? '/' . ltrim( $path, '/' ) : '' );
	}

	/**
	 * Get theme directory URI.
	 *
	 * @param string $path Optional path to append.
	 * @return string
	 */
	public static function uri( string $path = '' ): string {
		return get_template_directory_uri() . ( $path ? '/' . ltrim( $path, '/' ) : '' );
	}

	/**
	 * Get asset URI with cache-busting version.
	 *
	 * @param string $path Path relative to build directory.
	 * @return string
	 */
	public static function asset( string $path ): string {
		return self::uri( 'build/' . ltrim( $path, '/' ) );
	}

	/**
	 * Get asset version for cache busting.
	 *
	 * @param string $path Path relative to build directory.
	 * @return string
	 */
	public static function assetVersion( string $path ): string {
		$file = self::path( 'build/' . ltrim( $path, '/' ) );
		return file_exists( $file ) ? (string) filemtime( $file ) : self::VERSION;
	}

	/**
	 * Check if an asset file exists.
	 *
	 * @param string $path Path relative to build directory.
	 * @return bool
	 */
	public static function assetExists( string $path ): bool {
		return file_exists( self::path( 'build/' . ltrim( $path, '/' ) ) );
	}

	/**
	 * Get logo URI.
	 *
	 * @param string $filename Logo filename.
	 * @return string
	 */
	public static function logo( string $filename ): string {
		return self::uri( 'assets/images/logos/' . ltrim( $filename, '/' ) );
	}

	/**
	 * Get image URI.
	 *
	 * @param string $path Path relative to assets/images directory.
	 * @return string
	 */
	public static function image( string $path ): string {
		return self::uri( 'assets/images/' . ltrim( $path, '/' ) );
	}
}
