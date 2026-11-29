<?php
/**
 * The header for our theme.
 *
 * @package FintLink
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f04494">
	<script>
		(function () {
			try {
				var saved = localStorage.getItem('fintlink-color-scheme');
				var dark = saved === 'dark' || (!saved && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
				if (dark) {
					document.documentElement.classList.add('dark-theme');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( '跳到主要内容', 'fintlink-theme' ); ?></a>

<header id="masthead" class="site-header<?php echo is_home() ? ' is-transparent' : ''; ?>">
	<div class="header-inner">
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<?php if ( is_front_page() && is_home() ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div class="header-actions">
			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( '主菜单', 'fintlink-theme' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'depth'          => 2,
						'fallback_cb'    => 'fintlink_menu_fallback',
					)
				);
				?>
			</nav>

			<button type="button" class="icon-btn search-toggle" aria-expanded="false" aria-controls="header-search-panel" aria-label="<?php esc_attr_e( '打开搜索', 'fintlink-theme' ); ?>" data-label-open="<?php esc_attr_e( '打开搜索', 'fintlink-theme' ); ?>" data-label-close="<?php esc_attr_e( '关闭搜索', 'fintlink-theme' ); ?>">
				<?php fintlink_icon( 'search' ); ?>
			</button>

			<button type="button" class="icon-btn theme-toggle" aria-pressed="false" aria-label="<?php esc_attr_e( '切换深色模式', 'fintlink-theme' ); ?>">
				<span class="theme-toggle__sun"><?php fintlink_icon( 'sun' ); ?></span>
				<span class="theme-toggle__moon"><?php fintlink_icon( 'moon' ); ?></span>
			</button>

			<?php if ( is_user_logged_in() ) : ?>
				<?php $fintlink_user = wp_get_current_user(); ?>
				<a class="header-user" href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>" title="<?php esc_attr_e( '个人中心', 'fintlink-theme' ); ?>">
					<?php echo get_avatar( $fintlink_user->ID, 28, '', '', array( 'class' => 'header-user__avatar' ) ); ?>
					<span class="header-user__name"><?php echo esc_html( $fintlink_user->display_name ); ?></span>
				</a>
			<?php else : ?>
				<a class="btn btn--primary btn--sm header-login" href="<?php echo esc_url( wp_login_url() ); ?>">
					<?php fintlink_icon( 'user' ); ?><span><?php esc_html_e( '登录', 'fintlink-theme' ); ?></span>
				</a>
			<?php endif; ?>

			<button type="button" class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
				<span class="menu-toggle__open"><?php fintlink_icon( 'menu' ); ?></span>
				<span class="menu-toggle__close"><?php fintlink_icon( 'close' ); ?></span>
				<span class="screen-reader-text"><?php esc_html_e( '菜单', 'fintlink-theme' ); ?></span>
			</button>
		</div>
	</div>

	<div id="header-search-panel" class="header-search-panel" hidden>
		<div class="container header-search-panel__inner">
			<p class="header-search-panel__title"><?php esc_html_e( '搜索你想看的内容', 'fintlink-theme' ); ?></p>
			<?php get_search_form(); ?>

			<?php
			$fintlink_header_tags = get_tags(
				array(
					'number'  => 6,
					'orderby' => 'count',
					'order'   => 'DESC',
				)
			);

			if ( $fintlink_header_tags ) :
				?>
				<div class="header-search-panel__tags">
					<span><?php esc_html_e( '热门搜索：', 'fintlink-theme' ); ?></span>
					<?php foreach ( $fintlink_header_tags as $fintlink_tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $fintlink_tag ) ); ?>"><?php echo esc_html( $fintlink_tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</header>
