<?php
/**
 * Basic SEO: meta description, Open Graph tags and structured data.
 *
 * WordPress already prints the title, canonical link and sitemap, and Polylang prints the
 * hreflang links. This file adds what is missing for search results and link previews
 * (WhatsApp, Facebook). If Rank Math or Yoast is installed it does nothing, so the two
 * never print the same tags twice.
 *
 * @package Shop_Extras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a full SEO plugin active? Then it handles all of this.
 *
 * @return bool
 */
function shop_extras_seo_plugin_active() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' );
}

/**
 * Plain text cut to about 155 characters, the length search engines show.
 *
 * @param string $text Text or HTML.
 * @return string
 */
function shop_extras_short_text( $text ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	return wp_html_excerpt( $text, 155, '…' );
}

/**
 * Description of the current page.
 *
 * @return string
 */
function shop_extras_page_description() {
	if ( is_front_page() ) {
		return shop_extras_short_text( get_bloginfo( 'description' ) );
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		return $product ? shop_extras_short_text( $product->get_short_description() ) : '';
	}

	if ( function_exists( 'is_shop' ) && is_shop() ) {
		/* translators: %s: shop name. */
		return sprintf( __( 'All %s skincare: serums, cleansers and moisturisers, delivered across Tunisia with cash on delivery.', 'shop-extras' ), get_bloginfo( 'name' ) );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term        = get_queried_object();
		$description = term_description();
		if ( $description ) {
			return shop_extras_short_text( $description );
		}
		/* translators: 1: category name, 2: shop name. */
		return $term ? sprintf( __( '%1$s from %2$s, delivered across Tunisia with cash on delivery.', 'shop-extras' ), $term->name, get_bloginfo( 'name' ) ) : '';
	}

	if ( is_singular() ) {
		$post = get_queried_object();
		return shop_extras_short_text( has_excerpt( $post ) ? $post->post_excerpt : $post->post_content );
	}

	return '';
}

/**
 * Picture used when the page is shared.
 *
 * @return string URL, or empty.
 */
function shop_extras_share_image() {
	$image_id = is_singular() ? get_post_thumbnail_id( get_queried_object_id() ) : 0;
	if ( $image_id ) {
		$src = wp_get_attachment_image_src( $image_id, 'large' );
		if ( $src ) {
			return $src[0];
		}
	}

	/**
	 * Picture for pages without their own, for example the home page.
	 *
	 * @param string $url Image URL.
	 */
	return (string) apply_filters( 'shop_extras_default_share_image', get_site_icon_url( 512 ) );
}

/**
 * Print the meta description and Open Graph tags.
 *
 * @return void
 */
function shop_extras_print_meta_tags() {
	if ( shop_extras_seo_plugin_active() || is_404() || is_search() ) {
		return;
	}

	$description = shop_extras_page_description();
	$image       = shop_extras_share_image();
	$is_product  = function_exists( 'is_product' ) && is_product();
	$locale      = 'ar' === get_locale() ? 'ar_AR' : get_locale();

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	$tags = array(
		'og:type'        => $is_product ? 'product' : 'website',
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => is_singular() ? wp_get_canonical_url() : home_url( add_query_arg( array() ) ),
		'og:locale'      => $locale,
		'og:image'       => $image,
	);

	if ( $is_product ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$tags['product:price:amount']   = wc_format_decimal( $product->get_price(), 3 );
			$tags['product:price:currency'] = get_woocommerce_currency();
		}
	}

	foreach ( $tags as $property => $content ) {
		if ( '' !== (string) $content ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
		}
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', 'shop_extras_print_meta_tags', 2 );

/**
 * Product structured data (price, stock, rating) for Google's rich results.
 *
 * WooCommerce builds it from a hook inside its own product template. The theme uses its
 * own template, so the data is built here instead and WooCommerce prints it in the footer.
 *
 * @return void
 */
function shop_extras_product_structured_data() {
	if ( shop_extras_seo_plugin_active() || ! function_exists( 'is_product' ) || ! is_product() || ! WC()->structured_data ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( $product ) {
		WC()->structured_data->generate_product_data( $product );
	}
}
add_action( 'wp', 'shop_extras_product_structured_data' );

/**
 * The shop as a local business on the home page: name, address, phone, payment.
 *
 * @return void
 */
function shop_extras_store_structured_data() {
	if ( shop_extras_seo_plugin_active() || ! is_front_page() ) {
		return;
	}

	$contact = shop_extras_contact();
	$data    = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'Store',
		'name'               => get_bloginfo( 'name' ),
		'description'        => get_bloginfo( 'description' ),
		'url'                => home_url( '/' ),
		'currenciesAccepted' => get_woocommerce_currency(),
		'paymentAccepted'    => 'Cash, Bank transfer',
		'address'            => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => get_option( 'woocommerce_store_address', '' ),
			'addressLocality' => $contact['city'],
			'postalCode'      => get_option( 'woocommerce_store_postcode', '' ),
			'addressCountry'  => 'TN',
		),
	);
	if ( $contact['phone'] ) {
		$data['telephone'] = $contact['phone'];
	}
	if ( $contact['email'] ) {
		$data['email'] = $contact['email'];
	}

	printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) );
}
add_action( 'wp_head', 'shop_extras_store_structured_data', 30 );
