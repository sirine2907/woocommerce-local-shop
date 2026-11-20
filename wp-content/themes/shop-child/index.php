<?php
/**
 * Fallback template (posts, archives, search). The shop has no blog, so this stays simple.
 *
 * @package Shop_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="plain-page">
	<h1 class="page__title">
		<?php echo is_search() ? esc_html__( 'Search results', 'shop-child' ) : esc_html( get_the_archive_title() ? get_the_archive_title() : get_bloginfo( 'name' ) ); ?>
	</h1>

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'page__article' ); ?>>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="page__content"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found here.', 'shop-child' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
