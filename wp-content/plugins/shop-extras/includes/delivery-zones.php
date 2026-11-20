<?php
/**
 * Default delivery zones: governorates grouped into price tiers.
 *
 * These are ordinary WooCommerce shipping zones, so the owner can change every
 * rate under WooCommerce > Settings > Shipping. Run once when the plugin is activated.
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Starting rates, in TND. They are placeholders until the shop owner sets the real ones.
 *
 * @return array<int,array{name:string,rate:int,states:string[]}>
 */
function shop_extras_default_tiers() {
	return array(
		array(
			'name'   => 'Grand Tunis',
			'rate'   => 7,
			'states' => array( 'TN11', 'TN12', 'TN13', 'TN14' ),
		),
		array(
			'name'   => 'Sahel and Sfax',
			'rate'   => 8,
			'states' => array( 'TN51', 'TN52', 'TN53', 'TN61' ),
		),
		array(
			'name'   => 'North and Cap Bon',
			'rate'   => 9,
			'states' => array( 'TN21', 'TN22', 'TN23', 'TN31', 'TN32', 'TN33', 'TN34' ),
		),
		array(
			'name'   => 'Centre',
			'rate'   => 10,
			'states' => array( 'TN41', 'TN42', 'TN43' ),
		),
		array(
			'name'   => 'South',
			'rate'   => 12,
			'states' => array( 'TN71', 'TN72', 'TN73', 'TN81', 'TN82', 'TN83' ),
		),
	);
}

/**
 * Orders at or above this total (TND) get free delivery.
 *
 * @return int
 */
function shop_extras_free_delivery_from() {
	return 150;
}

/**
 * Create one shipping zone per tier, each with a flat rate and a free-delivery option.
 *
 * Safe to run again: zones that already exist (same name) are left alone, so edited rates are kept.
 * The old single "Tunisia" zone from the first demo seed is removed.
 *
 * @return void
 */
function shop_extras_create_default_zones() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}

	$existing = array();
	foreach ( WC_Shipping_Zones::get_zones() as $zone_data ) {
		$existing[ $zone_data['zone_name'] ] = $zone_data['id'];
	}

	if ( isset( $existing['Tunisia'] ) ) {
		WC_Shipping_Zones::get_zone( $existing['Tunisia'] )->delete();
	}

	foreach ( shop_extras_default_tiers() as $tier ) {
		if ( isset( $existing[ $tier['name'] ] ) ) {
			continue;
		}

		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( $tier['name'] );
		foreach ( $tier['states'] as $state ) {
			$zone->add_location( 'TN:' . $state, 'state' );
		}
		$zone->save();

		$flat_id = $zone->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $flat_id . '_settings',
			array(
				'title'      => __( 'Delivery', 'shop-extras' ),
				'tax_status' => 'none',
				'cost'       => (string) $tier['rate'],
			)
		);

		$free_id = $zone->add_shipping_method( 'free_shipping' );
		update_option(
			'woocommerce_free_shipping_' . $free_id . '_settings',
			array(
				'title'            => __( 'Free delivery', 'shop-extras' ),
				'requires'         => 'min_amount',
				'min_amount'       => (string) shop_extras_free_delivery_from(),
				'ignore_discounts' => 'no',
			)
		);
	}
}

/**
 * On activation, set up the delivery zones.
 *
 * @return void
 */
function shop_extras_activate() {
	shop_extras_create_default_zones();
}
