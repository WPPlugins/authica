<?php
// login-form-vars.php

if ( ! defined( 'ABSPATH' ) ) exit;

// Google Fonts URL (shared with main plugin helper)
$authica_google_fonts_url = '';
if ( get_theme_mod( 'authica_enable_google_fonts', false ) ) {
    if ( function_exists( 'authica_get_google_fonts_url_from_settings' ) ) {
        $authica_google_fonts_url = authica_get_google_fonts_url_from_settings();
    }
}

// Site Info
$authica_custom_title = get_theme_mod( 'authica_page_title', 'Login' );
$authica_include_site = get_theme_mod( 'authica_title_include_site_name', false );
$authica_site_name    = get_bloginfo( 'name' );
$authica_full_title   = $authica_include_site ? "{$authica_custom_title} – {$authica_site_name}" : $authica_custom_title;

// Favicon
$authica_favicon_global = get_theme_mod( 'authica_favicon_global', false );
$authica_favicon_id     = get_theme_mod( 'authica_site_icon' );
$authica_favicon_url    = '';
if ( $authica_favicon_id ) {
	$authica_favicon_url = wp_get_attachment_url( $authica_favicon_id );
} elseif ( function_exists( 'get_site_icon_url' ) ) {
	$authica_favicon_url = get_site_icon_url();
}
if ( $authica_favicon_url && strpos( $authica_favicon_url, 'http://' ) === 0 ) {
	$authica_favicon_url = preg_replace( '/^http:/i', 'https:', $authica_favicon_url );
}

// Initial load
$authica_initial = 'login';
$authica_nonce   = isset( $_GET['_authica'] ) ? sanitize_text_field( wp_unslash( $_GET['_authica'] ) ) : '';
if ( isset( $_GET['authica-initial'] ) && $authica_nonce && wp_verify_nonce( $authica_nonce, 'authica-initial' ) ) {
	$authica_val = sanitize_text_field( wp_unslash( $_GET['authica-initial'] ) );
	if ( in_array( $authica_val, array( 'login', 'register', 'reset' ), true ) ) {
		$authica_initial = $authica_val;
	}
}

// Read-only redirect hint.
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- reading GET to populate a hidden field
$authica_redir_raw  = filter_input( INPUT_GET, 'redirect_to', FILTER_UNSAFE_RAW, FILTER_NULL_ON_FAILURE );
$authica_redir_raw  = is_string( $authica_redir_raw ) ? wp_unslash( $authica_redir_raw ) : '';
$authica_redir_safe = wp_validate_redirect( esc_url_raw( $authica_redir_raw ), '' ); // same-origin by default

// Background
$authica_enable_bg_image       = get_theme_mod( 'authica_enable_bg_image', false );
$authica_bg_image_url          = function_exists( 'authica_force_https_url' ) ? authica_force_https_url( get_theme_mod( 'authica_bg_image' ) ) : get_theme_mod( 'authica_bg_image' );
$authica_overlay_hex           = get_theme_mod( 'authica_bg_overlay_color', '#ffffff' );
$authica_overlay_opacity       = floatval( get_theme_mod( 'authica_bg_overlay_opacity', 0.2 ) );
$authica_bg_overlay_color      = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_overlay_hex, $authica_overlay_opacity ) : $authica_overlay_hex;
$authica_bg_color              = get_theme_mod( 'authica_bg_color', '#ffffff' );
$authica_css_background_style   = get_theme_mod( 'authica_css_background_style', 'authica-default' );
$authica_custom_css_background  = get_theme_mod( 'authica_custom_css_background', '' );
$authica_css_background_opacity = absint( get_theme_mod( 'authica_css_background_opacity', 100 ) );
$authica_css_background_opacity = max( 1, min( 100, $authica_css_background_opacity ) );
$authica_css_background_alpha   = $authica_css_background_opacity / 100;
$authica_css_background         = '';

if ( function_exists( 'authica_get_css_background_value' ) ) {
	$authica_css_background = authica_get_css_background_value( $authica_css_background_style, $authica_custom_css_background );
}

if ( $authica_enable_bg_image && $authica_bg_image_url ) {
	$authica_bg_repeat   = get_theme_mod( 'authica_bg_repeat', 'no-repeat' );
	$authica_bg_position = get_theme_mod( 'authica_bg_position', 'center' );
	$authica_bg_size     = get_theme_mod( 'authica_bg_size', 'cover' );
	$authica_body_style  = sprintf(
		"background-color: %s; background-image: url('%s'); background-size: %s; background-position: %s; background-repeat: %s;",
		esc_attr( $authica_bg_color ),
		esc_url( $authica_bg_image_url ),
		esc_attr( $authica_bg_size ),
		esc_attr( $authica_bg_position ),
		esc_attr( $authica_bg_repeat )
	);
} else {
	$authica_body_style = 'background-color: ' . esc_attr( $authica_bg_color ) . '; background-image: none;';
}

$authica_css_background_layer_style = $authica_css_background
	? 'background: ' . esc_attr( $authica_css_background ) . '; opacity: ' . esc_attr( $authica_css_background_alpha ) . '; display: block;'
	: 'display: none;';

// Overlay/background CSS
$authica_overlay_style    = get_theme_mod( 'authica_overlay_style', 'fade-bottom' );
$authica_rgba             = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_overlay_hex, $authica_overlay_opacity ) : $authica_overlay_hex;
$authica_rgba_transparent = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_overlay_hex, 0 ) : $authica_overlay_hex;

switch ( $authica_overlay_style ) {
	case 'solid':
		$authica_overlay_css = "background-color: $authica_rgba;";
		break;
	case 'fade-bottom':
		$authica_overlay_css = "background-color: transparent; background-image: linear-gradient(to bottom, $authica_rgba 0%, $authica_rgba 1px, $authica_rgba_transparent 100%, $authica_rgba_transparent 101%);";
		break;
	case 'fade-diagonal':
		$authica_overlay_css = "background-color: transparent; background-image: linear-gradient(135deg, $authica_rgba 0%, $authica_rgba 1px, $authica_rgba_transparent 100%, $authica_rgba_transparent 101%);";
		break;
	case 'radial-focus':
		$authica_overlay_css = "background-color: transparent; background-image: radial-gradient(circle, $authica_rgba 0%, $authica_rgba_transparent 70%, $authica_rgba_transparent 71%);";
		break;
	case 'fade-top':
		$authica_overlay_css = "background-color: transparent; background-image: linear-gradient(to top, $authica_rgba 0%, $authica_rgba 1px, $authica_rgba_transparent 100%, $authica_rgba_transparent 101%);";
		break;
	case 'fade-left':
		$authica_overlay_css = "background-color: transparent; background-image: linear-gradient(to left, $authica_rgba 0%, $authica_rgba 1px, $authica_rgba_transparent 100%, $authica_rgba_transparent 101%);";
		break;
	case 'fade-right':
		$authica_overlay_css = "background-color: transparent; background-image: linear-gradient(to right, $authica_rgba 0%, $authica_rgba 1px, $authica_rgba_transparent 100%, $authica_rgba_transparent 101%);";
		break;
	default:
		$authica_overlay_css = '';
}

// Form text styles
$authica_form_text_color      = get_theme_mod( 'authica_form_text_color', '#444444' );
$authica_form_text_font       = get_theme_mod( 'authica_form_text_font', 'Arial' );
$authica_form_text_size       = absint( get_theme_mod( 'authica_form_text_size', 12 ) );
$authica_form_text_margin     = absint( get_theme_mod( 'authica_form_text_margin_top', 20 ) );
$authica_text_shadow_size     = absint( get_theme_mod( 'authica_form_text_shadow_size', 0 ) );
$authica_text_shadow_opacity  = floatval( get_theme_mod( 'authica_form_text_shadow_opacity', 0 ) );
$authica_text_shadow_color    = get_theme_mod( 'authica_form_text_shadow_color', '#000000' );
$authica_text_shadow_rgba     = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_text_shadow_color, $authica_text_shadow_opacity ) : $authica_text_shadow_color;

$authica_form_text_style = sprintf(
	"font-family: '%s', sans-serif; color: %s; font-size: %dpx; text-shadow: 0 0 %dpx %s;",
	esc_attr( $authica_form_text_font ),
	esc_attr( $authica_form_text_color ),
	$authica_form_text_size,
	$authica_text_shadow_size,
	esc_attr( $authica_text_shadow_rgba )
);

// Title styles
$authica_title_color       = get_theme_mod( 'authica_title_color', '#444444' );
$authica_title_font        = get_theme_mod( 'authica_title_font_family', 'Arial' );
$authica_title_size        = absint( get_theme_mod( 'authica_title_size', 24 ) );
$authica_title_line_height = floatval( get_theme_mod( 'authica_title_line_height', 1.4 ) );
if ( ! is_finite( $authica_title_line_height ) || $authica_title_line_height <= 0 ) {
	$authica_title_line_height = 1.4;
}
if ( $authica_title_line_height < 0.9 ) {
	$authica_title_line_height = 0.9;
}
if ( $authica_title_line_height > 2.2 ) {
	$authica_title_line_height = 2.2;
}
$authica_title_line_height = round( $authica_title_line_height, 1 );

$authica_title_margin      = absint( get_theme_mod( 'authica_title_margin_all', 0 ) );
$authica_title_padding     = absint( get_theme_mod( 'authica_title_padding_bottom', 24 ) );
$authica_title_shadow      = absint( get_theme_mod( 'authica_title_shadow_size', 0 ) );
$authica_title_opacity     = floatval( get_theme_mod( 'authica_title_shadow_opacity', 0.3 ) );
$authica_title_hex         = get_theme_mod( 'authica_title_shadow_color', '#ffffff' );
$authica_title_shadow_rgba = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_title_hex, $authica_title_opacity ) : $authica_title_hex;

$authica_title_classes = [ 'authica-title-text' ];
if ( get_theme_mod( 'authica_title_bold', false ) )      $authica_title_classes[] = 'bold';
if ( get_theme_mod( 'authica_title_italic', false ) )    $authica_title_classes[] = 'italic';
if ( get_theme_mod( 'authica_title_underline', false ) ) $authica_title_classes[] = 'underline';

// Animations
$authica_bg_animation = get_theme_mod( 'authica_bg_animation_style', 'none' );
$authica_body_classes = [];
if ( 'none' !== $authica_bg_animation ) {
	$authica_body_classes[] = 'authica-anim-' . $authica_bg_animation;
}

$authica_form_animation = get_theme_mod( 'authica_form_animation_style', 'fade-in' );
$authica_form_classes   = [];
if ( 'none' !== $authica_form_animation ) {
	$authica_form_classes[] = 'authica-anim-' . $authica_form_animation;
}

// Form overlay, shadow, blur, padding
$authica_form_overlay_style    = get_theme_mod( 'authica_form_overlay_style', 'fade-bottom' );
$authica_form_overlay_color    = get_theme_mod( 'authica_form_overlay_color', '#ffffff' );
$authica_form_overlay_opacity  = floatval( get_theme_mod( 'authica_form_overlay_opacity', 0.24 ) );
$authica_form_rgba             = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_form_overlay_color, $authica_form_overlay_opacity ) : $authica_form_overlay_color;
$authica_form_blur_strength    = absint( get_theme_mod( 'authica_form_blur_strength', 4 ) );
$authica_form_rgba_transparent = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_form_overlay_color, 0 ) : $authica_form_overlay_color;
$authica_form_border_radius_legacy = absint( get_theme_mod( 'authica_form_border_radius', 16 ) );
$authica_form_border_radius_tl     = absint( get_theme_mod( 'authica_form_border_radius_tl', get_theme_mod( 'authica_form_border_radius', 16 ) ) );
$authica_form_border_radius_tr     = absint( get_theme_mod( 'authica_form_border_radius_tr', get_theme_mod( 'authica_form_border_radius', 50 ) ) );
$authica_form_border_radius_br     = absint( get_theme_mod( 'authica_form_border_radius_br', get_theme_mod( 'authica_form_border_radius', 16 ) ) );
$authica_form_border_radius_bl     = absint( get_theme_mod( 'authica_form_border_radius_bl', get_theme_mod( 'authica_form_border_radius', 50 ) ) );
$authica_form_border_radius_css    = $authica_form_border_radius_tl . 'px ' . $authica_form_border_radius_tr . 'px ' . $authica_form_border_radius_br . 'px ' . $authica_form_border_radius_bl . 'px';

switch ( $authica_form_overlay_style ) {
	case 'solid':
		$authica_form_overlay_css = "background-color: $authica_form_rgba;";
		break;
	case 'fade-bottom':
		$authica_form_overlay_css = "background-color: transparent; background-image: linear-gradient(to bottom, $authica_form_rgba 0%, $authica_form_rgba 1px, $authica_form_rgba_transparent calc(100% - 1px), $authica_form_rgba_transparent 100%);";
		break;
	case 'fade-diagonal':
		$authica_form_overlay_css = "background-color: transparent; background-image: linear-gradient(135deg, $authica_form_rgba 0%, $authica_form_rgba 1px, $authica_form_rgba_transparent calc(100% - 1px), $authica_form_rgba_transparent 100%);";
		break;
	case 'radial-focus':
		$authica_form_overlay_css = "background-color: transparent; background-image: radial-gradient(circle, $authica_form_rgba 0%, $authica_form_rgba 1px, $authica_form_rgba_transparent calc(70% - 1px), $authica_form_rgba_transparent 70%, $authica_form_rgba_transparent 71%);";
		break;
	case 'fade-top':
		$authica_form_overlay_css = "background-color: transparent; background-image: linear-gradient(to top, $authica_form_rgba 0%, $authica_form_rgba 1px, $authica_form_rgba_transparent calc(100% - 1px), $authica_form_rgba_transparent 100%);";
		break;
	case 'fade-left':
		$authica_form_overlay_css = "background-color: transparent; background-image: linear-gradient(to left, $authica_form_rgba 0%, $authica_form_rgba 1px, $authica_form_rgba_transparent calc(100% - 1px), $authica_form_rgba_transparent 100%);";
		break;
	case 'fade-right':
		$authica_form_overlay_css = "background-color: transparent; background-image: linear-gradient(to right, $authica_form_rgba 0%, $authica_form_rgba 1px, $authica_form_rgba_transparent calc(100% - 1px), $authica_form_rgba_transparent 100%);";
		break;
	default:
		$authica_form_overlay_css = '';
}

$authica_form_blur_css    = $authica_form_blur_strength > 0
	? "backdrop-filter: blur({$authica_form_blur_strength}px); -webkit-backdrop-filter: blur({$authica_form_blur_strength}px);"
	: '';

$authica_form_shadow_size = absint( get_theme_mod( 'authica_form_shadow_size', 20 ) );
$authica_form_shadow_op   = floatval( get_theme_mod( 'authica_form_shadow_opacity', 0.3 ) );
$authica_form_shadow_col  = get_theme_mod( 'authica_form_shadow_color', '#000000' );

// Support both 0–1 and 0–100 inputs.
if ( $authica_form_shadow_op > 1 ) {
	$authica_form_shadow_op = $authica_form_shadow_op / 100;
}
$authica_form_shadow_op = max( 0, min( 1, $authica_form_shadow_op ) );

if ( $authica_form_shadow_size <= 0 || $authica_form_shadow_op <= 0 ) {
	$authica_form_shadow = '0 0 0 transparent';
} else {
	$authica_shadow_y1 = max( 1, (int) round( $authica_form_shadow_size * 0.35 ) );
	$authica_shadow_b1 = max( 1, (int) round( $authica_form_shadow_size * 1.00 ) );
	$authica_shadow_y2 = max( 1, (int) round( $authica_form_shadow_size * 0.90 ) );
	$authica_shadow_b2 = max( 1, (int) round( $authica_form_shadow_size * 2.20 ) );

	// These multipliers define how “strong” 100% feels.
	$authica_shadow_rgba1 = authica_hex2rgba( $authica_form_shadow_col, min( 1, $authica_form_shadow_op * 0.95 ) );
	$authica_shadow_rgba2 = authica_hex2rgba( $authica_form_shadow_col, min( 1, $authica_form_shadow_op * 0.65 ) );

	$authica_form_shadow = "0 {$authica_shadow_y1}px {$authica_shadow_b1}px {$authica_shadow_rgba1}, 0 {$authica_shadow_y2}px {$authica_shadow_b2}px {$authica_shadow_rgba2}";
}

$authica_form_shadow_css = "--authica-form-shadow: {$authica_form_shadow};";

// Overlay border
$authica_form_border_size = absint( get_theme_mod( 'authica_form_overlay_border_size', 1 ) );
$authica_form_border_op   = floatval( get_theme_mod( 'authica_form_overlay_border_opacity', 0.5 ) );
// Support both 0..1 and 0..100 storage (defensive).
if ( $authica_form_border_op > 1 ) {
	$authica_form_border_op = $authica_form_border_op / 100;
}
if ( $authica_form_border_op < 0 ) {
	$authica_form_border_op = 0;
}
if ( $authica_form_border_op > 1 ) {
	$authica_form_border_op = 1;
}
$authica_form_border_col  = get_theme_mod( 'authica_form_overlay_border_color', '#ffffff' );
$authica_form_border_rgba = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_form_border_col, $authica_form_border_op ) : $authica_form_border_col;

// If opacity is 0, treat the border as "off" and render it as 0px.
// This avoids gradient seams/stripes caused by transparent borders + border-radius.
$authica_form_border_size_effective = ( $authica_form_border_op <= 0 ) ? 0 : $authica_form_border_size;


$authica_form_width       = absint( get_theme_mod( 'authica_form_width', 300 ) );
$authica_form_width_css   = "--authica-form-width: {$authica_form_width}px;";
$authica_form_padding     = absint( get_theme_mod( 'authica_form_padding_all', 30 ) );
$authica_form_padding_css = "--authica-form-padding: {$authica_form_padding}px;";
$authica_footer_height    = absint( get_theme_mod( 'authica_footer_height', 60 ) );
$authica_form_offset_pct  = (int) get_theme_mod( 'authica_form_offset_percent', 0 );
$authica_form_offset_pct  = max( -100, min( 100, $authica_form_offset_pct ) );
$authica_form_offset_fac  = $authica_form_offset_pct / 100;

// Logo
$authica_show_logo   = get_theme_mod( 'authica_show_logo', true );
$authica_logo_url    = function_exists( 'authica_force_https_url' ) ? authica_force_https_url( get_theme_mod( 'authica_logo_image' ) ) : get_theme_mod( 'authica_logo_image' );
$authica_logo_size   = absint( get_theme_mod( 'authica_logo_size', 100 ) );
$authica_logo_margin = absint( get_theme_mod( 'authica_logo_margin', 0 ) );
$authica_logo_pad    = absint( get_theme_mod( 'authica_logo_padding_bottom', 24 ) );
$authica_shadow_size = absint( get_theme_mod( 'authica_logo_shadow', 0 ) );
$authica_shadow_op   = floatval( get_theme_mod( 'authica_logo_shadow_opacity', 0.3 ) );
$authica_shadow_col  = get_theme_mod( 'authica_logo_shadow_color', '#ffffff' );
$authica_shadow_rgba = function_exists( 'authica_hex2rgba' ) ? authica_hex2rgba( $authica_shadow_col, $authica_shadow_op ) : $authica_shadow_col;

$authica_logo_inline_style = esc_attr( sprintf(
	'width:%dpx; margin:%dpx; padding-bottom:%dpx; filter:drop-shadow(0 0 %dpx %s); height:auto; display:block;',
	$authica_logo_size,
	$authica_logo_margin,
	$authica_logo_pad,
	$authica_shadow_size,
	$authica_shadow_rgba
) );

// Title and input
$authica_custom_title_text = get_theme_mod( 'authica_title_text', 'Authica' );
$authica_show_title        = get_theme_mod( 'authica_show_title', false );
$authica_title_classes2    = [ 'authica-title-text' ];
if ( get_theme_mod( 'authica_title_bold', false ) )      $authica_title_classes2[] = 'bold';
if ( get_theme_mod( 'authica_title_italic', false ) )    $authica_title_classes2[] = 'italic';
if ( get_theme_mod( 'authica_title_underline', false ) ) $authica_title_classes2[] = 'underline';

$authica_input_font_family   = get_theme_mod( 'authica_input_font', 'Arial' );
$authica_input_font_size     = absint( get_theme_mod( 'authica_input_font_size', 12 ) );
$authica_input_text_color    = get_theme_mod( 'authica_input_text_color', '#444444' );
$authica_input_placeholder   = get_theme_mod( 'authica_input_placeholder_color', '#888888' );
$authica_input_bg_color      = get_theme_mod( 'authica_input_bg_color', '#ffffff' );
$authica_input_border_empty  = get_theme_mod( 'authica_input_border_empty', '#1e73be' );
$authica_input_border_empty_var = "--authica-primary-color: " . esc_attr( $authica_input_border_empty ) . ";";
$authica_input_border_filled = get_theme_mod( 'authica_input_border_filled', '#59d600' );
$authica_input_border_width   = absint( get_theme_mod( 'authica_input_border_width', 1 ) );
$authica_input_height         = get_theme_mod( 'authica_input_height', 32 );
$authica_input_radius_legacy  = get_theme_mod( 'authica_input_border_radius', false );
$authica_input_radius_has_legacy = false !== $authica_input_radius_legacy && '' !== $authica_input_radius_legacy && null !== $authica_input_radius_legacy;
$authica_input_border_radius_tl = absint( get_theme_mod( 'authica_input_border_radius_tl', $authica_input_radius_has_legacy ? $authica_input_radius_legacy : 4 ) );
$authica_input_border_radius_tr = absint( get_theme_mod( 'authica_input_border_radius_tr', $authica_input_radius_has_legacy ? $authica_input_radius_legacy : 15 ) );
$authica_input_border_radius_br = absint( get_theme_mod( 'authica_input_border_radius_br', $authica_input_radius_has_legacy ? $authica_input_radius_legacy : 4 ) );
$authica_input_border_radius_bl = absint( get_theme_mod( 'authica_input_border_radius_bl', $authica_input_radius_has_legacy ? $authica_input_radius_legacy : 15 ) );
$authica_input_border_radius_css = $authica_input_border_radius_tl . 'px ' . $authica_input_border_radius_tr . 'px ' . $authica_input_border_radius_br . 'px ' . $authica_input_border_radius_bl . 'px';
$authica_input_padding_bottom = get_theme_mod( 'authica_input_padding_bottom', 11 );
$authica_input_margin_bottom  = get_theme_mod( 'authica_input_margin_bottom', 8 );
$authica_disable_remember_me  = get_theme_mod( 'authica_disable_remember_me', false );

$authica_input_inline_style = sprintf(
	"font-family: '%s', sans-serif; font-size: %dpx; color: %s; background-color: %s; border: %dpx solid %s; height: %dpx; border-radius: %s; padding-bottom: %dpx; margin-bottom: %dpx;",
	esc_attr( $authica_input_font_family ),
	$authica_input_font_size,
	esc_attr( $authica_input_text_color ),
	esc_attr( $authica_input_bg_color ),
	$authica_input_border_width,
	esc_attr( $authica_input_border_empty ),
	$authica_input_height,
	esc_attr( $authica_input_border_radius_css ),
	$authica_input_padding_bottom,
	$authica_input_margin_bottom
);

// Button radius is also exposed as a form CSS variable, so it must be defined before $authica_css_vars.
$authica_button_radius_legacy     = get_theme_mod( 'authica_button_radius', false );
$authica_button_radius_has_legacy = false !== $authica_button_radius_legacy && '' !== $authica_button_radius_legacy && null !== $authica_button_radius_legacy;
$authica_button_radius_tl         = absint( get_theme_mod( 'authica_button_radius_tl', $authica_button_radius_has_legacy ? $authica_button_radius_legacy : 4 ) );
$authica_button_radius_tr         = absint( get_theme_mod( 'authica_button_radius_tr', $authica_button_radius_has_legacy ? $authica_button_radius_legacy : 15 ) );
$authica_button_radius_br         = absint( get_theme_mod( 'authica_button_radius_br', $authica_button_radius_has_legacy ? $authica_button_radius_legacy : 4 ) );
$authica_button_radius_bl         = absint( get_theme_mod( 'authica_button_radius_bl', $authica_button_radius_has_legacy ? $authica_button_radius_legacy : 15 ) );
$authica_button_border_radius_css = $authica_button_radius_tl . 'px ' . $authica_button_radius_tr . 'px ' . $authica_button_radius_br . 'px ' . $authica_button_radius_bl . 'px';

$authica_css_vars = [
    "--authica-form-text-color: {$authica_form_text_color}",
    "--authica-form-text-font: '" . $authica_form_text_font . "'",
    "--authica-form-text-size: {$authica_form_text_size}px",
    "--authica-form-text-shadow-size: {$authica_text_shadow_size}px",
    "--authica-form-text-shadow-color: {$authica_text_shadow_rgba}",
    "--authica-title-color: {$authica_title_color}",
    "--authica-title-font: '" . $authica_title_font . "'",
    "--authica-title-size: {$authica_title_size}px",
    "--authica-title-margin: {$authica_title_margin}px",
    "--authica-title-padding: {$authica_title_padding}px",
    "--authica-title-shadow-size: {$authica_title_shadow}px",
    "--authica-title-shadow-color: {$authica_title_shadow_rgba}",
    "--authica-placeholder-color: {$authica_input_placeholder}",
    "--authica-form-border-radius: {$authica_form_border_radius_css}",
    "--authica-button-border-radius: {$authica_button_border_radius_css}",
    "--authica-form-border-size: {$authica_form_border_size_effective}px",
    "--authica-form-border-color: {$authica_form_border_rgba}",
];

// Join variables and merge with the other style fragments
$authica_style_parts = array_filter([
    $authica_form_overlay_css ?? '',
    $authica_form_blur_css ?? '',
    $authica_form_shadow_css ?? '',
    $authica_form_padding_css ?? '',
    implode(';', $authica_css_vars),
]);

// Final inline style string (single semicolon-separated line)
$authica_form_overlay_full_style = rtrim(implode('; ', $authica_style_parts), ';');

// Eye icon
$authica_eye_color = get_theme_mod( 'authica_eye_icon_color', '#0066bf' );
$authica_eye_size  = intval( get_theme_mod( 'authica_eye_icon_size', 18 ) );
$authica_eye_style = "width: {$authica_eye_size}px; height: {$authica_eye_size}px; color: {$authica_eye_color};";

// Button
$authica_button_font           = get_theme_mod( 'authica_button_font_family', 'Arial' );
$authica_button_text_color     = get_theme_mod( 'authica_button_text_color', '#ffffff' );
$authica_button_text_size      = get_theme_mod( 'authica_button_text_size', 14 );
$authica_button_width_percent  = get_theme_mod( 'authica_button_width_percent', 60 );
$authica_button_height_px      = get_theme_mod( 'authica_button_height_px', 32 );
$authica_button_bg_color       = get_theme_mod( 'authica_button_bg_color', '#1e73be' );
$authica_button_border         = absint( get_theme_mod( 'authica_button_outline', 0 ) );
$authica_button_border_color   = get_theme_mod( 'authica_button_outline_color', '#002d72' );
$authica_button_margin         = get_theme_mod( 'authica_login_btn_margin_vertical', 16 ) . 'px';
$authica_gradient_style        = get_theme_mod( 'authica_button_gradient_style', 'bottom' );
$authica_gradient_color_1      = get_theme_mod( 'authica_button_gradient_color_1', '#0066bf' );
$authica_gradient_color_2      = get_theme_mod( 'authica_button_gradient_color_2', '#528cbf' );
$authica_button_text_classes   = [ 'authica-btn-text' ];
$authica_button_text_vertical_offset = max( -200, min( 200, (float) get_theme_mod( 'authica_button_text_vertical_offset', 0 ) ) );

// Bold/Italic/Underline classes
$authica_button_text_classes = [ 'authica-btn-text' ];
if ( get_theme_mod( 'authica_button_bold', false ) )      $authica_button_text_classes[] = 'bold';
if ( get_theme_mod( 'authica_button_italic', false ) )    $authica_button_text_classes[] = 'italic';
if ( get_theme_mod( 'authica_button_underline', false ) ) $authica_button_text_classes[] = 'underline';

// Build gradient CSS
switch ( $authica_gradient_style ) {
	case 'top':
		$authica_gradient_css = "background: linear-gradient(180deg, $authica_gradient_color_1 0%, $authica_gradient_color_2 100%);";
		break;
	case 'bottom':
		$authica_gradient_css = "background: linear-gradient(0deg, $authica_gradient_color_1 0%, $authica_gradient_color_2 100%);";
		break;
	case 'left':
		$authica_gradient_css = "background: linear-gradient(90deg, $authica_gradient_color_1 0%, $authica_gradient_color_2 100%);";
		break;
	case 'right':
		$authica_gradient_css = "background: linear-gradient(270deg, $authica_gradient_color_1 0%, $authica_gradient_color_2 100%);";
		break;
	case 'diagonal':
		$authica_gradient_css = "background: linear-gradient(135deg, $authica_gradient_color_1 0%, $authica_gradient_color_2 100%);";
		break;
	default:
		$authica_gradient_css = "background: " . get_theme_mod( 'authica_button_bg_color', '#0073aa' ) . ";";
		break;
}

$authica_button_style = sprintf(
	"font-family: '%s', sans-serif; color: %s; font-size: %dpx; width: %d%%; height: %dpx; border-radius: %s; border: %dpx solid %s; %s",
	esc_attr( $authica_button_font ),
	esc_attr( $authica_button_text_color ),
	absint( $authica_button_text_size ),
	absint( $authica_button_width_percent ),
	absint( $authica_button_height_px ),
	esc_attr( $authica_button_border_radius_css ),
	$authica_button_border,
	esc_attr( $authica_button_border_color ),
	$authica_gradient_css
);

$authica_btn_wrap_align = ( max( 0, min( 100, (int) $authica_button_width_percent ) ) < 100 ) ? 'center' : 'left';

// Custom HTML textareas
$authica_custom_html_1_enable = get_theme_mod( 'authica_custom_html_1_enable', false );
$authica_custom_html_1        = get_theme_mod( 'authica_custom_html_1', 'Custom <span style="color: orange;font-weight: bold">HTML</span> Text 1' );
$authica_custom_html_1        = do_shortcode( $authica_custom_html_1 );
$authica_custom_html_1_margin = get_theme_mod( 'authica_custom_html_1_margin', 12 ) . 'px';

$authica_custom_html_2_enable = get_theme_mod( 'authica_custom_html_2_enable', false );
$authica_custom_html_2        = get_theme_mod( 'authica_custom_html_2', 'Custom <span style="color: orange;font-weight: bold">HTML</span> Text 2' );
$authica_custom_html_2        = do_shortcode( $authica_custom_html_2 );
$authica_custom_html_2_margin = get_theme_mod( 'authica_custom_html_2_margin', 20 ) . 'px';

$authica_custom_html_3_enable = get_theme_mod( 'authica_custom_html_3_enable', true );
$authica_custom_html_3        = get_theme_mod( 'authica_custom_html_3', '[authica_links]' );
$authica_custom_html_3        = do_shortcode( $authica_custom_html_3 );
$authica_custom_html_3_margin = get_theme_mod( 'authica_custom_html_3_margin', 20 ) . 'px';

$authica_custom_html_4_enable = get_theme_mod( 'authica_custom_html_4_enable', false );
$authica_custom_html_4        = get_theme_mod( 'authica_custom_html_4', '[authica_register]</br>[authica_forget_password]</br>[authica_home]' );
$authica_custom_html_4        = do_shortcode( $authica_custom_html_4 );
$authica_custom_html_4_align  = get_theme_mod( 'authica_custom_html_4_align', 'left' );

$authica_custom_html_5_enable = get_theme_mod( 'authica_custom_html_5_enable', true );
$authica_custom_html_5        = get_theme_mod( 'authica_custom_html_5', '[authica]' );
$authica_custom_html_5        = do_shortcode( $authica_custom_html_5 );
$authica_custom_html_5_align  = get_theme_mod( 'authica_custom_html_5_align', 'center' );

// Footer
$authica_footer_enabled   = get_theme_mod( 'authica_footer_enable', true );
$authica_footer_padding   = get_theme_mod( 'authica_footer_padding', 6 );
$authica_footer_bg_color  = get_theme_mod( 'authica_footer_bg_color', '#ffffff' );
$authica_footer_opacity   = get_theme_mod( 'authica_footer_bg_opacity', 0.4 );
$authica_left_enabled     = get_theme_mod( 'authica_footer_left_enable' );
$authica_right_enabled    = get_theme_mod( 'authica_footer_right_enable' );
$authica_footer_font      = get_theme_mod( 'authica_footer_font_family', 'Arial' );
$authica_footer_text_col  = get_theme_mod( 'authica_footer_text_color', '#444444' );
$authica_footer_text_size = get_theme_mod( 'authica_footer_text_size', 12 );
$authica_footer_shadow_col = get_theme_mod( 'authica_footer_shadow_color', '#000000' );
$authica_footer_shadow_sz   = absint( get_theme_mod( 'authica_footer_shadow_size', 6 ) );
$authica_footer_shadow_op   = floatval( get_theme_mod( 'authica_footer_shadow_opacity', 0.24 ) );

$authica_single_class = '';
if ( ( $authica_left_enabled && ! $authica_right_enabled ) || ( ! $authica_left_enabled && $authica_right_enabled ) ) {
	$authica_single_class = 'authica-footer-single';
}

if ( function_exists( 'authica_hex2rgba' ) ) {
	$authica_footer_shadow_rgba = authica_hex2rgba( $authica_footer_shadow_col, $authica_footer_shadow_op );
} else {
	$authica_footer_shadow_rgba = $authica_footer_shadow_col;
}
$authica_footer_box_shadow = "0 -2px {$authica_footer_shadow_sz}px {$authica_footer_shadow_rgba}";

// Messages
$authica_welcome_enabled  = get_theme_mod( 'authica_welcome_enable', true );
$authica_welcome_style    = get_theme_mod( 'authica_welcome_style', 'follow' );
$authica_welcome_anim     = get_theme_mod( 'authica_welcome_animation', 'bounce' );
$authica_welcome_position = get_theme_mod( 'authica_welcome_position', 'top' );

// Message appearance (font + background overrides)
$authica_message_font_family  = get_theme_mod( 'authica_message_font_family', 'Arial' );
$authica_message_font_size    = absint( get_theme_mod( 'authica_message_font_size', 14 ) );
$authica_message_text_color   = get_theme_mod( 'authica_message_text_color', '' );
$authica_message_bg_color     = get_theme_mod( 'authica_message_bg_color', '' );
$authica_message_border_size  = min( 10, absint( get_theme_mod( 'authica_message_border_size', 0 ) ) );
$authica_message_border_color = get_theme_mod( 'authica_message_border_color', '' );


$authica_message_border_opacity = (float) get_theme_mod( 'authica_message_border_opacity', 1 );
$authica_message_border_opacity = max( 0, min( 1, $authica_message_border_opacity ) );

$authica_message_border_rgba = '';
if ( ! empty( $authica_message_border_color ) && function_exists( 'authica_hex2rgba' ) ) {
	$authica_message_border_rgba = authica_hex2rgba( $authica_message_border_color, $authica_message_border_opacity );
} else {
	$authica_message_border_rgba = $authica_message_border_color;
}


$authica_welcome_login          = get_theme_mod( 'authica_welcome_login', __( 'Welcome', 'authica' ) );
$authica_welcome_registration   = get_theme_mod( 'authica_welcome_register', __( 'Register For This Site', 'authica' ) );
$authica_welcome_lost_password  = get_theme_mod( 'authica_welcome_lostpass', __( 'Forgot password?', 'authica' ) );
$authica_welcome_logout         = get_theme_mod( 'authica_welcome_logout', __( 'Logout', 'authica' ) );
$authica_success_registration   = get_theme_mod( 'authica_success_registration', __( 'Registration successful!', 'authica' ) );
$authica_lost_password_sent     = get_theme_mod( 'authica_welcome_lost_password_sent', __( 'Password reset link sent!', 'authica' ) );
$authica_welcome_resetpass      = get_theme_mod( 'authica_welcome_resetpass', __( 'Please enter your new password', 'authica' ) );
$authica_success_reset_password = get_theme_mod( 'authica_success_reset_password', __( 'Your password has been reset successfully!', 'authica' ) );

$authica_error_enabled = get_theme_mod( 'authica_error_enable', true );

$authica_error_incorrect_username   = get_theme_mod( 'authica_error_incorrect_username', __( 'Incorrect username', 'authica' ) );
$authica_error_incorrect_password   = get_theme_mod( 'authica_error_incorrect_password', __( 'Incorrect password', 'authica' ) );
$authica_error_empty_username       = get_theme_mod( 'authica_error_empty_username', __( 'Empty Username', 'authica' ) );
$authica_error_empty_password       = get_theme_mod( 'authica_error_empty_password', __( 'Empty Password', 'authica' ) );
$authica_error_invalid_email        = get_theme_mod( 'authica_error_invalid_email', __( 'Invalid Email', 'authica' ) );
$authica_error_empty_email          = get_theme_mod( 'authica_error_empty_email', __( 'Empty Email', 'authica' ) );
$authica_error_username_exists      = get_theme_mod( 'authica_error_username_exists', __( 'Username Already Exist', 'authica' ) );
$authica_error_email_exists         = get_theme_mod( 'authica_error_email_exists', __( 'Email Already Exist', 'authica' ) );
$authica_error_forgot_password      = get_theme_mod( 'authica_error_forgot_password', __( 'Forget Password', 'authica' ) );
$authica_error_login_with_email     = get_theme_mod( 'authica_error_login_with_email', __( 'Login with Email', 'authica' ) );
$authica_error_passwords_dont_match = get_theme_mod( 'authica_error_passwords_dont_match', __( 'Passwords Don\'t Match', 'authica' ) );
$authica_error_not_verified         = get_theme_mod( 'authica_error_not_verified', __( 'Please verify your email', 'authica' ) );
$authica_error_email_not_found      = get_theme_mod( 'authica_error_email_not_found', __( 'No user found with this email.', 'authica' ) );
$authica_error_verify_invalid       = get_theme_mod( 'authica_verify_invalid', __( 'Verification link is invalid or already used.', 'authica' ) );

// Captcha
$authica_mode           = get_option( 'authica_turnstile_mode', 'managed' );
$authica_captcha_visible = ( defined( 'AUTHICA_PRO_ACTIVE' ) && AUTHICA_PRO_ACTIVE && in_array( $authica_mode, [ 'managed', 'non-interactive' ], true ) );

// --- 2FA (TOTP) login field visibility ------------------------------------
$authica_2fa_show_field        = false;
$authica_2fa_remember_enabled  = false;
$authica_2fa_remember_days     = 0;
$authica_2fa_label             = __( 'Two-factor code', 'authica' );
/* translators: Placeholder for 2FA input field on the Authica login form. */
$authica_2fa_placeholder       = __( '2FA 6-digit code', 'authica' );
$authica_2fa_remember_label    = __( 'Remember this device', 'authica' );


if ( function_exists( 'authica_2fa_is_enabled_globally' ) && authica_2fa_is_enabled_globally() ) {
	$authica_2fa_show_field       = true;
	$authica_2fa_remember_enabled = (bool) get_option( 'authica_2fa_remember_enabled', 1 );
	$authica_2fa_remember_days    = (int) get_option( 'authica_2fa_remember_days', 30 );
	if ( $authica_2fa_remember_days < 0 ) {
		$authica_2fa_remember_days = 0;
	}
}
