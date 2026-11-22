<?php
/**
 * Tunisian phone numbers.
 *
 * Tunisian numbers have 8 digits after the +216 country code. People type them in many
 * ways (22 123 456, +216 22-123-456, 0021622123456), so we keep only the digits and
 * check what is left. These functions do not call WordPress, so they are unit tested.
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The 8 local digits of a Tunisian number, or an empty string if it is not one.
 *
 * @param string $phone Number as the customer typed it.
 * @return string
 */
function shop_extras_phone_digits( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );

	// Drop the country code, written as +216 or 00216.
	if ( 13 === strlen( $digits ) && str_starts_with( $digits, '00216' ) ) {
		$digits = substr( $digits, 5 );
	} elseif ( 11 === strlen( $digits ) && str_starts_with( $digits, '216' ) ) {
		$digits = substr( $digits, 3 );
	}

	// Mobile numbers start with 2, 4, 5 or 9, landlines with 3 or 7.
	if ( ! preg_match( '/^[234579]\d{7}$/', $digits ) ) {
		return '';
	}

	return $digits;
}

/**
 * Is this a valid Tunisian phone number?
 *
 * @param string $phone Number as the customer typed it.
 * @return bool
 */
function shop_extras_is_tunisian_phone( $phone ) {
	return '' !== shop_extras_phone_digits( $phone );
}

/**
 * A number written the same way everywhere: +216 22 123 456.
 *
 * Numbers that are not Tunisian are returned unchanged.
 *
 * @param string $phone Number as the customer typed it.
 * @return string
 */
function shop_extras_format_phone( $phone ) {
	$digits = shop_extras_phone_digits( $phone );
	if ( '' === $digits ) {
		return trim( (string) $phone );
	}
	return '+216 ' . substr( $digits, 0, 2 ) . ' ' . substr( $digits, 2, 3 ) . ' ' . substr( $digits, 5, 3 );
}
