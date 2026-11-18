<?php
/**
 * Home: row of four small product cards under the hero.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$strip_products = shop_child_get_products(
	array(
		'limit'   => 4,
		'orderby' => 'date',
		'order'   => 'ASC',
	)
);

if ( ! $strip_products ) {
	return;
}
?>
<section class="strip" aria-label="<?php esc_attr_e( 'Some of our products', 'shop-child' ); ?>">
	<ul class="strip__list">
		<?php foreach ( $strip_products as $strip_product ) : ?>
			<li>
				<a class="strip-card" href="<?php echo esc_url( get_permalink( $strip_product->get_id() ) ); ?>">
					<span class="strip-card__thumb" style="--tint: <?php echo esc_attr( shop_child_tint( $strip_product ) ); ?>">
						<?php echo wp_kses_post( $strip_product->get_image( 'shop_child_tile', array( 'loading' => 'lazy' ) ) ); ?>
					</span>
					<span class="strip-card__body">
						<span class="strip-card__name"><?php echo esc_html( $strip_product->get_name() ); ?></span>
						<span class="strip-card__price"><?php echo wp_kses_post( $strip_product->get_price_html() ); ?></span>
						<span class="strip-card__note"><?php echo esc_html( shop_child_product_note( $strip_product ) ); ?></span>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
