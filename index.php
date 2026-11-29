<?php
/**
 * The main template file: magazine-style blog home.
 *
 * @package FintLink
 */

get_header();

get_template_part( 'template-parts/header-slider' );
?>
<div class="container home-layout">
	<div class="home-main">
		<?php get_template_part( 'template-parts/featured' ); ?>

		<section class="panel feed-panel">
			<div class="feed-tabs" role="tablist" aria-label="<?php esc_attr_e( '文章列表', 'fintlink-theme' ); ?>">
				<button type="button" class="feed-tab is-active" id="tab-latest" role="tab" aria-selected="true" aria-controls="pane-latest">
					<?php fintlink_icon( 'spark' ); ?>
					<?php esc_html_e( '最新文章', 'fintlink-theme' ); ?>
				</button>
				<button type="button" class="feed-tab" id="tab-hot" role="tab" aria-selected="false" aria-controls="pane-hot" tabindex="-1">
					<?php fintlink_icon( 'fire' ); ?>
					<?php esc_html_e( '热门推荐', 'fintlink-theme' ); ?>
				</button>
			</div>

			<div id="pane-latest" class="feed-pane is-active" role="tabpanel" aria-labelledby="tab-latest">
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
			</div>

			<div id="pane-hot" class="feed-pane" role="tabpanel" aria-labelledby="tab-hot" hidden>
				<?php
				$fintlink_hot_query = new WP_Query(
					array(
						'posts_per_page'      => 6,
						'ignore_sticky_posts' => true,
						'orderby'             => array(
							'comment_count' => 'DESC',
							'date'          => 'DESC',
						),
						'no_found_rows'       => true,
						'post__not_in'        => fintlink_get_featured_ids(),
					)
				);

				if ( $fintlink_hot_query->have_posts() ) :
					?>
					<div class="post-grid post-grid--2 <?php echo esc_attr( fintlink_get_card_grid_classes() ); ?>">
						<?php
						while ( $fintlink_hot_query->have_posts() ) :
							$fintlink_hot_query->the_post();
							get_template_part( 'template-parts/content', 'card' );
						endwhile;
						?>
					</div>
				<?php else : ?>
					<p class="empty-note"><?php esc_html_e( '暂时没有更多热门文章。', 'fintlink-theme' ); ?></p>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</section>
	</div>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
