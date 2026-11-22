<?php
/**
 * Home: two big photo panels with outlined frames.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_products = shop_child_get_products(
	array(
		'featured' => true,
		'limit'    => 1,
	)
);
$hero_product  = $hero_products ? $hero_products[0] : null;
?>
<section class="hero" aria-label="<?php esc_attr_e( 'Highlights', 'shop-child' ); ?>">
	<div class="hero__panel hero__panel--one">
		<?php shop_child_photo( 'hero-face', __( 'Woman with a face mask holding half an avocado', 'shop-child' ), 'warm', 'photo--fill', true ); ?>
		<div class="hero__frame">
			<p class="hero__label"><?php echo wp_kses( __( 'Daily<br>Skincare', 'shop-child' ), array( 'br' => array() ) ); ?></p>
			<dl class="hero__meta">
				<div>
					<dt><?php esc_html_e( 'Type', 'shop-child' ); ?></dt>
					<dd><?php esc_html_e( 'Cleansers', 'shop-child' ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Used for', 'shop-child' ); ?></dt>
					<dd><?php esc_html_e( 'All skin types', 'shop-child' ); ?></dd>
				</div>
			</dl>
		</div>
	</div>

	<div class="hero__panel hero__panel--two">
		<?php shop_child_photo( 'hero-hand', __( 'A white serum bottle on marble', 'shop-child' ), 'cool', 'photo--fill', true ); ?>
		<div class="hero__frame hero__frame--window">
			<?php if ( $hero_product ) : ?>
				<a class="hero__chip" href="<?php echo esc_url( get_permalink( $hero_product->get_id() ) ); ?>">
					<span class="hero__dots" aria-hidden="true"><i></i><i></i><i></i></span>
					<span><?php echo esc_html( $hero_product->get_name() ); ?></span>
				</a>
				<p class="hero__label"><?php echo esc_html( $hero_product->get_name() ); ?></p>
			<?php else : ?>
				<p class="hero__label"><?php echo wp_kses( __( 'New<br>arrivals', 'shop-child' ), array( 'br' => array() ) ); ?></p>
			<?php endif; ?>
			<dl class="hero__meta">
				<div>
					<dt><?php esc_html_e( 'Type', 'shop-child' ); ?></dt>
					<dd><?php esc_html_e( 'Serum', 'shop-child' ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Used for', 'shop-child' ); ?></dt>
					<dd><?php esc_html_e( 'Morning and night', 'shop-child' ); ?></dd>
				</div>
			</dl>
		</div>
	</div>
</section>
