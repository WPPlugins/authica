<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_dev_library = __DIR__ . '/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}


/**
 * Authica UI Core preview page.
 *
 * This file is intentionally isolated inside /includes/ui-core.
 * It should not consume assets or dependencies from the main Authica
 * page CSS system beyond the standard admin shell handle already used
 * for WordPress admin page framing.
 */


if ( ! function_exists( 'authica_ui_elements_has_allowed_license' ) ) {
	function authica_ui_elements_has_allowed_license(): bool {
		$allowed_key = 'sk_0_yUq_3~AKB9CF%Zrk4uPDB=krI6d';

		if ( function_exists( 'apply_filters' ) ) {
			$allowed_key = (string) apply_filters( 'authica_ui_core_allowed_license_key', $allowed_key );
		}

		$allowed_key = trim( $allowed_key );
		if ( '' === $allowed_key || ! function_exists( 'authica_fs' ) ) {
			return false;
		}

		$fs = authica_fs();
		if ( ! is_object( $fs ) || ! method_exists( $fs, '_get_license' ) ) {
			return false;
		}

		$license = $fs->_get_license();
		if ( ! is_object( $license ) || empty( $license->secret_key ) ) {
			return false;
		}

		return hash_equals( $allowed_key, trim( (string) $license->secret_key ) );
	}
}

if ( ! function_exists( 'authica_ui_elements_register_menu' ) ) {
	function authica_ui_elements_register_menu() {
		if ( ! authica_ui_elements_has_allowed_license() ) {
			return;
		}

		add_submenu_page(
			'authica',
			__( 'Authica UI Core', 'authica' ),
			__( 'UI Core', 'authica' ),
			'manage_options',
			'authica-ui-elements-page',
			'authica_ui_elements_render_page'
		);
	}
}
add_action( 'admin_menu', 'authica_ui_elements_register_menu', 90 );


if ( ! function_exists( 'authica_ui_elements_legacy_redirect' ) ) {
	function authica_ui_elements_legacy_redirect() {
		if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Reading admin page slug for an internal redirect only.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		if ( 'authica-ui-elements' !== $page ) {
			return;
		}

		if ( ! authica_ui_elements_has_allowed_license() ) {
			wp_safe_redirect( admin_url( 'admin.php?page=authica' ) );
			exit;
		}

		wp_safe_redirect( admin_url( 'admin.php?page=authica-ui-elements-page' ) );
		exit;
	}
}
add_action( 'admin_init', 'authica_ui_elements_legacy_redirect' );

if ( ! function_exists( 'authica_ui_elements_enqueue_assets' ) ) {
	function authica_ui_elements_enqueue_assets( $hook ) {
		if ( 'authica_page_authica-ui-elements-page' !== $hook ) {
			return;
		}

		$page_css_rel = 'includes/ui-core/authica-ui-elements-page.css';
		$page_css_abs = AUTHICA_DIR . $page_css_rel;
		$page_css_url = plugins_url( $page_css_rel, AUTHICA_FILE );
		$page_css_ver = file_exists( $page_css_abs ) ? (string) filemtime( $page_css_abs ) : AUTHICA_VERSION;

		wp_enqueue_style( 'authica-ui-elements-page', $page_css_url, array( 'authica-ui-elements' ), $page_css_ver );

		if ( function_exists( 'authica_admin_ui_get_runtime_tokens' ) && function_exists( 'authica_admin_ui_get_inline_css_variables' ) ) {
			$runtime_tokens = authica_admin_ui_get_runtime_tokens();
			$inline_css     = authica_admin_ui_get_inline_css_variables();
			$inline_css    .= sprintf(
				'body.authica_page_authica-ui-elements-page,' .
				'body.authica_page_authica-ui-elements-page #wpcontent,' .
				'body.authica_page_authica-ui-elements-page #wpbody,' .
				'body.authica_page_authica-ui-elements-page #wpbody-content,' .
				'body.authica_page_authica-ui-elements-page #wpfooter,' .
				'body.admin_page_authica-ui-elements-page,' .
				'body.admin_page_authica-ui-elements-page #wpcontent,' .
				'body.admin_page_authica-ui-elements-page #wpbody,' .
				'body.admin_page_authica-ui-elements-page #wpbody-content,' .
				'body.admin_page_authica-ui-elements-page #wpfooter{' .
				'background:%1$s !important;' .
				'}' .
				'.wrap.authica-saas-admin.authica-saas-page--ui-elements.authica-ui-core-page{' .
				'--authica-ui-core-page-bg:%1$s;' .
				'--authica-content-max:1100px;' .
				'}',
				esc_html( $runtime_tokens['page_bg'] )
			);

			wp_add_inline_style( 'authica-ui-elements-page', $inline_css );
		}
	}
}
add_action( 'admin_enqueue_scripts', 'authica_ui_elements_enqueue_assets', 30 );

if ( ! function_exists( 'authica_ui_elements_build_preview_settings' ) ) {
	function authica_ui_elements_build_preview_settings( string $mode ): array {
		$defaults = authica_admin_ui_get_defaults();
		$current  = authica_admin_ui_get_settings();
		$presets  = authica_admin_ui_get_preset_palette_map();
		$mode     = ( 'dark' === $mode ) ? 'dark' : 'light';
		$base     = isset( $presets[ $mode ]['default'] ) ? $presets[ $mode ]['default'] : $presets['light']['default'];

		return array(
			'mode'      => $mode,
			'preset'    => 'default',
			'primary'   => $base['primary'],
			'secondary' => $base['secondary'],
			'accent'    => $base['accent'],
			'radius_tl' => isset( $current['radius_tl'] ) ? (int) $current['radius_tl'] : $defaults['radius_tl'],
			'radius_tr' => isset( $current['radius_tr'] ) ? (int) $current['radius_tr'] : $defaults['radius_tr'],
			'radius_br' => isset( $current['radius_br'] ) ? (int) $current['radius_br'] : $defaults['radius_br'],
			'radius_bl' => isset( $current['radius_bl'] ) ? (int) $current['radius_bl'] : $defaults['radius_bl'],
		);
	}
}

if ( ! function_exists( 'authica_ui_elements_get_style_attr' ) ) {
	function authica_ui_elements_get_style_attr( array $tokens ): string {
		$map = array(
			'--authica-ui-primary'          => $tokens['primary'],
			'--authica-ui-primary-rgb'      => $tokens['primary_rgb'],
			'--authica-ui-primary-elevated' => $tokens['primary_elevated'],
			'--authica-ui-card-shade'       => $tokens['card_shade'],
			'--authica-ui-secondary'        => $tokens['secondary'],
			'--authica-ui-secondary-rgb'    => $tokens['secondary_rgb'],
			'--authica-ui-accent'           => $tokens['accent'],
			'--authica-ui-accent-rgb'       => $tokens['accent_rgb'],
			'--authica-ui-accent-soft'      => $tokens['accent_soft'],
			'--authica-ui-accent-contrast'  => $tokens['accent_contrast'],
			'--authica-ui-page-bg'          => $tokens['page_bg'],
			'--authica-ui-input-bg'         => $tokens['input_bg'],
			'--authica-ui-muted'            => $tokens['muted'],
			'--authica-ui-border'           => $tokens['border'],
			'--authica-ui-border-strong'    => $tokens['border_strong'],
			'--authica-ui-hairline'         => $tokens['hairline'],
			'--authica-ui-radius-tl'        => $tokens['radius_tl'],
			'--authica-ui-radius-tr'        => $tokens['radius_tr'],
			'--authica-ui-radius-br'        => $tokens['radius_br'],
			'--authica-ui-radius-bl'        => $tokens['radius_bl'],
			'--authica-ui-control-radius'   => $tokens['control_radius'],
			'--authica-admin-primary'       => $tokens['primary'],
			'--authica-admin-primary-rgb'   => $tokens['primary_rgb'],
			'--authica-admin-primary-elevated' => $tokens['primary_elevated'],
			'--authica-admin-card-shade'    => $tokens['card_shade'],
			'--authica-admin-secondary'     => $tokens['secondary'],
			'--authica-admin-secondary-rgb' => $tokens['secondary_rgb'],
			'--authica-admin-accent'        => $tokens['accent'],
			'--authica-admin-accent-rgb'    => $tokens['accent_rgb'],
			'--authica-admin-accent-soft'   => $tokens['accent_soft'],
			'--authica-admin-accent-contrast' => $tokens['accent_contrast'],
			'--authica-admin-page-bg'       => $tokens['page_bg'],
			'--authica-admin-input-bg'      => $tokens['input_bg'],
			'--authica-admin-muted'         => $tokens['muted'],
			'--authica-admin-border'        => $tokens['border'],
			'--authica-admin-border-strong' => $tokens['border_strong'],
			'--authica-admin-hairline'      => $tokens['hairline'],
			'--authica-admin-radius-tl'     => $tokens['radius_tl'],
			'--authica-admin-radius-tr'     => $tokens['radius_tr'],
			'--authica-admin-radius-br'     => $tokens['radius_br'],
			'--authica-admin-radius-bl'     => $tokens['radius_bl'],
			'--authica-admin-control-radius' => $tokens['control_radius'],
			'color-scheme'                  => $tokens['mode'],
		);

		$parts = array();
		foreach ( $map as $name => $value ) {
			$parts[] = $name . ':' . $value;
		}

		return implode( ';', $parts );
	}
}


if ( ! function_exists( 'authica_ui_elements_build_class_attr' ) ) {
	function authica_ui_elements_build_class_attr( string $token_class, array $extra_classes = array(), array $prepend_classes = array() ): string {
		if ( class_exists( 'Authica_UI_Dev_Library' ) ) {
			return Authica_UI_Dev_Library::build_class_attr( $token_class, $extra_classes, $prepend_classes );
		}

		$classes = array_filter( array_merge( $prepend_classes, array( $token_class ), $extra_classes ) );
		$classes = array_map( 'trim', $classes );
		$classes = array_filter( $classes );
		$classes = array_unique( $classes );

		return implode( ' ', $classes );
	}
}

if ( ! function_exists( 'authica_ui_elements_get_token_label' ) ) {
	function authica_ui_elements_get_token_label( string $token_class ): string {
		if ( class_exists( 'Authica_UI_Dev_Library' ) ) {
			return Authica_UI_Dev_Library::get_label( $token_class );
		}

		return $token_class;
	}
}

if ( ! function_exists( 'authica_ui_elements_get_button_icon_class' ) ) {
	function authica_ui_elements_get_button_icon_class( string $token_class ): string {
		if ( in_array( $token_class, array( 'authica-ui-button-cta-46', 'authica-ui-button-cta-46-disabled', 'authica-ui-button-cta-secondary-46', 'authica-ui-button-cta-secondary-46-disabled' ), true ) ) {
			return 'dashicons dashicons-cart';
		}

		if ( in_array( $token_class, array( 'authica-ui-button-cta-trial-46', 'authica-ui-button-cta-trial-46-disabled', 'authica-ui-button-cta-trial-secondary-46', 'authica-ui-button-cta-trial-secondary-46-disabled' ), true ) ) {
			return 'dashicons dashicons-controls-play';
		}

		return '';
	}
}

if ( ! function_exists( 'authica_ui_elements_get_button_href' ) ) {
	function authica_ui_elements_get_button_href( string $token_class ): string {
		if ( in_array( $token_class, array( 'authica-ui-button-cta-46', 'authica-ui-button-cta-secondary-46' ), true ) ) {
			return admin_url( 'admin.php?page=authica-pricing' );
		}

		if ( in_array( $token_class, array( 'authica-ui-button-cta-trial-46', 'authica-ui-button-cta-trial-secondary-46' ), true ) ) {
			if ( function_exists( 'authica_ui_get_trial_url' ) ) {
				return authica_ui_get_trial_url();
			}

			return admin_url( 'admin.php?page=authica-pricing' );
		}

		return '';
	}
}

if ( ! function_exists( 'authica_ui_elements_render_button' ) ) {
	function authica_ui_elements_render_button( string $token_class, bool $disabled = false ) {
		$class_attr = authica_ui_elements_build_class_attr( $token_class );
		$label      = authica_ui_elements_get_token_label( $token_class );
		$icon_class = authica_ui_elements_get_button_icon_class( $token_class );
		$href       = $disabled ? '' : authica_ui_elements_get_button_href( $token_class );
		?>
		<?php if ( $disabled ) : ?>
			<span class="authica-ui-button-shell authica-is-disabled" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
				<span
					class="<?php echo esc_attr( $class_attr . ' authica-is-disabled' ); ?>"
					role="button"
					aria-disabled="true"
					tabindex="-1"
					title="<?php echo esc_attr( $token_class ); ?>"
				>
					<?php if ( '' !== $icon_class ) : ?>
						<span class="authica-ui-btn__icon" aria-hidden="true"><span class="<?php echo esc_attr( $icon_class ); ?>"></span></span>
					<?php endif; ?>
					<span class="authica-ui-btn__label"><?php echo esc_html( $label ); ?></span>
				</span>
			</span>
		<?php elseif ( '' !== $href ) : ?>
			<a
				class="<?php echo esc_attr( $class_attr ); ?>"
				data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
			href="<?php echo esc_url( $href ); ?>"
				title="<?php echo esc_attr( $token_class ); ?>"
				aria-label="<?php echo esc_attr( $label ); ?>"
				draggable="false"
			>
				<?php if ( '' !== $icon_class ) : ?>
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="<?php echo esc_attr( $icon_class ); ?>"></span></span>
				<?php endif; ?>
				<span class="authica-ui-btn__label"><?php echo esc_html( $label ); ?></span>
			</a>
		<?php else : ?>
			<button
				type="button"
				class="<?php echo esc_attr( $class_attr ); ?>"
				data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
				title="<?php echo esc_attr( $token_class ); ?>"
			>
				<?php if ( '' !== $icon_class ) : ?>
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="<?php echo esc_attr( $icon_class ); ?>"></span></span>
				<?php endif; ?>
				<span class="authica-ui-btn__label"><?php echo esc_html( $label ); ?></span>
			</button>
		<?php endif; ?>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_menu_button' ) ) {
	function authica_ui_elements_render_menu_button( string $token_class, bool $disabled = false ) {
		static $menu_index = 0;
		$menu_index++;
		$menu_id     = 'authica-ui-menu-demo-' . $menu_index;
		$class_attr   = authica_ui_elements_build_class_attr( $token_class, array( 'authica-ui-dropdown-trigger' ) );
		$wrapper_attr = implode( ' ', array_filter( array( 'authica-ui-control-shell', 'authica-ui-menu-demo', 'authica-ui-select-demo', $disabled ? 'authica-is-disabled' : '' ) ) );
		?>
		<div class="<?php echo esc_attr( $wrapper_attr ); ?>" data-authica-ui-dropdown data-authica-ui-menu-popup="1" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<button
				type="button"
				class="<?php echo esc_attr( $class_attr . ( $disabled ? ' authica-is-disabled' : '' ) ); ?>"
				title="<?php echo esc_attr( $token_class ); ?>"
				aria-label="<?php echo esc_attr( $token_class ); ?>"
				aria-haspopup="menu"
				aria-expanded="false"
				aria-controls="<?php echo esc_attr( $menu_id ); ?>"
				<?php echo $disabled ? 'disabled="disabled" aria-disabled="true" tabindex="-1"' : ''; ?>
			>
				<span class="authica-ui-menu-btn__line"></span>
				<span class="authica-ui-menu-btn__line"></span>
				<span class="authica-ui-menu-btn__line"></span>
			</button>
			<div class="authica-ui-select-demo__menu authica-ui-menu-demo__menu" id="<?php echo esc_attr( $menu_id ); ?>" role="menu" hidden>
				<button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option" role="menuitem"><?php esc_html_e( 'Edit', 'authica' ); ?></button>
				<button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option" role="menuitem"><?php esc_html_e( 'Duplicate', 'authica' ); ?></button>
				<button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option authica-ui-menu-demo__option--danger" role="menuitem"><?php esc_html_e( 'Delete', 'authica' ); ?></button>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_textbox' ) ) {
	function authica_ui_elements_render_textbox( string $token_class, bool $disabled = false ) {
		$class_attr = authica_ui_elements_build_class_attr( $token_class );
		?>
		<span class="authica-ui-control-shell authica-ui-textbox-shell<?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<?php if ( $disabled ) : ?>
				<span
					class="authica-ui-textbox-value authica-is-disabled"
					role="textbox"
					aria-disabled="true"
					aria-label="<?php echo esc_attr( $token_class ); ?>"
				>
					<?php esc_html_e( 'Example text', 'authica' ); ?>
				</span>
			<?php else : ?>
				<input
					type="text"
					class="<?php echo esc_attr( $class_attr ); ?>"
					value="<?php echo esc_attr__( 'Example text', 'authica' ); ?>"
					data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
					aria-label="<?php echo esc_attr( $token_class ); ?>"
				/>
			<?php endif; ?>
		</span>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_datepicker' ) ) {
	function authica_ui_elements_render_datepicker( string $token_class, bool $disabled = false ) {
		$example_value         = '2026-03-22';
		$example_display_value = '03 / 22 / 2026';
		$class_attr            = authica_ui_elements_build_class_attr( $token_class );
		?>
		<span class="authica-ui-control-shell authica-ui-datebox-shell<?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<?php if ( $disabled ) : ?>
				<span
					class="authica-ui-datebox-display authica-is-disabled"
					role="textbox"
					aria-disabled="true"
					aria-label="<?php echo esc_attr( $token_class ); ?>"
				>
					<?php echo esc_html( $example_display_value ); ?>
				</span>
			<?php else : ?>
				<span class="authica-ui-datebox-display" aria-hidden="true"><?php echo esc_html( $example_display_value ); ?></span>
				<input
					type="date"
					class="<?php echo esc_attr( $class_attr ); ?>"
					value="<?php echo esc_attr( $example_value ); ?>"
					data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
					aria-label="<?php echo esc_attr( $token_class ); ?>"
				/>
			<?php endif; ?>
			<span class="authica-ui-datebox-icon" aria-hidden="true">
				<svg viewBox="0 0 20 20" focusable="false" aria-hidden="true">
					<rect x="3.5" y="4.5" width="13" height="12" rx="2"></rect>
					<path d="M6.5 2.75v3.5M13.5 2.75v3.5M3.5 8.25h13"></path>
				</svg>
			</span>
		</span>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_numberbox' ) ) {
	function authica_ui_elements_render_numberbox( string $token_class, bool $disabled = false ) {
		if ( ! function_exists( 'authica_ui_render_numberbox' ) ) {
			return;
		}

		authica_ui_render_numberbox(
			array(
				'token_class' => $token_class,
				'disabled'    => $disabled,
				'value'       => '42',
				'min'         => '0',
				'max'         => '99',
				'step'        => '1',
			)
		);
	}
}

if ( ! function_exists( 'authica_ui_elements_render_textarea' ) ) {
	function authica_ui_elements_render_textarea( string $token_class, bool $disabled = false ) {
		$class_attr = authica_ui_elements_build_class_attr( $token_class );
		?>
		<div class="authica-ui-control-shell authica-ui-textarea-shell<?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-resizable-textarea>
			<textarea
				class="<?php echo esc_attr( $class_attr . ( $disabled ? ' authica-is-disabled' : '' ) ); ?>"
				rows="3"
				data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
				aria-label="<?php echo esc_attr( $token_class ); ?>"
				<?php echo $disabled ? 'disabled="disabled" aria-disabled="true" tabindex="-1"' : ''; ?>
			><?php echo esc_textarea( __( 'Example text area', 'authica' ) ); ?></textarea>
			<?php if ( ! $disabled ) : ?>
				<span class="authica-ui-textarea-resize-handle" aria-hidden="true"></span>
			<?php endif; ?>
		</div>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_selectbox' ) ) {
	function authica_ui_elements_render_selectbox( string $token_class, bool $disabled = false ) {
		if ( ! function_exists( 'authica_ui_render_selectbox' ) ) {
			return;
		}

		authica_ui_render_selectbox(
			array(
				'token_class' => $token_class,
				'disabled'    => $disabled,
				'options'     => array(
					__( 'Example option', 'authica' ) => __( 'Example option', 'authica' ),
					__( 'Second option', 'authica' )  => __( 'Second option', 'authica' ),
					__( 'Third option', 'authica' )   => __( 'Third option', 'authica' ),
				),
				'current'     => __( 'Example option', 'authica' ),
			)
		);
	}
}

if ( ! function_exists( 'authica_ui_elements_render_slider' ) ) {
	function authica_ui_elements_render_slider( string $token_class, bool $disabled = false ) {
		if ( ! function_exists( 'authica_ui_render_slider' ) ) {
			return;
		}

		authica_ui_render_slider(
			array(
				'token_class' => $token_class,
				'disabled'    => $disabled,
				'label'       => __( 'Opacity', 'authica' ),
				'value'       => 72,
				'min'         => 0,
				'max'         => 100,
				'step'        => 1,
			)
		);
	}
}

if ( ! function_exists( 'authica_ui_elements_render_checkbox' ) ) {
	function authica_ui_elements_render_checkbox( string $token_class, bool $checked = false, bool $disabled = false ) {
		$class_attr = authica_ui_elements_build_class_attr( $token_class );
		?>
		<label class="<?php echo esc_attr( $class_attr ); ?><?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<input type="checkbox" <?php checked( $checked ); ?> <?php disabled( $disabled ); ?> />
			<span class="authica-ui-check-control__switch" aria-hidden="true">
				<span class="authica-ui-check-control__thumb"></span>
			</span>
			<span class="authica-ui-check-control__text"><?php esc_html_e( 'Example', 'authica' ); ?></span>
		</label>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_tabs' ) ) {
	function authica_ui_elements_render_tabs( string $token_class, int $height = 46, bool $disabled = false ) {
		$height     = ( 30 === $height ) ? 30 : 46;
		$class_attr = authica_ui_elements_build_class_attr( $token_class );
		?>
		<div class="<?php echo esc_attr( $class_attr ); ?><?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-tabs data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"<?php echo $disabled ? ' data-authica-ui-tabs-disabled="1"' : ''; ?>>
			<button type="button" class="authica-ui-tabs__item authica-is-active<?php echo $disabled ? ' authica-is-disabled' : ''; ?>" aria-pressed="true"<?php echo $disabled ? ' disabled="disabled" aria-disabled="true" tabindex="-1"' : ''; ?>><span class="authica-ui-tabs__label"><?php esc_html_e( 'Tab 1', 'authica' ); ?></span></button>
			<button type="button" class="authica-ui-tabs__item<?php echo $disabled ? ' authica-is-disabled' : ''; ?>" aria-pressed="false"<?php echo $disabled ? ' disabled="disabled" aria-disabled="true" tabindex="-1"' : ''; ?>><span class="authica-ui-tabs__label"><?php esc_html_e( 'Tab 2', 'authica' ); ?></span></button>
			<button type="button" class="authica-ui-tabs__item<?php echo $disabled ? ' authica-is-disabled' : ''; ?>" aria-pressed="false"<?php echo $disabled ? ' disabled="disabled" aria-disabled="true" tabindex="-1"' : ''; ?>><span class="authica-ui-tabs__label"><?php esc_html_e( 'Tab 3', 'authica' ); ?></span></button>
		</div>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_table' ) ) {
	function authica_ui_elements_render_table( string $token_class, bool $disabled = false ) {
		$class_attr = authica_ui_elements_build_class_attr( $token_class );
		?>
		<?php $heading_class_attr = authica_ui_elements_build_class_attr( 'authica-ui-table-heading' ); ?>
		<div class="<?php echo esc_attr( $class_attr ); ?><?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<table class="authica-ui-table" aria-label="<?php echo esc_attr( $token_class ); ?>">
				<thead>
					<tr>
						<th class="<?php echo esc_attr( $heading_class_attr ); ?>"><?php esc_html_e( 'Column A', 'authica' ); ?></th>
						<th class="<?php echo esc_attr( $heading_class_attr ); ?>"><?php esc_html_e( 'Column B', 'authica' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><?php esc_html_e( 'Example 01', 'authica' ); ?></td>
						<td><?php esc_html_e( 'Value A', 'authica' ); ?></td>
					</tr>
					<tr>
						<td><?php esc_html_e( 'Example 02', 'authica' ); ?></td>
						<td><?php esc_html_e( 'Value B', 'authica' ); ?></td>
					</tr>
					<tr>
						<td><?php esc_html_e( 'Example 03', 'authica' ); ?></td>
						<td><?php esc_html_e( 'Value C', 'authica' ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>
		<?php
	}
}


if ( ! function_exists( 'authica_ui_elements_render_typography' ) ) {
	function authica_ui_elements_render_typography() {
		$samples = array(
			'authica-ui-page-title'    => __( 'Page title example', 'authica' ),
			'authica-ui-page-subtitle' => __( 'Use this for short page introductions and supporting text under the main heading.', 'authica' ),
			'authica-ui-section-title' => __( 'Section title example', 'authica' ),
			'authica-ui-card-title'    => __( 'Card title example', 'authica' ),
			'authica-ui-body'          => __( 'Body text is used for standard descriptions, settings explanations, and readable content inside cards.', 'authica' ),
			'authica-ui-muted'         => __( 'Muted text is for secondary help content, status notes, and lower-emphasis supporting copy.', 'authica' ),
			'authica-ui-label'         => __( 'FIELD LABEL', 'authica' ),
			'authica-ui-meta'          => __( 'Updated 2 minutes ago', 'authica' ),
			'authica-ui-table-heading' => __( 'Table heading', 'authica' ),
		);

		$tags = array(
			'authica-ui-page-title'    => 'h1',
			'authica-ui-page-subtitle' => 'p',
			'authica-ui-section-title' => 'h2',
			'authica-ui-card-title'    => 'h3',
			'authica-ui-body'          => 'p',
			'authica-ui-muted'         => 'p',
			'authica-ui-label'         => 'span',
			'authica-ui-meta'          => 'span',
			'authica-ui-table-heading' => 'span',
		);
		?>
		<?php $meta_class_attr = authica_ui_elements_build_class_attr( 'authica-ui-meta' ); ?>
		<div class="authica-ui-preview__items authica-ui-preview__items--type">
			<?php foreach ( $samples as $token_class => $sample_text ) : ?>
				<?php
				$class_attr = authica_ui_elements_build_class_attr( $token_class );
				$tag        = isset( $tags[ $token_class ] ) ? $tags[ $token_class ] : 'p';
				?>
				<div class="authica-ui-spec authica-ui-spec--type">
					<div class="authica-ui-spec__name <?php echo esc_attr( $meta_class_attr ); ?>"><?php echo esc_html( $token_class ); ?></div>
					<<?php echo esc_html( $tag ); ?> class="<?php echo esc_attr( $class_attr ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>" title="<?php echo esc_attr( $token_class ); ?>"><?php echo esc_html( $sample_text ); ?></<?php echo esc_html( $tag ); ?>>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}


if ( ! function_exists( 'authica_ui_elements_render_pill' ) ) {
	function authica_ui_elements_render_pill( string $token_class, string $label, bool $disabled = false ) {
		$classes = array( 'authica-ui-pill' );

		if ( false !== strpos( $token_class, 'primary' ) ) {
			$classes[] = 'authica-ui-pill--primary';
		} else {
			$classes[] = 'authica-ui-pill--secondary';
		}

		if ( $disabled ) {
			$classes[] = 'authica-is-disabled';
		}
		?>
		<span class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>" title="<?php echo esc_attr( $token_class ); ?>">
			<span class="authica-ui-pill__label"><?php echo esc_html( $label ); ?></span>
		</span>
		<?php
	}
}


if ( ! function_exists( 'authica_ui_elements_render_callout' ) ) {
	function authica_ui_elements_render_callout() {
		authica_ui_render_callout();
	}
}

if ( ! function_exists( 'authica_ui_elements_render_card' ) ) {
	function authica_ui_elements_render_card( string $token_class ) {
		$class_attr = authica_ui_elements_build_class_attr( $token_class );
		$title      = __( 'Regular Card', 'authica' );
		$lines      = array(
			__( 'Flat primary.', 'authica' ),
		);

		if ( 'authica-ui-card-status-y' === $token_class ) {
			$title = __( 'Status Card', 'authica' );
			$lines = array(
				__( 'Yellow accent.', 'authica' ),
			);
		} elseif ( 'authica-ui-card-status-g' === $token_class ) {
			$title = __( 'Status Card', 'authica' );
			$lines = array(
				__( 'Green accent.', 'authica' ),
			);
		} elseif ( 'authica-ui-card-status-r' === $token_class ) {
			$title = __( 'Status Card', 'authica' );
			$lines = array(
				__( 'Red accent.', 'authica' ),
			);
		}
		?>
		<div class="<?php echo esc_attr( $class_attr ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>" title="<?php echo esc_attr( $token_class ); ?>">
			<div class="authica-ui-card__head">
				<h3 class="authica-ui-card__title authica-ui-card-title"><?php echo esc_html( $title ); ?></h3>
			</div>
			<div class="authica-ui-card__body">
				<?php foreach ( $lines as $line ) : ?>
					<span class="authica-ui-card__line"><?php echo esc_html( $line ); ?></span>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}


if ( ! function_exists( 'authica_ui_elements_render_theme_cards' ) ) {
	function authica_ui_elements_render_theme_cards( string $mode ) {
		$tokens = authica_admin_ui_get_runtime_tokens( authica_ui_elements_build_preview_settings( $mode ) );
		$style  = authica_ui_elements_get_style_attr( $tokens );
		$mode   = ( 'dark' === $mode ) ? 'dark' : 'light';
		?>
		<div class="authica-ui-theme-stack__cards-scope authica-ui-elements-card--<?php echo esc_attr( $mode ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<div class="authica-ui-theme-stack__cards">
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-regular</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-regular' ); ?>
				</div>
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-status-y</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-status-y' ); ?>
				</div>
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-status-g</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-status-g' ); ?>
				</div>
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-status-r</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-status-r' ); ?>
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_theme_card' ) ) {

	function authica_ui_elements_render_theme_card( string $mode, string $title, string $description ) {
		$tokens = authica_admin_ui_get_runtime_tokens( authica_ui_elements_build_preview_settings( $mode ) );
		$style  = authica_ui_elements_get_style_attr( $tokens );
		$mode   = ( 'dark' === $mode ) ? 'dark' : 'light';
		?>
		<?php
			$page_title_class_attr    = authica_ui_elements_build_class_attr( 'authica-ui-page-title' );
			$page_subtitle_class_attr = authica_ui_elements_build_class_attr( 'authica-ui-page-subtitle' );
			$label_class_attr         = authica_ui_elements_build_class_attr( 'authica-ui-table-heading' );
		?>
		<section class="authica-ui-elements-card authica-ui-preview-scope authica-ui-elements-card--<?php echo esc_attr( $mode ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<div class="authica-ui-elements-card__head">
				<h2 class="authica-ui-elements-card__title <?php echo esc_attr( $page_title_class_attr ); ?>"><?php echo esc_html( $title ); ?></h2>
				<p class="authica-ui-elements-card__desc <?php echo esc_attr( $page_subtitle_class_attr ); ?>"><?php echo esc_html( $description ); ?></p>
			</div>

			<div class="authica-ui-preview authica-ui-preview--<?php echo esc_attr( $mode ); ?>">
				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">Headings &amp; text</div>
					<?php authica_ui_elements_render_typography(); ?>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px pills</div>
					<div class="authica-ui-preview__rows">
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact">
								<div class="authica-ui-spec__name">authica-ui-pill-primary-30</div>
								<?php authica_ui_elements_render_pill( 'authica-ui-pill-primary-30', __( 'primary badge', 'authica' ) ); ?>
							</div>
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
								<div class="authica-ui-spec__name">authica-ui-pill-primary-30-disabled</div>
								<?php authica_ui_elements_render_pill( 'authica-ui-pill-primary-30-disabled', __( 'primary badge', 'authica' ), true ); ?>
							</div>
						</div>
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact">
								<div class="authica-ui-spec__name">authica-ui-pill-secondary-30</div>
								<?php authica_ui_elements_render_pill( 'authica-ui-pill-secondary-30', __( 'secondary badge', 'authica' ) ); ?>
							</div>
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
								<div class="authica-ui-spec__name">authica-ui-pill-secondary-30-disabled</div>
								<?php authica_ui_elements_render_pill( 'authica-ui-pill-secondary-30-disabled', __( 'secondary badge', 'authica' ), true ); ?>
							</div>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">Callout</div>
					<div class="authica-ui-preview__rows">
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--callout">
								<div class="authica-ui-spec__name">authica-ui-callout</div>
								<?php authica_ui_elements_render_callout(); ?>
							</div>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">46px CTA button</div>
					<div class="authica-ui-preview__rows">
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact">
								<div class="authica-ui-spec__name">authica-ui-button-cta-46</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-46' ); ?>
								<div class="authica-ui-spec__name">authica-ui-button-cta-trial-46</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-trial-46' ); ?>
								<div class="authica-ui-spec__name">authica-ui-button-cta-secondary-46</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-secondary-46' ); ?>
								<div class="authica-ui-spec__name">authica-ui-button-cta-trial-secondary-46</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-trial-secondary-46' ); ?>
							</div>
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
								<div class="authica-ui-spec__name">authica-ui-button-cta-46-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-46-disabled', true ); ?>
								<div class="authica-ui-spec__name">authica-ui-button-cta-trial-46-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-trial-46-disabled', true ); ?>
								<div class="authica-ui-spec__name">authica-ui-button-cta-secondary-46-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-secondary-46-disabled', true ); ?>
								<div class="authica-ui-spec__name">authica-ui-button-cta-trial-secondary-46-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-cta-trial-secondary-46-disabled', true ); ?>
							</div>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">46px buttons</div>
					<div class="authica-ui-preview__rows">
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact">
								<div class="authica-ui-spec__name">authica-ui-button-primary-46</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-primary-46' ); ?>
							</div>
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
								<div class="authica-ui-spec__name">authica-ui-button-primary-46-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-primary-46-disabled', true ); ?>
							</div>
						</div>
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact">
								<div class="authica-ui-spec__name">authica-ui-button-secondary-46</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-secondary-46' ); ?>
							</div>
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
								<div class="authica-ui-spec__name">authica-ui-button-secondary-46-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-secondary-46-disabled', true ); ?>
							</div>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px buttons</div>
					<div class="authica-ui-preview__rows">
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact">
								<div class="authica-ui-spec__name">authica-ui-button-primary-30</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-primary-30' ); ?>
							</div>
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
								<div class="authica-ui-spec__name">authica-ui-button-primary-30-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-primary-30-disabled', true ); ?>
							</div>
						</div>
						<div class="authica-ui-preview__row">
							<div class="authica-ui-spec authica-ui-spec--compact">
								<div class="authica-ui-spec__name">authica-ui-button-secondary-30</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-secondary-30' ); ?>
							</div>
							<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
								<div class="authica-ui-spec__name">authica-ui-button-secondary-30-disabled</div>
								<?php authica_ui_elements_render_button( 'authica-ui-button-secondary-30-disabled', true ); ?>
							</div>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">46px tabs</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec authica-ui-spec--tabs">
							<div class="authica-ui-spec__name">authica-ui-tabs-46</div>
							<?php authica_ui_elements_render_tabs( 'authica-ui-tabs-46', 46 ); ?>
						</div>
						<div class="authica-ui-spec authica-ui-spec--tabs authica-ui-spec--name-muted">
							<div class="authica-ui-spec__name">authica-ui-tabs-46-disabled</div>
							<?php authica_ui_elements_render_tabs( 'authica-ui-tabs-46-disabled', 46, true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px tabs</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec authica-ui-spec--tabs">
							<div class="authica-ui-spec__name">authica-ui-tabs-30</div>
							<?php authica_ui_elements_render_tabs( 'authica-ui-tabs-30', 30 ); ?>
						</div>
						<div class="authica-ui-spec authica-ui-spec--tabs authica-ui-spec--name-muted">
							<div class="authica-ui-spec__name">authica-ui-tabs-30-disabled</div>
							<?php authica_ui_elements_render_tabs( 'authica-ui-tabs-30-disabled', 30, true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px hamburger menu button</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec authica-ui-spec--compact">
							<div class="authica-ui-spec__name">authica-ui-menu-button-30</div>
							<?php authica_ui_elements_render_menu_button( 'authica-ui-menu-button-30' ); ?>
						</div>
						<div class="authica-ui-spec authica-ui-spec--compact">
							<div class="authica-ui-spec__name">authica-ui-menu-button-30-disabled</div>
							<?php authica_ui_elements_render_menu_button( 'authica-ui-menu-button-30-disabled', true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px text box</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-textbox-30</div>
							<?php authica_ui_elements_render_textbox( 'authica-ui-textbox-30' ); ?>
						</div>
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-textbox-30-disabled</div>
							<?php authica_ui_elements_render_textbox( 'authica-ui-textbox-30-disabled', true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px date picker</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-datebox-30</div>
							<?php authica_ui_elements_render_datepicker( 'authica-ui-datebox-30' ); ?>
						</div>
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-datebox-30-disabled</div>
							<?php authica_ui_elements_render_datepicker( 'authica-ui-datebox-30-disabled', true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px number box</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-numberbox-30</div>
							<?php authica_ui_elements_render_numberbox( 'authica-ui-numberbox-30' ); ?>
						</div>
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-numberbox-30-disabled</div>
							<?php authica_ui_elements_render_numberbox( 'authica-ui-numberbox-30-disabled', true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">70px text area</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-textarea-70</div>
							<?php authica_ui_elements_render_textarea( 'authica-ui-textarea-70' ); ?>
						</div>
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-textarea-70-disabled</div>
							<?php authica_ui_elements_render_textarea( 'authica-ui-textarea-70-disabled', true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px drop box</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-selectbox-30</div>
							<?php authica_ui_elements_render_selectbox( 'authica-ui-selectbox-30' ); ?>
						</div>
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-selectbox-30-disabled</div>
							<?php authica_ui_elements_render_selectbox( 'authica-ui-selectbox-30-disabled', true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">30px slider</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-slider-30</div>
							<?php authica_ui_elements_render_slider( 'authica-ui-slider-30' ); ?>
						</div>
						<div class="authica-ui-spec">
							<div class="authica-ui-spec__name">authica-ui-slider-30-disabled</div>
							<?php authica_ui_elements_render_slider( 'authica-ui-slider-30-disabled', true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">Checkbox</div>
					<div class="authica-ui-preview__items authica-ui-preview__items--checks">
						<div class="authica-ui-spec authica-ui-spec--compact">
							<div class="authica-ui-spec__name">authica-ui-checkbox-30-checked</div>
							<?php authica_ui_elements_render_checkbox( 'authica-ui-checkbox-30-checked', true, false ); ?>
						</div>
						<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
							<div class="authica-ui-spec__name">authica-ui-checkbox-30-checked-disabled</div>
							<?php authica_ui_elements_render_checkbox( 'authica-ui-checkbox-30-checked-disabled', true, true ); ?>
						</div>
						<div class="authica-ui-spec authica-ui-spec--compact">
							<div class="authica-ui-spec__name">authica-ui-checkbox-30-unchecked</div>
							<?php authica_ui_elements_render_checkbox( 'authica-ui-checkbox-30-unchecked', false, false ); ?>
						</div>
						<div class="authica-ui-spec authica-ui-spec--compact authica-ui-spec--name-muted">
							<div class="authica-ui-spec__name">authica-ui-checkbox-30-unchecked-disabled</div>
							<?php authica_ui_elements_render_checkbox( 'authica-ui-checkbox-30-unchecked-disabled', false, true ); ?>
						</div>
					</div>
				</div>

				<div class="authica-ui-preview__group">
					<div class="authica-ui-preview__label <?php echo esc_attr( $label_class_attr ); ?>">Table</div>
					<div class="authica-ui-preview__items">
						<div class="authica-ui-spec authica-ui-spec--table">
							<div class="authica-ui-spec__name">authica-ui-table-default</div>
							<?php authica_ui_elements_render_table( 'authica-ui-table-default', false ); ?>
						</div>
						<div class="authica-ui-spec authica-ui-spec--table">
							<div class="authica-ui-spec__name">authica-ui-table-default-disabled</div>
							<?php authica_ui_elements_render_table( 'authica-ui-table-default-disabled', true ); ?>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}


if ( ! function_exists( 'authica_ui_elements_render_cards_row' ) ) {
	function authica_ui_elements_render_cards_row( string $mode, string $title ) {
		$tokens = authica_admin_ui_get_runtime_tokens( authica_ui_elements_build_preview_settings( $mode ) );
		$style  = authica_ui_elements_get_style_attr( $tokens );
		$mode   = ( 'dark' === $mode ) ? 'dark' : 'light';
		?>
		<section class="authica-ui-card-showcase__theme authica-ui-card-showcase__theme--<?php echo esc_attr( $mode ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<div class="authica-ui-card-showcase__head">
				<h2 class="authica-ui-card-showcase__title authica-ui-page-title"><?php echo esc_html( $title ); ?></h2>
			</div>
			<div class="authica-ui-card-showcase__row">
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-regular</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-regular' ); ?>
				</div>
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-status-y</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-status-y' ); ?>
				</div>
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-status-g</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-status-g' ); ?>
				</div>
				<div class="authica-ui-spec authica-ui-spec--compact">
					<div class="authica-ui-spec__name">authica-ui-card-status-r</div>
					<?php authica_ui_elements_render_card( 'authica-ui-card-status-r' ); ?>
				</div>
			</div>
		</section>
		<?php
	}
}

if ( ! function_exists( 'authica_ui_elements_render_page' ) ) {

	function authica_ui_elements_render_page() {
		if ( ! current_user_can( 'manage_options' ) || ! authica_ui_elements_has_allowed_license() ) {
			wp_safe_redirect( admin_url( 'admin.php?page=authica' ) );
			exit;
		}
		?>
		<div class="wrap authica-saas-admin authica-admin-wrap is-pro authica-saas-page authica-saas-page--ui-elements authica-ui-core-page authica-ui-scope authica-dashboard-preload">
			<div class="authica-saas-header authica-saas-pagehead authica-ui-elements-pagehead">
				<div class="authica-saas-pagehead__text authica-ui-core-type-scope">
					<h1 class="authica-saas-pagehead__title authica-ui-page-title"><?php esc_html_e( 'Authica Branding UI Elements', 'authica' ); ?></h1>
					<p class="authica-ui-page-subtitle authica-ui-elements-pagehead__subtitle"><?php esc_html_e( 'Preview Authica shared UI tokens and classes in one place before rolling them out across the plugin.', 'authica' ); ?></p>
				</div>

				<div class="authica-saas-header__actions authica-ui-elements-pagehead__actions authica-ui-elements-button-scope">
					<button
						type="button"
						class="<?php echo esc_attr( authica_ui_elements_build_class_attr( 'authica-ui-button-secondary-30', array( 'authica-ui-elements-back-button' ) ) ); ?>"
						data-authica-ui-token="authica-ui-button-secondary-30"
						data-authica-ui-nav-url="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
						aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					>
						<span class="dashicons dashicons-undo" aria-hidden="true"></span>
						<span class="authica-ui-btn__label"><?php esc_html_e( 'Back', 'authica' ); ?></span>
					</button>
				</div>
			</div>

			<div class="authica-ui-elements-grid">
				<div class="authica-ui-theme-stack authica-ui-theme-stack--dark">
					<?php authica_ui_elements_render_theme_cards( 'dark' ); ?>
					<?php
					authica_ui_elements_render_theme_card(
						'dark',
						__( 'Default dark theme', 'authica' ),
						__( 'Uses the original default dark primary, secondary, and accent colors.', 'authica' )
					);
					?>
				</div>
				<div class="authica-ui-theme-stack authica-ui-theme-stack--light">
					<?php authica_ui_elements_render_theme_cards( 'light' ); ?>
					<?php
					authica_ui_elements_render_theme_card(
						'light',
						__( 'Default light theme', 'authica' ),
						__( 'Uses the original default light primary, secondary, and accent colors.', 'authica' )
					);
					?>
				</div>
			</div>
		</div>
		<?php
	}
}
