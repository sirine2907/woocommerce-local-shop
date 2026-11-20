<?php
/**
 * Page not found.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="plain-page">
	<h1 class="page__title"><?php esc_html_e( 'Page not found', 'shop-child' ); ?></h1>
	<p><?php esc_html_e( 'That page does not exist any more. Try the shop instead.', 'shop-child' ); ?></p>
	<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
		<p><a class="btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Go to the shop', 'shop-child' ); ?></a></p>
	<?php endif; ?>
</div>

<?php
get_footer();
