<?php
/**
 * Template part for displaying a page.
 *
 * @package FintLink
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--page panel' ); ?>>
	<header class="entry-header">
		<h1 class="entry-title"><?php the_title(); ?></h1>
	</header>

	<?php fintlink_post_thumbnail( 'fintlink-featured', 'entry-thumbnail', 'eager' ); ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( '页面分页', 'fintlink-theme' ) . '"><span class="page-links__label">' . esc_html__( '分页：', 'fintlink-theme' ) . '</span>',
				'after'  => '</nav>',
			)
		);
		?>
	</div>
</article>
