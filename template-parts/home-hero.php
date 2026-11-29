<?php
/**
 * Home hero with search and quick category cards.
 *
 * @package FintLink
 */

$fintlink_description = get_bloginfo( 'description', 'display' );
$fintlink_hero_tags   = get_tags(
	array(
		'number'  => 8,
		'orderby' => 'count',
		'order'   => 'DESC',
	)
);

if ( ! $fintlink_hero_tags ) {
	$fintlink_hero_tags = get_categories(
		array(
			'number'     => 8,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => false,
		)
	);
}

$fintlink_quick_cards = fintlink_get_quick_cards();
?>
<div class="container">
	<section class="home-hero" aria-labelledby="home-hero-title">
		<div class="home-hero__inner">
			<p class="home-hero__eyebrow"><?php esc_html_e( '发现 · 阅读 · 思考', 'fintlink-theme' ); ?></p>
			<h1 id="home-hero-title" class="home-hero__title"><?php bloginfo( 'name' ); ?></h1>
			<p class="home-hero__desc"><?php echo esc_html( $fintlink_description ? $fintlink_description : __( '发现值得阅读的深度内容，用更少的时间，读到更有价值的信息。', 'fintlink-theme' ) ); ?></p>

			<div class="home-hero__search">
				<?php get_search_form(); ?>
			</div>

			<?php if ( $fintlink_hero_tags ) : ?>
				<div class="home-hero__tags">
					<span><?php esc_html_e( '热门：', 'fintlink-theme' ); ?></span>
					<?php foreach ( $fintlink_hero_tags as $fintlink_tag ) : ?>
						<?php
						$fintlink_tag_link = get_term_link( $fintlink_tag );
						$fintlink_tag_link = is_wp_error( $fintlink_tag_link ) ? home_url( '/' ) : $fintlink_tag_link;
						?>
						<a href="<?php echo esc_url( $fintlink_tag_link ); ?>">
							<?php echo esc_html( $fintlink_tag->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $fintlink_quick_cards ) : ?>
		<div class="quick-cards" style="<?php echo esc_attr( '--fl-cards-count:' . (int) count( $fintlink_quick_cards ) ); ?>">
			<?php foreach ( $fintlink_quick_cards as $fintlink_card ) : ?>
				<a class="quick-card quick-card--<?php echo esc_attr( $fintlink_card['color'] ); ?>" href="<?php echo esc_url( $fintlink_card['url'] ); ?>">
					<span class="quick-card__icon"><?php fintlink_icon( $fintlink_card['icon'] ); ?></span>
					<span class="quick-card__text">
						<strong><?php echo esc_html( $fintlink_card['title'] ); ?></strong>
						<em><?php echo esc_html( $fintlink_card['desc'] ); ?></em>
					</span>
					<span class="quick-card__arrow" aria-hidden="true"><?php fintlink_icon( 'arrow-right' ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
