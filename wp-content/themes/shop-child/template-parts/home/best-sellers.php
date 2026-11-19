<?php
/**
 * Home: best sellers on pastel tiles. The second tile sits one row higher on purpose.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$best_products = shop_child_get_products(
	array(
		'limit'    => 4,
		'orderby'  => 'meta_value_num',
		'meta_key' => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- tiny product list.
		'order'    => 'DESC',
	)
);

if ( ! $best_products ) {
	return;
}
?>
<section class="best section">
	<h2 class="display best__title">
		<?php esc_html_e( 'Shop Our', 'shop-child' ); ?><br>
		<?php esc_html_e( 'Best-Sellers', 'shop-child' ); ?>
	</h2>

	<ul class="best__list" role="list">
		<?php foreach ( $best_products as $best_product ) : ?>
			<li class="best__item">
				<?php get_template_part( 'template-parts/product-tile', null, array( 'product' => $best_product ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
