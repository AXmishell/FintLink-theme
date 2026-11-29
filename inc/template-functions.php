<?php
/**
 * Hooks and filters that extend WordPress core behaviour.
 *
 * @package FintLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Serves local SVG avatars so the theme does not depend on Gravatar.
 *
 * Chinese networks often cannot reach secure.gravatar.com; a local avatar
 * set keeps the page fast and avoids broken images.
 *
 * @param array        $args        Avatar arguments.
 * @param mixed        $id_or_email User ID, email, WP_User, WP_Post or WP_Comment.
 * @return array
 */
function fintlink_local_avatar( $args, $id_or_email ) {
	if ( ! apply_filters( 'fintlink_use_local_avatar', true, $id_or_email ) ) {
		return $args;
	}

	$name = '';

	if ( $id_or_email instanceof WP_User ) {
		$name = $id_or_email->display_name;
	} elseif ( $id_or_email instanceof WP_Comment ) {
		$name = $id_or_email->comment_author;
	} elseif ( $id_or_email instanceof WP_Post ) {
		$user = get_userdata( (int) $id_or_email->post_author );
		if ( $user ) {
			$name = $user->display_name;
		}
	} elseif ( is_numeric( $id_or_email ) ) {
		$user = get_userdata( (int) $id_or_email );
		if ( $user ) {
			$name = $user->display_name;
		}
	} elseif ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
		$name = strstr( $id_or_email, '@', true );
	}

	$name = trim( (string) $name );

	if ( '' === $name ) {
		$name = get_bloginfo( 'name' );
	}

	if ( '' === $name ) {
		$name = __( '访客', 'fintlink-theme' );
	}

	$avatar_index = ( abs( (int) crc32( $name ) ) % 6 ) + 1;

	$args['url']          = get_template_directory_uri() . '/assets/images/avatars/avatar-' . $avatar_index . '.svg';
	$args['found_avatar'] = true;

	return $args;
}
add_filter( 'get_avatar_data', 'fintlink_local_avatar', 99, 2 );

/**
 * Fallback for the primary menu: home link plus top-level pages.
 */
function fintlink_menu_fallback() {
	echo '<ul id="primary-menu" class="menu">';
	printf(
		'<li class="menu-item"><a href="%1$s">%2$s</a></li>',
		esc_url( home_url( '/' ) ),
		esc_html__( '首页', 'fintlink-theme' )
	);
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	echo '</ul>';
}

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function fintlink_body_classes( $classes ) {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	$sidebar_contexts = is_home() || is_archive() || is_search() || is_singular( 'post' );

	if ( is_active_sidebar( 'sidebar-1' ) && $sidebar_contexts ) {
		$classes[] = 'has-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'fintlink_body_classes' );

/**
 * Keeps the featured sticky posts out of the home loop.
 *
 * @param WP_Query $query The WP_Query instance.
 */
function fintlink_exclude_featured_from_home( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}

	$featured_ids = fintlink_get_featured_ids();

	if ( empty( $featured_ids ) ) {
		return;
	}

	$query->set( 'post__not_in', $featured_ids );
	$query->set( 'ignore_sticky_posts', true );
}
add_action( 'pre_get_posts', 'fintlink_exclude_featured_from_home' );

/**
 * Filters the excerpt length.
 *
 * @param int $length Excerpt length.
 * @return int
 */
function fintlink_excerpt_length( $length ) {
	return is_admin() ? $length : 28;
}
add_filter( 'excerpt_length', 'fintlink_excerpt_length' );

/**
 * Filters the excerpt "more" string.
 *
 * @param string $more The string shown after the excerpt.
 * @return string
 */
function fintlink_excerpt_more( $more ) {
	return is_admin() ? $more : '…';
}
add_filter( 'excerpt_more', 'fintlink_excerpt_more' );

/**
 * Adds a pingback header when appropriate.
 */
function fintlink_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'fintlink_pingback_header' );

/**
 * Registers custom block styles.
 */
function fintlink_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/button',
		array(
			'name'  => 'outline',
			'label' => esc_html__( '描边', 'fintlink-theme' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'bordered',
			'label' => esc_html__( '卡片引用', 'fintlink-theme' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'checkmark',
			'label' => esc_html__( '对勾列表', 'fintlink-theme' ),
		)
	);
}
add_action( 'init', 'fintlink_register_block_styles' );

/**
 * Registers the theme pattern category.
 */
function fintlink_register_pattern_categories() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category(
		'fintlink-theme',
		array(
			'label' => esc_html__( 'FintLink 预设', 'fintlink-theme' ),
		)
	);
}
add_action( 'init', 'fintlink_register_pattern_categories' );
