<?php
/**
 * Main index and blog listing template.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fast_news_is_home_h1 = ( is_front_page() && is_home() && ! is_paged() );
$fast_news_idx        = 0;
?>
<div class="fn-container fn-layout">
	<main id="fn-main" class="fn-main" role="main" tabindex="-1">
		<?php if ( ! $fast_news_is_home_h1 ) : ?>
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
			<header class="fn-archive-header fn-surface">
				<h1 class="fn-archive-title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} else {
						esc_html_e( 'Latest Articles', 'fast-news' );
					}
					?>
				</h1>
				<?php if ( is_paged() ) : ?>
					<p class="fn-archive-desc">
						<?php
						printf(
							/* translators: %d: current archive page number */
							esc_html__( 'Page %d', 'fast-news' ),
							(int) max( 1, get_query_var( 'paged' ) )
						);
						?>
					</p>
				<?php endif; ?>
			</header>
		<?php else : ?>
			<h2 class="screen-reader-text"><?php esc_html_e( 'Latest Articles', 'fast-news' ); ?></h2>
			<?php get_template_part( 'template-parts/featured-slideshow' ); ?>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php $fast_news_has_slider = $fast_news_is_home_h1 && ! empty( fast_news_get_featured_slide_ids() ); ?>
			<div class="fn-post-stream">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/post-card',
						null,
						array(
							'is_lcp' => ( ! $fast_news_has_slider && 0 === $fast_news_idx ),
						)
					);
					++$fast_news_idx;
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => esc_html__( 'Previous', 'fast-news' ),
					'next_text' => esc_html__( 'Next', 'fast-news' ),
				)
			);
			?>
		<?php else : ?>
			<section class="fn-empty-state fn-surface">
				<h2 class="fn-empty-title"><?php esc_html_e( 'Nothing published yet', 'fast-news' ); ?></h2>
				<p><?php esc_html_e( 'New articles will appear here once published. Try searching the archive below.', 'fast-news' ); ?></p>
				<?php get_search_form(); ?>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
