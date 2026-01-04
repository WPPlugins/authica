<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Helpers: Pro state, plan, and whitelabel flag
 * - Plan comes from an option for now (wire it to your license vendor later).
 *   Expected values: 'free' | 'single' | '5-sites' | 'agency'
 */
if ( ! function_exists( 'authica_is_pro_active' ) ) {
	function authica_is_pro_active(): bool {
		return defined( 'AUTHICA_PRO_ACTIVE' ) && AUTHICA_PRO_ACTIVE;
	}
}
if ( ! function_exists( 'authica_get_license_plan' ) ) {
	function authica_get_license_plan(): string {
		$plan    = get_option( 'authica_license_plan', 'free' );
		$allowed = array( 'free', 'single', '5-sites', 'agency' );
		if ( ! in_array( $plan, $allowed, true ) ) {
			$plan = 'free';
		}
		// Allow Pro add-on / license SDK to override without touching options
		return (string) apply_filters( 'authica_license_plan', $plan );
	}
}
if ( ! function_exists( 'authica_whitelabel_enabled' ) ) {
	function authica_whitelabel_enabled(): bool {
		$wl = (bool) get_option( 'authica_whitelabel', false );
		// Auto-enable for Agency Pro
		if ( ! $wl && authica_is_pro_active() && authica_get_license_plan() === 'agency' ) {
			$wl = true;
		}
		return (bool) apply_filters( 'authica_whitelabel_enabled', $wl );
	}
}

// License display helpers (keep “site limit” label, but no “used” counts)
if ( ! function_exists( 'authica_get_site_limit_for_plan' ) ) {
	function authica_get_site_limit_for_plan( string $plan ): int {
		$slug = strtolower( str_replace( array( '_', ' ' ), '-', $plan ) );
		$map = array(
			'single'   => 1,
			'5-sites'  => 5,
			'5'        => 5,
			'agency'   => 0, // 0 = Unlimited
			'free'     => 0,
		);
		$limit = isset( $map[ $slug ] ) ? $map[ $slug ] : 0;

		// Freemius quota override when available
		if ( function_exists( 'aut_fs' ) ) {
			$fs  = aut_fs();
			$lic = method_exists( $fs, 'get_license' ) ? $fs->get_license() : null;
			if ( $lic && isset( $lic->quota ) && is_numeric( $lic->quota ) ) {
				$limit = (int) $lic->quota;
			}
		}

		return (int) $limit;
	}
}
if ( ! function_exists( 'authica_get_site_limit_label' ) ) {
	function authica_get_site_limit_label( string $plan ): string {
		$limit = (int) apply_filters( 'authica_site_limit', authica_get_site_limit_for_plan( $plan ), $plan );

		if ( $limit ) {
			/* translators: %s: number of sites allowed for this license plan */
			$plural = _n( '%s site', '%s sites', $limit, 'authica' );
			return sprintf( $plural, number_format_i18n( $limit ) );
		}

		return __( 'Unlimited sites', 'authica' );
	}
}
if ( ! function_exists( 'authica_get_whitelabel_label' ) ) {
	function authica_get_whitelabel_label( string $plan, bool $enabled ): string {
		if ( 'agency' !== $plan ) {
			return '';
		}
		return $enabled
			? __( 'White-label: Enabled', 'authica' )
			: __( 'White-label: Available', 'authica' );
	}
}

// Admin menu: show neutral title when whitelabel is on, and use a unique submenu slug
add_action( 'admin_menu', function () {
	$wl         = authica_whitelabel_enabled();
	$menu_title = $wl ? __( 'Login Security', 'authica' ) : __( 'About', 'authica' );

	add_submenu_page(
		'authica',
		$menu_title,
		$menu_title,
		'manage_options',
		'authica-about', // unique submenu slug (avoid 'authica' which is the parent)
		'authica_about_page'
	);
} );

// Hide the duplicate first submenu item ("Authica")
add_action( 'admin_menu', function () {
	remove_submenu_page( 'authica', 'authica' ); // parent slug, same slug
}, 999 );

function authica_about_page() {
	$is_pro   = authica_is_pro_active();
	$plan     = $is_pro ? authica_get_license_plan() : 'free'; // 'free'|'single'|'5-sites'|'agency'
	$wl       = authica_whitelabel_enabled();
	$licensee = (string) get_option( 'authica_license_customer', '' ); // fill from license SDK later

	// Assets (hide logo in whitelabel)
	$logo_url = $wl ? '' : AUTHICA_URL . 'assets/images/authicashield.png';

	// Version info (optional)
	$authica_ver = defined( 'AUTHICA_VERSION' ) ? AUTHICA_VERSION : ( defined( 'AUTHICA_VER' ) ? AUTHICA_VER : '' );

	// License display bits (no “used” count anywhere)
	$site_limit_label = authica_get_site_limit_label( $plan );
	$wl_label         = authica_get_whitelabel_label( $plan, $wl );

	// Status: Email & Bot Protection (Pro only toggles)
	if ( $is_pro ) {
		$email_on = (bool) get_option( 'authica_email_verification_enabled', 0 );

		$bp_on = (bool) get_option( 'authica_bot_protection_enabled', get_option( 'authica_turnstile_enabled', 0 ) );
		if ( ! $bp_on ) {
			$sitekey = trim( (string) get_option( 'authica_turnstile_sitekey', '' ) );
			$secret  = trim( (string) get_option( 'authica_turnstile_secret', '' ) );
			$bp_on   = ( $sitekey !== '' && $secret !== '' );
		}
	} else {
		$email_on = false;
		$bp_on    = false;
	}

	// Status: Hide / Rename Login (Pro only)
	if ( $is_pro ) {
		$hide_on   = (bool) get_option( 'authica_hide_login_enabled', 0 );
		$hide_mode = $hide_on ? (string) get_option( 'authica_wp_login_block_mode', '404' ) : '';
		$hide_page = (int) get_option( 'authica_block_page_id', 0 );
	} else {
		$hide_on   = false;
		$hide_mode = '';
		$hide_page = 0;
	}

	if ( $hide_on ) {
		$hide_hint = ( $hide_mode === 'page' )
			? sprintf(
				/* translators: %s: page title or (none) */
				__( 'Custom page: %s', 'authica' ),
				$hide_page ? get_the_title( $hide_page ) : __( '(none)', 'authica' )
			)
			: __( '404', 'authica' );
	} else {
		$hide_hint = '';
	}

	// compute Redirects status + hint
    $redirect_on   = ( function_exists('authica_is_pro_active') && authica_is_pro_active() && function_exists('authica_resolve_login_redirect_for_user') );
    $redirect_hint = '';

    if ( $redirect_on && function_exists('authica_get_redirect_rules') ) {
        $rr   = (array) authica_get_redirect_rules();
        $cnt  = 0;
        if ( ! empty( $rr['by_role'] ) && is_array( $rr['by_role'] ) ) {
            // count only non-empty targets
            foreach ( $rr['by_role'] as $u ) {
                if ( ! empty( $u ) ) $cnt++;
            }
        }
        $redirect_hint = sprintf(
            /* translators: 1: Fallback URL, 2: number of role-based rules, 3: Yes/No */
            __('Fallback: %1$s • Role rules: %2$d • Respect ?redirect_to: %3$s', 'authica'),
            esc_url( (string) ($rr['fallback'] ?? home_url('/')) ),
            (int) $cnt,
            ! empty( $rr['respect_requested'] ) ? __('Yes', 'authica') : __('No', 'authica')
        );
    }

  	//IP Restriction status
    $ip_on   = false;
    $ip_hint = '';

    if ( $is_pro ) {
        // In Pro we really check the setting.
        $ip_on = (bool) get_option( 'authica_ip_restriction_enabled', 0 );

        if ( $ip_on ) {
            $policy = get_option( 'authica_ip_default_policy', 'allow' );
            if ( 'deny' === $policy ) {
                $ip_hint = __( 'Policy: deny unknown IPs: allow only allow-listed.', 'authica' );
            } else {
                $ip_hint = __( 'Policy: allow unknown IPs: block only deny-listed.', 'authica' );
            }
        }
    }
  
    // Brute Force Protection status.
    if ( $is_pro ) {
        $brute_on        = (bool) get_option( 'authica_brute_enabled', 0 );
        $brute_threshold = max( 1, (int) get_option( 'authica_brute_threshold', 5 ) );
        $brute_window    = max( 1, (int) get_option( 'authica_brute_window', 10 ) );

        // Text inside the badge.
        $brute_status_label = $brute_on
            ? esc_html__( 'Enabled', 'authica' )
            : esc_html__( 'Disabled', 'authica' );

        // Only show details when enabled.
        if ( $brute_on ) {
            $brute_hint = sprintf(
                /* translators: 1: attempt count, 2: time window in minutes. */
                esc_html__( '%1$d attempts in %2$d minutes.', 'authica' ),
                $brute_threshold,
                $brute_window
            );
        } else {
            $brute_hint = '';
        }
    } else {
        // Free / DEMO: always disabled, no extra copy in status row.
        $brute_on           = false;
        $brute_status_label = esc_html__( 'Disabled', 'authica' );
        $brute_hint         = '';
    }
  
    // 2FA status – Free/DEMO always shows "Disabled".
    $twofa_on   = false;
    $twofa_hint = '';

    if ( $is_pro && function_exists( 'authica_2fa_is_enabled_globally' ) ) {
        $twofa_on = authica_2fa_is_enabled_globally();

        if ( $twofa_on ) {
            $twofa_hint = __( 'TOTP codes are required for users in the configured scope.', 'authica' );
        }
    }
  
    // Logging & Alerts status
    $logging_enabled = (bool) get_option( 'authica_logging_enabled', 1 );
    $alerts_enabled  = (bool) get_option( 'authica_alerts_enabled', 0 );

    // In Free/DEMO: always show as Disabled, with a Pro hint.
    if ( ! $is_pro ) {
        $log_feature_on = false;
        $log_hint       = '';

    } else {
        // Pro: reflect real settings.
        $log_feature_on = $logging_enabled;

        if ( $logging_enabled && $alerts_enabled ) {
            $log_hint = esc_html__( 'Logging and email alerts are enabled.', 'authica' );
        } elseif ( $logging_enabled && ! $alerts_enabled ) {
            $log_hint = esc_html__( 'Logging is enabled. Email alerts are disabled.', 'authica' );
        } elseif ( ! $logging_enabled && $alerts_enabled ) {
            // Edge case: alerts on while logging off.
            $log_hint = esc_html__( 'Email alerts are enabled but logging is disabled.', 'authica' );
        } else {
            $log_hint = '';
        }
    }

    // Emergency Lockout
    $em_lock = (array) get_option( 'authica_emergency_lockout', array() );
    $em_on   = ! empty( $em_lock['enabled'] );
    $em_hint = '';

    if ( $em_on ) {
        $em_scope = isset( $em_lock['scope'] ) ? (string) $em_lock['scope'] : 'login_admin';
        $em_resp  = isset( $em_lock['response'] ) ? (string) $em_lock['response'] : '404';

        switch ( $em_scope ) {
            case 'site':
                $scope_label = __( 'Whole site', 'authica' );
                break;
            case 'login':
                $scope_label = __( 'Login', 'authica' );
                break;
            case 'admin':
                $scope_label = __( 'WP Admin', 'authica' );
                break;
            case 'login_admin':
            default:
                $scope_label = __( 'Login + WP Admin', 'authica' );
                break;
        }

        $resp_label = ( 'page' === $em_resp ) ? __( 'custom page', 'authica' ) : __( '404', 'authica' );

        // Finish timestamp (auto-disable), shown in Current Status when enabled.
        $finish_text = '';
        $enabled_at  = isset( $em_lock['enabled_at'] ) ? absint( $em_lock['enabled_at'] ) : 0;
        $mins        = isset( $em_lock['auto_disable_mins'] ) ? absint( $em_lock['auto_disable_mins'] ) : 0;

        if ( $enabled_at > 0 && $mins > 0 ) {
            $finish_ts = $enabled_at + ( $mins * MINUTE_IN_SECONDS );
            $dt_format = trim( (string) get_option( 'date_format' ) . ' ' . (string) get_option( 'time_format' ) );

            // wp_date() uses the site's timezone; date_i18n() is a safe fallback.
            $finish_date = function_exists( 'wp_date' )
                ? wp_date( $dt_format, $finish_ts )
                : date_i18n( $dt_format, $finish_ts );

                $tz = (string) get_option( 'timezone_string' );

                // If WP is set to a numeric UTC offset (timezone_string empty), do not show an offset label.
                if ( '' === $tz ) {
                    $tz = 'UTC';
                }

            /* translators: 1: finish date/time (WordPress date/time format), 2: timezone (WordPress timezone setting). */
            $finish_text = sprintf( __( 'Finish: %1$s (%2$s)', 'authica' ), $finish_date, $tz );
        } elseif ( $mins <= 0 ) {
            $finish_text = __( 'Finish: Manual', 'authica' );
        }

        if ( '' !== $finish_text ) {
            /* translators: 1: scope label, 2: response label, 3: finish label */
            $em_hint = sprintf( __( '%1$s • Respond with %2$s • %3$s', 'authica' ), $scope_label, $resp_label, $finish_text );
        } else {
            /* translators: 1: scope label, 2: response label */
            $em_hint = sprintf( __( '%1$s • Respond with %2$s', 'authica' ), $scope_label, $resp_label );
        }
    }
  
	?>
	<div class="wrap authica-admin-wrap <?php echo esc_attr( $is_pro ? 'is-pro' : 'is-free' ); ?>">
		<!-- Header Card -->
		<div class="authica-card authica-card--decor authica-hero">
			<div class="authica-hero-left">
				<?php if ( $logo_url ) : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Authica logo', 'authica' ); ?>" class="authica-logo">
				<?php endif; ?>

				<div>
					<h1>
						<?php echo $wl ? esc_html__( 'Login Security', 'authica' ) : esc_html__( 'Welcome to Authica™', 'authica' ); ?>
					</h1>

					<?php if ( ! $wl ) : ?>
						<p class="authica-tagline">
							<?php esc_html_e( 'Secure, stylish, and smart login for WordPress, built for great UX and stronger protection.', 'authica' ); ?>
						</p>
					<?php endif; ?>

					<!-- Badge strip (Pro/Free, Sites, WL, Licensee, Version) -->
					<div class="authica-hero-meta">
						<div class="authica-badges">
							<span class="authica-badge <?php echo $is_pro ? 'is-pro' : 'is-free'; ?>">
								<?php echo $is_pro ? esc_html__( 'PRO', 'authica' ) : esc_html__( 'FREE', 'authica' ); ?>
							</span>

							<?php if ( $is_pro ) : ?>
								<!-- NO title tooltip showing usage -->
								<span class="authica-badge is-sites">
									<?php echo esc_html( $site_limit_label ); ?>
								</span>
							<?php endif; ?>

							<?php if ( $wl_label ) : ?>
								<span class="authica-badge <?php echo $wl ? 'is-wl-on' : 'is-wl-off'; ?>">
									<?php echo esc_html( $wl_label ); ?>
								</span>
							<?php endif; ?>

							<?php if ( $is_pro && ! empty( $licensee ) ) : ?>
								<span class="authica-badge is-licensee">
									<?php
									printf(
										/* translators: %s: licensee/customer name */
										esc_html__( 'Licensed to: %s', 'authica' ),
										esc_html( $licensee )
									);
									?>
								</span>
							<?php endif; ?>

							<?php if ( ! empty( $authica_ver ) ) : ?>
								<span class="authica-badge is-version">
									<?php
									/* translators: %s: plugin version number */
									printf( esc_html__( 'Version %s', 'authica' ), esc_html( $authica_ver ) );
									?>
								</span>
							<?php endif; ?>
						</div>

						<!-- Removed the “sites used” subnote entirely -->
					</div>
					<!-- /Badge strip -->

                    <!-- FEEDBACK -->                  
                    <?php if ( ! $wl ) : ?>
                      <p class="authica-feedback">
                        <strong><?php esc_html_e( 'Help others discover Authica!', 'authica' ); ?></strong>

                        <span class="authica-feedback-sub">
                          <?php esc_html_e( 'If Authica helps you, a quick note goes a long way:', 'authica' ); ?>
                        </span>

                        <span class="authica-feedback-links">
                          <a href="https://wordpress.org/plugins/authica/#reviews" target="_blank" rel="noopener"
                             aria-label="<?php esc_attr_e( 'Leave a five-star review on WordPress.org', 'authica' ); ?>">
                              <?php
                              /* translators: %s: five star rating (★★★★★). */
                              $label = sprintf( __( 'Leave a %s review', 'authica' ), '★★★★★' );
                              echo wp_kses_post(
                                  sprintf(
                                      '<span aria-hidden="true">%s</span>',
                                      $label
                                  )
                              );
                              ?>
                          </a>
                          <span class="sep">·</span>
                          <a href="https://wordpress.org/support/plugin/authica/" target="_blank" rel="noopener">
                            <?php esc_html_e( 'Report an issue', 'authica' ); ?>
                          </a>
                          <span class="sep">·</span>
                          <a href="https://authica.net/contact/" target="_blank" rel="noopener">
                            <?php esc_html_e( 'Request a feature', 'authica' ); ?>
                          </a>
                        </span>
                      </p>
                    <?php endif; ?>
                    <!-- /FEEDBACK -->
                  
				</div>
			</div>
		</div>

        <!-- Status Card -->
        <div class="authica-card authica-card--decor">
            <h2><?php echo $wl ? esc_html__( 'Current Status', 'authica' ) : esc_html__( 'Current Status', 'authica' ); ?></h2>

            <ul class="authica-status-list authica-status-list--inline">
                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-email_verification' ) ); ?>">
                            <?php esc_html_e( 'Email Verification', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $email_on ? 'is-on' : 'is-off'; ?>">
                        <?php echo $email_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( ! empty( $is_pro ) && $email_on ) : ?>
                        <?php
                        // Unverified users count.
                        $unverified_count = 0;

                        if ( function_exists( 'authica_get_unverified_users' ) ) {
                            $u = authica_get_unverified_users();
                            if ( is_array( $u ) ) {
                                $unverified_count = count( $u );
                            }
                        } else {
                            // Fallback if helper doesn't exist.
                            /* phpcs:disable WordPress.DB.SlowDBQuery.slow_db_query_meta_query */
                            $uq = new WP_User_Query(
                                array(
                                    'fields'     => 'ids',
                                    'number'     => 1,
                                    'count_total'=> true,
                                    'meta_query' => array(
                                        array(
                                            'key'     => 'authica_email_verified',
                                            'value'   => '1',
                                            'compare' => '!=',
                                        ),
                                    ),
                                )
                            );
                            /* phpcs:enable WordPress.DB.SlowDBQuery.slow_db_query_meta_query */
                            $unverified_count = (int) $uq->get_total();
                        }

                        $unverified_text = sprintf(
                            /* translators: %s: number of users */
                            _n( '%s unverified user.', '%s unverified users.', $unverified_count, 'authica' ),
                            number_format_i18n( $unverified_count )
                        );

                        // Link expiry.
                        $expiry_hours = (int) get_option( 'authica_email_verification_expiry', 24 );
                        $expiry_hours = max( 1, $expiry_hours );

                        $expiry_text = sprintf(
                            /* translators: %s: number of hours */
                            _n(
                                'Verification Link Expiry %s hour',
                                'Verification Link Expiry %s hours',
                                $expiry_hours,
                                'authica'
                            ),
                            number_format_i18n( $expiry_hours )
                        );
                        ?>
                        <small class="description" style="margin-left:.5em;opacity:.8;">
                            <?php echo esc_html( $unverified_text . ' ' . $expiry_text . '.' ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-captcha' ) ); ?>">
                            <?php esc_html_e( 'Bot Protection', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $bp_on ? 'is-on' : 'is-off'; ?>">
                        <?php echo $bp_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( ! empty( $is_pro ) && $bp_on && (bool) get_option( 'authica_turnstile_analytics_enabled', 0 ) ) : ?>
                        <?php
                        $ts_days = (int) get_option( 'authica_turnstile_analytics_range_days', 7 );
                        $ts_days = max( 1, min( 29, $ts_days ) );

                        $ts_days_text = sprintf(
                            /* translators: %s: number of days */
                            _n( 'Analytics: last %s day', 'Analytics: last %s days', $ts_days, 'authica' ),
                            number_format_i18n( $ts_days )
                        );
                        ?>
                        <small class="description" style="margin-left:.5em;opacity:.85;">
                            <?php echo esc_html( $ts_days_text ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-hide-login' ) ); ?>">
                            <?php esc_html_e( 'Hide WP Login', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $hide_on ? 'is-on' : 'is-off'; ?>"
                        <?php echo ( $hide_on && ! empty( $is_pro ) && $hide_hint ) ? 'title="' . esc_attr( $hide_hint ) . '"' : ''; ?>>
                        <?php echo $hide_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( ! empty( $is_pro ) && $hide_on ) : ?>
                        <?php
                        $mode = (string) get_option( 'authica_wp_login_block_mode', '404' ); // 404 | page

                        $mode_label = ( $mode === 'page' )
                            ? esc_html__( 'custom page', 'authica' )
                            : esc_html__( '404', 'authica' );

                        $respond_text = sprintf(
                            /* translators: %s: 404 or custom page */
                            __( 'Respond with %s', 'authica' ),
                            $mode_label
                        );
                        ?>
                        <small class="description" title="<?php echo esc_attr( $respond_text ); ?>">
                            <?php echo esc_html( $respond_text ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-redirects' ) ); ?>">
                            <?php esc_html_e( 'Redirect Rules', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $redirect_on ? 'is-on' : 'is-off'; ?>"
                        <?php echo ( $redirect_on && $redirect_hint ) ? 'title="' . esc_attr( $redirect_hint ) . '"' : ''; ?>>
                        <?php echo $redirect_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( $redirect_on && $redirect_hint ) : ?>
                        <small class="description" title="<?php echo esc_attr( $redirect_hint ); ?>">
                            <?php echo esc_html( $redirect_hint ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-ip_restriction' ) ); ?>">
                            <?php esc_html_e( 'IP Restriction', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $ip_on ? 'is-on' : 'is-off'; ?>"
                        <?php echo $ip_hint ? 'title="' . esc_attr( $ip_hint ) . '"' : ''; ?>>
                        <?php echo $ip_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( $ip_hint ) : ?>
                        <small class="description" title="<?php echo esc_attr( $ip_hint ); ?>">
                            <?php echo esc_html( $ip_hint ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-brute' ) ); ?>">
                            <?php esc_html_e( 'Brute Force Protection', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $brute_on ? 'is-on' : 'is-off'; ?>"
                        <?php echo $brute_hint ? 'title="' . esc_attr( $brute_hint ) . '"' : ''; ?>>
                        <?php echo esc_html( $brute_status_label ); ?>
                    </span>

                    <?php if ( $brute_hint ) : ?>
                        <small class="description" title="<?php echo esc_attr( $brute_hint ); ?>">
                            <?php echo esc_html( $brute_hint ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-2fa' ) ); ?>">
                            <?php esc_html_e( '2FA (TOTP)', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $twofa_on ? 'is-on' : 'is-off'; ?>"
                        <?php echo $twofa_hint ? 'title="' . esc_attr( $twofa_hint ) . '"' : ''; ?>>
                        <?php echo $twofa_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( $twofa_hint ) : ?>
                        <small class="description" title="<?php echo esc_attr( $twofa_hint ); ?>">
                            <?php echo esc_html( $twofa_hint ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-logging' ) ); ?>">
                            <?php esc_html_e( 'Logging & Alerts', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $log_feature_on ? 'is-on' : 'is-off'; ?>"
                        <?php echo $log_hint ? 'title="' . esc_attr( $log_hint ) . '"' : ''; ?>>
                        <?php echo $log_feature_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( $log_hint ) : ?>
                        <small class="description" title="<?php echo esc_attr( $log_hint ); ?>">
                            <?php echo esc_html( $log_hint ); ?>
                        </small>
                    <?php endif; ?>
                </li>

                <li>
                    <span class="status-label">
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=authica-emergency_lockout' ) ); ?>">
                            <?php esc_html_e( 'Emergency Lockout', 'authica' ); ?>
                        </a>
                    </span>

                    <span class="status-badge <?php echo $em_on ? 'is-off' : 'is-on'; ?>"
                        <?php echo $em_hint ? 'title="' . esc_attr( $em_hint ) . '"' : ''; ?>>
                        <?php echo $em_on ? esc_html__( 'Enabled', 'authica' ) : esc_html__( 'Disabled', 'authica' ); ?>
                    </span>

                    <?php if ( $em_hint ) : ?>
                        <small class="description" title="<?php echo esc_attr( $em_hint ); ?>">
                            <?php echo esc_html( $em_hint ); ?>
                        </small>
                    <?php endif; ?>
                </li>

            </ul>
        </div>

		
        <?php
		$ts_analytics_on      = (bool) get_option( 'authica_turnstile_analytics_enabled', 0 );
		$ts_analytics_token   = (string) get_option( 'authica_turnstile_analytics_api_token', '' );
		$ts_analytics_account = (string) get_option( 'authica_turnstile_analytics_account_id', '' );
		$ts_analytics_days    = (int) get_option( 'authica_turnstile_analytics_range_days', 7 );
		$ts_analytics_days    = max( 1, min( 29, $ts_analytics_days ) );
        ?>

		<?php if ( ! empty( $is_pro ) && $bp_on && $ts_analytics_on ) : ?>
            <!-- Turnstile Analytics -->
            <div class="authica-card authica-card--decor" id="authica-turnstile-analytics">
				<div class="authica-ts-inner" style="max-width:1000px;width:100%;text-align:left;">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                    <div>
                        <h2 style="margin:0;"><?php esc_html_e( 'Turnstile Analytics', 'authica' ); ?></h2>
                        <p class="description" style="margin:6px 0 0;">
                            <?php esc_html_e( 'Real Turnstile analytics pulled from Cloudflare (GraphQL).', 'authica' ); ?>
                        </p>
                    </div>

                    <button type="button" class="button" id="authica-turnstile-refresh">
                        <?php esc_html_e( 'Refresh', 'authica' ); ?>
                    </button>
                </div>

                <?php if ( '' === trim( $ts_analytics_token ) || '' === trim( $ts_analytics_account ) ) : ?>
                    <div class="notice notice-warning inline" style="margin-top:12px;">
                        <p style="margin:8px 0;">
                            <?php
                            printf(
                                /* translators: %s: admin URL */
                                esc_html__( 'Analytics is enabled, but the Cloudflare API token or Account ID is missing. Configure Turnstile Analytics in %s.', 'authica' ),
                                '<a href="' . esc_url( admin_url( 'admin.php?page=authica-captcha' ) ) . '">' . esc_html__( 'Bot Protection', 'authica' ) . '</a>'
                            );
                            ?>
                        </p>
                    </div>
                                <?php else : ?>
                                    <div class="authica-ts-meta" style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;align-items:baseline;margin-top:12px;">
                                        <p class="description" style="margin:0;">
                                            <?php esc_html_e( 'Range:', 'authica' ); ?>
                                            <strong id="authica-ts-range"><?php echo (int) $ts_analytics_days; ?></strong>
                                        </p>

                                        <p class="description" style="margin:0;">
                                            <?php esc_html_e( 'Last updated:', 'authica' ); ?>
                                            <span id="authica-ts-updated">—</span>
                                        </p>
                                    </div>

                                    <div class="authica-ts-kpis" style="display:flex;gap:14px;flex-wrap:wrap;margin-top:12px;">
                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'Issued', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-total">—</div>
                                        </div>

                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'Visitor solved', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-solved">—</div>
                                        </div>

                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'API solved', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-api-solved">—</div>
                                        </div>

                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'Failures', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-failed">—</div>
                                        </div>

                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'Siteverify failed', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-siteverify-failed">—</div>
                                        </div>

                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'Unclassified', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-unclassified">—</div>
                                        </div>

                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'Other', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-other">—</div>
                                        </div>

                                        <div class="authica-ts-kpi" style="flex:1 1 160px;min-width:150px;padding:12px 14px;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                            <div style="font-size:12px;opacity:.75;"><?php esc_html_e( 'Solve rate', 'authica' ); ?></div>
                                            <div style="font-size:20px;font-weight:700;line-height:1.2;margin-top:4px;" id="authica-ts-solve-rate">—</div>
                                        </div>
                                    </div>

                                    <p class="description" style="margin:10px 0 0;">
                                        <?php esc_html_e( 'Totals are aggregated across the selected range. The chart below shows daily totals by event bucket.', 'authica' ); ?>
                                    </p>

                                    <div style="margin-top:14px;height:260px;">
                                        <canvas id="authica-turnstile-chart" height="260"></canvas>
                                    </div>

                                    <h3 style="margin:16px 0 8px;font-size:14px;"><?php esc_html_e( 'Event breakdown', 'authica' ); ?></h3>
                                    <div style="overflow:auto;border:1px solid rgba(0,0,0,.08);border-radius:12px;">
                                        <table class="widefat striped" style="margin:0;border:0;">
                                            <thead>
                                                <tr>
                                                    <th><?php esc_html_e( 'Event type', 'authica' ); ?></th>
                                                    <th style="text-align:right;"><?php esc_html_e( 'Count', 'authica' ); ?></th>
                                                    <th style="text-align:right;"><?php esc_html_e( '% of issued', 'authica' ); ?></th>
                                                    <th style="text-align:right;"><?php esc_html_e( '% of failures', 'authica' ); ?></th>
                                                </tr>
                                            </thead>
                                            <tbody id="authica-ts-events">
                                                <tr><td colspan="4" style="opacity:.8;"><?php esc_html_e( 'Loading…', 'authica' ); ?></td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p class="description" style="margin:8px 0 0;opacity:.9;">
                                        <?php esc_html_e( 'Note: Event types represent events (not unique challenges). A single Turnstile challenge can generate multiple events (issued, solved, siteverify), so percentages may overlap.', 'authica' ); ?>
                                    </p>

                                    <div class="notice notice-warning inline" id="authica-ts-error" style="display:none;margin-top:12px;">
                                        <p style="margin:8px 0;"></p>
                                    </div>
                                <?php endif; ?>
				</div>
			</div>
            <!-- /Turnstile Analytics -->
        <?php endif; ?>

<!-- Intro Card -->
		<div class="authica-card authica-card--decor">
			<h2><?php echo $wl ? esc_html__( 'Overview', 'authica' ) : esc_html__( 'Why Authica?', 'authica' ); ?></h2>
			<p>
				<?php
				if ( $wl ) {
					esc_html_e( 'Customize and secure your WordPress login with a clean UI, sensible defaults, and optional protections. Backup settings easily and enable advanced defenses as needed.', 'authica' );
				} else {
					esc_html_e( 'Authica elevates your wp-login experience with clean design, simple customization, and practical security. Customize the look to match your brand, back up your settings, and enable powerful protections when you need them.', 'authica' );
				}
				?>
			</p>
			<ul class="authica-bullets">
				<li><?php esc_html_e( 'Clean, modern UI for wp-login, register, and reset pages.', 'authica' ); ?></li>
				<li><?php esc_html_e( 'Fast setup with sensible defaults.', 'authica' ); ?></li>
				<li><?php esc_html_e( 'Visual consistency and focus on accessibility.', 'authica' ); ?></li>
              	<li><?php esc_html_e( 'Built with a security-first mindset, Authica adds a hardened layer to wp-login with bot protection without compromising usability.', 'authica' ); ?></li>
			</ul>
		</div>

        <!-- Features Matrix -->
        <div class="authica-card authica-card--decor">
            <div class="authica-table-wrap">
                <h2><?php esc_html_e( 'Current Features', 'authica' ); ?></h2>

                <?php if ( $wl ) : ?>
                    <!-- Whitelabel/Agency: simple included-features list -->
                    <ul class="authica-feature-list">
                        <li><?php esc_html_e( 'Custom logo & background', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Custom form styles', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Google Fonts integration', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Backup & Restore', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Email Verification', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Bot Protection (Cloudflare Turnstile)', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Hide / Rename Login', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Redirect Rules after Login / Logout', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'IP Restriction (Allow / Deny Lists)', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Two-factor authentication (TOTP)', 'authica' ); ?></li>
                        <li><?php esc_html_e( 'Logging & Alerts', 'authica' ); ?></li>
                      	<li><?php esc_html_e( 'Emergency Lockout (Panic Switch)', 'authica' ); ?></li>
                    </ul>
                <?php else : ?>
                    <!-- Default: Free vs Pro table -->
                    <table class="widefat fixed striped authica-feature-table">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Feature', 'authica' ); ?></th>
                                <th class="col-free"><?php esc_html_e( 'Free', 'authica' ); ?></th>
                                <th class="col-pro"><?php esc_html_e( 'Pro', 'authica' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php esc_html_e( 'Custom logo & background', 'authica' ); ?></td>
                                <td class="col-free">✅</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Custom form styles', 'authica' ); ?></td>
                                <td class="col-free">✅</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Google Fonts integration', 'authica' ); ?></td>
                                <td class="col-free">✅</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Backup & Restore', 'authica' ); ?></td>
                                <td class="col-free">✅</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Email Verification', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Bot Protection (Cloudflare Turnstile)', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Hide / Rename Login', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Redirect Rules after Login / Logout', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'IP Restriction (Allow / Deny Lists)', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Two-factor authentication (TOTP)', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                                <td><?php esc_html_e( 'Logging & Alerts', 'authica' ); ?></td>
                                <td class="col-free">—</td>
                                <td class="col-pro">✅</td>
                            </tr>
                            <tr>
                              <td><?php esc_html_e( 'Emergency Lockout (Panic Switch)', 'authica' ); ?></td>
                              <td class="col-free">—</td>
                              <td class="col-pro">✅</td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

		<?php if ( ! $wl && ! $is_pro ) : ?>
			<p class="authica-cta">
				<a class="button button-primary button-hero" href="<?php echo esc_url( 'https://authica.net' ); ?>" target="_blank" rel="noopener">
					<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
				</a>
			</p>
		<?php endif; ?>

		<!-- Coming Soon -->
		<div class="authica-card authica-card--decor">
			<h2><?php esc_html_e( 'Coming Soon', 'authica' ); ?></h2>
			<p class="description"><?php esc_html_e( 'We’re actively building more security and control features:', 'authica' ); ?></p>
			<ul class="authica-coming">
				<li>Social Login</li>
			</ul>
			<?php if ( ! $wl ) : ?>
				<p class="description">
					<?php esc_html_e( 'Have a request? We’d love to hear it!', 'authica' ); ?>
					<a href="<?php echo esc_url( 'https://authica.net/contact/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Contact us', 'authica' ); ?></a>.
				</p>
			<?php else : ?>
				<p class="description"><?php esc_html_e( 'For customizations or enterprise features, contact your site provider.', 'authica' ); ?></p>
			<?php endif; ?>
		</div>

		<!-- Help & Links -->
		<div class="authica-card authica-card--decor">
			<h2><?php esc_html_e( 'Resources', 'authica' ); ?></h2>
              <ul class="authica-links">
                  <?php if ( ! $wl ) : ?>
                      <li><a href="<?php echo esc_url( 'https://authica.net' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Website', 'authica' ); ?></a></li>
                      <li><a href="<?php echo esc_url( 'https://authica.net/documentation/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Documentation', 'authica' ); ?></a></li>
                      <li><a href="<?php echo esc_url( 'https://authica.net/contact/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support', 'authica' ); ?></a></li>
                      <li><a href="<?php echo esc_url( 'https://wordpress.org/plugins/authica/#developers' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Changelog', 'authica' ); ?></a></li>
                  <?php else : ?>
                      <li><?php esc_html_e( 'Contact your site provider for support.', 'authica' ); ?></li>
                  <?php endif; ?>
</ul>
		</div>
	</div>

	<?php if ( ! authica_whitelabel_enabled() ) : ?>
		<p class="authica-attribution">
			<?php echo esc_html__( 'Authica™ is a trademark claimed by Emil Simunovic', 'authica' ); ?>
		</p>
	<?php endif; ?>
	<?php
}
