<?php
/**
 * "More Stories" editorial showcase band displayed above the footer on single posts.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_opts = fast_news_get_options();
if ( empty( $fast_news_opts['show_more_stories'] ) ) {
	return;
}

$fast_news_current_id = get_queried_object_id();
$fast_news_stories    = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'post__not_in'        => $fast_news_current_id ? array( $fast_news_current_id ) : array(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $fast_news_stories->have_posts() ) {
	return;
}

$fast_news_posts_page = (int) get_option( 'page_for_posts' );
$fast_news_all_url    = ( $fast_news_posts_page > 0 ) ? get_permalink( $fast_news_posts_page ) : home_url( '/' );
?>
<section class="fn-more-stories" aria-labelledby="fn-more-stories-heading">
	<div class="fn-container">
		<div class="fn-section-head">
			<h2 id="fn-more-stories-heading" class="fn-section-title"><?php esc_html_e( 'More Stories', 'fast-news' ); ?></h2>
			<a class="fn-section-link" href="<?php echo esc_url( $fast_news_all_url ); ?>">
				<?php esc_html_e( 'View all articles', 'fast-news' ); ?>
			</a>
		</div>

		<div class="fn-stories-grid">
			<?php
			while ( $fast_news_stories->have_posts() ) :
				$fast_news_stories->the_post();
				$fast_news_story_cats = get_the_category();
				?>
				<article class="fn-story-card fn-surface">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="fn-story-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							the_post_thumbnail(
								'fast-news-card',
								array(
									'loading'  => 'lazy',
									'decoding' => 'async',
									'class'    => 'fn-story-img',
								)
							);
							?>
						</a>
					<?php endif; ?>
					<div class="fn-story-body">
						<?php if ( ! empty( $fast_news_story_cats ) && ! is_wp_error( $fast_news_story_cats ) ) : ?>
							<span class="fn-cat-label"><?php echo esc_html( $fast_news_story_cats[0]->name ); ?></span>
						<?php endif; ?>
						<h3 class="fn-story-title">
							<a href="<?php the_permalink(); ?>"><?php echo wp_kses_post( fast_news_get_post_title() ); ?></a>
						</h3>
						<a class="fn-card-date-link" href="<?php the_permalink(); ?>">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date( '' ) ); ?>
							</time>
						</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
