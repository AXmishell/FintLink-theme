<?php
/**
 * The template for displaying all pages.
 *
 * @package FintLink
 */

get_header();
?>
<div id="content" class="site-content container site-content--narrow">
	<?php fintlink_breadcrumb(); ?>

	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', 'page' );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>
</div>
<?php
get_footer();
