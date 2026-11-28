<?php
/**
 * Tests for the governorates and the default delivery tiers.
 *
 * @package Shop_Extras
 */

use PHPUnit\Framework\TestCase;

/**
 * Every governorate must have exactly one delivery price.
 */
class DeliveryZonesTest extends TestCase {

	/**
	 * Tunisia has 24 governorates, with ISO 3166-2 codes.
	 *
	 * @return void
	 */
	public function test_there_are_24_governorates() {
		$governorates = shop_extras_governorates();

		$this->assertCount( 24, $governorates );
		foreach ( array_keys( $governorates ) as $code ) {
			$this->assertMatchesRegularExpression( '/^TN\d{2}$/', $code );
		}
		$this->assertSame( 'Sousse', $governorates['TN51'] );
	}

	/**
	 * Each governorate is in one tier, so every customer gets a delivery price.
	 *
	 * @return void
	 */
	public function test_each_governorate_is_in_exactly_one_tier() {
		$in_tiers = array();
		foreach ( shop_extras_default_tiers() as $tier ) {
			$in_tiers = array_merge( $in_tiers, $tier['states'] );
		}

		$this->assertSame( count( $in_tiers ), count( array_unique( $in_tiers ) ), 'A governorate is in two tiers.' );

		sort( $in_tiers );
		$all = array_keys( shop_extras_governorates() );
		sort( $all );
		$this->assertSame( $all, $in_tiers, 'A governorate is missing from the tiers.' );
	}

	/**
	 * Every tier has a real price.
	 *
	 * @return void
	 */
	public function test_rates_are_positive() {
		foreach ( shop_extras_default_tiers() as $tier ) {
			$this->assertGreaterThan( 0, $tier['rate'], $tier['name'] );
		}
	}

	/**
	 * Free delivery only kicks in for orders well above any delivery fee.
	 *
	 * @return void
	 */
	public function test_free_delivery_starts_above_every_rate() {
		$highest = max( array_column( shop_extras_default_tiers(), 'rate' ) );
		$this->assertGreaterThan( $highest, shop_extras_free_delivery_from() );
	}
}
