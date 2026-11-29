<?php
/**
 * The template for displaying archive pages.
 *
 * @package FintLink
 */

get_header();
?>
<div id="content" class="site-content container">
	<div class="content-area">
		<?php fintlink_breadcrumb(); ?>

		<main id="primary" class="site-main">
			<?php if ( have_posts() ) : ?>
				<header class="page-header panel">
					<?php
					the_archive_title( '<h1 class="page-title">', '</h1>' );
					the_archive_description( '<div class="archive-description">', '</div>' );
					?>
					<p class="page-header__meta">
						<?php
						printf(
							/* translators: %s: post count. */
							esc_html__( '共收录 %s 篇文章', 'fintlink-theme' ),
							esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) )
						);
						?>
					</p>
				</header>

				<div class="post-grid post-grid--2 <?php echo esc_attr( fintlink_get_card_grid_classes() ); ?>">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>

				<?php fintlink_the_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</main>
	</div>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
