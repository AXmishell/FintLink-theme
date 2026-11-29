<?php
/**
 * FintLink functions and definitions.
 *
 * @package FintLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FINTLINK_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/template-functions.php';
require_once get_template_directory() . '/inc/header-slider.php';
require_once get_template_directory() . '/inc/login.php';
require_once get_template_directory() . '/inc/theme-settings.php';

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function fintlink_setup() {
	load_theme_textdomain( 'fintlink-theme', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	set_post_thumbnail_size( 1280, 720, true );
	add_image_size( 'fintlink-card', 720, 405, true );
	add_image_size( 'fintlink-featured', 1280, 640, true );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => esc_html__( '主菜单', 'fintlink-theme' ),
			'footer'  => esc_html__( '页脚菜单', 'fintlink-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'fintlink_setup' );

/**
 * Sets the content width in pixels, based on the theme's design.
 */
function fintlink_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'fintlink_content_width', 720 );
}
add_action( 'after_setup_theme', 'fintlink_content_width', 0 );

/**
 * Enqueues scripts and styles.
 */
function fintlink_scripts() {
	wp_enqueue_style( 'fintlink-style', get_stylesheet_uri(), array(), FINTLINK_VERSION );

	$fintlink_main_css = get_template_directory() . '/assets/css/main.css';
	$fintlink_main_ver = file_exists( $fintlink_main_css ) ? (string) filemtime( $fintlink_main_css ) : FINTLINK_VERSION;

	wp_enqueue_style(
		'fintlink-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'fintlink-style' ),
		$fintlink_main_ver
	);

	wp_enqueue_script(
		'fintlink-navigation',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		FINTLINK_VERSION,
		true
	);
	wp_script_add_data( 'fintlink-navigation', 'strategy', 'defer' );

	wp_enqueue_script(
		'fintlink-sidebar',
		get_template_directory_uri() . '/assets/js/sidebar.js',
		array(),
		FINTLINK_VERSION,
		true
	);
	wp_script_add_data( 'fintlink-sidebar', 'strategy', 'defer' );
	wp_localize_script( 'fintlink-sidebar', 'fintlinkSidebarSettings', fintlink_get_sidebar_collapse_settings() );

	if ( is_home() ) {
		wp_enqueue_script(
			'fintlink-home-align',
			get_template_directory_uri() . '/assets/js/home-align.js',
			array(),
			FINTLINK_VERSION,
			true
		);
		wp_script_add_data( 'fintlink-home-align', 'strategy', 'defer' );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fintlink_scripts' );

/**
 * Applies the sidebar user card cover image chosen in the theme settings.
 */
function fintlink_user_card_cover_styles() {
	$cover = trim( (string) get_theme_mod( 'fintlink_user_card_cover', '' ) );

	if ( '' === $cover ) {
		return;
	}

	$css = '.user-card__cover{background-image:url("' . esc_url( $cover ) . '");background-position:center;background-size:cover;background-repeat:no-repeat;}';

	wp_add_inline_style( 'fintlink-main', $css );
}
add_action( 'wp_enqueue_scripts', 'fintlink_user_card_cover_styles', 20 );

/**
 * Registers widget areas.
 */
function fintlink_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( '侧边栏', 'fintlink-theme' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( '文章、归档与搜索页面右侧的小工具区域。', 'fintlink-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( '页脚小工具', 'fintlink-theme' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( '页脚区域的小工具。', 'fintlink-theme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'fintlink_widgets_init' );
