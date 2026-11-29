<?php
/**
 * Related posts for single posts.
 *
 * @package FintLink
 */

$fintlink_related_cats = wp_get_post_categories( get_the_ID() );
$fintlink_related_ids  = array();

if ( $fintlink_related_cats ) {
	$fintlink_related_ids = get_posts(
		array(
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'category__in'        => $fintlink_related_cats,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		)
	);
}

if ( count( $fintlink_related_ids ) < 3 ) {
	$fintlink_fill_ids = get_posts(
		array(
			'posts_per_page'      => 3 - count( $fintlink_related_ids ),
			'post__not_in'        => array_merge( array( get_the_ID() ), $fintlink_related_ids ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		)
	);

	$fintlink_related_ids = array_merge( $fintlink_related_ids, $fintlink_fill_ids );
}

if ( empty( $fintlink_related_ids ) ) {
	return;
}

$fintlink_related = new WP_Query(
	array(
		'post__in'            => $fintlink_related_ids,
		'posts_per_page'      => 3,
		'orderby'             => 'post__in',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $fintlink_related->have_posts() ) {
	return;
}
?>
<section class="panel related-posts">
	<h2 class="panel-title">
		<?php fintlink_icon( 'spark' ); ?>
		<?php esc_html_e( '相关推荐', 'fintlink-theme' ); ?>
	</h2>

	<div class="related-grid">
		<?php
		while ( $fintlink_related->have_posts() ) :
			$fintlink_related->the_post();
			$fintlink_related_categories = get_the_category();
			$fintlink_related_category   = $fintlink_related_categories ? $fintlink_related_categories[0] : null;
			?>
			<a class="related-card" href="<?php the_permalink(); ?>">
				<span class="related-card__thumb">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'fintlink-card', array( 'loading' => 'lazy' ) ); ?>
					<?php else : ?>
						<span class="related-card__placeholder"><?php fintlink_icon( 'spark' ); ?></span>
					<?php endif; ?>
				</span>
				<span class="related-card__body">
					<?php if ( $fintlink_related_category ) : ?>
						<span class="related-card__cat"><?php echo esc_html( $fintlink_related_category->name ); ?></span>
					<?php endif; ?>
					<span class="related-card__title"><?php the_title(); ?></span>
					<span class="related-card__meta"><?php echo esc_html( get_the_date() ); ?></span>
				</span>
			</a>
		<?php endwhile; ?>
	</div>
</section>
<?php
wp_reset_postdata();
