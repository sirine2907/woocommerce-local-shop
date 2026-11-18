<?php
/**
 * One product in the shop loop, drawn as a tile.
 *
 * @package Shop_Child
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'tiles__item', $product ); ?>>
	<?php get_template_part( 'template-parts/product-tile', null, array( 'product' => $product ) ); ?>
</li>
