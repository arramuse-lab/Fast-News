<?php
/**
 * Accessible Featured Articles slideshow template part.
 *
 * Displays sticky posts first (backfilled with recent posts up to 4 slides)
 * with GPU-accelerated horizontal transitions, keyboard arrows, touch swipe,
 * inert off-screen slides, and prefers-reduced-motion support.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_ids = fast_news_get_featured_slide_ids();
if ( empty( $fast_news_ids ) ) {
	return;
}

$fast_news_slides = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $fast_news_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $fast_news_ids ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $fast_news_slides->have_posts() ) {
	return;
}

$fast_news_svg         = fast_news_allowed_svg_tags();
$fast_news_slide_count = $fast_news_slides->post_count;
$fast_news_slide_idx   = 0;
?>
<section
	class="fn-featured-slider fn-surface"
	aria-roledescription="<?php esc_attr_e( 'carousel', 'fast-news' ); ?>"
	aria-label="<?php esc_attr_e( 'Featured Articles', 'fast-news' ); ?>"
	data-fn-slider
	data-autoplay="5500"
>
	<div class="fn-slider-viewport">
		<div class="fn-slider-track" data-fn-track>
			<?php
			while ( $fast_news_slides->have_posts() ) :
				$fast_news_slides->the_post();
				$fast_news_slide_cats = get_the_category();
				$fast_news_read_time  = fast_news_estimate_reading_time();
				$fast_news_is_first   = ( 0 === $fast_news_slide_idx );
				$fast_news_img_attrs  = $fast_news_is_first
					? array(
						'loading'       => 'eager',
						'decoding'      => 'sync',
						'fetchpriority' => 'high',
						'class'         => 'fn-slide-img',
					)
					: array(
						'loading'  => 'lazy',
						'decoding' => 'async',
						'class'    => 'fn-slide-img',
					);
				?>
				<article
					class="fn-slide<?php echo has_post_thumbnail() ? '' : ' fn-slide-no-media'; ?>"
					role="group"
					aria-roledescription="<?php esc_attr_e( 'slide', 'fast-news' ); ?>"
					aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides */ __( '%1$d of %2$d', 'fast-news' ), $fast_news_slide_idx + 1, $fast_news_slide_count ) ); ?>"
					data-fn-slide
				>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="fn-slide-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php the_post_thumbnail( 'fast-news-card', $fast_news_img_attrs ); ?>
						</a>
					<?php endif; ?>

					<div class="fn-slide-body">
						<div class="fn-card-meta-top">
							<span class="fn-badge fn-badge-sticky"><?php esc_html_e( 'Featured', 'fast-news' ); ?></span>
							<?php if ( ! empty( $fast_news_slide_cats ) && ! is_wp_error( $fast_news_slide_cats ) ) : ?>
								<a class="fn-cat-link" href="<?php echo esc_url( get_category_link( $fast_news_slide_cats[0]->term_id ) ); ?>">
									<?php echo esc_html( $fast_news_slide_cats[0]->name ); ?>
								</a>
							<?php endif; ?>
						</div>

						<h2 class="fn-slide-title">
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
								<?php esc_html_e( 'Read story', 'fast-news' ); ?>
							</a>
						</footer>
					</div>
				</article>
				<?php
				++$fast_news_slide_idx;
			endwhile;
			?>
		</div>
	</div>

	<?php if ( $fast_news_slide_count > 1 ) : ?>
		<div class="fn-slider-controls">
			<div class="fn-slider-dots" role="group" aria-label="<?php esc_attr_e( 'Choose a featured slide', 'fast-news' ); ?>">
				<?php for ( $fast_news_d = 0; $fast_news_d < $fast_news_slide_count; $fast_news_d++ ) : ?>
					<button
						type="button"
						class="fn-slider-dot<?php echo ( 0 === $fast_news_d ) ? ' is-active' : ''; ?>"
						data-fn-dot="<?php echo esc_attr( (string) $fast_news_d ); ?>"
						aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Show slide %d', 'fast-news' ), $fast_news_d + 1 ) ); ?>"
						aria-current="<?php echo ( 0 === $fast_news_d ) ? 'true' : 'false'; ?>"
					></button>
				<?php endfor; ?>
			</div>

			<div class="fn-slider-buttons">
				<button
					type="button"
					class="fn-slider-btn"
					data-fn-prev
					aria-label="<?php esc_attr_e( 'Previous featured article', 'fast-news' ); ?>"
				>
					<?php echo wp_kses( fast_news_icon_svg( 'arrow-left' ), $fast_news_svg ); ?>
				</button>
				<button
					type="button"
					class="fn-slider-btn"
					data-fn-next
					aria-label="<?php esc_attr_e( 'Next featured article', 'fast-news' ); ?>"
				>
					<?php echo wp_kses( fast_news_icon_svg( 'arrow-right' ), $fast_news_svg ); ?>
				</button>
			</div>
		</div>
		<div class="fn-slider-progress" aria-hidden="true">
			<span class="fn-slider-progress-bar" data-fn-progress></span>
		</div>
	<?php endif; ?>
</section>
<?php
wp_reset_postdata();
