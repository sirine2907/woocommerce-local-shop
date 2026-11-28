<?php
/**
 * Theme setup, menus and front-end assets.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme supports, menus and image sizes.
 *
 * @return void
 */
function shop_child_setup() {
	load_child_theme_textdomain( 'shop-child', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	add_theme_support( 'woocommerce' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'shop-child' ),
		)
	);

	// Product pictures are transparent PNGs on a coloured card, so they are not cropped.
	add_image_size( 'shop_child_tile', 640, 800, false );
}
add_action( 'after_setup_theme', 'shop_child_setup' );

/**
 * Turn off WooCommerce's gallery zoom, slider and lightbox that Astra switches on.
 *
 * The product template has its own picture switcher (main.js), so those scripts would
 * load on every product page for nothing. Runs after Astra's own setup.
 *
 * @return void
 */
function shop_child_remove_gallery_support() {
	remove_theme_support( 'wc-product-gallery-zoom' );
	remove_theme_support( 'wc-product-gallery-lightbox' );
	remove_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'shop_child_remove_gallery_support', 20 );

/**
 * Load the compiled stylesheet and the small script file.
 *
 * Files are versioned with their modification time so a rebuild busts the cache.
 * Astra's own front-end styles are dropped, the child theme styles everything itself.
 *
 * @return void
 */
function shop_child_enqueue_assets() {
	$styles = wp_styles();
	foreach ( $styles->queue as $handle ) {
		$src = isset( $styles->registered[ $handle ] ) ? $styles->registered[ $handle ]->src : '';
		if ( is_string( $src ) && false !== strpos( $src, '/themes/astra/' ) ) {
			wp_dequeue_style( $handle );
		}
	}

	// Astra's menu script is not needed either, the header is the child theme's own (main.js).
	wp_dequeue_script( 'astra-theme-js' );

	$css = get_theme_file_path( 'assets/css/main.css' );
	if ( file_exists( $css ) ) {
		wp_enqueue_style(
			'shop-child',
			get_theme_file_uri( 'assets/css/main.css' ),
			array(),
			(string) filemtime( $css )
		);

		// Arabic pages get main-rtl.css instead (built from main.css by rtlcss, left and right swapped).
		wp_style_add_data( 'shop-child', 'rtl', 'replace' );
	}

	$js = get_theme_file_path( 'assets/js/main.js' );
	if ( file_exists( $js ) ) {
		wp_enqueue_script(
			'shop-child',
			get_theme_file_uri( 'assets/js/main.js' ),
			array(),
			(string) filemtime( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'shop_child_enqueue_assets', 100 );

/**
 * Preload the main font file so the big headline does not flash a fallback font.
 *
 * @return void
 */
function shop_child_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/inter-tight-latin-wght-normal.woff2' ) )
	);
}
add_action( 'wp_head', 'shop_child_preload_font', 1 );

/**
 * Drop the emoji scripts, the shop does not use them.
 *
 * @return void
 */
function shop_child_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'shop_child_trim_head' );

/**
 * Small "S" icon in the browser tab, until a site icon is set in the Customizer.
 *
 * @return void
 */
function shop_child_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf(
		'<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
		esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) )
	);
}
add_action( 'wp_head', 'shop_child_favicon', 3 );

/**
 * Picture shown when the home page or a page without its own image is shared.
 *
 * @param string $url Image URL from the plugin.
 * @return string
 */
function shop_child_share_image( $url ) {
	if ( $url ) {
		return $url;
	}
	return get_theme_file_uri( 'assets/img/photos/hero-face.webp' );
}
add_filter( 'shop_extras_default_share_image', 'shop_child_share_image' );

/**
 * Load jQuery and the WooCommerce scripts that need it at the end of the page.
 *
 * In the head they block the first paint for about a second on a phone. Nothing in the
 * page needs them before the HTML is read, and WooCommerce's inline data moves with them.
 * jquery-migrate (help for very old plugins) is not needed by this shop.
 *
 * @return void
 */
function shop_child_scripts_to_footer() {
	if ( is_admin() ) {
		return;
	}

	$scripts = wp_scripts();
	if ( isset( $scripts->registered['jquery'] ) ) {
		$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}

	foreach ( array( 'jquery', 'jquery-core', 'wc-jquery-blockui', 'wc-js-cookie', 'wc-add-to-cart', 'woocommerce', 'wc-cart-fragments', 'wc-single-product' ) as $handle ) {
		$scripts->add_data( $handle, 'group', 1 );
	}
}
add_action( 'wp_enqueue_scripts', 'shop_child_scripts_to_footer', 100 );

// Astra's "back to top" arrow: its styles and script are not loaded (see above), so turn it off.
add_filter( 'astra_get_option_scroll-to-top-enable', '__return_false' );
