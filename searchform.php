<?php
/**
 * Custom search form.
 *
 * @package FintLink
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-form__label">
		<span class="screen-reader-text"><?php esc_html_e( '搜索：', 'fintlink-theme' ); ?></span>
		<input
			type="search"
			class="search-field"
			placeholder="<?php echo esc_attr_x( '输入关键词…', 'placeholder', 'fintlink-theme' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			name="s"
		>
	</label>
	<button type="submit" class="search-submit"><?php esc_html_e( '搜索', 'fintlink-theme' ); ?></button>
</form>
