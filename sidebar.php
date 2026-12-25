<?php
/**
 * Primary sidebar template.
 *
 * Respects Customizer sidebar position ('right', 'left', 'none').
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_opts = fast_news_get_options();
if ( 'none' === $fast_news_opts['sidebar_position'] ) {
	return;
}
?>
<aside id="fn-sidebar" class="fn-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'fast-news' ); ?>">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="fn-widget fn-surface">
			<h2 class="fn-widget-title"><?php esc_html_e( 'Search', 'fast-news' ); ?></h2>
			<?php get_search_form(); ?>
		</section>

		<?php
		$fast_news_recent = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 4,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		if ( $fast_news_recent->have_posts() ) :
			?>
			<section class="fn-widget fn-surface">
				<h2 class="fn-widget-title"><?php esc_html_e( 'Latest News', 'fast-news' ); ?></h2>
				<ul class="fn-mini-list">
					<?php
					while ( $fast_news_recent->have_posts() ) :
						$fast_news_recent->the_post();
						?>
						<li class="fn-mini-item">
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="fn-mini-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
									<?php
									the_post_thumbnail(
										'fast-news-thumb',
										array(
											'loading'  => 'lazy',
											'decoding' => 'async',
										)
									);
									?>
								</a>
							<?php endif; ?>
							<div class="fn-mini-body">
								<a class="fn-mini-title" href="<?php the_permalink(); ?>"><?php echo wp_kses_post( fast_news_get_post_title() ); ?></a>
								<time class="fn-mini-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( '' ) ); ?></time>
							</div>
						</li>
					<?php endwhile; ?>
				</ul>
			</section>
			<?php
			wp_reset_postdata();
		endif;
		?>

		<?php
		$fast_news_cats = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 8,
				'hide_empty' => true,
			)
		);
		if ( ! empty( $fast_news_cats ) ) :
			?>
			<section class="fn-widget fn-surface">
				<h2 class="fn-widget-title"><?php esc_html_e( 'Sections', 'fast-news' ); ?></h2>
				<ul class="fn-topic-list">
					<?php foreach ( $fast_news_cats as $fast_news_cat ) : ?>
						<li>
							<a class="fn-topic-chip" href="<?php echo esc_url( get_category_link( $fast_news_cat->term_id ) ); ?>">
								<span><?php echo esc_html( $fast_news_cat->name ); ?></span>
								<span class="fn-topic-count"><?php echo esc_html( (string) $fast_news_cat->count ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	$fast_news_sidebar_socials = fast_news_get_social_links();
	if ( ! empty( $fast_news_opts['show_contact_widget'] ) && ( fast_news_has_contact_info() || ! empty( $fast_news_sidebar_socials ) ) ) :
		?>
		<section class="fn-widget fn-surface fn-sidebar-contact">
			<h2 class="fn-widget-title"><?php esc_html_e( 'Contact & Follow', 'fast-news' ); ?></h2>
			<?php fast_news_render_contact_details( true ); ?>
			<?php if ( ! empty( $fast_news_sidebar_socials ) ) : ?>
				<div class="fn-sidebar-social">
					<?php fast_news_render_social_menu(); ?>
				</div>
			<?php endif; ?>
		</section>
	<?php endif; ?>
</aside>
