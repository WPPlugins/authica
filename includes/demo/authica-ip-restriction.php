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

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! function_exists( 'authica_ip_restriction_render_selectbox' ) ) {
	/**
	 * Render IP Restriction selectbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Selectbox args.
	 */
	function authica_ip_restriction_render_selectbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-selectbox-30-disabled' : 'authica-ui-selectbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_selectbox( $args );
	}
}

if ( ! function_exists( 'authica_demo_ip_restriction_render_table_checkbox' ) ) {
	/**
	 * Render a UI Core checkbox for IP Restriction tables.
	 *
	 * @param string $input_class Input class.
	 * @param string $label       Accessible label.
	 * @param bool   $disabled    Whether checkbox is disabled.
	 * @return string
	 */
	function authica_demo_ip_restriction_render_table_checkbox( $input_class, $label, $disabled = false ) {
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

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		unset( $hook );

		if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-ip_restriction' ) ) {
			return;
		}

		$style_path = plugin_dir_path( __FILE__ ) . 'authica-ip-restriction.css';
		if ( file_exists( $style_path ) ) {
			wp_enqueue_style(
				'authica-ip-restriction-demo',
				plugin_dir_url( __FILE__ ) . 'authica-ip-restriction.css',
				array( 'authica-ui-elements' ),
				filemtime( $style_path )
			);
		}
	}
);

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
		$total   = $count;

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
					echo authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-check', __( 'Select row', 'authica' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
					echo '</td>';
					$country_prefix = authica_demo_ipr_render_country_prefix( $pattern, $country_map );
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield' . ( '' !== $country_prefix ? ' has-country' : '' ) . '">' . wp_kses( $country_prefix, array( 'span' => array( 'class' => true, 'aria-hidden' => true ) ) ) . '<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled authica-ipr-table-textbox-shell authica-ipr-table-textbox-shell--entry" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-ui-textbox-30 authica-is-disabled authica-ipr-table-textbox authica-ipr-table-textbox--entry" data-authica-ui-token="authica-ui-textbox-30-disabled" data-authica-list="' . esc_attr( $textarea_id ) . '" value="' . esc_attr( $pattern ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
					echo '<td data-colname="' . esc_attr__( 'Source', 'authica' ) . '">' . ( $is_brute ? esc_html__( 'Brute Force Protection', 'authica' ) : esc_html__( 'Manual / Import', 'authica' ) ) . '</td>';
					echo '<td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">' . esc_html( $added_str ) . '</td>';
					echo '<td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">' . esc_html( $expires_str ) . '</td>';
				} elseif ( $is_edit ) {
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check">' . authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-check', __( 'Select row', 'authica' ), true ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled authica-ipr-table-textbox-shell authica-ipr-table-textbox-shell--entry" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-ui-textbox-30 authica-is-disabled authica-ipr-table-textbox authica-ipr-table-textbox--entry" data-authica-ui-token="authica-ui-textbox-30-disabled" data-authica-list="' . esc_attr( $textarea_id ) . '" value="" placeholder="' . esc_attr__( 'Enter IP address...', 'authica' ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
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

					echo '<td class="authica-ipr-col-check">' . authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-check', __( 'Select row', 'authica' ), true ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
					$country_prefix = authica_demo_ipr_render_country_prefix( $ip, $country_map );
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield' . ( '' !== $country_prefix ? ' has-country' : '' ) . '">' . wp_kses( $country_prefix, array( 'span' => array( 'class' => true, 'aria-hidden' => true ) ) ) . '<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled authica-ipr-table-textbox-shell authica-ipr-table-textbox-shell--entry" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-stealth-input authica-ui-textbox-30 authica-is-disabled authica-ipr-table-textbox authica-ipr-table-textbox--entry" data-authica-ui-token="authica-ui-textbox-30-disabled" data-authica-list="' . esc_attr( $textarea_id ) . '" value="' . esc_attr( $ip ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
					echo '<td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">' . esc_html( $added_str ) . '</td>';
					echo '<td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">' . esc_html( $expires_str ) . '</td>';
				} elseif ( $is_edit ) {
					echo '<td class="authica-ipr-col-check">' . authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-check', __( 'Select row', 'authica' ), true ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled authica-ipr-table-textbox-shell authica-ipr-table-textbox-shell--entry" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-stealth-input authica-ui-textbox-30 authica-is-disabled authica-ipr-table-textbox authica-ipr-table-textbox--entry" data-authica-ui-token="authica-ui-textbox-30-disabled" data-authica-list="' . esc_attr( $textarea_id ) . '" value="" placeholder="' . esc_attr__( 'Enter IP address...', 'authica' ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
					echo '<td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">&nbsp;</td>';
				} else {
					echo '<td class="authica-ipr-col-check">&nbsp;</td>';
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Added on', 'authica' ) . '">&nbsp;</td><td data-colname="' . esc_attr__( 'Auto-expires', 'authica' ) . '">&nbsp;</td>';
				}
			} else {
				if ( $is_filled ) {
					$pattern = (string) $entries[ $i ]['pattern'];
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check">';
					echo authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-check', __( 'Select row', 'authica' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
					echo '</td>';
					$country_prefix = authica_demo_ipr_render_country_prefix( $pattern, $country_map );
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield' . ( '' !== $country_prefix ? ' has-country' : '' ) . '">' . wp_kses( $country_prefix, array( 'span' => array( 'class' => true, 'aria-hidden' => true ) ) ) . '<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled authica-ipr-table-textbox-shell authica-ipr-table-textbox-shell--entry" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-ui-textbox-30 authica-is-disabled authica-ipr-table-textbox authica-ipr-table-textbox--entry" data-authica-ui-token="authica-ui-textbox-30-disabled" data-authica-list="' . esc_attr( $textarea_id ) . '" value="' . esc_attr( $pattern ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
				} elseif ( $is_edit ) {
					echo '<td class="authica-ipr-col-actions authica-ipr-col-check">' . authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-check', __( 'Select row', 'authica' ), true ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup.
					echo '<td data-colname="' . esc_attr__( 'IP / CIDR', 'authica' ) . '"><div class="authica-ipr-ipfield"><span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled authica-ipr-table-textbox-shell authica-ipr-table-textbox-shell--entry" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" class="authica-deny-input authica-ui-textbox-30 authica-is-disabled authica-ipr-table-textbox authica-ipr-table-textbox--entry" data-authica-ui-token="authica-ui-textbox-30-disabled" data-authica-list="' . esc_attr( $textarea_id ) . '" value="" placeholder="' . esc_attr__( 'Enter IP address...', 'authica' ) . '" disabled="disabled" aria-disabled="true" /></span></div></td>';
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

	$back_url                   = admin_url( 'admin.php?page=authica-dashboard' );
	$page_base                  = admin_url( 'admin.php?page=authica-ip_restriction' );
	$authica_documentation_urls = array(
		'settings' => 'https://authica.net/ip-settings/',
		'allow'    => 'https://authica.net/ip-allow-list/',
		'deny'     => 'https://authica.net/ip-deny-list/',
		'stealth'  => 'https://authica.net/ip-404-list/',
	);
	$authica_documentation_url  = isset( $authica_documentation_urls[ $tab ] ) ? $authica_documentation_urls[ $tab ] : $authica_documentation_urls['settings'];
	$skip_preload               = '1' === (string) filter_input( INPUT_GET, 'authica_skip_preload', FILTER_UNSAFE_RAW );

	$policy_current = (string) get_option( 'authica_ip_default_policy', 'allow' );
	$policy_options = array(
		'allow' => __( 'Allow (block only IPs in the deny list)', 'authica' ),
		'deny'  => __( 'Deny (allow only IPs in the allow list)', 'authica' ),
	);

	$enabled_demo = ( 1 === (int) get_option( 'authica_ip_restriction_enabled', 0 ) );
	$enabled_checkbox_token = $enabled_demo ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';

	$apply_login  = ( 1 === (int) get_option( 'authica_ip_apply_login', 1 ) );
	$apply_admin  = ( 1 === (int) get_option( 'authica_ip_apply_admin', 0 ) );
	$apply_xmlrpc = ( 1 === (int) get_option( 'authica_ip_apply_xmlrpc', 1 ) );
	$apply_rest   = ( 1 === (int) get_option( 'authica_ip_apply_rest', 1 ) );

	$apply_login_token  = $apply_login ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
	$apply_admin_token  = $apply_admin ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
	$apply_xmlrpc_token = $apply_xmlrpc ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
	$apply_rest_token   = $apply_rest ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';

	$block_message_value = (string) get_option(
		'authica_ip_generic_message',
		__( 'Access from your IP address has been restricted.', 'authica' )
	);

	$pagesize_options = array(
		'10'  => '10',
		'50'  => '50',
		'100' => '100',
		'250' => '250',
		'500' => '500',
	);

	$wrapper_classes = array(
		'wrap',
		'authica-admin-wrap',
		'authica-saas-admin',
		'authica-ui-scope',
		'authica-saas-page',
		'authica-saas-page--ip-restriction',
		'authica-saas-page--demo',
		'is-free',
	);

	if ( ! $skip_preload ) {
		$wrapper_classes[] = 'authica-dashboard-preload';
	}
	?>
	<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
		<div class="authica-ip-restriction-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'IP Restriction', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-ip-restriction-pagehead__subtitle"><?php esc_html_e( 'Control who can access your login, admin area, and API endpoints based on IP address rules.', 'authica' ); ?></p>
				<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-ip-restriction-pagehead__callout' ) ) ); ?>
			</div>
			<div class="authica-ip-restriction-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-ip-restriction-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( $authica_documentation_url ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-ip-restriction-back-button' ) ) ); ?>" href="<?php echo esc_url( $back_url ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span></a>
			</div>
		</div>

		<div class="authica-ip-restriction-tabs-row">
			<div class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-ip-restriction-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-token="authica-ui-tabs-46">
				<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'settings', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" class="authica-ui-tabs__item<?php echo 'settings' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'settings' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--desktop"><?php esc_html_e( 'Settings', 'authica' ); ?></span><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--mobile"><?php esc_html_e( 'Settings', 'authica' ); ?></span></span></a>
				<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'allow', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" class="authica-ui-tabs__item<?php echo 'allow' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'allow' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--desktop"><?php esc_html_e( 'Allow List', 'authica' ); ?></span><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--mobile"><?php esc_html_e( 'Allow', 'authica' ); ?></span></span></a>
				<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'deny', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" class="authica-ui-tabs__item<?php echo 'deny' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'deny' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--desktop"><?php esc_html_e( 'Deny List', 'authica' ); ?></span><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--mobile"><?php esc_html_e( 'Deny', 'authica' ); ?></span></span></a>
				<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'stealth', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" class="authica-ui-tabs__item<?php echo 'stealth' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'stealth' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--desktop"><?php esc_html_e( 'Stealth 404 List', 'authica' ); ?></span><span class="authica-ip-restriction-tab-label authica-ip-restriction-tab-label--mobile"><?php esc_html_e( 'Stealth 404', 'authica' ); ?></span></span></a>
			</div>
		</div>

		<div class="authica-ip-restriction-stack">
			<?php if ( 'settings' === $tab ) : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-ip-restriction-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-ip-restriction-card__head">
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Core Settings', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-card__intro' ) ) ); ?>"><?php esc_html_e( 'IP Restriction & Allow / Deny Rules let you control who can access your login, admin area, and API endpoints based on their IP address. Allow List entries represent explicit trusted membership. Deny List entries are always blocked. Default Policy controls unknown IPs.', 'authica' ); ?></p>
						</div>

						<div class="authica-ip-restriction-field authica-ip-restriction-field--toggle">
							<div class="authica-ip-restriction-field__label-wrap">
								<label for="authica_ip_restriction_enabled" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ip-restriction-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable IP Restriction', 'authica' ); ?></label>
							</div>
							<div class="authica-ip-restriction-field__control">
								<div class="authica-ip-restriction-toggle-row">
									<label class="<?php echo esc_attr( authica_ui_token_class( $enabled_checkbox_token, array( 'authica-ip-restriction-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $enabled_checkbox_token ); ?>">
										<input type="checkbox" id="authica_ip_restriction_enabled" disabled="disabled" aria-disabled="true" <?php checked( $enabled_demo ); ?> />
										<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
										<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable IP Restriction', 'authica' ); ?></span>
									</label>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ip-restriction-field__help', 'authica-ip-restriction-field__help--inline' ) ) ); ?>"><?php esc_html_e( 'When enabled, Authica will check the visitor IP before allowing access to protected areas.', 'authica' ); ?></p>
								</div>
								<?php if ( ! empty( $current_ip ) ) : ?>
									<div class="authica-ip-restriction-currentip">
										<strong class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'Your current IP:', 'authica' ); ?></strong>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-currentip__value' ) ) ); ?>"><?php echo esc_html( $current_ip ); ?></span>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ipr-statusline' ) ) ); ?>"><?php echo $is_in_allow_list ? esc_html__( '(In Allow List)', 'authica' ) : esc_html__( '(Not in Allow List)', 'authica' ); ?></span>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ipr-statusline' ) ) ); ?>"><?php echo $is_allowed_by_policy ? esc_html__( '(Access allowed)', 'authica' ) : esc_html__( '(Access blocked)', 'authica' ); ?></span>
									</div>
									<div class="authica-ipr-current-actions authica-ui-elements-button-scope">
										<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-add-current-ip', 'authica-is-disabled' ) ) ); ?>" data-current-ip="<?php echo esc_attr( $current_ip ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Add my current IP', 'authica' ); ?></span></button>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<div class="authica-ip-restriction-field">
							<div class="authica-ip-restriction-field__label-wrap">
								<label for="authica_ip_default_policy" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ip-restriction-field__label' ) ) ); ?>"><?php esc_html_e( 'Default Policy for Unknown IPs', 'authica' ); ?></label>
							</div>
							<div class="authica-ip-restriction-field__control">
								<?php authica_ip_restriction_render_selectbox( array( 'name' => 'authica_ip_default_policy_demo', 'options' => $policy_options, 'current' => $policy_current, 'disabled' => true, 'include_native_select' => true, 'native_select_class' => 'authica-ip-restriction-policy-select-native', 'menu_id' => 'authica-ip-restriction-policy-select-demo', 'wrapper_classes' => array( 'authica-ip-restriction-policy-select' ) ) ); ?>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ip-restriction-field__help' ) ) ); ?>"><?php esc_html_e( 'Choose what happens when an IP address is not listed in either the allow or deny list.', 'authica' ); ?></p>
							</div>
						</div>

							<div class="authica-ip-restriction-field">
								<div class="authica-ip-restriction-field__label-wrap">
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ip-restriction-field__label' ) ) ); ?>"><?php esc_html_e( 'Apply Restrictions To', 'authica' ); ?></span>
								</div>
								<div class="authica-ip-restriction-field__control">
									<div class="authica-ip-restriction-checklist">
										<div class="authica-ip-restriction-checklist__item">
											<label class="<?php echo esc_attr( authica_ui_token_class( $apply_login_token, array( 'authica-ip-restriction-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $apply_login_token ); ?>">
												<input type="checkbox" disabled="disabled" aria-disabled="true" <?php checked( $apply_login ); ?> />
												<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
												<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Login form (wp-login.php & Authica login preview)', 'authica' ); ?></span>
											</label>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-checklist__text' ) ) ); ?>"><?php esc_html_e( 'Login form (wp-login.php & Authica login preview)', 'authica' ); ?></span>
										</div>
										<div class="authica-ip-restriction-checklist__item">
											<label class="<?php echo esc_attr( authica_ui_token_class( $apply_admin_token, array( 'authica-ip-restriction-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $apply_admin_token ); ?>">
												<input type="checkbox" disabled="disabled" aria-disabled="true" <?php checked( $apply_admin ); ?> />
												<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
												<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Admin area (wp-admin)', 'authica' ); ?></span>
											</label>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-checklist__text' ) ) ); ?>"><?php esc_html_e( 'Admin area (wp-admin)', 'authica' ); ?></span>
										</div>
										<div class="authica-ip-restriction-checklist__item">
											<label class="<?php echo esc_attr( authica_ui_token_class( $apply_xmlrpc_token, array( 'authica-ip-restriction-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $apply_xmlrpc_token ); ?>">
												<input type="checkbox" disabled="disabled" aria-disabled="true" <?php checked( $apply_xmlrpc ); ?> />
												<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
												<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'XML-RPC login endpoints', 'authica' ); ?></span>
											</label>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-checklist__text' ) ) ); ?>"><?php esc_html_e( 'XML-RPC login endpoints', 'authica' ); ?></span>
										</div>
										<div class="authica-ip-restriction-checklist__item">
											<label class="<?php echo esc_attr( authica_ui_token_class( $apply_rest_token, array( 'authica-ip-restriction-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $apply_rest_token ); ?>">
												<input type="checkbox" disabled="disabled" aria-disabled="true" <?php checked( $apply_rest ); ?> />
												<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
												<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'REST API authentication endpoints', 'authica' ); ?></span>
											</label>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-checklist__text' ) ) ); ?>"><?php esc_html_e( 'REST API authentication endpoints', 'authica' ); ?></span>
										</div>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ip-restriction-field__help' ) ) ); ?>"><?php esc_html_e( 'Select where Authica should enforce IP rules.', 'authica' ); ?></p>
								</div>
							</div>

						<div class="authica-ip-restriction-field">
							<div class="authica-ip-restriction-field__label-wrap">
								<label for="authica_ip_generic_message_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ip-restriction-field__label' ) ) ); ?>"><?php esc_html_e( 'Block Message', 'authica' ); ?></label>
							</div>
							<div class="authica-ip-restriction-field__control authica-ip-restriction-field__control--wide">
								<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled"><span class="authica-ui-textbox-value authica-is-disabled" role="textbox" aria-disabled="true"><?php echo esc_html( $block_message_value ); ?></span></span>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ip-restriction-field__help' ) ) ); ?>"><?php esc_html_e( 'This message is shown to blocked visitors instead of revealing details about your IP rules.', 'authica' ); ?></p>
							</div>
						</div>
					</div>
				</section>

				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-ip-restriction-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-ip-restriction-card__head">
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'IP Syntax & Evaluation Order', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-card__intro' ) ) ); ?>"><?php esc_html_e( 'Authica processes IP rules in the following order:', 'authica' ); ?></p>
						</div>
						<ol class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted' ) ); ?> authica-ipr-ol">
							<li><?php esc_html_e( 'If IP restriction is disabled, no IP checks are applied.', 'authica' ); ?></li>
							<li><?php esc_html_e( 'If the visitor IP matches the deny list, access is blocked.', 'authica' ); ?></li>
							<li><?php esc_html_e( 'If the visitor IP matches the allow list, access is granted.', 'authica' ); ?></li>
							<li><?php esc_html_e( 'If the IP matches neither list, the default policy is applied.', 'authica' ); ?></li>
						</ol>
						<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted' ) ); ?>"><?php esc_html_e( 'Both IPv4 and IPv6 are supported. Use CIDR notation for ranges (e.g. 203.0.113.0/24 or 2001:db8::/48).', 'authica' ); ?></p>
					</div>
				</section>

			<?php elseif ( 'allow' === $tab ) : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-ip-restriction-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-ip-restriction-card__head">
							<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Allow List', 'authica' ); ?></h2>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-card__intro' ) ) ); ?>">
								<?php if ( ! empty( $current_ip ) ) : ?>
									<?php $policy = get_option( 'authica_ip_default_policy', 'allow' ); ?>
									<?php if ( 'deny' === $policy ) : ?>
										<?php
										/* translators: %s: the visitor's detected current IP address. */
										printf( esc_html__( 'Your current IP appears to be %s. Make sure it stays allowed.', 'authica' ), esc_html( $current_ip ) );
										?>
									<?php else : ?>
										<?php
										/* translators: %s: the visitor's detected current IP address. */
										printf( esc_html__( 'Your current IP appears to be %s. Make sure it stays allowed if you switch the default policy to “Deny”.', 'authica' ), esc_html( $current_ip ) );
										?>
									<?php endif; ?>
									<br />
								<?php endif; ?>
								<?php esc_html_e( 'Type directly into the table. A new empty row appears automatically. Use Save Changes to apply.', 'authica' ); ?>
								<br />
								<?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?>
							</p>
						</div>
						<div class="authica-ipr-toolbar authica-ipr-toolbar--top authica-ui-elements-button-scope" data-table="authica-allow-meta-table">
							<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-addrow', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-plus-alt2"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span></button>
							<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-delrows', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-trash"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span></button>
						</div>
						<div class="authica-ip-restriction-table-shell authica-ui-table-shell authica-is-disabled">
							<table id="authica-allow-meta-table" class="authica-ui-table authica-ipr-table authica-ipr-table--allow authica-is-disabled">
								<thead><tr><th class="authica-ipr-col-check"><?php echo authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-headcheck', __( 'Select all', 'authica' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup. ?></th><th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th></tr></thead>
								<tbody><?php authica_demo_ipr_render_fixed_rows( $allow_rows, 50, 2, 'authica_ip_allow_list', array( 'country_map' => $allow_country_map ) ); ?></tbody>
							</table>
						</div>
						<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-allow-meta-table"><div class="authica-ipr-toolbar__right" data-table="authica-allow-meta-table"><label class="authica-ipr-pagesize-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pagesize-label' ) ) ); ?>"><?php esc_html_e( 'Show', 'authica' ); ?></span><?php authica_ip_restriction_render_selectbox( array( 'options' => $pagesize_options, 'current' => '50', 'disabled' => true, 'include_native_select' => true, 'native_select_class' => 'authica-ipr-pagesize', 'menu_id' => 'authica-ipr-allow-pagesize-menu-demo', 'wrapper_classes' => array( 'authica-ipr-pagesize-select' ) ) ); ?></label><div class="authica-ipr-nav authica-ui-elements-button-scope"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-prev', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pageinfo' ) ) ); ?>">1/<?php echo esc_html( authica_demo_ipr_get_preview_page_count( count( $allow_rows ), 50 ) ); ?></span><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-next', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button></div></div></div>
						<textarea id="authica_ip_allow_list" name="authica_ip_allow_list" rows="8" cols="50" class="authica-ipr-hidden" hidden aria-hidden="true" tabindex="-1" disabled="disabled" aria-disabled="true"><?php echo esc_textarea( $allow_raw ); ?></textarea>
						<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ipr-tip' ) ) ); ?>"><?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?></p>
					</div>
				</section>

			<?php elseif ( 'deny' === $tab ) : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-ip-restriction-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-ip-restriction-card__head"><h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Deny List', 'authica' ); ?></h2><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-card__intro' ) ) ); ?>"><?php esc_html_e( 'IPs and CIDR ranges in the deny list are always blocked, regardless of the default policy. Manual / Import entries will not be removed automatically.', 'authica' ); ?><br /><?php esc_html_e( 'Type directly into the table. A new empty row appears automatically. Use Save Changes to apply.', 'authica' ); ?><br /><?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?></p></div>
						<div class="authica-ipr-toolbar authica-ipr-toolbar--top authica-ui-elements-button-scope" data-table="authica-deny-meta-table"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-addrow', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-plus-alt2"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span></button><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-delrows', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-trash"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span></button></div>
						<div class="authica-ip-restriction-table-shell authica-ui-table-shell authica-is-disabled"><table id="authica-deny-meta-table" class="authica-ui-table authica-ipr-table authica-deny-meta-table authica-is-disabled" data-manual-label="<?php echo esc_attr__( 'Manual / Import', 'authica' ); ?>"><thead><tr><th class="authica-ipr-col-check"><?php echo authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-headcheck', __( 'Select all', 'authica' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup. ?></th><th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th><th><?php esc_html_e( 'Source', 'authica' ); ?></th><th><?php esc_html_e( 'Added on', 'authica' ); ?></th><th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th></tr></thead><tbody><?php $deny_rows = array(); if ( ! empty( $deny_patterns ) ) { foreach ( $deny_patterns as $pattern ) { $pattern = trim( (string) $pattern ); if ( '' === $pattern ) { continue; } $deny_rows[ $pattern ] = array( 'source' => ( isset( $brute_meta[ $pattern ] ) && is_array( $brute_meta[ $pattern ] ) ) ? 'brute' : 'manual', 'added' => ( isset( $brute_meta[ $pattern ]['added'] ) ) ? (int) $brute_meta[ $pattern ]['added'] : 0, ); } } authica_demo_ipr_render_fixed_rows( $deny_rows, 50, 5, 'authica_ip_deny_list', array( 'retention_hours' => $retention_hours, 'country_map' => $deny_country_map ) ); ?></tbody></table></div>
						<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-deny-meta-table"><div class="authica-ipr-toolbar__right" data-table="authica-deny-meta-table"><label class="authica-ipr-pagesize-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pagesize-label' ) ) ); ?>"><?php esc_html_e( 'Show', 'authica' ); ?></span><?php authica_ip_restriction_render_selectbox( array( 'options' => $pagesize_options, 'current' => '50', 'disabled' => true, 'include_native_select' => true, 'native_select_class' => 'authica-ipr-pagesize', 'menu_id' => 'authica-ipr-deny-pagesize-menu-demo', 'wrapper_classes' => array( 'authica-ipr-pagesize-select' ) ) ); ?></label><div class="authica-ipr-nav authica-ui-elements-button-scope"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-prev', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pageinfo' ) ) ); ?>">1/<?php echo esc_html( authica_demo_ipr_get_preview_page_count( count( $deny_patterns ), 50 ) ); ?></span><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-next', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button></div></div></div>
						<textarea id="authica_ip_deny_list" name="authica_ip_deny_list" rows="8" cols="50" class="authica-ipr-hidden" hidden aria-hidden="true" tabindex="-1" disabled="disabled" aria-disabled="true"><?php echo esc_textarea( $deny_raw ); ?></textarea>
						<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ipr-tip' ) ) ); ?>"><?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?></p>
					</div>
				</section>

			<?php else : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-ip-restriction-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-ip-restriction-card__head"><h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Stealth 404 List', 'authica' ); ?></h2><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ip-restriction-card__intro' ) ) ); ?>"><?php esc_html_e( 'These IPs are temporarily protected by Stealth 404. They are not part of the deny list and will automatically clear after the Stealth 404 duration.', 'authica' ); ?><br /><?php esc_html_e( 'Type directly into the table. A new empty row appears automatically. Use Save Changes to apply.', 'authica' ); ?><br /><?php esc_html_e( 'Examples: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.', 'authica' ); ?></p></div>
						<div class="authica-ipr-toolbar authica-ipr-toolbar--top authica-ui-elements-button-scope" data-table="authica-stealth-table"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-addrow', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-plus-alt2"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span></button><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-ipr-delrows', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-trash"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span></button></div>
						<div class="authica-ip-restriction-table-shell authica-ui-table-shell authica-is-disabled"><table id="authica-stealth-table" class="authica-ui-table authica-ipr-table authica-is-disabled"><thead><tr><th class="authica-ipr-col-check"><?php echo authica_demo_ip_restriction_render_table_checkbox( 'authica-ipr-headcheck', __( 'Select all', 'authica' ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup. ?></th><th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th><th><?php esc_html_e( 'Added on', 'authica' ); ?></th><th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th></tr></thead><tbody><?php authica_demo_ipr_render_fixed_rows( $stealth_rows, 50, 4, 'authica_ip_stealth_list', array( 'stealth' => true, 'default_hours' => $default_hours, 'country_map' => $stealth_country_map ) ); ?></tbody></table></div>
						<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-stealth-table"><div class="authica-ipr-toolbar__right" data-table="authica-stealth-table"><label class="authica-ipr-pagesize-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pagesize-label' ) ) ); ?>"><?php esc_html_e( 'Show', 'authica' ); ?></span><?php authica_ip_restriction_render_selectbox( array( 'options' => $pagesize_options, 'current' => '50', 'disabled' => true, 'include_native_select' => true, 'native_select_class' => 'authica-ipr-pagesize', 'menu_id' => 'authica-ipr-stealth-pagesize-menu-demo', 'wrapper_classes' => array( 'authica-ipr-pagesize-select' ) ) ); ?></label><div class="authica-ipr-nav authica-ui-elements-button-scope"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-prev', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pageinfo' ) ) ); ?>">1/<?php echo esc_html( authica_demo_ipr_get_preview_page_count( count( $stealth_rows ), 50 ) ); ?></span><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-next', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button></div></div></div>
						<textarea id="authica_ip_stealth_list" name="authica_ip_stealth_list" rows="8" cols="50" class="authica-ipr-hidden" hidden aria-hidden="true" tabindex="-1" disabled="disabled" aria-disabled="true"><?php echo esc_textarea( implode( "\n", array_keys( $stealth_rows ) ) ); ?></textarea>
						<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ipr-tip' ) ) ); ?>"><?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?></p>
					</div>
				</section>
			<?php endif; ?>
		</div>


		<div class="authica-ip-restriction-cta authica-ui-elements-button-scope authica-ui-cta-pair">
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-ip-restriction-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span></a>
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-ip-restriction-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span></a>
		</div>
	</div>
	<?php
}