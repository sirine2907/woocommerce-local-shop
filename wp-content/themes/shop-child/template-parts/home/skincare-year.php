<?php
/**
 * Home: "Skin Care <year>" editorial block with a photo collage.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="skin section">
	<header class="skin__head">
		<h2 class="display skin__title">
			<?php
			/* translators: %s: current year. */
			printf( esc_html__( 'Skin Care %s', 'shop-child' ), esc_html( wp_date( 'Y' ) ) );
			?>
		</h2>
		<p class="skin__aside"><?php esc_html_e( 'Guides for different skin types (oily, dry, combination) and routines for morning and night.', 'shop-child' ); ?></p>
		<p class="skin__text"><?php esc_html_e( 'We believe that glowing skin is more than just a beauty standard. It is a reflection of self-care, confidence and well-being. Our mission is to offer skincare that nourishes your skin with the purest ingredients.', 'shop-child' ); ?></p>
	</header>

	<div class="skin__collage">
		<div class="skin__a"><?php shop_child_photo( 'skin-texture', __( 'An amber serum bottle in the sun', 'shop-child' ), 'sand' ); ?></div>
		<div class="skin__b">
			<?php shop_child_photo( 'skin-hand', __( 'A hand holding a small dropper bottle', 'shop-child' ), 'cool' ); ?>
			<p><?php esc_html_e( 'In-depth reviews of popular products, including pros, cons and personal experiences.', 'shop-child' ); ?></p>
		</div>
		<div class="skin__c"><?php shop_child_photo( 'skin-jar', __( 'Face oil on a wooden tray with eucalyptus', 'shop-child' ), 'rose' ); ?></div>
		<div class="skin__d"><?php shop_child_photo( 'skin-dropper', __( 'Oil dropped from a bottle into a palm', 'shop-child' ), 'cool' ); ?></div>
	</div>
</section>
