<?php
/**
 * Shop and category pages.
 *
 * @package Shop_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();

$shop_cats    = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
$current_term = is_tax( 'product_cat' ) ? get_queried_object_id() : 0;
?>

<div class="shop">
	<header class="shop__head">
		<h1 class="display shop__title"><?php woocommerce_page_title(); ?></h1>

		<?php if ( is_tax() && term_description() ) : ?>
			<div class="shop__intro"><?php echo wp_kses_post( term_description() ); ?></div>
		<?php endif; ?>

		<?php if ( ! is_wp_error( $shop_cats ) && $shop_cats ) : ?>
			<nav class="shop__filters" aria-label="<?php esc_attr_e( 'Product categories', 'shop-child' ); ?>">
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo $current_term ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All', 'shop-child' ); ?></a>
				<?php foreach ( $shop_cats as $shop_cat ) : ?>
					<a href="<?php echo esc_url( get_term_link( $shop_cat ) ); ?>"<?php echo (int) $shop_cat->term_id === (int) $current_term ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $shop_cat->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</header>

	<div class="shop__tools">
		<?php
		woocommerce_output_all_notices();
		if ( woocommerce_product_loop() ) {
			woocommerce_result_count();
			woocommerce_catalog_ordering();
		}
		?>
	</div>

	<?php
	if ( woocommerce_product_loop() ) {
		woocommerce_product_loop_start();

		if ( wc_get_loop_prop( 'total' ) ) {
			while ( have_posts() ) {
				the_post();
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			}
		}

		woocommerce_product_loop_end();
		do_action( 'woocommerce_after_shop_loop' );
	} else {
		do_action( 'woocommerce_no_products_found' );
	}
	?>
</div>

<?php
get_footer();
