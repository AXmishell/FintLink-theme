<?php
/**
 * Template part for displaying a single post.
 *
 * @package FintLink
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--single panel' ); ?>>
	<header class="entry-header">
		<?php fintlink_entry_categories(); ?>

		<h1 class="entry-title"><?php the_title(); ?></h1>

		<div class="entry-meta">
			<?php fintlink_posted_by(); ?>
			<?php fintlink_posted_on(); ?>
			<span class="entry-meta__item"><?php fintlink_icon( 'clock' ); ?><?php printf( esc_html__( '%d 分钟阅读', 'fintlink-theme' ), (int) fintlink_reading_time() ); ?></span>
			<a class="entry-meta__item" href="#comments"><?php fintlink_icon( 'comment' ); ?><?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?><?php esc_html_e( '条评论', 'fintlink-theme' ); ?></a>
		</div>
	</header>

	<?php fintlink_post_thumbnail( 'fintlink-featured', 'entry-thumbnail', 'eager' ); ?>

	<div class="entry-content">
		<?php
		the_content(
			sprintf(
				wp_kses(
					/* translators: %s: post title. */
					__( '继续阅读<span class="screen-reader-text">“%s”</span>', 'fintlink-theme' ),
					array(
						'span' => array( 'class' => array() ),
					)
				),
				get_the_title()
			)
		);

		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( '文章分页', 'fintlink-theme' ) . '"><span class="page-links__label">' . esc_html__( '分页：', 'fintlink-theme' ) . '</span>',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<footer class="entry-footer">
		<?php fintlink_entry_tags(); ?>
	</footer>
</article>
