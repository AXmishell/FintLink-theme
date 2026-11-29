<?php
/**
 * The template for displaying search results.
 *
 * @package FintLink
 */

get_header();
?>
<div id="content" class="site-content container">
	<div class="content-area">
		<?php fintlink_breadcrumb(); ?>

		<main id="primary" class="site-main">
			<header class="page-header panel">
				<h1 class="page-title">
					<?php
					printf(
						/* translators: %s: search query. */
						esc_html__( '“%s” 的搜索结果', 'fintlink-theme' ),
						'<span class="search-query">' . esc_html( get_search_query() ) . '</span>'
					);
					?>
				</h1>

				<?php if ( have_posts() ) : ?>
					<p class="page-header__meta">
						<?php
						printf(
							/* translators: %s: post count. */
							esc_html__( '找到 %s 篇相关文章', 'fintlink-theme' ),
							esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) )
						);
						?>
					</p>
				<?php endif; ?>

				<div class="search-form--results">
					<?php get_search_form(); ?>
				</div>
			</header>

			<?php if ( have_posts() ) : ?>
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
