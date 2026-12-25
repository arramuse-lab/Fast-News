<?php
/**
 * Static page template.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="fn-container fn-layout">
	<main id="fn-main" class="fn-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'fn-single-article', 'fn-surface' ) ); ?>>
				<header class="fn-entry-header">
					<h1 class="fn-entry-title"><?php echo wp_kses_post( fast_news_get_post_title() ); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="fn-entry-hero">
						<?php
						the_post_thumbnail(
							'fast-news-hero',
							array(
								'loading'       => 'eager',
								'decoding'      => 'sync',
								'fetchpriority' => 'high',
								'class'         => 'fn-hero-img',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<div class="entry-content fn-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before'      => '<nav class="fn-page-links" aria-label="' . esc_attr__( 'Page sections', 'fast-news' ) . '"><span class="fn-page-links-label">' . esc_html__( 'Pages:', 'fast-news' ) . '</span>',
							'after'       => '</nav>',
							'link_before' => '<span class="fn-page-link-num">',
							'link_after'  => '</span>',
						)
					);
					?>
				</div>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>

	<?php get_sidebar(); ?>
</div>
<?php
get_footer();
