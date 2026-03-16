<?php
/**
 * Authica – Logging & Alerts (Demo in Free)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Logging & Alerts', 'authica' ),
			__( 'Logging & Alerts', 'authica' ),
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

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		unset( $hook );

		if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-logging' ) ) {
			return;
		}

		$path = dirname( __DIR__, 2 ) . '/includes/demo/authica-logging.js';
		if ( ! file_exists( $path ) ) {
			return;
		}

		wp_enqueue_script(
			'authica-admin-logging-demo',
			plugins_url( 'includes/demo/authica-logging.js', dirname( __DIR__, 2 ) . '/authica-login.php' ),
			array(),
			(string) filemtime( $path ),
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

		$base_admin_url = admin_url( 'admin.php' );
		$nav_urls       = array();
		foreach ( $allowed_tabs as $nav_tab ) {
			$nav_urls[ $nav_tab ] = add_query_arg(
				array(
					'page'        => 'authica-logging',
					'authica_tab' => $nav_tab,
				),
				$base_admin_url
			);
		}

		$demo_rows = array(
			array(
				'date'     => 'March 13, 2026 9:24 AM',
				'severity' => 'low',
				'event'    => 'Login Success',
				'context'  => 'Login',
				'user'     => 'editor01 (#118)',
				'ip'       => 'CA 198.51.100.24',
				'details'  => __( 'User editor01 successfully signed in from a recognized device.', 'authica' ),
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
		<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--logging authica-saas-page--demo">

			<div class="authica-saas-header authica-saas-pagehead">
				<div class="authica-saas-header__left authica-saas-pagehead__left">
					<div class="authica-saas-pagehead__text">
						<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
							<?php esc_html_e( 'Logging & Alerts', 'authica' ); ?>
							<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
						</h1>
						<p class="authica-saas-pagehead__subtitle">
							<?php esc_html_e( 'Collect security events, trigger smart alerts, review reports, and export incident data from one place.', 'authica' ); ?>
							<br>
							<strong><?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?></strong>
						</p>
					</div>
				</div>
				<div class="authica-saas-header__actions">
					<a class="authica-saas-iconbtn authica-saas-iconbtn--back" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>"><span class="dashicons dashicons-undo" aria-hidden="true"></span></a>
				</div>
			</div>

			<nav class="authica-saas-tabs" aria-label="<?php echo esc_attr__( 'Logging & Alerts tabs', 'authica' ); ?>">
				<?php foreach ( $allowed_tabs as $nav_tab ) : ?>
					<a class="authica-saas-tab <?php echo ( $nav_tab === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $nav_urls[ $nav_tab ] ); ?>">
						<?php
						echo esc_html(
							array(
								'logging'  => __( 'Settings', 'authica' ),
								'alerts'   => __( 'Alerts', 'authica' ),
								'activity' => __( 'Activity', 'authica' ),
								'reports'  => __( 'Reports', 'authica' ),
								'exports'  => __( 'Exports', 'authica' ),
							)[ $nav_tab ]
						);
						?>
					</a>
				<?php endforeach; ?>
			</nav>

			<div class="authica-saas-stack">
				<?php if ( 'logging' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Logging Settings', 'authica' ); ?></h2>
						<p class="authica-saas-help"><?php esc_html_e( 'Keep the log lean and useful. Store only the events you need, then let Authica trim the oldest data automatically.', 'authica' ); ?></p>
						<table class="form-table authica-saas-form-table">
							<tr><th><label for="authica_logging_enabled_demo"><?php esc_html_e( 'Enable Logging', 'authica' ); ?></label></th><td><label><input type="checkbox" id="authica_logging_enabled_demo" checked="checked" disabled="disabled" /> <?php esc_html_e( 'Record security-related events in the Authica log table.', 'authica' ); ?></label></td></tr>
							<tr><th><?php esc_html_e( 'Events to Log', 'authica' ); ?></th><td><label><input type="checkbox" checked="checked" disabled="disabled" /> <?php esc_html_e( 'IP Restriction and block actions', 'authica' ); ?></label><br /><label><input type="checkbox" checked="checked" disabled="disabled" /> <?php esc_html_e( 'Failed login attempts', 'authica' ); ?></label><br /><label><input type="checkbox" checked="checked" disabled="disabled" /> <?php esc_html_e( 'Successful logins', 'authica' ); ?></label></td></tr>
							<tr><th><label for="authica_logging_retention_days_demo"><?php esc_html_e( 'Retention (days)', 'authica' ); ?></label></th><td><input type="number" min="1" max="365" id="authica_logging_retention_days_demo" value="7" class="authica-saas-input authica-saas-input--num" disabled="disabled" /> <?php esc_html_e( 'days', 'authica' ); ?></td></tr>
							<tr><th><label for="authica_logging_max_rows_demo"><?php esc_html_e( 'Max log entries', 'authica' ); ?></label></th><td><input type="number" min="100" max="50000" id="authica_logging_max_rows_demo" value="2000" class="authica-saas-input authica-saas-input--num" disabled="disabled" /> <?php esc_html_e( 'entries', 'authica' ); ?></td></tr>
						</table>
					</div>
				<?php elseif ( 'alerts' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Smart Alerts', 'authica' ); ?></h2>
						<table class="form-table authica-saas-form-table">
							<tr><th><label for="authica_alerts_enabled_demo"><?php esc_html_e( 'Enable Email Alerts', 'authica' ); ?></label></th><td><label><input type="checkbox" id="authica_alerts_enabled_demo" disabled="disabled" /> <?php esc_html_e( 'Send real-time alerts when Authica detects repeated suspicious behavior.', 'authica' ); ?></label></td></tr>
							<tr><th><label for="authica_alerts_email_demo"><?php esc_html_e( 'Alert Email Address', 'authica' ); ?></label></th><td><input type="email" class="regular-text" id="authica_alerts_email_demo" value="emil@authica.net" disabled="disabled" /></td></tr>
						</table>
						<h3 class="authica-saas-h2 authica-logging-sectiontitle"><?php esc_html_e( 'Threshold Rules', 'authica' ); ?></h3>
						<table class="form-table authica-saas-form-table">
							<tr><th><?php esc_html_e( 'Repeated IP blocks', 'authica' ); ?></th><td><input type="number" value="10" class="authica-saas-input authica-saas-input--num" disabled="disabled" /> <?php esc_html_e( 'blocks / 10 min', 'authica' ); ?></td></tr>
							<tr><th><?php esc_html_e( 'Failed logins from one IP', 'authica' ); ?></th><td><input type="number" value="8" class="authica-saas-input authica-saas-input--num" disabled="disabled" /> <?php esc_html_e( 'failures / 10 min', 'authica' ); ?></td></tr>
							<tr><th><?php esc_html_e( 'One username from many IPs', 'authica' ); ?></th><td><input type="number" value="5" class="authica-saas-input authica-saas-input--num" disabled="disabled" /> <?php esc_html_e( 'unique IPs / 10 min', 'authica' ); ?></td></tr>
						</table>
						<h3 class="authica-saas-h2 authica-logging-sectiontitle"><?php esc_html_e( 'High-Risk Signals', 'authica' ); ?></h3>
						<table class="form-table authica-saas-form-table">
							<tr><th><?php esc_html_e( 'Geo Access blocks', 'authica' ); ?></th><td><input type="number" value="5" class="authica-saas-input authica-saas-input--num" disabled="disabled" /> <?php esc_html_e( 'blocks / 10 min', 'authica' ); ?></td></tr>
							<tr><th><?php esc_html_e( 'Brute-force lockouts', 'authica' ); ?></th><td><input type="number" value="3" class="authica-saas-input authica-saas-input--num" disabled="disabled" /> <?php esc_html_e( 'lockouts / 10 min', 'authica' ); ?></td></tr>
							<tr><th><?php esc_html_e( 'Admin login from a new country', 'authica' ); ?></th><td><label><input type="checkbox" checked="checked" disabled="disabled" /> <?php esc_html_e( 'Alert when an administrator signs in from a country Authica has not seen before for that account.', 'authica' ); ?></label></td></tr>
						</table>
						<h3 class="authica-saas-h2 authica-logging-sectiontitle"><?php esc_html_e( 'Digest Reports', 'authica' ); ?></h3>
						<table class="form-table authica-saas-form-table">
							<tr><th><?php esc_html_e( 'Enable Digest Emails', 'authica' ); ?></th><td><label><input type="checkbox" disabled="disabled" /> <?php esc_html_e( 'Send a summary of recent Authica activity by email.', 'authica' ); ?></label></td></tr>
							<tr><th><?php esc_html_e( 'Digest Frequency', 'authica' ); ?></th><td><select disabled="disabled"><option><?php esc_html_e( 'Daily', 'authica' ); ?></option></select></td></tr>
							<tr><th><?php esc_html_e( 'Digest Email Address', 'authica' ); ?></th><td><input type="email" class="regular-text" value="emil@authica.net" disabled="disabled" /></td></tr>
						</table>
					</div>
				<?php elseif ( 'activity' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Recent Activity', 'authica' ); ?></h2>
						<p class="description authica-saas-help authica-logging-sectionhelp"><?php esc_html_e( 'Authica can display country prefixes and improve GEO-aware features when your site is behind the Cloudflare proxy and the CF-IPCountry header is available.', 'authica' ); ?></p>
						<form>
							<div class="authica-logging-filters">
								<p><label><?php esc_html_e( 'Range', 'authica' ); ?></label><br /><select disabled="disabled"><option><?php esc_html_e( 'Last 7 days', 'authica' ); ?></option></select></p>
								<p><label><?php esc_html_e( 'Event', 'authica' ); ?></label><br /><select disabled="disabled"><option><?php esc_html_e( 'All events', 'authica' ); ?></option></select></p>
								<p><label><?php esc_html_e( 'Module', 'authica' ); ?></label><br /><select disabled="disabled"><option><?php esc_html_e( 'All modules', 'authica' ); ?></option></select></p>
								<p><label><?php esc_html_e( 'Severity', 'authica' ); ?></label><br /><select disabled="disabled"><option><?php esc_html_e( 'All severities', 'authica' ); ?></option></select></p>
								<p><label><?php esc_html_e( 'Search', 'authica' ); ?></label><br /><input type="text" class="regular-text" value="" disabled="disabled" /></p>
							</div>
							<div class="authica-logging-filters authica-logging-filters--compact">
								<p><label><?php esc_html_e( 'Username', 'authica' ); ?></label><br /><input type="text" class="regular-text" value="" disabled="disabled" /></p>
								<p><label><?php esc_html_e( 'IP', 'authica' ); ?></label><br /><input type="text" class="regular-text" value="" disabled="disabled" /></p>
								<p><label><?php esc_html_e( 'Country', 'authica' ); ?></label><br /><input type="text" class="small-text" value="" disabled="disabled" /></p>
								<p><label><?php esc_html_e( 'Start / End', 'authica' ); ?></label><br /><span class="authica-logging-datepair"><input type="date" disabled="disabled" /><input type="date" disabled="disabled" /></span></p>
							</div>
							<div class="authica-logging-actions">
								<div class="authica-logging-actions__group"><label><input type="checkbox" disabled="disabled" /> <?php esc_html_e( 'Only incidents', 'authica' ); ?></label><button type="button" class="button button-primary" disabled="disabled"><?php esc_html_e( 'Apply Filters', 'authica' ); ?></button><a class="button disabled" aria-disabled="true"><?php esc_html_e( 'Reset', 'authica' ); ?></a></div>
								<div class="authica-logging-actions__group"><span class="authica-logging-note">1–18 / 18</span></div>
							</div>
						</form>
						<div class="authica-saas-table-wrap">
							<table class="widefat striped authica-saas-table authica-saas-table--mobile">
								<thead><tr><th><?php esc_html_e( 'Date', 'authica' ); ?></th><th><?php esc_html_e( 'Severity', 'authica' ); ?></th><th><?php esc_html_e( 'Event', 'authica' ); ?></th><th><?php esc_html_e( 'Context', 'authica' ); ?></th><th><?php esc_html_e( 'User', 'authica' ); ?></th><th><?php esc_html_e( 'IP', 'authica' ); ?></th><th><?php esc_html_e( 'Details', 'authica' ); ?></th><th><?php esc_html_e( 'Actions', 'authica' ); ?></th></tr></thead>
								<tbody>
									<?php foreach ( $demo_rows as $row ) : ?>
										<tr>
											<td><?php echo esc_html( $row['date'] ); ?></td>
											<td><span class="authica-logging-pill authica-logging-pill--<?php echo esc_attr( $row['severity'] ); ?>"><?php echo esc_html( ucfirst( $row['severity'] ) ); ?></span></td>
											<td><code><?php echo esc_html( $row['event'] ); ?></code></td>
											<td><?php echo esc_html( $row['context'] ); ?></td>
											<td><?php echo esc_html( $row['user'] ); ?></td>
											<td><?php echo esc_html( $row['ip'] ); ?></td>
											<td><?php echo esc_html( $row['details'] ); ?></td>
											<td><button type="button" class="button button-small" disabled="disabled"><?php esc_html_e( 'Soft Block', 'authica' ); ?></button></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
						<div class="authica-logging-actions">
							<div class="authica-logging-actions__group"><form id="authica-log-limit-form-demo" class="authica-logging-inline-form" method="get" action="<?php echo esc_url( $base_admin_url ); ?>"><input type="hidden" name="page" value="authica-logging" /><input type="hidden" name="authica_tab" value="activity" /><input type="hidden" name="authica_log_page" value="1" /><span><?php esc_html_e( 'Show', 'authica' ); ?></span> <select id="authica_log_limit_demo" name="authica_log_limit" disabled="disabled"><option>50</option></select></form></div>
							<div class="authica-logging-actions__group"><span class="button button-table authica-saas-logbar__btn disabled" aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></span><span class="authica-saas-logbar__page">1/1</span><span class="button button-table authica-saas-logbar__btn disabled" aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></span></div>
						</div>
					</div>
				<?php elseif ( 'reports' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<div class="authica-logging-reporthead">
							<h2 class="authica-saas-h2 authica-logging-reporttitle"><?php esc_html_e( 'Security Reports', 'authica' ); ?></h2>
							<p class="description authica-saas-help authica-logging-sectionhelp"><?php esc_html_e( 'Authica can display country prefixes and improve GEO-aware features when your site is behind the Cloudflare proxy and the CF-IPCountry header is available.', 'authica' ); ?></p>
							<div class="authica-logging-reporthead__controls"><select disabled="disabled"><option><?php esc_html_e( 'Last 7 days', 'authica' ); ?></option></select> <button type="button" class="button button-primary" disabled="disabled"><?php esc_html_e( 'Update', 'authica' ); ?></button></div>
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
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Severity Mix', 'authica' ); ?></h3>
								<div class="authica-logging-bars">
									<?php foreach ( $severity_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
									<div class="authica-logging-bar__row authica-logging-bar__row--total"><span><?php esc_html_e( 'Total', 'authica' ); ?></span><div class="authica-logging-bar"><span data-width="100"></span></div><strong><?php echo esc_html( $severity_total ); ?></strong></div>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Top Event Types', 'authica' ); ?></h3>
								<div class="authica-logging-bars">
									<?php foreach ( $event_type_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Top Countries', 'authica' ); ?></h3>
								<div class="authica-logging-bars">
									<?php foreach ( $country_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Top IPs', 'authica' ); ?></h3>
								<div class="authica-logging-bars">
									<?php foreach ( $ip_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
							</div>
							<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
								<h3 class="authica-saas-h2"><?php esc_html_e( 'Most Targeted Usernames', 'authica' ); ?></h3>
								<div class="authica-logging-bars">
									<?php foreach ( $username_rows as $bar_row ) : ?>
										<div class="authica-logging-bar__row"><span><?php echo esc_html( $bar_row['label'] ); ?></span><div class="authica-logging-bar"><span data-width="<?php echo esc_attr( $bar_row['width'] ); ?>"></span></div><strong><?php echo esc_html( $bar_row['value'] ); ?></strong></div>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					</div>
				<?php elseif ( 'exports' === $tab ) : ?>
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Exports', 'authica' ); ?></h2>
						<div class="authica-logging-export">
							<p><label><?php esc_html_e( 'Range', 'authica' ); ?></label><br /><select disabled="disabled"><option><?php esc_html_e( 'Last 7 days', 'authica' ); ?></option></select></p>
							<p><label><?php esc_html_e( 'Event Type', 'authica' ); ?></label><br /><select disabled="disabled"><option><?php esc_html_e( 'All events', 'authica' ); ?></option></select></p>
							<p><label><?php esc_html_e( 'Severity', 'authica' ); ?></label><br /><select disabled="disabled"><option><?php esc_html_e( 'All severities', 'authica' ); ?></option></select></p>
							<p><label><?php esc_html_e( 'Username', 'authica' ); ?></label><br /><input type="text" class="regular-text" value="" disabled="disabled" /></p>
							<p><label><?php esc_html_e( 'IP', 'authica' ); ?></label><br /><input type="text" class="regular-text" value="" disabled="disabled" /></p>
							<p><label><?php esc_html_e( 'Country', 'authica' ); ?></label><br /><input type="text" class="small-text" value="" disabled="disabled" /></p>
							<p><label><?php esc_html_e( 'Search', 'authica' ); ?></label><br /><input type="text" class="regular-text" value="" disabled="disabled" /></p>
							<p><label><?php esc_html_e( 'Custom Start', 'authica' ); ?></label><br /><input type="date" disabled="disabled" /></p>
							<p><label><?php esc_html_e( 'Custom End', 'authica' ); ?></label><br /><input type="date" disabled="disabled" /></p>
						</div>
						<div class="authica-logging-actions"><div class="authica-logging-actions__group"><label><input type="checkbox" disabled="disabled" /> <?php esc_html_e( 'Only incidents', 'authica' ); ?></label></div></div>
						<p><button type="button" class="button button-primary" disabled="disabled"><?php esc_html_e( 'Download CSV', 'authica' ); ?></button> <button type="button" class="button" disabled="disabled"><?php esc_html_e( 'Download JSON', 'authica' ); ?></button></p>
					</div>
				<?php endif; ?>
				<p class="authica-cta authica-saas-demo-cta">
					<a class="button button-primary button-hero" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
						<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
					</a>
				</p>

			</div>
		</div>
		<?php
	}
}
