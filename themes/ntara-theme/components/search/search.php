<?php
/**
 * Search component.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme\Components;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a search form component.
 *
 * @param array $args {
 *     Optional. Arguments for the search form.
 *
 *     @type string $placeholder Placeholder text. Default 'Search...'.
 *     @type string $label       Label text. Default empty (no label).
 *     @type string $class       Additional CSS classes.
 *     @type string $style       Style variant: 'default', 'header', 'sidebar'. Default 'default'.
 * }
 * @return string HTML output.
 */
function render_search( array $args = [] ): string {
	$defaults = [
		'placeholder' => 'Search...',
		'label'       => '',
		'class'       => '',
		'style'       => 'default',
	];

	$args = wp_parse_args( $args, $defaults );

	$class = 'ntara-search ntara-search--' . esc_attr( $args['style'] );
	if ( $args['class'] ) {
		$class .= ' ' . esc_attr( $args['class'] );
	}

	ob_start();
	?>
	<div class="<?php echo esc_attr( $class ); ?>">
		<?php if ( $args['label'] ) : ?>
			<label class="ntara-search__label"><?php echo esc_html( $args['label'] ); ?></label>
		<?php endif; ?>
		<form role="search" method="get" class="ntara-search__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input
				type="search"
				class="ntara-search__input"
				placeholder="<?php echo esc_attr( $args['placeholder'] ); ?>"
				value="<?php echo get_search_query(); ?>"
				name="s"
				aria-label="<?php echo esc_attr( $args['label'] ?: $args['placeholder'] ); ?>"
			>
			<button type="submit" class="ntara-search__button" aria-label="Search">
				<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="11" cy="11" r="8"/>
					<path d="m21 21-4.3-4.3"/>
				</svg>
			</button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Echo a search form component.
 *
 * @param array $args Arguments for the search form.
 */
function search( array $args = [] ): void {
	echo render_search( $args );
}
