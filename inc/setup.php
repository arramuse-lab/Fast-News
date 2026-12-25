<?php
/**
 * Core theme supports, image sizes, navigation menus, asset loading, WooCommerce wrappers, and presentational helpers.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set content width early so embeds and core galleries size properly.
 */
function fast_news_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'fast_news_content_width', 820 );
}
add_action( 'after_setup_theme', 'fast_news_content_width', 0 );

/**
 * Register WordPress theme supports, image sizes, and navigation menus.
 */
function fast_news_theme_setup() {
	load_theme_textdomain( 'fast-news', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'woocommerce' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1440,
			'height'      => 320,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'f9f8f5',
		)
	);

	add_editor_style( 'assets/css/editor-style.css' );

	set_post_thumbnail_size( 800, 600, true );
	add_image_size( 'fast-news-card', 640, 480, true );
	add_image_size( 'fast-news-hero', 1200, 675, true );
	add_image_size( 'fast-news-story', 540, 640, true );
	add_image_size( 'fast-news-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'fast-news' ),
			'social'  => __( 'Social Links Menu', 'fast-news' ),
			'footer'  => __( 'Footer Navigation', 'fast-news' ),
		)
	);
}
add_action( 'after_setup_theme', 'fast_news_theme_setup' );

/**
 * Register primary sidebar widget area.
 */
function fast_news_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Primary Sidebar', 'fast-news' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Widgets displayed in the left or right sidebar depending on Fast News Options in the Customizer.', 'fast-news' ),
			'before_widget' => '<section id="%1$s" class="fn-widget fn-surface %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="fn-widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'fast_news_widgets_init' );

/**
 * Enqueue front-end styles and deferred zero-jQuery vanilla JavaScript.
 */
function fast_news_enqueue_assets() {
	wp_enqueue_style(
		'fast-news-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		FAST_NEWS_VERSION
	);

	wp_add_inline_style( 'fast-news-theme', fast_news_build_dynamic_css() );

	wp_enqueue_script(
		'fast-news-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		FAST_NEWS_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fast_news_enqueue_assets' );

/**
 * Wire WooCommerce content wrappers to Fast News editorial grid when WooCommerce is active.
 */
function fast_news_setup_woocommerce_wrappers() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	add_action( 'woocommerce_before_main_content', 'fast_news_wc_wrapper_start', 10 );
	add_action( 'woocommerce_after_main_content', 'fast_news_wc_wrapper_end', 10 );
}
add_action( 'after_setup_theme', 'fast_news_setup_woocommerce_wrappers', 20 );

/**
 * Output opening wrapper for WooCommerce templates.
 */
function fast_news_wc_wrapper_start() {
	echo '<div class="fn-container fn-layout"><main id="fn-main" class="fn-main fn-wc-main fn-surface" role="main" tabindex="-1">';
}

/**
 * Output closing wrapper and sidebar for WooCommerce templates.
 */
function fast_news_wc_wrapper_end() {
	echo '</main>';
	get_sidebar();
	echo '</div>';
}

/**
 * Append layout, preset, glass, border, and ambient mode classes to <body>.
 *
 * @param array<int, string> $classes Existing body classes.
 * @return array<int, string>
 */
function fast_news_body_classes( $classes ) {
	$opts     = fast_news_get_options();
	$is_glass = ( 'liquid-glass' === $opts['preset'] || (int) $opts['glass_blur'] > 0 || (int) $opts['glass_opacity'] < 100 );

	$classes[] = 'fn-preset-' . sanitize_html_class( $opts['preset'] );
	$classes[] = 'fn-sidebar-' . sanitize_html_class( $opts['sidebar_position'] );

	if ( $is_glass ) {
		$classes[] = 'fn-glass-mode';
	}
	if ( ! empty( $opts['borderless'] ) ) {
		$classes[] = 'fn-borderless';
	}
	if ( ! empty( $opts['ambient_glow'] ) && ! get_background_image() ) {
		$classes[] = 'fn-ambient-on';
	}
	if ( fast_news_is_dark_canvas( $opts ) ) {
		$classes[] = 'fn-dark';
	}
	if ( get_background_image() ) {
		$classes[] = 'fn-has-bg-image';
	}

	return $classes;
}
add_filter( 'body_class', 'fast_news_body_classes' );

/**
 * Return post title HTML with accessible "(Untitled)" fallback for untitled posts.
 *
 * Output with wp_kses_post() so typographic entities from wptexturize() are never double-escaped.
 *
 * @param int $post_id Optional post ID. Defaults to current post.
 * @return string
 */
function fast_news_get_post_title( $post_id = 0 ) {
	$title = get_the_title( $post_id );
	$clean = trim( wp_strip_all_tags( (string) $title ) );
	if ( '' === $clean ) {
		return __( '(Untitled)', 'fast-news' );
	}
	return (string) $title;
}

/**
 * Return a plain-text decoded post title suitable for esc_html() contexts (breadcrumbs, comments).
 *
 * @param int $post_id Optional post ID. Defaults to current post.
 * @return string
 */
function fast_news_get_plain_post_title( $post_id = 0 ) {
	return html_entity_decode( wp_strip_all_tags( fast_news_get_post_title( $post_id ) ), ENT_QUOTES, 'UTF-8' );
}

/**
 * Return the ordered post IDs displayed in the homepage Featured Articles slideshow.
 *
 * Cached per request so both inc/performance.php (LCP preload) and
 * template-parts/featured-slideshow.php resolve the exact same first slide.
 *
 * @return array<int, int>
 */
function fast_news_get_featured_slide_ids() {
	static $cached_ids = null;

	if ( null !== $cached_ids ) {
		return $cached_ids;
	}

	$opts = fast_news_get_options();
	if ( empty( $opts['show_featured_slider'] ) ) {
		$cached_ids = array();
		return $cached_ids;
	}

	$sticky = get_option( 'sticky_posts', array() );
	$sticky = is_array( $sticky ) ? array_values( array_filter( array_map( 'absint', $sticky ) ) ) : array();
	$ids    = array();

	if ( ! empty( $sticky ) ) {
		$sticky_q = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'post__in'            => $sticky,
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'fields'              => 'ids',
			)
		);
		$ids      = array_map( 'absint', $sticky_q->posts );
	}

	if ( count( $ids ) < 4 ) {
		$fill_q = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'post__not_in'        => $ids,
				'posts_per_page'      => 4 - count( $ids ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'fields'              => 'ids',
			)
		);
		$ids    = array_merge( $ids, array_map( 'absint', $fill_q->posts ) );
	}

	$cached_ids = array_values( array_unique( array_filter( $ids ) ) );
	return $cached_ids;
}

/**
 * Estimate reading time in minutes for a post (Unicode-safe, skips password-protected content).
 *
 * @param int $post_id Optional post ID.
 * @return string
 */
function fast_news_estimate_reading_time( $post_id = 0 ) {
	$target_id = $post_id ? absint( $post_id ) : get_the_ID();
	if ( ! $target_id || post_password_required( $target_id ) ) {
		return '';
	}

	$content = get_post_field( 'post_content', $target_id );
	$text    = trim( wp_strip_all_tags( strip_shortcodes( (string) $content ) ) );
	$tokens  = '' !== $text ? preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) : array();
	$words   = is_array( $tokens ) ? count( $tokens ) : 0;
	$minutes = max( 1, (int) ceil( $words / 220 ) );

	return sprintf(
		/* translators: %d: estimated reading time in minutes */
		_n( '%d min read', '%d min read', $minutes, 'fast-news' ),
		$minutes
	);
}

/**
 * Adjust excerpt length for clean visual balance in post cards.
 *
 * @param int $length Default word length.
 * @return int
 */
function fast_news_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}
	return 26;
}
add_filter( 'excerpt_length', 'fast_news_excerpt_length' );

/**
 * Clean ellipsis suffix on auto-generated excerpts.
 *
 * @param string $more Default suffix.
 * @return string
 */
function fast_news_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}
	return '…';
}
add_filter( 'excerpt_more', 'fast_news_excerpt_more' );

/**
 * Return strict wp_kses allowlist for inline decorative SVG icons.
 *
 * @return array<string, array<string, bool>>
 */
function fast_news_allowed_svg_tags() {
	return array(
		'svg'      => array(
			'xmlns'           => true,
			'viewbox'         => true,
			'width'           => true,
			'height'          => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
			'class'           => true,
		),
		'path'     => array(
			'd'               => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'circle'   => array(
			'cx'           => true,
			'cy'           => true,
			'r'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'line'     => array(
			'x1'           => true,
			'y1'           => true,
			'x2'           => true,
			'y2'           => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'rect'     => array(
			'x'            => true,
			'y'            => true,
			'width'        => true,
			'height'       => true,
			'rx'           => true,
			'ry'           => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polyline' => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
	);
}

/**
 * Return original GPLv2+ inline SVG icon markup by name.
 *
 * @param string $name Icon slug.
 * @return string
 */
function fast_news_icon_svg( $name ) {
	$icons = array(
		'search'        => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
		'menu'          => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
		'close'         => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'chevron-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><polyline points="9 18 15 12 9 6"/></svg>',
		'arrow-left'    => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>',
		'arrow-right'   => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
		'github'        => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 19c-4.5 1.4-4.5-2.3-6.3-2.9m12.6 5.8v-3.5a3 3 0 0 0-.9-2.4c3-.3 6.1-1.5 6.1-6.6a5.1 5.1 0 0 0-1.4-3.6 4.7 4.7 0 0 0-.1-3.5s-1.1-.4-3.7 1.4a12.7 12.7 0 0 0-6.7 0C6 2.3 4.9 2.7 4.9 2.7a4.7 4.7 0 0 0-.1 3.5 5.1 5.1 0 0 0-1.4 3.6c0 5.1 3.1 6.3 6.1 6.6a3 3 0 0 0-.9 2.4v3.5"/></svg>',
		'x'             => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 4l16 16M20 4L4 20"/></svg>',
		'linkedin'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="8" y1="11" x2="8" y2="16"/><line x1="8" y1="8" x2="8" y2="8.01"/><path d="M12 16v-5m0 2a2 2 0 0 1 4 0v3"/></svg>',
		'youtube'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9.5l5 2.5-5 2.5z"/></svg>',
		'instagram'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8"/></svg>',
		'facebook'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 3h-3a4 4 0 0 0-4 4v3H5v4h3v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2z"/></svg>',
		'pinterest'     => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M10 19l2-7m-1.5 1.5a3.5 3.5 0 1 1 4.2-5.4c1.2 1.1 1 3.3-.2 4.6a2.5 2.5 0 0 1-3.3.5"/></svg>',
		'tiktok'        => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>',
		'telegram'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 5L2 12.5l7 1.8M21 5l-3.2 14.5-6.3-4.6M21 5L9 14.3v5.2l3.4-3.3"/></svg>',
		'whatsapp'      => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.5 8.5 0 0 1-12.5 7.5L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5z"/><path d="M9.5 9.2c.2-.4.5-.5.8-.5h.5c.2 0 .4.1.5.4l.7 1.6c.1.2.1.5-.1.7l-.5.6c.5.9 1.2 1.6 2.1 2.1l.6-.5c.2-.2.5-.2.7-.1l1.6.7c.3.1.4.3.4.5v.5c0 .3-.1.6-.5.8-.6.4-1.7.5-3.4-.3-1.7-.8-3.1-2.2-3.9-3.9-.8-1.7-.7-2.8-.3-3.4z"/></svg>',
		'threads'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/></svg>',
		'mail'          => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>',
		'phone'         => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'map-pin'       => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
		'rss'           => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/></svg>',
		'link'          => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 13a5 5 0 0 0 7.07 0l2.83-2.83a5 5 0 0 0-7.07-7.07L11 4.93"/><path d="M14 11a5 5 0 0 0-7.07 0L4.1 13.83a5 5 0 0 0 7.07 7.07L13 19.07"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['link'];
}

/**
 * Infer a social icon slug from a menu item URL host or scheme.
 *
 * @param string $url Destination URL.
 * @return string
 */
function fast_news_detect_social_icon( $url ) {
	if ( 0 === stripos( (string) $url, 'mailto:' ) ) {
		return 'mail';
	}
	if ( 0 === stripos( (string) $url, 'tel:' ) ) {
		return 'phone';
	}

	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$host = preg_replace( '/^www\./', '', $host );

	$map = array(
		'github.com'    => 'github',
		'x.com'         => 'x',
		'twitter.com'   => 'x',
		'linkedin.com'  => 'linkedin',
		'youtube.com'   => 'youtube',
		'youtu.be'      => 'youtube',
		'instagram.com' => 'instagram',
		'facebook.com'  => 'facebook',
		'fb.com'        => 'facebook',
		'pinterest.com' => 'pinterest',
		'tiktok.com'    => 'tiktok',
		't.me'          => 'telegram',
		'telegram.me'   => 'telegram',
		'wa.me'         => 'whatsapp',
		'whatsapp.com'  => 'whatsapp',
		'threads.net'   => 'threads',
	);

	foreach ( $map as $domain => $icon ) {
		if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
			return $icon;
		}
	}

	return 'link';
}

/**
 * Collect social links from native Social Links Menu or Customizer profile URLs.
 *
 * @return array<int, array<string, string>>
 */
function fast_news_get_social_links() {
	$links     = array();
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations['social'] ) ) {
		$items = wp_get_nav_menu_items( $locations['social'] );
		if ( ! empty( $items ) && ! is_wp_error( $items ) ) {
			foreach ( $items as $item ) {
				$url = isset( $item->url ) ? (string) $item->url : '';
				if ( '' === $url ) {
					continue;
				}
				$icon    = fast_news_detect_social_icon( $url );
				$label   = ! empty( $item->title ) ? (string) $item->title : ucfirst( $icon );
				$links[] = array(
					'url'   => $url,
					'label' => $label,
					'icon'  => $icon,
				);
			}
		}
	}

	if ( ! empty( $links ) ) {
		return $links;
	}

	$opts = fast_news_get_options();
	$map  = array(
		'social_instagram' => array( 'instagram', 'Instagram' ),
		'social_x'         => array( 'x', 'X' ),
		'social_youtube'   => array( 'youtube', 'YouTube' ),
		'social_tiktok'    => array( 'tiktok', 'TikTok' ),
		'social_facebook'  => array( 'facebook', 'Facebook' ),
		'social_linkedin'  => array( 'linkedin', 'LinkedIn' ),
		'social_telegram'  => array( 'telegram', 'Telegram' ),
		'social_github'    => array( 'github', 'GitHub' ),
	);

	foreach ( $map as $key => $meta ) {
		if ( ! empty( $opts[ $key ] ) ) {
			$links[] = array(
				'url'   => (string) $opts[ $key ],
				'label' => $meta[1],
				'icon'  => $meta[0],
			);
		}
	}

	return $links;
}

/**
 * Render social media icons from native Social Links Menu or Customizer URLs.
 *
 * @param string $variant Optional visual style variant: 'outline', 'orb', or 'pill'.
 */
function fast_news_render_social_menu( $variant = '' ) {
	$links = fast_news_get_social_links();
	if ( empty( $links ) ) {
		return;
	}

	$opts             = fast_news_get_options();
	$raw_variant      = '' !== $variant ? $variant : ( isset( $opts['social_style'] ) ? (string) $opts['social_style'] : 'outline' );
	$allowed_variants = array( 'outline', 'orb', 'pill' );
	$clean_variant    = in_array( $raw_variant, $allowed_variants, true ) ? $raw_variant : 'outline';
	$svg_allowed      = fast_news_allowed_svg_tags();

	echo '<nav class="fn-social-nav fn-social-' . esc_attr( $clean_variant ) . '" aria-label="' . esc_attr__( 'Social Links', 'fast-news' ) . '"><ul class="fn-social-list">';
	foreach ( $links as $link ) {
		echo '<li><a class="fn-social-link" href="' . esc_url( $link['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $link['label'] ) . '">';
		echo wp_kses( fast_news_icon_svg( $link['icon'] ), $svg_allowed );
		if ( 'pill' === $clean_variant && '' !== $link['label'] ) {
			echo '<span class="fn-social-label">' . esc_html( $link['label'] ) . '</span>';
		}
		echo '</a></li>';
	}
	echo '</ul></nav>';
}

/**
 * Check whether any Contact option is configured in Customizer.
 *
 * @return bool
 */
function fast_news_has_contact_info() {
	$opts = fast_news_get_options();
	return (
		! empty( $opts['contact_email'] ) ||
		! empty( $opts['contact_phone'] ) ||
		! empty( $opts['contact_whatsapp'] ) ||
		! empty( $opts['contact_address'] ) ||
		! empty( $opts['contact_page_url'] )
	);
}

/**
 * Format a WhatsApp number or URL cleanly into an https://wa.me/ URL.
 *
 * @param string $raw Raw phone number or URL.
 * @return string
 */
function fast_news_format_whatsapp_url( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}
	if ( 0 === stripos( $raw, 'http://' ) || 0 === stripos( $raw, 'https://' ) ) {
		return $raw;
	}
	$digits = preg_replace( '/[^0-9]/', '', $raw );
	return $digits ? 'https://wa.me/' . $digits : '';
}

/**
 * Render structured editorial Contact details (Email, Phone, WhatsApp, Address, Contact button).
 *
 * @param bool $show_button Whether to render the Contact Page CTA button if configured.
 */
function fast_news_render_contact_details( $show_button = true ) {
	if ( ! fast_news_has_contact_info() ) {
		return;
	}

	$opts        = fast_news_get_options();
	$svg_allowed = fast_news_allowed_svg_tags();
	$items       = array();

	if ( ! empty( $opts['contact_email'] ) ) {
		$email = sanitize_email( (string) $opts['contact_email'] );
		if ( '' !== $email ) {
			$items[] = '<li class="fn-contact-item"><a class="fn-contact-link" href="' . esc_url( 'mailto:' . $email ) . '">'
				. '<span class="fn-contact-icon">' . wp_kses( fast_news_icon_svg( 'mail' ), $svg_allowed ) . '</span>'
				. '<span>' . esc_html( $email ) . '</span>'
				. '</a></li>';
		}
	}

	if ( ! empty( $opts['contact_phone'] ) ) {
		$phone    = trim( (string) $opts['contact_phone'] );
		$tel_href = preg_replace( '/[^0-9+]/', '', $phone );
		if ( '' !== $tel_href ) {
			$items[] = '<li class="fn-contact-item"><a class="fn-contact-link" href="' . esc_attr( 'tel:' . $tel_href ) . '">'
				. '<span class="fn-contact-icon">' . wp_kses( fast_news_icon_svg( 'phone' ), $svg_allowed ) . '</span>'
				. '<span>' . esc_html( $phone ) . '</span>'
				. '</a></li>';
		} else {
			$items[] = '<li class="fn-contact-item fn-contact-text">'
				. '<span class="fn-contact-icon">' . wp_kses( fast_news_icon_svg( 'phone' ), $svg_allowed ) . '</span>'
				. '<span>' . esc_html( $phone ) . '</span>'
				. '</li>';
		}
	}

	if ( ! empty( $opts['contact_whatsapp'] ) ) {
		$wa_url = fast_news_format_whatsapp_url( $opts['contact_whatsapp'] );
		if ( '' !== $wa_url ) {
			$items[] = '<li class="fn-contact-item"><a class="fn-contact-link" href="' . esc_url( $wa_url ) . '" target="_blank" rel="noopener noreferrer">'
				. '<span class="fn-contact-icon">' . wp_kses( fast_news_icon_svg( 'whatsapp' ), $svg_allowed ) . '</span>'
				. '<span>' . esc_html__( 'WhatsApp', 'fast-news' ) . '</span>'
				. '</a></li>';
		}
	}

	if ( ! empty( $opts['contact_address'] ) ) {
		$items[] = '<li class="fn-contact-item fn-contact-text">'
			. '<span class="fn-contact-icon">' . wp_kses( fast_news_icon_svg( 'map-pin' ), $svg_allowed ) . '</span>'
			. '<span>' . esc_html( $opts['contact_address'] ) . '</span>'
			. '</li>';
	}

	if ( ! empty( $items ) ) {
		echo '<ul class="fn-contact-list">' . implode( '', $items ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every item escaped during assembly above.
	}

	if ( $show_button && ! empty( $opts['contact_page_url'] ) ) {
		$btn_label = ! empty( $opts['contact_btn_label'] ) ? $opts['contact_btn_label'] : __( 'Contact Us', 'fast-news' );
		echo '<p class="fn-contact-cta"><a class="fn-btn fn-btn-primary fn-contact-btn" href="' . esc_url( $opts['contact_page_url'] ) . '">' . esc_html( $btn_label ) . '</a></p>';
	}
}

/**
 * Fallback primary navigation menu listing Home and up to 6 published pages.
 */
function fast_news_fallback_nav() {
	echo '<ul class="fn-nav-list">';
	echo '<li class="menu-item' . ( is_front_page() ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'fast-news' ) . '</a></li>';

	$pages = get_pages(
		array(
			'number'      => 6,
			'sort_column' => 'menu_order,post_title',
			'parent'      => 0,
		)
	);

	if ( ! empty( $pages ) ) {
		foreach ( $pages as $page ) {
			$is_current = is_page( $page->ID );
			echo '<li class="menu-item' . ( $is_current ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . wp_kses_post( fast_news_get_post_title( $page->ID ) ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/**
 * Return an explicit-dimension author avatar image or local GPLv2+ SVG fallback.
 *
 * @param int $author_id Author user ID.
 * @param int $size      Avatar width & height in pixels.
 * @return string
 */
function fast_news_get_author_avatar_html( $author_id, $size = 64 ) {
	$opts = fast_news_get_options();
	$size = max( 24, absint( $size ) );

	if ( ! empty( $opts['author_bio_avatar_id'] ) ) {
		$custom_img = wp_get_attachment_image(
			(int) $opts['author_bio_avatar_id'],
			array( $size, $size ),
			false,
			array(
				'class'    => 'fn-author-avatar',
				'width'    => $size,
				'height'   => $size,
				'loading'  => 'lazy',
				'decoding' => 'async',
				'alt'      => get_the_author_meta( 'display_name', $author_id ),
			)
		);
		if ( $custom_img ) {
			return $custom_img;
		}
	}

	if ( get_option( 'show_avatars' ) ) {
		$avatar = get_avatar(
			$author_id,
			$size,
			'',
			get_the_author_meta( 'display_name', $author_id ),
			array(
				'class'      => 'fn-author-avatar',
				'extra_attr' => 'loading="lazy" decoding="async"',
			)
		);
		if ( $avatar ) {
			return $avatar;
		}
	}

	return '<img class="fn-author-avatar" src="' . esc_url( get_template_directory_uri() . '/assets/images/default-avatar.svg' ) . '" alt="' . esc_attr( get_the_author_meta( 'display_name', $author_id ) ) . '" width="' . esc_attr( (string) $size ) . '" height="' . esc_attr( (string) $size ) . '" loading="lazy" decoding="async" />';
}
