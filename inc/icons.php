<?php
/**
 * Inline SVG icon helper.
 *
 * @package FintLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fintlink_get_icon' ) ) :
	/**
	 * Returns an inline SVG icon.
	 *
	 * @param string $name  Icon name.
	 * @param string $class Optional CSS class.
	 * @return string
	 */
	function fintlink_get_icon( $name, $class = '' ) {
		$icons = array(
			'search'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4.2-4.2"/>',
			'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
			'close'       => '<path d="m6 6 12 12M18 6 6 18"/>',
			'sun'         => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
			'moon'        => '<path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a6.5 6.5 0 0 0 9.8 9.8Z"/>',
			'user'        => '<circle cx="12" cy="8" r="3.4"/><path d="M5 20a7 7 0 0 1 14 0"/>',
			'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
			'arrow-left'  => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
			'chevron-up'  => '<path d="m6 15 6-6 6 6"/>',
			'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
			'comment'     => '<path d="M21 11.5a8.4 8.4 0 0 1-8.4 8.4H7l-4 3v-5.6A8.4 8.4 0 0 1 11.4 3h1.2A8.4 8.4 0 0 1 21 11.5Z"/>',
			'clock'       => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/>',
			'fire'        => '<path d="M12 3s5 4 5 9a5 5 0 0 1-10 0c0-2 1-3.5 2.5-5 .2 1.5.8 2.6 1.8 3.2.3-1.9.5-4.4-.3-7.2Z"/>',
			'folder'      => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>',
			'rss'         => '<circle cx="5.5" cy="18.5" r="1.5"/><path d="M4 11a9 9 0 0 1 9 9M4 4a16 16 0 0 1 16 16"/>',
			'spark'       => '<path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9Z"/>',
			'grid'        => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
			'eye'         => '<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.6"/>',
			'login'       => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5M15 12H3"/>',
			'heart'       => '<path d="M20.8 5.6a5.2 5.2 0 0 0-7.4 0L12 7l-1.4-1.4a5.2 5.2 0 0 0-7.4 7.4L12 21l8.8-8a5.2 5.2 0 0 0 0-7.4Z"/>',
			'cpu'         => '<rect x="7" y="7" width="10" height="10" rx="2"/><path d="M9 3v2M15 3v2M9 19v2M15 19v2M3 9h2M3 15h2M19 9h2M19 15h2"/>',
			'chart'       => '<path d="M4 20V10M10 20V4M16 20v-7"/><path d="M2 20h20"/>',
			'book'        => '<path d="M12 6c-1.5-1.5-4-2-7-2v14c3 0 5.5.5 7 2 1.5-1.5 4-2 7-2V4c-3 0-5.5.5-7 2Z"/><path d="M12 6v14"/>',
			'wechat'      => '<rect x="2.5" y="5" width="12" height="9" rx="4.5"/><rect x="9.5" y="10" width="12" height="9" rx="4.5"/><circle cx="6.5" cy="9" r=".7"/><circle cx="10.5" cy="9" r=".7"/><circle cx="13.5" cy="14" r=".7"/><circle cx="17.5" cy="14" r=".7"/>',
			'qq'          => '<path d="M12 3c-3 0-5 2.4-5 5.5 0 2 .8 3.7 2 5-.2 1.2-.7 2.2-1.4 3 1.4 0 2.6-.5 3.5-1.3.9.2 1.8.3 2.9.3s2-.1 2.9-.3c.9.8 2.1 1.3 3.5 1.3-.7-.8-1.2-1.8-1.4-3 1.2-1.3 2-3 2-5C19 5.4 17 3 12 3Z"/><circle cx="10" cy="9" r=".7"/><circle cx="14" cy="9" r=".7"/><path d="M10 12c.6.6 1.2.9 2 .9s1.4-.3 2-.9"/>',
			'mail'        => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'shield'      => '<path d="M12 3 5 6v5c0 4 3 7 7 9 4-2 7-5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
		);

		if ( ! isset( $icons[ $name ] ) ) {
			return '';
		}

		$class_attr = $class ? ' class="' . esc_attr( $class ) . '"' : '';

		return '<svg' . $class_attr . ' xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
	}
endif;

if ( ! function_exists( 'fintlink_icon' ) ) :
	/**
	 * Prints an inline SVG icon.
	 *
	 * @param string $name  Icon name.
	 * @param string $class Optional CSS class.
	 */
	function fintlink_icon( $name, $class = '' ) {
		echo fintlink_get_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup.
	}
endif;
