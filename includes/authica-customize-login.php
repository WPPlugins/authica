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
        'default'           => true,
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
        'choices'  => authica_get_combined_fonts(),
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
        'choices'  => authica_get_combined_fonts(),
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
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 20,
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
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 20,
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
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 20,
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
        'default'           => $authica_button_radius_has_legacy ? absint( $authica_button_radius_legacy ) : 20,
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
        'default'   => 'card',
        'transport' => 'postMessage',
    ]);
    $wp_customize->add_control('authica_welcome_style', [
        'type'    => 'select',
        'label'   => __('Messages Style', 'authica'),
        'section' => 'authica_messages_style',
        'choices' => [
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
