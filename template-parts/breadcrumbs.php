<?php
/**
 * Accessible breadcrumb navigation template part.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_opts = fast_news_get_options();
if ( empty( $fast_news_opts['show_breadcrumbs'] ) ) {
	return;
}

$fast_news_items = fast_news_get_breadcrumb_items();
if ( empty( $fast_news_items ) ) {
	return;
}

$fast_news_svg = fast_news_allowed_svg_tags();
?>
<nav class="fn-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'fast-news' ); ?>">
	<ol class="fn-breadcrumb-list">
		<?php foreach ( $fast_news_items as $fast_news_idx => $fast_news_item ) : ?>
			<li class="fn-breadcrumb-item">
				<?php if ( $fast_news_idx > 0 ) : ?>
					<span class="fn-breadcrumb-sep" aria-hidden="true">
						<?php echo wp_kses( fast_news_icon_svg( 'chevron-right' ), $fast_news_svg ); ?>
					</span>
				<?php endif; ?>
				<?php if ( ! empty( $fast_news_item['current'] ) || empty( $fast_news_item['url'] ) ) : ?>
					<span class="fn-breadcrumb-current" aria-current="page"><?php echo esc_html( $fast_news_item['label'] ); ?></span>
				<?php else : ?>
					<a href="<?php echo esc_url( $fast_news_item['url'] ); ?>"><?php echo esc_html( $fast_news_item['label'] ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
