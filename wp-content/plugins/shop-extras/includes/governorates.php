<?php
/**
 * Tunisian governorates as WooCommerce states, so the checkout can ask for one.
 *
 * WooCommerce has no states for Tunisia, so the 24 governorates are added here.
 * The keys follow ISO 3166-2:TN (TN-11 is Tunis), written without the dash.
 * The names go through __() so the Arabic site shows them in Arabic.
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The 24 governorates, key => name.
 *
 * @return array<string,string>
 */
function shop_extras_governorates() {
	return array(
		'TN11' => __( 'Tunis', 'shop-extras' ),
		'TN12' => __( 'Ariana', 'shop-extras' ),
		'TN13' => __( 'Ben Arous', 'shop-extras' ),
		'TN14' => __( 'La Manouba', 'shop-extras' ),
		'TN21' => __( 'Nabeul', 'shop-extras' ),
		'TN22' => __( 'Zaghouan', 'shop-extras' ),
		'TN23' => __( 'Bizerte', 'shop-extras' ),
		'TN31' => __( 'Béja', 'shop-extras' ),
		'TN32' => __( 'Jendouba', 'shop-extras' ),
		'TN33' => __( 'Le Kef', 'shop-extras' ),
		'TN34' => __( 'Siliana', 'shop-extras' ),
		'TN41' => __( 'Kairouan', 'shop-extras' ),
		'TN42' => __( 'Kasserine', 'shop-extras' ),
		'TN43' => __( 'Sidi Bouzid', 'shop-extras' ),
		'TN51' => __( 'Sousse', 'shop-extras' ),
		'TN52' => __( 'Monastir', 'shop-extras' ),
		'TN53' => __( 'Mahdia', 'shop-extras' ),
		'TN61' => __( 'Sfax', 'shop-extras' ),
		'TN71' => __( 'Gafsa', 'shop-extras' ),
		'TN72' => __( 'Tozeur', 'shop-extras' ),
		'TN73' => __( 'Kébili', 'shop-extras' ),
		'TN81' => __( 'Gabès', 'shop-extras' ),
		'TN82' => __( 'Médenine', 'shop-extras' ),
		'TN83' => __( 'Tataouine', 'shop-extras' ),
	);
}

/**
 * Give WooCommerce the list of states for Tunisia.
 *
 * @param array $states States by country code.
 * @return array
 */
function shop_extras_add_states( $states ) {
	$states['TN'] = shop_extras_governorates();
	return $states;
}
add_filter( 'woocommerce_states', 'shop_extras_add_states' );

/**
 * Call the field "Governorate" and make it required for Tunisia.
 *
 * @param array $locale Locale settings by country code.
 * @return array
 */
function shop_extras_tunisia_locale( $locale ) {
	$locale['TN']['state'] = array(
		'label'    => __( 'Governorate', 'shop-extras' ),
		'required' => true,
	);
	return $locale;
}
add_filter( 'woocommerce_get_country_locale', 'shop_extras_tunisia_locale' );
