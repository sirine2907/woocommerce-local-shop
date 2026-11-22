<?php
/**
 * Small helpers used by the templates.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Background colour for a product card (set on the product edit screen).
 *
 * @param WC_Product|int $product Product object or ID.
 * @return string Hex colour.
 */
function shop_child_tint( $product ) {
	$product  = wc_get_product( $product );
	$id       = $product ? $product->get_id() : 0;
	$tint     = $id ? get_post_meta( $id, '_shop_tint', true ) : '';
	$fallback = array( '#e5e1f5', '#d7eaf1', '#f9e7bf', '#f8dccf' );

	if ( is_string( $tint ) && preg_match( '/^#[0-9a-f]{6}$/i', $tint ) ) {
		return strtolower( $tint );
	}

	return $fallback[ $id % count( $fallback ) ];
}

/**
 * Print a photo slot.
 *
 * Drop a file named after the slot into assets/img/photos (jpg, png or webp) and it is
 * used automatically. Until then a soft gradient placeholder is shown.
 *
 * @param string $slot  Slot name, also the file name without extension.
 * @param string $alt   Alt text for the real photo.
 * @param string $tone  Placeholder tone: warm, rose, sand, cool or deep.
 * @param string $extra_class Extra CSS classes.
 * @param bool   $eager Load right away (photos in the first screen) instead of lazily.
 * @return void
 */
function shop_child_photo( $slot, $alt = '', $tone = 'warm', $extra_class = '', $eager = false ) {
	$dir     = get_theme_file_path( 'assets/img/photos/' );
	$classes = trim( 'photo ' . $extra_class );

	foreach ( array( 'webp', 'jpg', 'jpeg', 'png' ) as $ext ) {
		$file = $dir . $slot . '.' . $ext;
		if ( ! file_exists( $file ) ) {
			continue;
		}

		$size = wp_getimagesize( $file );
		printf(
			'<figure class="%1$s"><img src="%2$s" alt="%3$s" width="%4$d" height="%5$d" %6$s decoding="async"></figure>',
			esc_attr( $classes ),
			esc_url( get_theme_file_uri( 'assets/img/photos/' . $slot . '.' . $ext ) ),
			esc_attr( $alt ),
			$size ? (int) $size[0] : 800,
			$size ? (int) $size[1] : 1000,
			$eager ? 'fetchpriority="high"' : 'loading="lazy"'
		);
		return;
	}

	printf(
		'<figure class="%1$s photo--%2$s" aria-hidden="true"><span class="photo__slot">%3$s</span></figure>',
		esc_attr( $classes ),
		esc_attr( $tone ),
		esc_html( $slot . '.jpg' )
	);
}

/**
 * Get products as objects.
 *
 * @param array $args Arguments for wc_get_products().
 * @return WC_Product[]
 */
function shop_child_get_products( $args = array() ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$args = wp_parse_args(
		$args,
		array(
			'status' => 'publish',
			'limit'  => 4,
			'return' => 'objects',
		)
	);

	return wc_get_products( $args );
}

/**
 * Number of items in the cart.
 *
 * @return int
 */
function shop_child_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * First product category name, used as the small grey note on cards.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function shop_child_product_note( $product ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return '';
}

/**
 * Small inline icons.
 *
 * @param string $name bag, check, plus, close.
 * @return string SVG markup.
 */
function shop_child_icon( $name ) {
	$icons = array(
		'bag'   => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>',
		'check' => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
		'close' => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M5 5l14 14M19 5 5 19"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Site name used for the big wordmark.
 *
 * @return string
 */
function shop_child_wordmark() {
	return get_bloginfo( 'name' );
}

/**
 * Home page link in the current language (Polylang adds /ar/ for Arabic).
 *
 * @return string
 */
function shop_child_home_url() {
	return function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
}

/**
 * A page by its slug, in the current language when Polylang has a translation.
 *
 * @param string $slug Slug of the page in the default language (a-propos, contact).
 * @return WP_Post|null
 */
function shop_child_page( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $page->ID );
		if ( $translated ) {
			$page = get_post( $translated );
		}
	}
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Language links (FR / عربي) for the header. Prints nothing without Polylang.
 *
 * @param string $extra_class Extra CSS class on the list.
 * @return void
 */
function shop_child_language_switcher( $extra_class = '' ) {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}

	$languages = pll_the_languages(
		array(
			'raw'           => 1,
			'hide_if_empty' => 0,
		)
	);
	if ( empty( $languages ) || count( $languages ) < 2 ) {
		return;
	}

	// Short labels, each written in its own language.
	$labels = array(
		'fr' => 'FR',
		'ar' => 'عربي',
	);

	printf( '<ul class="%s">', esc_attr( trim( 'lang-switch ' . $extra_class ) ) );
	foreach ( $languages as $language ) {
		$label = isset( $labels[ $language['slug'] ] ) ? $labels[ $language['slug'] ] : strtoupper( $language['slug'] );
		printf(
			'<li><a href="%1$s" hreflang="%2$s" lang="%2$s"%3$s><span class="screen-reader-text">%4$s</span><span aria-hidden="true">%5$s</span></a></li>',
			esc_url( $language['url'] ),
			esc_attr( $language['slug'] ),
			$language['current_lang'] ? ' aria-current="true"' : '',
			esc_html( $language['name'] ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Menu shown when no menu is assigned to the primary location.
 *
 * @return void
 */
function shop_child_fallback_menu() {
	echo '<ul class="site-nav__list">';
	printf( '<li><a href="%s">%s</a></li>', esc_url( shop_child_home_url() ), esc_html__( 'Home', 'shop-child' ) );
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( wc_get_page_permalink( 'shop' ) ), esc_html__( 'Shop', 'shop-child' ) );
	}
	echo '</ul>';
}
