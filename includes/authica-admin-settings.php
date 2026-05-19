<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_dev_library = __DIR__ . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! defined( 'AUTHICA_ADMIN_SETTINGS_SLUG' ) ) {
	define( 'AUTHICA_ADMIN_SETTINGS_SLUG', 'authica-admin-settings' );
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Admin Settings', 'authica' ),
			__( 'Admin Settings', 'authica' ),
			'manage_options',
			AUTHICA_ADMIN_SETTINGS_SLUG,
			'authica_admin_settings_page'
		);
	},
	20
);

add_action(
	'admin_head',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$href = 'admin.php?page=' . rawurlencode( AUTHICA_ADMIN_SETTINGS_SLUG );
		echo '<style>#adminmenu a[href="' . esc_attr( $href ) . '"]{display:none !important;}</style>';
	}
);

add_action( 'admin_enqueue_scripts', 'authica_admin_settings_enqueue_assets' );

function authica_admin_settings_enqueue_assets( $hook ): void {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( AUTHICA_ADMIN_SETTINGS_SLUG ) ) {
		return;
	}

	$style_rel   = 'assets/css/authica-admin-settings.css';
	$style_path  = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url   = plugin_dir_url( AUTHICA_FILE ) . $style_rel;
	$script_rel  = 'assets/js/authica-admin-settings.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-admin-settings', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-admin-settings', $script_url, array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );

		if ( function_exists( 'authica_admin_ui_get_preset_palette_map' ) ) {
			wp_localize_script(
				'authica-admin-settings',
				'AuthicaAdminSettingsConfig',
				array(
					'presets' => authica_admin_ui_get_preset_palette_map(),
				)
			);
		}
	}
}

if ( ! function_exists( 'authica_admin_settings_render_selectbox' ) ) {
	/**
	 * @param array<string, mixed> $args Selectbox config.
	 */
	function authica_admin_settings_render_selectbox( array $args ): void {
		if ( ! function_exists( 'authica_ui_render_selectbox' ) ) {
			return;
		}

		authica_ui_render_selectbox(
			array(
				'token_class'           => 'authica-ui-selectbox-30',
				'name'                  => isset( $args['name'] ) ? (string) $args['name'] : '',
				'current'               => isset( $args['current'] ) ? (string) $args['current'] : '',
				'options'               => isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : array(),
				'menu_id'               => isset( $args['menu_id'] ) ? (string) $args['menu_id'] : '',
				'include_native_select' => true,
				'select_data_attr'      => isset( $args['select_data_attr'] ) ? (string) $args['select_data_attr'] : '',
				'wrapper_data_attr'     => 'data-authica-ui-dropdown-fixed',
				'wrapper_classes'       => array( 'authica-admin-settings-select' ),
			)
		);
	}
}

if ( ! function_exists( 'authica_admin_settings_render_numberbox' ) ) {
	/**
	 * @param array<string, mixed> $args Numberbox config.
	 */
	function authica_admin_settings_render_numberbox( array $args ): void {
		if ( ! function_exists( 'authica_ui_render_numberbox' ) ) {
			return;
		}

		authica_ui_render_numberbox(
			array(
				'token_class'     => 'authica-ui-numberbox-30',
				'name'            => isset( $args['name'] ) ? (string) $args['name'] : '',
				'value'           => isset( $args['value'] ) ? (string) (int) $args['value'] : '0',
				'min'             => isset( $args['min'] ) ? (string) (int) $args['min'] : '0',
				'max'             => isset( $args['max'] ) ? (string) (int) $args['max'] : '48',
				'step'            => isset( $args['step'] ) ? (string) (int) $args['step'] : '1',
				'id'              => isset( $args['id'] ) ? (string) $args['id'] : '',
				'data_attr_name'  => isset( $args['data_attr_name'] ) ? (string) $args['data_attr_name'] : '',
				'data_attr_value' => isset( $args['data_attr_value'] ) ? (string) $args['data_attr_value'] : '',
				'wrapper_classes' => array( 'authica-admin-settings-numberbox' ),
			)
		);
	}
}

function authica_admin_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
	}

	if ( ! function_exists( 'authica_admin_ui_get_settings' ) || ! function_exists( 'authica_admin_ui_sanitize_settings' ) ) {
		wp_die( esc_html__( 'Authica UI settings are not available.', 'authica' ) );
	}

	if (
		isset( $_POST['authica_admin_settings_nonce'] )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['authica_admin_settings_nonce'] ) ), 'authica_save_admin_settings' )
	) {
		$posted = array();

		if ( isset( $_POST['authica_admin_ui'] ) && is_array( $_POST['authica_admin_ui'] ) ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized by authica_admin_ui_sanitize_settings().
			$posted = wp_unslash( $_POST['authica_admin_ui'] );
		}

		$settings = authica_admin_ui_sanitize_settings( $posted );
		update_option( 'authica_admin_ui_settings', $settings, false );
	} else {
		$settings = authica_admin_ui_get_settings();
	}

	$theme_mode_options = array(
		'light' => __( 'Light', 'authica' ),
		'dark'  => __( 'Dark', 'authica' ),
	);

	$theme_preset_options = array(
		'default' => __( 'Default', 'authica' ),
		'amber'   => __( 'Amber', 'authica' ),
		'blue'    => __( 'Blue', 'authica' ),
		'cyan'    => __( 'Cyan', 'authica' ),
		'emerald' => __( 'Emerald', 'authica' ),
		'fuchsia' => __( 'Fuchsia', 'authica' ),
		'green'   => __( 'Green', 'authica' ),
		'indigo'  => __( 'Indigo', 'authica' ),
		'lime'    => __( 'Lime', 'authica' ),
		'orange'  => __( 'Orange', 'authica' ),
		'pink'    => __( 'Pink', 'authica' ),
		'custom'  => __( 'Custom', 'authica' ),
	);

	$authica_documentation_url = 'https://authica.net/documentation/admin-settings/';
	$auto_checkbox_token = ! empty( $settings['auto_daylight'] ) ? 'authica-ui-checkbox-30-checked' : 'authica-ui-checkbox-30-unchecked';
	?>
	<div class="wrap authica-saas-admin authica-admin-wrap authica-ui-scope authica-saas-page authica-saas-page--admin-settings authica-dashboard-preload">
		<div class="authica-admin-settings-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Admin Settings', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-admin-settings-pagehead__subtitle"><?php esc_html_e( 'Control the Authica admin interface theme, palette, automatic light/dark behavior, and shared corner radius values from one dedicated page.', 'authica' ); ?></p>
			</div>
			<div class="authica-admin-settings-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-admin-settings-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( $authica_documentation_url ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-admin-settings-back-button' ) ) ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
					aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					draggable="false"
				>
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

		<form method="post" class="authica-admin-settings-form" autocomplete="off" data-authica-ui-submit-feedback="1">
			<?php wp_nonce_field( 'authica_save_admin_settings', 'authica_admin_settings_nonce' ); ?>
			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-admin-settings-card' ) ) ); ?>">
				<div class="authica-ui-card__body">
					<div class="authica-admin-settings-card__head">
						<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Theme & Palette', 'authica' ); ?></h2>
						<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-admin-settings-card__intro' ) ) ); ?>"><?php esc_html_e( 'These settings drive the shared UI Core tokens used across Authica admin pages.', 'authica' ); ?></p>
					</div>

					<div class="authica-admin-settings-stack">
						<div class="authica-admin-settings-row authica-admin-settings-row--toggle">
							<div class="authica-admin-settings-row__label-wrap">
								<label class="authica-admin-settings-row__label <?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Automatic Light/Dark Mode', 'authica' ); ?></label>
							</div>
							<div class="authica-admin-settings-row__control">
								<label class="<?php echo esc_attr( authica_ui_token_class( $auto_checkbox_token, array( 'authica-admin-settings-toggle' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $auto_checkbox_token ); ?>">
									<input type="checkbox" name="authica_admin_ui[auto_daylight]" value="1" data-authica-theme-auto="1" <?php checked( ! empty( $settings['auto_daylight'] ) ); ?> />
									<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
									<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Automatic Light/Dark Mode', 'authica' ); ?></span>
								</label>
							</div>
						</div>

						<div class="authica-admin-settings-row">
							<div class="authica-admin-settings-row__label-wrap"><label class="authica-admin-settings-row__label <?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Theme Mode', 'authica' ); ?></label></div>
							<div class="authica-admin-settings-row__control">
								<?php authica_admin_settings_render_selectbox( array( 'name' => 'authica_admin_ui[mode]', 'current' => $settings['mode'], 'options' => $theme_mode_options, 'select_data_attr' => 'data-authica-theme-mode', 'wrapper_data_attr' => 'data-authica-admin-settings-theme-mode', 'menu_id' => 'authica-admin-settings-theme-mode-menu' ) ); ?>
							</div>
						</div>

						<div class="authica-admin-settings-row">
							<div class="authica-admin-settings-row__label-wrap"><label class="authica-admin-settings-row__label <?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Palette', 'authica' ); ?></label></div>
							<div class="authica-admin-settings-row__control">
								<?php authica_admin_settings_render_selectbox( array( 'name' => 'authica_admin_ui[preset]', 'current' => $settings['preset'], 'options' => $theme_preset_options, 'select_data_attr' => 'data-authica-theme-preset', 'wrapper_data_attr' => 'data-authica-admin-settings-theme-preset', 'menu_id' => 'authica-admin-settings-theme-preset-menu' ) ); ?>
							</div>
						</div>

						<div class="authica-admin-settings-row authica-admin-settings-row--swatches">
							<div class="authica-admin-settings-row__label-wrap"><div class="authica-admin-settings-row__label <?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Colors', 'authica' ); ?></div></div>
							<div class="authica-admin-settings-row__control">
								<div class="authica-admin-settings-swatches">
									<?php foreach ( array( 'primary' => __( 'Primary', 'authica' ), 'secondary' => __( 'Secondary', 'authica' ), 'accent' => __( 'Accent', 'authica' ) ) as $key => $label ) : ?>
										<label class="authica-admin-settings-swatchfield">
											<span class="authica-admin-settings-field__label <?php echo esc_attr( authica_ui_token_class( 'authica-ui-label' ) ); ?>"><?php echo esc_html( $label ); ?></span>
											<span class="authica-admin-settings-swatchshell" style="<?php echo esc_attr( '--authica-admin-settings-swatch-color:' . $settings[ $key ] . ';' ); ?>">
												<input type="color" name="authica_admin_ui[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $settings[ $key ] ); ?>" data-authica-theme-color="<?php echo esc_attr( $key ); ?>">
											</span>
											<code class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-label' ) ); ?>" data-authica-theme-value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( strtoupper( $settings[ $key ] ) ); ?></code>
										</label>
									<?php endforeach; ?>
								</div>
							</div>
						</div>

						<div class="authica-admin-settings-subsection">
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-admin-settings-subsection__title' ) ) ); ?>"><?php esc_html_e( 'Corner Radius', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-admin-settings-card__intro' ) ) ); ?>"><?php esc_html_e( 'Set the shared corner radius used by Authica admin cards, controls, tabs, and buttons.', 'authica' ); ?></p>
						</div>

						<?php
						$radius_fields = array(
							'radius_tl' => __( 'Top Left', 'authica' ),
							'radius_tr' => __( 'Top Right', 'authica' ),
							'radius_br' => __( 'Bottom Right', 'authica' ),
							'radius_bl' => __( 'Bottom Left', 'authica' ),
						);
						foreach ( $radius_fields as $key => $label ) :
							?>
							<div class="authica-admin-settings-row authica-admin-settings-row--number">
								<div class="authica-admin-settings-row__label-wrap"><label for="authica-admin-settings-<?php echo esc_attr( str_replace( '_', '-', $key ) ); ?>" class="authica-admin-settings-row__label <?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php echo esc_html( $label ); ?></label></div>
								<div class="authica-admin-settings-row__control">
									<?php authica_admin_settings_render_numberbox( array( 'name' => 'authica_admin_ui[' . $key . ']', 'value' => $settings[ $key ], 'min' => 0, 'max' => 48, 'step' => 1, 'data_attr_name' => 'data-authica-theme-radius', 'data_attr_value' => $key, 'id' => 'authica-admin-settings-' . str_replace( '_', '-', $key ) ) ); ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<div class="authica-admin-settings-actions authica-ui-elements-button-scope">
				<button type="submit" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-46', array( 'authica-admin-settings-save-button' ) ) ); ?>" data-authica-ui-submit-feedback-button="1" data-label-default="<?php echo esc_attr__( 'Save Changes', 'authica' ); ?>" data-label-saving="<?php echo esc_attr__( 'Saving...', 'authica' ); ?>" data-label-saved="<?php echo esc_attr__( 'Saved', 'authica' ); ?>"><span class="authica-ui-btn__label"><?php esc_html_e( 'Save Changes', 'authica' ); ?></span></button>
			</div>
		</form>
	</div>
	<?php
}
