<?php
/**
 * Header slider helpers: background video field for sticky posts.
 *
 * @package FintLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fintlink_detect_media_type' ) ) :
	/**
	 * Detects whether a media URL points to a video or an image.
	 *
	 * @param string $url Media URL.
	 * @return string 'video', 'image' or an empty string when unknown.
	 */
	function fintlink_detect_media_type( $url ) {
		$url = trim( (string) $url );

		if ( '' === $url ) {
			return '';
		}

		$video_extensions = array( 'mp4', 'm4v', 'webm', 'ogv', 'ogg', 'mov' );
		$image_extensions = array( 'jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp', 'svg' );

		$path      = (string) wp_parse_url( $url, PHP_URL_PATH );
		$extension = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );

		if ( in_array( $extension, $video_extensions, true ) ) {
			return 'video';
		}

		if ( in_array( $extension, $image_extensions, true ) ) {
			return 'image';
		}

		// Only inspect the first response so large videos are not downloaded.
		$response = wp_safe_remote_head(
			$url,
			array(
				'timeout'     => 5,
				'redirection' => 0,
			)
		);

		if ( is_wp_error( $response ) ) {
			return '';
		}

		$content_type = strtolower( (string) wp_remote_retrieve_header( $response, 'content-type' ) );

		if ( 0 === strpos( $content_type, 'video/' ) ) {
			return 'video';
		}

		if ( 0 === strpos( $content_type, 'image/' ) ) {
			return 'image';
		}

		$location = (string) wp_remote_retrieve_header( $response, 'location' );

		if ( '' !== $location ) {
			$location_path      = (string) wp_parse_url( $location, PHP_URL_PATH );
			$location_extension = strtolower( pathinfo( $location_path, PATHINFO_EXTENSION ) );

			if ( in_array( $location_extension, $video_extensions, true ) ) {
				return 'video';
			}

			if ( in_array( $location_extension, $image_extensions, true ) ) {
				return 'image';
			}
		}

		return '';
	}
endif;

if ( ! function_exists( 'fintlink_get_header_slides' ) ) :
	/**
	 * Builds the automatic header slider backgrounds from recent posts.
	 *
	 * Sticky posts shown in the featured slider below are skipped so the
	 * first screen does not repeat the same image twice.
	 *
	 * @return array[]
	 */
	function fintlink_get_header_slides() {
		$slides       = array();
		$featured_ids = fintlink_get_featured_ids();

		$slide_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'meta_query'          => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'OR',
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'EXISTS',
				),
				array(
					'key'     => 'fintlink_slide_video',
					'compare' => 'EXISTS',
				),
			),
		);

		if ( $featured_ids ) {
			$slide_args['post__not_in'] = $featured_ids;
		}

		$slide_query = new WP_Query( $slide_args );

		// Sites with nothing but sticky posts still get their images reused.
		if ( ! $slide_query->have_posts() && $featured_ids ) {
			$slide_query = new WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 5,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'post__in'            => $featured_ids,
					'orderby'             => 'post__in',
				)
			);
		}

		if ( $slide_query->have_posts() ) {
			while ( $slide_query->have_posts() ) :
				$slide_query->the_post();

				$image = (string) get_the_post_thumbnail_url( get_the_ID(), 'fintlink-featured' );

				$slides[] = array(
					'video'  => (string) get_post_meta( get_the_ID(), 'fintlink_slide_video', true ),
					'image'  => $image,
					'poster' => $image,
				);
			endwhile;

			wp_reset_postdata();
		}

		return $slides;
	}
endif;

/**
 * Registers the slide video meta so it is available in the REST API too.
 */
function fintlink_register_slide_video_meta() {
	register_post_meta(
		'post',
		'fintlink_slide_video',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'esc_url_raw',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'fintlink_register_slide_video_meta' );

/**
 * Adds the background video meta box to posts.
 */
function fintlink_add_slide_video_meta_box() {
	add_meta_box(
		'fintlink-slide-video',
		__( '首页幻灯片背景视频', 'fintlink-theme' ),
		'fintlink_render_slide_video_meta_box',
		'post',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'fintlink_add_slide_video_meta_box' );

/**
 * Renders the background video meta box.
 *
 * @param WP_Post $post Current post.
 */
function fintlink_render_slide_video_meta_box( $post ) {
	wp_nonce_field( 'fintlink_slide_video', 'fintlink_slide_video_nonce' );

	$value = get_post_meta( $post->ID, 'fintlink_slide_video', true );
	?>
	<p>
		<label class="screen-reader-text" for="fintlink-slide-video-url"><?php esc_html_e( '视频地址', 'fintlink-theme' ); ?></label>
		<input
			type="url"
			id="fintlink-slide-video-url"
			name="fintlink_slide_video"
			value="<?php echo esc_attr( $value ); ?>"
			class="widefat"
			placeholder="https://example.com/background.mp4"
		>
	</p>
	<p class="description">
		<?php esc_html_e( '填写 MP4/WebM 地址后，该文章会优先用这段视频作为首页 Header Slider 背景；留空则使用特色图片。', 'fintlink-theme' ); ?>
	</p>
	<?php
}

/**
 * Saves the background video meta box value.
 *
 * @param int $post_id Post ID.
 */
function fintlink_save_slide_video_meta( $post_id ) {
	if ( ! isset( $_POST['fintlink_slide_video_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_key( wp_unslash( $_POST['fintlink_slide_video_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'fintlink_slide_video' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url = isset( $_POST['fintlink_slide_video'] ) ? esc_url_raw( wp_unslash( $_POST['fintlink_slide_video'] ) ) : '';

	if ( $url ) {
		update_post_meta( $post_id, 'fintlink_slide_video', $url );
	} else {
		delete_post_meta( $post_id, 'fintlink_slide_video' );
	}
}
add_action( 'save_post_post', 'fintlink_save_slide_video_meta' );
