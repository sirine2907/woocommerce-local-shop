<?php
/**
 * Home: one last big photo before the footer.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="closing" aria-label="<?php esc_attr_e( 'Our promise', 'shop-child' ); ?>">
	<?php shop_child_photo( 'closing', __( 'Woman relaxing with a cream mask on her face', 'shop-child' ), 'rose', 'photo--fill' ); ?>
</section>
