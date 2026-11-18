<?php
/**
 * Plugin Name:       Shop Extras
 * Description:       Extra product fields for the shop theme: card colour, benefits, how to use and key ingredients.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Requires Plugins:  woocommerce
 * Author:            Sirine Ayadi
 * License:           GPL-2.0-or-later
 * Text Domain:       shop-extras
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHOP_EXTRAS_VERSION', '0.1.0' );

require_once __DIR__ . '/includes/product-fields.php';
