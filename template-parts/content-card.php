<?php
/**
 * Template part for displaying posts as cards in a grid.
 *
 * @package FintLink
 */

$fintlink_card_categories = get_the_category();
$fintlink_card_category   = $fintlink_card_categories ? $fintlink_card_categories[0] : null;
$fintlink_card_settings   = fintlink_get_card_settings();
$fintlink_card_excerpt    = $fintlink_card_settings['show_excerpt'] ? fintlink_excerpt( $fintlink_card_settings['excerpt_length'] ) : '';
$fintlink_card_has_meta   = $fintlink_card_settings['show_author'] || $fintlink_card_settings['show_date'] || $fintlink_card_settings['show_comments'];
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( 'text' !== $fintlink_card_settings['layout'] ) : ?>
		<a class="post-card__thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'fintlink-card', array( 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<span class="post-card__placeholder"><?php fintlink_icon( 'spark' ); ?></span>
			<?php endif; ?>
		</a>
	<?php endif; ?>

	<div class="post-card__body">
		<?php if ( $fintlink_card_settings['show_category'] && $fintlink_card_category ) : ?>
			<a class="post-card__cat" href="<?php echo esc_url( get_category_link( $fintlink_card_category ) ); ?>">
				<?php echo esc_html( $fintlink_card_category->name ); ?>
			</a>
		<?php endif; ?>

		<h2 class="post-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
		</h2>

		<?php if ( '' !== $fintlink_card_excerpt ) : ?>
			<p class="post-card__excerpt"><?php echo esc_html( $fintlink_card_excerpt ); ?></p>
		<?php endif; ?>

		<?php if ( $fintlink_card_has_meta ) : ?>
			<div class="post-card__meta">
				<?php if ( $fintlink_card_settings['show_author'] ) : ?>
					<span class="post-card__author">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 20, '', '', array( 'class' => 'post-card__avatar' ) ); ?>
						<span><?php echo esc_html( get_the_author() ); ?></span>
					</span>
				<?php endif; ?>
				<?php if ( $fintlink_card_settings['show_date'] ) : ?>
					<span class="post-card__meta-item post-card__date"><?php echo esc_html( get_the_date() ); ?></span>
				<?php endif; ?>
				<?php if ( $fintlink_card_settings['show_comments'] ) : ?>
					<span class="post-card__meta-item">
						<?php fintlink_icon( 'comment' ); ?>
						<?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?>
					</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</article>
