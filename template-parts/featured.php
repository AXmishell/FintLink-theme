<?php
/**
 * Featured posts slider.
 *
 * @package FintLink
 */

$fintlink_featured_ids = fintlink_get_featured_ids();

if ( empty( $fintlink_featured_ids ) ) {
	return;
}

$fintlink_featured_query = new WP_Query(
	array(
		'post__in'            => $fintlink_featured_ids,
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $fintlink_featured_query->have_posts() ) {
	return;
}

$fintlink_slide_count = $fintlink_featured_query->post_count;
?>
<div class="home-slider<?php echo $fintlink_slide_count > 1 ? '' : ' home-slider--single'; ?>" data-autoplay="5200" aria-roledescription="<?php esc_attr_e( '幻灯片', 'fintlink-theme' ); ?>" aria-label="<?php esc_attr_e( '精选推荐', 'fintlink-theme' ); ?>">
	<div class="home-slider__slides">
		<?php
		$fintlink_slide_index = 0;

		while ( $fintlink_featured_query->have_posts() ) :
			$fintlink_featured_query->the_post();
			$fintlink_categories = get_the_category();
			$fintlink_category   = $fintlink_categories ? $fintlink_categories[0] : null;
			$fintlink_is_active  = 0 === $fintlink_slide_index;
			?>
			<a
				class="home-slide<?php echo $fintlink_is_active ? ' is-active' : ''; ?>"
				href="<?php the_permalink(); ?>"
				<?php echo $fintlink_is_active ? '' : 'aria-hidden="true" tabindex="-1"'; ?>
				aria-label="<?php echo esc_attr( get_the_title() ); ?>"
			>
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'fintlink-featured', array( 'class' => 'home-slide__img', 'loading' => $fintlink_is_active ? 'eager' : 'lazy' ) ); ?>
				<?php else : ?>
					<span class="home-slide__img home-slide__img--placeholder" aria-hidden="true"></span>
				<?php endif; ?>

				<span class="home-slide__shade" aria-hidden="true"></span>

				<span class="home-slide__content">
					<?php if ( $fintlink_category ) : ?>
						<span class="home-slide__cat"><?php echo esc_html( $fintlink_category->name ); ?></span>
					<?php endif; ?>
					<span class="home-slide__title"><?php the_title(); ?></span>
					<span class="home-slide__meta">
						<?php echo esc_html( get_the_date() ); ?>
						<span class="home-slide__dot">·</span>
						<?php printf( esc_html__( '%d 分钟阅读', 'fintlink-theme' ), (int) fintlink_reading_time() ); ?>
					</span>
				</span>
			</a>
			<?php
			++$fintlink_slide_index;
		endwhile;
		?>
	</div>

	<?php if ( $fintlink_slide_count > 1 ) : ?>
		<div class="home-slider__nav">
			<button type="button" class="home-slider__arrow home-slider__prev" aria-label="<?php esc_attr_e( '上一张', 'fintlink-theme' ); ?>">
				<?php fintlink_icon( 'arrow-left' ); ?>
			</button>
			<button type="button" class="home-slider__arrow home-slider__next" aria-label="<?php esc_attr_e( '下一张', 'fintlink-theme' ); ?>">
				<?php fintlink_icon( 'arrow-right' ); ?>
			</button>
		</div>

		<div class="home-slider__dots">
			<?php for ( $fintlink_dot = 0; $fintlink_dot < $fintlink_slide_count; $fintlink_dot++ ) : ?>
				<button
					type="button"
					class="home-slider__dot<?php echo 0 === $fintlink_dot ? ' is-active' : ''; ?>"
					data-index="<?php echo esc_attr( $fintlink_dot ); ?>"
					aria-label="<?php echo esc_attr( sprintf( __( '第 %d 张', 'fintlink-theme' ), $fintlink_dot + 1 ) ); ?>"
				></button>
			<?php endfor; ?>
		</div>
	<?php endif; ?>
</div>
<?php
wp_reset_postdata();
