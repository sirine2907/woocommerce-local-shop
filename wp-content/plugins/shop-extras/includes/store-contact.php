<?php
/**
 * Shop contact details: phone, email and WhatsApp.
 *
 * They are edited under WooCommerce > Settings > General, next to the store address,
 * and read by the theme footer and the [shop_contact] shortcode on the contact page.
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the contact fields at the end of the "Store address" section.
 *
 * @param array $settings General settings.
 * @return array
 */
function shop_extras_contact_settings( $settings ) {
	$fields = array(
		array(
			'title'    => __( 'Shop phone', 'shop-extras' ),
			'desc'     => __( 'Shown in the footer and on the contact page.', 'shop-extras' ),
			'id'       => 'shop_extras_phone',
			'type'     => 'text',
			'default'  => '',
			'desc_tip' => true,
		),
		array(
			'title'    => __( 'WhatsApp number', 'shop-extras' ),
			'desc'     => __( 'Leave empty to hide the WhatsApp link.', 'shop-extras' ),
			'id'       => 'shop_extras_whatsapp',
			'type'     => 'text',
			'default'  => '',
			'desc_tip' => true,
		),
		array(
			'title'    => __( 'Shop email', 'shop-extras' ),
			'desc'     => __( 'Shown to customers. Order emails still come from the address set in the Emails tab.', 'shop-extras' ),
			'id'       => 'shop_extras_email',
			'type'     => 'email',
			'default'  => '',
			'desc_tip' => true,
		),
	);

	// Insert before the end of the store address section so the fields sit with the address.
	$output = array();
	foreach ( $settings as $setting ) {
		if ( isset( $setting['type'], $setting['id'] ) && 'sectionend' === $setting['type'] && 'store_address' === $setting['id'] ) {
			$output = array_merge( $output, $fields );
		}
		$output[] = $setting;
	}
	return $output;
}
add_filter( 'woocommerce_general_settings', 'shop_extras_contact_settings' );

/**
 * Contact details, with empty strings for the ones that are not set.
 *
 * @return array{phone:string,phone_link:string,whatsapp_link:string,email:string,city:string}
 */
function shop_extras_contact() {
	$phone    = (string) get_option( 'shop_extras_phone', '' );
	$whatsapp = shop_extras_phone_digits( (string) get_option( 'shop_extras_whatsapp', '' ) );
	$email    = sanitize_email( (string) get_option( 'shop_extras_email', '' ) );
	$digits   = shop_extras_phone_digits( $phone );

	return array(
		'phone'         => '' !== $phone ? shop_extras_format_phone( $phone ) : '',
		'phone_link'    => '' !== $digits ? 'tel:+216' . $digits : '',
		'whatsapp_link' => '' !== $whatsapp ? 'https://wa.me/216' . $whatsapp : '',
		'email'         => $email,
		'city'          => (string) get_option( 'woocommerce_store_city', '' ),
	);
}

/**
 * [shop_contact] shortcode: the contact details as a list, for the contact page.
 *
 * @return string
 */
function shop_extras_contact_shortcode() {
	$contact = shop_extras_contact();
	$items   = array();

	if ( $contact['phone'] ) {
		$items[] = sprintf(
			'<li>%1$s <a href="%2$s" dir="ltr">%3$s</a></li>',
			esc_html__( 'Phone:', 'shop-extras' ),
			esc_url( $contact['phone_link'] ),
			esc_html( $contact['phone'] )
		);
	}
	if ( $contact['whatsapp_link'] ) {
		$items[] = sprintf(
			'<li><a href="%1$s" rel="noopener" target="_blank">%2$s</a></li>',
			esc_url( $contact['whatsapp_link'] ),
			esc_html__( 'Message us on WhatsApp', 'shop-extras' )
		);
	}
	if ( $contact['email'] ) {
		$items[] = sprintf(
			'<li>%1$s <a href="mailto:%2$s">%2$s</a></li>',
			esc_html__( 'Email:', 'shop-extras' ),
			esc_html( antispambot( $contact['email'] ) )
		);
	}

	if ( ! $items ) {
		return '';
	}
	return '<ul class="shop-contact">' . implode( '', $items ) . '</ul>';
}
add_shortcode( 'shop_contact', 'shop_extras_contact_shortcode' );
