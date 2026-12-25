<?php
/**
 * Theme footer template with Contact column, Social Media Icons, and standard theme credit.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

$fast_news_opts        = fast_news_get_options();
$fast_news_tagline     = ! empty( $fast_news_opts['footer_tagline'] ) ? $fast_news_opts['footer_tagline'] : get_bloginfo( 'description' );
$fast_news_has_contact = fast_news_has_contact_info();
$fast_news_socials     = fast_news_get_social_links();
?>
</div><!-- .fn-site-shell -->

<footer id="fn-footer" class="fn-footer" role="contentinfo">
	<div class="fn-container fn-footer-inner">
		<div class="fn-footer-top<?php echo $fast_news_has_contact ? ' fn-footer-has-contact' : ''; ?>">
			<div class="fn-footer-brand">
				<div class="fn-footer-brand-row">
					<?php if ( has_custom_logo() ) : ?>
						<div class="fn-footer-logo"><?php the_custom_logo(); ?></div>
					<?php endif; ?>
					<p class="fn-footer-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					</p>
				</div>
				<?php if ( '' !== $fast_news_tagline ) : ?>
					<p class="fn-footer-tagline"><?php echo esc_html( $fast_news_tagline ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( $fast_news_has_contact ) : ?>
				<div id="contact" class="fn-footer-contact">
					<h2 class="fn-footer-heading"><?php esc_html_e( 'Contact', 'fast-news' ); ?></h2>
					<?php fast_news_render_contact_details( true ); ?>
				</div>
			<?php endif; ?>

			<div class="fn-footer-menus">
				<?php if ( ! empty( $fast_news_socials ) ) : ?>
					<h2 class="fn-footer-heading"><?php esc_html_e( 'Follow Us', 'fast-news' ); ?></h2>
					<?php fast_news_render_social_menu(); ?>
				<?php endif; ?>

				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<nav class="fn-footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'fast-news' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'menu_class'     => 'fn-footer-nav-list',
								'container'      => false,
								'depth'          => 1,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			</div>
		</div>

		<div class="fn-footer-bottom">
			<p class="fn-copyright">
				<?php
				printf(
					/* translators: 1: current year, 2: site name */
					esc_html__( '© %1$s %2$s.', 'fast-news' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
			<?php if ( ! empty( $fast_news_opts['show_footer_credit'] ) ) : ?>
				<p class="fn-credit">
					<?php
					echo wp_kses(
						sprintf(
							/* translators: %s: Theme author link. */
							__( 'WordPress Theme by %s', 'fast-news' ),
							'<a href="' . esc_url( 'https://www.digitaluna.co.id/' ) . '">' . esc_html( 'Komara' ) . '</a>'
						),
						array(
							'a' => array(
								'href' => array(),
							),
						)
					);
					?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
