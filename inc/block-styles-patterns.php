<?php
/**
 * Custom Block Editor styles and prefixed editorial block patterns.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles mirrored in assets/css/theme.css and assets/css/editor-style.css.
 */
function fast_news_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/group',
		array(
			'name'  => 'fast-news-editorial-panel',
			'label' => __( 'Fast News Editorial Panel', 'fast-news' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'fast-news-editorial-quote',
			'label' => __( 'Fast News Editorial Quote', 'fast-news' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'fast-news-editorial-outline',
			'label' => __( 'Fast News Subtle Outline', 'fast-news' ),
		)
	);
}
add_action( 'init', 'fast_news_register_block_styles' );

/**
 * Register theme block pattern category and prefixed editorial patterns.
 */
function fast_news_register_block_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'fast-news',
			array(
				'label' => __( 'Fast News Editorial', 'fast-news' ),
			)
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$callout_content = '<!-- wp:group {"className":"is-style-fast-news-editorial-panel","layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-fast-news-editorial-panel">'
		. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . esc_html__( 'Key Editorial Takeaway', 'fast-news' ) . '</h3><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Summarize core reporting findings, context notes, or reader action steps inside a structured editorial panel that adapts to your active preset.', 'fast-news' ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:group -->';

	register_block_pattern(
		'fast-news/editorial-callout',
		array(
			'title'       => __( 'Editorial Key Takeaway', 'fast-news' ),
			'description' => __( 'A focused summary panel styled with the active Fast News surface tokens.', 'fast-news' ),
			'categories'  => array( 'fast-news' ),
			'content'     => $callout_content,
		)
	);

	$split_content = '<!-- wp:columns -->'
		. '<div class="wp-block-columns">'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">' . esc_html__( 'Built for Long-Form Clarity', 'fast-news' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Pair crisp editorial serif headlines with readable sans-serif body typography across desktop and mobile readers.', 'fast-news' ) . '</p><!-- /wp:paragraph -->'
		. '</div><!-- /wp:column -->'
		. '<!-- wp:column --><div class="wp-block-column">'
		. '<!-- wp:quote {"className":"is-style-fast-news-editorial-quote"} --><blockquote class="wp-block-quote is-style-fast-news-editorial-quote"><p>' . esc_html__( 'Good editorial design steps aside so the reporting and photography carry the page.', 'fast-news' ) . '</p><cite>' . esc_html__( 'Editorial Desk', 'fast-news' ) . '</cite></blockquote><!-- /wp:quote -->'
		. '</div><!-- /wp:column -->'
		. '</div><!-- /wp:columns -->';

	register_block_pattern(
		'fast-news/split-feature-band',
		array(
			'title'       => __( 'Split Editorial Band', 'fast-news' ),
			'description' => __( 'Two-column feature statement paired with a styled editorial quote.', 'fast-news' ),
			'categories'  => array( 'fast-news' ),
			'content'     => $split_content,
		)
	);
}
add_action( 'init', 'fast_news_register_block_patterns' );
