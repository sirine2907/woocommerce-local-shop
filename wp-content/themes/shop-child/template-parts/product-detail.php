<?php
/**
 * Product detail block: gallery and info on the left, picture in the middle, buy box on the right.
 *
 * Used by the home page ('home') and by the product page ('single').
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$detail_product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $detail_product instanceof WC_Product ) {
	return;
}

$detail_context = isset( $args['context'] ) ? $args['context'] : 'single';
$detail_id      = $detail_product->get_id();
$image_ids      = array_filter( array_merge( array( $detail_product->get_image_id() ), $detail_product->get_gallery_image_ids() ) );
$tags           = get_the_terms( $detail_id, 'product_tag' );
$rating_count   = $detail_product->get_rating_count();
$panels         = array(
	'description' => array( __( 'Description', 'shop-child' ), '' ),
	'benefits'    => array( __( 'Benefits', 'shop-child' ), get_post_meta( $detail_id, '_shop_benefits', true ) ),
	'how-to-use'  => array( __( 'How to use', 'shop-child' ), get_post_meta( $detail_id, '_shop_how_to_use', true ) ),
	'ingredients' => array( __( 'Key ingredients', 'shop-child' ), get_post_meta( $detail_id, '_shop_key_ingredients', true ) ),
);
$title_tag      = 'single' === $detail_context ? 'h1' : 'h2';
?>
<div class="detail detail--<?php echo esc_attr( $detail_context ); ?>" style="--tint: <?php echo esc_attr( shop_child_tint( $detail_product ) ); ?>">
	<div class="detail__side">
		<?php if ( count( $image_ids ) > 1 ) : ?>
			<ul class="detail__thumbs">
				<?php foreach ( $image_ids as $index => $image_id ) : ?>
					<li>
						<button type="button" class="detail__thumb<?php echo 0 === $index ? ' is-active' : ''; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'woocommerce_single' ) ); ?>" aria-label="<?php /* translators: %d: picture number. */ echo esc_attr( sprintf( __( 'Show picture %d', 'shop-child' ), $index + 1 ) ); ?>">
							<?php echo wp_get_attachment_image( $image_id, 'shop_child_tile', false, array( 'loading' => 'lazy' ) ); ?>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="accordion">
			<?php
			foreach ( $panels as $panel_key => $panel ) :
				$is_description = 'description' === $panel_key;
				if ( ! $is_description && ! $panel[1] ) {
					continue;
				}
				?>
				<details class="accordion__item" name="product-info-<?php echo esc_attr( $detail_context ); ?>"<?php echo $is_description ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $panel[0] ); ?></summary>
					<div class="accordion__body">
						<?php
						if ( $is_description ) {
							$long_text = $detail_product->get_description();
							echo wp_kses_post( wpautop( $long_text ? $long_text : $detail_product->get_short_description() ) );
						} else {
							echo wp_kses_post( wpautop( esc_html( $panel[1] ) ) );
						}
						?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="detail__stage">
		<?php echo wp_kses_post( $detail_product->get_image( 'woocommerce_single', array( 'class' => 'detail__img' ) ) ); ?>
	</div>

	<div class="detail__buy">
		<<?php echo esc_attr( $title_tag ); ?> class="detail__title"><?php echo esc_html( $detail_product->get_name() ); ?></<?php echo esc_attr( $title_tag ); ?>>

		<?php if ( wc_review_ratings_enabled() && $rating_count > 0 ) : ?>
			<div class="detail__rating">
				<?php echo wp_kses_post( wc_get_rating_html( $detail_product->get_average_rating(), $rating_count ) ); ?>
				<span>
					<?php
					/* translators: %d: number of reviews. */
					echo esc_html( sprintf( _n( '(%d review)', '(%d reviews)', $rating_count, 'shop-child' ), $rating_count ) );
					?>
				</span>
			</div>
		<?php endif; ?>

		<div class="detail__short"><?php echo wp_kses_post( wpautop( $detail_product->get_short_description() ) ); ?></div>

		<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
			<ul class="detail__tags">
				<?php foreach ( $tags as $product_tag ) : ?>
					<li><?php echo esc_html( $product_tag->name ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="options">
			<div class="option is-selected">
				<span class="option__mark" aria-hidden="true"></span>
				<span class="option__name"><?php esc_html_e( 'One time purchase', 'shop-child' ); ?></span>
				<span class="option__price"><?php echo wp_kses_post( $detail_product->get_price_html() ); ?></span>
			</div>
			<div class="option option--info">
				<span class="option__mark option__mark--dot" aria-hidden="true"></span>
				<span class="option__name"><?php esc_html_e( 'Cash on delivery', 'shop-child' ); ?></span>
				<span class="option__note"><?php esc_html_e( 'Pay when your order arrives, anywhere in Tunisia', 'shop-child' ); ?></span>
			</div>
		</div>

		<?php
		// Draw the real add to cart form for this product type (simple, variable, grouped).
		$GLOBALS['product'] = $detail_product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- the WooCommerce form template reads the global.
		woocommerce_template_single_add_to_cart();
		?>
	</div>
</div>
