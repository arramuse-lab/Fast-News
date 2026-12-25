<?php
/**
 * Fast News theme bootstrap.
 *
 * Keeps functions.php thin by delegating modular theme functionality to inc/.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'FAST_NEWS_VERSION' ) ) {
	define( 'FAST_NEWS_VERSION', '1.0.0' );
}

require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/block-styles-patterns.php';
