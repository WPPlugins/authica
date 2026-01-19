<?php
// Exit if accessed directly
if (!defined('ABSPATH')) exit;

// Add Backup & Restore submenu
add_action( 'admin_menu', function () {

	add_submenu_page(
		'authica', // parent slug (your top-level Authica menu)
		__( 'Backup & Restore', 'authica' ),
		__( 'Backup & Restore', 'authica' ),
		'manage_options',
		'authica-backup',
		'authica_backup_page'
	);

}, 20 );

// Hide the submenu link from the left menu UI (WITHOUT unregistering it).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-backup"] { display:none !important; }
	</style>';
} );


// Page render
function authica_backup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// Basic state used by the shared header pattern.
	$is_pro   = function_exists( 'authica_is_pro_active' ) ? (bool) authica_is_pro_active() : false;
	$wl       = function_exists( 'authica_is_whitelabel' ) ? (bool) authica_is_whitelabel() : false; // optional helper if you have it
	$version  = defined( 'AUTHICA_VERSION' ) ? AUTHICA_VERSION : '';
	$logo_url = defined( 'AUTHICA_URL' ) ? AUTHICA_URL . 'assets/images/authicavertical.png' : '';

	?>
	<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--backup">

		<!-- SaaS subpage header (same pattern you provided) -->
		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">
					<h1 class="authica-saas-pagehead__title"><?php esc_html_e( 'Backup & Restore', 'authica' ); ?></h1>
					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e(
							'Export a portable JSON snapshot of your Authica configuration (options and Customizer values), restore it later, or reset everything back to defaults. Backups are ideal before major changes, migrations, or testing new settings.',
							'authica'
						); ?>
					</p>
				</div>
			</div>

			<div class="authica-saas-header__actions">
				<a class="authica-saas-iconbtn authica-saas-iconbtn--back"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
					aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
					<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
				</a>
			</div>
		</div>

		<?php
		// Signed admin notice (kept from your original page).
		if (
			is_admin()
			&& current_user_can( 'manage_options' )
			&& isset( $_GET['authica_msg'], $_GET['authica_msg_nonce'] )
			&& wp_verify_nonce(
				sanitize_text_field( wp_unslash( $_GET['authica_msg_nonce'] ) ),
				'authica_admin_msg'
			)
		) :
			$msg_key  = sanitize_key( wp_unslash( $_GET['authica_msg'] ) );
			$messages = array(
				'export_ok'              => array( 'text' => __( 'Backup generated.', 'authica' ),                              'class' => 'notice-success' ),
				'import_ok'              => array( 'text' => __( 'Settings restored.', 'authica' ),                             'class' => 'notice-success' ),
				'deleted'                => array( 'text' => __( 'All Authica settings deleted.', 'authica' ),                  'class' => 'notice-success' ),
				'bad_json'               => array( 'text' => __( 'Invalid JSON file.', 'authica' ),                             'class' => 'notice-error' ),
				'no_file'                => array( 'text' => __( 'No file uploaded.', 'authica' ),                              'class' => 'notice-error' ),
				'deleted_but_no_preview' => array( 'text' => __( 'Settings deleted, but preview page could not be created.', 'authica' ), 'class' => 'notice-warning' ),
			);

			if ( isset( $messages[ $msg_key ] ) ) :
				?>
				<div class="notice <?php echo esc_attr( $messages[ $msg_key ]['class'] ); ?> is-dismissible" style="margin: 0 0 14px 0;">
					<p><?php echo esc_html( $messages[ $msg_key ]['text'] ); ?></p>
				</div>
				<?php
			endif;
		endif;
		?>

		<!-- 3 cards, each 1/3 width, stacked vertically -->
		<div class="authica-saas-stack authica-saas-stack--thirds">

			<!-- Card: Backup -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
				<h2 class="authica-saas-h2"><?php esc_html_e( 'Backup', 'authica' ); ?></h2>
				<p class="authica-saas-help" style="margin-top:0;">
					<?php esc_html_e( 'Download a JSON export of all Authica options and Customizer values (keys that begin with authica_).', 'authica' ); ?>
				</p>

				<div class="authica-saas-actions">
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<?php wp_nonce_field( 'authica_export' ); ?>
						<input type="hidden" name="action" value="authica_export">
						<button type="submit" class="button button-primary">
							<?php esc_html_e( 'Download Backup', 'authica' ); ?>
						</button>
					</form>
				</div>
			</div>

			<!-- Card: Restore -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
				<h2 class="authica-saas-h2"><?php esc_html_e( 'Restore', 'authica' ); ?></h2>
				<p class="authica-saas-help" style="margin-top:0;">
					<?php esc_html_e( 'Upload a JSON backup previously exported from Authica. This will overwrite current Authica settings.', 'authica' ); ?>
				</p>

				<div class="authica-saas-actions">
                    <form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <?php wp_nonce_field( 'authica_import' ); ?>
                        <input type="hidden" name="action" value="authica_import">

                        <div class="authica-saas-restore-row">
                            <input type="file" name="authica_file" accept="application/json" required>
                            <button type="submit" class="button"><?php esc_html_e( 'Restore', 'authica' ); ?></button>
                        </div>
                    </form>
				</div>
			</div>

			<!-- Card: Danger Zone -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
				<h2 class="authica-saas-h2"><?php esc_html_e( 'Delete All Settings', 'authica' ); ?></h2>
				<p class="authica-saas-help" style="margin-top:0;">
					<?php
					echo wp_kses_post(
						sprintf(
							/* translators: 1: option prefix code */
							__( 'This permanently removes every option and Customizer value that starts with %1$s. This cannot be undone.', 'authica' ),
							'<code>authica_</code>'
						)
					);
					?>
				</p>

				<div class="authica-saas-actions">
					<form method="post"
						action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
						onsubmit="return confirm('<?php echo esc_js( __( 'Delete ALL Authica settings? This cannot be undone.', 'authica' ) ); ?>');">
						<?php wp_nonce_field( 'authica_delete_all' ); ?>
						<input type="hidden" name="action" value="authica_delete_all">

						<button type="submit" class="button button-secondary" style="border-color:#ff4d4f;color:#b42318;">
							<?php esc_html_e( 'Delete All Settings', 'authica' ); ?>
						</button>
					</form>
				</div>
			</div>

		</div><!-- /.authica-saas-stack -->

	</div><!-- /.wrap -->
	<?php
}


// === Handlers ===

// Export (ADMIN)
add_action( 'admin_post_authica_export', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized', 'authica' ) );
	}
	check_admin_referer( 'authica_export' );

	// Options to export.
	$option_keys = array(
				// Bot protection / Turnstile.
		'authica_bot_protection_enabled',
		'authica_turnstile_site_key',
		'authica_turnstile_secret_key',
		'authica_turnstile_theme',
		'authica_turnstile_size',

		// Turnstile analytics.
		'authica_turnstile_analytics_enabled',
		'authica_turnstile_analytics_api_token',
		'authica_turnstile_analytics_account_id',
		'authica_turnstile_analytics_range_days',
		'authica_turnstile_analytics_cache_minutes',

		// Email verification.
		'authica_email_verification_enabled',
		'authica_email_verification_subject',
		'authica_email_verification_message',
		'authica_email_verification_expiry',
		'authica_email_verification_resend_enabled',
		'authica_email_verification_resend_cooldown',

		// Hide / Rename login.
		'authica_hide_login_enabled',
		'authica_wp_login_block_mode',
		'authica_block_page_id',

		// Slugs.
		'authica_public_login_slug',
		'authica_login_slug',
		'authica_hide_login_slug',
		'authica_custom_login_slug',

		// Optional IP lists.
		'authica_hide_login_whitelist_ips',
		'authica_hide_login_blacklist_ips',

		// Redirects (new + legacy).
		'authica_redirect_rules',
		'authica_redirect_respect_param',
		'authica_redirect_fallback',
		'authica_redirect_logout',
		'authica_redirect_roles',

		// IP Restriction.
		'authica_ip_restriction_enabled',
		'authica_ip_default_policy',
		'authica_ip_apply_login',
		'authica_ip_apply_admin',
		'authica_ip_apply_xmlrpc',
		'authica_ip_apply_rest',
		'authica_ip_allow_list',
		'authica_ip_allow_meta',
		'authica_ip_deny_list',
		'authica_ip_generic_message',
		'authica_ip_log_blocked',

		// Brute Force + retention.
		'authica_brute_enabled',
		'authica_brute_threshold',
		'authica_brute_window',
		'authica_brute_deny_meta',
		'authica_brute_retention_days',

        // Stealth 404
        'authica_stealth_404_enabled',
        'authica_stealth_404_threshold',
        'authica_stealth_404_duration',
        'authica_stealth_404_meta',

		// 2FA (TOTP).
		'authica_2fa_enabled',
		'authica_2fa_enforcement',
		'authica_2fa_scope',
		'authica_2fa_grace_days',
		'authica_2fa_remember_enabled',
		'authica_2fa_remember_days',

		// Logging & Alerts.
		'authica_logging_enabled',
		'authica_logging_ip_blocks',
		'authica_logging_login_success',
		'authica_logging_login_failed',
		'authica_logging_retention_days',
		'authica_logging_max_rows',
		'authica_alerts_enabled',
		'authica_alerts_email',
		'authica_alerts_ip_block_threshold',

        // Emergency Lockout (Pro).
        'authica_emergency_lockout',
	);

	$options = array();
	foreach ( $option_keys as $k ) {
		$options[ $k ] = get_option( $k );
	}

	// Customizer settings (mods).
	$mods = array();
	if ( function_exists( 'get_theme_mods' ) ) {
		$all_mods = get_theme_mods();
		if ( is_array( $all_mods ) ) {
			foreach ( $all_mods as $key => $value ) {
				if ( 0 === strpos( (string) $key, 'authica_' ) ) {
					$mods[ $key ] = $value;
				}
			}
		}
	}

	$payload = array(
		'authica_version' => defined( 'AUTHICA_VERSION' ) ? AUTHICA_VERSION : '',
		'generated_at'    => gmdate( 'c' ),
		'options'         => $options,
		'mods'            => $mods,
	);

	$json = wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );

	if ( ! $json ) {
		wp_die( esc_html__( 'Failed to encode export JSON.', 'authica' ) );
	}

	$filename = 'authica-settings-' . gmdate( 'Y-m-d-His' ) . '.json';

	nocache_headers();
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.Security.SafeRedirect.OutputNotEscaped
	header( 'Content-Type: application/json; charset=utf-8' );
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

	echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
} );


// Import (ADMIN)
add_action( 'admin_post_authica_import', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized', 'authica' ) );
	}
	check_admin_referer( 'authica_import' );

	$base = wp_get_referer() ?: admin_url( 'admin.php?page=authica' );
	$base = remove_query_arg( array( 'authica_msg', 'authica_msg_nonce' ), $base );
	$send = function ( $msg ) use ( $base ) {
		$nonce = wp_create_nonce( 'authica_admin_msg' );
		wp_safe_redirect(
			add_query_arg(
				array(
					'authica_msg'       => $msg,
					'authica_msg_nonce' => $nonce,
				),
				$base
			)
		);
		exit;
	};

	/* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized */
	$file = ( isset( $_FILES['authica_file'] ) && is_array( $_FILES['authica_file'] ) ) ? $_FILES['authica_file'] : null;
	if ( empty( $file ) || ! empty( $file['error'] ) ) {
		$send( 'no_file' );
	}

	$tmp  = isset( $file['tmp_name'] ) ? (string) $file['tmp_name'] : '';
	$name = isset( $file['name'] ) ? sanitize_file_name( (string) $file['name'] ) : '';
	if ( '' === $tmp || ! is_uploaded_file( $tmp ) || ! is_readable( $tmp ) ) {
		$send( 'no_file' );
	}

	$ext = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	if ( 'json' !== $ext ) {
		$send( 'bad_json' );
	}

	$size = filesize( $tmp );
	if ( false === $size || $size < 2 || $size > 5 * 1024 * 1024 ) {
		$send( 'bad_json' );
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$raw = file_get_contents( $tmp );
	if ( false === $raw ) {
		$send( 'bad_json' );
	}

	// Strip UTF-8 BOM if present.
	if ( 0 === strncmp( $raw, "\xEF\xBB\xBF", 3 ) ) {
		$raw = substr( $raw, 3 );
	}

	$data = json_decode( trim( $raw ), true, 512, JSON_BIGINT_AS_STRING );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $data ) ) {
		$send( 'bad_json' );
	}

	// Helpers.
	$sanitize_bool     = static fn( $v ) => (int) ( (bool) $v );
	$sanitize_text     = static fn( $v ) => sanitize_text_field( (string) $v );
	$sanitize_titleish = static fn( $v ) => sanitize_title( (string) $v );
	$sanitize_int      = static fn( $v ) => (int) absint( $v );
	$sanitize_ip_list  = static function( $v ) {
		if ( ! is_string( $v ) ) {
			return '';
		}

		$v     = wp_kses_post( $v );
		$lines = preg_split( '/\r\n|\r|\n/', $v );

		$clean = array();
		foreach ( $lines as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$line    = wp_strip_all_tags( $line );
			$clean[] = $line;
		}

		return implode( "\n", $clean );
	};


	$sanitize_ip_or_cidr = static function( $pattern ) {
		$pattern = is_string( $pattern ) ? trim( $pattern ) : '';
		if ( '' === $pattern ) {
			return '';
		}

		$pattern = preg_replace( '/\s+/', '', $pattern );

		if ( false === strpos( $pattern, '/' ) ) {
			return filter_var( $pattern, FILTER_VALIDATE_IP ) ? $pattern : '';
		}

		$parts = explode( '/', $pattern, 2 );
		$ip    = isset( $parts[0] ) ? $parts[0] : '';
		$mask  = isset( $parts[1] ) ? $parts[1] : '';

		if ( ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
			return '';
		}

		$max  = ( false !== strpos( $ip, ':' ) ) ? 128 : 32;
		$mask = (int) $mask;

		if ( $mask < 0 || $mask > $max ) {
			return '';
		}

		return $ip . '/' . $mask;
	};

	$sanitize_stealth_404_meta = static function( $v ) {
		if ( ! is_array( $v ) ) {
			return array();
		}

		$out = array();

		foreach ( $v as $k => $row ) {
			$ip = is_string( $k ) ? trim( $k ) : '';
			if ( '' === $ip || ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				continue;
			}

			if ( ! is_array( $row ) ) {
				$row = array();
			}

			$clean = array();

			if ( isset( $row['added'] ) ) {
				$clean['added'] = absint( $row['added'] );
			}
			if ( isset( $row['duration'] ) ) {
				$clean['duration'] = absint( $row['duration'] );
			}

			$out[ $ip ] = $clean;
		}

		return $out;
	};

	$sanitize_brute_deny_meta = static function( $v ) {
		if ( ! is_array( $v ) ) {
			return array();
		}

		$out = array();

		foreach ( $v as $k => $row ) {
			$ip = is_string( $k ) ? trim( $k ) : '';
			if ( '' === $ip || ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
				continue;
			}

			if ( ! is_array( $row ) ) {
				$row = array();
			}

			$clean = array();
			if ( isset( $row['added'] ) ) {
				$clean['added'] = absint( $row['added'] );
			}

			$out[ $ip ] = $clean;
		}

		return $out;
	};

	$sanitize_ip_allow_meta = static function( $v ) use ( $sanitize_ip_or_cidr ) {
		if ( ! is_array( $v ) ) {
			return array();
		}

		$out = array();

		foreach ( $v as $k => $row ) {
			$pattern = is_string( $k ) ? trim( $k ) : '';
			$pattern = $sanitize_ip_or_cidr( $pattern );
			if ( '' === $pattern ) {
				continue;
			}

			if ( ! is_array( $row ) ) {
				$row = array();
			}

			$clean = array();

			if ( isset( $row['added'] ) ) {
				$clean['added'] = absint( $row['added'] );
			}
			if ( isset( $row['duration'] ) ) {
				$clean['duration'] = absint( $row['duration'] );
			}

			$out[ $pattern ] = $clean;
		}

		return $out;
	};


	// Capture previous login slug + mode (so we can refresh rewrites only when needed).
	$prev_slug = ( static function () {
		foreach ( array(
			'authica_public_login_slug',
			'authica_login_slug',
			'authica_hide_login_slug',
			'authica_custom_login_slug',
		) as $k ) {
			$slug = (string) get_option( $k, '' );
			if ( '' !== $slug ) {
				return $slug;
			}
		}
		return '';
	} )();
	$prev_mode = (string) get_option( 'authica_wp_login_block_mode', '404' );

	// --- Redirect rules sanitizer (bundle) ---
	$sanitize_redirect_rules = static function( $v ) {
		$out = array(
			'respect_requested' => 0,
			'fallback'          => home_url( '/' ),
			'logout'            => home_url( '/' ),
			'by_role'           => array(),
		);

		if ( is_array( $v ) ) {
			$out['respect_requested'] = empty( $v['respect_requested'] ) ? 0 : 1;

			if ( isset( $v['fallback'] ) ) {
				$out['fallback'] = esc_url_raw( (string) $v['fallback'] );
			}
			if ( isset( $v['logout'] ) ) {
				$out['logout'] = esc_url_raw( (string) $v['logout'] );
			}
			if ( isset( $v['by_role'] ) && is_array( $v['by_role'] ) ) {
				$clean = array();
				foreach ( $v['by_role'] as $role_key => $url ) {
					$role_key        = sanitize_key( (string) $role_key );
					$clean[ $role_key ] = esc_url_raw( (string) $url );
				}
				$out['by_role'] = $clean;
			}
		}

		return $out;
	};

    // --- Emergency Lockout sanitizer (bundle) ---
    $sanitize_emergency_lockout = static function( $v ) {

        // Match feature defaults (Emergency Lockout defaults 60 mins) :contentReference[oaicite:2]{index=2}
        $defaults = array(
            'enabled'           => 0,
            'scope'             => 'login_admin', // login_admin | login | admin | site
            'response'          => '404',         // 404 | page
            'page_id'           => 0,
            'allow_list'        => '',
            'auto_disable_mins' => 60,            // IMPORTANT: default 60, not 0
            'enabled_at'        => 0,             // do not import from backup
            'noindex'           => 1,
            'log_blocked'       => 0,
			'log_interval_mins' => 10,
        );

        if ( ! is_array( $v ) ) {
            return $defaults;
        }

        $out = $defaults;

        $out['enabled'] = empty( $v['enabled'] ) ? 0 : 1;

        // Back-compat: allow either explicit scope OR legacy checkbox flags.
        $apply_site = (
            ! empty( $v['apply_site'] )
            || ! empty( $v['apply_whole_site'] )
            || ( isset( $v['scope'] ) && 'site' === sanitize_key( (string) $v['scope'] ) )
        );

        $scope = isset( $v['scope'] ) ? sanitize_key( (string) $v['scope'] ) : $defaults['scope'];
        $scope = in_array( $scope, array( 'login_admin', 'login', 'admin', 'site' ), true ) ? $scope : $defaults['scope'];
        $out['scope'] = $apply_site ? 'site' : $scope;

        $response = isset( $v['response'] ) ? sanitize_key( (string) $v['response'] ) : $defaults['response'];
        $out['response'] = in_array( $response, array( '404', 'page' ), true ) ? $response : $defaults['response'];

        $out['page_id'] = isset( $v['page_id'] ) ? (int) absint( $v['page_id'] ) : 0;

        // Only override minutes if the key exists in the JSON.
        // This is what fixes “minutes not restored” for older backups.
        if ( array_key_exists( 'auto_disable_mins', $v ) ) {
            $mins = absint( $v['auto_disable_mins'] );
            $out['auto_disable_mins'] = max( 0, min( 43200, (int) $mins ) ); // cap ~30 days
        }

        $out['noindex']     = empty( $v['noindex'] ) ? 0 : 1;
        $out['log_blocked'] = empty( $v['log_blocked'] ) ? 0 : 1;

        $ival = isset( $v['log_interval_mins'] ) ? absint( $v['log_interval_mins'] ) : $defaults['log_interval_mins'];
        $out['log_interval_mins'] = max( 1, min( 1440, (int) $ival ) ); // clamp 1..1440

        // Do NOT import enabled_at from file (prevents weird immediate auto-disable).
        $out['enabled_at'] = 0;

        // Allow list: normalize lines, keep only non-empty, (optional validate), cap size.
        $allow_raw = isset( $v['allow_list'] ) ? (string) $v['allow_list'] : '';
        $allow_raw = wp_strip_all_tags( $allow_raw );

        $lines = preg_split( '/\r\n|\r|\n/', $allow_raw );
        $clean = array();

        if ( is_array( $lines ) ) {
            foreach ( $lines as $line ) {
                $line = trim( (string) $line );
                if ( '' === $line ) {
                    continue;
                }
                if ( function_exists( 'authica_emlock_is_valid_pattern' ) ) {
                    if ( authica_emlock_is_valid_pattern( $line ) ) {
                        $clean[] = $line;
                    }
                } else {
                    $clean[] = $line;
                }
                if ( count( $clean ) >= 2000 ) {
                    break;
                }
            }
        }

        $clean              = array_values( array_unique( $clean ) );
        $out['allow_list']  = implode( "\n", $clean );

        // If response is not "page", do not keep a page_id.
        if ( 'page' !== $out['response'] ) {
            $out['page_id'] = 0;
        }

        // Safety: never import as enabled if allow list is empty (prevents accidental lockout).
        if ( 1 === (int) $out['enabled'] && '' === trim( $out['allow_list'] ) ) {
            $out['enabled'] = 0;
        }

        return $out;
    };

	// Whitelist of options that can be imported.
	$allowed = array(
		// Bot protection / Turnstile.
		'authica_bot_protection_enabled' => $sanitize_bool,
		'authica_turnstile_site_key'     => $sanitize_text,
		'authica_turnstile_secret_key'   => $sanitize_text,
		'authica_turnstile_theme'        => static function( $v ) {
			$t = sanitize_key( (string) $v );
			return in_array( $t, array( 'light', 'dark', 'auto' ), true ) ? $t : 'light';
		},
		'authica_turnstile_size'         => static function( $v ) {
			$n = absint( $v );
			return max( 20, min( 200, $n ) );
		},

		// Turnstile analytics.
		'authica_turnstile_analytics_enabled'    => $sanitize_bool,
		'authica_turnstile_analytics_api_token'  => $sanitize_text,
		'authica_turnstile_analytics_account_id' => $sanitize_text,
		'authica_turnstile_analytics_range_days' => static function( $v ) {
			$n = absint( $v );
			return max( 1, min( 29, $n ) );
		},

		'authica_turnstile_analytics_cache_minutes' => static function( $v ) {
			$n = absint( $v );
			return max( 1, min( 1440, $n ) );
		},

		// Email verification.
		'authica_email_verification_enabled'         => $sanitize_bool,
		'authica_email_verification_subject'         => $sanitize_text,
		'authica_email_verification_message'         => static fn( $v ) => wp_kses_post( (string) $v ),
		'authica_email_verification_expiry'          => static fn( $v ) => max( 1, min( 168, absint( $v ) ) ),
		'authica_email_verification_resend_enabled'  => $sanitize_bool,
		'authica_email_verification_resend_cooldown' => static fn( $v ) => max( 1, min( 1440, absint( $v ) ) ),

		// Hide / Rename Login.
		'authica_hide_login_enabled'  => $sanitize_bool,
		'authica_wp_login_block_mode' => static function( $v ) {
			$m = sanitize_key( (string) $v );
			return in_array( $m, array( '404', 'page' ), true ) ? $m : '404';
		},
		'authica_block_page_id'       => $sanitize_int,

		// Slugs (all variants + public).
		'authica_public_login_slug' => $sanitize_titleish,
		'authica_login_slug'        => $sanitize_titleish,
		'authica_hide_login_slug'   => $sanitize_titleish,
		'authica_custom_login_slug' => $sanitize_titleish,

		// Optional IP lists.
		'authica_hide_login_whitelist_ips' => static function( $v ) {
			if ( ! is_array( $v ) ) {
				return array();
			}
			return array_values( array_map( 'sanitize_text_field', $v ) );
		},
		'authica_hide_login_blacklist_ips' => static function( $v ) {
			if ( ! is_array( $v ) ) {
				return array();
			}
			return array_values( array_map( 'sanitize_text_field', $v ) );
		},

		// Redirects (new, bundled).
		'authica_redirect_rules' => $sanitize_redirect_rules,

		// Redirects (legacy, keep for backward-compat exports).
		'authica_redirect_respect_param' => static fn( $v ) => (int) ( (bool) $v ),
		'authica_redirect_fallback'      => static fn( $v ) => esc_url_raw( (string) $v ),
		'authica_redirect_logout'        => static fn( $v ) => esc_url_raw( (string) $v ),
		'authica_redirect_roles'         => static function( $v ) {
			if ( ! is_array( $v ) ) {
				return array();
			}
			$out = array();
			foreach ( $v as $role_key => $url ) {
				$out[ sanitize_key( (string) $role_key ) ] = esc_url_raw( (string) $url );
			}
			return $out;
		},

		// IP Restriction.
		'authica_ip_restriction_enabled' => $sanitize_bool,
		'authica_ip_default_policy'      => static function( $v ) {
			$value = is_string( $v ) ? strtolower( $v ) : 'allow';
			return in_array( $value, array( 'allow', 'deny' ), true ) ? $value : 'allow';
		},
		'authica_ip_apply_login'         => $sanitize_bool,
		'authica_ip_apply_admin'         => $sanitize_bool,
		'authica_ip_apply_xmlrpc'        => $sanitize_bool,
		'authica_ip_apply_rest'          => $sanitize_bool,
		'authica_ip_allow_list'          => $sanitize_ip_list,
		'authica_ip_allow_meta'          => $sanitize_ip_allow_meta,
		'authica_ip_deny_list'           => $sanitize_ip_list,
		'authica_ip_generic_message'     => static function( $v ) {
			$v = is_string( $v ) ? $v : '';
			return wp_strip_all_tags( $v );
		},
		'authica_ip_log_blocked'         => $sanitize_bool,

		// Brute Force Protection.
		'authica_brute_enabled'        => $sanitize_bool,
		'authica_brute_threshold'      => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 1 ) {
				$v = 1;
			}
			if ( $v > 100 ) {
				$v = 100;
			}
			return $v;
		},
		'authica_brute_window'         => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 1 ) {
				$v = 1;
			}
			if ( $v > 1440 ) {
				$v = 1440;
			}
			return $v;
		},
		'authica_brute_deny_meta'      => $sanitize_brute_deny_meta,
		'authica_brute_retention_days' => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 0 ) {
				$v = 0;
			}
			if ( $v > 365 ) {
				$v = 365;
			}
			return $v;
		},

        // Stealth 404
        'authica_stealth_404_enabled'   => $sanitize_bool,
        'authica_stealth_404_threshold' => static function( $v ) {
            $v = (int) absint( $v );
            if ( $v < 1 ) {
                $v = 1;
            }
            if ( $v > 100000 ) { // just a very high upper bound, mostly theoretical
                $v = 100000;
            }
            return $v;
        },
        'authica_stealth_404_duration'  => static function( $v ) {
            $v = (int) absint( $v );
            if ( $v < 1 ) {
                $v = 1;
            }
            if ( $v > 720 ) { // e.g. max 30 days in hours
                $v = 720;
            }
            return $v;
        },
		'authica_stealth_404_meta'      => $sanitize_stealth_404_meta,

		// 2FA (TOTP).
		'authica_2fa_enabled'          => $sanitize_bool,
		'authica_2fa_enforcement'      => static function( $v ) {
			$m = sanitize_key( (string) $v );
			return in_array( $m, array( 'optional', 'required' ), true ) ? $m : 'optional';
		},
		'authica_2fa_scope'            => static function( $v ) {
			$m = sanitize_key( (string) $v );
			return in_array( $m, array( 'admins', 'editor_plus', 'all' ), true ) ? $m : 'admins';
		},
		'authica_2fa_grace_days'       => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 0 ) {
				$v = 0;
			}
			if ( $v > 30 ) {
				$v = 30;
			}
			return $v;
		},
		'authica_2fa_remember_enabled' => $sanitize_bool,
		'authica_2fa_remember_days'    => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 0 ) {
				$v = 0;
			}
			if ( $v > 365 ) {
				$v = 365;
			}
			return $v;
		},

		// Logging & Alerts.
		'authica_logging_enabled'           => $sanitize_bool,
		'authica_logging_ip_blocks'         => $sanitize_bool,
		'authica_logging_login_success'     => $sanitize_bool,
		'authica_logging_login_failed'      => $sanitize_bool,
		'authica_logging_retention_days'    => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 1 ) {
				$v = 1;
			}
			if ( $v > 365 ) {
				$v = 365;
			}
			return $v;
		},
		'authica_logging_max_rows'          => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 100 ) {
				$v = 100;
			}
			if ( $v > 50000 ) {
				$v = 50000;
			}
			return $v;
		},
		'authica_alerts_enabled'            => $sanitize_bool,
		'authica_alerts_email'              => static function( $v ) {
			$v = sanitize_email( (string) $v );
			return is_email( $v ) ? $v : '';
		},
		'authica_alerts_ip_block_threshold' => static function( $v ) {
			$v = (int) absint( $v );
			if ( $v < 3 ) {
				$v = 3;
			}
			if ( $v > 1000 ) {
				$v = 1000;
			}
			return $v;
		},

        // Emergency Lockout (Pro).
        'authica_emergency_lockout' => $sanitize_emergency_lockout,

	);

	$options_in = ! empty( $data['options'] ) && is_array( $data['options'] ) ? $data['options'] : array();
	$mods_in    = ! empty( $data['mods'] ) && is_array( $data['mods'] ) ? $data['mods'] : array();

	// 1) Apply options.
	foreach ( $options_in as $key => $val ) {
		$key = (string) $key;
		if ( isset( $allowed[ $key ] ) ) {
			update_option( $key, call_user_func( $allowed[ $key ], $val ) );
		}
	}

	// --- Redirect rules back-compat merge (compose bundled rules if only legacy keys were provided) ---
	if (
		empty( $options_in['authica_redirect_rules'] )
		&& (
			isset( $options_in['authica_redirect_respect_param'] )
			|| isset( $options_in['authica_redirect_fallback'] )
			|| isset( $options_in['authica_redirect_logout'] )
			|| isset( $options_in['authica_redirect_roles'] )
		)
	) {
		$legacy = array(
			'respect_requested' => (int) ( (bool) ( $options_in['authica_redirect_respect_param'] ?? get_option( 'authica_redirect_respect_param', 1 ) ) ),
			'fallback'          => (string) ( $options_in['authica_redirect_fallback'] ?? get_option( 'authica_redirect_fallback', home_url( '/' ) ) ),
			'logout'            => (string) ( $options_in['authica_redirect_logout'] ?? get_option( 'authica_redirect_logout', home_url( '/' ) ) ),
			'by_role'           => (array) ( $options_in['authica_redirect_roles'] ?? get_option( 'authica_redirect_roles', array() ) ),
		);

		update_option( 'authica_redirect_rules', $sanitize_redirect_rules( $legacy ) );
	}

	// 2) Apply Customizer mods.
	if ( ! empty( $mods_in ) ) {
		foreach ( $mods_in as $key => $val ) {
			$key = (string) $key;
			if ( 0 === strpos( $key, 'authica_' ) ) {
				set_theme_mod( $key, is_string( $val ) ? sanitize_text_field( $val ) : $val );
			}
		}
	}

	// 3) Canonicalize slug – set BOTH canonical and public keys.
	$incoming_slug = '';

	// Prefer provided options (public first).
	foreach ( array(
		'authica_public_login_slug',
		'authica_login_slug',
		'authica_hide_login_slug',
		'authica_custom_login_slug',
	) as $k ) {
		if ( isset( $options_in[ $k ] ) && is_string( $options_in[ $k ] ) && '' !== $options_in[ $k ] ) {
			$incoming_slug = sanitize_title( (string) $options_in[ $k ] );
			break;
		}
	}

	// Fallback: any *login*slug* option in options.
	if ( '' === $incoming_slug && ! empty( $options_in ) ) {
		foreach ( $options_in as $k => $v ) {
			if (
				is_string( $k )
				&& false !== stripos( $k, 'login' )
				&& false !== stripos( $k, 'slug' )
				&& is_string( $v )
				&& '' !== $v
			) {
				$incoming_slug = sanitize_title( (string) $v );
				break;
			}
		}
	}

	// Fallback: mods.
	if ( '' === $incoming_slug && ! empty( $mods_in ) ) {
		foreach ( $mods_in as $k => $v ) {
			if (
				is_string( $k )
				&& false !== stripos( $k, 'login' )
				&& false !== stripos( $k, 'slug' )
				&& is_string( $v )
				&& '' !== $v
			) {
				$incoming_slug = sanitize_title( (string) $v );
				break;
			}
		}
	}

	// Write both keys if incoming present and changed.
	if ( '' !== $incoming_slug ) {
		$current_pub = (string) get_option( 'authica_public_login_slug', '' );
		$current_can = (string) get_option( 'authica_login_slug', '' );
		if ( $incoming_slug !== $current_pub ) {
			update_option( 'authica_public_login_slug', $incoming_slug );
		}
		if ( $incoming_slug !== $current_can ) {
			update_option( 'authica_login_slug', $incoming_slug );
		}
	}

	// 4) Recompute and flush rewrites if needed.
	$new_slug = ( static function () {
		foreach ( array(
			'authica_public_login_slug',
			'authica_login_slug',
			'authica_hide_login_slug',
			'authica_custom_login_slug',
		) as $k ) {
			$slug = (string) get_option( $k, '' );
			if ( '' !== $slug ) {
				return $slug;
			}
		}
		return '';
	} )();
	$new_mode = (string) get_option( 'authica_wp_login_block_mode', '404' );

	if ( $prev_slug !== $new_slug || $prev_mode !== $new_mode ) {
		if ( function_exists( 'authica_register_rewrites' ) ) {
			authica_register_rewrites();
		} else {
			do_action( 'authica_register_rewrites' );
		}
		flush_rewrite_rules();
	}

	$send( 'import_ok' );
} );


// Delete all
add_action( 'admin_post_authica_delete_all', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Unauthorized', 'authica' ) );
    }
    check_admin_referer( 'authica_delete_all' );

    global $wpdb;

    // Helper: build a clean return URL and send a signed message
    $base = wp_get_referer();
    if ( ! $base ) {
        $base = admin_url( 'admin.php?page=authica' );
    }
    $base = remove_query_arg( array( 'authica_msg', 'authica_msg_nonce' ), $base );

    $send = function ( $msg ) use ( $base ) {
        $nonce = wp_create_nonce( 'authica_admin_msg' );
        wp_safe_redirect( add_query_arg(
            array(
                'authica_msg'       => $msg,
                'authica_msg_nonce' => $nonce,
            ),
            $base
        ) );
        exit;
    };

    // Delete all Authica options
    $like = $wpdb->esc_like( 'authica_' ) . '%';
	$opt_names = authica_get_option_names_by_prefix( 'authica_' );

    foreach ( $opt_names as $n ) {
        delete_option( $n );
    }

    // Remove all Authica Customizer mods
    $mods_raw = get_theme_mods();
    if ( is_array( $mods_raw ) ) {
        foreach ( $mods_raw as $k => $v ) {
            if ( 0 === strpos( (string) $k, 'authica_' ) ) {
                remove_theme_mod( $k );
            }
        }
    }

    // Clear transients
    delete_transient( 'authica_turnstile_fail_open_active' );

    // Fresh preview page
    $default_title   = 'Authica Login Preview';
    $default_content = '[authica_login_preview]';

    $page = get_page_by_path( 'authica' );
    if ( $page instanceof WP_Post ) {
        $preview_id = (int) $page->ID;

        wp_update_post(
            array(
                'ID'             => $preview_id,
                'post_title'     => $default_title,
                'post_status'    => 'publish',
                'post_content'   => $default_content,
                'post_excerpt'   => '',
                'post_parent'    => 0,
                'menu_order'     => 0,
                'comment_status' => 'closed',
                'ping_status'    => 'closed',
            )
        );

        // Clean template/thumbnail/Authica meta
        delete_post_meta( $preview_id, '_wp_page_template' );
        delete_post_thumbnail( $preview_id );

        $keys = get_post_custom_keys( $preview_id ) ?: array();

        foreach ( $keys as $key ) {
            if ( 0 === strpos( (string) $key, 'authica_' ) ) {
                delete_post_meta( $preview_id, $key ); // clears caches properly
            }
        }
    } else {
        $preview_id = wp_insert_post(
            array(
                'post_title'     => $default_title,
                'post_name'      => 'authica',
                'post_status'    => 'publish',
                'post_type'      => 'page',
                'post_content'   => $default_content,
                'comment_status' => 'closed',
                'ping_status'    => 'closed',
            )
        );

        if ( is_wp_error( $preview_id ) ) {
            $send( 'deleted_but_no_preview' );
        }
    }

    // Save the preview page option and set the desired template
    update_option( 'authica_preview_page_id', (int) $preview_id );
    update_post_meta( $preview_id, '_wp_page_template', 'templates/login-form.php' );

    // Restore Authica branding (only if empty)
    $default_bg   = AUTHICA_URL . 'assets/images/authicabkg.jpg';
    $default_logo = AUTHICA_URL . 'assets/images/authicavertical.png';
    $default_icon = AUTHICA_URL . 'assets/images/authicashield.png';

    if ( empty( get_theme_mod( 'authica_bg_image' ) ) ) {
        set_theme_mod( 'authica_bg_image', $default_bg );
    }
    if ( empty( get_theme_mod( 'authica_logo_image' ) ) ) {
        set_theme_mod( 'authica_logo_image', $default_logo );
    }
    if ( empty( get_theme_mod( 'authica_site_icon' ) ) ) {
        set_theme_mod( 'authica_site_icon', $default_icon );
    }

    // 7) Redirect back with signed notice
    $send( 'deleted' );
} );

// Get option names by prefix (cached; prepared; read-only).
function authica_get_option_names_by_prefix( $prefix ) {
	global $wpdb;

	$like      = $wpdb->esc_like( $prefix ) . '%';
	$cache_key = 'authica_opt_names_' . md5( $prefix );

	$names = wp_cache_get( $cache_key, 'authica' );
	if ( false === $names ) {
		/* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- No core API to enumerate options by prefix; safe, prepared, read-only */
		$names = (array) $wpdb->get_col(
			$wpdb->prepare(
				"SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
				$like
			)
		);
		wp_cache_set( $cache_key, $names, 'authica', 5 * MINUTE_IN_SECONDS );
	}

	return $names;
}
