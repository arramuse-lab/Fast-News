<?php
/**
 * Presentational breadcrumb trail builder.
 *
 * Strictly presentational markup helper.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

/**
 * Safely resolve a taxonomy term link, returning an empty string on WP_Error.
 *
 * @param WP_Term $term Taxonomy term object.
 * @return string
 */
function fast_news_safe_term_link( $term ) {
	$link = get_term_link( $term );
	return is_wp_error( $link ) ? '' : (string) $link;
}

/**
 * Build an ordered array of breadcrumb items for the current view.
 *
 * Returns an empty array on the front page and 404 pages.
 *
 * @return array<int, array<string, mixed>>
 */
function fast_news_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'label'   => __( 'Home', 'fast-news' ),
			'url'     => home_url( '/' ),
			'current' => false,
		),
	);

	if ( is_home() ) {
		$blog_page_id = (int) get_option( 'page_for_posts' );
		$items[]      = array(
			'label'   => $blog_page_id ? fast_news_get_plain_post_title( $blog_page_id ) : __( 'Articles', 'fast-news' ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_singular( 'post' ) ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
			$primary   = $categories[0];
			$ancestors = array_reverse( get_ancestors( $primary->term_id, 'category' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'category' );
				if ( $ancestor instanceof WP_Term ) {
					$items[] = array(
						'label'   => $ancestor->name,
						'url'     => fast_news_safe_term_link( $ancestor ),
						'current' => false,
					);
				}
			}
			$items[] = array(
				'label'   => $primary->name,
				'url'     => fast_news_safe_term_link( $primary ),
				'current' => false,
			);
		}
		$items[] = array(
			'label'   => fast_news_get_plain_post_title(),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_page() ) {
		$post_id   = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label'   => fast_news_get_plain_post_title( $ancestor_id ),
				'url'     => get_permalink( $ancestor_id ),
				'current' => false,
			);
		}
		$items[] = array(
			'label'   => fast_news_get_plain_post_title( $post_id ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_singular() ) {
		$post_type = get_post_type();
		$pto       = $post_type ? get_post_type_object( $post_type ) : null;
		if ( $pto && ! empty( $pto->has_archive ) ) {
			$archive_link = get_post_type_archive_link( $post_type );
			$items[]      = array(
				'label'   => $pto->labels->name,
				'url'     => is_string( $archive_link ) ? $archive_link : '',
				'current' => false,
			);
		}
		$items[] = array(
			'label'   => fast_news_get_plain_post_title(),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, $term->taxonomy );
				if ( $ancestor instanceof WP_Term ) {
					$items[] = array(
						'label'   => $ancestor->name,
						'url'     => fast_news_safe_term_link( $ancestor ),
						'current' => false,
					);
				}
			}
			$items[] = array(
				'label'   => $term->name,
				'url'     => '',
				'current' => true,
			);
		}
		return $items;
	}

	if ( is_post_type_archive() ) {
		$items[] = array(
			'label'   => html_entity_decode( wp_strip_all_tags( (string) post_type_archive_title( '', false ) ), ENT_QUOTES, 'UTF-8' ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_author() ) {
		$items[] = array(
			'label'   => get_the_author(),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			/* translators: %s: search query string */
			'label'   => sprintf( __( 'Search: %s', 'fast-news' ), get_search_query() ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label'   => html_entity_decode( wp_strip_all_tags( (string) get_the_archive_title() ), ENT_QUOTES, 'UTF-8' ),
			'url'     => '',
			'current' => true,
		);
		return $items;
	}

	return $items;
}
