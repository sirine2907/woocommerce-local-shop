<?php
/**
 * Home: one featured product laid out like the product page.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$featured_products = shop_child_get_products(
	array(
		'featured' => true,
		'limit'    => 1,
		'orderby'  => 'date',
		'order'    => 'DESC',
	)
);

if ( ! $featured_products ) {
	return;
}
?>
<section class="home-feature">
	<?php
	get_template_part(
		'template-parts/product-detail',
		null,
		array(
			'product' => $featured_products[0],
			'context' => 'home',
		)
	);
	?>
</section>
