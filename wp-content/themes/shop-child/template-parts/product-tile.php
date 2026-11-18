<?php
/**
 * Product card on a coloured tile with a round "add to bag" button.
 *
 * Pass the product with get_template_part( ..., array( 'product' => $product ) ).
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tile_product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $tile_product instanceof WC_Product ) {
	return;
}
?>
<article class="tile" style="--tint: <?php echo esc_attr( shop_child_tint( $tile_product ) ); ?>">
	<a class="tile__link" href="<?php echo esc_url( get_permalink( $tile_product->get_id() ) ); ?>">
		<span class="tile__media">
			<?php echo wp_kses_post( $tile_product->get_image( 'shop_child_tile', array( 'loading' => 'lazy' ) ) ); ?>
		</span>
		<span class="tile__meta">
			<span class="tile__name"><?php echo esc_html( $tile_product->get_name() ); ?></span>
			<span class="tile__price"><?php echo wp_kses_post( $tile_product->get_price_html() ); ?></span>
		</span>
	</a>

	<?php if ( $tile_product->is_on_sale() ) : ?>
		<span class="tile__badge"><?php esc_html_e( 'Sale', 'shop-child' ); ?></span>
	<?php elseif ( ! $tile_product->is_in_stock() ) : ?>
		<span class="tile__badge"><?php esc_html_e( 'Sold out', 'shop-child' ); ?></span>
	<?php endif; ?>

	<?php shop_child_add_button( $tile_product ); ?>
</article>
