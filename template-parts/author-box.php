<?php
/**
 * Author bio box for single posts.
 *
 * @package FintLink
 */

$fintlink_author_id   = (int) get_the_author_meta( 'ID' );
$fintlink_author_desc = get_the_author_meta( 'description' );
?>
<section class="panel author-box">
	<?php echo get_avatar( $fintlink_author_id, 64, '', '', array( 'class' => 'author-box__avatar' ) ); ?>

	<div class="author-box__body">
		<p class="author-box__label"><?php esc_html_e( '关于作者', 'fintlink-theme' ); ?></p>
		<h2 class="author-box__name">
			<a href="<?php echo esc_url( get_author_posts_url( $fintlink_author_id ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a>
		</h2>
		<p class="author-box__desc">
			<?php
			echo esc_html(
				$fintlink_author_desc
					? $fintlink_author_desc
					: __( '热爱记录与分享，持续关注技术、产品与生活方式的交叉地带。', 'fintlink-theme' )
			);
			?>
		</p>
		<a class="author-box__link" href="<?php echo esc_url( get_author_posts_url( $fintlink_author_id ) ); ?>">
			<?php esc_html_e( '查看全部文章', 'fintlink-theme' ); ?>
			<?php fintlink_icon( 'arrow-right' ); ?>
		</a>
	</div>
</section>
