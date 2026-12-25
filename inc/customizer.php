<?php
/**
 * Theme Customizer controls (Appearance -> Customize -> Fast News Options) and dynamic CSS tokens.
 *
 * Implements all presentational theme options natively via WP_Customize_Manager
 * and get_theme_mod() in full compliance with WordPress.org Theme Directory standards.
 *
 * @package Fast_News
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the built-in 1-click editorial design presets.
 *
 * All default foreground/background color pairs meet or exceed WCAG AA (4.5:1) contrast.
 *
 * @return array<string, array<string, mixed>>
 */
function fast_news_get_presets() {
	return array(
		'editorial-newsprint' => array(
			'label'          => __( 'Editorial Newsprint (Default)', 'fast-news' ),
			'description'    => __( 'Warm newsprint canvas, hairline rules, sharp 4px geometry, and editorial crimson accents.', 'fast-news' ),
			'canvas_bg'      => '#f9f8f5',
			'surface_bg'     => '#ffffff',
			'surface_subtle' => '#f1eee8',
			'accent'         => '#b91c1c',
			'accent_hover'   => '#991b1b',
			'heading'        => '#161615',
			'body'           => '#2e2d2b',
			'muted'          => '#66625b',
			'glass_opacity'  => 100,
			'glass_blur'     => 0,
			'box_radius'     => 4,
			'borderless'     => 0,
			'ambient_glow'   => 0,
			'is_dark'        => 0,
		),
		'navy-dispatch'       => array(
			'label'          => __( 'Business Navy', 'fast-news' ),
			'description'    => __( 'Crisp pure-white canvas with refined deep-navy accents for business and policy reporting.', 'fast-news' ),
			'canvas_bg'      => '#ffffff',
			'surface_bg'     => '#ffffff',
			'surface_subtle' => '#f3f5f8',
			'accent'         => '#1d3557',
			'accent_hover'   => '#14263f',
			'heading'        => '#161615',
			'body'           => '#2e2d2b',
			'muted'          => '#59606b',
			'glass_opacity'  => 100,
			'glass_blur'     => 0,
			'box_radius'     => 4,
			'borderless'     => 0,
			'ambient_glow'   => 0,
			'is_dark'        => 0,
		),
		'liquid-glass'        => array(
			'label'          => __( 'White Liquid Glass', 'fast-news' ),
			'description'    => __( 'Translucent frosted white surfaces with radial light wash and soft specular depth.', 'fast-news' ),
			'canvas_bg'      => '#f5f8fc',
			'surface_bg'     => '#ffffff',
			'surface_subtle' => '#eef3f8',
			'accent'         => '#1d3557',
			'accent_hover'   => '#14263f',
			'heading'        => '#161615',
			'body'           => '#2e2d2b',
			'muted'          => '#59606b',
			'glass_opacity'  => 22,
			'glass_blur'     => 24,
			'box_radius'     => 12,
			'borderless'     => 1,
			'ambient_glow'   => 1,
			'is_dark'        => 0,
		),
		'dark-edition'        => array(
			'label'          => __( 'Dark Charcoal', 'fast-news' ),
			'description'    => __( 'Warm charcoal newsprint with ivory typography and high-contrast editorial crimson.', 'fast-news' ),
			'canvas_bg'      => '#141413',
			'surface_bg'     => '#1e1d1b',
			'surface_subtle' => '#262522',
			'accent'         => '#ef6b6b',
			'accent_hover'   => '#f58d8d',
			'heading'        => '#f4f2ec',
			'body'           => '#d6d2c9',
			'muted'          => '#a39e93',
			'glass_opacity'  => 100,
			'glass_blur'     => 0,
			'box_radius'     => 4,
			'borderless'     => 0,
			'ambient_glow'   => 0,
			'is_dark'        => 1,
		),
	);
}

/**
 * Return default Customizer values for Fast News.
 *
 * @return array<string, mixed>
 */
function fast_news_get_defaults() {
	$presets = fast_news_get_presets();
	$base    = $presets['editorial-newsprint'];

	return array(
		'preset'               => 'editorial-newsprint',
		'sidebar_position'     => 'right',
		'borderless'           => $base['borderless'],
		'ambient_glow'         => $base['ambient_glow'],
		'box_radius'           => $base['box_radius'],
		'glass_opacity'        => $base['glass_opacity'],
		'glass_blur'           => $base['glass_blur'],
		'canvas_bg'            => $base['canvas_bg'],
		'surface_bg'           => $base['surface_bg'],
		'accent'               => $base['accent'],
		'accent_hover'         => $base['accent_hover'],
		'heading'              => $base['heading'],
		'body'                 => $base['body'],
		'muted'                => $base['muted'],
		'show_featured_slider' => 1,
		'show_breadcrumbs'     => 1,
		'show_more_stories'    => 1,
		'show_author_box'      => 1,
		'show_contact_widget'  => 1,
		'show_footer_credit'   => 1,
		'author_bio_avatar_id' => 0,
		'cta_label'            => '',
		'cta_url'              => '',
		'footer_tagline'       => '',
		'contact_email'        => '',
		'contact_phone'        => '',
		'contact_whatsapp'     => '',
		'contact_address'      => '',
		'contact_page_url'     => '',
		'contact_btn_label'    => '',
		'social_style'         => 'outline',
		'social_instagram'     => '',
		'social_x'             => '',
		'social_youtube'       => '',
		'social_tiktok'        => '',
		'social_facebook'      => '',
		'social_linkedin'      => '',
		'social_telegram'      => '',
		'social_github'        => '',
	);
}

/**
 * Retrieve all Fast News Customizer options merged with defaults.
 *
 * @return array<string, mixed>
 */
function fast_news_get_options() {
	$defaults = fast_news_get_defaults();
	$opts     = array();

	foreach ( $defaults as $key => $default_value ) {
		$opts[ $key ] = get_theme_mod( 'fast_news_' . $key, $default_value );
	}

	return $opts;
}

/**
 * Convert a 6-digit hex color to an "r, g, b" triplet.
 *
 * @param string $hex Hex color string.
 * @return string
 */
function fast_news_hex_to_rgb_triplet( $hex ) {
	$clean = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $clean ) ) {
		$clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
	}
	if ( 6 !== strlen( $clean ) || ! ctype_xdigit( $clean ) ) {
		return '255, 255, 255';
	}
	$r = hexdec( substr( $clean, 0, 2 ) );
	$g = hexdec( substr( $clean, 2, 2 ) );
	$b = hexdec( substr( $clean, 4, 2 ) );
	return $r . ', ' . $g . ', ' . $b;
}

/**
 * Compute relative WCAG luminance (0.0 to 1.0) of a hex color.
 *
 * @param string $hex Hex color string.
 * @return float
 */
function fast_news_hex_luminance( $hex ) {
	$clean = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $clean ) ) {
		$clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
	}
	if ( 6 !== strlen( $clean ) || ! ctype_xdigit( $clean ) ) {
		return 1.0;
	}
	$channels = array(
		hexdec( substr( $clean, 0, 2 ) ) / 255,
		hexdec( substr( $clean, 2, 2 ) ) / 255,
		hexdec( substr( $clean, 4, 2 ) ) / 255,
	);
	foreach ( $channels as $index => $val ) {
		$channels[ $index ] = ( $val <= 0.03928 ) ? ( $val / 12.92 ) : pow( ( $val + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Determine whether the active canvas is dark.
 *
 * @param array<string, mixed>|null $opts Optional pre-fetched options.
 * @return bool
 */
function fast_news_is_dark_canvas( $opts = null ) {
	if ( null === $opts ) {
		$opts = fast_news_get_options();
	}
	$bg_mod = get_background_color();
	$canvas = $bg_mod ? '#' . ltrim( $bg_mod, '#' ) : $opts['canvas_bg'];
	return fast_news_hex_luminance( $canvas ) < 0.2;
}

/**
 * Sanitize checkbox Customizer setting.
 *
 * @param mixed $checked Raw checkbox value.
 * @return int
 */
function fast_news_sanitize_checkbox( $checked ) {
	return ( ! empty( $checked ) ) ? 1 : 0;
}

/**
 * Sanitize preset choice.
 *
 * @param mixed $value Raw preset slug.
 * @return string
 */
function fast_news_sanitize_preset( $value ) {
	$presets = array_keys( fast_news_get_presets() );
	$clean   = sanitize_key( (string) $value );
	return in_array( $clean, $presets, true ) ? $clean : 'editorial-newsprint';
}

/**
 * Sanitize sidebar position choice.
 *
 * @param mixed $value Raw position value.
 * @return string
 */
function fast_news_sanitize_sidebar( $value ) {
	$allowed = array( 'right', 'left', 'none' );
	$clean   = sanitize_key( (string) $value );
	return in_array( $clean, $allowed, true ) ? $clean : 'right';
}

/**
 * Sanitize social icon visual style.
 *
 * @param mixed $value Raw style value.
 * @return string
 */
function fast_news_sanitize_social_style( $value ) {
	$allowed = array( 'outline', 'orb', 'pill' );
	$clean   = sanitize_key( (string) $value );
	return in_array( $clean, $allowed, true ) ? $clean : 'outline';
}

/**
 * Sanitize corner radius range (0 to 24px).
 *
 * @param mixed $value Raw numeric value.
 * @return int
 */
function fast_news_sanitize_radius( $value ) {
	return max( 0, min( 24, (int) $value ) );
}

/**
 * Sanitize surface opacity range (5 to 100%).
 *
 * @param mixed $value Raw numeric value.
 * @return int
 */
function fast_news_sanitize_opacity( $value ) {
	return max( 5, min( 100, (int) $value ) );
}

/**
 * Sanitize backdrop blur range (0 to 32px).
 *
 * @param mixed $value Raw numeric value.
 * @return int
 */
function fast_news_sanitize_blur( $value ) {
	return max( 0, min( 32, (int) $value ) );
}

/**
 * Sanitize a destination URL or safe same-page #anchor.
 *
 * @param mixed $value Raw URL or #anchor.
 * @return string
 */
function fast_news_sanitize_url_or_anchor( $value ) {
	$raw = trim( (string) $value );
	if ( '' === $raw ) {
		return '';
	}
	if ( 0 === strpos( $raw, '#' ) ) {
		$anchor = preg_replace( '/[^a-zA-Z0-9_-]/', '', substr( $raw, 1 ) );
		return $anchor ? '#' . $anchor : '';
	}
	return esc_url_raw( $raw );
}

/**
 * Register all Fast News Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer instance.
 */
function fast_news_customize_register( $wp_customize ) {
	$defaults = fast_news_get_defaults();
	$presets  = fast_news_get_presets();

	$wp_customize->add_panel(
		'fast_news_options',
		array(
			'title'       => __( 'Fast News Options', 'fast-news' ),
			'description' => __( 'Configure design presets, sidebar placement, editorial colors, header/footer elements, and contact channels.', 'fast-news' ),
			'priority'    => 30,
		)
	);

	/* ---------------------------------------------------------------------
	 * Section 1: Design Presets & Layout
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'fast_news_preset_section',
		array(
			'title'       => __( 'Design Presets & Layout', 'fast-news' ),
			'description' => __( 'Choosing a preset updates surface opacity, blur, radius, border mode, and color tokens automatically.', 'fast-news' ),
			'panel'       => 'fast_news_options',
			'priority'    => 10,
		)
	);

	$preset_choices = array();
	foreach ( $presets as $slug => $preset ) {
		$preset_choices[ $slug ] = $preset['label'];
	}

	$wp_customize->add_setting(
		'fast_news_preset',
		array(
			'default'           => $defaults['preset'],
			'sanitize_callback' => 'fast_news_sanitize_preset',
		)
	);
	$wp_customize->add_control(
		'fast_news_preset',
		array(
			'label'   => __( 'Design Preset', 'fast-news' ),
			'section' => 'fast_news_preset_section',
			'type'    => 'select',
			'choices' => $preset_choices,
		)
	);

	$wp_customize->add_setting(
		'fast_news_sidebar_position',
		array(
			'default'           => $defaults['sidebar_position'],
			'sanitize_callback' => 'fast_news_sanitize_sidebar',
		)
	);
	$wp_customize->add_control(
		'fast_news_sidebar_position',
		array(
			'label'   => __( 'Sidebar Position', 'fast-news' ),
			'section' => 'fast_news_preset_section',
			'type'    => 'select',
			'choices' => array(
				'right' => __( 'Right Sidebar (Default)', 'fast-news' ),
				'left'  => __( 'Left Sidebar', 'fast-news' ),
				'none'  => __( 'No Sidebar (Centered Single Column)', 'fast-news' ),
			),
		)
	);

	$wp_customize->add_setting(
		'fast_news_borderless',
		array(
			'default'           => $defaults['borderless'],
			'sanitize_callback' => 'fast_news_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'fast_news_borderless',
		array(
			'label'   => __( 'Enable Non-Border surface mode', 'fast-news' ),
			'section' => 'fast_news_preset_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'fast_news_ambient_glow',
		array(
			'default'           => $defaults['ambient_glow'],
			'sanitize_callback' => 'fast_news_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'fast_news_ambient_glow',
		array(
			'label'   => __( 'Enable ambient radial light wash (for Glass preset)', 'fast-news' ),
			'section' => 'fast_news_preset_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'fast_news_box_radius',
		array(
			'default'           => $defaults['box_radius'],
			'sanitize_callback' => 'fast_news_sanitize_radius',
		)
	);
	$wp_customize->add_control(
		'fast_news_box_radius',
		array(
			'label'       => __( 'Corner Radius (px)', 'fast-news' ),
			'section'     => 'fast_news_preset_section',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 24,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'fast_news_glass_opacity',
		array(
			'default'           => $defaults['glass_opacity'],
			'sanitize_callback' => 'fast_news_sanitize_opacity',
		)
	);
	$wp_customize->add_control(
		'fast_news_glass_opacity',
		array(
			'label'       => __( 'Surface Opacity (%)', 'fast-news' ),
			'section'     => 'fast_news_preset_section',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 5,
				'max'  => 100,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'fast_news_glass_blur',
		array(
			'default'           => $defaults['glass_blur'],
			'sanitize_callback' => 'fast_news_sanitize_blur',
		)
	);
	$wp_customize->add_control(
		'fast_news_glass_blur',
		array(
			'label'       => __( 'Backdrop Blur (px)', 'fast-news' ),
			'section'     => 'fast_news_preset_section',
			'type'        => 'range',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 32,
				'step' => 1,
			),
		)
	);

	/* ---------------------------------------------------------------------
	 * Section 2: Color Tokens (WCAG AA)
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'fast_news_colors_section',
		array(
			'title'    => __( 'Editorial Color Tokens', 'fast-news' ),
			'panel'    => 'fast_news_options',
			'priority' => 20,
		)
	);

	$color_fields = array(
		'canvas_bg'    => __( 'Canvas Background', 'fast-news' ),
		'surface_bg'   => __( 'Surface / Card Background', 'fast-news' ),
		'accent'       => __( 'Accent Color', 'fast-news' ),
		'accent_hover' => __( 'Accent Hover Color', 'fast-news' ),
		'heading'      => __( 'Heading Ink', 'fast-news' ),
		'body'         => __( 'Body Text Ink', 'fast-news' ),
		'muted'        => __( 'Muted Metadata Ink', 'fast-news' ),
	);

	foreach ( $color_fields as $key => $label ) {
		$setting_id = 'fast_news_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'   => $label,
					'section' => 'fast_news_colors_section',
				)
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Section 3: Editorial Elements & Footer
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'fast_news_editorial_section',
		array(
			'title'    => __( 'Editorial Elements & Footer', 'fast-news' ),
			'panel'    => 'fast_news_options',
			'priority' => 30,
		)
	);

	$toggles = array(
		'show_featured_slider' => __( 'Display Featured Articles slideshow on the homepage', 'fast-news' ),
		'show_breadcrumbs'     => __( 'Display breadcrumb navigation on interior pages', 'fast-news' ),
		'show_author_box'      => __( 'Display author biography card below single articles', 'fast-news' ),
		'show_more_stories'    => __( 'Display "More Stories" section above the footer on single posts', 'fast-news' ),
		'show_footer_credit'   => __( 'Show footer theme credit', 'fast-news' ),
	);

	foreach ( $toggles as $key => $label ) {
		$setting_id = 'fast_news_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'fast_news_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'fast_news_editorial_section',
				'type'    => 'checkbox',
			)
		);
	}

	$wp_customize->add_setting(
		'fast_news_cta_label',
		array(
			'default'           => $defaults['cta_label'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'fast_news_cta_label',
		array(
			'label'       => __( 'Header Action Button Label', 'fast-news' ),
			'description' => __( 'Leave empty to hide the button.', 'fast-news' ),
			'section'     => 'fast_news_editorial_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'fast_news_cta_url',
		array(
			'default'           => $defaults['cta_url'],
			'sanitize_callback' => 'fast_news_sanitize_url_or_anchor',
		)
	);
	$wp_customize->add_control(
		'fast_news_cta_url',
		array(
			'label'   => __( 'Header Action Button URL (or #anchor)', 'fast-news' ),
			'section' => 'fast_news_editorial_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'fast_news_footer_tagline',
		array(
			'default'           => $defaults['footer_tagline'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'fast_news_footer_tagline',
		array(
			'label'   => __( 'Footer Publication Note', 'fast-news' ),
			'section' => 'fast_news_editorial_section',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'fast_news_author_bio_avatar_id',
		array(
			'default'           => $defaults['author_bio_avatar_id'],
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'fast_news_author_bio_avatar_id',
			array(
				'label'     => __( 'Fallback Author Avatar', 'fast-news' ),
				'section'   => 'fast_news_editorial_section',
				'mime_type' => 'image',
			)
		)
	);

	/* ---------------------------------------------------------------------
	 * Section 4: Contact & Social Links
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'fast_news_contact_social_section',
		array(
			'title'       => __( 'Contact & Social Links', 'fast-news' ),
			'description' => __( 'Add optional newsroom contact channels and social URLs. Assigning a native Social Links Menu overrides direct profile URLs.', 'fast-news' ),
			'panel'       => 'fast_news_options',
			'priority'    => 40,
		)
	);

	$wp_customize->add_setting(
		'fast_news_show_contact_widget',
		array(
			'default'           => $defaults['show_contact_widget'],
			'sanitize_callback' => 'fast_news_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'fast_news_show_contact_widget',
		array(
			'label'   => __( 'Show Contact & Follow card in the sidebar when configured', 'fast-news' ),
			'section' => 'fast_news_contact_social_section',
			'type'    => 'checkbox',
		)
	);

	$contact_fields = array(
		'contact_email'     => array( __( 'Contact Email', 'fast-news' ), 'email', 'sanitize_email' ),
		'contact_phone'     => array( __( 'Phone Number', 'fast-news' ), 'text', 'sanitize_text_field' ),
		'contact_whatsapp'  => array( __( 'WhatsApp Number or URL', 'fast-news' ), 'text', 'sanitize_text_field' ),
		'contact_address'   => array( __( 'Newsroom Location / Address', 'fast-news' ), 'text', 'sanitize_text_field' ),
		'contact_btn_label' => array( __( 'Contact Button Label', 'fast-news' ), 'text', 'sanitize_text_field' ),
		'contact_page_url'  => array( __( 'Contact Page URL (or #anchor)', 'fast-news' ), 'text', 'fast_news_sanitize_url_or_anchor' ),
	);

	foreach ( $contact_fields as $key => $meta ) {
		$setting_id = 'fast_news_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $meta[2],
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $meta[0],
				'section' => 'fast_news_contact_social_section',
				'type'    => $meta[1],
			)
		);
	}

	$wp_customize->add_setting(
		'fast_news_social_style',
		array(
			'default'           => $defaults['social_style'],
			'sanitize_callback' => 'fast_news_sanitize_social_style',
		)
	);
	$wp_customize->add_control(
		'fast_news_social_style',
		array(
			'label'   => __( 'Social Icon Style', 'fast-news' ),
			'section' => 'fast_news_contact_social_section',
			'type'    => 'select',
			'choices' => array(
				'outline' => __( 'Rounded Squares (Default)', 'fast-news' ),
				'orb'     => __( 'Circular Orbs', 'fast-news' ),
				'pill'    => __( 'Icon + Label Pills', 'fast-news' ),
			),
		)
	);

	$social_fields = array(
		'social_instagram' => __( 'Instagram URL', 'fast-news' ),
		'social_x'         => __( 'X (Twitter) URL', 'fast-news' ),
		'social_youtube'   => __( 'YouTube URL', 'fast-news' ),
		'social_tiktok'    => __( 'TikTok URL', 'fast-news' ),
		'social_facebook'  => __( 'Facebook URL', 'fast-news' ),
		'social_linkedin'  => __( 'LinkedIn URL', 'fast-news' ),
		'social_telegram'  => __( 'Telegram URL', 'fast-news' ),
		'social_github'    => __( 'GitHub URL', 'fast-news' ),
	);

	foreach ( $social_fields as $key => $label ) {
		$setting_id = 'fast_news_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'fast_news_contact_social_section',
				'type'    => 'url',
			)
		);
	}
}
add_action( 'customize_register', 'fast_news_customize_register' );

/**
 * Enqueue lightweight Customizer controls script for 1-click preset syncing.
 */
function fast_news_enqueue_customize_controls() {
	wp_enqueue_script(
		'fast-news-customize-controls',
		get_template_directory_uri() . '/assets/js/customize-controls.js',
		array( 'customize-controls' ),
		FAST_NEWS_VERSION,
		true
	);

	wp_localize_script(
		'fast-news-customize-controls',
		'fastNewsPresets',
		fast_news_get_presets()
	);
}
add_action( 'customize_controls_enqueue_scripts', 'fast_news_enqueue_customize_controls' );

/**
 * Build the self-hosted @font-face declarations and :root CSS custom property sheet.
 *
 * Output via wp_add_inline_style( 'fast-news-theme', fast_news_build_dynamic_css() ).
 *
 * @return string
 */
function fast_news_build_dynamic_css() {
	$opts         = fast_news_get_options();
	$defaults     = fast_news_get_defaults();
	$presets      = fast_news_get_presets();
	$preset_key   = isset( $presets[ $opts['preset'] ] ) ? $opts['preset'] : 'editorial-newsprint';
	$preset_meta  = $presets[ $preset_key ];
	$font_dir_uri = get_template_directory_uri() . '/assets/fonts';

	$canvas_bg    = sanitize_hex_color( $opts['canvas_bg'] ) ? sanitize_hex_color( $opts['canvas_bg'] ) : $defaults['canvas_bg'];
	$surface_bg   = sanitize_hex_color( $opts['surface_bg'] ) ? sanitize_hex_color( $opts['surface_bg'] ) : $defaults['surface_bg'];
	$accent       = sanitize_hex_color( $opts['accent'] ) ? sanitize_hex_color( $opts['accent'] ) : $defaults['accent'];
	$accent_hover = sanitize_hex_color( $opts['accent_hover'] ) ? sanitize_hex_color( $opts['accent_hover'] ) : $defaults['accent_hover'];
	$heading      = sanitize_hex_color( $opts['heading'] ) ? sanitize_hex_color( $opts['heading'] ) : $defaults['heading'];
	$body         = sanitize_hex_color( $opts['body'] ) ? sanitize_hex_color( $opts['body'] ) : $defaults['body'];
	$muted        = sanitize_hex_color( $opts['muted'] ) ? sanitize_hex_color( $opts['muted'] ) : $defaults['muted'];

	// Respect core WordPress Custom Background color when explicitly set.
	$wp_bg = get_background_color();
	if ( $wp_bg ) {
		$sanitized_wp_bg = sanitize_hex_color( '#' . ltrim( $wp_bg, '#' ) );
		if ( $sanitized_wp_bg ) {
			$canvas_bg = $sanitized_wp_bg;
		}
	}

	$surface_rgb    = fast_news_hex_to_rgb_triplet( $surface_bg );
	$accent_rgb     = fast_news_hex_to_rgb_triplet( $accent );
	$is_dark        = fast_news_hex_luminance( $canvas_bg ) < 0.2;
	$is_glass       = ( 'liquid-glass' === $preset_key || (int) $opts['glass_blur'] > 0 || (int) $opts['glass_opacity'] < 100 );
	$alpha          = max( 0.05, min( 1.0, ( (int) $opts['glass_opacity'] ) / 100 ) );
	$alpha_strong   = min( 1.0, $alpha + ( $is_dark ? 0.30 : 0.16 ) );
	$alpha_subtle   = max( 0.08, $alpha * 0.65 );
	$accent_ink     = ( fast_news_hex_luminance( $accent ) > 0.25 ) ? '#141413' : '#ffffff';
	$surface_subtle = isset( $preset_meta['surface_subtle'] ) ? $preset_meta['surface_subtle'] : ( $is_dark ? '#262522' : '#f1eee8' );

	if ( $is_dark ) {
		$border_color  = 'rgba(244, 242, 236, 0.14)';
		$border_strong = 'rgba(244, 242, 236, 0.34)';
		$input_bg      = '#1e1d1b';
		$code_bg       = 'rgba(244, 242, 236, 0.09)';
		$shadow        = $is_glass ? '0 16px 38px -14px rgba(0, 0, 0, 0.60), inset 0 1px 0 rgba(255, 255, 255, 0.08)' : 'none';
	} elseif ( $is_glass ) {
		$border_color  = 'rgba(255, 255, 255, 0.72)';
		$border_strong = 'rgba(22, 22, 21, 0.16)';
		$input_bg      = 'rgba(255, 255, 255, 0.56)';
		$code_bg       = 'rgba(22, 22, 21, 0.055)';
		$shadow        = '0 14px 36px -14px rgba(22, 22, 21, 0.12), 0 2px 8px -2px rgba(22, 22, 21, 0.05), inset 0 1.5px 0 rgba(255, 255, 255, 0.96), inset 1px 0 0 rgba(255, 255, 255, 0.68), inset 0 -1px 0 rgba(148, 163, 184, 0.20)';
	} else {
		$border_color  = '#e3dfd6';
		$border_strong = '#161615';
		$input_bg      = $surface_subtle;
		$code_bg       = $surface_subtle;
		$shadow        = 'none';
	}

	$radius      = fast_news_sanitize_radius( $opts['box_radius'] );
	$radius_chip = ( $radius <= 4 ) ? min( 2, $radius ) : max( 2, $radius - 4 );
	$blur        = fast_news_sanitize_blur( $opts['glass_blur'] );

	$css  = "@font-face{font-family:'Newsreader';src:url('" . esc_url_raw( $font_dir_uri . '/newsreader-variable-latin.woff2' ) . "') format('woff2');font-weight:200 800;font-style:normal;font-display:optional;}";
	$css .= "@font-face{font-family:'IBM Plex Sans';src:url('" . esc_url_raw( $font_dir_uri . '/ibm-plex-sans-variable-latin.woff2' ) . "') format('woff2');font-weight:100 700;font-style:normal;font-display:optional;}";
	$css .= "@font-face{font-family:'IBM Plex Mono';src:url('" . esc_url_raw( $font_dir_uri . '/ibm-plex-mono-500-latin.woff2' ) . "') format('woff2');font-weight:500;font-style:normal;font-display:optional;}";
	$css .= "@font-face{font-family:'IBM Plex Mono';src:url('" . esc_url_raw( $font_dir_uri . '/ibm-plex-mono-600-latin.woff2' ) . "') format('woff2');font-weight:600;font-style:normal;font-display:optional;}";
	$css .= ':root{';
	$css .= '--fn-canvas:' . $canvas_bg . ';';
	$css .= '--fn-surface-hex:' . $surface_bg . ';';
	$css .= '--fn-surface-subtle:' . $surface_subtle . ';';
	$css .= '--fn-surface-rgb:' . $surface_rgb . ';';
	$css .= '--fn-accent:' . $accent . ';';
	$css .= '--fn-accent-rgb:' . $accent_rgb . ';';
	$css .= '--fn-accent-hover:' . $accent_hover . ';';
	$css .= '--fn-accent-ink:' . $accent_ink . ';';
	$css .= '--fn-heading:' . $heading . ';';
	$css .= '--fn-body:' . $body . ';';
	$css .= '--fn-muted:' . $muted . ';';
	$css .= '--fn-glass-alpha:' . number_format( $alpha, 2, '.', '' ) . ';';
	$css .= '--fn-glass-alpha-strong:' . number_format( $alpha_strong, 2, '.', '' ) . ';';
	$css .= '--fn-glass-alpha-subtle:' . number_format( $alpha_subtle, 2, '.', '' ) . ';';
	$css .= '--fn-glass-blur:' . $blur . 'px;';
	$css .= '--fn-radius:' . $radius . 'px;';
	$css .= '--fn-radius-sm:' . $radius_chip . 'px;';
	$css .= '--fn-border:' . $border_color . ';';
	$css .= '--fn-border-strong:' . $border_strong . ';';
	$css .= '--fn-input-bg:' . $input_bg . ';';
	$css .= '--fn-code-bg:' . $code_bg . ';';
	$css .= '--fn-shadow:' . $shadow . ';';
	$css .= '}';

	return $css;
}
