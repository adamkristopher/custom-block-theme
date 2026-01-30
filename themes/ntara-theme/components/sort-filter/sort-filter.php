<?php
/**
 * Sort Filter component functionality.
 *
 * @package Ntara\Ntara_Theme
 */

namespace Ntara\Ntara_Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the sort filter component.
 *
 * @param array $args Component arguments.
 * @return string HTML output.
 */
function render_sort_filter( $args = [] ) {
	$defaults = [
		'label'   => 'SORT BY',
		'options' => [
			'price-asc'  => 'Low-high price',
			'price-desc' => 'High-low price',
			'name-asc'   => 'A-Z',
			'name-desc'  => 'Z-A',
		],
		'selected' => 'price-asc',
	];

	$args = wp_parse_args( $args, $defaults );

	ob_start();
	?>
	<div class="sort-filter">
		<span class="sort-filter__label"><?php echo esc_html( $args['label'] ); ?></span>
		<div class="sort-filter__select">
			<select name="sort" aria-label="<?php echo esc_attr( $args['label'] ); ?>">
				<?php foreach ( $args['options'] as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $args['selected'], $value ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
