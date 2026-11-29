<?php
/**
 * Template part for displaying a "nothing found" message.
 *
 * @package FintLink
 */
?>
<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( '没有找到内容', 'fintlink-theme' ); ?></h1>
	</header>

	<div class="page-content">
		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p>
				<?php
				printf(
					wp_kses(
						/* translators: %s: new post URL. */
						__( '准备发布第一篇文章？<a href="%s">从这里开始</a>。', 'fintlink-theme' ),
						array(
							'a' => array( 'href' => array() ),
						)
					),
					esc_url( admin_url( 'post-new.php' ) )
				);
				?>
			</p>
		<?php elseif ( is_search() ) : ?>
			<p><?php esc_html_e( '没有匹配的搜索结果，请尝试其他关键词。', 'fintlink-theme' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( '这里暂时没有内容，试试搜索吧。', 'fintlink-theme' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
