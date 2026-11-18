<?php
/**
 * Shop Child theme functions.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHOP_CHILD_VERSION', '0.1.0' );

/**
 * Theme setup.
 *
 * @return void
 */
function shop_child_setup() {
	load_child_theme_textdomain( 'shop-child', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'shop_child_setup' );

/**
 * Load the compiled stylesheet and the small script file.
 *
 * Files are versioned with their modification time so a rebuild busts the cache.
 *
 * @return void
 */
function shop_child_enqueue_assets() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	$css = $dir . '/assets/css/main.css';
	if ( file_exists( $css ) ) {
		wp_enqueue_style(
			'shop-child',
			$uri . '/assets/css/main.css',
			array( 'astra-theme-css' ),
			(string) filemtime( $css )
		);
	}

	$js = $dir . '/assets/js/main.js';
	if ( file_exists( $js ) ) {
		wp_enqueue_script(
			'shop-child',
			$uri . '/assets/js/main.js',
			array(),
			(string) filemtime( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'shop_child_enqueue_assets' );
