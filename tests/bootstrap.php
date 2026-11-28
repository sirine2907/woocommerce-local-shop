<?php
/**
 * Unit test setup.
 *
 * The tested functions do not need a database, so instead of loading all of WordPress
 * we define the few WordPress functions the plugin files call when they are loaded.
 *
 * @package Shop_Extras
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

define( 'ABSPATH', __DIR__ . '/' );

/**
 * Translation stub: returns the English text.
 *
 * @param string $text   Text.
 * @param string $domain Text domain.
 * @return string
 */
function __( $text, $domain = 'default' ) { // phpcs:ignore WordPress.NamingConventions
	return $text;
}

/**
 * Hook stub: the tests call the functions directly.
 *
 * @return bool
 */
function add_filter() {
	return true;
}

/**
 * Hook stub: the tests call the functions directly.
 *
 * @return bool
 */
function add_action() {
	return true;
}

$plugin = dirname( __DIR__ ) . '/wp-content/plugins/shop-extras/includes/';
require_once $plugin . 'phone.php';
require_once $plugin . 'governorates.php';
require_once $plugin . 'delivery-zones.php';
