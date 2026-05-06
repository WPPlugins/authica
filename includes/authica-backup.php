<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_dev_library = dirname( __FILE__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

/**
 * Authica – Backup & Restore
 * - Export/Import Authica settings (options + theme mods)
 * - Delete all Authica settings
 * - Exports ALL options starting with authica_ (future-proof)
 */

// -----------------------------------------------------------------------------
// Add submenu (hidden in left nav)
// -----------------------------------------------------------------------------
add_action(
	'admin_menu',
	function () {

		add_submenu_page(
			'authica',
			__( 'Backup & Restore', 'authica' ),
			__( 'Backup & Restore', 'authica' ),
			'manage_options',
			'authica-backup',
			'authica_backup_page'
		);
	},
	20
);

// Hide the submenu link from the left menu UI (WITHOUT unregistering it).
add_action(
	'admin_head',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		echo '<style>
			#adminmenu a[href="admin.php?page=authica-backup"] { display:none !important; }
		</style>';
	}
);

add_action( 'admin_enqueue_scripts', 'authica_backup_admin_enqueue' );

/**
 * Enqueue page-local assets for Backup & Restore.
 *
 * @param string $hook Current admin hook.
 * @return void
 */
function authica_backup_admin_enqueue( $hook ) {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-backup' ) ) {
		return;
	}

	$style_rel   = 'assets/css/authica-backup.css';
	$style_path  = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url   = plugin_dir_url( AUTHICA_FILE ) . $style_rel;
	$script_rel  = 'assets/js/authica-backup.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-backup', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-backup', $script_url, array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );
	}
}

/**
 * Return the verified backup page notice key.
 *
 * @return string
 */
function authica_backup_get_notice_key() {
	if (
		! is_admin()
		|| ! current_user_can( 'manage_options' )
		|| ! isset( $_GET['authica_msg'], $_GET['authica_msg_nonce'] )
	) {
		return '';
	}

	$nonce = sanitize_text_field( wp_unslash( $_GET['authica_msg_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'authica_admin_msg' ) ) {
		return '';
	}

	return sanitize_key( wp_unslash( $_GET['authica_msg'] ) );
}

// -----------------------------------------------------------------------------
// Page render
// -----------------------------------------------------------------------------
function authica_backup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice_key       = authica_backup_get_notice_key();
	$messages         = array(
		'export_ok'              => array( 'text' => __( 'Backup generated.', 'authica' ), 'class' => 'notice-success' ),
		'import_ok'              => array( 'text' => __( 'Settings restored.', 'authica' ), 'class' => 'notice-success' ),
		'deleted'                => array( 'text' => __( 'All Authica settings deleted.', 'authica' ), 'class' => 'notice-success' ),
		'bad_json'               => array( 'text' => __( 'Invalid JSON file.', 'authica' ), 'class' => 'notice-error' ),
		'no_file'                => array( 'text' => __( 'No file uploaded.', 'authica' ), 'class' => 'notice-error' ),
		'deleted_but_no_preview' => array( 'text' => __( 'Settings deleted, but preview page could not be created.', 'authica' ), 'class' => 'notice-warning' ),
	);
	$notice_message   = isset( $messages[ $notice_key ] ) ? $messages[ $notice_key ] : null;
	$restore_default  = 'import_ok' === $notice_key ? __( 'Restored', 'authica' ) : ( 'no_file' === $notice_key ? __( 'Select file', 'authica' ) : __( 'Restore', 'authica' ) );
	$delete_default   = 'deleted' === $notice_key ? __( 'Deleted', 'authica' ) : __( 'Delete All Settings', 'authica' );
	$download_default = __( 'Download Backup', 'authica' );
	$browse_default   = __( 'Browse...', 'authica' );
	?>
	<div class="wrap authica-saas-admin authica-ui-scope authica-saas-page--backup authica-dashboard-preload">
		<div class="authica-backup-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Backup & Restore', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-backup-pagehead__subtitle"><?php esc_html_e( 'Export a portable JSON snapshot of your Authica configuration, restore it later, or reset everything back to defaults. Use backups before major changes, migrations, or testing new settings.', 'authica' ); ?></p>
			</div>
			<div class="authica-backup-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-backup-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( 'https://authica.net/backup-restore/' ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-backup-back-button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

		<?php if ( $notice_message && ! in_array( $notice_key, array( 'import_ok', 'deleted' ), true ) ) : ?>
			<div class="notice <?php echo esc_attr( $notice_message['class'] ); ?> is-dismissible authica-backup-notice">
				<p><?php echo esc_html( $notice_message['text'] ); ?></p>
			</div>
		<?php endif; ?>

		<div class="authica-backup-grid authica-ui-elements-button-scope">
			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-backup-card', 'authica-backup-card--stacked' ) ) ); ?>">
				<div class="authica-ui-card__body">
					<div class="authica-backup-section authica-backup-section--backup">
						<div class="authica-backup-card__head">
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Backup', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-backup-card__intro' ) ) ); ?>"><?php esc_html_e( 'Download a JSON export of all Authica options and Customizer values that begin with authica_.', 'authica' ); ?></p>
						</div>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="authica-backup-form authica-backup-form--backup">
							<?php wp_nonce_field( 'authica_export' ); ?>
							<input type="hidden" name="action" value="authica_export">
							<div class="authica-backup-actions">
								<button type="submit" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-46', array( 'authica-backup-button', 'authica-backup-button--download' ) ) ); ?>" data-label-default="<?php echo esc_attr( $download_default ); ?>" data-label-busy="<?php echo esc_attr__( 'Preparing...', 'authica' ); ?>">
									<span class="authica-ui-btn__label"><?php echo esc_html( $download_default ); ?></span>
								</button>
							</div>
						</form>
					</div>

					<div class="authica-backup-section authica-backup-section--restore">
						<div class="authica-backup-card__head">
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Restore', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-backup-card__intro' ) ) ); ?>"><?php esc_html_e( 'Upload a JSON backup previously exported from Authica. This will overwrite your current Authica settings.', 'authica' ); ?></p>
						</div>
						<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="authica-backup-form authica-backup-form--restore" data-authica-backup-form="restore">
							<?php wp_nonce_field( 'authica_import' ); ?>
							<input type="hidden" name="action" value="authica_import">
							<input type="file" id="authica-backup-file" class="authica-backup-file-input" name="authica_file" accept="application/json">

							<div class="authica-backup-restore-row">
								<label for="authica-backup-file" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-46', array( 'authica-backup-button', 'authica-backup-button--browse' ) ) ); ?>">
									<span class="authica-ui-btn__label"><?php echo esc_html( $browse_default ); ?></span>
								</label>

								<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-backup-file-display' ) ) ); ?>" data-authica-empty-label="<?php echo esc_attr__( 'No file selected.', 'authica' ); ?>" aria-live="polite"><?php esc_html_e( 'No file selected.', 'authica' ); ?></span>

								<button type="submit" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-46', array( 'authica-backup-button', 'authica-backup-button--restore' ) ) ); ?>" data-authica-backup-submit="restore" data-label-default="<?php echo esc_attr( $restore_default ); ?>" data-label-busy="<?php echo esc_attr__( 'Restoring...', 'authica' ); ?>" data-label-success="<?php echo esc_attr__( 'Restored', 'authica' ); ?>" data-label-missing="<?php echo esc_attr__( 'Select file first', 'authica' ); ?>" data-label-reset="<?php echo esc_attr__( 'Restore', 'authica' ); ?>">
									<span class="authica-ui-btn__label"><?php echo esc_html( $restore_default ); ?></span>
								</button>
							</div>
						</form>
					</div>

					<div class="authica-backup-section authica-backup-section--danger">
						<div class="authica-backup-card__head">
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Delete All Settings', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-backup-card__intro' ) ) ); ?>">
								<?php
								/* translators: %1$s: code sample showing the Authica option prefix. */
								echo wp_kses_post( sprintf( __( 'This permanently removes every option and Customizer value that starts with %1$s. This cannot be undone.', 'authica' ), '<code>authica_</code>' ) );
								?>
							</p>
						</div>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="authica-backup-form authica-backup-form--delete" data-authica-backup-form="delete">
							<?php wp_nonce_field( 'authica_delete_all' ); ?>
							<input type="hidden" name="action" value="authica_delete_all">
							<div class="authica-backup-actions">
								<button type="submit" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-46', array( 'authica-backup-button', 'authica-backup-button--danger' ) ) ); ?>" data-authica-backup-submit="delete" data-label-default="<?php echo esc_attr( $delete_default ); ?>" data-label-busy="<?php echo esc_attr__( 'Deleting...', 'authica' ); ?>" data-label-success="<?php echo esc_attr__( 'Deleted', 'authica' ); ?>" data-label-confirm="<?php echo esc_attr__( 'Click to confirm', 'authica' ); ?>" data-label-reset="<?php echo esc_attr__( 'Delete All Settings', 'authica' ); ?>">
									<span class="authica-ui-btn__label"><?php echo esc_html( $delete_default ); ?></span>
								</button>
							</div>
						</form>
					</div>
				</div>
			</section>
		</div>
	</div>
	<?php
}

// -----------------------------------------------------------------------------
// Handlers
// -----------------------------------------------------------------------------

// Export (ADMIN)
add_action(
	'admin_post_authica_export',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'authica' ) );
		}
		check_admin_referer( 'authica_export' );

		// Base option keys to export (still useful as a safety net).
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

			// Stealth 404.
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
			'authica_alerts_login_failed_threshold',
			'authica_alerts_username_attack_threshold',
			'authica_alerts_geo_block_threshold',
			'authica_alerts_brute_lockout_threshold',
			'authica_alerts_new_admin_country',
			'authica_digest_enabled',
			'authica_digest_frequency',
			'authica_digest_email',
			'authica_dashboard_security_reports_widget',
			'authica_dashboard_activity_widget',
			'authica_dashboard_widget_order',

			// Emergency Lockout (Pro).
			'authica_emergency_lockout',

			// Social Login (Pro) (explicit).
			'authica_social_login_enabled',
			'authica_social_login_allow_create',
			'authica_social_login_providers',
		);

		// Export ALL authica_ options if the helper exists (future-proof).
		if ( function_exists( 'authica_get_option_names_by_prefix' ) ) {
			$option_keys = array_merge( $option_keys, authica_get_option_names_by_prefix( 'authica_' ) );
		}

		$option_keys = array_values( array_unique( array_filter( $option_keys ) ) );

		// Capture option values (skip truly missing keys).
		$sentinel = '__AUTHICA_BACKUP_MISSING__';
		$options  = array();

		foreach ( $option_keys as $k ) {
			$k = is_string( $k ) ? $k : '';
			if ( '' === $k ) {
				continue;
			}

			$val = get_option( $k, $sentinel );
			if ( $sentinel === $val ) {
				continue;
			}

			$options[ $k ] = $val;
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
			// Keep legacy top-level keys (back-compat).
			'authica_version' => defined( 'AUTHICA_VERSION' ) ? AUTHICA_VERSION : '',
			'generated_at'    => gmdate( 'c' ),
			'options'         => $options,
			'mods'            => $mods,

			// Add richer metadata (ignored by older importers).
			'meta'            => array(
				'plugin'      => 'Authica',
				'plugin_ver'  => defined( 'AUTHICA_VERSION' ) ? (string) AUTHICA_VERSION : '',
				'exported_at' => gmdate( 'c' ),
				'site_url'    => (string) home_url( '/' ),
			),
		);

		$json = wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );

		if ( ! $json ) {
			wp_die( esc_html__( 'Failed to encode export JSON.', 'authica' ) );
		}

		$filename = 'authica-settings-' . gmdate( 'Y-m-d-His' ) . '.json';

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'X-Content-Type-Options: nosniff' );

		echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}
);

// Import (ADMIN)
add_action(
	'admin_post_authica_import',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'authica' ) );
		}
		check_admin_referer( 'authica_import' );

		$base = wp_get_referer() ?: admin_url( 'admin.php?page=authica-backup' );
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

		$options_in = ( ! empty( $data['options'] ) && is_array( $data['options'] ) ) ? $data['options'] : array();

		// Back-compat: accept "mods" (old) or "theme_mods" (newer exports).
		if ( ! empty( $data['mods'] ) && is_array( $data['mods'] ) ) {
			$mods_in = $data['mods'];
		} elseif ( ! empty( $data['theme_mods'] ) && is_array( $data['theme_mods'] ) ) {
			$mods_in = $data['theme_mods'];
		} else {
			$mods_in = array();
		}

		// Helpers.
		$sanitize_bool     = static fn( $v ) => (int) ( (bool) $v );
		$sanitize_text     = static fn( $v ) => sanitize_text_field( (string) $v );
		$sanitize_titleish = static fn( $v ) => sanitize_title( (string) $v );
		$sanitize_int      = static fn( $v ) => (int) absint( $v );

		$sanitize_ip_list = static function( $v ) {
			if ( ! is_string( $v ) ) {
				return '';
			}

			$v     = wp_kses_post( $v );
			$lines = preg_split( '/\r\n|\r|\n/', $v );

			$clean = array();
			foreach ( (array) $lines as $line ) {
				$line = trim( (string) $line );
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
				$row = is_array( $row ) ? $row : array();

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
				$row = is_array( $row ) ? $row : array();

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

				$row = is_array( $row ) ? $row : array();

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

		// Redirect rules sanitizer (bundle).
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
						$role_key          = sanitize_key( (string) $role_key );
						$clean[ $role_key ] = esc_url_raw( (string) $url );
					}
					$out['by_role'] = $clean;
				}
			}

			return $out;
		};

		// Emergency Lockout sanitizer (bundle).
		$sanitize_emergency_lockout = static function( $v ) {

			$defaults = array(
				'enabled'           => 0,
				'scope'             => 'login_admin', // login_admin | login | admin | site
				'response'          => '404',         // 404 | page
				'page_id'           => 0,
				'allow_list'        => '',
				'auto_disable_mins' => 60,
				'enabled_at'        => 0,
				'noindex'           => 1,
				'log_blocked'       => 0,
				'log_interval_mins' => 10,
			);

			if ( ! is_array( $v ) ) {
				return $defaults;
			}

			$out = $defaults;

			$out['enabled'] = empty( $v['enabled'] ) ? 0 : 1;

			$apply_site = (
				! empty( $v['apply_site'] )
				|| ! empty( $v['apply_whole_site'] )
				|| ( isset( $v['scope'] ) && 'site' === sanitize_key( (string) $v['scope'] ) )
			);

			$scope = isset( $v['scope'] ) ? sanitize_key( (string) $v['scope'] ) : $defaults['scope'];
			$scope = in_array( $scope, array( 'login_admin', 'login', 'admin', 'site' ), true ) ? $scope : $defaults['scope'];
			$out['scope'] = $apply_site ? 'site' : $scope;

			$response        = isset( $v['response'] ) ? sanitize_key( (string) $v['response'] ) : $defaults['response'];
			$out['response'] = in_array( $response, array( '404', 'page' ), true ) ? $response : $defaults['response'];

			$out['page_id'] = isset( $v['page_id'] ) ? (int) absint( $v['page_id'] ) : 0;

			if ( array_key_exists( 'auto_disable_mins', $v ) ) {
				$mins                     = absint( $v['auto_disable_mins'] );
				$out['auto_disable_mins'] = max( 0, min( 43200, (int) $mins ) );
			}

			$out['noindex']     = empty( $v['noindex'] ) ? 0 : 1;
			$out['log_blocked'] = empty( $v['log_blocked'] ) ? 0 : 1;

			$ival                    = isset( $v['log_interval_mins'] ) ? absint( $v['log_interval_mins'] ) : $defaults['log_interval_mins'];
			$out['log_interval_mins'] = max( 1, min( 1440, (int) $ival ) );

			$out['enabled_at'] = 0;

			$allow_raw = isset( $v['allow_list'] ) ? (string) $v['allow_list'] : '';
			$allow_raw = wp_strip_all_tags( $allow_raw );

			$lines = preg_split( '/\r\n|\r|\n/', $allow_raw );
			$clean = array();

			foreach ( (array) $lines as $line ) {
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

			$clean             = array_values( array_unique( $clean ) );
			$out['allow_list'] = implode( "\n", $clean );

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

			// Slugs.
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

			// Redirects (new bundled).
			'authica_redirect_rules' => $sanitize_redirect_rules,

			// Redirects (legacy).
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

			// Brute Force.
			'authica_brute_enabled'        => $sanitize_bool,
			'authica_brute_threshold'      => static function( $v ) {
				$v = (int) absint( $v );
				return max( 1, min( 100, $v ) );
			},
			'authica_brute_window'         => static function( $v ) {
				$v = (int) absint( $v );
				return max( 1, min( 1440, $v ) );
			},
			'authica_brute_deny_meta'      => $sanitize_brute_deny_meta,
			'authica_brute_retention_days' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 0, min( 365, $v ) );
			},

			// Stealth 404.
			'authica_stealth_404_enabled'   => $sanitize_bool,
			'authica_stealth_404_threshold' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 1, min( 100000, $v ) );
			},
			'authica_stealth_404_duration'  => static function( $v ) {
				$v = (int) absint( $v );
				return max( 1, min( 720, $v ) );
			},
			'authica_stealth_404_meta'      => $sanitize_stealth_404_meta,

            /* XML-RPC Hardening (Brute Force > Hardening tab) */
            'authica_xmlrpc_hardening_disable_all'             => $sanitize_bool,
            'authica_xmlrpc_hardening_disable_auth_methods'    => $sanitize_bool,
            'authica_xmlrpc_hardening_disable_pingbacks'       => $sanitize_bool,
            'authica_xmlrpc_hardening_remove_pingback_header'  => $sanitize_bool,
            'authica_xmlrpc_hardening_remove_rsd_link'         => $sanitize_bool,

			// 2FA.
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
				return max( 0, min( 30, $v ) );
			},
			'authica_2fa_remember_enabled' => $sanitize_bool,
			'authica_2fa_remember_days'    => static function( $v ) {
				$v = (int) absint( $v );
				return max( 0, min( 365, $v ) );
			},

			// Logging & Alerts.
			'authica_logging_enabled'        => $sanitize_bool,
			'authica_logging_ip_blocks'      => $sanitize_bool,
			'authica_logging_login_success'  => $sanitize_bool,
			'authica_logging_login_failed'   => $sanitize_bool,
			'authica_logging_retention_days' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 1, min( 365, $v ) );
			},
			'authica_logging_max_rows'       => static function( $v ) {
				$v = (int) absint( $v );
				return max( 100, min( 50000, $v ) );
			},
			'authica_alerts_enabled'         => $sanitize_bool,
			'authica_alerts_email'           => static function( $v ) {
				$v = sanitize_email( (string) $v );
				return is_email( $v ) ? $v : '';
			},
			'authica_alerts_ip_block_threshold' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 3, min( 1000, $v ) );
			},
			'authica_alerts_login_failed_threshold' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 2, min( 1000, $v ) );
			},
			'authica_alerts_username_attack_threshold' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 2, min( 1000, $v ) );
			},
			'authica_alerts_geo_block_threshold' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 2, min( 1000, $v ) );
			},
			'authica_alerts_brute_lockout_threshold' => static function( $v ) {
				$v = (int) absint( $v );
				return max( 2, min( 1000, $v ) );
			},
			'authica_alerts_new_admin_country' => $sanitize_bool,
			'authica_digest_enabled' => $sanitize_bool,
			'authica_digest_frequency' => static function( $v ) {
				$v = sanitize_key( (string) $v );
				return in_array( $v, array( 'daily', 'weekly' ), true ) ? $v : 'daily';
			},
			'authica_digest_email' => static function( $v ) {
				$v = sanitize_email( (string) $v );
				return is_email( $v ) ? $v : '';
			},
			'authica_dashboard_security_reports_widget' => $sanitize_bool,
			'authica_dashboard_activity_widget' => $sanitize_bool,
			'authica_dashboard_widget_order' => static function( $v ) {
				$raw = trim( (string) $v );
				if ( '' === $raw ) {
					return 'reports,turnstile,activity';
				}

				$legacy = sanitize_key( $raw );
				if ( 'turnstile_first' === $legacy ) {
					return 'turnstile,reports,activity';
				}
				if ( 'reports_first' === $legacy ) {
					return 'reports,turnstile,activity';
				}

				$allowed = array( 'reports', 'turnstile', 'activity' );
				$order   = array();
				foreach ( explode( ',', strtolower( $raw ) ) as $widget ) {
					$widget = sanitize_key( (string) $widget );
					if ( in_array( $widget, $allowed, true ) && ! in_array( $widget, $order, true ) ) {
						$order[] = $widget;
					}
				}
				foreach ( $allowed as $widget ) {
					if ( ! in_array( $widget, $order, true ) ) {
						$order[] = $widget;
					}
				}

				return implode( ',', $order );
			},

			// Emergency Lockout.
			'authica_emergency_lockout' => $sanitize_emergency_lockout,
		);

		// ---------------------------
		// Username Protection dynamic allow + sanitize (OPTIONS)
		// ---------------------------
		$sanitize_deep_text = null;
		$sanitize_deep_text = static function( $v ) use ( &$sanitize_deep_text ) {
			if ( is_array( $v ) ) {
				$out = array();
				foreach ( $v as $k => $vv ) {
					$kk        = is_string( $k ) ? sanitize_text_field( $k ) : $k;
					$out[ $kk ] = $sanitize_deep_text( $vv );
				}
				return $out;
			}

			if ( is_bool( $v ) ) {
				return (int) $v;
			}

			if ( is_int( $v ) || is_float( $v ) ) {
				return (int) $v;
			}

			if ( null === $v ) {
				return '';
			}

			return sanitize_text_field( (string) $v );
		};

		$sanitize_username_list = static function( $v ) {
			if ( ! is_string( $v ) ) {
				return '';
			}

			$lines = preg_split( '/\r\n|\r|\n/', $v );
			$clean = array();

			foreach ( (array) $lines as $line ) {
				$line = trim( wp_strip_all_tags( (string) $line ) );
				if ( '' === $line ) {
					continue;
				}

				$u = sanitize_user( $line, true );
				if ( '' === $u ) {
					continue;
				}

				$clean[] = $u;

				if ( count( $clean ) >= 5000 ) {
					break;
				}
			}

			$clean = array_values( array_unique( $clean ) );
			return implode( "\n", $clean );
		};

		foreach ( $options_in as $dyn_key => $_dyn_val ) {
			$dyn_key = (string) $dyn_key;

			$is_username_protection = (
				0 === strpos( $dyn_key, 'authica_username_protection_' )
				|| 0 === strpos( $dyn_key, 'authica_user_protection_' )
			);

			if ( ! $is_username_protection ) {
				continue;
			}

			// Respect explicit rules if already defined.
			if ( isset( $allowed[ $dyn_key ] ) ) {
				continue;
			}

			$allowed[ $dyn_key ] = static function( $v ) use ( $dyn_key, $sanitize_bool, $sanitize_text, $sanitize_username_list, $sanitize_deep_text ) {

				// Lists of usernames.
				if ( preg_match( '/(_list|_usernames)$/', $dyn_key ) ) {
					return $sanitize_username_list( $v );
				}

				// Common boolean toggles.
				if ( preg_match( '/(_enabled|_active|_on)$/', $dyn_key ) ) {
					return $sanitize_bool( $v );
				}

				// Common numeric controls.
				if ( preg_match( '/(_threshold|_window|_duration|_hours|_mins|_minutes|_days|_limit|max_attempts)$/', $dyn_key ) ) {
					$n = (int) absint( $v );
					return max( 0, min( 100000, $n ) );
				}

				// Arrays/meta blobs.
				if ( is_array( $v ) ) {
					return $sanitize_deep_text( $v );
				}

				// Fallback: plain text.
				return $sanitize_text( $v );
			};
		}

		// ---------------------------
		// Geo Access Control dynamic allow + sanitize (OPTIONS)
		// ---------------------------
		$sanitize_country_codes = static function( $v ) {
			$max = 300;

			// Accept array OR string and normalize to a flat string for parsing.
			if ( is_array( $v ) ) {
				$s = implode( ' ', array_map( 'strval', $v ) );
			} else {
				$s = is_string( $v ) ? $v : '';
			}

			$parts = preg_split( '/[\s,;]+/', $s, -1, PREG_SPLIT_NO_EMPTY );

			$out = array();
			foreach ( (array) $parts as $p ) {
				$code = strtoupper( trim( (string) $p ) );
				if ( preg_match( '/^[A-Z]{2}$/', $code ) ) {
					$out[] = $code;
				}
				if ( count( $out ) >= $max ) {
					break;
				}
			}

			$out = array_values( array_unique( $out ) );

			// Store in the same style your UI suggests: "US, CA, GB"
			return implode( ', ', $out );
		};

		foreach ( $options_in as $dyn_key => $_dyn_val ) {
			$dyn_key = (string) $dyn_key;

			$is_geo = (
				0 === strpos( $dyn_key, 'authica_geo_' )
				|| 0 === strpos( $dyn_key, 'authica_gac_' )
				|| 0 === strpos( $dyn_key, 'authica_geo_access_' )
				|| 0 === strpos( $dyn_key, 'authica_geo_access_control_' )
			);

			if ( ! $is_geo ) {
				continue;
			}

			// Respect explicit rules if already defined.
			if ( isset( $allowed[ $dyn_key ] ) ) {
				continue;
			}

			$allowed[ $dyn_key ] = static function( $v ) use ( $dyn_key, $sanitize_bool, $sanitize_text, $sanitize_deep_text, $sanitize_country_codes ) {

				// Common boolean toggles.
				if ( preg_match( '/(_enabled|_active|_on)$/', $dyn_key ) ) {
					return $sanitize_bool( $v );
				}

				// Country lists: be permissive (covers "country_codes", "countries", "country_list", etc.)
				if ( preg_match( '/country|countries/i', $dyn_key ) ) {
					return $sanitize_country_codes( $v );
				}

				// Common numeric controls.
				if ( preg_match( '/(_threshold|_window|_duration|_hours|_mins|_minutes|_days|_limit)$/', $dyn_key ) ) {
					$n = (int) absint( $v );
					return max( 0, min( 100000, $n ) );
				}

				// Arrays/meta blobs.
				if ( is_array( $v ) ) {
					return $sanitize_deep_text( $v );
				}

				// Fallback: plain text.
				return $sanitize_text( $v );
			};
		}

		// ---------------------------
		// Social Login dynamic allow + sanitize (OPTIONS)
		// ---------------------------
		$sanitize_social_scopes = static function( $v ) {
			// Accept array or string; store as "scope1 scope2 scope3"
			if ( is_array( $v ) ) {
				$v = implode( ' ', array_map( 'strval', $v ) );
			}
			$v = is_string( $v ) ? $v : '';
			$v = wp_strip_all_tags( $v );

			$parts = preg_split( '/[\s,;]+/', $v, -1, PREG_SPLIT_NO_EMPTY );
			$out   = array();

			foreach ( (array) $parts as $p ) {
				$p = trim( (string) $p );
				if ( '' === $p ) {
					continue;
				}
				// Keep typical OAuth scope characters
				$p = preg_replace( '/[^A-Za-z0-9._:\/-]/', '', $p );
				if ( '' !== $p ) {
					$out[] = $p;
				}
				if ( count( $out ) >= 200 ) {
					break;
				}
			}

			$out = array_values( array_unique( $out ) );
			return implode( ' ', $out );
		};

		$sanitize_social_providers = static function( $v ) use ( $sanitize_bool, $sanitize_text, $sanitize_deep_text, $sanitize_social_scopes ) {
			if ( ! is_array( $v ) ) {
				return array();
			}

			$out = array();

			foreach ( $v as $provider_key => $row ) {
				$provider_key = sanitize_key( (string) $provider_key );
				if ( '' === $provider_key ) {
					continue;
				}

				$row   = is_array( $row ) ? $row : array();
				$clean = array();

				foreach ( $row as $rk => $rv ) {
					$rk = sanitize_key( (string) $rk );
					if ( '' === $rk ) {
						continue;
					}

					// bool-ish
					if ( preg_match( '/(enabled|active|on|allow_create)$/', $rk ) ) {
						$clean[ $rk ] = $sanitize_bool( $rv );
						continue;
					}

					// url-ish
					if ( preg_match( '/(redirect|url|endpoint|callback)/', $rk ) ) {
						$clean[ $rk ] = esc_url_raw( (string) $rv );
						continue;
					}

					// scopes
					if ( preg_match( '/scope/', $rk ) ) {
						$clean[ $rk ] = $sanitize_social_scopes( $rv );
						continue;
					}

					// arrays/meta
					if ( is_array( $rv ) ) {
						$clean[ $rk ] = $sanitize_deep_text( $rv );
						continue;
					}

					// default
					$clean[ $rk ] = $sanitize_text( $rv );
				}

				$out[ $provider_key ] = $clean;
			}

			return $out;
		};

		foreach ( $options_in as $dyn_key => $_dyn_val ) {
			$dyn_key = (string) $dyn_key;

			$is_social_login = ( 0 === strpos( $dyn_key, 'authica_social_login_' ) );

			if ( ! $is_social_login ) {
				continue;
			}

			// Respect explicit rules if already defined.
			if ( isset( $allowed[ $dyn_key ] ) ) {
				continue;
			}

			$allowed[ $dyn_key ] = static function( $v ) use ( $dyn_key, $sanitize_bool, $sanitize_text, $sanitize_deep_text, $sanitize_social_scopes, $sanitize_social_providers ) {

				// Providers blob (common pattern: authica_social_login_providers)
				if ( preg_match( '/providers/i', $dyn_key ) ) {
					return $sanitize_social_providers( $v );
				}

				// Common booleans
				if ( preg_match( '/(_enabled|_active|_on|_allow_create)$/', $dyn_key ) ) {
					return $sanitize_bool( $v );
				}

				// URLs
				if ( preg_match( '/(redirect|url|endpoint|callback)/i', $dyn_key ) ) {
					return esc_url_raw( (string) $v );
				}

				// Scopes
				if ( preg_match( '/scope/i', $dyn_key ) ) {
					return $sanitize_social_scopes( $v );
				}

				// Numbers
				if ( preg_match( '/(_threshold|_window|_duration|_hours|_mins|_minutes|_days|_limit|max_attempts)$/', $dyn_key ) ) {
					$n = (int) absint( $v );
					return max( 0, min( 100000, $n ) );
				}

				// Arrays/meta
				if ( is_array( $v ) ) {
					return $sanitize_deep_text( $v );
				}

				// Default
				return $sanitize_text( $v );
			};
		}

		// -----------------------------------------------------------------
		// NEW: allow ANY authica_* option not covered above (future-proof).
		// We still keep special sanitizers (Emergency Lockout, etc.) as-is.
		// -----------------------------------------------------------------
		foreach ( $options_in as $k => $_v ) {
			$k = (string) $k;
			if ( '' === $k || 0 !== strpos( $k, 'authica_' ) ) {
				continue;
			}
			if ( isset( $allowed[ $k ] ) ) {
				continue;
			}

			// Trust exported values (admin-only import) to preserve exact config.
			$allowed[ $k ] = static function( $v ) {
				return $v;
			};
		}

		// 1) Apply options.
		foreach ( $options_in as $key => $val ) {
			$key = (string) $key;
			if ( isset( $allowed[ $key ] ) ) {
				update_option( $key, call_user_func( $allowed[ $key ], $val ) );
			}
		}

		// 1b) Force-restore Login Methods settings that must survive exact backup/restore
		// even when values are false-ish or arrays.
		$authica_force_update_option = static function( string $key, $value ): void {
			wp_cache_delete( $key, 'options' );
			wp_cache_delete( 'alloptions', 'options' );

			delete_option( $key );
			add_option( $key, $value );
			update_option( $key, $value );

			wp_cache_delete( $key, 'options' );
			wp_cache_delete( 'alloptions', 'options' );
		};

		$authica_boolish = static function( $value ): int {
			if ( is_bool( $value ) ) {
				return $value ? 1 : 0;
			}
			if ( is_numeric( $value ) ) {
				return ( (int) $value ) > 0 ? 1 : 0;
			}
			if ( is_string( $value ) ) {
				$value = strtolower( trim( $value ) );
				if ( in_array( $value, array( '1', 'true', 'yes', 'on', 'enabled' ), true ) ) {
					return 1;
				}
				if ( in_array( $value, array( '0', 'false', 'no', 'off', 'disabled', '' ), true ) ) {
					return 0;
				}
			}
			return empty( $value ) ? 0 : 1;
		};

		$authica_key_list = static function( $value ): array {
			if ( is_string( $value ) ) {
				$value = preg_split( '/[\r\n,;]+/', $value, -1, PREG_SPLIT_NO_EMPTY );
			}
			if ( ! is_array( $value ) ) {
				return array();
			}
			$out = array();
			foreach ( $value as $item ) {
				$key = sanitize_key( (string) $item );
				if ( '' !== $key ) {
					$out[ $key ] = $key;
				}
			}
			return array_values( $out );
		};

		$authica_int_list = static function( $value ): array {
			if ( is_string( $value ) ) {
				$value = preg_split( '/[\s,;]+/', $value, -1, PREG_SPLIT_NO_EMPTY );
			}
			if ( ! is_array( $value ) ) {
				return array();
			}
			$out = array();
			foreach ( $value as $item ) {
				$id = absint( $item );
				if ( $id > 0 ) {
					$out[ $id ] = $id;
				}
			}
			return array_values( $out );
		};

		foreach ( array(
			'authica_passkeys_enabled',
			'authica_passkeys_show_button',
			'authica_passkeys_allow_multiple',
			'authica_passkeys_require_verified_email',
			'authica_passkeys_allow_password_fallback',
			'authica_passkeys_allow_magic_fallback',
			'authica_passkeys_require_recent_password',
			'authica_auto_login_enabled',
		) as $bool_key ) {
			if ( array_key_exists( $bool_key, $options_in ) ) {
				$authica_force_update_option( $bool_key, $authica_boolish( $options_in[ $bool_key ] ) );
			}
		}

		if ( array_key_exists( 'authica_passkeys_grace_days', $options_in ) ) {
			$authica_force_update_option( 'authica_passkeys_grace_days', max( 0, min( 90, absint( $options_in['authica_passkeys_grace_days'] ) ) ) );
		}

		if ( array_key_exists( 'authica_passkeys_roles_allowed', $options_in ) ) {
			$authica_force_update_option( 'authica_passkeys_roles_allowed', $authica_key_list( $options_in['authica_passkeys_roles_allowed'] ) );
		}

		if ( array_key_exists( 'authica_passkeys_roles_required', $options_in ) ) {
			$authica_force_update_option( 'authica_passkeys_roles_required', $authica_key_list( $options_in['authica_passkeys_roles_required'] ) );
		}

		if ( array_key_exists( 'authica_auto_login_mode', $options_in ) ) {
			$mode = sanitize_key( (string) $options_in['authica_auto_login_mode'] );
			if ( ! in_array( $mode, array( 'one_time', 'multi_use' ), true ) ) {
				$mode = 'one_time';
			}
			$authica_force_update_option( 'authica_auto_login_mode', $mode );
		}

		if ( array_key_exists( 'authica_auto_login_ttl_days', $options_in ) ) {
			$days = absint( $options_in['authica_auto_login_ttl_days'] );
			if ( $days > 365 ) {
				$days = 365;
			}
			$authica_force_update_option( 'authica_auto_login_ttl_days', $days );
		}

		if ( array_key_exists( 'authica_auto_login_ttl_minutes', $options_in ) ) {
			$minutes = absint( $options_in['authica_auto_login_ttl_minutes'] );
			if ( $minutes > 525600 ) {
				$minutes = 525600;
			}
			$authica_force_update_option( 'authica_auto_login_ttl_minutes', $minutes );
		}

		if ( array_key_exists( 'authica_auto_login_user_ids', $options_in ) ) {
			$authica_force_update_option( 'authica_auto_login_user_ids', $authica_int_list( $options_in['authica_auto_login_user_ids'] ) );
		}

		// Back-compat merge for redirect rules.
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
		// IMPORTANT: Do NOT sanitize with sanitize_text_field (it breaks custom CSS/JS + complex values).
		if ( ! empty( $mods_in ) ) {
			foreach ( $mods_in as $key => $val ) {
				$key = (string) $key;
				if ( 0 === strpos( $key, 'authica_' ) ) {
					set_theme_mod( $key, $val );
				}
			}
		}

		// 3) Canonicalize slug – set BOTH canonical and public keys.
		$incoming_slug = '';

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
	}
);

// Delete all
add_action(
	'admin_post_authica_delete_all',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'authica' ) );
		}
		check_admin_referer( 'authica_delete_all' );

		// Helper: build a clean return URL and send a signed message.
		$base = wp_get_referer();
		if ( ! $base ) {
			$base = admin_url( 'admin.php?page=authica-backup' );
		}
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

		// Delete all Authica options (anything starting with authica_).
		$opt_names = authica_get_option_names_by_prefix( 'authica_' );
		foreach ( (array) $opt_names as $n ) {
			delete_option( (string) $n );
		}

		// Remove all Authica Customizer mods.
		$mods_raw = get_theme_mods();
		if ( is_array( $mods_raw ) ) {
			foreach ( $mods_raw as $k => $v ) {
				if ( 0 === strpos( (string) $k, 'authica_' ) ) {
					remove_theme_mod( $k );
				}
			}
		}

		// Clear transients.
		delete_transient( 'authica_turnstile_fail_open_active' );

		// Fresh preview page.
		$default_title   = 'Authica Login Preview';
		$default_content = '[authica_login_preview]';

		$page = get_page_by_path( 'authica' );
		if ( $page && is_a( $page, 'WP_Post' ) ) {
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

			delete_post_meta( $preview_id, '_wp_page_template' );
			delete_post_thumbnail( $preview_id );

			$keys = get_post_custom_keys( $preview_id ) ?: array();
			foreach ( (array) $keys as $key ) {
				if ( 0 === strpos( (string) $key, 'authica_' ) ) {
					delete_post_meta( $preview_id, $key );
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

		update_option( 'authica_preview_page_id', (int) $preview_id );
		update_post_meta( (int) $preview_id, '_wp_page_template', 'templates/authica-login-form.php' );

		// Restore Authica branding and default CSS background.
		if ( defined( 'AUTHICA_URL' ) ) {
			$default_logo = AUTHICA_URL . 'assets/images/authicavertical.png';
			$default_icon = AUTHICA_URL . 'assets/images/authicashield.png';
			set_theme_mod( 'authica_enable_bg_image', false );
			set_theme_mod( 'authica_bg_image', '' );
			set_theme_mod( 'authica_css_background_style', 'authica-default' );
			set_theme_mod( 'authica_css_background_opacity', 100 );
			set_theme_mod( 'authica_custom_css_background', '' );

			if ( empty( get_theme_mod( 'authica_logo_image' ) ) ) {
				set_theme_mod( 'authica_logo_image', $default_logo );
			}
			if ( empty( get_theme_mod( 'authica_site_icon' ) ) ) {
				set_theme_mod( 'authica_site_icon', $default_icon );
			}
		}

		// Rewrites: reset routes after wiping settings.
		if ( function_exists( 'authica_register_rewrites' ) ) {
			authica_register_rewrites();
		} else {
			do_action( 'authica_register_rewrites' );
		}
		flush_rewrite_rules();

		$send( 'deleted' );
	}
);

// -----------------------------------------------------------------------------
// Helper: get option names by prefix (cached; prepared; read-only)
// -----------------------------------------------------------------------------
function authica_get_option_names_by_prefix( $prefix ) {
	global $wpdb;

	$like      = $wpdb->esc_like( $prefix ) . '%';
	$cache_key = 'authica_opt_names_' . md5( (string) $prefix );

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
