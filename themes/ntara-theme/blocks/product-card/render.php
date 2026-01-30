<?php
/**
 * Product Card block render template.
 *
 * @package Ntara\Ntara_Theme
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block content.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get context from Query Loop.
$post_id = $block->context['postId'] ?? get_the_ID();

if ( ! $post_id ) {
	return;
}

// Get product data.
$title          = get_the_title( $post_id );
$permalink      = get_permalink( $post_id );
$price          = get_post_meta( $post_id, '_price', true );
$featured_image = get_the_post_thumbnail_url( $post_id, 'medium' );

// Block attributes.
$show_price  = $attributes['showPrice'] ?? true;
$show_button = $attributes['showButton'] ?? true;
$button_text = $attributes['buttonText'] ?? __( 'View More Info', 'ntara-theme' );

// Build wrapper attributes.
$wrapper_attributes = get_block_wrapper_attributes( [
	'class' => 'wp-block-ntara-product-card',
] );
?>

<div <?php echo $wrapper_attributes; ?>>
	<div class="product-card">
		<a href="<?php echo esc_url( $permalink ); ?>" class="product-card__image-link">
			<?php if ( $featured_image ) : ?>
				<img
					src="<?php echo esc_url( $featured_image ); ?>"
					alt="<?php echo esc_attr( $title ); ?>"
					class="product-card__image"
					loading="lazy"
				>
			<?php else : ?>
				<div class="product-card__placeholder"></div>
			<?php endif; ?>
		</a>

		<div class="product-card__content">
			<?php if ( $show_price && $price ) : ?>
				<span class="product-card__price">
					<?php echo esc_html( '$' . number_format( (float) $price, 2 ) ); ?>
				</span>
			<?php endif; ?>

			<h4 class="product-card__title">
				<a href="<?php echo esc_url( $permalink ); ?>">
					<?php echo esc_html( $title ); ?>
				</a>
			</h4>

			<?php if ( $show_button ) : ?>
				<a href="<?php echo esc_url( $permalink ); ?>" class="product-card__button">
					<?php echo esc_html( $button_text ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>
