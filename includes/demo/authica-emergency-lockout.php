<?php
/**
 * Authica – Emergency Lockout (Demo / Free preview)
 *
 * File: includes/free/emergency-lockout.php (example)
 *
 * UI preview only. All controls are disabled in the Free version.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! function_exists( 'authica_emlock_render_selectbox' ) ) {
	/**
	 * Render Emergency Lockout selectbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Selectbox args.
	 */
	function authica_emlock_render_selectbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-selectbox-30-disabled' : 'authica-ui-selectbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_selectbox( $args );
	}
}

if ( ! function_exists( 'authica_emlock_render_numberbox' ) ) {
	/**
	 * Render Emergency Lockout numberbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Numberbox args.
	 */
	function authica_emlock_render_numberbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-numberbox-30-disabled' : 'authica-ui-numberbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_numberbox( $args );
	}
}

if ( ! function_exists( 'authica_emlock_render_table_checkbox' ) ) {
	/**
	 * Render a UI Core checkbox for Emergency Lockout tables.
	 *
	 * @param string $input_class Input class.
	 * @param string $label       Accessible label.
	 * @param bool   $disabled    Whether checkbox is disabled.
	 * @return string
	 */
	function authica_emlock_render_table_checkbox( $input_class, $label, $disabled = false ) {
		$token_class = $disabled ? 'authica-ui-checkbox-30-unchecked-disabled' : 'authica-ui-checkbox-30-unchecked';
		$class_attr  = function_exists( 'authica_ui_token_class' )
			? authica_ui_token_class( $token_class, array( 'authica-ipr-table-check' ) )
			: 'authica-ui-check-control authica-ipr-table-check';

		ob_start();
		?>
		<label class="<?php echo esc_attr( $class_attr ); ?><?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<input type="checkbox" class="<?php echo esc_attr( $input_class ); ?>" <?php disabled( $disabled ); ?> aria-label="<?php echo esc_attr( $label ); ?>" />
			<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
			<span class="authica-ui-check-control__text screen-reader-text"><?php echo esc_html( $label ); ?></span>
		</label>
		<?php
		return trim( (string) ob_get_clean() );
	}
}


/* --------------------------------------------------------------
 * Admin menu (demo page)
 * Keep same page slug and callback naming.
 * -------------------------------------------------------------- */

// Register Emergency Lockout under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {

	add_submenu_page(
		'authica',
		__( 'Emergency Lockout', 'authica' ),
		__( 'Emergency Lockout', 'authica' ),
		'manage_options',
		'authica-emergency_lockout',
		'authica_emergency_lockout_page'
	);

}, 20 );

// Hide the submenu link in the left menu UI (do NOT use remove_submenu_page — it breaks access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-emergency_lockout"] { display:none !important; }
	</style>';
} );


add_action( 'admin_enqueue_scripts', 'authica_emlock_demo_admin_enqueue' );

function authica_emlock_demo_admin_enqueue( $hook ) {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-emergency_lockout' ) ) {
		return;
	}

	$style_rel  = 'includes/demo/authica-emergency-lockout.css';
	$style_path = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url  = plugin_dir_url( AUTHICA_FILE ) . $style_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-emergency-lockout-demo', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}
}

/* --------------------------------------------------------------
 * Minimal option helpers (read-only, demo)
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_emlock_defaults' ) ) {
	function authica_emlock_defaults() {
		return array(
			'enabled'           => 0,
			'scope'             => 'login_admin',
			'response'          => '404',
			'page_id'           => 0,
			'allow_list'        => '',
			'auto_disable_mins' => 60,
			'noindex'           => 1,
			'log_blocked'       => 1,
			'log_interval_mins' => 10,
		);
	}
}

if ( ! function_exists( 'authica_emlock_get_settings' ) ) {
	function authica_emlock_get_settings() {
		$raw = get_option( 'authica_emergency_lockout', array() );
		$raw = is_array( $raw ) ? $raw : array();
		return wp_parse_args( $raw, authica_emlock_defaults() );
	}
}

if ( ! function_exists( 'authica_emlock_demo_allow_list' ) ) {
	function authica_emlock_demo_allow_list() {
		return array(
			'203.0.113.24',
			'198.51.100.42',
			'203.0.113.0/24',
			'2001:db8:100::/48',
		);
	}
}

if ( ! function_exists( 'authica_emlock_render_allow_preview_rows' ) ) {
	function authica_emlock_render_allow_preview_rows( array $patterns ): void {
		$entries = array();
		foreach ( $patterns as $pattern ) {
			$pattern = trim( (string) $pattern );
			if ( '' !== $pattern ) {
				$entries[] = $pattern;
			}
		}

		if ( empty( $entries ) ) {
			echo '<tr class="authica-ipr-row--empty"><td class="authica-ipr-empty" colspan="2"><em>' . esc_html__( 'No IPs yet. Use "Add my current IP" or click + Add.', 'authica' ) . '</em></td></tr>';
			return;
		}

		foreach ( $entries as $pattern ) {
			echo '<tr class="authica-ipr-row">';
			echo '<td class="authica-ipr-col-check" data-colname="' . esc_attr__( 'Select', 'authica' ) . '">' . authica_emlock_render_table_checkbox( 'authica-ipr-rowcheck', __( 'Select row', 'authica' ), true ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
			echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><span class="authica-ui-control-shell authica-ui-textbox-shell authica-ipr-table-textbox-shell" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-emlock-input authica-ui-textbox-30-disabled authica-ipr-table-textbox" data-authica-ui-token="authica-ui-textbox-30-disabled" value="' . esc_attr( $pattern ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
			echo '</tr>';
		}
	}
}

/* --------------------------------------------------------------
 * Fixed-height Allow List rows (20 visible) – DEMO (disabled UI)
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_emlock_render_allow_rows' ) ) {
	/**
	 * Demo renderer: output only the saved preview entries with no extra empty rows.
	 */
	function authica_emlock_render_allow_rows( array $patterns, int $min_rows, string $textarea_id ): void {
		unset( $min_rows, $textarea_id );

		$entries = array();
		foreach ( $patterns as $p ) {
			$p = trim( (string) $p );
			if ( '' !== $p ) {
				$entries[] = $p;
			}
		}

		if ( empty( $entries ) ) {
			echo '<tr class="authica-ipr-row--empty"><td class="authica-ipr-empty" colspan="2"><em>' . esc_html__( 'No IPs yet. Use "Add my current IP" or click + Add.', 'authica' ) . '</em></td></tr>';
			return;
		}

		foreach ( $entries as $value ) {
			echo '<tr class="authica-ipr-row">';
			echo '<td class="authica-ipr-col-check" data-colname="' . esc_attr__( 'Select', 'authica' ) . '">' . authica_emlock_render_table_checkbox( 'authica-ipr-rowcheck', __( 'Select row', 'authica' ), true ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
			echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><span class="authica-ui-control-shell authica-ui-textbox-shell authica-ipr-table-textbox-shell" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-emlock-input authica-ui-textbox-30-disabled authica-ipr-table-textbox" data-authica-ui-token="authica-ui-textbox-30-disabled" value="' . esc_attr( (string) $value ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
			echo '</tr>';
		}
	}
}

/* --------------------------------------------------------------
 * Admin page (demo)
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_emergency_lockout_page' ) ) {
	function authica_emergency_lockout_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$current_ip = '';
		if ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
			/* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized */
			$current_ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		$s = authica_emlock_get_settings();

		$active_tab = 'settings';
		if ( isset( $_GET['tab'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- UI state only.
			$active_tab = sanitize_key( (string) filter_input( INPUT_GET, 'tab', FILTER_UNSAFE_RAW ) );
		}
		if ( ! in_array( $active_tab, array( 'settings', 'allow' ), true ) ) {
			$active_tab = 'settings';
		}

		$pages = get_pages(
			array(
				'sort_column' => 'post_title',
				'sort_order'  => 'ASC',
			)
		);

		$base_url         = admin_url( 'admin.php?page=authica-emergency_lockout' );
		$tab_url_settings = add_query_arg( 'tab', 'settings', $base_url );
		$tab_url_allow    = add_query_arg( 'tab', 'allow', $base_url );

		// Demo preview rows (do not reflect real saved settings).
		$allow_rows = authica_emlock_demo_allow_list();

		?>
		<?php
		$back_url     = admin_url( 'admin.php?page=authica-dashboard' );
		$page_base    = admin_url( 'admin.php?page=authica-emergency_lockout' );
		$skip_preload = '1' === (string) filter_input( INPUT_GET, 'authica_skip_preload', FILTER_UNSAFE_RAW );
		$authica_documentation_urls = array(
			'settings' => 'https://authica.net/emergency-settings/',
			'allow'    => 'https://authica.net/emergency-allow-list/',
		);
		$authica_documentation_url  = isset( $authica_documentation_urls[ $active_tab ] ) ? $authica_documentation_urls[ $active_tab ] : $authica_documentation_urls['settings'];
		$wrapper_classes = array(
			'wrap',
			'authica-admin-wrap',
			'authica-saas-admin',
			'authica-ui-scope',
			'authica-saas-page',
			'authica-saas-page--emergency-lockout',
			'authica-saas-page--demo',
			'is-free',
		);

		if ( ! $skip_preload ) {
			$wrapper_classes[] = 'authica-dashboard-preload';
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
			<div class="authica-emlock-pagehead">
				<div class="authica-saas-pagehead__text">
					<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Emergency Lockout', 'authica' ); ?></h1>
					<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle', array( 'authica-emlock-pagehead__subtitle' ) ) ); ?>"><?php esc_html_e( 'Emergency Lockout is Authica’s panic switch. When enabled, it immediately blocks access to protected areas for everyone except IPs on your Allow List. Use it during an incident to reduce attack surface and buy time to investigate, then let auto-disable safely turn it off for you.', 'authica' ); ?></p>
					<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-emlock-pagehead__callout' ) ) ); ?>
				</div>
				<div class="authica-emlock-pagehead__actions authica-ui-elements-button-scope">
					<a
						class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-emlock-documentation-button' ) ) ); ?>"
						href="<?php echo esc_url( $authica_documentation_url ); ?>"
						aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						draggable="false"
					>
						<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
					</a>

					<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-emlock-back-button' ) ) ); ?>" href="<?php echo esc_url( $back_url ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false">
						<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
					</a>
				</div>
			</div>

			<div class="authica-emlock-tabs-row">
				<div class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-emlock-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-token="authica-ui-tabs-46">
					<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'settings', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" class="authica-ui-tabs__item<?php echo 'settings' === $active_tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'settings' === $active_tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-emlock-tab-label authica-emlock-tab-label--desktop"><?php esc_html_e( 'Settings', 'authica' ); ?></span><span class="authica-emlock-tab-label authica-emlock-tab-label--mobile"><?php esc_html_e( 'Settings', 'authica' ); ?></span></span></a>
					<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'allow', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" class="authica-ui-tabs__item<?php echo 'allow' === $active_tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'allow' === $active_tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-emlock-tab-label authica-emlock-tab-label--desktop"><?php esc_html_e( 'Allow List', 'authica' ); ?></span><span class="authica-emlock-tab-label authica-emlock-tab-label--mobile"><?php esc_html_e( 'Allow', 'authica' ); ?></span></span></a>
				</div>
			</div>

			<div class="authica-emlock-stack">
				<?php if ( 'settings' === $active_tab ) : ?>
					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-emlock-card' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-emlock-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Core Settings', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-emlock-card__intro' ) ) ); ?>"><?php esc_html_e( 'Emergency Lockout instantly blocks protected areas for everyone except trusted IPs on your Allow List. Use it as a temporary panic switch during an incident.', 'authica' ); ?></p>
							</div>

							<div class="authica-emlock-form">
								<div class="authica-emlock-field authica-emlock-field--toggle">
									<div class="authica-emlock-field__label-wrap">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-emlock-field__label' ) ) ); ?>" for="authica_emlock_enabled_demo"><?php esc_html_e( 'Enable Emergency Lockout', 'authica' ); ?></label>
									</div>
									<div class="authica-emlock-field__control">
										<div class="authica-emlock-toggle-row">
											<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-emlock-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
												<input type="checkbox" id="authica_emlock_enabled_demo" disabled="disabled" aria-disabled="true" />
												<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
												<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable Emergency Lockout', 'authica' ); ?></span>
											</label>
										</div>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-field__help' ) ) ); ?>"><?php esc_html_e( 'Enable lockout to deny access by default, except for IPs on your Allow List.', 'authica' ); ?></p>
									</div>
								</div>

								<div class="authica-emlock-field">
									<div class="authica-emlock-field__label-wrap">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-emlock-field__label' ) ) ); ?>" for="authica_emlock_scope_demo"><?php esc_html_e( 'Apply lockout to', 'authica' ); ?></label>
									</div>
									<div class="authica-emlock-field__control">
										<?php authica_emlock_render_selectbox( array( 'id' => 'authica_emlock_scope_demo', 'options' => array( 'login_admin' => __( 'Login + WP Admin (recommended)', 'authica' ), 'login' => __( 'Login only', 'authica' ), 'admin' => __( 'WP Admin only', 'authica' ), 'site' => __( 'Whole site (Front-end + Login + WP Admin)', 'authica' ) ), 'current' => 'login_admin', 'disabled' => true, 'include_native_select' => true, 'wrapper_classes' => array( 'authica-emlock-select' ) ) ); ?>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-field__help' ) ) ); ?>"><?php esc_html_e( 'Choose whether lockout covers login screens, wp-admin, or the whole site.', 'authica' ); ?></p>
									</div>
								</div>

								<div class="authica-emlock-field">
									<div class="authica-emlock-field__label-wrap">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-emlock-field__label' ) ) ); ?>" for="authica_emlock_response_demo"><?php esc_html_e( 'When blocked, respond with', 'authica' ); ?></label>
									</div>
									<div class="authica-emlock-field__control">
										<?php authica_emlock_render_selectbox( array( 'id' => 'authica_emlock_response_demo', 'options' => array( '404' => __( 'Send 404 (stealth)', 'authica' ), 'page' => __( 'Render a custom page', 'authica' ) ), 'current' => '404', 'disabled' => true, 'include_native_select' => true, 'wrapper_classes' => array( 'authica-emlock-select' ) ) ); ?>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-field__help' ) ) ); ?>"><?php esc_html_e( 'Use a stealth 404 or render a published custom page while lockout is active.', 'authica' ); ?></p>
									</div>
								</div>

								<div class="authica-emlock-field">
									<div class="authica-emlock-field__label-wrap">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-emlock-field__label' ) ) ); ?>" for="authica_emlock_auto_disable_mins_demo"><?php esc_html_e( 'Auto-disable after', 'authica' ); ?></label>
									</div>
									<div class="authica-emlock-field__control">
										<div class="authica-emlock-inline">
											<?php authica_emlock_render_numberbox( array( 'id' => 'authica_emlock_auto_disable_mins_demo', 'value' => '60', 'min' => '0', 'max' => '10080', 'step' => '1', 'disabled' => true, 'wrapper_classes' => array( 'authica-emlock-numberbox' ) ) ); ?>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
										</div>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-field__help' ) ) ); ?>"><?php esc_html_e( 'Recommended: 60 minutes. Set 0 to keep lockout active until you disable it manually.', 'authica' ); ?></p>
									</div>
								</div>

								<div class="authica-emlock-field authica-emlock-field--toggle">
									<div class="authica-emlock-field__label-wrap">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-emlock-field__label' ) ) ); ?>" for="authica_emlock_noindex_demo"><?php esc_html_e( 'Noindex blocked responses', 'authica' ); ?></label>
									</div>
									<div class="authica-emlock-field__control">
										<div class="authica-emlock-toggle-row">
											<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-checked-disabled', array( 'authica-emlock-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-checked-disabled">
												<input type="checkbox" id="authica_emlock_noindex_demo" checked="checked" disabled="disabled" aria-disabled="true" />
												<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
												<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Noindex blocked responses', 'authica' ); ?></span>
											</label>
										</div>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-field__help' ) ) ); ?>"><?php esc_html_e( 'Send X-Robots-Tag: noindex, nofollow for blocked requests.', 'authica' ); ?></p>
									</div>
								</div>

								<div class="authica-emlock-field authica-emlock-field--toggle">
									<div class="authica-emlock-field__label-wrap">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-emlock-field__label' ) ) ); ?>" for="authica_emlock_log_blocked_demo"><?php esc_html_e( 'Log blocked attempts', 'authica' ); ?></label>
									</div>
									<div class="authica-emlock-field__control">
										<div class="authica-emlock-toggle-row">
											<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-checked-disabled', array( 'authica-emlock-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-checked-disabled">
												<input type="checkbox" id="authica_emlock_log_blocked_demo" checked="checked" disabled="disabled" aria-disabled="true" />
												<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
												<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Log blocked attempts', 'authica' ); ?></span>
											</label>
										</div>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-field__help' ) ) ); ?>"><?php esc_html_e( 'Rate-limit log entries to avoid flooding your activity log during a site-wide lockout.', 'authica' ); ?></p>
										<div class="authica-emlock-inline" style="margin-top:10px;">
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'Log at most once per IP every', 'authica' ); ?></span>
											<?php authica_emlock_render_numberbox( array( 'id' => 'authica_emlock_log_interval_mins_demo', 'value' => '10', 'min' => '1', 'max' => '1440', 'step' => '1', 'disabled' => true, 'wrapper_classes' => array( 'authica-emlock-numberbox' ) ) ); ?>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
										</div>
									</div>
								</div>

								<div class="authica-emlock-field">
									<div class="authica-emlock-field__label-wrap">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-emlock-field__label' ) ) ); ?>" for="authica_emlock_recovery_url_demo"><?php esc_html_e( 'Emergency Recovery URL', 'authica' ); ?></label>
									</div>
									<div class="authica-emlock-field__control authica-emlock-field__control--wide">
										<div class="authica-emlock-inline-tools authica-ui-elements-button-scope">
											<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled authica-emlock-recovery-shell" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" id="authica_emlock_recovery_url_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled', array( 'authica-emlock-recovery-input' ) ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" value="<?php echo esc_attr( function_exists( 'authica_get_recovery_url' ) ? (string) authica_get_recovery_url() : 'https://example.com/?authica-recovery=••••••' ); ?>" readonly="readonly" disabled="disabled" aria-disabled="true" /></span>
											<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-emlock-copy-button' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Copy', 'authica' ); ?></span></button>
										</div>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-field__help' ) ) ); ?>"><?php esc_html_e( 'Keep this URL private. Use it only if you get locked out.', 'authica' ); ?><br><?php esc_html_e( 'Opening the Recovery URL bypasses Emergency Lockout for this request.', 'authica' ); ?></p>
									</div>
								</div>
							</div>
						</div>
					</section>
				<?php else : ?>
					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-emlock-card', 'authica-emlock-card--table' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-emlock-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Allow List', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-emlock-card__intro' ) ) ); ?>"><?php esc_html_e( 'Only IPs and CIDR ranges listed here can access protected areas while Emergency Lockout is active.', 'authica' ); ?><br><?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?></p>
							</div>

							<?php if ( ! empty( $current_ip ) ) : ?>
								<div class="authica-emlock-current-ip authica-emlock-currentip authica-ui-elements-button-scope">
									<strong class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'Your current IP:', 'authica' ); ?></strong>
									<code><?php echo esc_html( $current_ip ); ?></code>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-emlock-current-ip__status' ) ) ); ?>"><?php esc_html_e( '(Preview only)', 'authica' ); ?></span>
									<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled' ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Add my current IP', 'authica' ); ?></span></button>
								</div>
							<?php endif; ?>

							<div class="authica-ipr-toolbar authica-ipr-toolbar--top authica-ui-elements-button-scope" data-table="authica-emlock-meta-table">
								<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-addrow' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-plus-alt2"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span></button>
								<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-delrows' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-trash"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span></button>
							</div>

							<div class="authica-emlock-table-shell authica-ui-table-shell">
								<table id="authica-emlock-meta-table" class="authica-ui-table authica-ipr-table authica-ipr-table--allow">
									<thead>
										<tr>
											<th class="authica-ipr-col-check"><?php echo authica_emlock_render_table_checkbox( 'authica-ipr-headcheck', __( 'Select all', 'authica' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup. ?></th>
											<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php authica_emlock_render_allow_rows( $allow_rows, 20, 'authica_emlock_allow_list' ); ?>
									</tbody>
								</table>
							</div>

							<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-emlock-meta-table">
								<div class="authica-ipr-toolbar__right" data-table="authica-emlock-meta-table">
									<label class="authica-ipr-pagesize-wrap">
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pagesize-label' ) ) ); ?>"><?php esc_html_e( 'Show', 'authica' ); ?></span>
										<?php authica_emlock_render_selectbox( array( 'id' => 'authica-emlock-pagesize-demo', 'options' => array( '10' => '10', '50' => '50', '100' => '100', '250' => '250', '500' => '500' ), 'current' => '10', 'disabled' => true, 'include_native_select' => true, 'wrapper_classes' => array( 'authica-ipr-pagesize-select' ) ) ); ?>
									</label>
									<div class="authica-ipr-nav authica-ui-elements-button-scope">
										<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-prev' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pageinfo' ) ) ); ?>">1/1</span>
										<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-next' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button>
									</div>
								</div>
							</div>

							<textarea id="authica_emlock_allow_list" name="authica_emlock_allow_list" rows="8" cols="50" class="authica-ipr-hidden" hidden aria-hidden="true" tabindex="-1"><?php echo esc_textarea( implode( "\n", $allow_rows ) ); ?></textarea>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ipr-tip' ) ) ); ?>"><?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?></p>
						</div>
					</section>
				<?php endif; ?>
			</div>


			<div class="authica-emlock-cta authica-ui-elements-button-scope authica-ui-cta-pair">
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-emlock-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span></a>
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-emlock-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span></a>
			</div>
		</div>
		<?php
	}
}
