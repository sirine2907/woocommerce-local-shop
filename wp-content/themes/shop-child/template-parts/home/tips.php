<?php
/**
 * Home: seasonal tips, photo on the left and a product on a white panel on the right.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tips_products = shop_child_get_products(
	array(
		'limit'    => 1,
		'orderby'  => 'meta_value_num',
		'meta_key' => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- tiny product list.
		'order'    => 'DESC',
		'offset'   => 2,
	)
);
$tips_product  = $tips_products ? $tips_products[0] : null;
?>
<section class="tips">
	<div class="tips__photo">
		<?php shop_child_photo( 'tips-smile', __( 'A clay mask brushed onto a woman’s face', 'shop-child' ), 'warm', 'photo--fill' ); ?>
	</div>

	<div class="tips__panel">
		<h2 class="display tips__title">
			<?php esc_html_e( 'Seasonal', 'shop-child' ); ?><br>
			<?php esc_html_e( 'Skincare Tips', 'shop-child' ); ?>
		</h2>
		<p class="tips__follow"><?php esc_html_e( 'Follow us on Instagram', 'shop-child' ); ?></p>

		<?php if ( $tips_product ) : ?>
			<a class="tips__product" href="<?php echo esc_url( get_permalink( $tips_product->get_id() ) ); ?>">
				<?php echo wp_kses_post( $tips_product->get_image( 'shop_child_tile', array( 'loading' => 'lazy' ) ) ); ?>
				<span class="screen-reader-text"><?php echo esc_html( $tips_product->get_name() ); ?></span>
			</a>
		<?php endif; ?>

		<div class="tips__notes">
			<p><?php esc_html_e( 'Dive into in-depth reviews of the best skincare products, from serums to moisturisers.', 'shop-child' ); ?></p>
			<p><?php esc_html_e( 'We break down the benefits, ingredients and how they fit into your routine.', 'shop-child' ); ?></p>
		</div>
	</div>
</section>
