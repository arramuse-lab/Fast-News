<?php
/**
 * Theme header template.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_opts       = fast_news_get_options();
$fast_news_svg        = fast_news_allowed_svg_tags();
$fast_news_is_home_h1 = ( is_front_page() && is_home() && ! is_paged() );
$fast_news_desc       = get_bloginfo( 'description' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="fn-skip-link screen-reader-text" href="#fn-main"><?php esc_html_e( 'Skip to content', 'fast-news' ); ?></a>

<?php if ( ! empty( $fast_news_opts['ambient_glow'] ) && ! get_background_image() ) : ?>
	<div class="fn-ambient-layer" aria-hidden="true"></div>
<?php endif; ?>

<header id="fn-header" class="fn-header" role="banner">
	<div class="fn-container fn-header-inner">
		<div class="fn-brand">
			<?php if ( has_custom_logo() ) : ?>
				<div class="fn-logo-wrap"><?php the_custom_logo(); ?></div>
			<?php endif; ?>

			<div class="fn-brand-text">
				<?php if ( $fast_news_is_home_h1 ) : ?>
					<h1 class="fn-site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</h1>
				<?php else : ?>
					<p class="fn-site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
				<?php endif; ?>

				<?php if ( '' !== $fast_news_desc || is_customize_preview() ) : ?>
					<p class="fn-site-tagline"><?php echo esc_html( $fast_news_desc ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<nav id="fn-primary-nav" class="fn-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'fast-news' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'fn-nav-list',
					'container'      => false,
					'depth'          => 3,
					'fallback_cb'    => 'fast_news_fallback_nav',
				)
			);
			?>
		</nav>

		<div class="fn-header-actions">
			<?php if ( ! empty( $fast_news_opts['cta_label'] ) && ! empty( $fast_news_opts['cta_url'] ) ) : ?>
				<a class="fn-btn fn-btn-primary fn-header-cta" href="<?php echo esc_url( $fast_news_opts['cta_url'] ); ?>">
					<?php echo esc_html( $fast_news_opts['cta_label'] ); ?>
				</a>
			<?php endif; ?>

			<button
				type="button"
				id="fn-search-toggle"
				class="fn-icon-btn"
				aria-label="<?php esc_attr_e( 'Toggle search', 'fast-news' ); ?>"
				aria-expanded="false"
				aria-controls="fn-search-popover"
			>
				<?php echo wp_kses( fast_news_icon_svg( 'search' ), $fast_news_svg ); ?>
			</button>

			<button
				type="button"
				id="fn-menu-toggle"
				class="fn-icon-btn fn-menu-toggle"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'fast-news' ); ?>"
				aria-expanded="false"
				aria-controls="fn-primary-nav"
			>
				<?php echo wp_kses( fast_news_icon_svg( 'menu' ), $fast_news_svg ); ?>
			</button>
		</div>
	</div>

	<div id="fn-search-popover" class="fn-search-popover" hidden>
		<div class="fn-container fn-search-popover-inner">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<?php if ( has_header_image() ) : ?>
	<div class="fn-custom-header-banner">
		<div class="fn-container">
			<div class="fn-header-image-frame">
				<?php the_header_image_tag(); ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<div class="fn-site-shell">
