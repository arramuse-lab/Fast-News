<?php
/**
 * Accessible search form template.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_form_id = wp_unique_id( 'fn-search-' );
$fast_news_svg     = fast_news_allowed_svg_tags();
?>
<form
	role="search"
	method="get"
	class="fn-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $fast_news_form_id ); ?>">
		<?php esc_html_e( 'Search for:', 'fast-news' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $fast_news_form_id ); ?>"
		class="fn-search-input"
		placeholder="<?php esc_attr_e( 'Search…', 'fast-news' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		required
	/>
	<button type="submit" class="fn-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'fast-news' ); ?>">
		<?php echo wp_kses( fast_news_icon_svg( 'search' ), $fast_news_svg ); ?>
		<span class="fn-search-submit-text"><?php esc_html_e( 'Search', 'fast-news' ); ?></span>
	</button>
</form>
