<?php
/**
 * The template for displaying all single posts.
 *
 * @package FintLink
 */

get_header();
?>
<div id="content" class="site-content container">
	<div class="content-area">
		<?php fintlink_breadcrumb(); ?>

		<main id="primary" class="site-main">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'single' );
				fintlink_the_post_navigation();
				get_template_part( 'template-parts/author-box' );
				get_template_part( 'template-parts/related-posts' );

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</main>
	</div>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
