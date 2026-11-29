<?php
/**
 * Custom template tags for this theme.
 *
 * @package FintLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fintlink_posted_on' ) ) :
	/**
	 * Prints the published / modified date of the current post.
	 */
	function fintlink_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated screen-reader-text" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		printf(
			'<span class="posted-on"><span class="screen-reader-text">%1$s</span><a href="%2$s" rel="bookmark">%3$s</a></span>',
			esc_html__( '发布于', 'fintlink-theme' ),
			esc_url( get_permalink() ),
			$time_string // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		);
	}
endif;

if ( ! function_exists( 'fintlink_posted_by' ) ) :
	/**
	 * Prints the author of the current post.
	 */
	function fintlink_posted_by() {
		printf(
			'<span class="byline">%1$s<span class="screen-reader-text">%2$s</span><a class="url fn n" href="%3$s">%4$s</a></span>',
			get_avatar( get_the_author_meta( 'ID' ), 24, '', '', array( 'class' => 'byline__avatar' ) ),
			esc_html__( '作者', 'fintlink-theme' ),
			esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);
	}
endif;

if ( ! function_exists( 'fintlink_reading_time' ) ) :
	/**
	 * Estimates the reading time of the current post in minutes.
	 *
	 * @return int Reading time in minutes, minimum 1.
	 */
	function fintlink_reading_time() {
		$content = wp_strip_all_tags( get_the_content() );
		$length  = function_exists( 'mb_strlen' ) ? mb_strlen( $content, 'UTF-8' ) : strlen( $content );

		return max( 1, (int) ceil( $length / 400 ) );
	}
endif;

if ( ! function_exists( 'fintlink_entry_categories' ) ) :
	/**
	 * Prints the categories of the current post.
	 *
	 * @param string $class Optional wrapper class.
	 */
	function fintlink_entry_categories( $class = 'entry-categories' ) {
		$categories = get_the_category_list( ', ' );

		if ( ! $categories ) {
			return;
		}

		printf(
			'<div class="%1$s">%2$s</div>',
			esc_attr( $class ),
			$categories // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
		);
	}
endif;

if ( ! function_exists( 'fintlink_entry_tags' ) ) :
	/**
	 * Prints the tags of the current post.
	 */
	function fintlink_entry_tags() {
		$tags = get_the_tag_list( '', ' ' );

		if ( ! $tags ) {
			return;
		}

		printf(
			'<div class="entry-tags"><span class="entry-tags__label">%1$s</span>%2$s</div>',
			esc_html__( '标签：', 'fintlink-theme' ),
			$tags // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
		);
	}
endif;

if ( ! function_exists( 'fintlink_post_thumbnail' ) ) :
	/**
	 * Prints the post thumbnail when available.
	 *
	 * @param string $size    Registered image size.
	 * @param string $class   Optional wrapper class.
	 * @param string $loading Loading strategy, "lazy" or "eager".
	 */
	function fintlink_post_thumbnail( $size = 'fintlink-card', $class = '', $loading = 'lazy' ) {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}
		?>
		<figure class="post-thumbnail <?php echo esc_attr( $class ); ?>">
			<?php if ( is_singular() ) : ?>
				<?php the_post_thumbnail( $size, array( 'loading' => $loading ) ); ?>
			<?php else : ?>
				<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
					<?php the_post_thumbnail( $size, array( 'loading' => $loading ) ); ?>
				</a>
			<?php endif; ?>
		</figure>
		<?php
	}
endif;

if ( ! function_exists( 'fintlink_excerpt' ) ) :
	/**
	 * Returns a plain-text excerpt that also works for CJK content.
	 *
	 * @param int $length Maximum number of characters for auto excerpts.
	 * @return string
	 */
	function fintlink_excerpt( $length = 100 ) {
		if ( has_excerpt() ) {
			return wp_strip_all_tags( get_the_excerpt() );
		}

		$content = wp_strip_all_tags( get_the_content() );

		return wp_html_excerpt( $content, $length, '…' );
	}
endif;

if ( ! function_exists( 'fintlink_get_featured_ids' ) ) :
	/**
	 * Returns the IDs of sticky posts showcased in the home featured section.
	 *
	 * @return int[]
	 */
	function fintlink_get_featured_ids() {
		static $ids = null;

		if ( null !== $ids ) {
			return $ids;
		}

		$sticky = get_option( 'sticky_posts' );

		if ( empty( $sticky ) ) {
			$ids = array();
			return $ids;
		}

		$ids = get_posts(
			array(
				'post__in'            => array_map( 'intval', $sticky ),
				'posts_per_page'      => 5,
				'fields'              => 'ids',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
			)
		);

		$ids = array_map( 'intval', $ids );

		return $ids;
	}
endif;

if ( ! function_exists( 'fintlink_get_quick_card_color_options' ) ) :
	/**
	 * Returns the color choices available to quick cards.
	 *
	 * @return array<string, string>
	 */
	function fintlink_get_quick_card_color_options() {
		return array(
			'pink'   => __( '粉色', 'fintlink-theme' ),
			'blue'   => __( '蓝色', 'fintlink-theme' ),
			'green'  => __( '绿色', 'fintlink-theme' ),
			'yellow' => __( '黄色', 'fintlink-theme' ),
		);
	}
endif;

if ( ! function_exists( 'fintlink_get_quick_card_icon_options' ) ) :
	/**
	 * Returns the icon choices available to quick cards.
	 *
	 * @return array<string, string>
	 */
	function fintlink_get_quick_card_icon_options() {
		return array(
			'spark'  => __( '闪光', 'fintlink-theme' ),
			'fire'   => __( '火焰', 'fintlink-theme' ),
			'grid'   => __( '网格', 'fintlink-theme' ),
			'folder' => __( '文件夹', 'fintlink-theme' ),
			'heart'  => __( '爱心', 'fintlink-theme' ),
			'cpu'    => __( '芯片', 'fintlink-theme' ),
			'chart'  => __( '图表', 'fintlink-theme' ),
			'book'   => __( '书本', 'fintlink-theme' ),
			'rss'    => __( 'RSS', 'fintlink-theme' ),
			'eye'    => __( '眼睛', 'fintlink-theme' ),
			'clock'  => __( '时钟', 'fintlink-theme' ),
			'mail'   => __( '邮件', 'fintlink-theme' ),
		);
	}
endif;

if ( ! function_exists( 'fintlink_get_custom_quick_cards' ) ) :
	/**
	 * Returns the quick cards saved from the theme settings page.
	 *
	 * @return array[]
	 */
	function fintlink_get_custom_quick_cards() {
		$stored = get_theme_mod( 'fintlink_quick_cards', array() );

		if ( ! is_array( $stored ) ) {
			return array();
		}

		$color_keys = array_keys( fintlink_get_quick_card_color_options() );
		$icon_keys  = array_keys( fintlink_get_quick_card_icon_options() );
		$cards      = array();

		foreach ( array_slice( array_values( $stored ), 0, 4 ) as $index => $card ) {
			if ( ! is_array( $card ) ) {
				continue;
			}

			$title = isset( $card['title'] ) && is_scalar( $card['title'] ) ? trim( (string) $card['title'] ) : '';

			if ( '' === $title ) {
				continue;
			}

			$color = isset( $card['color'] ) && is_scalar( $card['color'] ) ? (string) $card['color'] : '';
			$icon  = isset( $card['icon'] ) && is_scalar( $card['icon'] ) ? (string) $card['icon'] : '';
			$url   = isset( $card['url'] ) && is_scalar( $card['url'] ) ? (string) $card['url'] : '';

			$cards[] = array(
				'title' => $title,
				'desc'  => isset( $card['desc'] ) && is_scalar( $card['desc'] ) ? (string) $card['desc'] : '',
				'url'   => '' !== $url ? $url : home_url( '/' ),
				'icon'  => in_array( $icon, $icon_keys, true ) ? $icon : 'spark',
				'color' => in_array( $color, $color_keys, true ) ? $color : $color_keys[ $index % 4 ],
				'badge' => isset( $card['badge'] ) && is_scalar( $card['badge'] ) ? (string) $card['badge'] : '',
			);
		}

		return $cards;
	}
endif;

if ( ! function_exists( 'fintlink_get_quick_cards' ) ) :
	/**
	 * Returns the shortcut cards used by the home header.
	 *
	 * Uses the cards saved in the theme settings when the custom mode is
	 * enabled. Otherwise cards are built from the most used categories and
	 * completed with static fallbacks so the layout never collapses on a
	 * fresh install.
	 *
	 * @return array[]
	 */
	function fintlink_get_quick_cards() {
		if ( 'custom' === (string) get_theme_mod( 'fintlink_quick_cards_mode', 'auto' ) ) {
			$custom_cards = fintlink_get_custom_quick_cards();

			if ( $custom_cards ) {
				return $custom_cards;
			}
		}

		$cards      = array();
		$colors     = array( 'pink', 'blue', 'green', 'yellow' );
		$icons      = array( 'spark', 'fire', 'grid', 'folder' );
		$color_map  = array(
			'tech'     => 'blue',
			'business' => 'yellow',
			'culture'  => 'pink',
			'life'     => 'green',
		);
		$icon_map   = array(
			'tech'     => 'cpu',
			'business' => 'chart',
			'culture'  => 'book',
			'life'     => 'heart',
		);
		$categories = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 4,
				'hide_empty' => true,
			)
		);

		foreach ( $categories as $index => $category ) {
			$link = get_category_link( $category );

			$cards[] = array(
				'title' => $category->name,
				'desc'  => sprintf(
					/* translators: %s: post count. */
					_n( '%s 篇文章', '%s 篇文章', $category->count, 'fintlink-theme' ),
					number_format_i18n( $category->count )
				),
				'url'   => is_wp_error( $link ) ? home_url( '/' ) : $link,
				'icon'  => isset( $icon_map[ $category->slug ] ) ? $icon_map[ $category->slug ] : $icons[ $index % 4 ],
				'color' => isset( $color_map[ $category->slug ] ) ? $color_map[ $category->slug ] : $colors[ $index % 4 ],
				'badge' => number_format_i18n( $category->count ),
			);
		}

		$first_tag     = get_tags(
			array(
				'number'  => 1,
				'orderby' => 'count',
				'order'   => 'DESC',
			)
		);
		$first_tag_url = home_url( '/' );

		if ( $first_tag ) {
			$first_tag_link = get_term_link( $first_tag[0] );

			if ( ! is_wp_error( $first_tag_link ) ) {
				$first_tag_url = $first_tag_link;
			}
		}

		$fallbacks = array(
			array(
				'title' => __( '最新文章', 'fintlink-theme' ),
				'desc'  => __( '查看全部更新', 'fintlink-theme' ),
				'url'   => home_url( '/' ),
				'icon'  => 'spark',
				'color' => 'pink',
				'badge' => __( 'NEW', 'fintlink-theme' ),
			),
			array(
				'title' => __( '热门标签', 'fintlink-theme' ),
				'desc'  => __( '按兴趣浏览', 'fintlink-theme' ),
				'url'   => $first_tag_url,
				'icon'  => 'folder',
				'color' => 'green',
				'badge' => __( 'HOT', 'fintlink-theme' ),
			),
			array(
				'title' => __( '文章归档', 'fintlink-theme' ),
				'desc'  => __( '按时间回顾', 'fintlink-theme' ),
				'url'   => get_year_link( wp_date( 'Y' ) ),
				'icon'  => 'grid',
				'color' => 'yellow',
				'badge' => __( 'TOP', 'fintlink-theme' ),
			),
			array(
				'title' => __( 'RSS 订阅', 'fintlink-theme' ),
				'desc'  => __( '第一时间获取更新', 'fintlink-theme' ),
				'url'   => get_feed_link(),
				'icon'  => 'rss',
				'color' => 'blue',
				'badge' => __( 'RSS', 'fintlink-theme' ),
			),
		);

		foreach ( $fallbacks as $fallback ) {
			if ( count( $cards ) >= 4 ) {
				break;
			}

			$cards[] = $fallback;
		}

		return $cards;
	}
endif;

if ( ! function_exists( 'fintlink_the_pagination' ) ) :
	/**
	 * Prints pagination for archive-style loops.
	 */
	function fintlink_the_pagination() {
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => esc_html__( '上一页', 'fintlink-theme' ),
				'next_text' => esc_html__( '下一页', 'fintlink-theme' ),
				'class'     => 'pagination',
			)
		);
	}
endif;

if ( ! function_exists( 'fintlink_the_post_navigation' ) ) :
	/**
	 * Prints previous / next post navigation.
	 */
	function fintlink_the_post_navigation() {
		the_post_navigation(
			array(
				'prev_text' => '<span class="nav-subtitle">' . esc_html__( '上一篇', 'fintlink-theme' ) . '</span><span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__( '下一篇', 'fintlink-theme' ) . '</span><span class="nav-title">%title</span>',
			)
		);
	}
endif;

if ( ! function_exists( 'fintlink_breadcrumb' ) ) :
	/**
	 * Prints a lightweight breadcrumb trail.
	 */
	function fintlink_breadcrumb() {
		if ( is_front_page() ) {
			return;
		}

		echo '<nav class="breadcrumb" aria-label="' . esc_attr__( '面包屑导航', 'fintlink-theme' ) . '">';
		echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( '首页', 'fintlink-theme' ) . '</a>';
		echo '<span class="breadcrumb__sep" aria-hidden="true">/</span>';

		if ( is_singular() ) {
			$fintlink_breadcrumb_categories = get_the_category();

			if ( $fintlink_breadcrumb_categories ) {
				printf(
					'<a href="%1$s">%2$s</a><span class="breadcrumb__sep" aria-hidden="true">/</span>',
					esc_url( get_category_link( $fintlink_breadcrumb_categories[0] ) ),
					esc_html( $fintlink_breadcrumb_categories[0]->name )
				);
			}

			echo '<span class="breadcrumb__current" aria-current="page">' . esc_html( get_the_title() ) . '</span>';
		} elseif ( is_search() ) {
			echo '<span class="breadcrumb__current" aria-current="page">' . esc_html__( '搜索结果', 'fintlink-theme' ) . '</span>';
		} elseif ( is_404() ) {
			echo '<span class="breadcrumb__current" aria-current="page">404</span>';
		} else {
			echo '<span class="breadcrumb__current" aria-current="page">' . wp_kses_post( get_the_archive_title() ) . '</span>';
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'fintlink_get_sidebar_search_widget' ) ) :
	/**
	 * Finds the first core/search block widget in a sidebar.
	 *
	 * @param string $sidebar_id Sidebar ID.
	 * @return array|null {
	 *     @type string $id      Widget ID.
	 *     @type string $content Block content.
	 * }
	 */
	function fintlink_get_sidebar_search_widget( $sidebar_id = 'sidebar-1' ) {
		$sidebars = wp_get_sidebars_widgets();

		if ( empty( $sidebars[ $sidebar_id ] ) || ! is_array( $sidebars[ $sidebar_id ] ) ) {
			return null;
		}

		$block_widgets = get_option( 'widget_block' );

		if ( ! is_array( $block_widgets ) ) {
			return null;
		}

		foreach ( $sidebars[ $sidebar_id ] as $widget_id ) {
			if ( ! is_string( $widget_id ) || 0 !== strpos( $widget_id, 'block-' ) ) {
				continue;
			}

			$instance_number = (int) substr( $widget_id, strlen( 'block-' ) );
			$content         = isset( $block_widgets[ $instance_number ]['content'] ) ? $block_widgets[ $instance_number ]['content'] : '';

			if ( '' === $content ) {
				continue;
			}

			$blocks = parse_blocks( $content );

			if ( ! empty( $blocks[0]['blockName'] ) && 'core/search' === $blocks[0]['blockName'] ) {
				return array(
					'id'      => $widget_id,
					'content' => $content,
				);
			}
		}

		return null;
	}
endif;

if ( ! function_exists( 'fintlink_render_sidebar_search_widget' ) ) :
	/**
	 * Renders the first search block widget of a sidebar.
	 *
	 * @param string $sidebar_id Sidebar ID.
	 * @return string|null Widget ID when rendered, null otherwise.
	 */
	function fintlink_render_sidebar_search_widget( $sidebar_id = 'sidebar-1' ) {
		$search_widget = fintlink_get_sidebar_search_widget( $sidebar_id );
		$sidebar       = wp_get_sidebar( $sidebar_id );

		if ( ! $search_widget || ! $sidebar ) {
			return null;
		}

		the_widget(
			'WP_Widget_Block',
			array( 'content' => $search_widget['content'] ),
			array(
				'before_widget' => sprintf( $sidebar['before_widget'], esc_attr( $search_widget['id'] ), 'widget_block' ),
				'after_widget'  => $sidebar['after_widget'],
				'before_title'  => $sidebar['before_title'],
				'after_title'   => $sidebar['after_title'],
			)
		);

		return $search_widget['id'];
	}
endif;
