<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_dev_library = __DIR__ . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! defined( 'AUTHICA_SECURITY_CHECKUP_SLUG' ) ) {
	define( 'AUTHICA_SECURITY_CHECKUP_SLUG', 'authica-security-checkup' );
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Security Checkup', 'authica' ),
			__( 'Security Checkup', 'authica' ),
			'manage_options',
			AUTHICA_SECURITY_CHECKUP_SLUG,
			'authica_security_checkup_page'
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

		$href = 'admin.php?page=' . rawurlencode( AUTHICA_SECURITY_CHECKUP_SLUG );
		echo '<style>#adminmenu a[href="' . esc_attr( $href ) . '"]{display:none !important;}</style>';
	}
);

add_action( 'admin_enqueue_scripts', 'authica_security_checkup_enqueue_assets' );

function authica_security_checkup_enqueue_assets( $hook ): void {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( AUTHICA_SECURITY_CHECKUP_SLUG ) ) {
		return;
	}

	$style_rel   = 'assets/css/authica-security-checkup.css';
	$style_path  = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url   = plugin_dir_url( AUTHICA_FILE ) . $style_rel;
	$script_rel  = 'assets/js/authica-security-checkup.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-security-checkup', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-security-checkup', $script_url, array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );
	}
}

if ( ! function_exists( 'authica_security_checkup_get_turnstile_configured' ) ) {
	function authica_security_checkup_get_turnstile_configured(): bool {
		$enabled = (bool) get_option( 'authica_bot_protection_enabled', get_option( 'authica_turnstile_enabled', 0 ) );

		$site_key = trim(
			(string) get_option(
				'authica_turnstile_site_key',
				get_option( 'authica_turnstile_sitekey', '' )
			)
		);

		$secret_key = trim(
			(string) get_option(
				'authica_turnstile_secret_key',
				get_option( 'authica_turnstile_secret', '' )
			)
		);

		return ( $enabled && '' !== $site_key && '' !== $secret_key );
	}
}

if ( ! function_exists( 'authica_security_checkup_get_redirect_configured' ) ) {
	function authica_security_checkup_get_redirect_configured(): bool {
		$raw = get_option( 'authica_redirect_rules', array() );

		if ( ! is_array( $raw ) || empty( $raw ) ) {
			return false;
		}

		$fallback_url = trim( (string) ( $raw['fallback'] ?? '' ) );
		$logout_url   = trim( (string) ( $raw['logout'] ?? '' ) );

		return ( '' !== $fallback_url && '' !== $logout_url );
	}
}

if ( ! function_exists( 'authica_security_checkup_get_login_methods_configured' ) ) {
	function authica_security_checkup_get_login_methods_configured(): bool {
		$social_enabled = (bool) get_option( 'authica_social_login_enabled', false );
		$provider_count = 0;
		$providers      = get_option( 'authica_social_login_providers', array() );

		if ( is_array( $providers ) ) {
			foreach ( $providers as $provider ) {
				if ( is_array( $provider ) && ! empty( $provider['enabled'] ) ) {
					$provider_count++;
				}
			}
		}

		$passkeys_enabled = (bool) get_option( 'authica_passkeys_enabled', false );
		$magic_enabled    = (bool) get_option( 'authica_auto_login_enabled', false );

		return ( ( $social_enabled && $provider_count > 0 ) || $passkeys_enabled || $magic_enabled );
	}
}

if ( ! function_exists( 'authica_security_checkup_get_waf_settings' ) ) {
	/**
	 * @return array<string, mixed>
	 */
	function authica_security_checkup_get_waf_settings(): array {
		if ( function_exists( 'authica_waf_get_settings' ) ) {
			return authica_waf_get_settings();
		}

		$settings = get_option( 'authica_waf_settings', array() );
		return is_array( $settings ) ? $settings : array();
	}
}

if ( ! function_exists( 'authica_security_checkup_status_label' ) ) {
	function authica_security_checkup_status_label( bool $configured, int $weight = 1 ): string {
		if ( $configured ) {
			return $weight > 0 ? __( 'Configured', 'authica' ) : __( 'Ready', 'authica' );
		}

		return __( 'Not configured', 'authica' );
	}
}

if ( ! function_exists( 'authica_security_checkup_status_class' ) ) {
	function authica_security_checkup_status_class( bool $configured, int $weight = 1 ): string {
		if ( $configured ) {
			return $weight > 0 ? 'is-configured' : 'is-ready';
		}

		return 'is-missing';
	}
}

if ( ! function_exists( 'authica_security_checkup_get_score_status' ) ) {
	function authica_security_checkup_get_score_status( int $score, bool $has_critical_missing = false ): string {
		if ( $score >= 95 && ! $has_critical_missing ) {
			return __( 'Excellent protection', 'authica' );
		}

		if ( $score >= 80 ) {
			return __( 'Strong protection', 'authica' );
		}

		if ( $score >= 50 ) {
			return __( 'Needs improvement', 'authica' );
		}

		if ( $score >= 25 ) {
			return __( 'Weak protection', 'authica' );
		}

		return __( 'Not configured', 'authica' );
	}
}

if ( ! function_exists( 'authica_security_checkup_get_dashboard_accent' ) ) {
	function authica_security_checkup_get_dashboard_accent( int $score ): string {
		if ( $score >= 80 ) {
			return 'is-green';
		}

		if ( $score >= 50 ) {
			return 'is-yellow';
		}

		return 'is-red';
	}
}

if ( ! function_exists( 'authica_security_checkup_get_data' ) ) {
	/**
	 * @return array<string, mixed>
	 */
	function authica_security_checkup_get_data(): array {
		$is_pro       = function_exists( 'authica_is_pro_active' ) && authica_is_pro_active();
		$groups       = array();
		$score        = 0;
		$max_score    = 0;
		$total_checks = 0;
		$done_checks  = 0;

		$add_check = static function ( string $group, string $title, string $description, bool $configured, int $weight, string $page, string $action_label = '', array $query_args = array() ) use ( &$groups, &$score, &$max_score, &$total_checks, &$done_checks, $is_pro ): void {
			if ( ! $is_pro ) {
				$configured = false;
			}

			$weight = max( 0, $weight );

			if ( $weight > 0 ) {
				$max_score += $weight;
				$total_checks++;

				if ( $configured ) {
					$score += $weight;
					$done_checks++;
				}
			}

			if ( '' === $action_label ) {
				$action_label = $configured ? __( 'Review', 'authica' ) : __( 'Configure', 'authica' );
			}

			if ( ! isset( $groups[ $group ] ) ) {
				$groups[ $group ] = array();
			}

			$query_args = array_merge( array( 'page' => $page ), $query_args );

			$groups[ $group ][] = array(
				'title'        => $title,
				'description'  => $description,
				'configured'   => $configured,
				'weight'       => $weight,
				'status_label' => authica_security_checkup_status_label( $configured, $weight ),
				'status_class' => authica_security_checkup_status_class( $configured, $weight ),
				'action_label' => $action_label,
				'action_url'   => add_query_arg( $query_args, admin_url( 'admin.php' ) ),
			);
		};

		$email_enabled      = (bool) get_option( 'authica_email_verification_enabled', 0 );
		$turnstile_ready    = authica_security_checkup_get_turnstile_configured();
		$hide_login_enabled = (bool) get_option( 'authica_hide_login_enabled', 0 );
		$twofa_enabled      = function_exists( 'authica_2fa_is_enabled_globally' ) ? (bool) authica_2fa_is_enabled_globally() : (bool) get_option( 'authica_2fa_enabled', 0 );
		$login_methods      = authica_security_checkup_get_login_methods_configured();

		$ip_enabled       = (bool) get_option( 'authica_ip_restriction_enabled', 0 );
		$redirect_ready   = authica_security_checkup_get_redirect_configured();
		$brute_enabled    = (bool) get_option( 'authica_brute_enabled', 0 );
		$stealth_enabled  = (bool) get_option( 'authica_stealth_404_enabled', 0 );

		$waf_settings       = authica_security_checkup_get_waf_settings();
		$waf_enabled        = ! empty( $waf_settings['enabled'] );
		$waf_auto_deny      = ( $waf_enabled && ! empty( $waf_settings['auto_deny_enabled'] ) );
		$logging_enabled    = (bool) get_option( 'authica_logging_enabled', 1 );
		$alerts_enabled     = (bool) get_option( 'authica_alerts_enabled', 0 );

		$add_check(
			__( 'Core Protection', 'authica' ),
			__( 'Email Verification', 'authica' ),
			__( 'Require users to confirm their email address before they can use the account.', 'authica' ),
			$email_enabled,
			8,
			'authica-email_verification'
		);

		$add_check(
			__( 'Core Protection', 'authica' ),
			__( 'Turnstile & Edge Security', 'authica' ),
			__( 'Block automated login abuse with Cloudflare Turnstile on protected forms.', 'authica' ),
			$turnstile_ready,
			12,
			'authica-captcha'
		);

		$add_check(
			__( 'Core Protection', 'authica' ),
			__( 'Hide WP Login', 'authica' ),
			__( 'Move the public login URL and respond with a 404 or custom page on the old endpoint.', 'authica' ),
			$hide_login_enabled,
			10,
			'authica-hide-login'
		);

		$add_check(
			__( 'Core Protection', 'authica' ),
			__( 'Two-Factor Authentication', 'authica' ),
			__( 'Require TOTP codes for administrators or selected user roles.', 'authica' ),
			$twofa_enabled,
			12,
			'authica-2fa'
		);

		$add_check(
			__( 'Core Protection', 'authica' ),
			__( 'Login Methods', 'authica' ),
			__( 'Enable stronger or smoother sign-in options such as passkeys, magic links or social login.', 'authica' ),
			$login_methods,
			6,
			'authica-social-login'
		);

		$add_check(
			__( 'Access Control', 'authica' ),
			__( 'IP Restriction', 'authica' ),
			__( 'Control who can access login, admin and selected endpoint areas by IP policy.', 'authica' ),
			$ip_enabled,
			8,
			'authica-ip_restriction'
		);

		$add_check(
			__( 'Access Control', 'authica' ),
			__( 'Redirect Rules', 'authica' ),
			__( 'Define safe login and logout destinations so users land where expected.', 'authica' ),
			$redirect_ready,
			5,
			'authica-redirects'
		);

		$add_check(
			__( 'Access Control', 'authica' ),
			__( 'Brute Force Protection', 'authica' ),
			__( 'Track failed login attempts and automatically block aggressive IPs.', 'authica' ),
			$brute_enabled,
			10,
			'authica-brute'
		);

		$add_check(
			__( 'Access Control', 'authica' ),
			__( 'Stealth 404 Escalation', 'authica' ),
			__( 'Move repeat offenders into stealth blocking after the configured threshold.', 'authica' ),
			$stealth_enabled,
			5,
			'authica-brute',
			'',
			array(
				'tab'                  => 'stealth',
			)
		);

		$add_check(
			__( 'Access Control', 'authica' ),
			__( 'Hardening', 'authica' ),
			__( 'Reduce XML-RPC attack surface by disabling authentication methods, pingbacks, and discovery hints.', 'authica' ),
			$is_pro,
			0,
			'authica-brute',
			__( 'Open', 'authica' ),
			array(
				'tab'                  => 'hardening',
			)
		);

		$add_check(
			__( 'Threat Detection', 'authica' ),
			__( 'Web Application Firewall', 'authica' ),
			__( 'Inspect requests for exploit patterns such as SQLi, XSS, traversal, RCE and scanners.', 'authica' ),
			$waf_enabled,
			12,
			'authica-waf'
		);

		$add_check(
			__( 'Threat Detection', 'authica' ),
			__( 'WAF Auto Deny', 'authica' ),
			__( 'Optionally add blocked WAF IPs to the IP Restriction Deny List.', 'authica' ),
			$waf_auto_deny,
			4,
			'authica-waf',
			'',
			array(
				'tab'                  => 'responses',
			)
		);

		$add_check(
			__( 'Monitoring & Recovery', 'authica' ),
			__( 'Logging', 'authica' ),
			__( 'Record important login and security events for Recent Activities and Reports.', 'authica' ),
			$logging_enabled,
			5,
			'authica-logging'
		);

		$add_check(
			__( 'Monitoring & Recovery', 'authica' ),
			__( 'Alerts', 'authica' ),
			__( 'Send notification emails for important login and security events.', 'authica' ),
			$alerts_enabled,
			3,
			'authica-logging',
			'',
			array(
				'authica_tab'          => 'alerts',
			)
		);

		$add_check(
			__( 'Monitoring & Recovery', 'authica' ),
			__( 'Emergency Lockout', 'authica' ),
			__( 'Keep the emergency lockout tool ready for temporary login or site lockdowns.', 'authica' ),
			$is_pro,
			0,
			'authica-emergency_lockout',
			__( 'Open', 'authica' )
		);

		$add_check(
			__( 'Monitoring & Recovery', 'authica' ),
			__( 'Backup & Restore', 'authica' ),
			__( 'Export, restore, or reset Authica settings before major configuration changes.', 'authica' ),
			$is_pro,
			0,
			'authica-backup',
			__( 'Open', 'authica' )
		);

		$score = ( $max_score > 0 ) ? (int) round( ( $score / $max_score ) * 100 ) : 0;
		$score = max( 0, min( 100, $score ) );

		$recommendations = 0;
		foreach ( $groups as $group_items ) {
			foreach ( $group_items as $item ) {
				if ( ! empty( $item['weight'] ) && empty( $item['configured'] ) ) {
					$recommendations++;
				}
			}
		}

		$critical_missing = ! $turnstile_ready || ! $twofa_enabled || ! $brute_enabled || ! $waf_enabled;

		return array(
			'is_pro'           => $is_pro,
			'score'            => $score,
			'max_score'        => 100,
			'status'           => authica_security_checkup_get_score_status( $score, $critical_missing ),
			'accent'           => authica_security_checkup_get_dashboard_accent( $score ),
			'critical_missing' => $critical_missing,
			'groups'          => $groups,
			'total_checks'    => $total_checks,
			'done_checks'     => $done_checks,
			'recommendations' => $recommendations,
		);
	}
}

if ( ! function_exists( 'authica_security_checkup_render_pill' ) ) {
	function authica_security_checkup_render_pill( string $label, string $status_class = '' ): void {
		$classes = array( 'authica-security-checkup-pill' );
		if ( '' !== $status_class ) {
			$classes[] = 'authica-security-checkup-pill--' . sanitize_html_class( $status_class );
		}
		?>
		<span class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<span class="authica-security-checkup-pill__label"><?php echo esc_html( $label ); ?></span>
		</span>
		<?php
	}
}

function authica_security_checkup_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
	}

	$data              = authica_security_checkup_get_data();
	$score             = (int) $data['score'];
	$status            = (string) $data['status'];
	$done_checks       = (int) $data['done_checks'];
	$total_checks      = (int) $data['total_checks'];
	$recommendations   = (int) $data['recommendations'];
	$documentation_url = 'https://authica.net/documentation/security-checkup/';
	?>
	<div class="wrap authica-saas-admin authica-admin-wrap authica-ui-scope authica-saas-page authica-saas-page--security-checkup authica-dashboard-preload">
		<div class="authica-security-checkup-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Security Checkup', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-security-checkup-pagehead__subtitle"><?php esc_html_e( 'Review your login protection score, setup progress, and recommended security improvements from one place.', 'authica' ); ?></p>
			</div>
			<div class="authica-security-checkup-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-security-checkup-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( $documentation_url ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-security-checkup-back-button' ) ) ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
					aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					draggable="false"
				>
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

		<div class="authica-security-checkup-layout">
			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-security-checkup-score-card' ) ) ); ?>">
				<div class="authica-ui-card__body">
					<div class="authica-security-checkup-score-card__top">
						<div>
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-security-checkup-score-card__title' ) ) ); ?>"><?php esc_html_e( 'Login Protection Score', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-security-checkup-score-card__intro' ) ) ); ?>"><?php esc_html_e( 'This score is based on active Authica protections, access controls, threat detection, logging, and alert coverage.', 'authica' ); ?></p>
						</div>
						<div class="authica-security-checkup-score-card__score" aria-label="<?php echo esc_attr__( 'Login Protection Score', 'authica' ); ?>">
							<strong data-authica-checkup-score-value data-authica-score-target="<?php echo esc_attr( (string) $score ); ?>"><?php echo esc_html( number_format_i18n( $score ) ); ?></strong>
							<span>/ 100</span>
						</div>
					</div>

					<div class="authica-security-checkup-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( (string) $score ); ?>" data-authica-checkup-score-bar data-authica-score-target="<?php echo esc_attr( (string) $score ); ?>">
						<span class="authica-security-checkup-progress__bar" aria-hidden="true"></span>
					</div>

					<div class="authica-security-checkup-summary">
						<?php authica_security_checkup_render_pill( $status, $score >= 75 ? 'configured' : ( $score > 0 ? 'ready' : 'missing' ) ); ?>
						<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-security-checkup-summary__text' ) ) ); ?>">
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: completed check count, 2: total check count */
									__( '%1$s of %2$s scored checks are configured.', 'authica' ),
									number_format_i18n( $done_checks ),
									number_format_i18n( $total_checks )
								)
							);
							?>
						</span>
						<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-security-checkup-summary__text' ) ) ); ?>">
							<?php
							echo esc_html(
								sprintf(
									/* translators: %s: recommendation count */
									_n( '%s recommendation remaining.', '%s recommendations remaining.', $recommendations, 'authica' ),
									number_format_i18n( $recommendations )
								)
							);
							?>
						</span>
					</div>
				</div>
			</section>

			<div class="authica-security-checkup-groups">
				<?php foreach ( $data['groups'] as $group_title => $items ) : ?>
					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-security-checkup-group' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-security-checkup-group__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-security-checkup-group__title' ) ) ); ?>"><?php echo esc_html( (string) $group_title ); ?></h2>
							</div>

							<div class="authica-security-checkup-list">
								<?php foreach ( $items as $item ) : ?>
									<div class="authica-security-checkup-item">
										<div class="authica-security-checkup-item__copy">
											<div class="authica-security-checkup-item__title-row">
												<h3 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-security-checkup-item__title' ) ) ); ?>"><?php echo esc_html( (string) $item['title'] ); ?></h3>
												<?php authica_security_checkup_render_pill( (string) $item['status_label'], (string) $item['status_class'] ); ?>
											</div>
											<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-security-checkup-item__description' ) ) ); ?>"><?php echo esc_html( (string) $item['description'] ); ?></p>
										</div>

										<div class="authica-security-checkup-item__meta authica-ui-elements-button-scope">
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-security-checkup-item__points' ) ) ); ?>">
												<?php
												$weight = (int) $item['weight'];
												if ( $weight > 0 ) {
													echo esc_html(
														sprintf(
															/* translators: %s: security checkup item point value */
															__( '%s pts', 'authica' ),
															number_format_i18n( $weight )
														)
													);
												} else {
													esc_html_e( 'Tool', 'authica' );
												}
												?>
											</span>
											<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-security-checkup-item__action' ) ) ); ?>" href="<?php echo esc_url( (string) $item['action_url'] ); ?>" draggable="false">
												<span class="authica-ui-btn__label"><?php echo esc_html( (string) $item['action_label'] ); ?></span>
											</a>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</section>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php
}
