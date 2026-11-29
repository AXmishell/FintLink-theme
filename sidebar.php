<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package FintLink
 */

$fintlink_post_count     = (int) wp_count_posts( 'post' )->publish;
$fintlink_category_count = (int) wp_count_terms(
	array(
		'taxonomy'   => 'category',
		'hide_empty' => true,
	)
);
$fintlink_comment_count  = (int) wp_count_comments()->approved;
?>
<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( '侧边栏', 'fintlink-theme' ); ?>">
	<?php
	// Render the search widget above the user card, then skip it in the widget list below.
	$fintlink_search_widget_id = fintlink_render_sidebar_search_widget( 'sidebar-1' );

	if ( $fintlink_search_widget_id ) {
		$fintlink_exclude_search_widget = static function ( $sidebars_widgets ) use ( $fintlink_search_widget_id ) {
			if ( ! empty( $sidebars_widgets['sidebar-1'] ) && is_array( $sidebars_widgets['sidebar-1'] ) ) {
				$sidebars_widgets['sidebar-1'] = array_values(
					array_diff( $sidebars_widgets['sidebar-1'], array( $fintlink_search_widget_id ) )
				);
			}

			return $sidebars_widgets;
		};

		add_filter( 'sidebars_widgets', $fintlink_exclude_search_widget );
	}
	?>

	<section class="sidebar-card user-card">
		<div class="user-card__cover" aria-hidden="true"></div>
		<div class="user-card__body">
			<?php if ( is_user_logged_in() ) : ?>
				<?php $fintlink_current_user = wp_get_current_user(); ?>
				<?php echo get_avatar( $fintlink_current_user->ID, 64, '', '', array( 'class' => 'user-card__avatar' ) ); ?>
				<p class="user-card__name"><?php echo esc_html( $fintlink_current_user->display_name ); ?></p>
				<p class="user-card__desc"><?php esc_html_e( '欢迎回来，继续你的阅读之旅。', 'fintlink-theme' ); ?></p>
				<div class="user-card__actions">
					<a class="btn btn--primary btn--sm" href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>"><?php esc_html_e( '个人中心', 'fintlink-theme' ); ?></a>
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( '退出登录', 'fintlink-theme' ); ?></a>
				</div>
			<?php else : ?>
				<span class="user-card__avatar user-card__avatar--guest"><?php fintlink_icon( 'user' ); ?></span>
				<p class="user-card__name"><?php printf( esc_html__( 'HI！欢迎来到%s', 'fintlink-theme' ), esc_html( get_bloginfo( 'name' ) ) ); ?></p>
				<p class="user-card__desc"><?php esc_html_e( '登录后可以参与评论、收藏文章，获得更完整的阅读体验。', 'fintlink-theme' ); ?></p>
				<div class="user-card__actions">
					<a class="btn btn--primary btn--sm" href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( '登录', 'fintlink-theme' ); ?></a>
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( '注册', 'fintlink-theme' ); ?></a>
				</div>
			<?php endif; ?>

			<div class="user-card__stats">
				<div><strong><?php echo esc_html( number_format_i18n( $fintlink_post_count ) ); ?></strong><span><?php esc_html_e( '文章', 'fintlink-theme' ); ?></span></div>
				<div><strong><?php echo esc_html( number_format_i18n( $fintlink_category_count ) ); ?></strong><span><?php esc_html_e( '分类', 'fintlink-theme' ); ?></span></div>
				<div><strong><?php echo esc_html( number_format_i18n( $fintlink_comment_count ) ); ?></strong><span><?php esc_html_e( '评论', 'fintlink-theme' ); ?></span></div>
			</div>
		</div>
	</section>

	<section class="sidebar-card hot-posts">
		<h2 class="sidebar-card__title"><?php esc_html_e( '热门文章', 'fintlink-theme' ); ?><span class="sidebar-card__badge"><?php fintlink_icon( 'fire' ); ?></span></h2>
		<?php
		$fintlink_hot_sidebar = new WP_Query(
			array(
				'posts_per_page'      => 5,
				'ignore_sticky_posts' => true,
				'orderby'             => array(
					'comment_count' => 'DESC',
					'date'          => 'DESC',
				),
				'no_found_rows'       => true,
			)
		);

		if ( $fintlink_hot_sidebar->have_posts() ) :
			?>
			<div class="hot-posts__list" id="fintlink-hot-posts-list">
				<?php
				$fintlink_rank = 0;

				while ( $fintlink_hot_sidebar->have_posts() ) :
					$fintlink_hot_sidebar->the_post();
					++$fintlink_rank;
					?>
					<a class="hot-post" href="<?php the_permalink(); ?>">
						<span class="hot-post__rank"><?php echo esc_html( str_pad( (string) $fintlink_rank, 2, '0', STR_PAD_LEFT ) ); ?></span>
						<?php if ( has_post_thumbnail() ) : ?>
							<span class="hot-post__thumb"><?php the_post_thumbnail( 'fintlink-card', array( 'loading' => 'lazy' ) ); ?></span>
						<?php endif; ?>
						<span class="hot-post__body">
							<span class="hot-post__title"><?php the_title(); ?></span>
							<span class="hot-post__meta"><?php echo esc_html( get_the_date() ); ?></span>
						</span>
					</a>
				<?php endwhile; ?>
			</div>
			<?php if ( $fintlink_rank > 3 ) : ?>
				<?php
				$fintlink_hot_more_label = sprintf(
					/* translators: %d: number of hot posts. */
					__( '展开全部 %d 篇', 'fintlink-theme' ),
					$fintlink_rank
				);
				?>
				<button
					type="button"
					class="sidebar-more"
					data-sidebar-more="hot-posts"
					data-more-label="<?php echo esc_attr( $fintlink_hot_more_label ); ?>"
					data-less-label="<?php esc_attr_e( '收起', 'fintlink-theme' ); ?>"
					aria-expanded="false"
					aria-controls="fintlink-hot-posts-list"
				>
					<span class="sidebar-more__label"><?php echo esc_html( $fintlink_hot_more_label ); ?></span>
					<?php fintlink_icon( 'chevron-down', 'sidebar-more__icon' ); ?>
				</button>
			<?php endif; ?>
			<?php
			wp_reset_postdata();
		else :
			?>
			<p class="empty-note"><?php esc_html_e( '暂无文章。', 'fintlink-theme' ); ?></p>
		<?php endif; ?>
	</section>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>

	<?php
	if ( isset( $fintlink_exclude_search_widget ) ) {
		remove_filter( 'sidebars_widgets', $fintlink_exclude_search_widget );
	}
	?>

	<?php
	$fintlink_tags = get_tags(
		array(
			'number'  => 20,
			'orderby' => 'count',
			'order'   => 'DESC',
		)
	);

	if ( $fintlink_tags && ! is_wp_error( $fintlink_tags ) ) :
		$fintlink_tag_total = count( $fintlink_tags );
		?>
		<section class="sidebar-card sidebar-tags">
			<h2 class="sidebar-card__title"><?php esc_html_e( '热门标签', 'fintlink-theme' ); ?></h2>
			<div class="tagcloud" id="fintlink-tags-list">
				<?php foreach ( $fintlink_tags as $fintlink_tag ) : ?>
					<a href="<?php echo esc_url( get_tag_link( $fintlink_tag ) ); ?>"><?php echo esc_html( $fintlink_tag->name ); ?></a>
				<?php endforeach; ?>
			</div>
			<?php if ( $fintlink_tag_total > 8 ) : ?>
				<?php
				$fintlink_tags_more_label = sprintf(
					/* translators: %d: number of tags. */
					__( '展开全部 %d 个标签', 'fintlink-theme' ),
					$fintlink_tag_total
				);
				?>
				<button
					type="button"
					class="sidebar-more"
					data-sidebar-more="sidebar-tags"
					data-more-label="<?php echo esc_attr( $fintlink_tags_more_label ); ?>"
					data-less-label="<?php esc_attr_e( '收起标签', 'fintlink-theme' ); ?>"
					aria-expanded="false"
					aria-controls="fintlink-tags-list"
				>
					<span class="sidebar-more__label"><?php echo esc_html( $fintlink_tags_more_label ); ?></span>
					<?php fintlink_icon( 'chevron-down', 'sidebar-more__icon' ); ?>
				</button>
			<?php endif; ?>
		</section>
	<?php endif; ?>
</aside>
