<?php
/**
 * Header slider: media background, centered search and shortcut cards.
 *
 * Uses the Customizer background image when one is set; otherwise builds
 * the background from recent post covers or per-post background videos.
 *
 * @package FintLink
 */

$fintlink_custom_background      = trim( (string) get_theme_mod( 'fintlink_header_bg_image', '' ) );
$fintlink_custom_background_type = (string) get_theme_mod( 'fintlink_header_bg_type', 'image' );

if ( ! in_array( $fintlink_custom_background_type, array( 'image', 'video' ), true ) ) {
	$fintlink_custom_background_path      = (string) wp_parse_url( $fintlink_custom_background, PHP_URL_PATH );
	$fintlink_custom_background_extension = strtolower( pathinfo( $fintlink_custom_background_path, PATHINFO_EXTENSION ) );

	$fintlink_custom_background_type = in_array( $fintlink_custom_background_extension, array( 'mp4', 'm4v', 'webm', 'ogv', 'ogg', 'mov' ), true ) ? 'video' : 'image';
}

if ( '' !== $fintlink_custom_background ) {
	$fintlink_custom_is_video = 'video' === $fintlink_custom_background_type;

	$fintlink_slides = array(
		array(
			'video'  => $fintlink_custom_is_video ? esc_url_raw( $fintlink_custom_background ) : '',
			'image'  => $fintlink_custom_is_video ? '' : esc_url_raw( $fintlink_custom_background ),
			'poster' => '',
		),
	);
} else {
	$fintlink_slides = fintlink_get_header_slides();
}

if ( empty( $fintlink_slides ) ) {
	$fintlink_slides[] = array(
		'video'  => '',
		'image'  => '',
		'poster' => '',
	);
}

$fintlink_hero_tags = get_tags(
	array(
		'number'  => 10,
		'orderby' => 'count',
		'order'   => 'DESC',
	)
);

if ( ! $fintlink_hero_tags ) {
	$fintlink_hero_tags = get_categories(
		array(
			'number'     => 10,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => false,
		)
	);
}

$fintlink_search_id = wp_unique_id( 'header-slider-search-' );
$fintlink_cards     = fintlink_get_quick_cards();
$fintlink_desc      = get_bloginfo( 'description', 'display' );
?>
<div class="header-slider-wrap">
	<section class="header-slider" data-interval="4000" aria-label="<?php esc_attr_e( '精选推荐', 'fintlink-theme' ); ?>">
		<div class="header-slider__slides" aria-hidden="true">
			<?php foreach ( $fintlink_slides as $fintlink_index => $fintlink_slide ) : ?>
				<div class="header-slide<?php echo 0 === $fintlink_index ? ' is-active' : ''; ?>" data-index="<?php echo esc_attr( (string) $fintlink_index ); ?>">
					<?php if ( $fintlink_slide['video'] ) : ?>
						<?php
						$fintlink_poster_attr = $fintlink_slide['poster'] ? ' poster="' . esc_url( $fintlink_slide['poster'] ) . '"' : '';
						?>
						<video class="header-slide__media" muted loop playsinline preload="metadata"<?php echo $fintlink_poster_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
							<source src="<?php echo esc_url( $fintlink_slide['video'] ); ?>">
						</video>
					<?php elseif ( $fintlink_slide['image'] ) : ?>
						<img
							class="header-slide__media"
							src="<?php echo esc_url( $fintlink_slide['image'] ); ?>"
							alt=""
							loading="<?php echo 0 === $fintlink_index ? 'eager' : 'lazy'; ?>"
							<?php echo 0 === $fintlink_index ? 'fetchpriority="high"' : ''; ?>
							decoding="async"
						>
					<?php else : ?>
						<span class="header-slide__media header-slide__media--fallback" aria-hidden="true"></span>
					<?php endif; ?>

					<span class="header-slide__shade" aria-hidden="true"></span>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="header-slider__content">
			<p class="header-slider__eyebrow"><?php esc_html_e( '发现 · 阅读 · 思考', 'fintlink-theme' ); ?></p>
			<h1 class="header-slider__title"><?php bloginfo( 'name' ); ?></h1>
			<p class="header-slider__desc">
				<?php
				echo esc_html(
					$fintlink_desc
						? $fintlink_desc
						: __( '发现值得阅读的深度内容，用更少的时间，读到更有价值的信息。', 'fintlink-theme' )
				);
				?>
			</p>

			<div class="header-slider__search">
				<form role="search" method="get" class="header-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label class="screen-reader-text" for="<?php echo esc_attr( $fintlink_search_id ); ?>"><?php esc_html_e( '搜索：', 'fintlink-theme' ); ?></label>
					<div class="header-search__field">
						<input
							id="<?php echo esc_attr( $fintlink_search_id ); ?>"
							class="header-search__input"
							type="search"
							name="s"
							value="<?php echo esc_attr( get_search_query() ); ?>"
							autocomplete="off"
						>
						<span class="header-search__placeholder" aria-hidden="true"><?php esc_html_e( '开启精彩搜索', 'fintlink-theme' ); ?></span>
					</div>
					<input type="hidden" name="type" value="post">
					<button type="submit" class="header-search__submit" aria-label="<?php esc_attr_e( '搜索', 'fintlink-theme' ); ?>">
						<?php fintlink_icon( 'search' ); ?>
					</button>
				</form>
			</div>

			<?php if ( $fintlink_hero_tags ) : ?>
				<div class="header-slider__keywords">
					<span><?php esc_html_e( '热门搜索', 'fintlink-theme' ); ?></span>
					<?php foreach ( $fintlink_hero_tags as $fintlink_tag ) : ?>
						<?php
						$fintlink_tag_url = add_query_arg(
							array(
								's'    => $fintlink_tag->name,
								'type' => 'post',
							),
							home_url( '/' )
						);
						?>
						<a href="<?php echo esc_url( $fintlink_tag_url ); ?>"><?php echo esc_html( $fintlink_tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $fintlink_cards ) : ?>
		<div class="header-slider__cards" style="<?php echo esc_attr( '--fl-cards-count:' . (int) count( $fintlink_cards ) ); ?>">
			<?php foreach ( $fintlink_cards as $fintlink_card ) : ?>
				<a class="header-card header-card--<?php echo esc_attr( $fintlink_card['color'] ); ?>" href="<?php echo esc_url( $fintlink_card['url'] ); ?>">
					<span class="header-card__icon"><?php fintlink_icon( $fintlink_card['icon'] ); ?></span>
					<span class="header-card__body">
						<span class="header-card__title">
							<span class="header-card__title-text"><?php echo esc_html( $fintlink_card['title'] ); ?></span>
							<?php if ( ! empty( $fintlink_card['badge'] ) ) : ?>
								<span class="header-card__badge"><?php echo esc_html( $fintlink_card['badge'] ); ?></span>
							<?php endif; ?>
						</span>
						<span class="header-card__desc"><?php echo esc_html( $fintlink_card['desc'] ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
