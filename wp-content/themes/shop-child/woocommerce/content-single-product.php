<?php
/**
 * Product page body: the detail block, reviews and a row of related products.
 *
 * @package Shop_Child
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress-generated form markup.
	return;
}

$related_ids = wc_get_related_products( $product->get_id(), 4 );
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'product-page', $product ); ?>>
	<?php
	get_template_part(
		'template-parts/product-detail',
		null,
		array(
			'product' => $product,
			'context' => 'single',
		)
	);
	?>

	<?php if ( comments_open() ) : ?>
		<section class="product-page__reviews">
			<?php comments_template(); ?>
		</section>
	<?php endif; ?>

	<?php if ( $related_ids ) : ?>
		<section class="product-page__related">
			<h2 class="display"><?php esc_html_e( 'You may also like', 'shop-child' ); ?></h2>
			<ul class="tiles">
				<?php foreach ( $related_ids as $related_id ) : ?>
					<li class="tiles__item">
						<?php get_template_part( 'template-parts/product-tile', null, array( 'product' => wc_get_product( $related_id ) ) ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
