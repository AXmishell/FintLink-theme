<?php
/**
 * Theme settings page under Settings → FintLink 主题设置.
 *
 * Values are stored as theme mods so the front-end templates keep using
 * get_theme_mod() unchanged.
 *
 * @package FintLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the settings groups rendered on the admin page.
 *
 * @return array[]
 */
function fintlink_get_theme_setting_groups() {
	return array(
		'header'  => array(
			'title'       => __( '首页 Header Slider', 'fintlink-theme' ),
			'description' => __( '控制首页顶部轮播背景。', 'fintlink-theme' ),
			'fields'      => array(
				'fintlink_header_bg_image' => array(
					'label'       => __( 'Header Slider 背景图 / 视频', 'fintlink-theme' ),
					'type'        => 'image',
					'placeholder' => 'https://example.com/background.jpg 或 .mp4',
					'description' => __( '支持直接填写图片或视频的 HTTP/HTTPS 地址，例如 https://t.alcy.cc/acg；也可从媒体库选择图片。留空时自动使用最新文章的封面或背景视频。图片建议尺寸 1920×800 以上。', 'fintlink-theme' ),
				),
			),
		),
		'cards'  => array(
			'title'       => __( '首页快捷卡片', 'fintlink-theme' ),
			'description' => __( '控制 Header Slider 下方与首页 Hero 展示的快捷入口卡片。', 'fintlink-theme' ),
			'fields'      => array(
				'fintlink_quick_cards_mode' => array(
					'label'       => __( '卡片来源', 'fintlink-theme' ),
					'type'        => 'select',
					'default'     => 'auto',
					'options'     => array(
						'auto'   => __( '自动：按文章数取前 4 个分类', 'fintlink-theme' ),
						'custom' => __( '自定义：使用下方卡片内容', 'fintlink-theme' ),
					),
					'description' => __( '自动模式读取文章数量最多的 4 个分类，并按分类别名匹配颜色与图标；分类不足时使用内置卡片补齐。自定义模式支持自行设置标题、描述、链接、颜色、图标与徽标。', 'fintlink-theme' ),
				),
				'fintlink_quick_cards'      => array(
					'label'       => __( '自定义卡片', 'fintlink-theme' ),
					'type'        => 'cards',
					'description' => __( '最多 4 张。标题留空的行会被忽略；徽标留空则不显示。链接留空时指向站点首页。', 'fintlink-theme' ),
				),
			),
		),
		'feed'   => array(
			'title'       => __( '信息流卡片', 'fintlink-theme' ),
			'description' => __( '控制首页信息流、归档与搜索结果中文章卡片的排版与信息显示。', 'fintlink-theme' ),
			'fields'      => array(
				'fintlink_card_layout'        => array(
					'label'       => __( '卡片布局', 'fintlink-theme' ),
					'type'        => 'select',
					'default'     => 'horizontal',
					'options'     => array(
						'horizontal' => __( '横向：左图右文', 'fintlink-theme' ),
						'vertical'   => __( '纵向：上图下文', 'fintlink-theme' ),
						'text'       => __( '纯文字：不显示封面', 'fintlink-theme' ),
					),
					'description' => __( '纵向布局在列数较多时更易读；纯文字模式适合以标题为主的信息流。', 'fintlink-theme' ),
				),
				'fintlink_card_columns'       => array(
					'label'       => __( '每行列数', 'fintlink-theme' ),
					'type'        => 'select',
					'default'     => '2',
					'options'     => array(
						'2' => __( '2 列', 'fintlink-theme' ),
						'3' => __( '3 列', 'fintlink-theme' ),
						'1' => __( '1 列', 'fintlink-theme' ),
					),
					'description' => __( '仅影响桌面端；视口宽度小于 820px 时统一变为单列。三列模式会自动缩小封面宽度。', 'fintlink-theme' ),
				),
				'fintlink_card_ratio'         => array(
					'label'   => __( '封面比例', 'fintlink-theme' ),
					'type'    => 'select',
					'default' => '4-3',
					'options' => array(
						'4-3'  => __( '4:3', 'fintlink-theme' ),
						'16-9' => __( '16:9', 'fintlink-theme' ),
						'1-1'  => __( '1:1', 'fintlink-theme' ),
					),
				),
				'fintlink_card_title_lines'   => array(
					'label'   => __( '标题最多行数', 'fintlink-theme' ),
					'type'    => 'select',
					'default' => '2',
					'options' => array(
						'1' => __( '1 行', 'fintlink-theme' ),
						'2' => __( '2 行', 'fintlink-theme' ),
						'3' => __( '3 行', 'fintlink-theme' ),
					),
				),
				'fintlink_card_show_category' => array(
					'label'   => __( '显示分类', 'fintlink-theme' ),
					'type'    => 'checkbox',
					'default' => '1',
				),
				'fintlink_card_show_excerpt'  => array(
					'label'   => __( '显示摘要', 'fintlink-theme' ),
					'type'    => 'checkbox',
					'default' => '1',
				),
				'fintlink_card_excerpt_length' => array(
					'label'       => __( '摘要字数', 'fintlink-theme' ),
					'type'        => 'number',
					'default'     => '70',
					'min'         => 20,
					'max'         => 200,
					'description' => __( '按字符数截取，范围 20–200。仅在显示摘要时生效。', 'fintlink-theme' ),
				),
				'fintlink_card_show_author'   => array(
					'label'   => __( '显示作者', 'fintlink-theme' ),
					'type'    => 'checkbox',
					'default' => '1',
				),
				'fintlink_card_show_date'     => array(
					'label'       => __( '显示日期', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '移动端会隐藏日期以节省空间，与原有行为一致。', 'fintlink-theme' ),
				),
				'fintlink_card_show_comments' => array(
					'label'   => __( '显示评论数', 'fintlink-theme' ),
					'type'    => 'checkbox',
					'default' => '1',
				),
			),
		),
		'login'  => array(
			'title'       => __( '登录页美化', 'fintlink-theme' ),
			'description' => __( '开启后替换 WordPress 默认登录页为 FintLink 风格卡片布局，并支持自定义背景与欢迎文案。未开启时仍使用 WordPress 原生登录页。', 'fintlink-theme' ),
			'fields'      => array(
				'fintlink_login_enabled'  => array(
					'label'       => __( '启用登录页美化', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '0',
					'description' => __( '仅影响 wp-login.php 登录、注册与找回密码页面，不影响后台界面。', 'fintlink-theme' ),
				),
				'fintlink_login_bg'       => array(
					'label'       => __( '登录页背景图', 'fintlink-theme' ),
					'type'        => 'image',
					'placeholder' => 'https://example.com/login-bg.jpg',
					'description' => __( '可选。填写图片 HTTP/HTTPS 地址或从媒体库选择；留空时使用浅蓝色渐变背景。建议使用 1920×1080 以上、低对比度的图片。', 'fintlink-theme' ),
				),
				'fintlink_login_title'    => array(
					'label'       => __( '登录页标题', 'fintlink-theme' ),
					'type'        => 'text',
					'description' => __( '显示在表单上方。留空时使用站点名称；站点已设置自定义 Logo 时会自动显示 Logo。', 'fintlink-theme' ),
				),
				'fintlink_login_subtitle' => array(
					'label'       => __( '登录页副标题', 'fintlink-theme' ),
					'type'        => 'text',
					'description' => __( '显示在标题下方。留空时使用站点副标题，未设置副标题则显示默认欢迎语。', 'fintlink-theme' ),
				),
			),
		),
		'sidebar' => array(
			'title'       => __( '侧边栏折叠', 'fintlink-theme' ),
			'description' => __( '选择需要启用折叠的侧边栏项目。未勾选的项目会始终展开；总开关关闭后所有项目保持展开。', 'fintlink-theme' ),
			'fields'      => array(
				'fintlink_sidebar_collapse'        => array(
					'label'       => __( '启用侧边栏折叠', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '侧边栏折叠总开关。', 'fintlink-theme' ),
				),
				'fintlink_sidebar_hot_posts'       => array(
					'label'       => __( '热门文章', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '移动端默认显示前 3 条，可展开全部。', 'fintlink-theme' ),
				),
				'fintlink_sidebar_latest_posts'    => array(
					'label'       => __( '近期文章', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '默认收起，点击标题展开。', 'fintlink-theme' ),
				),
				'fintlink_sidebar_comments'        => array(
					'label'       => __( '近期评论', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '桌面端展开，移动端默认收起。', 'fintlink-theme' ),
				),
				'fintlink_sidebar_archives'        => array(
					'label'       => __( '归档', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '默认收起。', 'fintlink-theme' ),
				),
				'fintlink_sidebar_categories'      => array(
					'label'       => __( '分类', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '桌面端展开，移动端默认收起。', 'fintlink-theme' ),
				),
				'fintlink_sidebar_tags'            => array(
					'label'       => __( '热门标签', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '默认显示前 8 个，可展开全部。', 'fintlink-theme' ),
				),
				'fintlink_sidebar_other'           => array(
					'label'       => __( '其他小工具', 'fintlink-theme' ),
					'type'        => 'checkbox',
					'default'     => '1',
					'description' => __( '没有匹配到内置类型的侧边栏小工具，允许折叠但默认展开。', 'fintlink-theme' ),
				),
			),
		),
		'user-card' => array(
			'title'       => __( '侧边栏用户卡片', 'fintlink-theme' ),
			'description' => __( '自定义侧边栏顶部用户卡片的封面图。', 'fintlink-theme' ),
			'fields'      => array(
				'fintlink_user_card_cover' => array(
					'label'       => __( '封面图片', 'fintlink-theme' ),
					'type'        => 'image',
					'placeholder' => 'https://example.com/user-card-cover.jpg',
					'description' => __( '可从媒体库选择图片，或直接填写 HTTP/HTTPS 图片地址。留空时使用主题默认的粉色渐变背景。图片会等比裁切填充，建议使用 720×148 以上的宽幅图片。', 'fintlink-theme' ),
				),
			),
		),
		'footer' => array(
			'title'       => __( '页脚', 'fintlink-theme' ),
			'description' => __( '控制页脚 Logo、简介、备案信息、联系方式与二维码。', 'fintlink-theme' ),
			'fields'      => array(
				'fintlink_footer_logo'        => array(
					'label'       => __( '页脚 Logo', 'fintlink-theme' ),
					'type'        => 'image',
					'description' => __( '留空时使用站点自定义 Logo；未设置 Logo 时显示站点名称。', 'fintlink-theme' ),
				),
				'fintlink_footer_description' => array(
					'label'       => __( '页脚简介', 'fintlink-theme' ),
					'type'        => 'textarea',
					'sanitize'    => 'sanitize_textarea_field',
					'description' => __( '留空时使用站点副标题。', 'fintlink-theme' ),
				),
				'fintlink_footer_copyright'   => array(
					'label'       => __( '版权信息', 'fintlink-theme' ),
					'type'        => 'textarea',
					'sanitize'    => 'wp_kses_post',
					'description' => __( '留空时自动输出 Copyright © 年份 · 站点名称。支持简单 HTML 链接。', 'fintlink-theme' ),
				),
				'fintlink_footer_icp'         => array(
					'label'       => __( 'ICP 备案号', 'fintlink-theme' ),
					'type'        => 'text',
					'description' => __( '只填备案号。链接固定为 beian.miit.gov.cn。', 'fintlink-theme' ),
				),
				'fintlink_footer_police'      => array(
					'label'       => __( '公安备案号', 'fintlink-theme' ),
					'type'        => 'text',
					'description' => __( '只填备案号。链接固定为 beian.mps.gov.cn。', 'fintlink-theme' ),
				),
				'fintlink_footer_note'        => array(
					'label'       => __( '页脚提示文字', 'fintlink-theme' ),
					'type'        => 'text',
					'description' => __( '可选，显示在版权信息下方，使用黄色强调。', 'fintlink-theme' ),
				),
				'fintlink_footer_qq'          => array(
					'label'       => __( 'QQ 客服号', 'fintlink-theme' ),
					'type'        => 'text',
					'description' => __( '填写后显示 QQ 联系按钮。', 'fintlink-theme' ),
				),
				'fintlink_footer_email'       => array(
					'label'       => __( '联系邮箱', 'fintlink-theme' ),
					'type'        => 'email',
					'sanitize'    => 'sanitize_email',
					'description' => __( '填写后显示邮件联系按钮。', 'fintlink-theme' ),
				),
				'fintlink_footer_wechat_qr'   => array(
					'label'       => __( '二维码', 'fintlink-theme' ),
					'type'        => 'image',
					'description' => __( '上传后显示微信客服按钮与二维码卡片。', 'fintlink-theme' ),
				),
				'fintlink_footer_qq_qr'       => array(
					'label'       => __( '二维码', 'fintlink-theme' ),
					'type'        => 'image',
					'description' => __( '上传后显示在页脚二维码区。', 'fintlink-theme' ),
				),
			),
		),
	);
}

/**
 * Returns the sidebar collapse settings exposed to the front-end script.
 *
 * @return array
 */
function fintlink_get_sidebar_collapse_settings() {
	return array(
		'enabled' => '1' === (string) get_theme_mod( 'fintlink_sidebar_collapse', '1' ) ? '1' : '0',
		'items'   => array(
			'hot-posts'    => '1' === (string) get_theme_mod( 'fintlink_sidebar_hot_posts', '1' ) ? '1' : '0',
			'latest-posts' => '1' === (string) get_theme_mod( 'fintlink_sidebar_latest_posts', '1' ) ? '1' : '0',
			'comments'     => '1' === (string) get_theme_mod( 'fintlink_sidebar_comments', '1' ) ? '1' : '0',
			'archives'     => '1' === (string) get_theme_mod( 'fintlink_sidebar_archives', '1' ) ? '1' : '0',
			'categories'   => '1' === (string) get_theme_mod( 'fintlink_sidebar_categories', '1' ) ? '1' : '0',
			'tags'         => '1' === (string) get_theme_mod( 'fintlink_sidebar_tags', '1' ) ? '1' : '0',
			'other'        => '1' === (string) get_theme_mod( 'fintlink_sidebar_other', '1' ) ? '1' : '0',
		),
	);
}

/**
 * Returns the card layout settings used by the post grid templates.
 *
 * @return array
 */
function fintlink_get_card_settings() {
	$layout  = (string) get_theme_mod( 'fintlink_card_layout', 'horizontal' );
	$columns = (string) get_theme_mod( 'fintlink_card_columns', '2' );
	$ratio   = (string) get_theme_mod( 'fintlink_card_ratio', '4-3' );
	$lines   = (string) get_theme_mod( 'fintlink_card_title_lines', '2' );

	if ( ! in_array( $layout, array( 'horizontal', 'vertical', 'text' ), true ) ) {
		$layout = 'horizontal';
	}

	if ( ! in_array( $columns, array( '1', '2', '3' ), true ) ) {
		$columns = '2';
	}

	if ( ! in_array( $ratio, array( '4-3', '16-9', '1-1' ), true ) ) {
		$ratio = '4-3';
	}

	if ( ! in_array( $lines, array( '1', '2', '3' ), true ) ) {
		$lines = '2';
	}

	return array(
		'layout'         => $layout,
		'columns'        => $columns,
		'ratio'          => $ratio,
		'title_lines'    => $lines,
		'show_category'  => '1' === (string) get_theme_mod( 'fintlink_card_show_category', '1' ),
		'show_excerpt'   => '1' === (string) get_theme_mod( 'fintlink_card_show_excerpt', '1' ),
		'excerpt_length' => max( 20, min( 200, (int) get_theme_mod( 'fintlink_card_excerpt_length', 70 ) ) ),
		'show_author'    => '1' === (string) get_theme_mod( 'fintlink_card_show_author', '1' ),
		'show_date'      => '1' === (string) get_theme_mod( 'fintlink_card_show_date', '1' ),
		'show_comments'  => '1' === (string) get_theme_mod( 'fintlink_card_show_comments', '1' ),
	);
}

/**
 * Builds the modifier classes applied to the `.post-grid` wrapper.
 *
 * @return string
 */
function fintlink_get_card_grid_classes() {
	$settings = fintlink_get_card_settings();

	$classes = array(
		'post-grid--cols-' . $settings['columns'],
		'post-grid--' . $settings['layout'],
		'post-grid--ratio-' . $settings['ratio'],
		'post-grid--title-' . $settings['title_lines'],
	);

	return implode( ' ', $classes );
}

/**
 * Adds the settings page under Settings.
 */
function fintlink_add_theme_settings_page() {
	add_options_page(
		__( 'FintLink 主题设置', 'fintlink-theme' ),
		__( 'FintLink 主题设置', 'fintlink-theme' ),
		'manage_options',
		'fintlink-theme-settings',
		'fintlink_render_theme_settings_page'
	);
}
add_action( 'admin_menu', 'fintlink_add_theme_settings_page' );

/**
 * Renders the settings page.
 */
function fintlink_render_theme_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$groups = fintlink_get_theme_setting_groups();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'FintLink 主题设置', 'fintlink-theme' ); ?></h1>

		<?php if ( isset( $_GET['fintlink-updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( '设置已保存。', 'fintlink-theme' ); ?></p>
			</div>
		<?php endif; ?>

		<p><?php esc_html_e( '这些设置保存在当前主题中，用于控制首页 Header Slider、首页快捷卡片、信息流卡片、登录页美化、侧边栏折叠、侧边栏用户卡片与页脚内容。', 'fintlink-theme' ); ?></p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="fintlink_save_theme_settings">
			<?php wp_nonce_field( 'fintlink_save_theme_settings' ); ?>

			<?php foreach ( $groups as $group ) : ?>
				<div class="fintlink-settings-section">
					<h2 class="title"><?php echo esc_html( $group['title'] ); ?></h2>
					<p class="description"><?php echo esc_html( $group['description'] ); ?></p>

					<table class="form-table" role="presentation">
						<tbody>
							<?php foreach ( $group['fields'] as $key => $field ) : ?>
								<?php fintlink_render_theme_setting_field( $key, $field ); ?>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endforeach; ?>

			<?php submit_button( __( '保存设置', 'fintlink-theme' ) ); ?>
		</form>
	</div>

	<style>
		.fintlink-settings-section {
			margin-top: 30px;
		}

		.fintlink-settings-section h2.title {
			padding-bottom: 8px;
			border-bottom: 1px solid #dcdcde;
		}

		.fintlink-media-preview {
			margin-top: 8px;
			max-width: 240px;
		}

		.fintlink-media-preview img,
		.fintlink-media-preview video {
			max-width: 100%;
			height: auto;
			border: 1px solid #dcdcde;
			border-radius: 4px;
		}

		.fintlink-media-select,
		.fintlink-media-remove {
			margin-left: 4px;
		}

		.fintlink-cards-editor {
			margin-top: 6px;
			max-width: 1100px;
		}

		.fintlink-cards-editor th {
			font-weight: 600;
		}

		.fintlink-cards-editor td {
			vertical-align: middle;
		}

		.fintlink-cards-editor input[type="text"],
		.fintlink-cards-editor input[type="url"] {
			width: 100%;
		}
	</style>
	<?php
}

/**
 * Renders a single settings field row.
 *
 * @param string $key   Theme mod key.
 * @param array  $field Field definition.
 */
function fintlink_render_theme_setting_field( $key, $field ) {
	$value = get_theme_mod( $key, isset( $field['default'] ) ? $field['default'] : '' );

	if ( ! is_array( $value ) ) {
		$value = (string) $value;
	}

	$id = $key;
	?>
	<tr>
		<th scope="row">
			<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		</th>
		<td>
			<?php if ( 'image' === $field['type'] ) : ?>
				<?php
				$preview_id       = $key . '-preview';
				$preview_is_video = 'fintlink_header_bg_image' === $key && 'video' === get_theme_mod( 'fintlink_header_bg_type', 'image' );
				?>
				<input type="url" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text code" placeholder="<?php echo esc_attr( isset( $field['placeholder'] ) ? $field['placeholder'] : '' ); ?>">
				<button type="button" class="button fintlink-media-select" data-target="<?php echo esc_attr( $id ); ?>" data-preview="<?php echo esc_attr( $preview_id ); ?>"><?php esc_html_e( '选择图片', 'fintlink-theme' ); ?></button>
				<button type="button" class="button fintlink-media-remove" data-target="<?php echo esc_attr( $id ); ?>" data-preview="<?php echo esc_attr( $preview_id ); ?>"><?php esc_html_e( '移除', 'fintlink-theme' ); ?></button>
				<div id="<?php echo esc_attr( $preview_id ); ?>" class="fintlink-media-preview">
					<?php if ( $value ) : ?>
						<?php if ( $preview_is_video ) : ?>
							<video src="<?php echo esc_url( $value ); ?>" muted loop playsinline preload="metadata"></video>
						<?php else : ?>
							<img src="<?php echo esc_url( $value ); ?>" alt="">
						<?php endif; ?>
					<?php endif; ?>
				</div>
			<?php elseif ( 'select' === $field['type'] ) : ?>
				<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>">
					<?php foreach ( (array) $field['options'] as $option_value => $option_label ) : ?>
						<option value="<?php echo esc_attr( $option_value ); ?>" <?php selected( $value, (string) $option_value ); ?>><?php echo esc_html( $option_label ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php elseif ( 'cards' === $field['type'] ) : ?>
				<?php
				$card_rows   = is_array( $value ) ? array_values( $value ) : array();
				$card_colors = fintlink_get_quick_card_color_options();
				$card_icons  = fintlink_get_quick_card_icon_options();
				$color_keys  = array_keys( $card_colors );
				?>
				<table id="<?php echo esc_attr( $id ); ?>" class="widefat striped fintlink-cards-editor">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( '标题', 'fintlink-theme' ); ?></th>
							<th scope="col"><?php esc_html_e( '描述', 'fintlink-theme' ); ?></th>
							<th scope="col"><?php esc_html_e( '链接', 'fintlink-theme' ); ?></th>
							<th scope="col"><?php esc_html_e( '颜色', 'fintlink-theme' ); ?></th>
							<th scope="col"><?php esc_html_e( '图标', 'fintlink-theme' ); ?></th>
							<th scope="col"><?php esc_html_e( '徽标', 'fintlink-theme' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php for ( $card_index = 0; $card_index < 4; $card_index++ ) : ?>
							<?php
							$card       = isset( $card_rows[ $card_index ] ) && is_array( $card_rows[ $card_index ] ) ? $card_rows[ $card_index ] : array();
							$card_title = isset( $card['title'] ) && is_scalar( $card['title'] ) ? (string) $card['title'] : '';
							$card_desc  = isset( $card['desc'] ) && is_scalar( $card['desc'] ) ? (string) $card['desc'] : '';
							$card_url   = isset( $card['url'] ) && is_scalar( $card['url'] ) ? (string) $card['url'] : '';
							$card_color = isset( $card['color'] ) && is_scalar( $card['color'] ) ? (string) $card['color'] : $color_keys[ $card_index % 4 ];
							$card_icon  = isset( $card['icon'] ) && is_scalar( $card['icon'] ) ? (string) $card['icon'] : 'spark';
							$card_badge = isset( $card['badge'] ) && is_scalar( $card['badge'] ) ? (string) $card['badge'] : '';
							$card_name  = $key . '[' . $card_index . ']';
							?>
							<tr>
								<td>
									<input type="text" name="<?php echo esc_attr( $card_name . '[title]' ); ?>" value="<?php echo esc_attr( $card_title ); ?>" class="regular-text" aria-label="<?php esc_attr_e( '卡片标题', 'fintlink-theme' ); ?>">
								</td>
								<td>
									<input type="text" name="<?php echo esc_attr( $card_name . '[desc]' ); ?>" value="<?php echo esc_attr( $card_desc ); ?>" class="regular-text" aria-label="<?php esc_attr_e( '卡片描述', 'fintlink-theme' ); ?>">
								</td>
								<td>
									<input type="url" name="<?php echo esc_attr( $card_name . '[url]' ); ?>" value="<?php echo esc_attr( $card_url ); ?>" class="regular-text code" placeholder="https://" aria-label="<?php esc_attr_e( '卡片链接', 'fintlink-theme' ); ?>">
								</td>
								<td>
									<select name="<?php echo esc_attr( $card_name . '[color]' ); ?>" aria-label="<?php esc_attr_e( '卡片颜色', 'fintlink-theme' ); ?>">
										<?php foreach ( $card_colors as $color_value => $color_label ) : ?>
											<option value="<?php echo esc_attr( $color_value ); ?>" <?php selected( $card_color, $color_value ); ?>><?php echo esc_html( $color_label ); ?></option>
										<?php endforeach; ?>
									</select>
								</td>
								<td>
									<select name="<?php echo esc_attr( $card_name . '[icon]' ); ?>" aria-label="<?php esc_attr_e( '卡片图标', 'fintlink-theme' ); ?>">
										<?php foreach ( $card_icons as $icon_value => $icon_label ) : ?>
											<option value="<?php echo esc_attr( $icon_value ); ?>" <?php selected( $card_icon, $icon_value ); ?>><?php echo esc_html( $icon_label ); ?></option>
										<?php endforeach; ?>
									</select>
								</td>
								<td>
									<input type="text" name="<?php echo esc_attr( $card_name . '[badge]' ); ?>" value="<?php echo esc_attr( $card_badge ); ?>" class="regular-text" aria-label="<?php esc_attr_e( '卡片徽标', 'fintlink-theme' ); ?>">
								</td>
							</tr>
						<?php endfor; ?>
					</tbody>
				</table>
			<?php elseif ( 'number' === $field['type'] ) : ?>
				<input
					type="number"
					id="<?php echo esc_attr( $id ); ?>"
					name="<?php echo esc_attr( $key ); ?>"
					value="<?php echo esc_attr( $value ); ?>"
					class="small-text"
					min="<?php echo esc_attr( isset( $field['min'] ) ? $field['min'] : 0 ); ?>"
					max="<?php echo esc_attr( isset( $field['max'] ) ? $field['max'] : '' ); ?>"
					step="1"
				>
			<?php elseif ( 'textarea' === $field['type'] ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" rows="4" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
			<?php elseif ( 'checkbox' === $field['type'] ) : ?>
				<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $key ); ?>" value="1" <?php checked( '1', $value ); ?>>
			<?php else : ?>
				<input
					type="<?php echo 'email' === $field['type'] ? 'email' : 'text'; ?>"
					id="<?php echo esc_attr( $id ); ?>"
					name="<?php echo esc_attr( $key ); ?>"
					value="<?php echo esc_attr( $value ); ?>"
					class="regular-text"
				>
			<?php endif; ?>

			<?php if ( ! empty( $field['description'] ) ) : ?>
				<p class="description"><?php echo esc_html( $field['description'] ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Sanitizes one submitted value.
 *
 * @param array  $field Field definition.
 * @param string $value Raw value.
 * @return string
 */
function fintlink_sanitize_theme_setting_value( $field, $value ) {
	$value = (string) $value;

	if ( 'select' === $field['type'] ) {
		// PHP casts numeric string keys (e.g. '2') to integers, so compare as strings.
		$options = isset( $field['options'] ) ? array_map( 'strval', array_keys( (array) $field['options'] ) ) : array();

		if ( in_array( $value, $options, true ) ) {
			return $value;
		}

		return isset( $field['default'] ) ? (string) $field['default'] : '';
	}

	if ( 'image' === $field['type'] ) {
		return esc_url_raw( $value );
	}

	if ( 'number' === $field['type'] ) {
		$min = isset( $field['min'] ) ? (int) $field['min'] : 0;
		$max = isset( $field['max'] ) ? (int) $field['max'] : PHP_INT_MAX;

		return (string) max( $min, min( $max, (int) $value ) );
	}

	if ( 'email' === $field['type'] ) {
		return sanitize_email( $value );
	}

	$callback = ! empty( $field['sanitize'] ) ? $field['sanitize'] : ( 'textarea' === $field['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' );

	if ( is_callable( $callback ) ) {
		return call_user_func( $callback, $value );
	}

	return sanitize_text_field( $value );
}

/**
 * Sanitizes the custom quick card rows submitted from the settings page.
 *
 * @param mixed $rows Raw rows from the request.
 * @return array[]
 */
function fintlink_sanitize_quick_cards( $rows ) {
	$color_keys = array_keys( fintlink_get_quick_card_color_options() );
	$icon_keys  = array_keys( fintlink_get_quick_card_icon_options() );
	$cards      = array();

	if ( ! is_array( $rows ) ) {
		return $cards;
	}

	foreach ( array_slice( array_values( $rows ), 0, 4 ) as $index => $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$title = isset( $row['title'] ) && is_scalar( $row['title'] ) ? sanitize_text_field( (string) $row['title'] ) : '';

		if ( '' === $title ) {
			continue;
		}

		$color = isset( $row['color'] ) && is_scalar( $row['color'] ) ? sanitize_key( (string) $row['color'] ) : '';
		$icon  = isset( $row['icon'] ) && is_scalar( $row['icon'] ) ? sanitize_key( (string) $row['icon'] ) : '';

		$cards[] = array(
			'title' => $title,
			'desc'  => isset( $row['desc'] ) && is_scalar( $row['desc'] ) ? sanitize_text_field( (string) $row['desc'] ) : '',
			'url'   => isset( $row['url'] ) && is_scalar( $row['url'] ) ? esc_url_raw( (string) $row['url'] ) : '',
			'color' => in_array( $color, $color_keys, true ) ? $color : $color_keys[ $index % 4 ],
			'icon'  => in_array( $icon, $icon_keys, true ) ? $icon : 'spark',
			'badge' => isset( $row['badge'] ) && is_scalar( $row['badge'] ) ? sanitize_text_field( (string) $row['badge'] ) : '',
		);
	}

	return $cards;
}

/**
 * Handles the settings form submission.
 */
function fintlink_save_theme_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( '你没有权限修改这些设置。', 'fintlink-theme' ) );
	}

	check_admin_referer( 'fintlink_save_theme_settings' );

	foreach ( fintlink_get_theme_setting_groups() as $group ) {
		foreach ( $group['fields'] as $key => $field ) {
			if ( 'cards' === $field['type'] ) {
				$raw   = isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : array();
				$value = fintlink_sanitize_quick_cards( $raw );

				if ( empty( $value ) ) {
					remove_theme_mod( $key );
				} else {
					set_theme_mod( $key, $value );
				}

				continue;
			}

			if ( 'checkbox' === $field['type'] ) {
				$value = isset( $_POST[ $key ] ) ? '1' : '0';
			} else {
				$raw   = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
				$value = fintlink_sanitize_theme_setting_value( $field, $raw );
			}

			if ( '' === $value ) {
				remove_theme_mod( $key );
			} else {
				set_theme_mod( $key, $value );
			}

			if ( 'fintlink_header_bg_image' === $key ) {
				if ( '' === $value ) {
					remove_theme_mod( 'fintlink_header_bg_type' );
				} else {
					$media_type = function_exists( 'fintlink_detect_media_type' ) ? fintlink_detect_media_type( $value ) : '';
					set_theme_mod( 'fintlink_header_bg_type', $media_type ? $media_type : 'image' );
				}
			}
		}
	}

	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = admin_url( 'options-general.php?page=fintlink-theme-settings' );
	}

	wp_safe_redirect( add_query_arg( 'fintlink-updated', '1', $redirect ) );
	exit;
}
add_action( 'admin_post_fintlink_save_theme_settings', 'fintlink_save_theme_settings' );

/**
 * Detects the background media type for values saved before the type existed.
 */
function fintlink_detect_existing_header_bg_type() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$url  = trim( (string) get_theme_mod( 'fintlink_header_bg_image', '' ) );
	$type = (string) get_theme_mod( 'fintlink_header_bg_type', '' );

	if ( '' === $url || in_array( $type, array( 'image', 'video' ), true ) ) {
		return;
	}

	$detected = function_exists( 'fintlink_detect_media_type' ) ? fintlink_detect_media_type( $url ) : '';
	set_theme_mod( 'fintlink_header_bg_type', $detected ? $detected : 'image' );
}
add_action( 'admin_init', 'fintlink_detect_existing_header_bg_type' );

/**
 * Loads the media library on the settings page.
 *
 * @param string $hook Current admin page hook.
 */
function fintlink_theme_settings_admin_assets( $hook ) {
	if ( 'settings_page_fintlink-theme-settings' !== $hook ) {
		return;
	}

	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'fintlink_theme_settings_admin_assets' );

/**
 * Prints the media picker script for the image fields.
 */
function fintlink_theme_settings_media_script() {
	$screen = get_current_screen();

	if ( ! $screen || 'settings_page_fintlink-theme-settings' !== $screen->id ) {
		return;
	}
	?>
	<script>
		(function () {
			var frame = null;
			var currentTarget = null;
			var currentPreview = null;

			function openPicker(button) {
				currentTarget = document.getElementById(button.getAttribute('data-target'));
				currentPreview = document.getElementById(button.getAttribute('data-preview'));

				if (!currentTarget) {
					return;
				}

				if (!frame) {
					frame = wp.media({
						title: <?php echo wp_json_encode( __( '选择图片', 'fintlink-theme' ) ); ?>,
						button: {
							text: <?php echo wp_json_encode( __( '使用这张图片', 'fintlink-theme' ) ); ?>
						},
						multiple: false,
						library: {
							type: 'image'
						}
					});

					frame.on('select', function () {
						if (!currentTarget) {
							return;
						}

						var attachment = frame.state().get('selection').first().toJSON();
						currentTarget.value = attachment.url;

						if (currentPreview) {
							currentPreview.textContent = '';

							var image = document.createElement('img');
							image.src = attachment.url;
							image.alt = '';
							currentPreview.appendChild(image);
						}
					});
				}

				frame.open();
			}

			document.querySelectorAll('.fintlink-media-select').forEach(function (button) {
				button.addEventListener('click', function (event) {
					event.preventDefault();
					openPicker(button);
				});
			});

			document.querySelectorAll('.fintlink-media-remove').forEach(function (button) {
				button.addEventListener('click', function (event) {
					event.preventDefault();

					var target = document.getElementById(button.getAttribute('data-target'));
					var preview = document.getElementById(button.getAttribute('data-preview'));

					if (target) {
						target.value = '';
					}

					if (preview) {
						preview.textContent = '';
					}
				});
			});
		})();
	</script>
	<?php
}
add_action( 'admin_print_footer_scripts', 'fintlink_theme_settings_media_script' );
