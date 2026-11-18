<?php
/**
 * Extra fields on the WooCommerce product edit screen (General tab).
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Meta keys and their labels, in the order they show on the edit screen.
 *
 * @return array<string,string>
 */
function shop_extras_text_fields() {
	return array(
		'_shop_benefits'        => __( 'Benefits', 'shop-extras' ),
		'_shop_how_to_use'      => __( 'How to use', 'shop-extras' ),
		'_shop_key_ingredients' => __( 'Key ingredients', 'shop-extras' ),
	);
}

/**
 * Print the fields.
 *
 * @return void
 */
function shop_extras_render_product_fields() {
	echo '<div class="options_group">';

	woocommerce_wp_text_input(
		array(
			'id'          => '_shop_tint',
			'label'       => __( 'Card colour', 'shop-extras' ),
			'type'        => 'color',
			'desc_tip'    => true,
			'description' => __( 'Background colour behind the product picture on cards and on the home page.', 'shop-extras' ),
		)
	);

	foreach ( shop_extras_text_fields() as $key => $label ) {
		woocommerce_wp_textarea_input(
			array(
				'id'    => $key,
				'label' => $label,
				'rows'  => 3,
			)
		);
	}

	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'shop_extras_render_product_fields' );

/**
 * Save the fields.
 *
 * WooCommerce checks the nonce and the user's capability before it runs this action.
 *
 * @param int $post_id Product ID.
 * @return void
 */
function shop_extras_save_product_fields( $post_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified by WooCommerce before this action.
	if ( isset( $_POST['_shop_tint'] ) ) {
		$tint = sanitize_hex_color( wp_unslash( $_POST['_shop_tint'] ) );
		update_post_meta( $post_id, '_shop_tint', $tint ? $tint : '' );
	}

	foreach ( array_keys( shop_extras_text_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	// phpcs:enable WordPress.Security.NonceVerification.Missing
}
add_action( 'woocommerce_process_product_meta', 'shop_extras_save_product_fields' );
