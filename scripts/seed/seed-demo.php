<?php
/**
 * Demo data for local development ONLY: skincare products, sample reviews, pages and a menu.
 *
 * Run from the WordPress folder:
 *   php ../wp-cli.phar eval-file ../../scripts/seed/seed-demo.php
 *
 * Safe to run twice, products that already exist are skipped.
 * Never run this on the live shop.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$images_dir = __DIR__ . '/images/';

/**
 * Add a picture from the seed folder to the media library.
 *
 * @param string $file    Full path of the file.
 * @param int    $post_id Product the picture belongs to.
 * @return int Attachment ID, or 0 on failure.
 */
function seed_attach( $file, $post_id ) {
	$tmp = wp_tempnam( $file );
	copy( $file, $tmp );

	$id = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		$post_id
	);

	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		WP_CLI::warning( basename( $file ) . ': ' . $id->get_error_message() );
		return 0;
	}

	return (int) $id;
}

$products = array(
	array(
		'slug'     => 'acne-serum',
		'name'     => 'Acne Serum',
		'price'    => '38',
		'cat'      => 'Serums',
		'tint'     => '#dcecdf',
		'sales'    => 180,
		'tags'     => array( 'Purifying', 'Balancing', 'Clarifying' ),
		'short'    => 'A light, oil-free serum with salicylic acid and zinc that clears breakouts without drying the skin out.',
		'long'     => 'Made for oily and blemish-prone skin. Salicylic acid unclogs pores while zinc and green tea calm the redness around spots.',
		'benefits' => "Clears and prevents breakouts\nControls shine\nCalms redness",
		'how'      => 'Apply 3 to 4 drops to clean skin, morning and night. Follow with moisturiser and, in the morning, sunscreen.',
		'ing'      => "2% salicylic acid\nZinc PCA\nGreen tea extract",
	),
	array(
		'slug'     => 'anti-aging-serum',
		'name'     => 'Anti-Aging Serum',
		'price'    => '52',
		'cat'      => 'Serums',
		'tint'     => '#e5e1f5',
		'sales'    => 170,
		'tags'     => array( 'Firming', 'Smoothing', 'Renewing' ),
		'short'    => 'Peptides and bakuchiol firm and smooth the look of fine lines, a gentle alternative to retinol.',
		'long'     => 'A night-time serum for skin that needs more bounce. Bakuchiol renews the surface without the irritation of retinol.',
		'benefits' => "Softens fine lines\nImproves firmness\nGentle enough for sensitive skin",
		'how'      => 'Use 4 drops in the evening on clean skin, neck included. Start every second night for the first week.',
		'ing'      => "Bakuchiol\nCopper peptides\nSqualane",
	),
	array(
		'slug'     => 'pigment-serum',
		'name'     => 'Pigment Serum',
		'price'    => '56',
		'cat'      => 'Serums',
		'tint'     => '#f9e7bf',
		'sales'    => 160,
		'tags'     => array( 'Brightening', 'Evening', 'Glow' ),
		'short'    => 'Niacinamide and licorice root fade dark spots and even out tone, day after day.',
		'long'     => 'Targets sun spots, marks left by breakouts and uneven tone. Results build up over four to six weeks of regular use.',
		'benefits' => "Fades dark spots\nEvens out skin tone\nAdds visible glow",
		'how'      => 'Morning and night, 3 drops on clean skin. Always finish with sunscreen in the morning.',
		'ing'      => "5% niacinamide\nLicorice root\nTranexamic acid",
	),
	array(
		'slug'     => 'hyaluronic-acid-serum',
		'name'     => 'Hyaluronic Acid Serum',
		'price'    => '49',
		'cat'      => 'Serums',
		'tint'     => '#f8dccf',
		'sales'    => 150,
		'tags'     => array( 'Hydrating', 'Plumping' ),
		'short'    => 'Three weights of hyaluronic acid pull water into the skin for a plump, bouncy finish.',
		'long'     => 'The one for dry, tight or dehydrated skin. Layer it on damp skin so it can hold on to as much water as possible.',
		'benefits' => "Deep, lasting hydration\nPlumps the skin\nWorks under make-up",
		'how'      => 'Press 3 to 4 drops into damp skin, then seal with a moisturiser.',
		'ing'      => "Three-weight hyaluronic acid\nPanthenol\nAloe leaf juice",
	),
	array(
		'slug'     => 'calming-serum',
		'name'     => 'Calming Serum',
		'price'    => '54',
		'cat'      => 'Serums',
		'tint'     => '#d7eaf1',
		'sales'    => 90,
		'tags'     => array( 'Smoothing', 'Hydrating', 'Renewing' ),
		'featured' => true,
		'short'    => 'Like a chill pill for stressed skin. A concentrated blend of barrier-repairing lipids that helps skin recover from redness and tightness.',
		'long'     => 'For days when your skin feels sensitive, tight or over-exfoliated. Ceramides and centella rebuild the skin barrier, so it can calm down and heal.',
		'benefits' => "Soothes redness and irritation\nRepairs the skin barrier\nFragrance free",
		'how'      => 'Morning and night, after cleansing. Warm 3 drops between your palms and press into the face and neck.',
		'ing'      => "Ceramides\nCentella asiatica\nOat extract\nPanthenol",
		'images'   => 2,
	),
	array(
		'slug'     => 'vitamin-c-serum',
		'name'     => 'Vitamin C Serum',
		'price'    => '58',
		'cat'      => 'Serums',
		'tint'     => '#fde2c9',
		'sales'    => 80,
		'tags'     => array( 'Brightening', 'Protecting' ),
		'short'    => 'A stable 10% vitamin C that brightens dull skin and protects it from daily pollution.',
		'long'     => 'Wakes up tired, dull skin. Pair it with sunscreen in the morning to boost the protection.',
		'benefits' => "Brightens dull skin\nAntioxidant protection\nBoosts collagen",
		'how'      => 'Use in the morning only, 3 drops on clean, dry skin, before moisturiser and sunscreen.',
		'ing'      => "10% ascorbyl glucoside\nFerulic acid\nVitamin E",
	),
	array(
		'slug'     => 'gentle-cleanser',
		'name'     => 'Gentle Cleanser',
		'price'    => '29',
		'cat'      => 'Cleansers',
		'tint'     => '#e8ebd6',
		'sales'    => 60,
		'tags'     => array( 'Cleansing', 'Soothing' ),
		'short'    => 'A soft gel cleanser that removes make-up and sunscreen without leaving skin tight.',
		'long'     => 'Foams lightly and rinses clean. Suitable for all skin types, morning and night.',
		'benefits' => "Removes make-up and SPF\nKeeps the skin barrier intact\nNo tight feeling after rinsing",
		'how'      => 'Massage one pump onto wet skin for 30 seconds, then rinse with lukewarm water.',
		'ing'      => "Coco-glucoside\nGlycerin\nChamomile extract",
	),
	array(
		'slug'     => 'night-cream',
		'name'     => 'Night Cream',
		'price'    => '64',
		'cat'      => 'Moisturisers',
		'tint'     => '#ecdcd8',
		'sales'    => 40,
		'tags'     => array( 'Nourishing', 'Repairing' ),
		'short'    => 'A rich overnight cream with shea and squalane that repairs the skin barrier while you sleep.',
		'long'     => 'Wake up to skin that feels soft and rested. Rich but not greasy, it sinks in within a minute.',
		'benefits' => "Intense overnight moisture\nSupports the skin barrier\nSofter skin by morning",
		'how'      => 'Last step of your evening routine. Smooth a pea-sized amount over the face and neck.',
		'ing'      => "Shea butter\nSqualane\nCeramide NP",
	),
);

foreach ( $products as $data ) {
	if ( get_page_by_path( $data['slug'], OBJECT, 'product' ) ) {
		WP_CLI::log( 'skip   ' . $data['slug'] . ' (exists)' );
		continue;
	}

	$product = new WC_Product_Simple();
	$product->set_name( $data['name'] );
	$product->set_slug( $data['slug'] );
	$product->set_status( 'publish' );
	$product->set_regular_price( $data['price'] );
	$product->set_short_description( $data['short'] );
	$product->set_description( $data['long'] );
	$product->set_stock_status( 'instock' );
	$product->set_featured( ! empty( $data['featured'] ) );
	$product->set_reviews_allowed( true );

	$cat = term_exists( $data['cat'], 'product_cat' );
	if ( ! $cat ) {
		$cat = wp_insert_term( $data['cat'], 'product_cat' );
	}
	$product->set_category_ids( array( (int) ( is_array( $cat ) ? $cat['term_id'] : $cat ) ) );

	$tag_ids = array();
	foreach ( $data['tags'] as $tag_name ) {
		$tag = term_exists( $tag_name, 'product_tag' );
		if ( ! $tag ) {
			$tag = wp_insert_term( $tag_name, 'product_tag' );
		}
		$tag_ids[] = (int) ( is_array( $tag ) ? $tag['term_id'] : $tag );
	}
	$product->set_tag_ids( $tag_ids );

	$id = $product->save();

	$main = seed_attach( $images_dir . $data['slug'] . '.png', $id );
	$scene = seed_attach( $images_dir . $data['slug'] . '-scene.jpg', $id );
	if ( $main ) {
		$product->set_image_id( $main );
	}
	if ( $scene ) {
		$product->set_gallery_image_ids( array( $scene ) );
	}
	$product->save();

	update_post_meta( $id, '_shop_tint', $data['tint'] );
	update_post_meta( $id, '_shop_benefits', $data['benefits'] );
	update_post_meta( $id, '_shop_how_to_use', $data['how'] );
	update_post_meta( $id, '_shop_key_ingredients', $data['ing'] );
	$product->set_total_sales( $data['sales'] );
	$product->save();

	WP_CLI::log( 'added  ' . $data['slug'] . ' (#' . $id . ')' );
}

// A few sample reviews on the featured product, so the stars show up.
$calming = get_page_by_path( 'calming-serum', OBJECT, 'product' );
if ( $calming && ! get_comments( array( 'post_id' => $calming->ID, 'count' => true ) ) ) {
	$reviews = array(
		array( 'Amel', 5, 'My skin was so red after summer. Two weeks in and it feels calm again.' ),
		array( 'Yassine', 5, 'No smell, absorbs quickly. Good for sensitive skin.' ),
		array( 'Ines', 4, 'Lovely texture. I wish the bottle were bigger.' ),
		array( 'Rim', 5, 'My sister and I both use it every night now.' ),
	);
	$sum     = 0;
	$counts  = array();
	foreach ( $reviews as $review ) {
		$comment_id = wp_insert_comment(
			array(
				'comment_post_ID'  => $calming->ID,
				'comment_author'   => $review[0],
				'comment_content'  => $review[2],
				'comment_type'     => 'review',
				'comment_approved' => 1,
			)
		);
		add_comment_meta( $comment_id, 'rating', $review[1] );
		$sum += $review[1];
		$counts[ $review[1] ] = isset( $counts[ $review[1] ] ) ? $counts[ $review[1] ] + 1 : 1;
	}
	$calming_product = wc_get_product( $calming->ID );
	$calming_product->set_rating_counts( $counts );
	$calming_product->set_average_rating( round( $sum / count( $reviews ), 2 ) );
	$calming_product->set_review_count( count( $reviews ) );
	$calming_product->save();
	WP_CLI::log( 'added  sample reviews' );
}

// Pages.
$pages = array(
	'about'   => array( 'About', 'We are a small skincare shop in Sousse. We pick simple formulas with a few well-studied ingredients, and we tell you honestly what each one does.' ),
	'contact' => array( 'Contact', 'Questions about your skin or your order? Write to hello@example.test or message us on WhatsApp. We answer within a day.' ),
);
foreach ( $pages as $slug => $page ) {
	if ( ! get_page_by_path( $slug ) ) {
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page[0],
				'post_name'    => $slug,
				'post_content' => '<p>' . $page[1] . '</p>',
			)
		);
		WP_CLI::log( 'added  page ' . $slug );
	}
}

// Menu.
$menu = wp_get_nav_menu_object( 'Primary' );
if ( ! $menu ) {
	$menu_id = wp_create_nav_menu( 'Primary' );
	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Home', 'menu-item-url' => home_url( '/' ), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
	wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Shop', 'menu-item-object' => 'page', 'menu-item-object-id' => wc_get_page_id( 'shop' ), 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	foreach ( array( 'about', 'contact' ) as $slug ) {
		$page = get_page_by_path( $slug );
		wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
	}
	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	WP_CLI::log( 'added  Primary menu' );
}

// Working name for the big wordmark, change it in Settings > General.
// One delivery zone for all of Tunisia with a flat rate. Per-governorate rates come later in shop-extras.
$has_zone = false;
foreach ( WC_Shipping_Zones::get_zones() as $existing_zone ) {
	if ( 'Tunisia' === $existing_zone['zone_name'] ) {
		$has_zone = true;
	}
}
if ( ! $has_zone ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'Tunisia' );
	$zone->add_location( 'TN', 'country' );
	$zone->save();
	$instance_id = $zone->add_shipping_method( 'flat_rate' );
	update_option(
		'woocommerce_flat_rate_' . $instance_id . '_settings',
		array(
			'title'      => 'Delivery',
			'tax_status' => 'none',
			'cost'       => '7',
		)
	);
}

// WooCommerce 9+ ships with "coming soon" mode on, which hides the whole shop from visitors.
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_store_pages_only', 'no' );

if ( 'Local Shop' === get_option( 'blogname' ) ) {
	update_option( 'blogname', 'Aesthetique' );
}

WP_CLI::success( 'Demo data ready.' );
