<?php
/**
 * Title: 首页焦点横幅
 * Slug: fintlink-theme/hero
 * Categories: fintlink-theme, banner
 * Description: 深色背景的大标题、简介与行动按钮，适合作为博客首页首屏。
 * Keywords: hero, banner, 首屏, 横幅
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"backgroundColor":"ink","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:paragraph {"align":"center","style":{"typography":{"letterSpacing":"0.12em","textTransform":"uppercase"}},"textColor":"accent","fontSize":"small"} -->
	<p class="has-text-align-center has-accent-color has-text-color has-small-font-size" style="letter-spacing:0.12em;text-transform:uppercase">今日头条</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1,"fontSize":"xx-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-xx-large-font-size">值得关注的深度报道与观点</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"border"} -->
	<p class="has-text-align-center has-border-color has-text-color">每天为你精选科技、商业与文化领域的重要新闻，用更少的噪音，读到更有价值的内容。</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">开始阅读</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline","style":{"elements":{"link":{"color":{"text":"var:preset|color|base"}}},"border":{"color":"var:preset|color|base","width":"1px"}}} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button has-border-color" href="#" style="border-color:var(--wp--preset--color--base);border-width:1px">关于我们</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
