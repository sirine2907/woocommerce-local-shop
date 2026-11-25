<?php
/**
 * Plugin Name:       Shop Extras
 * Description:       Extra product fields, Tunisian governorates, default delivery zones and the WooCommerce + Polylang glue.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Requires Plugins:  woocommerce
 * Author:            Sirine Ayadi
 * License:           GPL-2.0-or-later
 * Text Domain:       shop-extras
 * Domain Path:       /languages
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHOP_EXTRAS_VERSION', '0.1.0' );

require_once __DIR__ . '/includes/phone.php';
require_once __DIR__ . '/includes/store-contact.php';
require_once __DIR__ . '/includes/product-fields.php';
require_once __DIR__ . '/includes/governorates.php';
require_once __DIR__ . '/includes/delivery-zones.php';
require_once __DIR__ . '/includes/checkout.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/multilingual.php';

register_activation_hook( __FILE__, 'shop_extras_activate' );

/**
 * Load the French and Arabic translations from the languages folder.
 *
 * @return void
 */
function shop_extras_load_textdomain() {
	load_plugin_textdomain( 'shop-extras', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'shop_extras_load_textdomain', 1 );
