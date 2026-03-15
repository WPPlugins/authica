<?php
/**
 * Authica – IP Restriction (Pro)
 *
 * Demo/Preview (Free):
 * - UI matches Pro layout/markup
 * - Adds lock icon to the page heading
 * - Adds a Pro-preview notice line under the main description
 * - Removes ONLY the Save buttons
 * - Disables all interactive functionality (no enqueue, no AJAX, no saving, no deletes)
 * - Tabs remain functional (via ?tab=)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------
 * Admin menu: IP Restriction
 * (Keep slug + callback identical to Pro)
 * -------------------------------------------------------------- */

// Register IP Restriction under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {

	add_submenu_page(
		'authica',
		__( 'IP Restriction', 'authica' ),
		__( 'IP Restriction', 'authica' ),
		'manage_options',
		'authica-ip_restriction',
		'authica_ip_restriction_page'
	);

}, 20 );

// Hide the submenu link in the left menu UI (safe: does NOT break access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-ip_restriction"] { display:none !important; }
	</style>';
} );



if ( ! function_exists( 'authica_demo_ipr_get_preview_page_count' ) ) {
	/**
	 * Get static preview paging data for demo tables.
	 *
	 * @param int $items_count Number of real items.
	 * @param int $page_size  Preview page size.
	 * @return int
	 */
	function authica_demo_ipr_get_preview_page_count( $items_count, $page_size = 50 ) {
		$items_count = max( 0, (int) $items_count );
		$page_size   = max( 1, (int) $page_size );

		return max( 1, (int) ceil( $items_count / $page_size ) );
	}
}


if ( ! function_exists( 'authica_demo_ipr_is_exact_ip' ) ) {
	/**
	 * Check whether a pattern is a single exact IP (not CIDR).
	 *
	 * @param string $pattern Pattern or IP.
	 * @return bool
	 */
	function authica_demo_ipr_is_exact_ip( $pattern ) {
		$pattern = trim( (string) $pattern );

		if ( '' === $pattern || false !== strpos( $pattern, '/' ) ) {
			return false;
		}

		return (bool) filter_var( $pattern, FILTER_VALIDATE_IP );
	}
}

if ( ! function_exists( 'authica_demo_ipr_normalize_country_code' ) ) {
	/**
	 * Normalize a demo country code for display.
	 *
	 * @param string $country Raw country code.
	 * @return string
	 */
	function authica_demo_ipr_normalize_country_code( $country ) {
		$country = strtoupper( trim( sanitize_text_field( (string) $country ) ) );
		if ( ! preg_match( '/^[A-Z0-9]{2}$/', $country ) ) {
			return '';
		}

		if ( in_array( $country, array( 'XX', 'ZZ' ), true ) ) {
			return '';
		}

		return $country;
	}
}

if ( ! function_exists( 'authica_demo_ipr_render_country_prefix' ) ) {
	/**
	 * Render a fake country prefix for a single exact preview IP.
	 *
	 * @param string $pattern Pattern or IP.
	 * @param array  $country_map Prefetched map.
	 * @return string
	 */
	function authica_demo_ipr_render_country_prefix( $pattern, array $country_map = array() ) {
		$pattern = trim( (string) $pattern );
		if ( '' === $pattern ) {
			return '';
		}

		$cc = isset( $country_map[ $pattern ] ) ? authica_demo_ipr_normalize_country_code( (string) $country_map[ $pattern ] ) : '';
		if ( '' === $cc ) {
			return '';
		}

		return '<span class="authica-ipr-country-prefix" aria-hidden="true">' . esc_html( $cc ) . '</span>';
	}
}

if ( ! function_exists( 'authica_demo_ipr_render_fixed_rows' ) ) {
	/**
	 * Render disabled Pro-style fixed rows for the demo IP Restriction tables.
	 *
	 * @param array  $list        Source rows.
	 * @param int    $page_size   Preview page size.
	 * @param int    $columns     Allow: 2, Deny: 5, Stealth: 4.
	 * @param string $textarea_id Hidden textarea identifier.
	 * @param array  $opts        Optional arguments.
	 */
	function authica_demo_ipr_render_fixed_rows( $list, int $page_size = 50, int $columns = 2, string $textarea_id = '', array $opts = array() ): void {
		$page_size   = max( 1, (int) $page_size );
		$columns     = (int) $columns;
		$is_deny     = ( $columns >= 5 );
		$is_stealth  = ! empty( $opts['stealth'] );
		$country_map = isset( $opts['country_map'] ) && is_array( $opts['country_map'] ) ? $opts['country_map'] : array();

		$entries = array();

		if ( $is_deny ) {
			if ( is_array( $list ) ) {
				foreach ( $list as $pattern => $meta ) {
					$pattern = trim( (string) $pattern );
					if ( '' === $pattern ) {
						continue;
					}
					$entries[] = array(
						'pattern' => $pattern,
						'meta'    => is_array( $meta ) ? $meta : array(),
					);
				}
			}
		} elseif ( $is_stealth ) {
			if ( is_array( $list ) ) {
				foreach ( $list as $ip => $meta ) {
					$ip = trim( (string) $ip );
					if ( '' === $ip ) {
						continue;
					}
					$entries[] = array(
						'ip'   => $ip,
						'meta' => is_array( $meta ) ? $meta : array(),
					);
				}
			}
		} else {
			if ( is_array( $list ) ) {
				foreach ( $list as $pattern ) {
					$pattern = trim( (string) $pattern );
					if ( '' === $pattern ) {
						continue;
					}
					$entries[] = array(
						'pattern' => $pattern,
					);
				}
			}
		}

		$entries = array_slice( $entries, 0, $page_size );
		$count   = count( $entries );
		$total   = ( $count < $page_size ) ? max( 1, $count + 1 ) : max( 1, $count );

		for ( $i = 0; $i < $total; $i++ ) {
			$is_filled = ( $i < $count );
			$is_edit   = ( ! $is_filled && $i === $count );
			$is_pad    = ( ! $is_filled && ! $is_edit );

			$row_class = array();
			if ( ! $is_deny && ! $is_stealth ) {
				$row_class[] = 'authica-allow-row';
			}
			if ( $is_edit ) {
				$row_class[] = 'authica-ipr-row--edit';
			} elseif ( $is_pad ) {
				$row_class[] = 'authica-ipr-row--pad';
			}

			echo '<tr class="' . esc_attr( trim( implode( ' ', $row_class ) ) ) . '">';

			if ( $is_deny ) {
				if ( $is_filled ) {
					$pattern = (string) $entries[ $i ]['pattern'];
					$meta    = (array) $entries[ $i ]['meta'];
					$is_brute = ( isset( $meta['source'] ) && 'brute' === $meta['source'] );
					$added_ts = isset( $meta['added'] ) ? (int) $meta['added'] : 0;
					$added_str = $added_ts ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $added_ts, wp_timezone() ) : '—';
					$expires_str = '—';
					$retention_hours = isset( $opts['retention_hours'] ) ? (int) $opts['retention_hours'] : 0;
					if ( $is_brute && $retention_hours > 0 && $added_ts > 0 ) {
						$expires_ts  = $added_ts + ( HOUR_IN_SECONDS * $retention_hours );
						$expires_str = wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $expires_ts, wp_timezone() );
					}

					echo '<td class="authica-ipr-col-actions authica-ipr-col-check">';
					echo '  <input type="checkbox" class="authica-ipr-check" disabled="disabled" aria-disabled="true" />';
					echo '</td>';
					$country_prefix = authica_demo_ipr_render_country_prefix( $pattern, $country_map );
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield' . ( '' !== $country_prefix ? ' has-country' : '' ) . '">' . wp_kses( $country_prefix, array( 'span' => array( 'class' => true, 'aria-hidden' => true ) ) ) . '<input type="text" class="authica-deny-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="' . esc_attr( $pattern ) . '" disabled="disabled" aria-disabled="true" /></div></td>';
					echo '<td data-colname="' . esc_attr__( 'Source', 'authica' ) . '">' . ( $is_brute ? esc_html__( 'Brute Force Protection', 'authica' ) : esc_html__( 'Manual / Import', 'authica' ) ) . '</td>';
					echo '<td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">' . esc_html( $added_str ) . '</td>';
					echo '<td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">' . esc_html( $expires_str ) . '</td>';
				} elseif ( $is_edit ) {
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check"><input type="checkbox" class="authica-ipr-check" disabled="disabled" aria-disabled="true" /></td>';
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><input type="text" class="authica-deny-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="" placeholder="' . esc_attr__( 'Enter IP address...', 'authica' ) . '" disabled="disabled" aria-disabled="true" /></div></td>';
					echo '<td data-colname="' . esc_attr__( 'Source', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">&nbsp;</td>';
				} else {
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check">&nbsp;</td>';
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Source', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">&nbsp;</td>';
				}
			} elseif ( $is_stealth ) {
				if ( $is_filled ) {
					$ip      = (string) $entries[ $i ]['ip'];
					$meta    = (array) $entries[ $i ]['meta'];
					$added_ts = isset( $meta['added'] ) ? (int) $meta['added'] : 0;
					$dur_h    = isset( $meta['duration'] ) ? (int) $meta['duration'] : ( isset( $opts['default_hours'] ) ? (int) $opts['default_hours'] : 24 );
					$added_str = $added_ts ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $added_ts, wp_timezone() ) : '—';
					$expires_str = '—';
					if ( $added_ts > 0 && $dur_h > 0 ) {
						$expires_ts  = $added_ts + ( $dur_h * HOUR_IN_SECONDS );
						$expires_str = wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $expires_ts, wp_timezone() );
					}

					echo '<td class="authica-ipr-col-check"><input type="checkbox" class="authica-ipr-check" disabled="disabled" aria-disabled="true" /></td>';
					$country_prefix = authica_demo_ipr_render_country_prefix( $ip, $country_map );
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield' . ( '' !== $country_prefix ? ' has-country' : '' ) . '">' . wp_kses( $country_prefix, array( 'span' => array( 'class' => true, 'aria-hidden' => true ) ) ) . '<input type="text" class="authica-deny-input authica-stealth-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="' . esc_attr( $ip ) . '" disabled="disabled" aria-disabled="true" /></div></td>';
					echo '<td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">' . esc_html( $added_str ) . '</td>';
					echo '<td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">' . esc_html( $expires_str ) . '</td>';
				} elseif ( $is_edit ) {
					echo '<td class="authica-ipr-col-check"><input type="checkbox" class="authica-ipr-check" disabled="disabled" aria-disabled="true" /></td>';
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><input type="text" class="authica-deny-input authica-stealth-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="" placeholder="' . esc_attr__( 'Enter IP address...', 'authica' ) . '" disabled="disabled" aria-disabled="true" /></div></td>';
					echo '<td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">&nbsp;</td>';
				} else {
					echo '<td class="authica-ipr-col-check">&nbsp;</td>';
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">&nbsp;</td>';
				}
			} else {
				if ( $is_filled ) {
					$pattern = (string) $entries[ $i ]['pattern'];
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check">';
					echo '  <input type="checkbox" class="authica-ipr-check" disabled="disabled" aria-disabled="true" />';
					echo '</td>';
					$country_prefix = authica_demo_ipr_render_country_prefix( $pattern, $country_map );
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield' . ( '' !== $country_prefix ? ' has-country' : '' ) . '">' . wp_kses( $country_prefix, array( 'span' => array( 'class' => true, 'aria-hidden' => true ) ) ) . '<input type="text" class="authica-deny-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="' . esc_attr( $pattern ) . '" disabled="disabled" aria-disabled="true" /></div></td>';
				} elseif ( $is_edit ) {
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check"><input type="checkbox" class="authica-ipr-check" disabled="disabled" aria-disabled="true" /></td>';
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><input type="text" class="authica-deny-input" data-authica-list="' . esc_attr( $textarea_id ) . '" value="" placeholder="' . esc_attr__( 'Enter IP address...', 'authica' ) . '" disabled="disabled" aria-disabled="true" /></div></td>';
				} else {
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check">&nbsp;</td>';
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '">&nbsp;</td>';
				}
			}

			echo '</tr>';
		}
	}
}

/* --------------------------------------------------------------
 * Settings page callback (UI only).
 * -------------------------------------------------------------- */

function authica_ip_restriction_page() {

	$tab        = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'settings'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$valid_tabs = array( 'settings', 'allow', 'deny', 'stealth' );
	if ( ! in_array( $tab, $valid_tabs, true ) ) {
		$tab = 'settings';
	}

	$current_ip = '';
	if ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
		/* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized */
		$current_ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
	}

	// Demo preview data only. Never expose the site's real stored lists here.
	$demo_now = time();

	$allow_rows = array(
		'203.0.113.25',
		'203.0.113.0/24',
		'198.51.100.42',
		'2001:db8:100::/48',
	);
	$allow_raw  = implode( "\n", $allow_rows );
	$allow_country_map = array(
		'203.0.113.25'    => 'US',
		'203.0.113.0/24'  => 'US',
		'198.51.100.42'   => 'CA',
		'2001:db8:100::/48' => 'CA',
	);

	$deny_patterns = array(
		'198.51.100.77',
		'198.51.100.0/24',
		'203.0.113.190',
		'2001:db8:200::25',
	);
	$deny_raw      = implode( "\n", $deny_patterns );
	$deny_country_map = array(
		'198.51.100.77'    => 'BR',
		'198.51.100.0/24'  => 'BR',
		'203.0.113.190'    => 'NL',
		'2001:db8:200::25' => 'DE',
	);

	$brute_meta = array(
		'198.51.100.77'   => array(
			'source' => 'brute',
			'added'  => $demo_now - ( 2 * HOUR_IN_SECONDS ),
		),
		'203.0.113.190'   => array(
			'source' => 'brute',
			'added'  => $demo_now - ( 9 * HOUR_IN_SECONDS ),
		),
		'2001:db8:200::25' => array(
			'source' => 'brute',
			'added'  => $demo_now - ( 30 * MINUTE_IN_SECONDS ),
		),
	);

	$retention_hours = 24;
	$default_hours   = 24;

	$stealth_country_map = array(
		'203.0.113.88'    => 'FR',
		'198.51.100.201'  => 'GB',
		'2001:db8:404::9' => 'SE',
	);

	$stealth_rows = array(
		'203.0.113.88'    => array(
			'added'    => $demo_now - ( 35 * MINUTE_IN_SECONDS ),
			'duration' => 12,
		),
		'198.51.100.201'  => array(
			'added'    => $demo_now - ( 3 * HOUR_IN_SECONDS ),
			'duration' => 24,
		),
		'2001:db8:404::9' => array(
			'added'    => $demo_now - ( 50 * MINUTE_IN_SECONDS ),
			'duration' => 6,
		),
	);

	// Minimal matcher (display-only).
	$match_pattern = static function ( $ip, $pattern ) : bool {
		$ip      = trim( (string) $ip );
		$pattern = trim( (string) $pattern );

		if ( '' === $ip || '' === $pattern ) {
			return false;
		}

		// Exact IP.
		if ( false === strpos( $pattern, '/' ) ) {
			return 0 === strcasecmp( $ip, $pattern );
		}

		$parts = explode( '/', $pattern, 2 );
		$net   = trim( (string) $parts[0] );
		$pref  = isset( $parts[1] ) ? (int) trim( (string) $parts[1] ) : -1;

		$ip_bin  = @inet_pton( $ip );
		$net_bin = @inet_pton( $net );

		if ( false === $ip_bin || false === $net_bin || strlen( $ip_bin ) !== strlen( $net_bin ) ) {
			return false;
		}

		$is_v4 = ( 4 === strlen( $ip_bin ) );
		if ( $is_v4 && ( $pref < 0 || $pref > 32 ) ) {
			return false;
		}
		if ( ! $is_v4 && ( $pref < 0 || $pref > 128 ) ) {
			return false;
		}

		$bytes = intdiv( $pref, 8 );
		$bits  = $pref % 8;

		if ( $bytes > 0 && substr( $ip_bin, 0, $bytes ) !== substr( $net_bin, 0, $bytes ) ) {
			return false;
		}

		if ( 0 === $bits ) {
			return true;
		}

		$mask = chr( ( 0xFF << ( 8 - $bits ) ) & 0xFF );
		return ( ( $ip_bin[ $bytes ] & $mask ) === ( $net_bin[ $bytes ] & $mask ) );
	};

	$is_allowed_now = static function ( $ip ) use ( $allow_rows, $deny_patterns, $match_pattern ) : bool {
		$ip = trim( (string) $ip );
		if ( '' === $ip ) {
			return true;
		}

		// Keep this logic aligned with the original page’s “Access allowed/blocked” indicator.
		foreach ( $allow_rows as $p ) {
			if ( $match_pattern( $ip, $p ) ) {
				return true;
			}
		}

		foreach ( $deny_patterns as $p ) {
			if ( $match_pattern( $ip, $p ) ) {
				return false;
			}
		}

		$default = strtolower( (string) get_option( 'authica_ip_default_policy', 'allow' ) );
		return ( 'deny' === $default ) ? false : true;
	};

	$is_in_allow_list     = false;
	$is_allowed_by_policy = false;

	if ( '' !== $current_ip ) {
		foreach ( $allow_rows as $line ) {
			$parts = preg_split( '/\s+/', (string) $line );
			$token = isset( $parts[0] ) ? trim( (string) $parts[0] ) : '';
			if ( '' === $token ) {
				continue;
			}

			if ( $match_pattern( $current_ip, $token ) ) {
				$is_in_allow_list = true;
				break;
			}
		}

		$is_allowed_by_policy = $is_allowed_now( $current_ip );
	}

	$back_url  = admin_url( 'admin.php?page=authica-dashboard' );
	$page_base = admin_url( 'admin.php?page=authica-ip_restriction' );

	$panel_card = 'authica-saas-card authica-saas-card--plain authica-saas-card--panel';

	?>
	<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--demo authica-saas-page--ip-restriction">

		<style>
			.wrap.authica-saas-page--demo.authica-saas-page--ip-restriction #authica-allow-meta-table tbody tr:nth-child(n+11),
			.wrap.authica-saas-page--demo.authica-saas-page--ip-restriction #authica-deny-meta-table tbody tr:nth-child(n+11),
			.wrap.authica-saas-page--demo.authica-saas-page--ip-restriction #authica-stealth-table tbody tr:nth-child(n+11) {
				display: table-row;
			}

			.wrap.authica-saas-page--demo.authica-saas-page--ip-restriction #authica-allow-meta-table tbody tr:nth-child(n+52),
			.wrap.authica-saas-page--demo.authica-saas-page--ip-restriction #authica-deny-meta-table tbody tr:nth-child(n+52),
			.wrap.authica-saas-page--demo.authica-saas-page--ip-restriction #authica-stealth-table tbody tr:nth-child(n+52) {
				display: none;
			}
		</style>

		<!-- Page header (unchanged layout) -->
		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left">
				<div>
					<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
						<?php esc_html_e( 'IP Restriction', 'authica' ); ?>
						<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
					</h1>

					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e( 'Control who can access your login, admin area, and API endpoints based on IP address rules.', 'authica' ); ?>
						<br>
						<strong>
							<?php esc_html_e(
								'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
								'authica'
							); ?>
						</strong>
					</p>
				</div>
			</div>

			<div class="authica-saas-header__actions">
				<a class="authica-saas-iconbtn authica-saas-iconbtn--back" href="<?php echo esc_url( $back_url ); ?>" aria-label="<?php esc_attr_e( 'Back', 'authica' ); ?>">
					<span class="dashicons dashicons-undo" aria-hidden="true"></span>
				</a>
			</div>
		</div>

		<!-- Tabs (same as Pro; keep working via ?tab=) -->
		<div class="authica-saas-tabs" role="tablist" aria-label="<?php esc_attr_e( 'IP Restriction Tabs', 'authica' ); ?>">
			<a class="authica-saas-tab <?php echo ( 'settings' === $tab ) ? 'is-active' : ''; ?>"
			   href="<?php echo esc_url( add_query_arg( 'tab', 'settings', $page_base ) ); ?>">
				<?php esc_html_e( 'Settings', 'authica' ); ?>
			</a>
			<a class="authica-saas-tab <?php echo ( 'allow' === $tab ) ? 'is-active' : ''; ?>"
			   href="<?php echo esc_url( add_query_arg( 'tab', 'allow', $page_base ) ); ?>">
				<?php esc_html_e( 'Allow List', 'authica' ); ?>
			</a>
			<a class="authica-saas-tab <?php echo ( 'deny' === $tab ) ? 'is-active' : ''; ?>"
			   href="<?php echo esc_url( add_query_arg( 'tab', 'deny', $page_base ) ); ?>">
				<?php esc_html_e( 'Deny List', 'authica' ); ?>
			</a>
			<a class="authica-saas-tab <?php echo ( 'stealth' === $tab ) ? 'is-active' : ''; ?>"
			   href="<?php echo esc_url( add_query_arg( 'tab', 'stealth', $page_base ) ); ?>">
				<?php esc_html_e( 'Stealth 404 List', 'authica' ); ?>
			</a>
		</div>

		<div class="authica-saas-stack">

			<?php if ( 'settings' === $tab ) : ?>

				<div class="<?php echo esc_attr( $panel_card ); ?>">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Core Settings', 'authica' ); ?></h2>

					<p class="authica-saas-help" style="margin-top:-6px;">
						<?php esc_html_e( 'IP Restriction & Allow / Deny Rules let you control who can access your login, admin area, and API endpoints based on their IP address. Allow List entries represent explicit trusted membership. Deny List entries are always blocked. Default Policy controls unknown IPs.', 'authica' ); ?>
					</p>

					<table class="form-table authica-saas-form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_ip_restriction_enabled"><?php esc_html_e( 'Enable IP Restriction', 'authica' ); ?></label>
							</th>
							<td>
								<input type="checkbox"
									id="authica_ip_restriction_enabled"
									name="authica_ip_restriction_enabled"
									value="1"
									<?php checked( 1, (int) get_option( 'authica_ip_restriction_enabled', 0 ) ); ?>
									disabled="disabled"
								/>
								<p class="authica-saas-help">
									<?php esc_html_e( 'When enabled, Authica will check the visitor IP before allowing access to protected areas.', 'authica' ); ?>
								</p>

								<?php if ( ! empty( $current_ip ) ) : ?>
									<p class="authica-saas-help" style="margin-top:8px;">
										<strong><?php esc_html_e( 'Your current IP:', 'authica' ); ?></strong>
										<code><?php echo esc_html( $current_ip ); ?></code>

										<span style="margin-left:8px;">
											<?php echo $is_in_allow_list ? esc_html__( '(In Allow List)', 'authica' ) : esc_html__( '(Not in Allow List)', 'authica' ); ?>
										</span>

										<span style="margin-left:8px;">
											<?php echo $is_allowed_by_policy ? esc_html__( '(Access allowed)', 'authica' ) : esc_html__( '(Access blocked)', 'authica' ); ?>
										</span>
									</p>

									<div class="authica-saas-actions">
										<button
											type="button"
											class="button"
											id="authica-ip-add-current-ip"
											data-current-ip="<?php echo esc_attr( $current_ip ); ?>"
											disabled="disabled"
											aria-disabled="true"
										>
											<?php esc_html_e( 'Add my current IP', 'authica' ); ?>
										</button>
									</div>
								<?php endif; ?>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_ip_default_policy"><?php esc_html_e( 'Default Policy for Unknown IPs', 'authica' ); ?></label>
							</th>
							<td>
								<?php $policy = (string) get_option( 'authica_ip_default_policy', 'allow' ); ?>
								<select id="authica_ip_default_policy" name="authica_ip_default_policy" disabled="disabled" aria-disabled="true">
									<option value="allow" <?php selected( $policy, 'allow' ); ?>>
										<?php esc_html_e( 'Allow (block only IPs in the deny list)', 'authica' ); ?>
									</option>
									<option value="deny" <?php selected( $policy, 'deny' ); ?>>
										<?php esc_html_e( 'Deny (allow only IPs in the allow list)', 'authica' ); ?>
									</option>
								</select>
								<p class="authica-saas-help">
									<?php esc_html_e( 'Choose what happens when an IP address is not listed in either the allow or deny list.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row"><?php esc_html_e( 'Apply Restrictions To', 'authica' ); ?></th>
							<td>
								<?php
								$apply_login  = (int) get_option( 'authica_ip_apply_login', 1 );
								$apply_admin  = (int) get_option( 'authica_ip_apply_admin', 0 );
								$apply_xmlrpc = (int) get_option( 'authica_ip_apply_xmlrpc', 1 );
								$apply_rest   = (int) get_option( 'authica_ip_apply_rest', 1 );
								?>
								<fieldset>
									<label>
										<input type="checkbox" name="authica_ip_apply_login" value="1" <?php checked( 1, $apply_login ); ?> disabled="disabled" aria-disabled="true" />
										<?php esc_html_e( 'Login form (wp-login.php & Authica login preview)', 'authica' ); ?>
									</label><br/>
									<label>
										<input type="checkbox" name="authica_ip_apply_admin" value="1" <?php checked( 1, $apply_admin ); ?> disabled="disabled" aria-disabled="true" />
										<?php esc_html_e( 'Admin area (wp-admin)', 'authica' ); ?>
									</label><br/>
									<label>
										<input type="checkbox" name="authica_ip_apply_xmlrpc" value="1" <?php checked( 1, $apply_xmlrpc ); ?> disabled="disabled" aria-disabled="true" />
										<?php esc_html_e( 'XML-RPC login endpoints', 'authica' ); ?>
									</label><br/>
									<label>
										<input type="checkbox" name="authica_ip_apply_rest" value="1" <?php checked( 1, $apply_rest ); ?> disabled="disabled" aria-disabled="true" />
										<?php esc_html_e( 'REST API authentication endpoints', 'authica' ); ?>
									</label>
								</fieldset>
								<p class="authica-saas-help">
									<?php esc_html_e( 'Select where Authica should enforce IP rules.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_ip_generic_message"><?php esc_html_e( 'Block Message', 'authica' ); ?></label>
							</th>
							<td>
								<textarea id="authica_ip_generic_message" name="authica_ip_generic_message" rows="3" class="authica-saas-textarea" disabled="disabled" aria-disabled="true"><?php
									echo esc_textarea(
										(string) get_option(
											'authica_ip_generic_message',
											__( 'Access from your IP address has been restricted.', 'authica' )
										)
									);
								?></textarea>
								<p class="authica-saas-help">
									<?php esc_html_e( 'This message is shown to blocked visitors instead of revealing details about your IP rules.', 'authica' ); ?>
								</p>
							</td>
						</tr>
					</table>

					<!-- Save button intentionally removed for demo -->

				</div>

				<!-- Syntax card (as in Pro, directly below the settings block) -->
				<div class="<?php echo esc_attr( $panel_card ); ?>">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'IP Syntax & Evaluation Order', 'authica' ); ?></h2>
					<p class="authica-saas-help">
						<?php esc_html_e( 'Authica processes IP rules in the following order:', 'authica' ); ?>
					</p>
					<ol class="authica-saas-help" style="margin-left:18px;">
						<li><?php esc_html_e( 'If IP restriction is disabled, no IP checks are applied.', 'authica' ); ?></li>
						<li><?php esc_html_e( 'If the visitor IP matches the deny list, access is blocked.', 'authica' ); ?></li>
						<li><?php esc_html_e( 'If the visitor IP matches the allow list, access is granted.', 'authica' ); ?></li>
						<li><?php esc_html_e( 'If the IP matches neither list, the default policy is applied.', 'authica' ); ?></li>
					</ol>
					<p class="authica-saas-help">
						<?php esc_html_e( 'Both IPv4 and IPv6 are supported. Use CIDR notation for ranges (e.g. 203.0.113.0/24 or 2001:db8::/48).', 'authica' ); ?>
					</p>
				</div>

			<?php elseif ( 'allow' === $tab ) : ?>

					<div class="<?php echo esc_attr( $panel_card ); ?>">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Allow List', 'authica' ); ?></h2>
						<p class="authica-saas-help">
							<?php if ( ! empty( $current_ip ) ) : ?>
								<?php $policy = get_option( 'authica_ip_default_policy', 'allow' ); ?>
								<span class="authica-ipr-currentip-note">
									<?php esc_html_e( 'Your current IP appears to be', 'authica' ); ?>
									<code class="authica-ipr-ipchip"><?php echo esc_html( $current_ip ); ?></code>.
									<?php if ( 'deny' === $policy ) : ?>
										<?php esc_html_e( 'Make sure it stays allowed.', 'authica' ); ?>
									<?php else : ?>
										<?php esc_html_e( 'Make sure it stays allowed if you switch the default policy to "Deny".', 'authica' ); ?>
									<?php endif; ?>
								</span>
								<br />
							<?php endif; ?>

							<?php esc_html_e( 'Type directly into the table. A new empty row appears automatically. Use Save Changes to apply.', 'authica' ); ?>
							<br />
							<?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?>
						</p>

						<div class="authica-saas-actions authica-ipr-toolbar authica-ipr-toolbar--top" data-table="authica-allow-meta-table">
							<button type="button" class="button authica-ipr-btn authica-ipr-addrow" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Add', 'authica' ); ?>">
								<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
								<span class="authica-ipr-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span>
							</button>

							<button type="button" class="button authica-ipr-btn authica-ipr-delrows" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Delete selected', 'authica' ); ?>">
								<span class="dashicons dashicons-trash" aria-hidden="true"></span>
								<span class="authica-ipr-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span>
							</button>
						</div>

						<div class="authica-saas-tablewrap">
							<table id="authica-allow-meta-table" class="widefat striped authica-saas-table authica-ipr-table">
								<thead>
									<tr>
										<th class="authica-ipr-col-check">
											<input type="checkbox" class="authica-ipr-headcheck" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Select all', 'authica' ); ?>" />
										</th>
										<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php authica_demo_ipr_render_fixed_rows( $allow_rows, 50, 2, 'authica_ip_allow_list', array( 'country_map' => $allow_country_map ) ); ?>
								</tbody>
							</table>
						</div>

						<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-allow-meta-table">
							<div class="authica-ipr-toolbar__right" data-table="authica-allow-meta-table">
								<label class="authica-ipr-pagesize-wrap">
									<span class="authica-ipr-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span>
									<select class="authica-ipr-pagesize" disabled="disabled" aria-disabled="true">
										<option value="10">10</option>
										<option value="50" selected>50</option>
										<option value="100">100</option>
										<option value="250">250</option>
										<option value="500">500</option>
									</select>
								</label>

								<div class="authica-ipr-nav">
									<button type="button" class="button authica-ipr-prev" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></button>
									<span class="authica-ipr-pageinfo">1/<?php echo esc_html( authica_demo_ipr_get_preview_page_count( count( $allow_rows ), 50 ) ); ?></span>
									<button type="button" class="button authica-ipr-next" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></button>
								</div>
							</div>
						</div>

						<textarea id="authica_ip_allow_list" name="authica_ip_allow_list" rows="8" cols="50" class="authica-ipr-hidden" hidden aria-hidden="true" tabindex="-1" disabled="disabled" aria-disabled="true"><?php
							echo esc_textarea( $allow_raw );
						?></textarea>

						<p class="authica-saas-help authica-ipr-tip">
							<?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?>
						</p>

						<!-- Save button intentionally removed for demo -->
					</div>

				<?php elseif ( 'deny' === $tab ) : ?>

					<div class="<?php echo esc_attr( $panel_card ); ?>">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Deny List', 'authica' ); ?></h2>
						<p class="authica-saas-help">
							<?php esc_html_e( 'IPs and CIDR ranges in the deny list are always blocked, regardless of the default policy. Manual / Import entries will not be removed automatically.', 'authica' ); ?>
							<br />
							<?php esc_html_e( 'Type directly into the table. A new empty row appears automatically. Use Save Changes to apply.', 'authica' ); ?>
							<br />
							<?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?>
						</p>

						<div class="authica-saas-actions authica-ipr-toolbar authica-ipr-toolbar--top" data-table="authica-deny-meta-table">
							<button type="button" class="button authica-ipr-btn authica-ipr-addrow" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Add', 'authica' ); ?>">
								<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
								<span class="authica-ipr-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span>
							</button>

							<button type="button" class="button authica-ipr-btn authica-ipr-delrows" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Delete selected', 'authica' ); ?>">
								<span class="dashicons dashicons-trash" aria-hidden="true"></span>
								<span class="authica-ipr-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span>
							</button>
						</div>

						<div class="authica-saas-tablewrap">
							<table
								id="authica-deny-meta-table"
								class="widefat striped authica-saas-table authica-ipr-table authica-deny-meta-table"
								data-manual-label="<?php echo esc_attr__( 'Manual / Import', 'authica' ); ?>"
							>
								<thead>
									<tr>
										<th class="authica-ipr-col-check">
											<input type="checkbox" class="authica-ipr-headcheck" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Select all', 'authica' ); ?>" />
										</th>
										<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
										<th><?php esc_html_e( 'Source', 'authica' ); ?></th>
										<th><?php esc_html_e( 'Added on', 'authica' ); ?></th>
										<th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php
									$deny_rows = array();
									if ( ! empty( $deny_patterns ) ) {
										foreach ( $deny_patterns as $pattern ) {
											$pattern = trim( (string) $pattern );
											if ( '' === $pattern ) {
												continue;
											}

											$deny_rows[ $pattern ] = array(
												'source' => ( isset( $brute_meta[ $pattern ] ) && is_array( $brute_meta[ $pattern ] ) ) ? 'brute' : 'manual',
												'added'  => ( isset( $brute_meta[ $pattern ]['added'] ) ) ? (int) $brute_meta[ $pattern ]['added'] : 0,
											);
										}
									}
									authica_demo_ipr_render_fixed_rows(
										$deny_rows,
										50,
										5,
										'authica_ip_deny_list',
										array(
											'retention_hours' => $retention_hours,
							'country_map'     => $deny_country_map,
										)
									);
									?>
								</tbody>
							</table>
						</div>

						<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-deny-meta-table">
							<div class="authica-ipr-toolbar__right" data-table="authica-deny-meta-table">
								<label class="authica-ipr-pagesize-wrap">
									<span class="authica-ipr-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span>
									<select class="authica-ipr-pagesize" disabled="disabled" aria-disabled="true">
										<option value="10">10</option>
										<option value="50" selected>50</option>
										<option value="100">100</option>
										<option value="250">250</option>
										<option value="500">500</option>
									</select>
								</label>

								<div class="authica-ipr-nav">
									<button type="button" class="button authica-ipr-prev" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></button>
									<span class="authica-ipr-pageinfo">1/<?php echo esc_html( authica_demo_ipr_get_preview_page_count( count( $deny_patterns ), 50 ) ); ?></span>
									<button type="button" class="button authica-ipr-next" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></button>
								</div>
							</div>
						</div>

						<textarea id="authica_ip_deny_list" name="authica_ip_deny_list" rows="8" cols="50" class="authica-ipr-hidden" hidden aria-hidden="true" tabindex="-1" disabled="disabled" aria-disabled="true"><?php
							echo esc_textarea( $deny_raw );
						?></textarea>

						<p class="authica-saas-help authica-ipr-tip">
							<?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?>
						</p>

						<!-- Save button intentionally removed for demo -->
					</div>

				<?php else : /* stealth */ ?>

					<div class="<?php echo esc_attr( $panel_card ); ?>">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Stealth 404 List', 'authica' ); ?></h2>
						<p class="authica-saas-help">
							<?php esc_html_e( 'These IPs are temporarily protected by Stealth 404. They are not part of the deny list and will automatically clear after the Stealth 404 duration.', 'authica' ); ?>
							<br />
							<?php esc_html_e( 'Type directly into the table. A new empty row appears automatically. Use Save Changes to apply.', 'authica' ); ?>
							<br />
							<?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?>
						</p>

						<div class="authica-saas-actions authica-ipr-toolbar authica-ipr-toolbar--top" data-table="authica-stealth-table">
							<button type="button" class="button authica-ipr-btn authica-ipr-addrow" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Add', 'authica' ); ?>">
								<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
								<span class="authica-ipr-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span>
							</button>

							<button type="button" class="button authica-ipr-btn authica-ipr-delrows" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Delete selected', 'authica' ); ?>">
								<span class="dashicons dashicons-trash" aria-hidden="true"></span>
								<span class="authica-ipr-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span>
							</button>
						</div>

						<div class="authica-saas-tablewrap">
							<table id="authica-stealth-table" class="widefat striped authica-saas-table authica-ipr-table">
								<thead>
									<tr>
										<th class="authica-ipr-col-check">
											<input type="checkbox" class="authica-ipr-headcheck" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Select all', 'authica' ); ?>" />
										</th>
										<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
										<th><?php esc_html_e( 'Added on', 'authica' ); ?></th>
										<th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php authica_demo_ipr_render_fixed_rows( $stealth_rows, 50, 4, 'authica_ip_stealth_list', array( 'stealth' => true, 'default_hours' => $default_hours, 'country_map' => $stealth_country_map ) ); ?>
								</tbody>
							</table>
						</div>

						<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-stealth-table">
							<div class="authica-ipr-toolbar__right" data-table="authica-stealth-table">
								<label class="authica-ipr-pagesize-wrap">
									<span class="authica-ipr-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span>
									<select class="authica-ipr-pagesize" disabled="disabled" aria-disabled="true">
										<option value="10">10</option>
										<option value="50" selected>50</option>
										<option value="100">100</option>
										<option value="250">250</option>
										<option value="500">500</option>
									</select>
								</label>

								<div class="authica-ipr-nav">
									<button type="button" class="button authica-ipr-prev" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></button>
									<span class="authica-ipr-pageinfo">1/<?php echo esc_html( authica_demo_ipr_get_preview_page_count( count( $stealth_rows ), 50 ) ); ?></span>
									<button type="button" class="button authica-ipr-next" disabled="disabled" aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></button>
								</div>
							</div>
						</div>

						<textarea id="authica_ip_stealth_list" name="authica_ip_stealth_list" rows="8" cols="50" class="authica-ipr-hidden" hidden aria-hidden="true" tabindex="-1" disabled="disabled" aria-disabled="true"><?php
							echo esc_textarea( implode( "\n", array_keys( $stealth_rows ) ) );
						?></textarea>

						<p class="authica-saas-help authica-ipr-tip">
							<?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?>
						</p>
					</div>

				<?php endif; ?>

		</div><!-- /.authica-saas-stack -->

		<!-- CTA (clickable) -->
		<p class="authica-cta authica-saas-demo-cta">
			<a class="button button-primary button-hero"
			   href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
				<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
			</a>
		</p>

	</div>
	<?php
}
