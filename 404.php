<?php
/**
 * 404 Not Found template.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="fn-container fn-layout fn-layout-centered">
	<main id="fn-main" class="fn-main" role="main" tabindex="-1">
		<section class="fn-404 fn-surface">
			<p class="fn-404-code" aria-hidden="true">404</p>
			<h1 class="fn-404-title"><?php esc_html_e( 'Page Not Found', 'fast-news' ); ?></h1>
			<p class="fn-404-desc">
				<?php esc_html_e( 'The page you requested could not be found. It may have moved, or the link may be out of date.', 'fast-news' ); ?>
			</p>
			<div class="fn-404-search">
				<?php get_search_form(); ?>
			</div>
			<p>
				<a class="fn-btn fn-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Return to Homepage', 'fast-news' ); ?>
				</a>
			</p>
		</section>
	</main>
</div>
<?php
get_footer();
