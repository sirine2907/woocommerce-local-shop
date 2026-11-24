<?php
/**
 * WooCommerce with the free Polylang plugin (French + Arabic).
 *
 * The paid "Polylang for WooCommerce" add-on does this for you. With the free plugin we need a few hooks:
 * - products, product categories and tags can be translated,
 * - shop, cart, checkout and account links go to the page in the visitor's language,
 * - price, stock and the card colour stay the same in every language, the texts do not,
 * - texts WooCommerce keeps in the database (payment and delivery names) are translated.
 *
 * Every hook here does nothing when Polylang is not active.
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Let Polylang translate products.
 *
 * @param string[] $post_types  Post types Polylang translates.
 * @param bool     $is_settings True when building the settings screen.
 * @return string[]
 */
function shop_extras_pll_post_types( $post_types, $is_settings ) {
	if ( ! $is_settings ) {
		$post_types['product'] = 'product';
	}
	return $post_types;
}
add_filter( 'pll_get_post_types', 'shop_extras_pll_post_types', 10, 2 );

/**
 * Let Polylang translate product categories and tags.
 *
 * @param string[] $taxonomies  Taxonomies Polylang translates.
 * @param bool     $is_settings True when building the settings screen.
 * @return string[]
 */
function shop_extras_pll_taxonomies( $taxonomies, $is_settings ) {
	if ( ! $is_settings ) {
		$taxonomies['product_cat'] = 'product_cat';
		$taxonomies['product_tag'] = 'product_tag';
	}
	return $taxonomies;
}
add_filter( 'pll_get_taxonomies', 'shop_extras_pll_taxonomies', 10, 2 );

/**
 * Use the translation of a WooCommerce page (shop, cart, checkout...) in the current language.
 *
 * @param int|string $page_id Page ID saved in the WooCommerce settings.
 * @return int|string
 */
function shop_extras_translated_page_id( $page_id ) {
	if ( is_admin() || ! function_exists( 'pll_get_post' ) || (int) $page_id <= 0 ) {
		return $page_id;
	}

	$translated = pll_get_post( (int) $page_id );
	return $translated ? $translated : $page_id;
}
foreach ( array( 'cart', 'checkout', 'myaccount', 'terms' ) as $shop_extras_page ) {
	add_filter( 'woocommerce_get_' . $shop_extras_page . '_page_id', 'shop_extras_translated_page_id' );
}

/**
 * Link to the shop in the current language.
 *
 * The shop page is not translated: WooCommerce builds the product archive address from its slug,
 * and free Polylang cannot give two pages the same slug. Polylang adds /ar/ to the archive link instead.
 *
 * @param string $link Shop page link.
 * @return string
 */
function shop_extras_shop_permalink( $link ) {
	if ( ! function_exists( 'pll_current_language' ) ) {
		return $link;
	}
	$archive = get_post_type_archive_link( 'product' );
	return $archive ? $archive : $link;
}
add_filter( 'woocommerce_get_shop_page_permalink', 'shop_extras_shop_permalink' );

/**
 * Product fields that differ per language, so Polylang must not copy them between translations.
 *
 * Everything else (price, stock, card colour, sales count...) is copied.
 * The SKU must stay unique, and reviews belong to one product, so their counts are not copied either.
 *
 * @param string[] $keys Meta keys Polylang is about to copy.
 * @return string[]
 */
function shop_extras_pll_copy_post_metas( $keys ) {
	$per_language = array(
		'_shop_benefits',
		'_shop_how_to_use',
		'_shop_key_ingredients',
		'_sku',
		'_wc_average_rating',
		'_wc_rating_count',
		'_wc_review_count',
	);
	return array_values( array_diff( $keys, $per_language ) );
}
add_filter( 'pll_copy_post_metas', 'shop_extras_pll_copy_post_metas' );

/**
 * Cash on delivery texts in the visitor's language.
 *
 * WooCommerce keeps them as one setting, so the translation lives in this plugin's .po files.
 * The admin screen still shows the saved setting.
 *
 * @param mixed $settings Saved gateway settings.
 * @return mixed
 */
function shop_extras_translate_cod_settings( $settings ) {
	if ( ! is_array( $settings ) || ( is_admin() && ! wp_doing_ajax() ) || ! did_action( 'init' ) ) {
		return $settings;
	}

	$settings['title']        = __( 'Cash on delivery', 'shop-extras' );
	$settings['description']  = __( 'Pay in cash when your order arrives.', 'shop-extras' );
	$settings['instructions'] = __( 'Pay with cash upon delivery.', 'shop-extras' );
	return $settings;
}
add_filter( 'option_woocommerce_cod_settings', 'shop_extras_translate_cod_settings' );

/**
 * Bank transfer texts in the visitor's language, same idea as cash on delivery above.
 *
 * @param mixed $settings Saved gateway settings.
 * @return mixed
 */
function shop_extras_translate_bacs_settings( $settings ) {
	if ( ! is_array( $settings ) || ( is_admin() && ! wp_doing_ajax() ) || ! did_action( 'init' ) ) {
		return $settings;
	}

	$settings['title']        = __( 'Bank transfer', 'shop-extras' );
	$settings['description']  = __( 'Pay by bank transfer. We send the order once the money has arrived.', 'shop-extras' );
	$settings['instructions'] = __( 'Use your order number as the transfer reference. We ship as soon as the payment arrives, usually within 1 to 2 working days.', 'shop-extras' );
	return $settings;
}
add_filter( 'option_woocommerce_bacs_settings', 'shop_extras_translate_bacs_settings' );

/**
 * Delivery option names in the visitor's language.
 *
 * Runs when the name is shown, so rates WooCommerce saved in the session are translated too.
 *
 * @param string           $label Rate name.
 * @param WC_Shipping_Rate $rate  Shipping rate.
 * @return string
 */
function shop_extras_translate_rate_label( $label, $rate ) {
	if ( 'flat_rate' === $rate->get_method_id() ) {
		return __( 'Delivery', 'shop-extras' );
	}
	if ( 'free_shipping' === $rate->get_method_id() ) {
		return __( 'Free delivery', 'shop-extras' );
	}
	return $label;
}
add_filter( 'woocommerce_shipping_rate_label', 'shop_extras_translate_rate_label', 10, 2 );

/**
 * Send the page language with the cart and checkout requests.
 *
 * The cart and checkout blocks reload prices and delivery options through the Store API (REST).
 * Those requests do not carry the /ar/ of the page, so Polylang would answer in French.
 * Polylang reads a "lang" parameter on REST requests, so it is added to every Store API call.
 *
 * @return void
 */
function shop_extras_store_api_language() {
	if ( ! function_exists( 'pll_current_language' ) || ! wp_script_is( 'wp-api-fetch', 'registered' ) ) {
		return;
	}

	$lang = pll_current_language();
	if ( ! $lang ) {
		return;
	}

	$script = '( function ( lang ) {
	wp.apiFetch.use( function ( options, next ) {
		var key = options.path ? "path" : "url";
		if ( options[ key ] && options[ key ].indexOf( "wc/store" ) !== -1 ) {
			options[ key ] = wp.url.addQueryArgs( options[ key ], { lang: lang } );
		}
		return next( options );
	} );
} )( ' . wp_json_encode( $lang ) . ' );';

	wp_add_inline_script( 'wp-api-fetch', $script, 'after' );
}
add_action( 'wp_enqueue_scripts', 'shop_extras_store_api_language', 20 );

/**
 * On REST requests, switch WordPress to the requested language too.
 *
 * Polylang picks the language from the "lang" parameter but keeps the site locale,
 * so texts, the currency symbol and right-to-left would stay French. switch_to_locale()
 * reloads the translations for the Arabic or French locale.
 *
 * @param string       $slug     Language code (fr, ar).
 * @param PLL_Language $language Polylang language.
 * @return void
 */
function shop_extras_rest_locale( $slug, $language ) {
	if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST || empty( $language->locale ) ) {
		return;
	}
	if ( get_locale() !== $language->locale ) {
		switch_to_locale( $language->locale );
	}
}
add_action( 'pll_language_defined', 'shop_extras_rest_locale', 20, 2 );
