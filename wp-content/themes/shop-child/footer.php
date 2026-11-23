<?php
/**
 * Site footer: note, link columns and the big wordmark again.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';

// Phone, WhatsApp and email come from WooCommerce > Settings > General (shop-extras plugin).
$contact = function_exists( 'shop_extras_contact' ) ? shop_extras_contact() : array(
	'phone'         => '',
	'phone_link'    => '',
	'whatsapp_link' => '',
	'email'         => '',
);
?>
</main>

<footer class="site-footer">
	<div class="site-footer__grid">
		<p class="site-footer__note">
			<?php esc_html_e( "Don't let misinformation steer you wrong. We separate fact from fiction to help you understand what really works for your skin.", 'shop-child' ); ?>
		</p>

		<div class="site-footer__cols">
			<div>
				<h2><?php esc_html_e( 'Shop', 'shop-child' ); ?></h2>
				<ul>
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'All products', 'shop-child' ); ?></a></li>
					<?php endif; ?>
					<?php
					$shop_foot_cats = get_terms(
						array(
							'taxonomy'   => 'product_cat',
							'hide_empty' => true,
							'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
						)
					);
					if ( ! is_wp_error( $shop_foot_cats ) ) :
						foreach ( $shop_foot_cats as $shop_foot_cat ) :
							?>
							<li><a href="<?php echo esc_url( get_term_link( $shop_foot_cat ) ); ?>"><?php echo esc_html( $shop_foot_cat->name ); ?></a></li>
							<?php
						endforeach;
					endif;
					?>
				</ul>
			</div>

			<div>
				<h2><?php esc_html_e( 'Help', 'shop-child' ); ?></h2>
				<ul>
					<?php if ( $cart_url ) : ?>
						<li><a href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'Your bag', 'shop-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'shop-child' ); ?></a></li>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'shop-child' ); ?></a></li>
					<?php endif; ?>
					<?php
					foreach ( array( 'a-propos', 'contact' ) as $shop_slug ) :
						$shop_page = shop_child_page( $shop_slug );
						if ( $shop_page ) :
							?>
							<li><a href="<?php echo esc_url( get_permalink( $shop_page ) ); ?>"><?php echo esc_html( get_the_title( $shop_page ) ); ?></a></li>
							<?php
						endif;
					endforeach;
					?>
				</ul>
			</div>

			<div>
				<h2><?php esc_html_e( 'Visit us', 'shop-child' ); ?></h2>
				<ul>
					<li><?php esc_html_e( 'Sousse, Tunisia', 'shop-child' ); ?></li>
					<?php if ( $contact['phone'] ) : ?>
						<li><a href="<?php echo esc_url( $contact['phone_link'] ); ?>" dir="ltr"><?php echo esc_html( $contact['phone'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( $contact['whatsapp_link'] ) : ?>
						<li><a href="<?php echo esc_url( $contact['whatsapp_link'] ); ?>" rel="noopener" target="_blank">WhatsApp</a></li>
					<?php endif; ?>
					<?php if ( $contact['email'] ) : ?>
						<li><a href="mailto:<?php echo esc_attr( antispambot( $contact['email'] ) ); ?>"><?php echo esc_html( antispambot( $contact['email'] ) ); ?></a></li>
					<?php endif; ?>
					<li><?php esc_html_e( 'Cash on delivery, all of Tunisia', 'shop-child' ); ?></li>
				</ul>
			</div>
		</div>
	</div>

	<div class="site-footer__legal">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . shop_child_wordmark() ); ?></p>
		<ul>
			<?php
			foreach ( array( 'conditions-generales-de-vente', 'livraison-et-retours', 'politique-de-confidentialite', 'mentions-legales' ) as $legal_slug ) :
				$legal_page = shop_child_page( $legal_slug );
				if ( $legal_page ) :
					?>
					<li><a href="<?php echo esc_url( get_permalink( $legal_page ) ); ?>"><?php echo esc_html( get_the_title( $legal_page ) ); ?></a></li>
					<?php
				endif;
			endforeach;
			?>
		</ul>
	</div>

	<div class="site-footer__brand">
		<p class="site-footer__tag"><?php esc_html_e( 'Tips for eco-friendly skincare', 'shop-child' ); ?></p>
		<p class="site-wordmark site-wordmark--footer"><?php echo esc_html( shop_child_wordmark() ); ?></p>
	</div>
</footer>

<?php
// The shop only sets the cookies it needs (cart, language), so this is a notice, not a consent form.
$privacy_page = shop_child_page( 'politique-de-confidentialite' );
?>
<div class="cookie-note" role="region" aria-label="<?php esc_attr_e( 'Cookies', 'shop-child' ); ?>" hidden>
	<p>
		<?php esc_html_e( 'We only use the cookies the shop needs to work: your bag and your language.', 'shop-child' ); ?>
		<?php if ( $privacy_page ) : ?>
			<a href="<?php echo esc_url( get_permalink( $privacy_page ) ); ?>"><?php esc_html_e( 'Learn more', 'shop-child' ); ?></a>
		<?php endif; ?>
	</p>
	<button type="button" class="cookie-note__ok"><?php esc_html_e( 'OK', 'shop-child' ); ?></button>
</div>

<?php wp_footer(); ?>
</body>
</html>
