<?php
/**
 * Site header: small nav bar, the big wordmark and (on the home page) two captions.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_home  = is_front_page();
$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : shop_child_home_url();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'shop-child' ); ?></a>

<header class="site-header<?php echo $is_home ? '' : ' site-header--compact'; ?>">
	<div class="site-header__bar">
		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu">
			<span class="menu-toggle__lines" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'shop-child' ); ?></span>
		</button>

		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'shop-child' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__list',
					'fallback_cb'    => 'shop_child_fallback_menu',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<?php shop_child_language_switcher(); ?>

		<?php if ( $cart_url ) : ?>
			<a class="site-header__cart" href="<?php echo esc_url( $cart_url ); ?>">
				<?php esc_html_e( 'Bag', 'shop-child' ); ?>
				<span class="cart-count"><?php echo (int) shop_child_cart_count(); ?></span>
			</a>
		<?php endif; ?>
	</div>

	<?php if ( $is_home ) : ?>
		<h1 class="site-wordmark"><a href="<?php echo esc_url( shop_child_home_url() ); ?>"><?php echo esc_html( shop_child_wordmark() ); ?></a></h1>

		<div class="site-header__captions">
			<p><?php esc_html_e( 'Simple, honest skincare for every skin type', 'shop-child' ); ?></p>
			<p><?php esc_html_e( 'Delivered across Tunisia, pay when it arrives', 'shop-child' ); ?></p>
		</div>
	<?php else : ?>
		<p class="site-wordmark"><a href="<?php echo esc_url( shop_child_home_url() ); ?>"><?php echo esc_html( shop_child_wordmark() ); ?></a></p>
	<?php endif; ?>
</header>

<div class="menu-overlay" id="site-menu" hidden>
	<button class="menu-overlay__close" type="button">
		<?php echo shop_child_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'shop-child' ); ?></span>
	</button>
	<nav class="menu-overlay__nav" aria-label="<?php esc_attr_e( 'Menu', 'shop-child' ); ?>">
		<ul>
			<li><a href="<?php echo esc_url( shop_child_home_url() ); ?>"><?php esc_html_e( 'Home', 'shop-child' ); ?></a></li>
			<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop', 'shop-child' ); ?></a></li>
			<?php
			$shop_cats = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
				)
			);
			if ( ! is_wp_error( $shop_cats ) ) :
				foreach ( $shop_cats as $shop_cat ) :
					?>
					<li class="is-sub"><a href="<?php echo esc_url( get_term_link( $shop_cat ) ); ?>"><?php echo esc_html( $shop_cat->name ); ?></a></li>
					<?php
				endforeach;
			endif;
			foreach ( array( 'a-propos', 'contact' ) as $shop_slug ) :
				$shop_page = shop_child_page( $shop_slug );
				if ( $shop_page ) :
					?>
					<li><a href="<?php echo esc_url( get_permalink( $shop_page ) ); ?>"><?php echo esc_html( get_the_title( $shop_page ) ); ?></a></li>
					<?php
				endif;
			endforeach;
			if ( $cart_url ) :
				?>
				<li><a href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'Bag', 'shop-child' ); ?> (<span class="cart-count"><?php echo (int) shop_child_cart_count(); ?></span>)</a></li>
				<li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Account', 'shop-child' ); ?></a></li>
			<?php endif; ?>
		</ul>
	</nav>
	<?php shop_child_language_switcher( 'lang-switch--overlay' ); ?>
</div>

<main id="main" class="site-main">
