<?php
/**
 * Plain pages (About, Contact, Cart, Checkout, My account).
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="plain-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'page__article' ); ?>>
			<h1 class="page__title"><?php the_title(); ?></h1>
			<div class="page__content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</div>

<?php
get_footer();
