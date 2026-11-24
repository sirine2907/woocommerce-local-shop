<?php
/**
 * Phone-first checkout for Tunisia.
 *
 * With cash on delivery the courier calls the customer before coming, so the phone number
 * matters more than the email. It is required, shown right after the name, checked to be a
 * real Tunisian number and saved in one format (+216 22 123 456).
 *
 * Works for the checkout block (Store API) and the classic [woocommerce_checkout] form.
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Move the phone field up, right after the name, for Tunisian addresses.
 *
 * "priority" is used by the classic form, "index" by the checkout block.
 *
 * @param array $locale Locale settings by country code.
 * @return array
 */
function shop_extras_phone_first( $locale ) {
	$locale['TN']['phone'] = array(
		'priority' => 25,
		'index'    => 25,
		'required' => true,
	);
	return $locale;
}
add_filter( 'woocommerce_get_country_locale', 'shop_extras_phone_first', 20 );

/**
 * The message shown for a wrong number.
 *
 * @return string
 */
function shop_extras_phone_error_message() {
	return __( 'Please enter a Tunisian phone number with 8 digits, for example 22 123 456.', 'shop-extras' );
}

/**
 * Checkout block: refuse an address whose phone is not a Tunisian number.
 *
 * @param WP_Error $errors Errors to add to.
 * @param array    $fields Address fields (first_name, phone, country...).
 * @param string   $group  billing or shipping.
 * @return void
 */
function shop_extras_validate_block_phone( $errors, $fields, $group ) {
	$country = isset( $fields['country'] ) ? $fields['country'] : '';
	$phone   = isset( $fields['phone'] ) ? trim( (string) $fields['phone'] ) : '';

	if ( 'TN' !== $country || '' === $phone ) {
		return; // An empty required field already gets WooCommerce's own message.
	}

	if ( ! shop_extras_is_tunisian_phone( $phone ) ) {
		$errors->add( 'invalid_' . $group . '_phone', shop_extras_phone_error_message() );
	}
}
add_action( 'woocommerce_blocks_validate_location_address_fields', 'shop_extras_validate_block_phone', 10, 3 );

/**
 * Classic checkout form: same check on the billing phone.
 *
 * @param array    $data   Posted checkout data.
 * @param WP_Error $errors Errors to add to.
 * @return void
 */
function shop_extras_validate_classic_phone( $data, $errors ) {
	$country = isset( $data['billing_country'] ) ? $data['billing_country'] : '';
	$phone   = isset( $data['billing_phone'] ) ? trim( (string) $data['billing_phone'] ) : '';

	if ( 'TN' === $country && '' !== $phone && ! shop_extras_is_tunisian_phone( $phone ) ) {
		$errors->add( 'validation', shop_extras_phone_error_message() );
	}
}
add_action( 'woocommerce_after_checkout_validation', 'shop_extras_validate_classic_phone', 10, 2 );

/**
 * Save the phone numbers in one format so the courier list is easy to read.
 *
 * @param WC_Order $order Order being created.
 * @return void
 */
function shop_extras_format_order_phones( $order ) {
	if ( $order->get_billing_phone() ) {
		$order->set_billing_phone( shop_extras_format_phone( $order->get_billing_phone() ) );
	}
	if ( $order->get_shipping_phone() ) {
		$order->set_shipping_phone( shop_extras_format_phone( $order->get_shipping_phone() ) );
	}
}
add_action( 'woocommerce_store_api_checkout_update_order_from_request', 'shop_extras_format_order_phones' );
add_action( 'woocommerce_checkout_create_order', 'shop_extras_format_order_phones' );
