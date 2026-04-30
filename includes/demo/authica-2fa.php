<?php
/**
 * Authica – 2FA (TOTP) – Demo/Preview (Free).
 *
 * IMPORTANT:
 * - Keep same submenu slug/naming as Pro ("authica-2fa", function authica_2fa_page).
 * - Disable all functionality (no saving, no reset, no profile hooks, no authenticate filter).
 * - UI is visible as a locked preview, with CTA to pricing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_core_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_core_library ) ) {
	require_once $authica_ui_core_library;
}

if ( ! function_exists( 'authica_2fa_render_selectbox' ) ) {
	/**
	 * Render 2FA selectbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Selectbox args.
	 */
	function authica_2fa_render_selectbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-selectbox-30-disabled' : 'authica-ui-selectbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		$args['include_native_select'] = true;
		authica_ui_render_selectbox( $args );
	}
}

if ( ! function_exists( 'authica_2fa_render_numberbox' ) ) {
	/**
	 * Render 2FA numberbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Numberbox args.
	 */
	function authica_2fa_render_numberbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-numberbox-30-disabled' : 'authica-ui-numberbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_numberbox( $args );
	}
}

/* -------------------------------------------------------------------------
 * Admin menu: 2FA (TOTP) settings page (Demo)
 * ---------------------------------------------------------------------- */

// Register 2FA (TOTP) under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {
	add_submenu_page(
		'authica',
		__( '2FA (TOTP)', 'authica' ),
		__( '2FA (TOTP)', 'authica' ),
		'manage_options',
		'authica-2fa',
		'authica_2fa_page'
	);
}, 20 );

// Hide the submenu link in the left menu UI (do NOT remove_submenu_page).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-2fa"] { display:none !important; }
	</style>';
} );

add_action( 'admin_enqueue_scripts', 'authica_2fa_demo_admin_enqueue' );

/**
 * Enqueue page-local 2FA demo assets.
 *
 * @param string $hook Current admin hook.
 * @return void
 */
function authica_2fa_demo_admin_enqueue( $hook ) {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-2fa' ) ) {
		return;
	}

	$style_rel  = 'includes/demo/authica-2fa.css';
	$style_path = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url  = plugin_dir_url( AUTHICA_FILE ) . $style_rel;
	$script_rel = 'includes/demo/authica-2fa.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-2fa-demo', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-2fa-demo', $script_url, array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );
	}
}

/**
 * Render the 2FA (TOTP) settings page (Demo).
 *
 * @return void
 */
function authica_2fa_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage these settings.', 'authica' ) );
	}

	$enabled          = false;
	$enforcement      = 'optional';
	$scope            = 'admins';
	$grace_days       = 7;
	$remember_enabled = true;
	$remember_days    = 30;
	$wrapper_classes  = array(
		'wrap',
		'authica-admin-wrap',
		'authica-saas-admin',
		'authica-ui-scope',
		'authica-saas-page',
		'authica-saas-page--2fa',
		'authica-dashboard-preload',
		'authica-saas-page--demo',
		'is-free',
	);
	?>
	<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
		<div class="authica-2fa-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Two-Factor Authentication', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-2fa-pagehead__subtitle"><?php esc_html_e( 'Add a second step to WordPress logins using time-based one-time passwords (TOTP). Users confirm sign-in with a 6-digit code from an authenticator app, making stolen passwords significantly less useful for attackers.', 'authica' ); ?></p>
				<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-2fa-pagehead__callout' ) ) ); ?>
			</div>
			<div class="authica-2fa-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-2fa-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( 'https://authica.net/2fa/' ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-2fa-back-button' ) ) ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
					aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					draggable="false"
				>
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

		<div class="authica-2fa-stack">
			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-2fa-card' ) ) ); ?>">
				<div class="authica-ui-card__body">
					<div class="authica-2fa-card__head">
						<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Global Settings', 'authica' ); ?></h2>
						<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-2fa-card__intro' ) ) ); ?>"><?php esc_html_e( 'These controls determine whether 2FA is active, who is prompted or required to enroll, and whether trusted devices can bypass repeated prompts for a limited time. Compatible with standard TOTP apps including 1Password, Google Authenticator, Authy, Microsoft Authenticator, and most TOTP-compatible authenticators.', 'authica' ); ?></p>
					</div>

					<div class="authica-2fa-form" aria-disabled="true">
						<div class="authica-2fa-field authica-2fa-field--toggle">
							<div class="authica-2fa-field__label-wrap">
								<label for="authica_2fa_enabled" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable 2FA (TOTP)', 'authica' ); ?></label>
							</div>
							<div class="authica-2fa-field__control">
								<div class="authica-2fa-toggle-row">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-2fa-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
										<input type="checkbox" id="authica_2fa_enabled" disabled aria-disabled="true" />
										<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
										<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable 2FA (TOTP)', 'authica' ); ?></span>
									</label>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-2fa-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Require a 6-digit TOTP code after the username and password step.', 'authica' ); ?></span>
								</div>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-2fa-field__help' ) ) ); ?>"><?php esc_html_e( 'When disabled, users will not be prompted for a code. Existing enrollments remain stored but are ignored until re-enabled.', 'authica' ); ?></p>
							</div>
						</div>

						<div class="authica-2fa-field">
							<div class="authica-2fa-field__label-wrap">
								<label for="authica_2fa_enforcement" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Enforcement Mode', 'authica' ); ?></label>
							</div>
							<div class="authica-2fa-field__control">
								<?php
								authica_2fa_render_selectbox(
									array(
										'name'            => 'authica_2fa_enforcement',
										'current'         => $enforcement,
										'options'         => array(
											'optional' => __( 'Optional – let users opt in to 2FA', 'authica' ),
											'required' => __( 'Required – block login until 2FA is configured', 'authica' ),
										),
										'disabled'        => true,
										'wrapper_classes' => array( 'authica-2fa-selectbox' ),
									)
								);
								?>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-2fa-field__help' ) ) ); ?>"><?php esc_html_e( 'Optional mode allows users to enable 2FA from their profile. Required mode enforces enrollment for the selected scope after the grace period.', 'authica' ); ?></p>
							</div>
						</div>

						<div class="authica-2fa-field">
							<div class="authica-2fa-field__label-wrap">
								<label for="authica_2fa_scope" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Who Is Affected?', 'authica' ); ?></label>
							</div>
							<div class="authica-2fa-field__control">
								<?php
								authica_2fa_render_selectbox(
									array(
										'name'            => 'authica_2fa_scope',
										'current'         => $scope,
										'options'         => array(
											'admins'      => __( 'Administrators only', 'authica' ),
											'editor_plus' => __( 'Editors and higher (Editor, Author, Administrator, etc.)', 'authica' ),
											'all'         => __( 'All users who can log in', 'authica' ),
										),
										'disabled'        => true,
										'wrapper_classes' => array( 'authica-2fa-selectbox' ),
									)
								);
								?>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-2fa-field__help' ) ) ); ?>"><?php esc_html_e( 'This scope is used when enforcement mode is set to “Required”. In optional mode, it also determines which users will see enrollment prompts.', 'authica' ); ?></p>
							</div>
						</div>

						<div class="authica-2fa-field">
							<div class="authica-2fa-field__label-wrap">
								<label for="authica_2fa_grace_days" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Grace Period', 'authica' ); ?></label>
							</div>
							<div class="authica-2fa-field__control">
								<div class="authica-2fa-inline-control">
									<?php authica_2fa_render_numberbox( array( 'id' => 'authica_2fa_grace_days', 'value' => (string) $grace_days, 'min' => '0', 'max' => '30', 'disabled' => true, 'wrapper_classes' => array( 'authica-2fa-numberbox' ) ) ); ?>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-2fa-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'days', 'authica' ); ?></span>
								</div>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-2fa-field__help' ) ) ); ?>"><?php esc_html_e( 'When 2FA is required, users in scope may log in without 2FA during this grace period. After it expires, they must enroll to continue.', 'authica' ); ?></p>
							</div>
						</div>

						<div class="authica-2fa-field authica-2fa-field--toggle">
							<div class="authica-2fa-field__label-wrap">
								<label for="authica_2fa_remember_enabled" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Remember Trusted Devices', 'authica' ); ?></label>
							</div>
							<div class="authica-2fa-field__control">
								<div class="authica-2fa-toggle-row">
									<label class="<?php echo esc_attr( authica_ui_token_class( $remember_enabled ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-2fa-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $remember_enabled ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled' ); ?>">
										<input type="checkbox" id="authica_2fa_remember_enabled" <?php checked( $remember_enabled, true ); ?> disabled aria-disabled="true" />
										<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
										<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Remember Trusted Devices', 'authica' ); ?></span>
									</label>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-2fa-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Allow users to mark a device as trusted so 2FA is not required on every login.', 'authica' ); ?></span>
								</div>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-2fa-field__help' ) ) ); ?>"><?php esc_html_e( 'Trusted devices are stored using a secure cookie and expire automatically.', 'authica' ); ?></p>
							</div>
						</div>

						<div class="authica-2fa-field">
							<div class="authica-2fa-field__label-wrap">
								<label for="authica_2fa_remember_days" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Trusted Device Duration', 'authica' ); ?></label>
							</div>
							<div class="authica-2fa-field__control">
								<div class="authica-2fa-inline-control">
									<?php authica_2fa_render_numberbox( array( 'id' => 'authica_2fa_remember_days', 'value' => (string) $remember_days, 'min' => '0', 'max' => '365', 'disabled' => true, 'wrapper_classes' => array( 'authica-2fa-numberbox' ) ) ); ?>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-2fa-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'days', 'authica' ); ?></span>
								</div>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-2fa-field__help' ) ) ); ?>"><?php esc_html_e( 'Set to 0 to always require 2FA, even when the user checks “Remember this device” during login.', 'authica' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</section>

			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-2fa-card', 'authica-2fa-card--maintenance' ) ) ); ?>">
				<div class="authica-ui-card__body">
					<div class="authica-2fa-card__head">
						<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Enrolled Users & Maintenance', 'authica' ); ?></h2>
					</div>

					<div class="authica-2fa-form authica-2fa-form--maintenance">
						<div class="authica-2fa-field authica-2fa-field--maintenance-info">
							<div class="authica-2fa-field__label-wrap">
								<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Estimated Enrolled Users', 'authica' ); ?></span>
							</div>
							<div class="authica-2fa-field__control">
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-2fa-maintenance__text' ) ) ); ?>"><?php esc_html_e( 'Estimated users currently enrolled in TOTP 2FA: —', 'authica' ); ?></p>
							</div>
						</div>

						<div class="authica-2fa-field authica-2fa-field--maintenance-reset">
							<div class="authica-2fa-field__label-wrap">
								<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-2fa-field__label' ) ) ); ?>"><?php esc_html_e( 'Reset All Enrollments', 'authica' ); ?></span>
							</div>
							<div class="authica-2fa-field__control">
								<div class="authica-2fa-inline-control authica-2fa-inline-control--maintenance-reset">
									<div class="authica-2fa-reset-form authica-ui-elements-button-scope">
										<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-2fa-reset-button', 'authica-is-disabled' ) ) ); ?>" disabled aria-disabled="true">
											<span class="authica-ui-btn__label"><?php esc_html_e( 'Reset all 2FA enrollments', 'authica' ); ?></span>
										</button>
									</div>
								</div>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-2fa-field__help', 'authica-2fa-maintenance__help' ) ) ); ?>"><?php esc_html_e( 'Resetting enrollments removes stored secrets and trusted devices for all users. Everyone will need to set up 2FA again.', 'authica' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>


		<div class="authica-2fa-cta authica-ui-elements-button-scope authica-ui-cta-pair">
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-2fa-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span>
			</a>
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-2fa-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span>
			</a>
		</div>
	</div>
	<?php
}
