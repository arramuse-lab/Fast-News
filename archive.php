<?php
/**
 * Archive template (categories, tags, taxonomies, date, and author archives).
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fast_news_idx = 0;
?>
<div class="fn-container fn-layout">
	<main id="fn-main" class="fn-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="fn-archive-header fn-surface">
			<?php the_archive_title( '<h1 class="fn-archive-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="fn-archive-desc">', '</div>' ); ?>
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
				<h2 class="fn-empty-title"><?php esc_html_e( 'No articles in this archive', 'fast-news' ); ?></h2>
				<p><?php esc_html_e( 'Try another topic or search for a keyword below.', 'fast-news' ); ?></p>
				<?php get_search_form(); ?>
			</section>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
