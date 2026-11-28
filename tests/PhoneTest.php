<?php
/**
 * Tests for the Tunisian phone helpers.
 *
 * @package Shop_Extras
 */

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Phone number parsing and formatting.
 */
class PhoneTest extends TestCase {

	/**
	 * Ways customers type the same number.
	 *
	 * @return array<string,array{string}>
	 */
	public static function valid_numbers() {
		return array(
			'plain'            => array( '22123456' ),
			'with spaces'      => array( '22 123 456' ),
			'with dashes'      => array( '22-123-456' ),
			'with +216'        => array( '+216 22 123 456' ),
			'with 00216'       => array( '0021622123456' ),
			'with 216 no plus' => array( '216 22 123 456' ),
			'with dots'        => array( '22.123.456' ),
		);
	}

	/**
	 * Every way of typing it gives the same 8 digits.
	 *
	 * @param string $phone Typed number.
	 * @return void
	 */
	#[DataProvider( 'valid_numbers' )]
	public function test_valid_numbers_give_the_8_digits( $phone ) {
		$this->assertSame( '22123456', shop_extras_phone_digits( $phone ) );
		$this->assertTrue( shop_extras_is_tunisian_phone( $phone ) );
	}

	/**
	 * Mobile operators and landlines are all accepted.
	 *
	 * @return void
	 */
	public function test_all_operator_prefixes_are_accepted() {
		foreach ( array( '20000000', '30000000', '40000000', '50000000', '73000000', '98765432' ) as $phone ) {
			$this->assertTrue( shop_extras_is_tunisian_phone( $phone ), $phone );
		}
	}

	/**
	 * Numbers that cannot be Tunisian.
	 *
	 * @return array<string,array{string}>
	 */
	public static function invalid_numbers() {
		return array(
			'too short'          => array( '12345' ),
			'too long'           => array( '221234567' ),
			'starts with 0'      => array( '02123456' ),
			'starts with 1'      => array( '12123456' ),
			'starts with 6'      => array( '62123456' ),
			'starts with 8'      => array( '82123456' ),
			'french number'      => array( '+33 6 12 34 56 78' ),
			'letters'            => array( 'abcdefgh' ),
			'empty'              => array( '' ),
			'country code alone' => array( '+216' ),
		);
	}

	/**
	 * Wrong numbers are refused.
	 *
	 * @param string $phone Typed number.
	 * @return void
	 */
	#[DataProvider( 'invalid_numbers' )]
	public function test_invalid_numbers_are_refused( $phone ) {
		$this->assertSame( '', shop_extras_phone_digits( $phone ) );
		$this->assertFalse( shop_extras_is_tunisian_phone( $phone ) );
	}

	/**
	 * Numbers are saved in one format.
	 *
	 * @return void
	 */
	public function test_format_writes_numbers_the_same_way() {
		$this->assertSame( '+216 22 123 456', shop_extras_format_phone( '0021622123456' ) );
		$this->assertSame( '+216 73 000 000', shop_extras_format_phone( '73000000' ) );
	}

	/**
	 * A number that is not Tunisian is kept as typed, only trimmed.
	 *
	 * @return void
	 */
	public function test_format_keeps_other_numbers() {
		$this->assertSame( '+33 6 12 34 56 78', shop_extras_format_phone( ' +33 6 12 34 56 78 ' ) );
	}
}
