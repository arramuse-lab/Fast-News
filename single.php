<?php
/**
 * Single post template.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

get_header();

$fast_news_opts = fast_news_get_options();
?>
<div class="fn-container fn-layout">
	<main id="fn-main" class="fn-main" role="main" tabindex="-1">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			$fast_news_cats      = get_the_category();
			$fast_news_author_id = (int) get_the_author_meta( 'ID' );
			$fast_news_bio       = get_the_author_meta( 'description', $fast_news_author_id );
			$fast_news_read_time = fast_news_estimate_reading_time();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'fn-single-article', 'fn-surface' ) ); ?>>
				<header class="fn-entry-header">
					<?php if ( ! empty( $fast_news_cats ) && ! is_wp_error( $fast_news_cats ) ) : ?>
						<div class="fn-entry-cats">
							<?php foreach ( $fast_news_cats as $fast_news_cat ) : ?>
								<a class="fn-cat-link" href="<?php echo esc_url( get_category_link( $fast_news_cat->term_id ) ); ?>">
									<?php echo esc_html( $fast_news_cat->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<h1 class="fn-entry-title"><?php echo wp_kses_post( fast_news_get_post_title() ); ?></h1>

					<div class="fn-entry-meta">
						<span class="fn-meta-author">
							<?php
							printf(
								/* translators: %s: post author link */
								esc_html__( 'By %s', 'fast-news' ),
								'<a href="' . esc_url( get_author_posts_url( $fast_news_author_id ) ) . '">' . esc_html( get_the_author() ) . '</a>'
							);
							?>
						</span>
						<span class="fn-meta-dot" aria-hidden="true">&middot;</span>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
							<?php echo esc_html( get_the_date( '' ) ); ?>
						</time>
						<?php if ( '' !== $fast_news_read_time ) : ?>
							<span class="fn-meta-dot" aria-hidden="true">&middot;</span>
							<span class="fn-reading-time"><?php echo esc_html( $fast_news_read_time ); ?></span>
						<?php endif; ?>
					</div>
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
						$fast_news_caption = get_the_post_thumbnail_caption();
						if ( $fast_news_caption ) :
							?>
							<figcaption class="fn-hero-caption"><?php echo esc_html( $fast_news_caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content fn-entry-content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before'      => '<nav class="fn-page-links" aria-label="' . esc_attr__( 'Post pages', 'fast-news' ) . '"><span class="fn-page-links-label">' . esc_html__( 'Pages:', 'fast-news' ) . '</span>',
							'after'       => '</nav>',
							'link_before' => '<span class="fn-page-link-num">',
							'link_after'  => '</span>',
						)
					);
					?>
				</div>

				<?php
				$fast_news_tags = get_the_tags();
				if ( ! empty( $fast_news_tags ) && ! is_wp_error( $fast_news_tags ) ) :
					?>
					<footer class="fn-entry-footer">
						<span class="fn-tags-label"><?php esc_html_e( 'Tagged:', 'fast-news' ); ?></span>
						<ul class="fn-tag-list">
							<?php foreach ( $fast_news_tags as $fast_news_tag ) : ?>
								<li>
									<a class="fn-tag-chip" href="<?php echo esc_url( get_tag_link( $fast_news_tag->term_id ) ); ?>">
										<?php echo esc_html( $fast_news_tag->name ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</footer>
				<?php endif; ?>
			</article>

			<?php if ( ! empty( $fast_news_opts['show_author_box'] ) ) : ?>
				<section class="fn-author-box fn-surface" aria-label="<?php esc_attr_e( 'About the Author', 'fast-news' ); ?>">
					<div class="fn-author-avatar-wrap">
						<?php echo wp_kses_post( fast_news_get_author_avatar_html( $fast_news_author_id, 64 ) ); ?>
					</div>
					<div class="fn-author-info">
						<h2 class="fn-author-name">
							<a href="<?php echo esc_url( get_author_posts_url( $fast_news_author_id ) ); ?>">
								<?php echo esc_html( get_the_author() ); ?>
							</a>
						</h2>
						<p class="fn-author-bio">
							<?php
							if ( $fast_news_bio ) {
								echo esc_html( $fast_news_bio );
							} else {
								printf(
									/* translators: %s: author display name */
									esc_html__( 'Read more published articles by %s.', 'fast-news' ),
									esc_html( get_the_author() )
								);
							}
							?>
						</p>
					</div>
				</section>
			<?php endif; ?>

			<?php
			the_post_navigation(
				array(
					'prev_text' => '<span class="fn-post-nav-label">' . esc_html__( 'Previous Article', 'fast-news' ) . '</span><span class="fn-post-nav-title">%title</span>',
					'next_text' => '<span class="fn-post-nav-label">' . esc_html__( 'Next Article', 'fast-news' ) . '</span><span class="fn-post-nav-title">%title</span>',
				)
			);

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_template_part( 'template-parts/more-stories' );
get_footer();
