<?php
/**
 * Search results template.
 *
 * Renders all matching post types (including pages) as summary cards so the
 * page always preserves a single <h1>.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fast_news_idx   = 0;
$fast_news_query = get_search_query();
?>
<div class="fn-container fn-layout">
	<main id="fn-main" class="fn-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="fn-archive-header fn-surface">
			<h1 class="fn-archive-title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Search Results for “%s”', 'fast-news' ),
					esc_html( $fast_news_query )
				);
				?>
			</h1>
			<div class="fn-search-header-form">
				<?php get_search_form(); ?>
			</div>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="fn-post-stream">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/post-card',
						null,
						array(
							'is_lcp' => ( 0 === $fast_news_idx ),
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
				<h2 class="fn-empty-title"><?php esc_html_e( 'No matching results found', 'fast-news' ); ?></h2>
				<p><?php esc_html_e( 'Try refining your keywords or return to the homepage to explore recent articles.', 'fast-news' ); ?></p>
				<p>
					<a class="fn-btn fn-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Back to Homepage', 'fast-news' ); ?>
					</a>
				</p>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
