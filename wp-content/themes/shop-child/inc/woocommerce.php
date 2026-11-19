<?php
/**
 * WooCommerce tweaks.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep the cart number in the header up to date after an Ajax add to cart.
 *
 * @param array $fragments Fragments WooCommerce sends back.
 * @return array
 */
function shop_child_cart_fragments( $fragments ) {
	$fragments['span.cart-count'] = '<span class="cart-count">' . shop_child_cart_count() . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'shop_child_cart_fragments' );

/**
 * Twelve products per page on the shop (3 rows of 4).
 *
 * @return int
 */
function shop_child_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'shop_child_per_page' );

/**
 * Print the round "add to bag" button used on product cards.
 *
 * Variable products link to their page instead, the Ajax button only works for simple ones.
 *
 * @param WC_Product $product Product.
 * @return void
 */
function shop_child_add_button( $product ) {
	$ajax  = $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
	$class = 'tile__add product_type_' . $product->get_type();
	if ( $ajax ) {
		$class .= ' add_to_cart_button ajax_add_to_cart';
	}

	printf(
		'<a href="%1$s" class="%2$s" data-quantity="1" data-product_id="%3$d" data-product_sku="%4$s" rel="nofollow" aria-label="%5$s">%6$s%7$s</a>',
		esc_url( $product->add_to_cart_url() ),
		esc_attr( $class ),
		(int) $product->get_id(),
		esc_attr( $product->get_sku() ),
		/* translators: %s: product name. */
		esc_attr( sprintf( __( 'Add %s to your bag', 'shop-child' ), $product->get_name() ) ),
		shop_child_icon( 'bag' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from shop_child_icon().
		'<span class="tile__add-done">' . shop_child_icon( 'check' ) . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from shop_child_icon().
	);
}

/**
 * Show the Tunisian dinar as "TND" instead of the Arabic symbol, it reads better in French and English.
 *
 * @param string $symbol   Currency symbol.
 * @param string $currency Currency code.
 * @return string
 */
function shop_child_currency_symbol( $symbol, $currency ) {
	return 'TND' === $currency ? 'TND' : $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'shop_child_currency_symbol', 10, 2 );
