<?php
/**
 * The footer for our theme.
 *
 * @package FintLink
 */

$fintlink_footer_logo        = (string) get_theme_mod( 'fintlink_footer_logo', '' );
$fintlink_footer_description = (string) get_theme_mod( 'fintlink_footer_description', '' );
$fintlink_footer_copyright   = (string) get_theme_mod( 'fintlink_footer_copyright', '' );
$fintlink_footer_icp         = (string) get_theme_mod( 'fintlink_footer_icp', '' );
$fintlink_footer_police      = (string) get_theme_mod( 'fintlink_footer_police', '' );
$fintlink_footer_note        = (string) get_theme_mod( 'fintlink_footer_note', '' );
$fintlink_footer_qq          = (string) get_theme_mod( 'fintlink_footer_qq', '' );
$fintlink_footer_email       = (string) get_theme_mod( 'fintlink_footer_email', '' );
$fintlink_footer_wechat_qr   = (string) get_theme_mod( 'fintlink_footer_wechat_qr', '' );
$fintlink_footer_qq_qr       = (string) get_theme_mod( 'fintlink_footer_qq_qr', '' );

if ( '' === $fintlink_footer_description ) {
	$fintlink_footer_description = get_bloginfo( 'description', 'display' );

	if ( '' === $fintlink_footer_description ) {
		$fintlink_footer_description = __( '发现值得阅读的深度内容，记录技术与生活的每一次进步。', 'fintlink-theme' );
	}
}
?>
<footer id="colophon" class="site-footer">
	<div class="container footer-contact-row">
		<div class="footer-brand-col">
			<?php if ( $fintlink_footer_logo ) : ?>
				<a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<img class="footer-logo__img" src="<?php echo esc_url( $fintlink_footer_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy">
				</a>
			<?php elseif ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="footer-logo footer-logo--text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>

			<p class="footer-desc"><?php echo esc_html( $fintlink_footer_description ); ?></p>
		</div>

		<div class="footer-info-col">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
						'menu_class'     => 'footer-links',
					)
				);
			} elseif ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
						'menu_class'     => 'footer-links',
					)
				);
			} else {
				echo '<ul class="footer-links">';
				printf(
					'<li><a href="%1$s">%2$s</a></li>',
					esc_url( home_url( '/' ) ),
					esc_html__( '首页', 'fintlink-theme' )
				);
				wp_list_pages(
					array(
						'title_li' => '',
						'depth'    => 1,
					)
				);
				echo '</ul>';
			}
			?>

			<div class="footer-copyright">
				<?php if ( $fintlink_footer_copyright ) : ?>
					<?php echo wp_kses_post( $fintlink_footer_copyright ); ?>
				<?php else : ?>
					Copyright &copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> &middot;
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				<?php endif; ?>

				<?php if ( $fintlink_footer_icp ) : ?>
					<span class="footer-sep">&middot;</span>
					<a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $fintlink_footer_icp ); ?></a>
				<?php endif; ?>
			</div>

			<?php if ( $fintlink_footer_police ) : ?>
				<div class="footer-police">
					<a href="https://beian.mps.gov.cn/" target="_blank" rel="noopener noreferrer">
						<?php fintlink_icon( 'shield' ); ?>
						<span><?php echo esc_html( $fintlink_footer_police ); ?></span>
					</a>
				</div>
			<?php endif; ?>

			<?php if ( $fintlink_footer_note ) : ?>
				<p class="footer-note"><?php echo esc_html( $fintlink_footer_note ); ?></p>
			<?php endif; ?>

			<?php if ( $fintlink_footer_wechat_qr || $fintlink_footer_qq || $fintlink_footer_email ) : ?>
				<div class="footer-contact-links">
					<?php if ( $fintlink_footer_wechat_qr ) : ?>
						<span class="footer-contact__item">
							<button type="button" class="footer-contact__btn" aria-label="<?php esc_attr_e( '微信客服', 'fintlink-theme' ); ?>">
								<?php fintlink_icon( 'wechat' ); ?>
							</button>
							<span class="footer-qr-pop">
								<img src="<?php echo esc_url( $fintlink_footer_wechat_qr ); ?>" alt="<?php esc_attr_e( '微信客服二维码', 'fintlink-theme' ); ?>" loading="lazy">
							</span>
						</span>
					<?php endif; ?>

					<?php if ( $fintlink_footer_qq ) : ?>
						<a
							class="footer-contact__btn"
							href="<?php echo esc_url( 'https://wpa.qq.com/msgrd?v=3&uin=' . rawurlencode( $fintlink_footer_qq ) . '&site=qq&menu=yes' ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php esc_attr_e( 'QQ 联系', 'fintlink-theme' ); ?>"
						>
							<?php fintlink_icon( 'qq' ); ?>
						</a>
					<?php endif; ?>

					<?php if ( $fintlink_footer_email ) : ?>
						<a class="footer-contact__btn" href="<?php echo esc_url( 'mailto:' . $fintlink_footer_email ); ?>" aria-label="<?php esc_attr_e( '发送邮件', 'fintlink-theme' ); ?>">
							<?php fintlink_icon( 'mail' ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $fintlink_footer_wechat_qr || $fintlink_footer_qq_qr ) : ?>
			<div class="footer-qr-col">
				<?php if ( $fintlink_footer_wechat_qr ) : ?>
					<div class="footer-qr-card">
						<img src="<?php echo esc_url( $fintlink_footer_wechat_qr ); ?>" alt="<?php esc_attr_e( '微信客服二维码', 'fintlink-theme' ); ?>" loading="lazy">
						<span><?php esc_html_e( '微信客服', 'fintlink-theme' ); ?></span>
					</div>
				<?php endif; ?>

				<?php if ( $fintlink_footer_qq_qr ) : ?>
					<div class="footer-qr-card">
						<img src="<?php echo esc_url( $fintlink_footer_qq_qr ); ?>" alt="<?php esc_attr_e( 'QQ 交流群二维码', 'fintlink-theme' ); ?>" loading="lazy">
						<span><?php esc_html_e( 'QQ 交流群', 'fintlink-theme' ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
		<div class="container footer-widgets">
			<?php dynamic_sidebar( 'footer-1' ); ?>
		</div>
	<?php endif; ?>
</footer>

<button type="button" class="back-to-top" aria-label="<?php esc_attr_e( '回到顶部', 'fintlink-theme' ); ?>">
	<?php fintlink_icon( 'chevron-up' ); ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
