<?php
/**
 * Login screen enhancements.
 *
 * Replaces the default WordPress login screen with a FintLink branded card
 * when enabled under Settings → FintLink 主题设置.
 *
 * @package FintLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the custom login screen is enabled.
 *
 * @return bool
 */
function fintlink_is_login_beautified() {
	return '1' === (string) get_theme_mod( 'fintlink_login_enabled', '0' );
}

/**
 * Enqueues the login stylesheet.
 */
function fintlink_login_assets() {
	if ( ! fintlink_is_login_beautified() ) {
		return;
	}

	$css_path = get_template_directory() . '/assets/css/login.css';
	$version  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : FINTLINK_VERSION;

	wp_enqueue_style(
		'fintlink-login',
		get_template_directory_uri() . '/assets/css/login.css',
		array( 'login' ),
		$version
	);
}
add_action( 'login_enqueue_scripts', 'fintlink_login_assets' );

/**
 * Adds the custom background and the saved color scheme to the login page.
 */
function fintlink_login_inline_styles() {
	if ( ! fintlink_is_login_beautified() ) {
		return;
	}

	$background = trim( (string) get_theme_mod( 'fintlink_login_bg', '' ) );
	$css        = ':root{--fintlink-login-bg:' . ( $background ? 'url("' . esc_url( $background ) . '")' : 'none' ) . ';}';

	wp_add_inline_style( 'fintlink-login', $css );
}
add_action( 'login_enqueue_scripts', 'fintlink_login_inline_styles', 20 );

/**
 * Applies the front-end color scheme before the login page paints.
 */
function fintlink_login_color_scheme() {
	if ( ! fintlink_is_login_beautified() ) {
		return;
	}
	?>
	<script>
		(function () {
			try {
				var saved = localStorage.getItem('fintlink-color-scheme');
				if (saved === 'dark') {
					document.documentElement.classList.add('fintlink-login-dark');
				} else if (saved === 'light') {
					document.documentElement.classList.add('fintlink-login-light');
				}
			} catch (e) {}
		})();
	</script>
	<?php
}
add_action( 'login_head', 'fintlink_login_color_scheme', 1 );

/**
 * Adds a body class used to scope the custom styles.
 *
 * @param string[] $classes Login body classes.
 * @return string[]
 */
function fintlink_login_body_class( $classes ) {
	if ( fintlink_is_login_beautified() ) {
		$classes[] = 'fintlink-login';

		if ( '' !== trim( (string) get_theme_mod( 'fintlink_login_bg', '' ) ) ) {
			$classes[] = 'fintlink-login-has-bg';
		}
	}

	return $classes;
}
add_filter( 'login_body_class', 'fintlink_login_body_class' );

/**
 * Points the hidden WordPress logo link to the site home page.
 *
 * @param string $url Default logo URL.
 * @return string
 */
function fintlink_login_header_url( $url ) {
	return fintlink_is_login_beautified() ? home_url( '/' ) : $url;
}
add_filter( 'login_headerurl', 'fintlink_login_header_url' );

/**
 * Replaces the "Powered by WordPress" logo text.
 *
 * @param string $text Default logo text.
 * @return string
 */
function fintlink_login_header_text( $text ) {
	return fintlink_is_login_beautified() ? get_bloginfo( 'name', 'display' ) : $text;
}
add_filter( 'login_headertext', 'fintlink_login_header_text' );

/**
 * Keeps the document title on-brand.
 *
 * @param string $login_title Full document title.
 * @param string $title       Current screen title.
 * @return string
 */
function fintlink_login_document_title( $login_title, $title ) {
	if ( ! fintlink_is_login_beautified() ) {
		return $login_title;
	}

	return esc_html( $title ) . ' &lsaquo; ' . esc_html( get_bloginfo( 'name', 'display' ) );
}
add_filter( 'login_title', 'fintlink_login_document_title', 10, 2 );

/**
 * Prints the brand block above the login form.
 *
 * @param string $message Existing login message.
 * @return string
 */
function fintlink_login_message( $message ) {
	if ( ! fintlink_is_login_beautified() ) {
		return $message;
	}

	$site_name = get_bloginfo( 'name', 'display' );
	$title     = trim( (string) get_theme_mod( 'fintlink_login_title', '' ) );
	$subtitle  = trim( (string) get_theme_mod( 'fintlink_login_subtitle', '' ) );

	if ( '' === $title ) {
		$title = $site_name;
	}

	if ( '' === $subtitle ) {
		$subtitle = get_bloginfo( 'description', 'display' );

		if ( '' === $subtitle ) {
			$subtitle = __( '欢迎回来，登录后继续阅读与互动。', 'fintlink-theme' );
		}
	}

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$logo    = $logo_id ? wp_get_attachment_image(
		$logo_id,
		'full',
		false,
		array(
			'alt'   => '',
			'class' => 'fintlink-login-brand__logo',
		)
	) : '';

	ob_start();
	?>
	<div class="fintlink-login-brand">
		<?php if ( $logo ) : ?>
			<a class="fintlink-login-brand__mark fintlink-login-brand__mark--logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" tabindex="-1" aria-hidden="true">
				<?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php else : ?>
			<span class="fintlink-login-brand__mark" aria-hidden="true">
				<?php fintlink_icon( 'login' ); ?>
			</span>
		<?php endif; ?>

		<h2 class="fintlink-login-brand__title">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( $title ); ?></a>
		</h2>

		<?php if ( '' !== $subtitle ) : ?>
			<p class="fintlink-login-brand__desc"><?php echo esc_html( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean() . $message;
}
add_filter( 'login_message', 'fintlink_login_message' );

/**
 * Rewrites the "back to site" link with the current site name.
 *
 * @param string $link Default link markup.
 * @return string
 */
function fintlink_login_site_link( $link ) {
	if ( ! fintlink_is_login_beautified() ) {
		return $link;
	}

	return sprintf(
		'<a href="%1$s">&larr; %2$s</a>',
		esc_url( home_url( '/' ) ),
		esc_html__( '返回首页', 'fintlink-theme' )
	);
}
add_filter( 'login_site_html_link', 'fintlink_login_site_link' );
