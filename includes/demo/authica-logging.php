<?php
/**
 * Authica – Logging & Alerts (Demo in Free)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}


if ( ! function_exists( 'authica_logging_demo_render_numberbox' ) ) {
	/**
	 * Render a disabled Logging & Alerts numberbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Numberbox args.
	 */
	function authica_logging_demo_render_numberbox( array $args ): void {
		$args['disabled']    = true;
		$args['token_class'] = 'authica-ui-numberbox-30-disabled';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_numberbox( $args );
	}
}

if ( ! function_exists( 'authica_logging_demo_render_toggle' ) ) {
	/**
	 * Render a disabled Logging & Alerts checkbox row control.
	 *
	 * @param string $name    Input name.
	 * @param string $id      Input id.
	 * @param string $label   Accessible label.
	 * @param bool   $checked Whether the checkbox is checked.
	 */
	function authica_logging_demo_render_toggle( string $name, string $id, string $label, bool $checked = false ): void {
		$token_class = $checked ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
		$classes     = authica_ui_token_class( $token_class, array( 'authica-logging-toggle', 'authica-is-disabled' ) );
		?>
		<label class="<?php echo esc_attr( $classes ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<input type="checkbox" class="authica-ui-check-control__input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $checked ); ?> disabled="disabled" aria-disabled="true" aria-label="<?php echo esc_attr( $label ); ?>" />
			<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
			<span class="authica-ui-check-control__text screen-reader-text"><?php echo esc_html( $label ); ?></span>
		</label>
		<?php
	}
}

if ( ! function_exists( 'authica_logging_demo_render_textbox' ) ) {
	/**
	 * Render a disabled Logging & Alerts textbox via shared UI Core shell markup.
	 *
	 * @param array<string, mixed> $args Textbox args.
	 */
	function authica_logging_demo_render_textbox( array $args ): void {
		$args['disabled'] = true;
		$args['token_class'] = 'authica-ui-textbox-30-disabled';
		$token_class           = (string) $args['token_class'];
		$type                  = isset( $args['type'] ) ? (string) $args['type'] : 'text';
		$name                  = isset( $args['name'] ) ? (string) $args['name'] : '';
		$value                 = isset( $args['value'] ) ? (string) $args['value'] : '';
		$placeholder           = isset( $args['placeholder'] ) ? (string) $args['placeholder'] : '';
		$input_id              = isset( $args['id'] ) && '' !== (string) $args['id'] ? sanitize_html_class( (string) $args['id'] ) : '';
		$autocomplete          = isset( $args['autocomplete'] ) ? (string) $args['autocomplete'] : '';
		$spellcheck            = isset( $args['spellcheck'] ) ? (string) $args['spellcheck'] : '';
		$extra_wrapper_classes = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();

		$wrapper_classes    = array_merge( array( 'authica-ui-control-shell', 'authica-ui-textbox-shell', 'authica-is-disabled' ), $extra_wrapper_classes );
		$wrapper_class_attr = implode( ' ', array_filter( array_unique( array_map( 'trim', $wrapper_classes ) ) ) );
		$input_class        = authica_ui_token_class( $token_class, array( 'authica-is-disabled' ) );
		?>
		<span class="<?php echo esc_attr( $wrapper_class_attr ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<input
				<?php echo '' !== $input_id ? 'id="' . esc_attr( $input_id ) . '"' : ''; ?>
				type="<?php echo esc_attr( $type ); ?>"
				class="<?php echo esc_attr( $input_class ); ?>"
				<?php echo '' !== $name ? 'name="' . esc_attr( $name ) . '"' : ''; ?>
				value="<?php echo esc_attr( $value ); ?>"
				data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
				<?php echo '' !== $placeholder ? 'placeholder="' . esc_attr( $placeholder ) . '"' : ''; ?>
				<?php echo '' !== $autocomplete ? 'autocomplete="' . esc_attr( $autocomplete ) . '"' : ''; ?>
				<?php echo '' !== $spellcheck ? 'spellcheck="' . esc_attr( $spellcheck ) . '"' : ''; ?>
				disabled="disabled"
				aria-disabled="true"
			/>
		</span>
		<?php
	}
}


if ( ! function_exists( 'authica_logging_demo_render_datebox' ) ) {
	/**
	 * Render a disabled Logging & Alerts datebox via shared UI Core shell markup.
	 *
	 * @param array<string, mixed> $args Datebox args.
	 */
	function authica_logging_demo_render_datebox( array $args ): void {
		$args['disabled']    = true;
		$args['token_class'] = 'authica-ui-datebox-30-disabled';
		$token_class           = (string) $args['token_class'];
		$value                 = isset( $args['value'] ) ? (string) $args['value'] : '';
		$input_id              = isset( $args['id'] ) && '' !== (string) $args['id'] ? sanitize_html_class( (string) $args['id'] ) : '';
		$extra_wrapper_classes = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();
		$display_value         = '';

		if ( '' !== $value ) {
			$timestamp = strtotime( $value . ' UTC' );
			if ( false !== $timestamp ) {
				$display_value = gmdate( 'm / d / Y', $timestamp );
			}
		}

		if ( '' === $display_value ) {
			$display_value = __( 'mm / dd / yyyy', 'authica' );
		}

		$wrapper_classes    = array_merge( array( 'authica-ui-control-shell', 'authica-ui-datebox-shell', 'authica-is-disabled' ), $extra_wrapper_classes );
		$wrapper_class_attr = implode( ' ', array_filter( array_unique( array_map( 'trim', $wrapper_classes ) ) ) );
		?>
		<span class="<?php echo esc_attr( $wrapper_class_attr ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<span class="authica-ui-datebox-display authica-is-disabled" data-authica-ui-placeholder="<?php echo esc_attr__( 'mm / dd / yyyy', 'authica' ); ?>" role="textbox" aria-disabled="true" aria-label="<?php echo esc_attr( $token_class ); ?>"><?php echo esc_html( $display_value ); ?></span>
			<span class="authica-ui-datebox-icon" aria-hidden="true">
				<svg viewBox="0 0 20 20" focusable="false" aria-hidden="true">
					<rect x="3.5" y="4.5" width="13" height="12" rx="2"></rect>
					<path d="M6.5 2.75v3.5M13.5 2.75v3.5M3.5 8.25h13"></path>
				</svg>
			</span>
			<input <?php echo '' !== $input_id ? 'id="' . esc_attr( $input_id ) . '"' : ''; ?> type="date" class="<?php echo esc_attr( authica_ui_token_class( $token_class, array( 'authica-is-disabled' ) ) ); ?>" value="<?php echo esc_attr( $value ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>" disabled="disabled" aria-disabled="true" tabindex="-1" />
		</span>
		<?php
	}
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Logging, Reports & Alerts', 'authica' ),
			__( 'Logging, Reports & Alerts', 'authica' ),
			'manage_options',
			'authica-logging',
			'authica_logging_admin_page'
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

		echo '<style>#adminmenu a[href="admin.php?page=authica-logging"]{display:none !important;}</style>';
	}
);


if ( ! function_exists( 'authica_logging_get_table_date_lines' ) ) {
	/**
	 * Build 2-line date output for the activity table.
	 *
	 * @param mixed $value Timestamp or date string.
	 * @return array{0:string,1:string}
	 */
	function authica_logging_get_table_date_lines( $value ): array {
		$timestamp = 0;

		if ( is_numeric( $value ) ) {
			$timestamp = (int) $value;
		} elseif ( is_string( $value ) && '' !== trim( $value ) ) {
			$parsed = strtotime( $value );
			if ( false !== $parsed ) {
				$timestamp = (int) $parsed;
			}
		}

		if ( $timestamp <= 0 ) {
			return array( is_scalar( $value ) && '' !== trim( (string) $value ) ? (string) $value : '—', '' );
		}

		return array(
			wp_date( get_option( 'date_format' ), $timestamp, wp_timezone() ),
			wp_date( get_option( 'time_format' ), $timestamp, wp_timezone() ),
		);
	}
}

if ( ! function_exists( 'authica_logging_get_table_user_lines' ) ) {
	/**
	 * Build 2-line user output for the activity table.
	 *
	 * @param string $value    Display value.
	 * @param int    $user_id  User ID.
	 * @param string $fallback Fallback username.
	 * @return array{0:string,1:string}
	 */
	function authica_logging_get_table_user_lines( string $value, int $user_id = 0, string $fallback = '' ): array {
		$value = trim( $value );

		if ( '' === $value && '' !== $fallback ) {
			$value = trim( $fallback );
		}

		if ( preg_match( '/^(.*?)\s*\((#\d+)\)$/', $value, $matches ) ) {
			return array( trim( $matches[1] ), $matches[2] );
		}

		if ( preg_match( '/^(.*?)\s+(#\d+)$/', $value, $matches ) ) {
			return array( trim( $matches[1] ), $matches[2] );
		}

		if ( $user_id > 0 && '' !== $value && '—' !== $value ) {
			return array( $value, '#' . $user_id );
		}

		if ( '' === $value && $user_id > 0 ) {
			return array( '#' . $user_id, '' );
		}

		return array( '' !== $value ? $value : '—', '' );
	}
}

if ( ! function_exists( 'authica_logging_get_table_ip_lines' ) ) {
	/**
	 * Build 2-line IP output for the activity table.
	 *
	 * @param string $country Country code.
	 * @param string $ip      IP address.
	 * @return array{0:string,1:string}
	 */
	function authica_logging_get_table_ip_lines( string $country, string $ip ): array {
		$country = trim( strtoupper( $country ) );
		$ip      = trim( $ip );

		if ( '' === $ip ) {
			return array( '—', '' );
		}

		if ( '' === $country ) {
			return array( $ip, '' );
		}

		return array( $country, $ip );
	}
}

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		unset( $hook );

		if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-logging' ) ) {
			return;
		}

		$style_path = dirname( __DIR__, 2 ) . '/includes/demo/authica-logging.css';
		$script_path = dirname( __DIR__, 2 ) . '/includes/demo/authica-logging.js';

		if ( file_exists( $style_path ) ) {
			wp_enqueue_style(
				'authica-admin-logging-demo',
				plugins_url( 'includes/demo/authica-logging.css', dirname( __DIR__, 2 ) . '/authica-login.php' ),
				array( 'authica-ui-elements' ),
				(string) filemtime( $style_path )
			);
		}

		if ( ! file_exists( $script_path ) ) {
			return;
		}

		wp_enqueue_script(
			'authica-admin-logging-demo',
			plugins_url( 'includes/demo/authica-logging.js', dirname( __DIR__, 2 ) . '/authica-login.php' ),
			array( 'authica-ui-elements' ),
			(string) filemtime( $script_path ),
			true
		);

		wp_localize_script(
			'authica-admin-logging-demo',
			'AuthicaLoggingUI',
			array(
				'limitSelectId' => 'authica_log_limit_demo',
				'limitFormId'   => 'authica-log-limit-form-demo',
				'pageInputName' => 'authica_log_page',
				'resetPageTo'   => '1',
			)
		);
	}
);


if ( ! function_exists( 'authica_logging_admin_page' ) ) {
	function authica_logging_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
		}

		$allowed_tabs = array( 'logging', 'alerts', 'activity', 'reports', 'exports' );
		$tab          = isset( $_GET['authica_tab'] ) ? sanitize_key( (string) wp_unslash( $_GET['authica_tab'] ) ) : 'logging'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $tab, $allowed_tabs, true ) ) {
			$tab = 'logging';
		}

		$skip_preload = '1' === (string) filter_input( INPUT_GET, 'authica_skip_preload', FILTER_UNSAFE_RAW );
		$wrapper_classes = array(
			'wrap',
			'authica-admin-wrap',
			'authica-saas-admin',
			'authica-ui-scope',
			'authica-saas-page',
			'authica-saas-page--logging',
			'authica-saas-page--demo',
			'is-free',
		);

		if ( ! $skip_preload ) {
			$wrapper_classes[] = 'authica-dashboard-preload';
		}

		$base_admin_url = admin_url( 'admin.php' );
		$nav_urls       = array();
		foreach ( $allowed_tabs as $nav_tab ) {
			$nav_urls[ $nav_tab ] = add_query_arg(
				array(
					'page'                 => 'authica-logging',
					'authica_tab'          => $nav_tab,
					'authica_skip_preload' => '1',
				),
				$base_admin_url
			);
		}

		$authica_documentation_urls = array(
			'logging'  => 'https://authica.net/logging-settings/',
			'alerts'   => 'https://authica.net/logging-alerts/',
			'activity' => 'https://authica.net/recent-activity/',
			'reports'  => 'https://authica.net/reports/',
			'exports'  => 'https://authica.net/logging-exports/',
		);
		$authica_documentation_url  = isset( $authica_documentation_urls[ $tab ] ) ? $authica_documentation_urls[ $tab ] : $authica_documentation_urls['logging'];

		$demo_rows = array(
			array(
				'date'     => 'March 13, 2026 9:24 AM',
				'severity' => 'low',
				'event'    => 'Login Success',
				'context'  => 'Login',
				'user'     => 'editor01 (#118)',
				'ip'       => 'CA 198.51.100.24',
				'details'  => __( 'User editor01 successfully signed in from a recognized device.', 'authica' ),
				'action'   => __( 'Allow List', 'authica' ),
			),
			array(
				'date'     => 'March 13, 2026 9:12 AM',
				'severity' => 'low',
				'event'    => 'Passkey Login Success',
				'context'  => 'Login Methods',
				'user'     => 'office-admin (#77)',
				'ip'       => 'US 203.0.113.18',
				'details'  => __( 'Passkey sign-in completed for office-admin on a trusted workstation.', 'authica' ),
			),
			array(
				'date'     => 'March 13, 2026 8:57 AM',
				'severity' => 'medium',
				'event'    => 'Login Failed',
				'context'  => 'Login',
				'user'     => 'helpdesk',
				'ip'       => 'GB 192.0.2.41',
				'details'  => __( 'Failed login attempt detected for username "helpdesk".', 'authica' ),
			),
			array(
				'date'     => 'March 13, 2026 8:41 AM',
				'severity' => 'high',
				'event'    => 'Brute Stealth 404',
				'context'  => 'Login',
				'user'     => '—',
				'ip'       => 'DE 203.0.113.92',
				'details'  => __( 'Stealth 404 response served after repeated probes against the login endpoint.', 'authica' ),
				'action'   => __( 'Stealth 404', 'authica' ),
			),
			array(
				'date'     => 'March 13, 2026 8:14 AM',
				'severity' => 'medium',
				'event'    => 'Username Protection',
				'context'  => 'Login',
				'user'     => 'finance-admin',
				'ip'       => 'NL 198.51.100.66',
				'details'  => __( 'Protected username was requested from an unapproved source IP.', 'authica' ),
			),
			array(
				'date'     => 'March 12, 2026 6:28 PM',
				'severity' => 'high',
				'event'    => 'IP Block',
				'context'  => 'IP Restriction',
				'user'     => '—',
				'ip'       => 'US 203.0.113.141',
				'details'  => __( 'Source IP matched a deny rule and was blocked before authentication.', 'authica' ),
				'action'   => __( 'Deny List', 'authica' ),
			),
			array(
				'date'     => 'March 12, 2026 4:52 PM',
				'severity' => 'low',
				'event'    => 'Login Success',
				'context'  => 'Login',
				'user'     => 'content-team (#44)',
				'ip'       => 'CA 198.51.100.87',
				'details'  => __( 'User content-team signed in successfully after bot verification.', 'authica' ),
			),
			array(
				'date'     => 'March 12, 2026 4:19 PM',
				'severity' => 'medium',
				'event'    => 'Geo Access Block',
				'context'  => 'Geo Access',
				'user'     => '—',
				'ip'       => 'FR 192.0.2.83',
				'details'  => __( 'Request blocked because the country is outside the allowed access policy.', 'authica' ),
			),
			array(
				'date'     => 'March 12, 2026 3:46 PM',
				'severity' => 'low',
				'event'    => 'Passkey Login Success',
				'context'  => 'Login Methods',
				'user'     => 'support-lead (#23)',
				'ip'       => 'US 203.0.113.57',
				'details'  => __( 'Passkey sign-in completed for support-lead using a platform authenticator.', 'authica' ),
			),
			array(
				'date'     => 'March 12, 2026 2:11 PM',
				'severity' => 'medium',
				'event'    => 'Turnstile Validation Failed',
				'context'  => 'Turnstile',
				'user'     => '—',
				'ip'       => 'SG 198.51.100.132',
				'details'  => __( 'Bot protection challenge failed during a login attempt.', 'authica' ),
			),
			array(
				'date'     => 'March 11, 2026 5:37 PM',
				'severity' => 'low',
				'event'    => 'Login Success',
				'context'  => 'Login',
				'user'     => 'marketing01 (#52)',
				'ip'       => 'AU 192.0.2.124',
				'details'  => __( 'Recognized account login completed successfully.', 'authica' ),
			),
			array(
				'date'     => 'March 11, 2026 3:28 PM',
				'severity' => 'high',
				'event'    => 'Emergency Lockout Allow',
				'context'  => 'Emergency Lockout',
				'user'     => '—',
				'ip'       => 'CA 203.0.113.176',
				'details'  => __( 'Allowed access during emergency lockout by matching a temporary allow entry.', 'authica' ),
			),
			array(
				'date'     => 'March 11, 2026 1:04 PM',
				'severity' => 'medium',
				'event'    => 'Login Failed',
				'context'  => 'Login',
				'user'     => 'sales-admin',
				'ip'       => 'GB 198.51.100.203',
				'details'  => __( 'Incorrect password submitted for username "sales-admin".', 'authica' ),
			),
			array(
				'date'     => 'March 10, 2026 6:43 PM',
				'severity' => 'high',
				'event'    => 'Soft Block Applied',
				'context'  => 'Brute Force',
				'user'     => '—',
				'ip'       => 'US 192.0.2.211',
				'details'  => __( 'Temporary soft block applied after repeated failed login attempts.', 'authica' ),
			),
			array(
				'date'     => 'March 10, 2026 2:25 PM',
				'severity' => 'low',
				'event'    => 'Passkey Login Success',
				'context'  => 'Login Methods',
				'user'     => 'ops-viewer (#29)',
				'ip'       => 'DE 203.0.113.12',
				'details'  => __( 'Passkey authentication completed for ops-viewer.', 'authica' ),
			),
			array(
				'date'     => 'March 10, 2026 11:09 AM',
				'severity' => 'medium',
				'event'    => 'Username Protection',
				'context'  => 'Login',
				'user'     => 'site-owner',
				'ip'       => 'NL 198.51.100.9',
				'details'  => __( 'Protected username check blocked direct enumeration of a restricted account.', 'authica' ),
			),
			array(
				'date'     => 'March 9, 2026 4:47 PM',
				'severity' => 'high',
				'event'    => 'Brute Stealth 404',
				'context'  => 'Login',
				'user'     => '—',
				'ip'       => 'US 203.0.113.220',
				'details'  => __( 'Stealth 404 served after a blocked sequence of login probes.', 'authica' ),
			),
			array(
				'date'     => 'March 9, 2026 9:18 AM',
				'severity' => 'low',
				'event'    => 'Login Success',
				'context'  => 'Login',
				'user'     => 'editor02 (#61)',
				'ip'       => 'CA 192.0.2.34',
				'details'  => __( 'Successful login completed for editor02 after passing bot checks.', 'authica' ),
			),
			array(
				'date'     => 'March 8, 2026 7:56 PM',
				'severity' => 'medium',
				'event'    => 'IP Block',
				'context'  => 'IP Restriction',
				'user'     => '—',
				'ip'       => 'BR 198.51.100.171',
				'details'  => __( 'Request denied because the source matched a blocked IP policy.', 'authica' ),
			),
		);

		$severity_rows = array(
			array( 'label' => __( 'Critical', 'authica' ), 'value' => 0, 'width' => 0 ),
			array( 'label' => __( 'High', 'authica' ), 'value' => 16, 'width' => 17 ),
			array( 'label' => __( 'Medium', 'authica' ), 'value' => 4, 'width' => 5 ),
			array( 'label' => __( 'Low', 'authica' ), 'value' => 87, 'width' => 100 ),
		);

		$severity_total = 0;
		foreach ( $severity_rows as $severity_row ) {
			$severity_total += (int) $severity_row['value'];
		}

		$event_type_rows = array(
			array( 'label' => __( 'Login Success', 'authica' ), 'value' => 47, 'width' => 100 ),
			array( 'label' => __( 'Passkey Success', 'authica' ), 'value' => 40, 'width' => 85 ),
			array( 'label' => __( 'Brute Stealth 404', 'authica' ), 'value' => 8, 'width' => 17 ),
			array( 'label' => __( 'Username Guard', 'authica' ), 'value' => 5, 'width' => 11 ),
			array( 'label' => __( 'IP Block', 'authica' ), 'value' => 3, 'width' => 6 ),
			array( 'label' => __( 'Login Failed', 'authica' ), 'value' => 2, 'width' => 4 ),
		);

		$country_rows = array(
			array( 'label' => 'US', 'value' => 34, 'width' => 100 ),
			array( 'label' => 'DE', 'value' => 22, 'width' => 65 ),
			array( 'label' => 'NL', 'value' => 16, 'width' => 47 ),
			array( 'label' => 'GB', 'value' => 13, 'width' => 38 ),
			array( 'label' => 'FR', 'value' => 10, 'width' => 29 ),
			array( 'label' => 'CA', 'value' => 7, 'width' => 21 ),
		);

		$ip_rows = array(
			array( 'label' => 'US 203.0.113.24', 'value' => 31, 'width' => 100 ),
			array( 'label' => 'DE 198.51.100.77', 'value' => 24, 'width' => 77 ),
			array( 'label' => 'NL 192.0.2.146', 'value' => 18, 'width' => 58 ),
			array( 'label' => 'GB 203.0.113.89', 'value' => 11, 'width' => 35 ),
			array( 'label' => 'FR 198.51.100.143', 'value' => 7, 'width' => 23 ),
			array( 'label' => 'CA 192.0.2.58', 'value' => 5, 'width' => 16 ),
		);

		$username_rows = array(
			array( 'label' => 'admin', 'value' => 27, 'width' => 100 ),
			array( 'label' => 'administrator', 'value' => 19, 'width' => 70 ),
			array( 'label' => 'manager', 'value' => 14, 'width' => 52 ),
			array( 'label' => 'support', 'value' => 11, 'width' => 41 ),
			array( 'label' => 'office', 'value' => 8, 'width' => 30 ),
			array( 'label' => 'wpadmin', 'value' => 6, 'width' => 22 ),
		);

		$chart_rows = array(
			array( 'label' => 'Mar 6',  'value' => 2,  'height' => 8 ),
			array( 'label' => 'Mar 7',  'value' => 43, 'height' => 100 ),
			array( 'label' => 'Mar 8',  'value' => 19, 'height' => 44 ),
			array( 'label' => 'Mar 9',  'value' => 13, 'height' => 30 ),
			array( 'label' => 'Mar 10', 'value' => 13, 'height' => 30 ),
			array( 'label' => 'Mar 11', 'value' => 4,  'height' => 10 ),
			array( 'label' => 'Mar 12', 'value' => 8,  'height' => 18 ),
			array( 'label' => 'Mar 13', 'value' => 5,  'height' => 12 ),
		);
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

			<div class="authica-logging-pagehead">
				<div class="authica-saas-pagehead__text">
					<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Logging, Reports & Alerts', 'authica' ); ?></h1>
					<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle', array( 'authica-logging-pagehead__subtitle' ) ) ); ?>"><?php esc_html_e( 'Collect security events, trigger smart alerts, review reports, and export incident data from one place.', 'authica' ); ?></p>
					<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-logging-pagehead__callout' ) ) ); ?>
				</div>
				<div class="authica-logging-pagehead__actions authica-ui-elements-button-scope">
					<a
						class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-logging-documentation-button' ) ) ); ?>"
						href="<?php echo esc_url( $authica_documentation_url ); ?>"
						aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						draggable="false"
					>
						<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
					</a>

					<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-logging-back-button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false">
						<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
					</a>
				</div>
			</div>

			<div class="authica-logging-tabs-row">
				<nav class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-logging-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-token="authica-ui-tabs-46" aria-label="<?php echo esc_attr__( 'Logging, Reports & Alerts tabs', 'authica' ); ?>">
					<?php foreach ( $allowed_tabs as $nav_tab ) : ?>
						<a class="authica-ui-tabs__item<?php echo ( $nav_tab === $tab ) ? ' authica-is-active' : ''; ?>" href="<?php echo esc_url( $nav_urls[ $nav_tab ] ); ?>" aria-current="<?php echo ( $nav_tab === $tab ) ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php echo esc_html( array( 'logging' => __( 'Settings', 'authica' ), 'alerts' => __( 'Alerts', 'authica' ), 'activity' => __( 'Activity', 'authica' ), 'reports' => __( 'Reports', 'authica' ), 'exports' => __( 'Exports', 'authica' ) )[ $nav_tab ] ); ?></span></a>
					<?php endforeach; ?>
				</nav>
			</div>

			<div class="authica-saas-stack">
				<?php if ( 'logging' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Logging Settings', 'authica' ); ?></h2>
						<p class="authica-saas-help"><?php esc_html_e( 'Keep the log lean and useful. Store only the events you need, then let Authica trim the oldest data automatically.', 'authica' ); ?></p>
						<table class="form-table authica-saas-form-table">
							<tr><th><label for="authica_logging_enabled_demo"><?php esc_html_e( 'Enable Logging', 'authica' ); ?></label></th><td><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_logging_enabled_demo', 'authica_logging_enabled_demo', __( 'Enable Logging', 'authica' ), true ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Record security-related events in the Authica log table.', 'authica' ); ?></span></div></td></tr>
							<tr><th><?php esc_html_e( 'Events to Log', 'authica' ); ?></th><td><div class="authica-logging-checkbox-stack"><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_logging_ip_blocks_demo', 'authica_logging_ip_blocks_demo', __( 'IP Restriction and block actions', 'authica' ), true ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'IP Restriction and block actions', 'authica' ); ?></span></div><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_logging_login_failed_demo', 'authica_logging_login_failed_demo', __( 'Failed login attempts', 'authica' ), true ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Failed login attempts', 'authica' ); ?></span></div><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_logging_login_success_demo', 'authica_logging_login_success_demo', __( 'Successful logins', 'authica' ), true ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Successful logins', 'authica' ); ?></span></div></div></td></tr>
							<tr><th><label for="authica_logging_retention_days_demo"><?php esc_html_e( 'Retention (days)', 'authica' ); ?></label></th><td><div class="authica-logging-numberbox-row"><?php authica_logging_demo_render_numberbox( array( 'id' => 'authica_logging_retention_days_demo', 'name' => 'authica_logging_retention_days_demo', 'value' => '7', 'min' => '1', 'max' => '365', 'step' => '1', 'wrapper_classes' => array( 'authica-logging-numberbox' ) ) ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'days', 'authica' ); ?></span></div></td></tr>
							<tr><th><label for="authica_logging_max_rows_demo"><?php esc_html_e( 'Max log entries', 'authica' ); ?></label></th><td><div class="authica-logging-numberbox-row"><?php authica_logging_demo_render_numberbox( array( 'id' => 'authica_logging_max_rows_demo', 'name' => 'authica_logging_max_rows_demo', 'value' => '2000', 'min' => '100', 'max' => '50000', 'step' => '1', 'wrapper_classes' => array( 'authica-logging-numberbox' ) ) ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'entries', 'authica' ); ?></span></div></td></tr>
						</table>
					</div>
				<?php elseif ( 'alerts' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Smart Alerts', 'authica' ); ?></h2>
						<table class="form-table authica-saas-form-table">
							<tr><th><label for="authica_alerts_enabled_demo"><?php esc_html_e( 'Enable Email Alerts', 'authica' ); ?></label></th><td><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_alerts_enabled_demo', 'authica_alerts_enabled_demo', __( 'Enable Email Alerts', 'authica' ), true ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Send real-time alerts when Authica detects repeated suspicious behavior.', 'authica' ); ?></span></div></td></tr>
							<tr><th><label for="authica_alerts_email_demo"><?php esc_html_e( 'Alert Email Address', 'authica' ); ?></label></th><td><?php authica_logging_demo_render_textbox( array( 'id' => 'authica_alerts_email_demo', 'type' => 'email', 'value' => 'emil@authica.net', 'autocomplete' => 'email', 'wrapper_classes' => array( 'authica-logging-textbox-shell' ) ) ); ?></td></tr>
						</table>
						<h3 class="authica-saas-h2 authica-logging-sectiontitle"><?php esc_html_e( 'Threshold Rules', 'authica' ); ?></h3>
						<table class="form-table authica-saas-form-table">
							<tr><th><?php esc_html_e( 'Repeated IP blocks', 'authica' ); ?></th><td><div class="authica-logging-numberbox-row"><?php authica_logging_demo_render_numberbox( array( 'value' => '10', 'min' => '1', 'max' => '9999', 'step' => '1', 'wrapper_classes' => array( 'authica-logging-numberbox', 'authica-logging-numberbox--compact' ) ) ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'blocks / 10 min', 'authica' ); ?></span></div></td></tr>
							<tr><th><?php esc_html_e( 'Failed logins from one IP', 'authica' ); ?></th><td><div class="authica-logging-numberbox-row"><?php authica_logging_demo_render_numberbox( array( 'value' => '8', 'min' => '1', 'max' => '9999', 'step' => '1', 'wrapper_classes' => array( 'authica-logging-numberbox', 'authica-logging-numberbox--compact' ) ) ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'failures / 10 min', 'authica' ); ?></span></div></td></tr>
							<tr><th><?php esc_html_e( 'One username from many IPs', 'authica' ); ?></th><td><div class="authica-logging-numberbox-row"><?php authica_logging_demo_render_numberbox( array( 'value' => '5', 'min' => '1', 'max' => '9999', 'step' => '1', 'wrapper_classes' => array( 'authica-logging-numberbox', 'authica-logging-numberbox--compact' ) ) ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'unique IPs / 10 min', 'authica' ); ?></span></div></td></tr>
						</table>
						<h3 class="authica-saas-h2 authica-logging-sectiontitle"><?php esc_html_e( 'High-Risk Signals', 'authica' ); ?></h3>
						<table class="form-table authica-saas-form-table">
							<tr><th><?php esc_html_e( 'Geo Access blocks', 'authica' ); ?></th><td><div class="authica-logging-numberbox-row"><?php authica_logging_demo_render_numberbox( array( 'value' => '5', 'min' => '1', 'max' => '9999', 'step' => '1', 'wrapper_classes' => array( 'authica-logging-numberbox', 'authica-logging-numberbox--compact' ) ) ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'blocks / 10 min', 'authica' ); ?></span></div></td></tr>
							<tr><th><?php esc_html_e( 'Brute-force lockouts', 'authica' ); ?></th><td><div class="authica-logging-numberbox-row"><?php authica_logging_demo_render_numberbox( array( 'value' => '3', 'min' => '1', 'max' => '9999', 'step' => '1', 'wrapper_classes' => array( 'authica-logging-numberbox', 'authica-logging-numberbox--compact' ) ) ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'lockouts / 10 min', 'authica' ); ?></span></div></td></tr>
							<tr><th><?php esc_html_e( 'Admin login from a new country', 'authica' ); ?></th><td><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_alerts_new_admin_country_demo', 'authica_alerts_new_admin_country_demo', __( 'Admin login from a new country', 'authica' ), true ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Alert when an administrator signs in from a country Authica has not seen before for that account.', 'authica' ); ?></span></div></td></tr>
						</table>
						<h3 class="authica-saas-h2 authica-logging-sectiontitle authica-logging-sectiontitle--digest"><?php esc_html_e( 'Digest Reports', 'authica' ); ?></h3>
						<table class="form-table authica-saas-form-table">
							<tr><th><?php esc_html_e( 'Enable Digest Emails', 'authica' ); ?></th><td><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_digest_enabled_demo', 'authica_digest_enabled_demo', __( 'Enable Digest Emails', 'authica' ), false ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Send a summary of recent Authica activity by email.', 'authica' ); ?></span></div></td></tr>
							<tr><th><?php esc_html_e( 'Digest Frequency', 'authica' ); ?></th><td><?php authica_ui_render_selectbox( array( 'current' => 'daily', 'options' => array( 'daily' => __( 'Daily', 'authica' ), 'weekly' => __( 'Weekly', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox', 'authica-logging-selectbox--digest' ), 'menu_id' => 'authica-logging-digest-frequency-menu-demo' ) ); ?></td></tr>
							<tr><th><?php esc_html_e( 'Digest Email Address', 'authica' ); ?></th><td><?php authica_logging_demo_render_textbox( array( 'type' => 'email', 'value' => 'emil@authica.net', 'autocomplete' => 'email', 'wrapper_classes' => array( 'authica-logging-textbox-shell' ) ) ); ?></td></tr>
						</table>
					</div>
				<?php elseif ( 'activity' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked authica-logging-card--activity">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Recent Activity', 'authica' ); ?></h2>
						<p class="description authica-saas-help authica-logging-sectionhelp"><?php esc_html_e( 'Authica can display country prefixes and improve GEO-aware features when your site is behind the Cloudflare proxy and the CF-IPCountry header is available.', 'authica' ); ?></p>
						<div class="authica-logging-widget-toggle-form authica-ui-elements-button-scope">
							<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-logging-widget-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
								<input type="checkbox" class="authica-ui-check-control__input" value="1" disabled="disabled" aria-disabled="true" aria-label="<?php echo esc_attr__( 'Add widget to dashboard', 'authica' ); ?>" />
								<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
								<span class="authica-ui-check-control__text"><?php esc_html_e( 'Add widget to dashboard', 'authica' ); ?></span>
							</label>
						</div>
						<form>
							<div class="authica-logging-filters authica-logging-filters--activity">
								<div class="authica-logging-field authica-logging-field--range"><label><?php esc_html_e( 'Range', 'authica' ); ?></label><?php authica_ui_render_selectbox( array( 'current' => '7d', 'options' => array( '7d' => __( 'Last 7 days', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox', 'authica-logging-selectbox--activity' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-demo-activity-range-menu' ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--event"><label><?php esc_html_e( 'Event', 'authica' ); ?></label><?php authica_ui_render_selectbox( array( 'current' => 'all', 'options' => array( 'all' => __( 'All events', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox', 'authica-logging-selectbox--activity' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-demo-activity-event-menu' ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--module"><label><?php esc_html_e( 'Module', 'authica' ); ?></label><?php authica_ui_render_selectbox( array( 'current' => 'all', 'options' => array( 'all' => __( 'All modules', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox', 'authica-logging-selectbox--activity' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-demo-activity-context-menu' ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--severity"><label><?php esc_html_e( 'Severity', 'authica' ); ?></label><?php authica_ui_render_selectbox( array( 'current' => 'all', 'options' => array( 'all' => __( 'All severities', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox', 'authica-logging-selectbox--activity' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-demo-activity-severity-menu' ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--search"><label><?php esc_html_e( 'Search', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell', 'authica-logging-textbox-shell--activity' ) ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--username"><label><?php esc_html_e( 'Username', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell', 'authica-logging-textbox-shell--activity' ) ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--ip"><label><?php esc_html_e( 'IP', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell', 'authica-logging-textbox-shell--activity' ) ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--country"><label><?php esc_html_e( 'Country', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell', 'authica-logging-textbox-shell--activity' ) ) ); ?></div>
								<div class="authica-logging-field authica-logging-field--datepair"><label><?php esc_html_e( 'Start / End', 'authica' ); ?></label><div class="authica-logging-datepair"><?php authica_logging_demo_render_datebox( array( 'value' => '2026-04-01', 'wrapper_classes' => array( 'authica-logging-datebox-shell' ) ) ); ?><?php authica_logging_demo_render_datebox( array( 'value' => '2026-04-04', 'wrapper_classes' => array( 'authica-logging-datebox-shell' ) ) ); ?></div></div>
							</div>
							<div class="authica-logging-actions authica-logging-actions--activity-toolbar">
								<div class="authica-logging-actions__group authica-logging-actions__group--activity-toolbar authica-ui-elements-button-scope"><div class="authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_incidents_only_demo', 'authica_incidents_only_demo', __( 'Only incidents', 'authica' ), false ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Only incidents', 'authica' ); ?></span></div><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-logging-apply-filters', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Apply Filters', 'authica' ); ?></span></button><a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-logging-reset-filters', 'authica-is-disabled' ) ) ); ?>" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Reset', 'authica' ); ?></span></a><span class="authica-saas-logbar__page authica-saas-logbar__page--activity-toolbar">1–18 / 18</span></div>
							</div>
						</form>
						<div class="authica-saas-table-wrap authica-logging-activity-table">
							<table class="widefat striped authica-saas-table authica-saas-table--mobile authica-logging-activity-table__table">
								<colgroup>
									<col class="authica-logging-col authica-logging-col--date" />
									<col class="authica-logging-col authica-logging-col--severity" />
									<col class="authica-logging-col authica-logging-col--event" />
									<col class="authica-logging-col authica-logging-col--context" />
									<col class="authica-logging-col authica-logging-col--user" />
									<col class="authica-logging-col authica-logging-col--ip" />
									<col class="authica-logging-col authica-logging-col--details" />
									<col class="authica-logging-col authica-logging-col--actions" />
								</colgroup>
								<thead><tr><th><?php esc_html_e( 'Date', 'authica' ); ?></th><th><?php esc_html_e( 'Severity', 'authica' ); ?></th><th><?php esc_html_e( 'Event', 'authica' ); ?></th><th><?php esc_html_e( 'Context', 'authica' ); ?></th><th><?php esc_html_e( 'User', 'authica' ); ?></th><th><?php esc_html_e( 'IP', 'authica' ); ?></th><th><?php esc_html_e( 'Details', 'authica' ); ?></th><th><?php esc_html_e( 'Actions', 'authica' ); ?></th></tr></thead>
								<tbody>
									<?php foreach ( $demo_rows as $row ) : ?>
										<?php list( $date_line_1, $date_line_2 ) = authica_logging_get_table_date_lines( $row['date'] ); list( $user_line_1, $user_line_2 ) = authica_logging_get_table_user_lines( $row['user'] ); $row_country = ''; $row_ip = trim( (string) $row['ip'] ); if ( preg_match( '/^([A-Za-z]{2})\s+(.+)$/', $row_ip, $matches ) ) { $row_country = strtoupper( $matches[1] ); $row_ip = trim( $matches[2] ); } list( $ip_line_1, $ip_line_2 ) = authica_logging_get_table_ip_lines( $row_country, $row_ip ); ?>
										<tr>
											<td class="authica-logging-cell authica-logging-cell--date"><span class="authica-logging-cell__line"><?php echo esc_html( $date_line_1 ); ?></span><?php if ( '' !== $date_line_2 ) : ?><span class="authica-logging-cell__line authica-logging-cell__line--meta authica-logging-cell__line--time"><?php echo esc_html( $date_line_2 ); ?></span><?php endif; ?></td>
											<td class="authica-logging-cell authica-logging-cell--severity"><span class="authica-ui-pill authica-ui-pill--secondary" data-authica-ui-token="authica-ui-pill-secondary-30"><span class="authica-ui-pill__label"><?php echo esc_html( ucfirst( $row['severity'] ) ); ?></span></span></td>
											<td class="authica-logging-cell authica-logging-cell--event"><span class="authica-logging-event-label"><?php echo esc_html( $row['event'] ); ?></span></td>
											<td class="authica-logging-cell authica-logging-cell--context"><?php echo esc_html( $row['context'] ); ?></td>
											<td class="authica-logging-cell authica-logging-cell--user"><span class="authica-logging-cell__line"><?php echo esc_html( $user_line_1 ); ?></span><?php if ( '' !== $user_line_2 ) : ?><span class="authica-logging-cell__line authica-logging-cell__line--meta"><?php echo esc_html( $user_line_2 ); ?></span><?php endif; ?></td>
											<td class="authica-logging-cell authica-logging-cell--ip"><?php if ( '' !== $ip_line_2 ) : ?><span class="authica-logging-cell__line authica-logging-cell__line--meta"><?php echo esc_html( $ip_line_1 ); ?></span><span class="authica-logging-cell__line"><?php echo esc_html( $ip_line_2 ); ?></span><?php else : ?><span class="authica-logging-cell__line"><?php echo esc_html( $ip_line_1 ); ?></span><?php endif; ?></td>
											<td class="authica-logging-cell authica-logging-cell--details"><?php echo esc_html( $row['details'] ); ?></td>
											<td class="authica-logging-cell authica-logging-cell--actions"><?php if ( ! empty( $row['action'] ) ) : ?><span class="authica-muted"><?php echo esc_html( $row['action'] ); ?></span><?php else : ?><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-logging-row-action', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( '404 Block', 'authica' ); ?></span></button><?php endif; ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>							<div class="authica-logging-actions authica-logging-actions--footer">
								<div class="authica-logging-actions__group authica-logging-actions__group--limit">
									<div class="authica-logging-inline-form">
										<span><?php esc_html_e( 'Show', 'authica' ); ?></span>
										<?php authica_ui_render_selectbox( array( 'id' => 'authica_log_limit_demo', 'name' => 'authica_log_limit_demo', 'current' => '50', 'options' => array( '50' => '50', '100' => '100', '250' => '250', '500' => '500' ), 'include_native_select' => true, 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox', 'authica-logging-selectbox--limit' ), 'menu_id' => 'authica-log-limit-menu-demo' ) ); ?>
									</div>
								</div>
								<div class="authica-logging-actions__group authica-logging-actions__group--pager authica-ui-elements-button-scope"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-saas-logbar__btn', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button><span class="authica-saas-logbar__page authica-saas-logbar__page--plain">1/1</span><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-saas-logbar__btn', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button></div>
							</div>
					</div>
				<?php elseif ( 'reports' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<div class="authica-logging-reporthead">
							<div class="authica-logging-reporthead__top">
								<div class="authica-logging-reporthead__copy">
									<h2 class="authica-saas-h2 authica-logging-reporttitle"><?php esc_html_e( 'Security Reports', 'authica' ); ?></h2>
									<p class="description authica-saas-help authica-logging-sectionhelp"><?php esc_html_e( 'Authica can display country prefixes and improve GEO-aware features when your site is behind the Cloudflare proxy and the CF-IPCountry header is available.', 'authica' ); ?></p>
									<div class="authica-logging-widget-toggle-form authica-ui-elements-button-scope">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-logging-widget-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
											<input type="checkbox" class="authica-ui-check-control__input" value="1" disabled="disabled" aria-disabled="true" aria-label="<?php echo esc_attr__( 'Add widget to dashboard', 'authica' ); ?>" />
											<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
											<span class="authica-ui-check-control__text"><?php esc_html_e( 'Add widget to dashboard', 'authica' ); ?></span>
										</label>
									</div>
								</div>
							</div>
							<div class="authica-logging-reporthead__controls authica-ui-elements-button-scope"><form class="authica-logging-inline-form" action="#" method="get"><?php authica_ui_render_selectbox( array( 'current' => '7d', 'options' => array( '24h' => __( 'Last 24 hours', 'authica' ), '7d' => __( 'Last 7 days', 'authica' ), '30d' => __( 'Last 30 days', 'authica' ), 'all' => __( 'All time', 'authica' ) ), 'include_native_select' => true, 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox', 'authica-logging-selectbox--reports' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-report-range-menu-demo' ) ); ?><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-logging-report-update' ) ) ); ?>" disabled="disabled"><span class="authica-ui-btn__label"><?php esc_html_e( 'Update', 'authica' ); ?></span></button></form></div>
						</div>
						<div class="authica-logging-grid">
							<div class="authica-logging-stat"><div class="authica-logging-stat__label"><?php esc_html_e( 'Total Events', 'authica' ); ?></div><div class="authica-logging-stat__value">107</div></div>
							<div class="authica-logging-stat"><div class="authica-logging-stat__label"><?php esc_html_e( 'Incidents', 'authica' ); ?></div><div class="authica-logging-stat__value">20</div></div>
							<div class="authica-logging-stat"><div class="authica-logging-stat__label"><?php esc_html_e( 'Failed Logins', 'authica' ); ?></div><div class="authica-logging-stat__value">2</div></div>
							<div class="authica-logging-stat"><div class="authica-logging-stat__label"><?php esc_html_e( 'Unique IPs', 'authica' ); ?></div><div class="authica-logging-stat__value">6</div></div>
						</div>
						<div class="authica-logging-cardlist authica-logging-cardlist--topgap authica-logging-cardlist--reports-top">
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-logging-card--timeline">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Event Volume Over Time', 'authica' ); ?></h3>
								<div class="authica-logging-chart authica-logging-chart--timeline">
								<?php foreach ( $chart_rows as $chart_row ) : ?>
									<?php $chart_bar_height = (int) round( ( (int) $chart_row['height'] / 100 ) * 130 ); ?>
									<div class="authica-logging-chart__col"><div class="authica-logging-chart__value"><?php echo esc_html( $chart_row['value'] ); ?></div><div class="authica-logging-chart__bar" data-height="<?php echo esc_attr( $chart_bar_height ); ?>"></div><div class="authica-logging-chart__label"><?php echo esc_html( $chart_row['label'] ); ?></div></div>
								<?php endforeach; ?>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-logging-report-card authica-logging-report-card--scrollable authica-logging-report-card--severity">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Severity Mix', 'authica' ); ?></h3>
								<div class="authica-logging-report-card__body authica-logging-report-card__body--5">
								<div class="authica-logging-bars">
									<?php foreach ( $severity_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
									<div class="authica-logging-bar__row authica-logging-bar__row--total"><span><?php esc_html_e( 'Total', 'authica' ); ?></span><div class="authica-logging-bar"><span data-width="100"></span></div><strong><?php echo esc_html( $severity_total ); ?></strong></div>
								</div>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-logging-report-card authica-logging-report-card--scrollable">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Top Event Types', 'authica' ); ?></h3>
								<div class="authica-logging-report-card__body authica-logging-report-card__body--6">
								<div class="authica-logging-bars">
									<?php foreach ( $event_type_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-logging-report-card authica-logging-report-card--scrollable">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Top Countries', 'authica' ); ?></h3>
								<div class="authica-logging-report-card__body authica-logging-report-card__body--6">
								<div class="authica-logging-bars">
									<?php foreach ( $country_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-logging-report-card authica-logging-report-card--scrollable">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Top IPs', 'authica' ); ?></h3>
								<div class="authica-logging-report-card__body authica-logging-report-card__body--6">
								<div class="authica-logging-bars">
									<?php foreach ( $ip_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-logging-report-card authica-logging-report-card--scrollable">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Most Targeted Usernames', 'authica' ); ?></h3>
								<div class="authica-logging-report-card__body authica-logging-report-card__body--6">
								<div class="authica-logging-bars">
									<?php foreach ( $username_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
								</div>
							</div>
						</div>
					</div>
				<?php elseif ( 'exports' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Exports', 'authica' ); ?></h2>
							<div class="authica-logging-export">
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Range', 'authica' ); ?></label><?php authica_ui_render_selectbox( array( 'current' => '7d', 'options' => array( '7d' => __( 'Last 7 days', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-export-range-menu-demo' ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Event Type', 'authica' ); ?></label><?php authica_ui_render_selectbox( array( 'current' => 'all', 'options' => array( 'all' => __( 'All events', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-export-event-menu-demo' ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Severity', 'authica' ); ?></label><?php authica_ui_render_selectbox( array( 'current' => 'all', 'options' => array( 'all' => __( 'All severities', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-logging-selectbox' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-logging-export-severity-menu-demo' ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Username', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell' ) ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'IP', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell' ) ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Country', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell', 'authica-logging-textbox-shell--activity' ) ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Search', 'authica' ); ?></label><?php authica_logging_demo_render_textbox( array( 'value' => '', 'wrapper_classes' => array( 'authica-logging-textbox-shell' ) ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Custom Start', 'authica' ); ?></label><?php authica_logging_demo_render_datebox( array( 'value' => '2026-04-01', 'wrapper_classes' => array( 'authica-logging-datebox-shell' ) ) ); ?></div>
							<div class="authica-logging-field authica-logging-export__field"><label><?php esc_html_e( 'Custom End', 'authica' ); ?></label><?php authica_logging_demo_render_datebox( array( 'value' => '2026-04-04', 'wrapper_classes' => array( 'authica-logging-datebox-shell' ) ) ); ?></div>
							<div class="authica-logging-export__toggle authica-logging-toggle-row"><?php authica_logging_demo_render_toggle( 'authica_incidents_only_export_demo', 'authica_incidents_only_export_demo', __( 'Only incidents', 'authica' ), false ); ?><span class="authica-logging-toggle-row__text"><?php esc_html_e( 'Only incidents', 'authica' ); ?></span></div>
						</div>
						<div class="authica-logging-actions authica-logging-export__actions authica-ui-elements-button-scope"><div class="authica-logging-actions__group"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30-disabled', array( 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Download CSV', 'authica' ); ?></span></button> <button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Download JSON', 'authica' ); ?></span></button></div></div>
					</div>
				<?php endif; ?>

				<div class="authica-logging-cta authica-ui-elements-button-scope authica-ui-cta-pair">
					<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-logging-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span></a>
					<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-logging-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span></a>
				</div>
			</div>
		</div>
		<?php
	}
}
