<?php
/**
 * LCP-aware editorial post card template part.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_is_lcp    = ! empty( $args['is_lcp'] );
$fast_news_is_sticky = is_sticky() && is_home() && ! is_paged();
$fast_news_cats      = ( 'post' === get_post_type() ) ? get_the_category() : array();
$fast_news_has_cat   = ( ! empty( $fast_news_cats ) && ! is_wp_error( $fast_news_cats ) );
$fast_news_read_time = fast_news_estimate_reading_time();
$fast_news_thumb_att = $fast_news_is_lcp
	? array(
		'loading'       => 'eager',
		'decoding'      => 'sync',
		'fetchpriority' => 'high',
		'class'         => 'fn-card-img',
	)
	: array(
		'loading'  => 'lazy',
		'decoding' => 'async',
		'class'    => 'fn-card-img',
	);

$fast_news_card_classes = array( 'fn-card', 'fn-surface' );
if ( $fast_news_is_lcp ) {
	$fast_news_card_classes[] = 'fn-card-lead';
}
if ( ! has_post_thumbnail() ) {
	$fast_news_card_classes[] = 'fn-card-no-media';
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $fast_news_card_classes ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="fn-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'fast-news-card', $fast_news_thumb_att ); ?>
		</a>
	<?php endif; ?>

	<div class="fn-card-body">
		<?php if ( $fast_news_is_sticky || $fast_news_has_cat ) : ?>
			<div class="fn-card-meta-top">
				<?php if ( $fast_news_is_sticky ) : ?>
					<span class="fn-badge fn-badge-sticky"><?php esc_html_e( 'Featured', 'fast-news' ); ?></span>
				<?php endif; ?>

				<?php if ( $fast_news_has_cat ) : ?>
					<a class="fn-cat-link" href="<?php echo esc_url( get_category_link( $fast_news_cats[0]->term_id ) ); ?>">
						<?php echo esc_html( $fast_news_cats[0]->name ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<h2 class="fn-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo wp_kses_post( fast_news_get_post_title() ); ?></a>
		</h2>

		<div class="fn-card-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<footer class="fn-card-footer">
			<div class="fn-card-meta">
				<a class="fn-card-date-link" href="<?php the_permalink(); ?>">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
						<?php echo esc_html( get_the_date( '' ) ); ?>
					</time>
				</a>
				<?php if ( '' !== $fast_news_read_time ) : ?>
					<span class="fn-meta-dot" aria-hidden="true">&middot;</span>
					<span class="fn-reading-time"><?php echo esc_html( $fast_news_read_time ); ?></span>
				<?php endif; ?>
			</div>

			<a class="fn-read-more" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read article', 'fast-news' ); ?>
			</a>
		</footer>
	</div>
</article>
