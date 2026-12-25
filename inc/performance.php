<?php
/**
 * Presentational critical asset preloading for Core Web Vitals (LCP & 0.000 CLS).
 *
 * Preloads locally bundled WOFF2 fonts and the exact above-the-fold featured image.
 * Never modifies or removes WordPress core hooks.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emit priority-1 <link rel="preload"> hints for self-hosted fonts and LCP image.
 */
function fast_news_preload_critical_assets() {
	$fonts_uri = get_template_directory_uri() . '/assets/fonts';

	echo '<link rel="preload" href="' . esc_url( $fonts_uri . '/newsreader-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $fonts_uri . '/ibm-plex-sans-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

	if ( is_404() ) {
		return;
	}

	$thumb_id = 0;
	$size     = 'fast-news-card';

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		if ( $post_id && has_post_thumbnail( $post_id ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $post_id );
			$size     = 'fast-news-hero';
		}
	} elseif ( is_front_page() && is_home() && ! is_paged() ) {
		$slide_ids = fast_news_get_featured_slide_ids();
		if ( ! empty( $slide_ids ) && has_post_thumbnail( $slide_ids[0] ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $slide_ids[0] );
			$size     = 'fast-news-card';
		} else {
			global $wp_query;
			if ( ! empty( $wp_query->posts[0] ) && has_post_thumbnail( $wp_query->posts[0]->ID ) ) {
				$thumb_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
				$size     = 'fast-news-card';
			}
		}
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( ! empty( $wp_query->posts[0] ) && has_post_thumbnail( $wp_query->posts[0]->ID ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
			$size     = 'fast-news-card';
		}
	}

	if ( ! $thumb_id ) {
		return;
	}

	$img_src = wp_get_attachment_image_url( $thumb_id, $size );
	if ( ! $img_src ) {
		return;
	}

	$srcset = wp_get_attachment_image_srcset( $thumb_id, $size );
	$sizes  = wp_get_attachment_image_sizes( $thumb_id, $size );

	echo '<link rel="preload" as="image" href="' . esc_url( $img_src ) . '" fetchpriority="high"';
	if ( $srcset ) {
		echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
	}
	if ( $sizes ) {
		echo ' imagesizes="' . esc_attr( $sizes ) . '"';
	}
	echo '>' . "\n";
}
add_action( 'wp_head', 'fast_news_preload_critical_assets', 1 );
