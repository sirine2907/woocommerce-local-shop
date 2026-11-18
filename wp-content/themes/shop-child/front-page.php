<?php
/**
 * Home page.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/product-strip' );
get_template_part( 'template-parts/home/inspired' );
get_template_part( 'template-parts/home/best-sellers' );
get_template_part( 'template-parts/home/skincare-year' );
get_template_part( 'template-parts/home/tips' );
get_template_part( 'template-parts/home/featured-product' );
get_template_part( 'template-parts/home/closing' );

get_footer();
