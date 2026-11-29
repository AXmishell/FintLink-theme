<?php
/**
 * The template for displaying 404 pages.
 *
 * @package FintLink
 */

get_header();
?>
<div id="content" class="site-content container site-content--narrow">
	<?php fintlink_breadcrumb(); ?>

	<main id="primary" class="site-main">
		<section class="error-404 panel">
			<p class="error-404__code" aria-hidden="true">404</p>
			<h1 class="page-title"><?php esc_html_e( '页面走丢了', 'fintlink-theme' ); ?></h1>
			<p class="error-404__desc"><?php esc_html_e( '你访问的页面可能已被删除、改名，或者从未存在过。换个关键词试试？', 'fintlink-theme' ); ?></p>

			<div class="error-404__search">
				<?php get_search_form(); ?>
			</div>

			<div class="error-404__actions">
				<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '返回首页', 'fintlink-theme' ); ?></a>
				<a class="btn btn--ghost" href="<?php echo esc_url( get_year_link( wp_date( 'Y' ) ) ); ?>"><?php esc_html_e( '浏览归档', 'fintlink-theme' ); ?></a>
			</div>
		</section>
	</main>
</div>
<?php
get_footer();
