<?php
/**
 * Tunisian governorates as WooCommerce states, so the checkout can ask for one.
 *
 * WooCommerce has no states for Tunisia, so the 24 governorates are added here.
 * The keys follow ISO 3166-2:TN (TN-11 is Tunis), written without the dash.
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
		'TN11' => 'Tunis',
		'TN12' => 'Ariana',
		'TN13' => 'Ben Arous',
		'TN14' => 'La Manouba',
		'TN21' => 'Nabeul',
		'TN22' => 'Zaghouan',
		'TN23' => 'Bizerte',
		'TN31' => 'Béja',
		'TN32' => 'Jendouba',
		'TN33' => 'Le Kef',
		'TN34' => 'Siliana',
		'TN41' => 'Kairouan',
		'TN42' => 'Kasserine',
		'TN43' => 'Sidi Bouzid',
		'TN51' => 'Sousse',
		'TN52' => 'Monastir',
		'TN53' => 'Mahdia',
		'TN61' => 'Sfax',
		'TN71' => 'Gafsa',
		'TN72' => 'Tozeur',
		'TN73' => 'Kébili',
		'TN81' => 'Gabès',
		'TN82' => 'Médenine',
		'TN83' => 'Tataouine',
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
