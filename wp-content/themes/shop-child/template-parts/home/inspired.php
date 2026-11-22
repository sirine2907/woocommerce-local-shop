<?php
/**
 * Home: "Inspired by nature" statement with two photos.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="inspired section">
	<h2 class="display inspired__title">
		<?php esc_html_e( 'Inspired by', 'shop-child' ); ?><br>
		<?php esc_html_e( 'Nature Driven by Results', 'shop-child' ); ?>
	</h2>

	<div class="inspired__a">
		<?php shop_child_photo( 'inspired-dropper', __( 'Serum dropped onto the back of a hand', 'shop-child' ), 'sand' ); ?>
	</div>
	<div class="inspired__b">
		<?php shop_child_photo( 'inspired-pads', __( 'Towel, brush and soap laid out for a skincare routine', 'shop-child' ), 'warm' ); ?>
	</div>
	<p class="inspired__text">
		<?php esc_html_e( 'We believe that glowing skin is more than just a beauty standard. It is a reflection of self-care, confidence and well-being. Our mission is to offer skincare that nourishes your skin with the purest ingredients.', 'shop-child' ); ?>
	</p>
</section>
