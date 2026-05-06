<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// === Custom note control
add_action('customize_register', function () {
    if (!class_exists('WP_Customize_Control')) {
        require_once ABSPATH . WPINC . '/class-wp-customize-control.php';
    }
    if (!class_exists('Authica_Note_Control')) {
        class Authica_Note_Control extends WP_Customize_Control {
            public $type = 'authica_note';
            public $text = ''; 
            public function render_content() {
                if ( $this->label ) {
                    echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
                }
                if ( $this->text ) {
                    echo '<div class="authica-note">' . wp_kses_post( $this->text ) . '</div>';
                }
            }
        }
    }
}, 1);


if ( ! function_exists( 'authica_get_default_css_background' ) ) {
	function authica_get_default_css_background() {
		return <<<'CSS'
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.040' stroke='white' stroke-opacity='.028' stroke-width='8'/%3E%3C/svg%3E") 24% 47% / 50% 47% no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.034' stroke='white' stroke-opacity='.024' stroke-width='8'/%3E%3C/svg%3E") 11% 52% / 19% 30% no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.032' stroke='white' stroke-opacity='.022' stroke-width='8'/%3E%3C/svg%3E") 25% 72% / 26% 33% no-repeat,

url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.038' stroke='white' stroke-opacity='.026' stroke-width='8'/%3E%3C/svg%3E") 49% 23% / 29% 31% no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.032' stroke='white' stroke-opacity='.022' stroke-width='8'/%3E%3C/svg%3E") 57% 57% / 23% 28% no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.028' stroke='white' stroke-opacity='.020' stroke-width='8'/%3E%3C/svg%3E") 54% 76% / 22% 26% no-repeat,

url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.040' stroke='white' stroke-opacity='.026' stroke-width='8'/%3E%3C/svg%3E") 71% 18% / 29% 30% no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.036' stroke='white' stroke-opacity='.024' stroke-width='8'/%3E%3C/svg%3E") 84% 16% / 34% 34% no-repeat,
url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 700'%3E%3Crect x='4' y='4' width='992' height='692' rx='54' fill='white' fill-opacity='.030' stroke='white' stroke-opacity='.020' stroke-width='8'/%3E%3C/svg%3E") 76% 58% / 25% 30% no-repeat,

linear-gradient(90deg, rgba(255,255,255,.05), rgba(255,255,255,0)) 58% 0 / 1px 100% no-repeat,
linear-gradient(0deg, rgba(255,255,255,.035), rgba(255,255,255,0)) 0 56% / 100% 1px no-repeat,

radial-gradient(circle at 0% 0%, rgba(5,38,108,.55) 0, rgba(5,38,108,.34) 18%, rgba(5,38,108,.14) 34%, rgba(5,38,108,0) 56%),
radial-gradient(circle at 86% 12%, rgba(122,248,255,.24) 0, rgba(122,248,255,.11) 20%, rgba(122,248,255,0) 46%),
radial-gradient(circle at 14% 88%, rgba(156,255,255,.15) 0, rgba(156,255,255,.07) 22%, rgba(156,255,255,0) 46%),
radial-gradient(circle at 44% 56%, rgba(66,220,240,.13) 0, rgba(66,220,240,.05) 18%, rgba(66,220,240,0) 38%),

linear-gradient(90deg, #3f68a9 0%, #4675b2 18%, #4b87b8 38%, #48a0c0 60%, #51bfd0 80%, #87dde4 100%)
CSS;
	}
}


if ( ! function_exists( 'authica_get_css_background_choices' ) ) {
	function authica_get_css_background_choices() {
		return array(
			'none'             => __( 'None', 'authica' ),
			'authica-default'  => __( 'Authica Default', 'authica' ),
			'custom'           => __( 'Custom CSS Background', 'authica' ),
			'appearance-glow' => __( 'Appearance Glow', 'authica' ),
			'aurora-soft' => __( 'Soft Aurora', 'authica' ),
			'mesh-gradient' => __( 'Mesh Gradient', 'authica' ),
			'radial-spotlight' => __( 'Radial Spotlight', 'authica' ),
			'diagonal-lines' => __( 'Diagonal Lines', 'authica' ),
			'dot-matrix' => __( 'Dot Matrix', 'authica' ),
			'midnight-grid' => __( 'Midnight Grid', 'authica' ),
			'glass-rings' => __( 'Glass Rings', 'authica' ),
			'sunset-blend' => __( 'Sunset Blend', 'authica' ),
			'blueprint' => __( 'Blueprint', 'authica' ),
			'cyber-rift' => __( 'Cyber Rift', 'authica' ),
			'neon-vortex' => __( 'Neon Vortex', 'authica' ),
			'plasma-burst' => __( 'Plasma Burst', 'authica' ),
			'lava-mesh' => __( 'Lava Mesh', 'authica' ),
			'electric-grid' => __( 'Electric Grid', 'authica' ),
			'prismatic-waves' => __( 'Prismatic Waves', 'authica' ),
			'carbon-scanlines' => __( 'Carbon Scanlines', 'authica' ),
			'cosmic-rings' => __( 'Cosmic Rings', 'authica' ),
			'laser-diagonal' => __( 'Laser Diagonal', 'authica' ),
			'hologram-fog' => __( 'Hologram Fog', 'authica' ),
			'inferno-radial' => __( 'Inferno Radial', 'authica' ),
			'toxic-matrix' => __( 'Toxic Matrix', 'authica' ),
			'violet-storm' => __( 'Violet Storm', 'authica' ),
			'deep-space' => __( 'Deep Space', 'authica' ),
			'sharp-aurora' => __( 'Sharp Aurora', 'authica' ),
			'chrome-sweep' => __( 'Chrome Sweep', 'authica' ),
			'magma-cells' => __( 'Magma Cells', 'authica' ),
			'polar-beams' => __( 'Polar Beams', 'authica' ),
			'glitch-grid' => __( 'Glitch Grid', 'authica' ),
			'solar-flare' => __( 'Solar Flare', 'authica' ),
		);
	}
}


if ( ! function_exists( 'authica_sanitize_message_style' ) ) {
	function authica_sanitize_message_style( $value ) {
		$value   = sanitize_key( $value );
		$choices = array( 'follow', 'bubble', 'banner', 'card', 'minimal' );

		return in_array( $value, $choices, true ) ? $value : 'follow';
	}
}

if ( ! function_exists( 'authica_sanitize_css_background_style' ) ) {
	function authica_sanitize_css_background_style( $value ) {
		$value   = sanitize_key( $value );
		$choices = array_keys( authica_get_css_background_choices() );

		return in_array( $value, $choices, true ) ? $value : 'authica-default';
	}
}

if ( ! function_exists( 'authica_sanitize_css_background_value' ) ) {
	function authica_sanitize_css_background_value( $value ) {
		$value = is_string( $value ) ? wp_unslash( $value ) : '';
		$value = wp_strip_all_tags( $value );
		$value = wp_kses_no_null( $value );
		$value = preg_replace( '/[{}<>]/', '', $value );
		$value = trim( $value );

		if ( stripos( $value, 'background:' ) === 0 ) {
			$value = trim( preg_replace( '/^background\s*:\s*/i', '', $value ) );
		}

		if ( stripos( $value, 'background-image:' ) === 0 ) {
			$value = trim( preg_replace( '/^background-image\s*:\s*/i', '', $value ) );
		}

		$value = trim( $value, " \t\n\r\0\x0B;" );

		return substr( $value, 0, 12000 );
	}
}


if ( ! function_exists( 'authica_sanitize_css_background_opacity' ) ) {
	function authica_sanitize_css_background_opacity( $value ) {
		$value = absint( $value );

		if ( $value < 1 ) {
			return 1;
		}

		if ( $value > 100 ) {
			return 100;
		}

		return $value;
	}
}

if ( ! function_exists( 'authica_get_css_background_value' ) ) {
	function authica_get_css_background_value( $style = '', $custom_value = '' ) {
		$style = authica_sanitize_css_background_style( $style );

		if ( 'custom' === $style ) {
			return authica_sanitize_css_background_value( $custom_value );
		}

		$backgrounds = array(
			'authica-default' => authica_get_default_css_background(),
			'appearance-glow' => 'repeating-linear-gradient(-18deg, rgba(255, 255, 255, 0.14) 0px, rgba(255, 255, 255, 0.18) 1px, transparent 1px, transparent 9px), radial-gradient(68% 42% at 8% 8%, rgba(14, 165, 233, 0.40) 0%, rgba(14, 165, 233, 0) 62%), radial-gradient(44% 40% at 30% 78%, rgba(99, 102, 241, 0.18) 0%, rgba(99, 102, 241, 0) 62%), radial-gradient(55% 45% at 72% 50%, rgba(56, 189, 248, 0.24) 0%, rgba(56, 189, 248, 0) 66%), conic-gradient(from 215deg at 58% 55%, rgba(14, 165, 233, 0.20), rgba(99, 102, 241, 0.14), rgba(14, 165, 233, 0.26), rgba(14, 165, 233, 0.20))',
			'aurora-soft' => 'radial-gradient(70% 55% at 12% 12%, rgba(125, 211, 252, 0.34) 0%, rgba(125, 211, 252, 0) 62%), radial-gradient(60% 58% at 85% 20%, rgba(167, 139, 250, 0.30) 0%, rgba(167, 139, 250, 0) 68%), radial-gradient(64% 62% at 50% 92%, rgba(45, 212, 191, 0.24) 0%, rgba(45, 212, 191, 0) 70%)',
			'mesh-gradient' => 'radial-gradient(circle at 12% 24%, rgba(59, 130, 246, 0.30) 0%, transparent 28%), radial-gradient(circle at 78% 16%, rgba(236, 72, 153, 0.22) 0%, transparent 30%), radial-gradient(circle at 55% 82%, rgba(34, 197, 94, 0.18) 0%, transparent 32%), linear-gradient(135deg, rgba(15, 23, 42, 0.04), rgba(255, 255, 255, 0))',
			'radial-spotlight' => 'radial-gradient(circle at center, rgba(255, 255, 255, 0.58) 0%, rgba(255, 255, 255, 0.18) 34%, rgba(15, 23, 42, 0.22) 100%)',
			'diagonal-lines' => 'repeating-linear-gradient(-18deg, rgba(255, 255, 255, 0.18) 0px, rgba(255, 255, 255, 0.18) 1px, transparent 1px, transparent 10px), linear-gradient(135deg, rgba(15, 23, 42, 0.12), rgba(255, 255, 255, 0))',
			'dot-matrix' => 'radial-gradient(circle, rgba(255, 255, 255, 0.28) 1.35px, transparent 1.45px) 0 0 / 13px 13px, linear-gradient(135deg, rgba(15, 23, 42, 0.12), rgba(255, 255, 255, 0))',
			'midnight-grid' => 'linear-gradient(rgba(148, 163, 184, 0.16) 1px, transparent 1px) 0 0 / 42px 42px, linear-gradient(90deg, rgba(148, 163, 184, 0.16) 1px, transparent 1px) 0 0 / 42px 42px, radial-gradient(circle at 50% 50%, rgba(14, 165, 233, 0.20), rgba(15, 23, 42, 0.36))',
			'glass-rings' => 'radial-gradient(circle at 18% 22%, rgba(255, 255, 255, 0.30) 0 1px, transparent 2px 64px), radial-gradient(circle at 82% 74%, rgba(255, 255, 255, 0.24) 0 1px, transparent 2px 78px), linear-gradient(135deg, rgba(255, 255, 255, 0.24), rgba(15, 23, 42, 0.08))',
			'sunset-blend' => 'radial-gradient(60% 60% at 20% 18%, rgba(251, 146, 60, 0.32) 0%, rgba(251, 146, 60, 0) 64%), radial-gradient(58% 62% at 82% 78%, rgba(244, 63, 94, 0.28) 0%, rgba(244, 63, 94, 0) 68%), linear-gradient(135deg, rgba(14, 165, 233, 0.14), rgba(255, 255, 255, 0))',
			'blueprint' => 'linear-gradient(rgba(59, 130, 246, 0.14) 1px, transparent 1px) 0 0 / 36px 36px, linear-gradient(90deg, rgba(59, 130, 246, 0.14) 1px, transparent 1px) 0 0 / 36px 36px, linear-gradient(135deg, rgba(15, 23, 42, 0.10), rgba(255, 255, 255, 0))',
			'cyber-rift' => 'conic-gradient(from 250deg at 68% 40%, rgba(6, 182, 212, 0.46), rgba(168, 85, 247, 0.34), rgba(236, 72, 153, 0.32), rgba(6, 182, 212, 0.46)), radial-gradient(circle at 22% 32%, rgba(34, 211, 238, 0.36), transparent 32%), linear-gradient(135deg, rgba(2, 6, 23, 0.30), transparent)',
			'neon-vortex' => 'repeating-conic-gradient(from 18deg at 50% 50%, rgba(34, 211, 238, 0.28) 0deg 8deg, rgba(168, 85, 247, 0.22) 8deg 16deg, transparent 16deg 28deg), radial-gradient(circle at 50% 50%, transparent 0 26%, rgba(15, 23, 42, 0.34) 78%)',
			'plasma-burst' => 'radial-gradient(circle at 30% 28%, rgba(250, 204, 21, 0.36), transparent 24%), radial-gradient(circle at 72% 22%, rgba(249, 115, 22, 0.34), transparent 26%), radial-gradient(circle at 52% 78%, rgba(236, 72, 153, 0.30), transparent 34%), linear-gradient(135deg, rgba(124, 58, 237, 0.18), rgba(14, 165, 233, 0.12))',
			'lava-mesh' => 'radial-gradient(circle at 16% 20%, rgba(239, 68, 68, 0.38), transparent 30%), radial-gradient(circle at 84% 82%, rgba(251, 146, 60, 0.36), transparent 36%), radial-gradient(circle at 52% 46%, rgba(250, 204, 21, 0.22), transparent 28%), linear-gradient(160deg, rgba(69, 10, 10, 0.34), rgba(15, 23, 42, 0.10))',
			'electric-grid' => 'linear-gradient(rgba(34, 211, 238, 0.24) 1px, transparent 1px) 0 0 / 26px 26px, linear-gradient(90deg, rgba(34, 211, 238, 0.24) 1px, transparent 1px) 0 0 / 26px 26px, radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.24), rgba(15, 23, 42, 0.22))',
			'prismatic-waves' => 'repeating-radial-gradient(circle at 18% 18%, rgba(255, 255, 255, 0.18) 0 2px, transparent 2px 18px), linear-gradient(115deg, rgba(239, 68, 68, 0.22), rgba(234, 179, 8, 0.20), rgba(34, 197, 94, 0.18), rgba(59, 130, 246, 0.22), rgba(168, 85, 247, 0.24))',
			'carbon-scanlines' => 'repeating-linear-gradient(0deg, rgba(255, 255, 255, 0.14) 0 1px, transparent 1px 5px), repeating-linear-gradient(45deg, rgba(15, 23, 42, 0.18) 0 2px, transparent 2px 8px), linear-gradient(135deg, rgba(2, 6, 23, 0.24), rgba(255, 255, 255, 0.04))',
			'cosmic-rings' => 'repeating-radial-gradient(circle at 70% 36%, transparent 0 22px, rgba(129, 140, 248, 0.22) 23px 25px, transparent 26px 46px), radial-gradient(circle at 25% 72%, rgba(236, 72, 153, 0.26), transparent 36%), linear-gradient(135deg, rgba(15, 23, 42, 0.18), transparent)',
			'laser-diagonal' => 'repeating-linear-gradient(132deg, rgba(34, 211, 238, 0.34) 0 2px, transparent 2px 18px), repeating-linear-gradient(48deg, rgba(236, 72, 153, 0.26) 0 2px, transparent 2px 26px), linear-gradient(135deg, rgba(15, 23, 42, 0.28), transparent)',
			'hologram-fog' => 'radial-gradient(circle at 12% 22%, rgba(45, 212, 191, 0.32), transparent 34%), radial-gradient(circle at 82% 18%, rgba(125, 211, 252, 0.30), transparent 32%), radial-gradient(circle at 50% 84%, rgba(216, 180, 254, 0.28), transparent 38%), repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.10) 0 1px, transparent 1px 12px)',
			'inferno-radial' => 'repeating-radial-gradient(circle at 50% 50%, rgba(251, 146, 60, 0.28) 0 6px, rgba(239, 68, 68, 0.18) 7px 14px, transparent 15px 28px), radial-gradient(circle at 50% 50%, rgba(250, 204, 21, 0.20), rgba(127, 29, 29, 0.26))',
			'toxic-matrix' => 'linear-gradient(rgba(132, 204, 22, 0.24) 1px, transparent 1px) 0 0 / 18px 18px, linear-gradient(90deg, rgba(132, 204, 22, 0.24) 1px, transparent 1px) 0 0 / 18px 18px, radial-gradient(circle at 78% 28%, rgba(34, 197, 94, 0.30), transparent 34%), linear-gradient(135deg, rgba(20, 83, 45, 0.20), transparent)',
			'violet-storm' => 'radial-gradient(circle at 18% 24%, rgba(192, 132, 252, 0.34), transparent 28%), radial-gradient(circle at 78% 70%, rgba(99, 102, 241, 0.34), transparent 36%), repeating-linear-gradient(-25deg, rgba(255, 255, 255, 0.12) 0 2px, transparent 2px 15px), linear-gradient(135deg, rgba(76, 29, 149, 0.24), transparent)',
			'deep-space' => 'radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.32) 0 1px, transparent 2px), radial-gradient(circle at 62% 18%, rgba(255, 255, 255, 0.26) 0 1px, transparent 2px), radial-gradient(circle at 82% 72%, rgba(255, 255, 255, 0.22) 0 1px, transparent 2px), radial-gradient(circle at 42% 82%, rgba(59, 130, 246, 0.30), transparent 38%), linear-gradient(135deg, rgba(15, 23, 42, 0.34), rgba(2, 6, 23, 0.14))',
			'sharp-aurora' => 'linear-gradient(115deg, transparent 0 16%, rgba(34, 211, 238, 0.30) 17% 24%, transparent 25% 38%, rgba(168, 85, 247, 0.30) 39% 48%, transparent 49% 100%), radial-gradient(circle at 74% 22%, rgba(59, 130, 246, 0.24), transparent 32%)',
			'chrome-sweep' => 'linear-gradient(115deg, rgba(255, 255, 255, 0.34) 0%, rgba(148, 163, 184, 0.12) 18%, rgba(15, 23, 42, 0.22) 34%, rgba(255, 255, 255, 0.22) 52%, rgba(59, 130, 246, 0.16) 72%, rgba(255, 255, 255, 0.10) 100%), repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.08) 0 1px, transparent 1px 8px)',
			'magma-cells' => 'radial-gradient(circle at 20% 25%, rgba(239, 68, 68, 0.34) 0 10%, transparent 12%), radial-gradient(circle at 58% 38%, rgba(249, 115, 22, 0.30) 0 12%, transparent 14%), radial-gradient(circle at 82% 78%, rgba(250, 204, 21, 0.22) 0 10%, transparent 13%), repeating-linear-gradient(45deg, rgba(127, 29, 29, 0.14) 0 6px, transparent 6px 18px)',
			'polar-beams' => 'linear-gradient(25deg, transparent 0 24%, rgba(125, 211, 252, 0.30) 25% 32%, transparent 33% 42%, rgba(45, 212, 191, 0.24) 43% 50%, transparent 51% 100%), radial-gradient(circle at 20% 80%, rgba(186, 230, 253, 0.32), transparent 34%)',
			'glitch-grid' => 'linear-gradient(rgba(236, 72, 153, 0.22) 1px, transparent 1px) 0 0 / 28px 28px, linear-gradient(90deg, rgba(34, 211, 238, 0.22) 1px, transparent 1px) 0 0 / 28px 28px, repeating-linear-gradient(0deg, transparent 0 12px, rgba(255, 255, 255, 0.10) 12px 13px, transparent 13px 22px), linear-gradient(135deg, rgba(15, 23, 42, 0.22), transparent)',
			'solar-flare' => 'radial-gradient(circle at 78% 24%, rgba(250, 204, 21, 0.46), transparent 30%), radial-gradient(circle at 68% 32%, rgba(249, 115, 22, 0.34), transparent 42%), conic-gradient(from 210deg at 75% 28%, rgba(239, 68, 68, 0.24), transparent, rgba(250, 204, 21, 0.26), transparent, rgba(239, 68, 68, 0.24))',
		);

		return isset( $backgrounds[ $style ] ) ? $backgrounds[ $style ] : '';
	}
}


add_action( 'customize_register', function( $wp_customize ) {
    // Add panel for Authica
    $wp_customize->add_panel( 'authica_panel', array(
        'title'       => __( 'Authica', 'authica' ),
        'description' => __( 'Customize the login form appearance.', 'authica' ),
        'priority'    => 160,
    ) );

    // === BACKGROUND SECTION ===
    $wp_customize->add_section( 'authica_background', array(
        'title'    => __( 'Background', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 1,
    ) );

    // Enable Background Image Checkbox
    $wp_customize->add_setting('authica_enable_bg_image', array(
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));
  
    $wp_customize->add_control('authica_enable_bg_image', array(
            'label'    => __('Enable Background Image', 'authica'),
            'section'  => 'authica_background',
            'type'     => 'checkbox',
        )
    );
  
    // Background Image Heading
    $wp_customize->add_setting('authica_heading_background_image', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_background_image', array(
            'label'    => __('Background Image', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_background',
        )
    )); 

    // Background Image Selector
    $wp_customize->add_setting('authica_bg_image', array(
        'default'           => '',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'esc_url',
    ));  
  
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'authica_bg_image',
        array(
            'section'  => 'authica_background',
            'settings' => 'authica_bg_image',
        )
    ));
  
    // Background color
    $wp_customize->add_setting('authica_bg_color', array(
        'default'           => '#ffffff',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
  
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_bg_color',
        array(
            'label'   => __('Color', 'authica'),
            'section' => 'authica_background',
        )
    ));  

	// CSS Background Style
	$wp_customize->add_setting( 'authica_css_background_style', array(
		'default'           => 'authica-default',
		'type'              => 'theme_mod',
		'transport'         => 'postMessage',
		'sanitize_callback' => 'authica_sanitize_css_background_style',
	) );

	$wp_customize->add_control( 'authica_css_background_style', array(
		'label'   => __( 'CSS Background', 'authica' ),
		'section' => 'authica_background',
		'type'    => 'select',
		'choices' => authica_get_css_background_choices(),
	) );

	// CSS Background Opacity
	$wp_customize->add_setting( 'authica_css_background_opacity', array(
		'default'           => 100,
		'type'              => 'theme_mod',
		'transport'         => 'postMessage',
		'sanitize_callback' => 'authica_sanitize_css_background_opacity',
	) );

	$wp_customize->add_control( 'authica_css_background_opacity', array(
		'label'           => __( 'CSS Background Opacity', 'authica' ),
		'section'         => 'authica_background',
		'type'            => 'range',
		'input_attrs'     => array(
			'min'  => 1,
			'max'  => 100,
			'step' => 1,
		),
		'active_callback' => function() {
			return 'none' !== get_theme_mod( 'authica_css_background_style', 'authica-default' );
		},
	) );

	// Custom CSS Background
	$wp_customize->add_setting( 'authica_custom_css_background', array(
		'default'           => '',
		'type'              => 'theme_mod',
		'transport'         => 'postMessage',
		'sanitize_callback' => 'authica_sanitize_css_background_value',
	) );

	$wp_customize->add_control( 'authica_custom_css_background', array(
		'label'           => __( 'Custom CSS Background', 'authica' ),
		'description'     => __( 'Enter a CSS background value, for example a linear-gradient(), radial-gradient(), or multiple comma-separated background layers.', 'authica' ),
		'section'         => 'authica_background',
		'type'            => 'textarea',
		'active_callback' => function() {
			return 'custom' === get_theme_mod( 'authica_css_background_style', 'authica-default' );
		},
	) );
  
    // Background Position Heading
    $wp_customize->add_setting('authica_heading_background_position', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_background_position', array(
            'label'    => __('Background Position', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_background',
        )
    )); 
  
    // Background Repeat
    $wp_customize->add_setting('authica_bg_repeat', array(
        'default'           => 'no-repeat',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_bg_repeat', array(
        'label'    => __('Repeat', 'authica'),
        'section'  => 'authica_background',
        'type'     => 'select',
        'choices'  => array(
            'no-repeat' => 'no-repeat',
            'repeat'    => 'repeat',
            'repeat-x'  => 'repeat-x',
            'repeat-y'  => 'repeat-y',
        ),
    ));

    // Background Position
    $wp_customize->add_setting('authica_bg_position', array(
        'default'           => 'center',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_bg_position', array(
        'label'    => __('Position', 'authica'),
        'section'  => 'authica_background',
        'type'     => 'select',
        'choices'  => array(
            'left top'      => 'left top',
            'left center'   => 'left center',
            'left bottom'   => 'left bottom',
            'center top'    => 'center top',
            'center'        => 'center',
            'center bottom' => 'center bottom',
            'right top'     => 'right top',
            'right center'  => 'right center',
            'right bottom'  => 'right bottom',
        ),
    ));

    // Background Size
    $wp_customize->add_setting('authica_bg_size', array(
        'default'           => 'cover',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_bg_size', array(
        'label'    => __('Image Size', 'authica'),
        'section'  => 'authica_background',
        'type'     => 'select',
        'choices'  => array(
            'cover'    => 'cover',
            'contain'  => 'contain',
            'auto'     => 'auto',
        ),
    ));

    // Background Overlay Heading
    $wp_customize->add_setting('authica_heading_background_style', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_background_style', array(
            'label'    => __('Background Overlay', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_background',
        )
    )); 
  
  	// Background Overlay Style Dropdown
    $wp_customize->add_setting('authica_overlay_style', array(
        'default'           => 'fade-bottom',
        'type'              => 'theme_mod',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('authica_overlay_style', [
        'type' => 'select',
        'label' => 'Style',
        'section' => 'authica_background',
        'choices' => [
            'none'			 => 'No Overlay',
            'solid'          => __('Solid Color', 'authica'),
            'fade-left'      => __('Fade Left', 'authica'),
            'fade-right'     => __('Fade Right', 'authica'),
    	    'fade-top'       => __('Fade Top', 'authica'),
            'fade-bottom'    => __('Fade Bottom', 'authica'),
            'fade-diagonal'  => __('Fade Diagonal', 'authica'),
            'radial-focus'   => __('Radial Focus', 'authica'),
        ]
    ]);
  
  	// Background Color Overlay picker 
    $wp_customize->add_setting('authica_bg_overlay_color', [
        'default'           => '#ffffff',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_bg_overlay_color',
        [
            'label'   => __('Color', 'authica'),
            'section' => 'authica_background',
        ]
    ));

	// Background Color Overlay Opacity Slider
    $wp_customize->add_setting('authica_bg_overlay_opacity', [
        'default'           => 0.2,
        'transport'         => 'postMessage',
        'sanitize_callback' => function($val) {
            $val = floatval($val);
            return ($val >= 0 && $val <= 1) ? $val : 1;
        },
    ]);

    $wp_customize->add_control('authica_bg_overlay_opacity', [
        'type'        => 'range',
        'label'       => __('Opacity', 'authica'),
        'section'     => 'authica_background',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ],
    ]);

    // Background Animations Heading
    $wp_customize->add_setting('authica_heading_background_animations', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_background_animations', array(
            'label'    => __('Background Animations', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_background',
        )
    )); 
  
    // Background Animations
    $wp_customize->add_setting('authica_bg_animation_style', array(
        'default'           => 'none',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_bg_animation_style', array(
        'section'  => 'authica_background',
        'type'     => 'select',
        'choices'  => array(
            'none'     => 'None',
            'zoom'     => 'Slow Zoom',
            'pan'      => 'Pan (Parallax)',
            'gradient' => 'Gradient Shift',
			'pan-horizontal'   => 'Pan Horizontal',
        ),
    ));

    $wp_customize->add_setting('authica_bg_animation_note', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize,
        'authica_bg_animation_note',
        array(
            'section' => 'authica_background',
            'text'    => __( 'Background Animation applies only to the background image, not to the CSS background.', 'authica' ),
        )
    ));

    // === LOGIN FORM ===
    $wp_customize->add_section( 'authica_login_form', array(
        'title'    => __( 'Form Style', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 2,
    ) );

    // Login Form Size Heading
    $wp_customize->add_setting('authica_heading_loginform_size', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_loginform_size', array(
            'label'    => __('Form Size and Possition', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_form',
        )
    )); 

    // Login form width
    $wp_customize->add_setting('authica_form_width', array(
        'default'           => 300,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ));

    $wp_customize->add_control('authica_form_width', array(
        'label'    => __('Width', 'authica'),
        'section'  => 'authica_login_form',
        'type'     => 'range',
        'input_attrs' => array(
            'min' => 200,
            'max' => 800,
            'step' => 1,
        ),
    ));  

    // Login form padding
    $wp_customize->add_setting('authica_form_padding_all', array(
        'default'           => 30,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'authica_form_padding_all', array(
        'label'    => __('Padding', 'authica'). '&nbsp;&nbsp;&nbsp;⬅️➡️⬆️⬇️',
        'section'  => 'authica_login_form',
        'settings' => 'authica_form_padding_all',
        'type'     => 'range',
        'input_attrs' => array(
            'min'  => 2,
            'max'  => 100,
            'step' => 1,
        ),
    )));

    // Form Horizontal offset slider (-400px .. 400px)
    $wp_customize->add_setting('authica_form_offset_percent', [
        'default'           => 0,
        'transport'         => 'postMessage',
        'sanitize_callback' => function($v){
            $v = (int)$v;
            if ($v < -100) $v = -100;
            if ($v >  100) $v =  100;
            return $v;
        },
    ]);

    $wp_customize->add_control('authica_form_offset_percent', [
        'type'        => 'range',
        'section'     => 'authica_login_form', // your section
        'label'       => __('Position', 'authica'). '&nbsp;&nbsp;&nbsp;⬅️➡️',
        'input_attrs' => ['min' => -100, 'max' => 100, 'step' => 1],
    ]);  
  
    // Login Form Overlay Heading
    $wp_customize->add_setting('authica_heading_form_overlay', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_overlay', array(
            'label'    => __('Form Overlay', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_form',
        )
    ));
  
   // Login Form Overlay Style
    $wp_customize->add_setting('authica_form_overlay_style', array(
        'default'           => 'fade-bottom',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));
  
    $wp_customize->add_control('authica_form_overlay_style', array(
        'label'    => __('Style', 'authica'),
        'section'  => 'authica_login_form',
        'settings' => 'authica_form_overlay_style',
        'type'     => 'select',
        'choices'  => array(
            'none'           => __('None', 'authica'),
            'solid'          => __('Solid Color', 'authica'),
            'fade-left'      => __('Fade Left', 'authica'),
            'fade-right'     => __('Fade Right', 'authica'),
    	    'fade-top'       => __('Fade Top', 'authica'),
            'fade-bottom'    => __('Fade Bottom', 'authica'),
            'fade-diagonal'  => __('Fade Diagonal', 'authica'),
            'radial-focus'   => __('Radial Focus', 'authica'),
        ),
    ));

    // Login Form Overlay Color
    $wp_customize->add_setting('authica_form_overlay_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage', 
    ));
  
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_form_overlay_color',
        array(
            'label'    => __('Color', 'authica'),
            'section'  => 'authica_login_form',
            'settings' => 'authica_form_overlay_color',
        )
    ));

    // Overlay Opacity (transparency)
    $wp_customize->add_setting('authica_form_overlay_opacity', array(
        'default'           => 0.24,
        'type'              => 'theme_mod',
        'sanitize_callback' => 'authica_absfloat',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_form_overlay_opacity', array(
        'label'       => __('Opacity', 'authica'),
        'section'     => 'authica_login_form',
        'settings'    => 'authica_form_overlay_opacity',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ),
    ));

    // Glass Blur (backdrop filter)
    $wp_customize->add_setting( 'authica_form_blur_strength', array(
        'default'           => 4,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_form_blur_strength', array(
        'label'       => __('Glass Effect', 'authica'),
        'section'     => 'authica_login_form',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 40,
            'step' => 1,
        ),
    ));

    // Corner Radius (per-corner)
    // Keep legacy value (authica_form_border_radius) as a fallback default for all corners.
    $authica_form_radius_default_tl = absint( get_theme_mod( 'authica_form_border_radius', 16 ) );
    $authica_form_radius_default_tr = absint( get_theme_mod( 'authica_form_border_radius', 50 ) );
    $authica_form_radius_default_br = absint( get_theme_mod( 'authica_form_border_radius', 16 ) );
    $authica_form_radius_default_bl = absint( get_theme_mod( 'authica_form_border_radius', 50 ) );

    $wp_customize->add_setting( 'authica_form_border_radius_tl', array(
        'default'           => $authica_form_radius_default_tl,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'authica_form_border_radius_tl', array(
        'type'        => 'range',
        'section'     => 'authica_login_form',
        'label'       => __( 'Corner Radius (Top Left)', 'authica' ),
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 64,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_form_border_radius_tr', array(
        'default'           => $authica_form_radius_default_tr,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'authica_form_border_radius_tr', array(
        'type'        => 'range',
        'section'     => 'authica_login_form',
        'label'       => __( 'Corner Radius (Top Right)', 'authica' ),
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 64,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_form_border_radius_br', array(
        'default'           => $authica_form_radius_default_br,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'authica_form_border_radius_br', array(
        'type'        => 'range',
        'section'     => 'authica_login_form',
        'label'       => __( 'Corner Radius (Bottom Right)', 'authica' ),
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 64,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_form_border_radius_bl', array(
        'default'           => $authica_form_radius_default_bl,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'authica_form_border_radius_bl', array(
        'type'        => 'range',
        'section'     => 'authica_login_form',
        'label'       => __( 'Corner Radius (Bottom Left)', 'authica' ),
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 64,
            'step' => 1,
        ),
    ) );

    // Overlay Shadows Heading
    $wp_customize->add_setting('authica_heading_shadows', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_shadows', array(
            'label'    => __('Overlay Shadows', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_form',
        )
    ));
    
    // Login Form Shadow Color
    $wp_customize->add_setting('authica_form_shadow_color', [
        'default'   => '#000000',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_form_shadow_color', [
        'label'    => __('Color', 'authica'),
        'section'  => 'authica_login_form',
        'settings' => 'authica_form_shadow_color',
    ]));  
  
    // Login Form Shadow Size
    $wp_customize->add_setting('authica_form_shadow_size', [
        'default'   => 20,
        'transport' => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control('authica_form_shadow_size', [
        'label'       => __('Size', 'authica'),
        'section'     => 'authica_login_form',
        'type'        => 'range',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 50,
            'step' => 1,
        ],
    ]);

    // Login Form Shadow Opacity
    $wp_customize->add_setting('authica_form_shadow_opacity', array(
        'default'           => 0.3,
        'type'              => 'theme_mod',
        'sanitize_callback' => 'authica_absfloat',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_form_shadow_opacity', array(
        'label'       => __('Opacity', 'authica'),
        'section'     => 'authica_login_form',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ),
    ));

    // Overlay Border Heading
    $wp_customize->add_setting('authica_heading_overlay_border', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_overlay_border', array(
            'label'    => __('Overlay Border', 'authica'),
            'type'     => 'hidden',
            'section'  => 'authica_login_form',
        )
    ));

    // Login Form Border Color
    $wp_customize->add_setting('authica_form_overlay_border_color', [
        'default'           => '#ffffff',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_form_overlay_border_color', [
        'label'    => __('Color', 'authica'),
        'section'  => 'authica_login_form',
        'settings' => 'authica_form_overlay_border_color',
    ]));

    // Login Form Border Size
    $wp_customize->add_setting('authica_form_overlay_border_size', [
        'default'           => 1,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control('authica_form_overlay_border_size', [
        'label'       => __('Size', 'authica'),
        'section'     => 'authica_login_form',
        'type'        => 'range',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 20,
            'step' => 1,
        ],
    ]);

    // Login Form Border Opacity
    $wp_customize->add_setting('authica_form_overlay_border_opacity', array(
        'default'           => 0.5,
        'type'              => 'theme_mod',
        'sanitize_callback' => 'authica_absfloat',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_form_overlay_border_opacity', array(
        'label'       => __('Opacity', 'authica'),
        'section'     => 'authica_login_form',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ),
    ));

    // Login Form Animatiom Heading
    $wp_customize->add_setting('authica_heading_form_animations', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_animations', array(
            'label'    => __('Form Animations', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_form',
        )
    ));
  
  	// Form Animations
    $wp_customize->add_setting('authica_form_animation_style', array(
        'default'           => 'fade-in',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_form_animation_style', array(
        'section'  => 'authica_login_form',
        'type'     => 'select',
        'choices'  => array(
            'none'        => 'None',
            'fade-in'     => 'Fade In',
            'form-slideup'=> 'Slide Up',
            'form-blur'   => 'Form Blur Fade',
        ),
    ));

    // === LOGO SECTION ===
    $wp_customize->add_section( 'authica_logo', array(
        'title'    => __( 'Form Logo', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 3,
    ) );

  	// Show Logo Checkbox
    $wp_customize->add_setting( 'authica_show_logo', array(
        'default'           => true,
        'transport'         => 'postMessage', 
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );

    $wp_customize->add_control( 'authica_show_logo', array(
        'label'    => __( 'Show Logo', 'authica' ),
        'section'  => 'authica_logo',
        'type'     => 'checkbox',
    ) );

    // Logo Image Heading
    $wp_customize->add_setting('authica_heading_logo_image', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_logo_image', array(
            'label'    => __('Logo Image and size', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_logo',
        )
    )); 
  
  	// Select Logo Image
    $wp_customize->add_setting( 'authica_logo_image', array(
        'default'           => '',
        'transport'         => 'postMessage', 
        'sanitize_callback' => 'esc_url_raw', 
    ) );

    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'authica_logo_image', array(
        'section'  => 'authica_logo',
        'settings' => 'authica_logo_image',
    ) ) );
  
    // Logo Size Slider
    $wp_customize->add_setting( 'authica_logo_size', array(
        'default'           => 100,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( 'authica_logo_size', array(
        'type'        => 'range',
      	'label'       => __('Size', 'authica'),
        'section'     => 'authica_logo',
        'input_attrs' => array(
            'min'  => 32,
            'max'  => 600,
            'step' => 1,
        ),
    ) );
  
    // Logo Margin Slider
    $wp_customize->add_setting( 'authica_logo_margin', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage', 
    ) );

    $wp_customize->add_control( 'authica_logo_margin', array(
        'type'        => 'range',
        'label'		  => __('Margin', 'authica') . '&nbsp;&nbsp;&nbsp;⬆️⬇️',
        'section'     => 'authica_logo',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ),
    ) );
  
	// Logo Padding Slider
    $wp_customize->add_setting( 'authica_logo_padding_bottom', array(
        'default'           => 24,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage', 
    ) );

    $wp_customize->add_control( 'authica_logo_padding_bottom', array(
        'label'       => __( 'Padding', 'authica' ) . '&nbsp;&nbsp;&nbsp;⬇️',
        'section'     => 'authica_logo',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ),
    ) );

    // Logo Shadows Heading
    $wp_customize->add_setting('authica_heading_logo_shadows', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_logo_shadows', array(
            'label'    => __('Logo Shadows', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_logo',
        )
    )); 
  
    // Logo Shadow Size
    $wp_customize->add_setting( 'authica_logo_shadow', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage', 
    ) );

    $wp_customize->add_control( 'authica_logo_shadow', array(
        'type'        => 'range',
        'label'       => __( 'Size', 'authica' ),
        'section'     => 'authica_logo',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ),
    ) );

    // Logo Shadow Opacity
    $wp_customize->add_setting( 'authica_logo_shadow_opacity', array(
        'default'           => 0.3,
        'sanitize_callback' => function( $value ) {
            return is_numeric($value) && $value >= 0 && $value <= 1 ? floatval($value) : 0.3;
        },
        'transport'         => 'postMessage',
    ) );
  
    $wp_customize->add_control( 'authica_logo_shadow_opacity', array(
        'type'        => 'range',
        'label'       => __( 'Opacity', 'authica' ),
        'section'     => 'authica_logo',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ),
    ) );
  
    // Logo Shadow Color
    $wp_customize->add_setting( 'authica_logo_shadow_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'authica_logo_shadow_color', array(
        'label'    => __( 'Color', 'authica' ),
        'section'  => 'authica_logo',
        'settings' => 'authica_logo_shadow_color',
    ) ) );

    // Favicon Heading
    $wp_customize->add_setting('authica_heading_logo_favicon', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_logo_favicon', array(
            'label'    => __('Favicon', 'authica'),
            'type'     => 'hidden',
            'section'  => 'authica_logo',
        )
    )); 

	// Favico description  
    $wp_customize->add_setting('authica_custom_favicon_note', [
        'sanitize_callback' => '__return_empty_string',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize, 'authica_custom_favicon_note', [
            'section'  => 'authica_logo',
            'settings' => 'authica_custom_favicon_note',
            'label'    => '', // optional
            'text'     => '<ul class="authica-sc-list">
                             <li>Image will appear in the browser tab for the login page. Use ICO, PNG, or SVG.</li>
                           </ul>',
        ]
    )); 
  
    // Favicon (Site Icon)
    $wp_customize->add_setting('authica_site_icon', array(
        'type'              => 'theme_mod',
        'sanitize_callback' => 'absint',
    ));

    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'authica_site_icon', array(
        'section'  => 'authica_logo',
        'mime_type' => 'image',
    )));

    // Setting: Use favicon site-wide
    $wp_customize->add_setting('authica_favicon_global', array(
        'default'           => false,
        'type'              => 'theme_mod',
      	'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));

    $wp_customize->add_control('authica_favicon_global', array(
        'label'    => __('Use this favicon site-wide', 'authica'),
        'section'  => 'authica_logo',
        'type'     => 'checkbox',
    ));
  
    // === Title ===
    $wp_customize->add_section('authica_title', array(
        'title'    => __('Form Title', 'authica'),
        'priority' => 4,
        'panel'    => 'authica_panel',
    ));
  
    // Show Title text checkbox
    $wp_customize->add_setting( 'authica_show_title', array(
        'default'           => false,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );
  
    $wp_customize->add_control( 'authica_show_title', array(
        'label'    => __( 'Show Title Text', 'authica' ),
        'section'  => 'authica_title',
        'type'     => 'checkbox',
    ) );
  
    // Title text and size Heading
    $wp_customize->add_setting('authica_heading_title_text', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_title_text', array(
            'label'    => __('Title Text and Size', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_title',
        )
    ));
  
    // Custom Title Text
    $wp_customize->add_setting( 'authica_title_text', array(
        'default'           => 'Authica',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'authica_title_text', array(
        'type'     => 'text',
        'section'  => 'authica_title',
        'settings' => 'authica_title_text',
    ) );
  
    // Start row B I U
    $wp_customize->add_setting('authica_title_style_row_start', array(
        'sanitize_callback' => '__return_false',
    ));
    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize,
        'authica_title_style_row_start',
        array(
            'section'     => 'authica_title',
            'settings'    => [],
            'type'        => 'hidden',
            'description' => '<div class="authica-title-style-row">',
        )
    ));

    // Bold checkbox
    $wp_customize->add_setting('authica_title_bold', array(
        'default'           => false,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));
    $wp_customize->add_control('authica_title_bold', array(
        'label'    => __('Bold', 'authica'),
        'section'  => 'authica_title',
        'type'     => 'checkbox',
    ));

    // Italic checkbox
    $wp_customize->add_setting('authica_title_italic', array(
        'default'           => false,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));
    $wp_customize->add_control('authica_title_italic', array(
        'label'    => __('Italic', 'authica'),
        'section'  => 'authica_title',
        'type'     => 'checkbox',
    ));

    // Underline checkbox
    $wp_customize->add_setting('authica_title_underline', array(
        'default'           => false,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));
    $wp_customize->add_control('authica_title_underline', array(
        'label'    => __('Underline', 'authica'),
        'section'  => 'authica_title',
        'type'     => 'checkbox',
    ));

    // End row B I U
    $wp_customize->add_setting('authica_title_style_row_end', array(
        'sanitize_callback' => '__return_false',
    ));
    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize,
        'authica_title_style_row_end',
        array(
            'section'     => 'authica_title',
            'settings'    => [],
            'type'        => 'hidden',
            'description' => '</div>',
        )
    ));

    // Title Text Font Dropdown
    $wp_customize->add_setting('authica_title_font_family', [
        'default' => 'Arial',
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_title_font_family', [
        'label' => __('Font Family', 'authica'),
        'type' => 'select',
        'section' => 'authica_title',
        'choices' => authica_get_combined_font_labels_for_control(),
    ]);

    // Title Text Color
    $wp_customize->add_setting( 'authica_title_color', array(
        'default'           => '#444444',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'authica_title_color', array(
        'label'    => __( 'Text Color', 'authica' ),
        'section'  => 'authica_title',
        'settings' => 'authica_title_color',
    ) ) );
  
    // Title Text Size
    $wp_customize->add_setting( 'authica_title_size', array(
        'default'           => 24,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( 'authica_title_size', array(
        'label'       => __( 'Size', 'authica' ),
        'section'     => 'authica_title',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 10,
            'max'  => 60,
            'step' => 1,
        ),
    ) );
  

    // Title Text Line Height (unitless)
    $wp_customize->add_setting( 'authica_title_line_height', array(
        'default'           => 1.4,
        'transport'         => 'postMessage',
        'sanitize_callback' => static function ( $v ) {
            $f = floatval( $v );
            if ( ! is_finite( $f ) || $f <= 0 ) {
                $f = 1.4;
            }
            if ( $f < 0.9 ) {
                $f = 0.9;
            }
            if ( $f > 2.2 ) {
                $f = 2.2;
            }
            return round( $f, 1 );
        },
    ) );

    $wp_customize->add_control( 'authica_title_line_height', array(
        'label'       => __( 'Line Height', 'authica' ),
        'section'     => 'authica_title',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0.9,
            'max'  => 2.2,
            'step' => 0.1,
        ),
    ) );


	// Title Text Margin
    $wp_customize->add_setting( 'authica_title_margin_all', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );

      $wp_customize->add_control( 'authica_title_margin_all', array(
          'label'       => __( 'Margin', 'authica' ) . '&nbsp;&nbsp;&nbsp;⬆️⬇️',
          'section'     => 'authica_title',
          'type'        => 'range',
          'input_attrs' => array(
              'min'  => 0,
              'max'  => 100,
              'step' => 1,
          ),
      ) );

    // Title Text Padding Bottom
    $wp_customize->add_setting( 'authica_title_padding_bottom', array(
        'default'           => 24,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );
  
    $wp_customize->add_control( 'authica_title_padding_bottom', array(
        'label'       => __( 'Padding', 'authica' ) . '&nbsp;&nbsp;&nbsp;⬇️',
        'section'     => 'authica_title',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 200,
            'step' => 1,
        ),
    ) );

    // Title Shadows Heading
    $wp_customize->add_setting('authica_heading_title_shadows', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_title_shadows', array(
            'label'    => __('Title Shadows', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_title',
        )
    )); 
  
    // Title Text Shadow Size
    $wp_customize->add_setting( 'authica_title_shadow_size', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( 'authica_title_shadow_size', array(
        'label'       => __( 'Size', 'authica' ),
        'section'     => 'authica_title',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 30,
            'step' => 1,
        ),
    ) );

    // Title Text Shadow Opacity
    $wp_customize->add_setting( 'authica_title_shadow_opacity', array(
        'default'           => 0.3,
        'sanitize_callback' => function( $value ) {
            return is_numeric($value) && $value >= 0 && $value <= 1 ? floatval($value) : 0.3;
        },
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( 'authica_title_shadow_opacity', array(
        'label'       => __( 'Opacity', 'authica' ),
        'section'     => 'authica_title',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ),
    ) );
  
    // Title Text Shadow Color
    $wp_customize->add_setting( 'authica_title_shadow_color', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'authica_title_shadow_color', array(
        'label'    => __( 'Color', 'authica' ),
        'section'  => 'authica_title',
        'settings' => 'authica_title_shadow_color',
    ) ) );

    // Title Login Page Title Heading
    $wp_customize->add_setting('authica_heading_title_login', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => 'Login',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_title_login', array(
            'label'    => __('Login Page Title', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_title',
        )
    )); 

    // Login pahe title note
    $wp_customize->add_setting('authica_page_title_note', [
        'sanitize_callback' => '__return_empty_string',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize, 'authica_page_title_note', [
            'section'  => 'authica_title',
            'settings' => 'authica_page_title_note',
            'label'    => '',
            'text'     => '<ul class="authica-sc-list">
                             <li>Text shown in the browser tab (HTML title tag).</li>
                           </ul>',
        ]
    ));
  
    // Title text shown in the browser tab
    $wp_customize->add_setting('authica_page_title', array(
        'default'           => 'Login',
        'type'              => 'theme_mod',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_page_title', array(
        'section'     => 'authica_title',
        'type'        => 'text',
    ));  

    // Site name after title text shown in the browser tab
    $wp_customize->add_setting('authica_title_include_site_name', array(
        'default'           => false,
        'type'              => 'theme_mod',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_title_include_site_name', array(
        'label'       => __('Adds your site name after the login page title. Example: "Login – MySiteName"', 'authica'),
        'section'     => 'authica_title',
        'type'        => 'checkbox',
    ));  

	// === Login Form Text
    $wp_customize->add_section( 'authica_login_form_text', array(
        'title'    => __( 'Form Text', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 5,
    ) );

    // Login Form Text Heading
    $wp_customize->add_setting('authica_heading_loginform_text', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_loginform_text', array(
            'label'    => __('Form Text and Size', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_form_text',
        )
    )); 

    // Form text font chooser
    $wp_customize->add_setting('authica_form_text_font', [
        'default' => 'Arial',
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_form_text_font', [
        'label' => __('Font Family', 'authica'),
        'type' => 'select',
        'section' => 'authica_login_form_text',
        'choices' => authica_get_combined_font_labels_for_control(),
    ]);

    // Form text color
    $wp_customize->add_setting('authica_form_text_color', [
        'default' => '#444444',
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_form_text_color', [
        'label' => __('Color', 'authica'),
        'section' => 'authica_login_form_text',
    ]));
  
    // Form text size
    $wp_customize->add_setting('authica_form_text_size', [
        'default' => 12,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_form_text_size', [
        'label' => __('Size', 'authica'),
        'type' => 'range',
        'section' => 'authica_login_form_text',
        'input_attrs' => [
            'min' => 10,
            'max' => 36,
            'step' => 1,
        ],
    ]);

    // Text Heading
    $wp_customize->add_setting('authica_heading_form_text_shadows', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_text_shadows', array(
            'label'    => __('Text Shadows', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_form_text',
        )
    ));
  
    // Form text shadow size
    $wp_customize->add_setting('authica_form_text_shadow_size', [
        'default' => 0,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_form_text_shadow_size', [
        'label' => __('Size', 'authica'),
        'type' => 'range',
        'section' => 'authica_login_form_text',
        'input_attrs' => [
            'min' => 0,
            'max' => 10,
            'step' => 1,
        ],
    ]);

    // Form text shadow opacity
    $wp_customize->add_setting('authica_form_text_shadow_opacity', [
        'default' => 0,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_form_text_shadow_opacity', [
        'label' => __('Opacity', 'authica'),
        'type' => 'range',
        'section' => 'authica_login_form_text',
        'input_attrs' => [
            'min' => 0,
            'max' => 1,
            'step' => 0.05,
        ],
    ]);

    // Form text shadow color
    $wp_customize->add_setting('authica_form_text_shadow_color', [
        'default' => '#000000',
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_form_text_shadow_color', [
        'label' => __('Color', 'authica'),
        'section' => 'authica_login_form_text',
    ]));
  
    // === FORM INPUTS ===  
    $wp_customize->add_section('authica_form_inputs', array(
        'title' => __('Form Inputs', 'authica'),
        'panel' => 'authica_panel',
        'priority' => 6,
    ));

    // Input Text Heading
    $wp_customize->add_setting('authica_heading_input_text', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_input_text', array(
            'label'    => __('Input Text', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_form_inputs',
        )
    ));

    // Font dropdown
    $wp_customize->add_setting('authica_input_font', array(
        'default'           => 'Arial',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control('authica_input_font', array(
        'label'    => __('Font Family', 'authica'),
        'section'  => 'authica_form_inputs',
        'type'     => 'select',
        'choices'  => authica_get_combined_font_labels_for_control(),
    ));

    // Font size slider
    $wp_customize->add_setting('authica_input_font_size', array(
        'default'           => 12,
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'authica_input_font_size', array(
        'label'    => __('Font Size', 'authica'),
        'section'  => 'authica_form_inputs',
        'type'     => 'range',
        'input_attrs' => array(
            'min' => 8,
            'max' => 32,
            'step' => 1,
        ),
    )));

    // Font offset
    $wp_customize->add_setting('authica_input_padding_bottom', array(
        'default'           => 11,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('authica_input_padding_bottom', array(
        'label'       => __('Font Offset', 'authica'),
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 40,
            'step' => 1,
        ),
    ));

    // Placeholder color
    $wp_customize->add_setting('authica_input_placeholder_color', array(
        'default'           => '#888888',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_input_placeholder_color', array(
        'label'    => __('Placeholder Text Color', 'authica'),
        'section'  => 'authica_form_inputs',
    )));

    // Input text color
    $wp_customize->add_setting('authica_input_text_color', array(
        'default'           => '#444444',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_input_text_color', array(
        'label'    => __('Text Color', 'authica'),
        'section'  => 'authica_form_inputs',
    )));

    // Input background color
    $wp_customize->add_setting('authica_input_bg_color', array(
        'default'           => '#ffffff',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_input_bg_color', array(
        'label'    => __('Background Color', 'authica'),
        'section'  => 'authica_form_inputs',
    )));
  
 	// Disable Remember me checkbox
    $wp_customize->add_setting('authica_disable_remember_me', [
        'default'           => false,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control('authica_disable_remember_me', [
        'type'    => 'checkbox',
        'label'   => __('Disable "Remember Me"', 'authica'),
        'section' => 'authica_form_inputs', // <-- your section!
    ]);  
  
    // Input Borders Heading
    $wp_customize->add_setting('authica_heading_input_borders', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_input_borders', array(
            'label'    => __('Input Borders', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_form_inputs',
        )
    ));

    // Border color (empty)
    $wp_customize->add_setting('authica_input_border_empty', array(
        'default'           => '#1e73be',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_input_border_empty', array(
        'label'    => __('Color (Empty)', 'authica'),
        'section'  => 'authica_form_inputs',
    )));

    // Border color (filled)
    $wp_customize->add_setting('authica_input_border_filled', array(
        'default'           => '#59d600',
        'transport'         => 'postMessage',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'authica_input_border_filled', array(
        'label'    => __('Color (Filled)', 'authica'),
        'section'  => 'authica_form_inputs',
    )));

    // Border Thickness Slider
    $wp_customize->add_setting('authica_input_border_width', [
        'default'           => 1,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'authica_input_border_width', [
        'label'       => __('Thickness', 'authica'),
        'section'     => 'authica_form_inputs',
        'settings'    => 'authica_input_border_width',
        'type'        => 'range',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 10,
            'step' => 1,
        ],
    ]));  

    // Imputbox Dimensions Heading
    $wp_customize->add_setting('authica_heading_input_dimensions', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_input_dimensions', array(
            'label'    => __('Input Dimensions', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_form_inputs',
        )
    ));
  
    // Input Height Slider
    $wp_customize->add_setting('authica_input_height', array(
        'default'           => 32,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('authica_input_height', array(
        'label'       => __('Height', 'authica'),
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 24,
            'max' => 80,
            'step' => 1,
        ),
    ));

    // Input Border Radius (per-corner)
    // Keep legacy value (authica_input_border_radius) as a fallback for upgraded installs.
    $authica_input_radius_legacy     = get_theme_mod( 'authica_input_border_radius', false );
    $authica_input_radius_has_legacy = false !== $authica_input_radius_legacy && '' !== $authica_input_radius_legacy && null !== $authica_input_radius_legacy;

    $wp_customize->add_setting( 'authica_input_border_radius_tl', array(
        'default'           => $authica_input_radius_has_legacy ? absint( $authica_input_radius_legacy ) : 4,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'authica_input_border_radius_tl', array(
        'label'       => __( 'Corner Radius (Top Left)', 'authica' ),
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 32,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_input_border_radius_tr', array(
        'default'           => $authica_input_radius_has_legacy ? absint( $authica_input_radius_legacy ) : 15,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'authica_input_border_radius_tr', array(
        'label'       => __( 'Corner Radius (Top Right)', 'authica' ),
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 32,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_input_border_radius_br', array(
        'default'           => $authica_input_radius_has_legacy ? absint( $authica_input_radius_legacy ) : 4,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'authica_input_border_radius_br', array(
        'label'       => __( 'Corner Radius (Bottom Right)', 'authica' ),
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 32,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_input_border_radius_bl', array(
        'default'           => $authica_input_radius_has_legacy ? absint( $authica_input_radius_legacy ) : 15,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'authica_input_border_radius_bl', array(
        'label'       => __( 'Corner Radius (Bottom Left)', 'authica' ),
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 32,
            'step' => 1,
        ),
    ) );

    // Input Margin
    $wp_customize->add_setting('authica_input_margin_bottom', [
        'default'           => 8,
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'authica_input_margin_bottom', [
        'label'       => __('Margin', 'authica'). '&nbsp;&nbsp;&nbsp;⬇️',
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 48,
            'step' => 1,
        ],
    ]));
 
    // Pasword Eye Heading
    $wp_customize->add_setting('authica_heading_input_eye', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_input_eye', array(
            'label'    => __('Eye Icon', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_form_inputs',
        )
    ));
 
    // Eye Icon Size
    $wp_customize->add_setting('authica_eye_icon_size', [
        'default'           => 18,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('authica_eye_icon_size', [
        'label'       => __('Size', 'authica'),
        'section'     => 'authica_form_inputs',
        'type'        => 'range',
        'input_attrs' => [
            'min'  => 12,
            'max'  => 40,
            'step' => 1,
        ],
    ]);

    // Eye Icon Color
    $wp_customize->add_setting('authica_eye_icon_color', [
        'default'           => '#0066bf',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_eye_icon_color',
        [
            'label'    => __('Color', 'authica'),
            'section'  => 'authica_form_inputs',
        ]
    ));
  
    // === BUTTON STYLE ===
    $wp_customize->add_section( 'authica_login_button', array(
        'title'    => __( 'Form Buttons', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 7,
    ) );

    // Login Button Text Heading
    $wp_customize->add_setting('authica_heading_login_button_text', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_login_button_text', array(
            'label'    => __('Button Text', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_button',
        )
    ));

    // Login Button Font Family
    $wp_customize->add_setting( 'authica_button_font_family', array(
        'default'           => 'Arial',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'authica_button_font_family', array(
        'label'    => __( 'Font Family', 'authica' ),
        'section'  => 'authica_login_button',
        'type'     => 'select',
        'choices'  => authica_get_combined_font_labels_for_control(),
    ) );
  
    // Button Start row B I U
    $wp_customize->add_setting('authica_button_style_row_start', array(
        'sanitize_callback' => '__return_false',
    ));
    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize,
        'authica_button_style_row_start',
        array(
            'section'     => 'authica_login_button',
            'settings'    => [],
            'type'        => 'hidden',
            'description' => '<div class="authica-title-style-row">',
        )
    ));

    // Bold checkbox
    $wp_customize->add_setting('authica_button_bold', array(
        'default'           => false,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));
    $wp_customize->add_control('authica_button_bold', array(
        'label'    => __('Bold', 'authica'),
        'section'  => 'authica_login_button',
        'type'     => 'checkbox',
    ));

    // Italic checkbox
    $wp_customize->add_setting('authica_button_italic', array(
        'default'           => false,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));
    $wp_customize->add_control('authica_button_italic', array(
        'label'    => __('Italic', 'authica'),
        'section'  => 'authica_login_button',
        'type'     => 'checkbox',
    ));

    // Underline checkbox
    $wp_customize->add_setting('authica_button_underline', array(
        'default'           => false,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'rest_sanitize_boolean',
    ));
    $wp_customize->add_control('authica_button_underline', array(
        'label'    => __('Underline', 'authica'),
        'section'  => 'authica_login_button',
        'type'     => 'checkbox',
    ));

    // Button End row B I U
    $wp_customize->add_setting('authica_button_style_row_end', array(
        'sanitize_callback' => '__return_false',
    ));
    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize,
        'authica_button_style_row_end',
        array(
            'section'     => 'authica_login_button',
            'settings'    => [],
            'type'        => 'hidden',
            'description' => '</div>',
        )
    ));
 
    // Login Button Text Color
    $wp_customize->add_setting( 'authica_button_text_color', array(
        'default'           => '#ffffff',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize, 'authica_button_text_color', array(
            'label'    => __( 'Text Color', 'authica' ),
            'section'  => 'authica_login_button',
            'settings' => 'authica_button_text_color',
        )
    ) );

    // Login Button Text Size
    $wp_customize->add_setting( 'authica_button_text_size', array(
        'default'           => 14,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'authica_button_text_size', array(
        'label'       => __( 'Size', 'authica' ),
        'section'     => 'authica_login_button',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 8,
            'max'  => 48,
            'step' => 1,
        ),
    ) );

    // Login Button Text Offset
    $wp_customize->add_setting('authica_button_text_vertical_offset', array(
        'default'           => 0,
        'sanitize_callback' => 'authica_sanitize_integer',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_button_text_vertical_offset', array(
        'type'        => 'range',
        'label'       => __('Offset', 'authica'),
        'section'     => 'authica_login_button', 
        'input_attrs' => array(
            'min'   => -30,
            'max'   => 30,
            'step'  => 1,
        ),
    ));
  
    // Login Button Dimensions Heading
    $wp_customize->add_setting('authica_heading_login_button_dimensions', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_login_button_dimensions', array(
            'label'    => __('Button Dimensions', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_button',
        )
    ));
  
    // Login Button Button width
    $wp_customize->add_setting('authica_button_width_percent', [
        'default'           => 60,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('authica_button_width_percent', [
        'label'       => __('Width', 'authica'),
        'section'     => 'authica_login_button',
        'type'        => 'range',
        'input_attrs' => [
            'min' => 10,
            'max' => 100,
            'step' => 1,
        ],
    ]);

    // Login Button Button height
    $wp_customize->add_setting('authica_button_height_px', [
        'default'           => 32,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ]);
    $wp_customize->add_control('authica_button_height_px', [
        'label'       => __('Height', 'authica'),
        'section'     => 'authica_login_button',
        'type'        => 'range',
        'input_attrs' => [
            'min' => 24,
            'max' => 100,
            'step' => 1,
        ],
    ]);

    // Login Button Border Radius (per-corner)
    // Keep legacy value (authica_button_radius) as a fallback for upgraded installs.
    $authica_button_radius_legacy     = get_theme_mod( 'authica_button_radius', false );
    $authica_button_radius_has_legacy = false !== $authica_button_radius_legacy && '' !== $authica_button_radius_legacy && null !== $authica_button_radius_legacy;

    $wp_customize->add_setting( 'authica_button_radius_tl', array(
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 4,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'authica_button_radius_tl', array(
        'label'       => __( 'Corner Radius (Top Left)', 'authica' ),
        'section'     => 'authica_login_button',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 48,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_button_radius_tr', array(
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 15,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'authica_button_radius_tr', array(
        'label'       => __( 'Corner Radius (Top Right)', 'authica' ),
        'section'     => 'authica_login_button',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 48,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_button_radius_br', array(
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 4,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'authica_button_radius_br', array(
        'label'       => __( 'Corner Radius (Bottom Right)', 'authica' ),
        'section'     => 'authica_login_button',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 48,
            'step' => 1,
        ),
    ) );

    $wp_customize->add_setting( 'authica_button_radius_bl', array(
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 15,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'authica_button_radius_bl', array(
        'label'       => __( 'Corner Radius (Bottom Left)', 'authica' ),
        'section'     => 'authica_login_button',
        'type'        => 'range',
        'input_attrs' => array(
            'min' => 0,
            'max' => 48,
            'step' => 1,
        ),
    ) );
  
    // Login Button Vertical Margin
    $wp_customize->add_setting('authica_login_btn_margin_vertical', [
        'default'   => 16,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_login_btn_margin_vertical', [
        'label'       => __('Margin', 'authica') . '&nbsp;&nbsp;&nbsp;⬆️',
        'type'        => 'range',
        'section'     => 'authica_login_button',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 40,
            'step' => 1,
        ],
    ]);
  
    // Login Button Style Heading
    $wp_customize->add_setting('authica_heading_login_button_style', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_login_button_style', array(
            'label'    => __('Button Style', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_login_button',
        )
    ));
  
    // Login Button Background Color
    $wp_customize->add_setting( 'authica_button_bg_color', array(
        'default'           => '#1e73be',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control(
        $wp_customize,
        'authica_button_bg_color',
        array(
            'label'    => __( 'Main Color', 'authica' ),
            'section'  => 'authica_login_button',
            'settings' => 'authica_button_bg_color',
        )
    ) ); 
  
    // Button Outline slider
    $wp_customize->add_setting('authica_button_outline', [
        'default'           => 0,
        'type'              => 'theme_mod',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control('authica_button_outline', [
        'type'        => 'range',
        'section'     => 'authica_login_button',
        'label'       => __('Outline', 'authica'),
        'input_attrs' => [
            'min'  => 0,
            'max'  => 12,
            'step' => 1,
        ],
    ]);

    // Login Button Button Outline Color
    $wp_customize->add_setting('authica_button_outline_color', [
        'default' => '#002d72',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_button_outline_color',
        [
            'section' => 'authica_login_button',
            'label' => __('Outline Color', 'authica'),
        ]
    ));

    // Login Button Gradient Style
    $wp_customize->add_setting('authica_button_gradient_style', [
        'default' => 'bottom',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('authica_button_gradient_style', [
        'type' => 'select',
        'section' => 'authica_login_button',
        'label' => __('Gradient', 'authica'),
        'choices' => [
            'none' => 'None',
            'top' => 'Top (vertical)',
            'bottom' => 'Bottom (vertical reversed)',
            'left' => 'Left',
            'right' => 'Right',
            'diagonal' => 'Diagonal',
        ]
    ]);

    // Login Button Gradient Colors
    $wp_customize->add_setting('authica_button_gradient_color_1', [
        'default' => '#0066bf',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_button_gradient_color_1',
        [
            'section' => 'authica_login_button',
            'label' => __('Color 1', 'authica'),
        ]
    ));
    $wp_customize->add_setting('authica_button_gradient_color_2', [
        'default' => '#528cbf',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_button_gradient_color_2',
        [
            'section' => 'authica_login_button',
            'label' => __('Color 2', 'authica'),
        ]
    ));
  
    // === FORM FOOTER ===
    $wp_customize->add_section( 'authica_form_footer', array(
        'title'    => __( 'Form Footer', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 8,
    ) );

    // Footer note
    $wp_customize->add_setting('authica_footer_note', [
        'sanitize_callback' => '__return_empty_string',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize, 'authica_footer_note', [
            'section'  => 'authica_form_footer',
            'settings' => 'authica_footer_note',
            'label'    => '',
            'text'     => '<ul class="authica-sc-list">
                             <li>The footer bar will display content from the Custom Text section. To customize your footer, edit “Custom Text 4” and “Custom Text 5”.</li>
                           </ul>',
        ]
    ));

    // Enable Footer Bar
    $wp_customize->add_setting('authica_footer_enable', [
        'default'   => true,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_footer_enable', [
        'type'    => 'checkbox',
        'label'   => __('Enable Form Footer', 'authica'),	
        'section' => 'authica_form_footer',
    ]);

    // Footer Style Heading
    $wp_customize->add_setting('authica_heading_footer_style', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_footer_style', array(
            'label'    => __('Footer Style', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_form_footer',
        )
    ));

    // Footer Padding
    $wp_customize->add_setting('authica_footer_padding', [
        'default'           => 6,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('authica_footer_padding', [
        'type'        => 'range',
        'label'       => __('Padding', 'authica') . '&nbsp;&nbsp;&nbsp;⬆️⬇️',
        'section'     => 'authica_form_footer',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 80,
            'step' => 1,
        ],
    ]);

    // Footer Color
    $wp_customize->add_setting('authica_footer_bg_color', [
        'default'           => '#ffffff',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);

    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_footer_bg_color',
        [
            'label'   => __('Background Color', 'authica'),
            'section' => 'authica_form_footer',
        ]
    ));

    // Footer Opacity
    $wp_customize->add_setting('authica_footer_bg_opacity', [
        'default'           => 0.4,
        'transport'         => 'postMessage',
        'sanitize_callback' => function($val) {
            $val = floatval($val);
            return ($val >= 0 && $val <= 1) ? $val : 1;
        },
    ]);

    $wp_customize->add_control('authica_footer_bg_opacity', [
        'type'        => 'range',
        'label'       => __('Background Opacity', 'authica'),
        'section'     => 'authica_form_footer',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ],
    ]);
  
    // Footer Text Heading
    $wp_customize->add_setting('authica_heading_footer_text', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_footer_text', array(
            'label'    => __('Footer Text', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_form_footer',
        )
    ));
  
    // Footer Font Family
    $wp_customize->add_setting('authica_footer_font_family', [
        'default'   => 'Arial',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_footer_font_family', [
        'type'    => 'select',
        'label'   => __('Font Family', 'authica'),
        'section' => 'authica_form_footer',
        'choices' => authica_get_combined_font_labels_for_control(), 
    ]);

    // Footer Text Color
    $wp_customize->add_setting('authica_footer_text_color', [
        'default'           => '#444444',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_footer_text_color',
        [
            'label'   => __('Text Color', 'authica'),
            'section' => 'authica_form_footer',
        ]
    ));

    // Footer Text Size
    $wp_customize->add_setting('authica_footer_text_size', [
        'default'           => 12,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('authica_footer_text_size', [
        'type'        => 'range',
        'label'       => __('Text Size', 'authica'),
        'section'     => 'authica_form_footer',
        'input_attrs' => [
            'min'  => 10,
            'max'  => 36,
            'step' => 1,
        ],
    ]);
  
    // Footer Shadows Heading
    $wp_customize->add_setting('authica_heading_footer_shadows', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_footer_shadows', array(
            'label'    => __('Footer Shadows', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_form_footer',
        )
    ));
  
    // --- Footer Shadow Color ---
    $wp_customize->add_setting('authica_footer_shadow_color', [
        'default'           => '#000000',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    $wp_customize->add_control(new WP_Customize_Color_Control(
        $wp_customize,
        'authica_footer_shadow_color',
        [
            'label'   => __('Color', 'authica'),
            'section' => 'authica_form_footer',
        ]
    ));

    // --- Footer Shadow Size ---
    $wp_customize->add_setting('authica_footer_shadow_size', [
        'default'           => 6,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('authica_footer_shadow_size', [
        'type'        => 'range',
        'label'       => __('Size', 'authica'),
        'section'     => 'authica_form_footer',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 48,
            'step' => 1,
        ],
    ]);

    // --- Footer Shadow Opacity ---
    $wp_customize->add_setting('authica_footer_shadow_opacity', [
        'default'           => 0.24,
        'transport'         => 'postMessage',
        'sanitize_callback' => function($val) { return min(max(floatval($val), 0), 1); },
    ]);
    $wp_customize->add_control('authica_footer_shadow_opacity', [
        'type'    => 'range',
        'label'   => __('Opacity', 'authica'),
        'section' => 'authica_form_footer',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ],
    ]);

   // === CUSTOM TEXT ===
    $wp_customize->add_section( 'authica_custom_messages', array(
        'title'    => __( 'Form Custom Text', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 10,
    ) ); 
  
  	// List of shortcodes
    $wp_customize->add_setting('authica_note_dummy', [
        'sanitize_callback' => '__return_empty_string',
        'transport'         => 'postMessage',
    ]);
  
    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize,
        'authica_custom_message_shortcodes',
        [
            'section'  => 'authica_custom_messages',
            'settings' => 'authica_note_dummy',
            'priority' => 1,
            'label'    => __('Available Shortcodes', 'authica'),
            'text'     =>
                '<ul class="authica-sc-list">
                   <li><code>[authica_home]</code> Go Home Link</li>
                   <li><code>[authica_register]</code> Register Link</li>
                   <li><code>[authica_forget_password]</code> Lost Pass Link</li>
                   <li><code>[authica_links]</code> Combined Links</li>
				   <li><code>[authica]</code> Link to Authica Home Page</li>
                 </ul>',
        ]
    ));

    // Login Form Custom Text Heading
    $wp_customize->add_setting('authica_heading_form_custom_text1', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_custom_text1', array(
            'label'    => __('Custom Text 1', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_custom_messages',
        )
    ));
  
    // Enable Custom HTML 1
    $wp_customize->add_setting('authica_custom_html_1_enable', [
        'default'   => false,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_custom_html_1_enable', [
        'label'    => __('Enable Custom HTML 1', 'authica'),
        'type'     => 'checkbox',
        'section'  => 'authica_custom_messages',
    ]);

    // Custom HTML 1 Content
    $wp_customize->add_setting('authica_custom_html_1', [
        'default'   => 'Custom <span style="color: orange;font-weight: bold">HTML</span> Text 1',
        'transport' => 'postMessage',
        'sanitize_callback' => 'wp_kses_post', // You want this!
    ]);

    $wp_customize->add_control('authica_custom_html_1', [
        'type'     => 'textarea',
        'section'  => 'authica_custom_messages',
    ]);

    // Custom HTML 1 Margin Top
    $wp_customize->add_setting('authica_custom_html_1_margin', [
        'default'   => 12,
        'transport' => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control('authica_custom_html_1_margin', [
        'label'       => __('Margin', 'authica') . '&nbsp;&nbsp;&nbsp;⬆️',
        'type'        => 'range',
        'section'     => 'authica_custom_messages',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ],
    ]);
  
    // Login Form Custom Text Heading
    $wp_customize->add_setting('authica_heading_form_custom_text2', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_custom_text2', array(
            'label'    => __('Custom Text 2', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_custom_messages',
        )
    ));
  
    // Enable Custom HTML 2
    $wp_customize->add_setting('authica_custom_html_2_enable', [
        'default'   => false,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_custom_html_2_enable', [
        'label'    => __('Enable Custom HTML 2', 'authica'),
        'type'     => 'checkbox',
        'section'  => 'authica_custom_messages',
    ]);

    // Custom HTML 2 Content
    $wp_customize->add_setting('authica_custom_html_2', [
        'default'   => 'Custom <span style="color: orange;font-weight: bold">HTML</span> Text 2',
        'transport' => 'postMessage',
        'sanitize_callback' => 'wp_kses_post',
    ]);

    $wp_customize->add_control('authica_custom_html_2', [
        'type'     => 'textarea',
        'section'  => 'authica_custom_messages',
    ]);

    // Custom HTML 2 Margin Top
    $wp_customize->add_setting('authica_custom_html_2_margin', [
        'default'   => 20,
        'transport' => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control('authica_custom_html_2_margin', [
        'label'       => __('Margin', 'authica') . '&nbsp;&nbsp;&nbsp;⬆️',
        'type'        => 'range',
        'section'     => 'authica_custom_messages',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ],
    ]);


    // Login Form Custom Text 3 Heading
    $wp_customize->add_setting('authica_heading_form_custom_text3', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_custom_text3', array(
            'label'    => __('Custom Text 3', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_custom_messages',
        )
    ));  
  
    // Enable Custom HTML 3
    $wp_customize->add_setting('authica_custom_html_3_enable', [
        'default'   => true,
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_custom_html_3_enable', [
        'label'    => __('Enable Custom HTML 3', 'authica'),
        'type'     => 'checkbox',
        'section'  => 'authica_custom_messages',
    ]);

    // Custom HTML 3 Content
    $wp_customize->add_setting('authica_custom_html_3', [
        'default'   => '[authica_links]',
        'transport' => 'postMessage',
        'sanitize_callback' => 'wp_kses_post',
    ]);

    $wp_customize->add_control('authica_custom_html_3', [
        'type'     => 'textarea',
        'section'  => 'authica_custom_messages',
    ]);

    // Custom HTML 3 Margin Top
    $wp_customize->add_setting('authica_custom_html_3_margin', [
        'default'   => 20,
        'transport' => 'postMessage',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control('authica_custom_html_3_margin', [
        'label'       => __('Margin', 'authica') . '&nbsp;&nbsp;&nbsp;⬆️',
        'type'        => 'range',
        'section'     => 'authica_custom_messages',
        'input_attrs' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
        ],
    ]);
 
    // Footer Custom Text 4 Heading
    $wp_customize->add_setting('authica_heading_form_custom_text4', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_custom_text4', array(
            'label'    => __('Custom Text 4', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_custom_messages',
        )
    )); 
  
    // Enable Custom HTML 4 (Footer Left)
    $wp_customize->add_setting('authica_custom_html_4_enable', [
        'default'   => false,
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_custom_html_4_enable', [
        'type'    => 'checkbox',
        'label'   => __('Enable Left Footer Message', 'authica'),
        'section' => 'authica_custom_messages',
    ]);

    // Custom HTML 4 Content (Footer Left)
    $wp_customize->add_setting('authica_custom_html_4', [
        'default'           => '[authica_register]</br>[authica_forget_password]</br>[authica_home]',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('authica_custom_html_4', [
        'type'    => 'textarea',
        'section' => 'authica_custom_messages',
    ]);

    // Custom HTML 4 Alignment (Footer Left)
    $wp_customize->add_setting('authica_custom_html_4_align', [
        'default'           => 'left',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('authica_custom_html_4_align', [
        'type'    => 'select',
        'label'   => __('Left Footer Alignment', 'authica'),
        'section' => 'authica_custom_messages',
        'choices' => [
            'left'    => __('Left', 'authica'),
            'center'  => __('Center', 'authica'),
            'right'   => __('Right', 'authica'),
            'justify' => __('Justify', 'authica'),
            'start'   => __('Start', 'authica'),
            'end'     => __('End', 'authica'),
        ],
    ]);

    // Footer Custom Text 5 Heading
    $wp_customize->add_setting('authica_heading_form_custom_text5', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_form_custom_text5', array(
            'label'    => __('Custom Text 5', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_custom_messages',
        )
    )); 
 
    // Enable Custom HTML 5 (Footer Right)
    $wp_customize->add_setting('authica_custom_html_5_enable', [
        'default'   => true,
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_custom_html_5_enable', [
        'type'    => 'checkbox',
        'label'   => __('Enable Right Footer Message', 'authica'),
        'section' => 'authica_custom_messages',
    ]);

    // Custom HTML 5 Content (Footer Right)
    $wp_customize->add_setting('authica_custom_html_5', [
        'default'           => '[authica]',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'wp_kses_post',
    ]);
    $wp_customize->add_control('authica_custom_html_5', [
        'type'    => 'textarea',
        'section' => 'authica_custom_messages',
    ]);

    // Custom HTML 5 Alignment (Footer Right)
    $wp_customize->add_setting('authica_custom_html_5_align', [
        'default'           => 'center',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('authica_custom_html_5_align', [
        'type'    => 'select',
        'label'   => __('Right Footer Alignment', 'authica'),
        'section' => 'authica_custom_messages',
        'choices' => [
            'left'    => __('Left', 'authica'),
            'center'  => __('Center', 'authica'),
            'right'   => __('Right', 'authica'),
            'justify' => __('Justify', 'authica'),
            'start'   => __('Start', 'authica'),
            'end'     => __('End', 'authica'),
        ],
    ]);

    // === GOOGLE FONTS ===
    $wp_customize->add_section( 'authica_fonts', array(
        'title'    => __( 'Google Fonts', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 11,
    ) );

    // Enable Google Fonts Checkbox
    $wp_customize->add_setting( 'authica_enable_google_fonts', array(
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );

    $wp_customize->add_control( 'authica_enable_google_fonts', array(
        'label'    => __( 'Enable Google Fonts', 'authica' ),
        'section'  => 'authica_fonts',
        'type'     => 'checkbox',
    ) );
  
    // === Font Preview Textarea ===
    $wp_customize->add_setting('authica_google_fonts_preview', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    // === Custom MESSAGES Style ===
    $wp_customize->add_section( 'authica_messages_style', array(
        'title'    => __( 'Custom Messages Style', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 12,
    ) );

	// Messages note
    $wp_customize->add_setting('authica_custom_messages_note', [
        'sanitize_callback' => '__return_empty_string',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize, 'authica_custom_messages_note', [
            'section'  => 'authica_messages_style',
            'settings' => 'authica_custom_messages_note',
            ''    => 'Custom CSS', 'authica',
            'text'     => '<ul class="authica-sc-list">
                             <li>These appearance settings apply to both welcome and error messages. Any changes you make here including style, animation and position will automatically affect how all messages are displayed on your login form.</li>
                           </ul>',
        ]
    ));

    // Messages appearance Heading
    $wp_customize->add_setting('authica_heading_messages_appearance', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_messages_appearance', array(
            'label'    => __('Messages Appearance', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_messages_style',
        )
    ));

    // Message Style
    $wp_customize->add_setting('authica_welcome_style', [
        'default'           => 'follow',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'authica_sanitize_message_style',
    ]);
    $wp_customize->add_control('authica_welcome_style', [
        'type'    => 'select',
        'label'   => __('Messages Style', 'authica'),
        'section' => 'authica_messages_style',
        'choices' => [
            'follow'   => __('Follow Form', 'authica'),
            'bubble'   => __('Soft Bubble', 'authica'),
            'banner'   => __('Banner Stripe', 'authica'),
            'card'     => __('Card Material', 'authica'),
            'minimal'  => __('Minimal', 'authica'),
        ],
    ]);

    // Message Animation
    $wp_customize->add_setting('authica_welcome_animation', [
        'default'   => 'bounce',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_animation', [
        'type'    => 'select',
        'label'   => __('Messages Animation', 'authica'),
        'section' => 'authica_messages_style',
        'choices' => [
            'none'   => __('None', 'authica'),
            'fade'   => __('Fade In', 'authica'),
            'slide'  => __('Slide Down', 'authica'),
			'zoom' => __('Zoom In', 'authica'),
            'bounce' => __('Bounce', 'authica'),
            'pulse'  => __('Pulse', 'authica'),
        ],
    ]);

    // Message Position
    $wp_customize->add_setting('authica_welcome_position', [
        'default'   => 'top',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_position', [
        'type'    => 'select',
        'label'   => __('Messages Position', 'authica'),
        'section' => 'authica_messages_style',
        'choices' => [
            'top'         => __('Top of Form', 'authica'),
            'below'  => __('Below Form', 'authica'),
        ],
    ]);

    // Message/Captcha Bar Gap
    $wp_customize->add_setting('authica_messages_gap', [
        'default'           => 40,
        'transport'         => 'postMessage',
        'sanitize_callback' => function ( $val ) {
            $v = absint( $val );
            if ( $v < 20 ) { $v = 20; }
            if ( $v > 100 ) { $v = 100; }
            return $v;
        },
    ]);
    $wp_customize->add_control('authica_messages_gap', [
        'type'        => 'range',
        'label'       => __( 'Messages Gap', 'authica' ),
        'section'     => 'authica_messages_style',
        'input_attrs' => [
            'min'  => 20,
            'max'  => 100,
            'step' => 1,
        ],
    ]);



    // Messages font Heading
    $wp_customize->add_setting('authica_heading_messages_font', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ));

    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize, 'authica_heading_messages_font', array(
            'label'   => __( 'Messages Font', 'authica' ),
            'type'    => 'hidden',
            'section' => 'authica_messages_style',
        )
    ) );

    // Message font family
    $wp_customize->add_setting('authica_message_font_family', array(
        'default'           => 'Arial',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('authica_message_font_family', array(
        'label'   => __( 'Font Family', 'authica' ),
        'type'    => 'select',
        'section' => 'authica_messages_style',
        'choices'  => authica_get_combined_font_labels_for_control(),
    ));

    // Message text color (leave empty to use the selected style defaults)
    $wp_customize->add_setting('authica_message_text_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'authica_message_text_color', array(
        'label'    => __( 'Text Color', 'authica' ),
        'section'  => 'authica_messages_style',
        'settings' => 'authica_message_text_color',
    ) ) );

    // Message font size
    $wp_customize->add_setting('authica_message_font_size', array(
        'default'           => 14,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_message_font_size', array(
        'label'       => __( 'Font Size', 'authica' ),
        'section'     => 'authica_messages_style',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 10,
            'max'  => 28,
            'step' => 1,
        ),
    ));

    // Messages background Heading
    $wp_customize->add_setting('authica_heading_messages_background', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
    ));

    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize, 'authica_heading_messages_background', array(
            'label'   => __( 'Messages Background', 'authica' ),
            'type'    => 'hidden',
            'section' => 'authica_messages_style',
        )
    ) );

    // Message background color (leave empty to use the selected style defaults)
    $wp_customize->add_setting('authica_message_bg_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'authica_message_bg_color', array(
        'label'    => __( 'Background Color', 'authica' ),
        'description' => __( 'Tip: In the “Minimal” style this controls the text shadow color (no background fill).', 'authica' ),
        'section'  => 'authica_messages_style',
        'settings' => 'authica_message_bg_color',
    ) ) );


    // Message border color
    $wp_customize->add_setting('authica_message_border_color', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'authica_message_border_color', array(
        'label'    => __( 'Border Color', 'authica' ),
        'section'  => 'authica_messages_style',
        'settings' => 'authica_message_border_color',
    ) ) );

    // Message border size
    $wp_customize->add_setting('authica_message_border_size', array(
        'default'           => 0,
        'sanitize_callback' => 'authica_sanitize_message_border_size',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_message_border_size', array(
        'label'       => __( 'Border Size', 'authica' ),
        'section'     => 'authica_messages_style',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 10,
            'step' => 1,
        ),
    ));

    // Message border opacity
    $wp_customize->add_setting('authica_message_border_opacity', array(
        'default'           => 1,
        'type'              => 'theme_mod',
        'sanitize_callback' => 'authica_absfloat',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control('authica_message_border_opacity', array(
        'label'       => __( 'Border Opacity', 'authica' ),
        'section'     => 'authica_messages_style',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 1,
            'step' => 0.01,
        ),
    ));

    // === Welcome messages  ===
    $wp_customize->add_section( 'authica_welcome_messages', array(
        'title'    => __( 'Welcome Messages', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 13,
    ) );

    // Enable Welcome Messages
    $wp_customize->add_setting('authica_welcome_enable', [
        'default'   => true,
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_enable', [
        'type'    => 'checkbox',
        'label'   => __('Enable Welcome Messages', 'authica'),
        'section' => 'authica_welcome_messages',
    ]);

    // Welcome messages Heading
    $wp_customize->add_setting('authica_heading_welcome_msg', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_welcome_msg', array(
            'label'    => __('Welcome Messages', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_welcome_messages',
        )
    ));

    // Welcome Message on Login Page
    $wp_customize->add_setting('authica_welcome_login', [
        'default'   => 'Welcome',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_login', [
        'type'    => 'text',
        'label'   => __('Welcome Message on Login Page', 'authica'),
        'section' => 'authica_welcome_messages',
    ]);

    // Welcome Message on Registration Page
    $wp_customize->add_setting('authica_welcome_register', [
        'default'   => 'Register For This Site',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_register', [
        'type'    => 'text',
        'label'   => __('Welcome Message on Registration', 'authica'),
        'section' => 'authica_welcome_messages',
    ]);

    // Welcome Message on Lost Password Page
    $wp_customize->add_setting('authica_welcome_lostpass', [
        'default'   => 'Forgot password?',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_lostpass', [
        'type'    => 'text',
        'label'   => __('Welcome Message on Lost Password', 'authica'),
        'section' => 'authica_welcome_messages',
    ]);

    // Logout Message
    $wp_customize->add_setting('authica_welcome_logout', [
        'default'   => 'Logout',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_logout', [
        'type'    => 'text',
        'label'   => __('Logout Message', 'authica'),
        'section' => 'authica_welcome_messages',
    ]);

  	// Registration Success Message
    $wp_customize->add_setting('authica_success_registration', [
        'default'   => __('Registration successful!', 'authica'),
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('authica_success_registration', [
        'label'    => __('Registration Success Message', 'authica'),
        'section'  => 'authica_welcome_messages',
        'type'     => 'text',
    ]);

    // Password reset link sent!
    $wp_customize->add_setting('authica_welcome_lost_password_sent', [
        'default'   => 'Password reset link sent!',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('authica_welcome_lost_password_sent', [
        'label'    => __('Lost Password Success Message', 'authica'),
        'section'  => 'authica_welcome_messages',
        'type'     => 'text',
    ]);
  
    // Password reset Enter new Pass 
    $wp_customize->add_setting('authica_welcome_resetpass', [
        'default'           => __('Please enter your new password', 'authica'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control('authica_welcome_resetpass', [
        'label'       => __('Reset Password Welcome Message', 'authica'),
        'section'     => 'authica_welcome_messages',
        'type'        => 'text',
    ]); 

	// Password has been reset successfully
    $wp_customize->add_setting('authica_success_reset_password', [
        'default' => __('Your password has been reset successfully!', 'authica'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('authica_success_reset_password', [
        'label'   => __('Password Reset Success Message', 'authica'),
        'section' => 'authica_welcome_messages',
        'type'    => 'text',
    ]);

    // === Error messages  ===
    $wp_customize->add_section( 'authica_error_messages', array(
        'title'    => __( 'Error Messages', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 14,
    ) );

    // Enable Error Messages
    $wp_customize->add_setting('authica_error_enable', [
        'default'   => true,
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_enable', [
        'type'    => 'checkbox',
        'label'   => __('Enable Error Messages', 'authica'),
        'section' => 'authica_error_messages',
    ]); 

    // Error messages Heading
    $wp_customize->add_setting('authica_heading_error_msg', array(
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '',
    ));

    $wp_customize->add_control(new WP_Customize_Control(
        $wp_customize, 'authica_heading_error_msg', array(
            'label'    => __('Error Messages', 'authica'),
            'type'     => 'hidden', 
            'section'  => 'authica_error_messages',
        )
    ));

    // Error Message Incorrect Username
    $wp_customize->add_setting('authica_error_incorrect_username', [
        'default'   => 'Incorrect Username',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_incorrect_username', [
        'type'    => 'text',
        'label'   => __('Incorrect Username Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Incorrect Password
    $wp_customize->add_setting('authica_error_incorrect_password', [
        'default'   => 'Incorrect Password',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_incorrect_password', [
        'type'    => 'text',
        'label'   => __('Incorrect Password Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Empty Username
    $wp_customize->add_setting('authica_error_empty_username', [
        'default'   => 'Empty Username',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_empty_username', [
        'type'    => 'text',
        'label'   => __('Empty Username Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Empty Password
    $wp_customize->add_setting('authica_error_empty_password', [
        'default'   => 'Empty Password',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_empty_password', [
        'type'    => 'text',
        'label'   => __('Empty Password Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Password Too Short
    $wp_customize->add_setting('authica_error_password_too_short', [
        'default'   => __('Password must be at least 8 characters.', 'authica'),
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_password_too_short', [
        'type'    => 'text',
        'label'   => __('Password Too Short Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Weak Password
    $wp_customize->add_setting('authica_error_password_too_simple', [
        'default'   => __('Please choose a stronger password.', 'authica'),
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_password_too_simple', [
        'type'    => 'text',
        'label'   => __('Weak Password Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);


    // Error Message Invalid Email
    $wp_customize->add_setting('authica_error_invalid_email', [
        'default'   => 'Invalid Email',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_invalid_email', [
        'type'    => 'text',
        'label'   => __('Invalid Email Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Empty Email
    $wp_customize->add_setting('authica_error_empty_email', [
        'default'   => 'Empty Email',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_empty_email', [
        'type'    => 'text',
        'label'   => __('Empty Email Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Username Already Exist
    $wp_customize->add_setting('authica_error_username_exists', [
        'default'   => 'Username Already Exist',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_username_exists', [
        'type'    => 'text',
        'label'   => __('Username Already Exist Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Email Already Exist
    $wp_customize->add_setting('authica_error_email_exists', [
        'default'   => 'Email Already Exist',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_email_exists', [
        'type'    => 'text',
        'label'   => __('Email Already Exist Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Forget Password
    $wp_customize->add_setting('authica_error_forget_password', [
        'default'   => 'Forget Password',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_forget_password', [
        'type'    => 'text',
        'label'   => __('Forget Password Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Login with Email
    $wp_customize->add_setting('authica_error_login_email', [
        'default'   => 'Login with Email',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_login_email', [
        'type'    => 'text',
        'label'   => __('Login with Email Message', 'authica'),
        'section' => 'authica_error_messages',
    ]);

    // Error Message Passwords Don\'t Match
    $wp_customize->add_setting('authica_error_passwords_mismatch', [
        'default'   => 'Passwords Don\'t Match',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_error_passwords_mismatch', [
        'type'    => 'text',
        'label'   => __('Passwords Don\'t Match', 'authica'),
        'section' => 'authica_error_messages',
    ]);
  
    // Not Verified (Email Confirmation) Message
    $wp_customize->add_setting('authica_error_not_verified', [
        'default'           => __('Please verify your email', 'authica'),
        'transport' 		=> 'postMessage',
    ]);

    $wp_customize->add_control('authica_error_not_verified', [
        'label'    => __('Not Verified Message', 'authica'),
        'section'  => 'authica_error_messages',
        'type'     => 'text',
    ]);
  
    // User not found
    $wp_customize->add_setting('authica_error_email_not_found', [
        'default'           => __('No user found with this email', 'authica'),
        'transport' 		=> 'postMessage',
    ]);

    $wp_customize->add_control('authica_error_email_not_found', [
        'label'    => __('No user found', 'authica'),
        'section'  => 'authica_error_messages',
        'type'     => 'text',
    ]);

    // Verification Link Invalid Message 
    $wp_customize->add_setting('authica_verify_invalid', [
        'default' => __('Verification link is invalid or already used.', 'authica'),
        'type' => 'theme_mod',
    ]);
    $wp_customize->add_control('authica_verify_invalid', [
        'label' => __('Verification Link Invalid Message', 'authica'),
        'section' => 'authica_error_messages',
        'type' => 'text',
    ]);
  
    // === CUSTOM CSS ===
    $wp_customize->add_section( 'authica_custom_css_code', array(
        'title'    => __( 'Additional CSS', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 15,
    ) );

    // CSS note
    $wp_customize->add_setting('authica_custom_css_note', [
        'sanitize_callback' => '__return_empty_string',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize, 'authica_custom_css_note', [
            'section'  => 'authica_custom_css_code',
            'settings' => 'authica_custom_css_note',
            'label'    => '', 'authica',
            'text'     => '<ul class="authica-sc-list">
                             <li>Add your own custom CSS here to further style your login page. This code will be applied only to the Authica login form preview and live form.</li>
                           </ul>',
        ]
    ));

	// CSS text area
    $wp_customize->add_setting('authica_custom_css', [
        'default'   => '',
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_custom_css', [
        'type'     => 'textarea',
        'section'  => 'authica_custom_css_code',
        'settings' => 'authica_custom_css',
    ]);

    // === CUSTOM JS ===
    $wp_customize->add_section( 'authica_custom_js_code', array(
        'title'    => __( 'Additional JS', 'authica' ),
        'panel'    => 'authica_panel',
        'priority' => 16,
    ) );

    // JS note
    $wp_customize->add_setting('authica_custom_js_note', [
        'sanitize_callback' => '__return_empty_string',
        'transport'         => 'postMessage',
    ]);

    $wp_customize->add_control(new Authica_Note_Control(
        $wp_customize, 'authica_custom_js_note', [
            'section'  => 'authica_custom_js_code',
            'settings' => 'authica_custom_js_note',
            'label'    => '', 'authica',
            'text'     => '<ul class="authica-sc-list">
                             <li>Enter your own JavaScript or jQuery code to run on the Authica login page. Warning: Use with caution. Invalid scripts may break login functionality or security.</li>
                           </ul>',
        ]
    ));

	// JS text area
    $wp_customize->add_setting('authica_custom_js', [
        'default'   => '',
        'transport' => 'postMessage',
    ]);

    $wp_customize->add_control('authica_custom_js', [
        'type'     => 'textarea',
        'section'  => 'authica_custom_js_code',
        'settings' => 'authica_custom_js',
    ]);
});
