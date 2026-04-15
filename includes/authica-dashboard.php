<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


$authica_ui_dev_library = __DIR__ . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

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

		// Allow Pro add-on / license SDK to override without touching options.
		return (string) apply_filters( 'authica_license_plan', $plan );
	}
}

if ( ! function_exists( 'authica_whitelabel_enabled' ) ) {
	function authica_whitelabel_enabled(): bool {
		$wl = (bool) get_option( 'authica_whitelabel', false );

		// Auto-enable for Agency Pro.
		if ( ! $wl && authica_is_pro_active() && authica_get_license_plan() === 'agency' ) {
			$wl = true;
		}

		return (bool) apply_filters( 'authica_whitelabel_enabled', $wl );
	}
}

/**
 * Upgrade link helper for "Available in Pro." replacements.
 * Defaults to your internal Pricing page, but can be overridden by filters.
 */
if ( ! function_exists( 'authica_saas_get_upgrade_link_html' ) ) {
	function authica_saas_get_upgrade_link_html(): string {
		$url   = (string) apply_filters( 'authica_pro_upgrade_url', admin_url( 'admin.php?page=authica-pricing' ) );
		$label = (string) apply_filters( 'authica_pro_upgrade_label', __( 'Upgrade to Pro →', 'authica' ) );

		return sprintf(
			'<a class="authica-saas-prolink" href="%s">%s</a>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
}

/**
 * Safe renderer for card lines.
 * - Plain text lines are escaped.
 * - Upgrade link lines (or any line containing an <a>) are sanitized via wp_kses.
 */
if ( ! function_exists( 'authica_saas_render_card_line' ) ) {
	function authica_saas_render_card_line( string $line ): void {
		$line = trim( $line );

		if ( '' === $line ) {
			return;
		}

		if ( false !== strpos( $line, '<a' ) ) {
			echo wp_kses(
				$line,
				array(
					'a' => array(
						'href'       => true,
						'class'      => true,
						'target'     => true,
						'rel'        => true,
						'aria-label' => true,
					),
				)
			);
			return;
		}

		echo esc_html( $line );
	}
}


if ( ! function_exists( 'authica_dashboard_ui_token_class' ) ) {
	function authica_dashboard_ui_token_class( string $token, array $extra_classes = array(), array $prepend_classes = array() ): string {
		if ( function_exists( 'authica_ui_token_class' ) ) {
			return authica_ui_token_class( $token, $extra_classes, $prepend_classes );
		}

		$classes = array_merge( $prepend_classes, array( $token ), $extra_classes );
		$classes = array_map( 'trim', $classes );
		$classes = array_filter( $classes );
		$classes = array_unique( $classes );

		return implode( ' ', $classes );
	}
}



if ( ! function_exists( 'authica_dashboard_card_token' ) ) {
	function authica_dashboard_card_token( string $accent = 'plain' ): string {
		switch ( $accent ) {
			case 'is-green':
				return 'authica-ui-card-status-g';
			case 'is-red':
				return 'authica-ui-card-status-r';
			case 'is-neutral':
				return 'authica-ui-card-status-y';
			case 'is-muted':
			case 'plain':
			default:
				return 'authica-ui-card-regular';
		}
	}
}

if ( ! function_exists( 'authica_dashboard_card_class' ) ) {
	function authica_dashboard_card_class( string $accent = 'plain', array $extra_classes = array() ): string {
		return authica_dashboard_ui_token_class( authica_dashboard_card_token( $accent ), $extra_classes, array( 'authica-dashboard-card' ) );
	}
}

if ( ! function_exists( 'authica_dashboard_render_pill' ) ) {
	function authica_dashboard_render_pill( string $token_class, string $label ): void {
		$classes = array( 'authica-ui-pill' );

		if ( false !== strpos( $token_class, 'primary' ) ) {
			$classes[] = 'authica-ui-pill--primary';
		} else {
			$classes[] = 'authica-ui-pill--secondary';
		}
		?>
		<span class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<span class="authica-ui-pill__label"><?php echo esc_html( $label ); ?></span>
		</span>
		<?php
	}
}

if ( ! function_exists( 'authica_dashboard_render_selectbox' ) ) {
	/**
	 * @param array<string, mixed> $args Selectbox config.
	 */
	function authica_dashboard_render_selectbox( array $args ): void {
		if ( ! function_exists( 'authica_ui_render_selectbox' ) ) {
			return;
		}

		authica_ui_render_selectbox(
			array(
				'token_class'           => 'authica-ui-selectbox-30',
				'name'                  => isset( $args['name'] ) ? (string) $args['name'] : '',
				'current'               => isset( $args['current'] ) ? (string) $args['current'] : '',
				'options'               => isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : array(),
				'menu_id'               => isset( $args['menu_id'] ) ? (string) $args['menu_id'] : '',
				'include_native_select' => true,
				'select_data_attr'      => isset( $args['select_data_attr'] ) ? (string) $args['select_data_attr'] : '',
				'wrapper_data_attr'     => isset( $args['wrapper_data_attr'] ) ? (string) $args['wrapper_data_attr'] : '',
				'wrapper_classes'       => array( 'authica-dashboard-select' ),
			)
		);
	}
}

if ( ! function_exists( 'authica_dashboard_render_numberbox' ) ) {
	/**
	 * @param array<string, mixed> $args Numberbox config.
	 */
	function authica_dashboard_render_numberbox( array $args ): void {
		if ( ! function_exists( 'authica_ui_render_numberbox' ) ) {
			return;
		}

		authica_ui_render_numberbox(
			array(
				'token_class'     => 'authica-ui-numberbox-30',
				'name'            => isset( $args['name'] ) ? (string) $args['name'] : '',
				'value'           => isset( $args['value'] ) ? (string) (int) $args['value'] : '0',
				'min'             => isset( $args['min'] ) ? (string) (int) $args['min'] : '0',
				'max'             => isset( $args['max'] ) ? (string) (int) $args['max'] : '48',
				'step'            => isset( $args['step'] ) ? (string) (int) $args['step'] : '1',
				'id'              => isset( $args['id'] ) ? (string) $args['id'] : '',
				'data_attr_name'  => isset( $args['data_attr_name'] ) ? (string) $args['data_attr_name'] : '',
				'data_attr_value' => isset( $args['data_attr_value'] ) ? (string) $args['data_attr_value'] : '',
				'wrapper_classes' => array( 'authica-dashboard-numberbox' ),
			)
		);
	}
}


if ( ! function_exists( 'authica_dashboard_security_reports_widget_enabled' ) ) {
	function authica_dashboard_security_reports_widget_enabled(): bool {
		return (bool) get_option( 'authica_dashboard_security_reports_widget', 0 );
	}
}

if ( ! function_exists( 'authica_dashboard_activity_widget_enabled' ) ) {
	function authica_dashboard_activity_widget_enabled(): bool {
		return (bool) get_option( 'authica_dashboard_activity_widget', 0 );
	}
}

if ( ! function_exists( 'authica_dashboard_widget_order_allowed' ) ) {
	function authica_dashboard_widget_order_allowed(): array {
		return array( 'reports', 'turnstile', 'activity' );
	}
}

if ( ! function_exists( 'authica_dashboard_normalize_widget_order' ) ) {
	function authica_dashboard_normalize_widget_order( string $raw_order ): array {
		$allowed = authica_dashboard_widget_order_allowed();
		$legacy  = sanitize_key( $raw_order );

		if ( 'turnstile_first' === $legacy ) {
			$order = array( 'turnstile', 'reports', 'activity' );
		} elseif ( 'reports_first' === $legacy || '' === trim( $raw_order ) ) {
			$order = array( 'reports', 'turnstile', 'activity' );
		} else {
			$order = array();
			foreach ( explode( ',', strtolower( $raw_order ) ) as $widget ) {
				$widget = sanitize_key( (string) $widget );
				if ( in_array( $widget, $allowed, true ) && ! in_array( $widget, $order, true ) ) {
					$order[] = $widget;
				}
			}
		}

		foreach ( $allowed as $widget ) {
			if ( ! in_array( $widget, $order, true ) ) {
				$order[] = $widget;
			}
		}

		return array_values( $order );
	}
}

if ( ! function_exists( 'authica_dashboard_widget_order' ) ) {
	function authica_dashboard_widget_order(): string {
		return implode( ',', authica_dashboard_normalize_widget_order( (string) get_option( 'authica_dashboard_widget_order', 'reports,turnstile,activity' ) ) );
	}
}

if ( ! function_exists( 'authica_dashboard_widget_order_list' ) ) {
	function authica_dashboard_widget_order_list( array $available_widgets = array() ): array {
		$order = authica_dashboard_normalize_widget_order( (string) get_option( 'authica_dashboard_widget_order', 'reports,turnstile,activity' ) );

		if ( empty( $available_widgets ) ) {
			return $order;
		}

		$filtered = array();
		foreach ( $order as $widget ) {
			if ( in_array( $widget, $available_widgets, true ) ) {
				$filtered[] = $widget;
			}
		}

		return array_values( $filtered );
	}
}

add_action(
	'wp_ajax_authica_dashboard_set_widget_order',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized.', 'authica' ) ), 403 );
		}

		check_ajax_referer( 'authica_dashboard_widget_order', 'nonce' );

		$order = isset( $_POST['order'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['order'] ) ) : 'reports,turnstile,activity';
		$order = implode( ',', authica_dashboard_normalize_widget_order( $order ) );

		update_option( 'authica_dashboard_widget_order', $order );

		wp_send_json_success(
			array(
				'order' => $order,
			)
		);
	}
);

if ( ! function_exists( 'authica_dashboard_security_reports_range_label' ) ) {
	function authica_dashboard_security_reports_range_label( string $range ): string {
		switch ( sanitize_key( $range ) ) {
			case '24h':
				return __( 'Last 24 hours', 'authica' );
			case '30d':
				return __( 'Last 30 days', 'authica' );
			case 'all':
				return __( 'All time', 'authica' );
			case '7d':
			default:
				return __( 'Last 7 days', 'authica' );
		}
	}
}

if ( ! function_exists( 'authica_dashboard_get_recent_activity_rows' ) ) {
	function authica_dashboard_get_recent_activity_rows( int $limit = 50 ): array {
		$limit = max( 1, min( 500, $limit ) );

		if ( function_exists( 'authica_logging_get_table_name' ) ) {
			global $wpdb;

			if ( function_exists( 'authica_logging_maybe_install' ) ) {
				authica_logging_maybe_install();
			}

			$cache_key = 'authica_dashboard_recent_activity_rows_' . $limit;
			$cached    = wp_cache_get( $cache_key, 'authica_dashboard' );
			if ( false !== $cached && is_array( $cached ) ) {
				return $cached;
			}

			$table_name_sql = esc_sql( authica_logging_get_table_name() );
			$has_meta       = function_exists( 'authica_logging_has_meta_column' ) && authica_logging_has_meta_column();

			if ( $has_meta ) {
				$sql = $wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Internal table name only (prefix + fixed suffix), escaped for identifier context.
					'SELECT id, event_type, context, user_id, ip, message, meta, created_at FROM ' . $table_name_sql . ' ORDER BY id DESC LIMIT %d',
					$limit
				);
			} else {
				$sql = $wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- Internal table name only (prefix + fixed suffix), escaped for identifier context.
					'SELECT id, event_type, context, user_id, ip, message, created_at FROM ' . $table_name_sql . ' ORDER BY id DESC LIMIT %d',
					$limit
				);
			}

			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,PluginCheck.Security.DirectDB.UnescapedDBParameter -- Dashboard reads the latest Authica log rows directly from the plugin table; result is short-lived object-cache backed.
			$rows = $wpdb->get_results( $sql );
			$rows = is_array( $rows ) ? $rows : array();
			wp_cache_set( $cache_key, $rows, 'authica_dashboard', MINUTE_IN_SECONDS );

			return $rows;
		}

		if ( function_exists( 'authica_logging_get_filtered_rows' ) ) {
			return array_slice( authica_logging_get_filtered_rows( array( 'range' => 'all' ) ), 0, $limit );
		}

		return array();
	}
}

if ( ! function_exists( 'authica_dashboard_extract_ip_token' ) ) {
	function authica_dashboard_extract_ip_token( string $line ): string {
		$trim = trim( $line );
		if ( '' === $trim ) {
			return '';
		}

		$segments = preg_split( '/[\s\|#]+/', $trim );
		$segments = is_array( $segments ) ? $segments : array();

		foreach ( $segments as $segment ) {
			$token = preg_replace( '/\s+/', '', trim( (string) $segment ) );
			if ( '' === $token ) {
				continue;
			}

			if ( filter_var( $token, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) || filter_var( $token, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
				return $token;
			}

			if ( false !== strpos( $token, '/' ) ) {
				$cidr = explode( '/', $token, 2 );
				$net  = isset( $cidr[0] ) ? trim( (string) $cidr[0] ) : '';
				$pref = isset( $cidr[1] ) ? trim( (string) $cidr[1] ) : '';
				if ( '' !== $net && '' !== $pref && ctype_digit( $pref ) ) {
					$pref_num = (int) $pref;
					if ( ( filter_var( $net, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) && $pref_num >= 0 && $pref_num <= 32 ) || ( filter_var( $net, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) && $pref_num >= 0 && $pref_num <= 128 ) ) {
						return $token;
					}
				}
			}
		}

		return '';
	}
}

if ( ! function_exists( 'authica_dashboard_activity_state_maps' ) ) {
	function authica_dashboard_activity_state_maps(): array {
		static $cache = null;

		if ( null !== $cache ) {
			return $cache;
		}

		$cache = array(
			'stealth_meta'    => array(),
			'deny_ip_sources' => array(),
			'allow_exact'     => array(),
			'allow_patterns'  => array(),
		);

		$stealth_meta = get_option( 'authica_stealth_404_meta', array() );
		$stealth_meta = is_array( $stealth_meta ) ? $stealth_meta : array();

		$deny_raw   = (string) get_option( 'authica_ip_deny_list', '' );
		$brute_meta = get_option( 'authica_brute_deny_meta', array() );
		$brute_meta = is_array( $brute_meta ) ? $brute_meta : array();

		if ( '' !== $deny_raw ) {
			foreach ( preg_split( "/\r\n|\r|\n/", $deny_raw ) as $line ) {
				$token = authica_dashboard_extract_ip_token( (string) $line );
				if ( '' !== $token && ( filter_var( $token, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) || filter_var( $token, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) ) {
					$cache['deny_ip_sources'][ $token ] = isset( $brute_meta[ $token ] ) ? 'brute' : 'manual';
				}
			}
		}

		$allow_raw = (string) get_option( 'authica_ip_allow_list', '' );
		if ( '' !== $allow_raw ) {
			foreach ( preg_split( "/\r\n|\r|\n/", $allow_raw ) as $line ) {
				$token = authica_dashboard_extract_ip_token( (string) $line );
				if ( '' === $token ) {
					continue;
				}
				if ( filter_var( $token, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) || filter_var( $token, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
					$cache['allow_exact'][ $token ] = true;
				} elseif ( false !== strpos( $token, '/' ) ) {
					$cache['allow_patterns'][] = $token;
				}
			}
		}

		$cache['stealth_meta'] = $stealth_meta;

		return $cache;
	}
}

if ( ! function_exists( 'authica_dashboard_get_activity_action_label' ) ) {
	function authica_dashboard_get_activity_action_label( string $row_ip ): string {
		$row_ip = preg_replace( '/\s+/', '', trim( $row_ip ) );
		if ( '' === $row_ip ) {
			return '—';
		}

		$is_ip = filter_var( $row_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) || filter_var( $row_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 );
		if ( ! $is_ip ) {
			return '—';
		}

		$maps       = authica_dashboard_activity_state_maps();
		$in_stealth = ! empty( $maps['stealth_meta'] ) && isset( $maps['stealth_meta'][ $row_ip ] );
		$in_deny    = isset( $maps['deny_ip_sources'][ $row_ip ] );
		$in_allow   = isset( $maps['allow_exact'][ $row_ip ] );

		if ( ! $in_stealth && function_exists( 'authica_is_ip_in_active_stealth_404' ) ) {
			$in_stealth = (bool) authica_is_ip_in_active_stealth_404( $row_ip );
		}

		if ( ! $in_allow && ! empty( $maps['allow_patterns'] ) && function_exists( 'authica_ip_restriction_match_pattern' ) ) {
			foreach ( $maps['allow_patterns'] as $pattern ) {
				if ( authica_ip_restriction_match_pattern( $row_ip, $pattern ) ) {
					$in_allow = true;
					break;
				}
			}
		}

		if ( $in_allow ) {
			return __( 'Allow List', 'authica' );
		}

		if ( $in_deny ) {
			return __( 'Deny List', 'authica' );
		}

		if ( $in_stealth ) {
			return __( 'Stealth 404', 'authica' );
		}

		return __( '404 Block', 'authica' );
	}
}

if ( ! function_exists( 'authica_dashboard_security_reports_palette' ) ) {
	function authica_dashboard_security_reports_palette(): array {
		return array(
			'rgba(34, 197, 94, 0.55)',
			'rgba(59, 130, 246, 0.55)',
			'rgba(239, 68, 68, 0.55)',
			'rgba(234, 179, 8, 0.55)',
			'rgba(148, 163, 184, 0.55)',
			'rgba(203, 213, 225, 0.55)',
			'rgba(168, 85, 247, 0.55)',
		);
	}
}

if ( ! function_exists( 'authica_dashboard_security_reports_slice_limit' ) ) {
	function authica_dashboard_security_reports_slice_limit(): int {
		$limit = (int) apply_filters( 'authica_dashboard_security_reports_slice_limit', 7 );

		return max( 1, $limit );
	}
}

if ( ! function_exists( 'authica_dashboard_security_reports_prepare_ranked' ) ) {
	/**
	 * @param array<string, int> $items Raw count map.
	 * @param int                $max_slices Maximum slices to show.
	 * @param callable|null      $label_formatter Optional label formatter.
	 * @param string             $rest_label Rest label.
	 * @param bool               $aggregate_rest Whether remaining entries should be grouped into a single rest slice.
	 * @return array<int, array<string, mixed>>
	 */
	function authica_dashboard_security_reports_prepare_ranked( array $items, int $max_slices = 7, $label_formatter = null, string $rest_label = '', bool $aggregate_rest = true ): array {
		$prepared = array();

		foreach ( $items as $raw_label => $raw_count ) {
			$count = max( 0, (int) $raw_count );
			if ( $count < 1 ) {
				continue;
			}

			$prepared[] = array(
				'raw_label' => (string) $raw_label,
				'count'     => $count,
			);
		}

		if ( count( $prepared ) > $max_slices ) {
			if ( ! $aggregate_rest ) {
				$prepared = array_slice( $prepared, 0, $max_slices );
			} else {
				$kept       = array_slice( $prepared, 0, max( 1, $max_slices - 1 ) );
				$rest_items = array_slice( $prepared, max( 1, $max_slices - 1 ) );
				$rest_total = 0;

				foreach ( $rest_items as $rest_item ) {
					$rest_total += isset( $rest_item['count'] ) ? (int) $rest_item['count'] : 0;
				}

				$prepared = $kept;

				if ( $rest_total > 0 ) {
					$prepared[] = array(
						'label' => '' !== $rest_label ? $rest_label : __( 'The Others', 'authica' ),
						'count' => $rest_total,
					);
				}
			}
		}

		foreach ( $prepared as $index => $slice ) {
			if ( isset( $slice['label'] ) ) {
				$prepared[ $index ]['label'] = (string) $slice['label'];
				unset( $prepared[ $index ]['raw_label'] );
				continue;
			}

			$label = isset( $slice['raw_label'] ) ? (string) $slice['raw_label'] : '';
			if ( is_callable( $label_formatter ) ) {
				$label = (string) call_user_func( $label_formatter, $label );
			}

			$prepared[ $index ]['label'] = $label;
			unset( $prepared[ $index ]['raw_label'] );
		}

		return $prepared;
	}
}

if ( ! function_exists( 'authica_dashboard_security_reports_prepare_timeline' ) ) {
	/**
	 * @param array<string, int> $timeline Timeline buckets from report data.
	 * @param int                $max_slices Maximum slices to show.
	 * @return array<int, array<string, mixed>>
	 */
	function authica_dashboard_security_reports_prepare_timeline( array $timeline, int $max_slices = 7 ): array {
		$prepared = array();

		foreach ( $timeline as $bucket_key => $bucket_count ) {
			$count = max( 0, (int) $bucket_count );
			if ( $count < 1 ) {
				continue;
			}

			$label = gmdate( 'M j', strtotime( (string) $bucket_key . ' UTC' ) );
			$prepared[] = array(
				'label' => $label,
				'count' => $count,
			);
		}

		if ( count( $prepared ) <= $max_slices ) {
			return $prepared;
		}

		return array_slice( $prepared, -$max_slices );
	}
}

if ( ! function_exists( 'authica_dashboard_security_reports_get_focus_slice' ) ) {
	/**
	 * @param array<int, array<string, mixed>> $slices Prepared chart slices.
	 * @return array<string, mixed>
	 */
	function authica_dashboard_security_reports_get_focus_slice( array $slices ): array {
		$focus = array();

		foreach ( $slices as $slice ) {
			$count = isset( $slice['count'] ) ? max( 0, (int) $slice['count'] ) : 0;
			if ( $count < 1 ) {
				continue;
			}

			if ( empty( $focus ) || $count > (int) $focus['count'] ) {
				$focus = array(
					'label' => isset( $slice['label'] ) ? (string) $slice['label'] : '',
					'count' => $count,
				);
			}
		}

		return $focus;
	}
}

if ( ! function_exists( 'authica_dashboard_security_reports_render_chart' ) ) {
	/**
	 * @param array<string, mixed> $args Chart config.
	 */
	function authica_dashboard_security_reports_render_chart( array $args ): void {
		$title          = isset( $args['title'] ) ? (string) $args['title'] : '';
		$slices         = isset( $args['slices'] ) && is_array( $args['slices'] ) ? $args['slices'] : array();
		$empty          = isset( $args['empty'] ) ? (string) $args['empty'] : __( 'No data for this range yet.', 'authica' );
		$palette        = authica_dashboard_security_reports_palette();
		$legend         = array();
		$parts          = array();
		$total          = 0;
		$cursor         = 0.0;
				$center_value        = isset( $args['center_value'] ) ? (string) $args['center_value'] : '';
		$center_label        = isset( $args['center_label'] ) ? (string) $args['center_label'] : '';
		$center_count        = isset( $args['center_count_target'] ) ? max( 0, (int) $args['center_count_target'] ) : null;
		$center_label_count  = isset( $args['center_label_count_target'] ) ? max( 0, (int) $args['center_label_count_target'] ) : null;
		$center_label_prefix = isset( $args['center_label_count_prefix'] ) ? (string) $args['center_label_count_prefix'] : '';
		$center_label_suffix = isset( $args['center_label_count_suffix'] ) ? (string) $args['center_label_count_suffix'] : '';
		$legend_sort         = isset( $args['legend_sort'] ) ? (string) $args['legend_sort'] : '';

		foreach ( $slices as $slice ) {
			$total += isset( $slice['count'] ) ? (int) $slice['count'] : 0;
		}

		if ( 'count_desc' === $legend_sort && count( $slices ) > 1 ) {
			usort(
				$slices,
				static function ( array $left, array $right ): int {
					$left_count  = isset( $left['count'] ) ? (int) $left['count'] : 0;
					$right_count = isset( $right['count'] ) ? (int) $right['count'] : 0;

					if ( $left_count === $right_count ) {
						$left_label  = isset( $left['label'] ) ? (string) $left['label'] : '';
						$right_label = isset( $right['label'] ) ? (string) $right['label'] : '';

						return strnatcasecmp( $left_label, $right_label );
					}

					return $right_count <=> $left_count;
				}
			);
		}

		if ( $total > 0 ) {
			foreach ( array_values( $slices ) as $index => $slice ) {
				$count = isset( $slice['count'] ) ? max( 0, (int) $slice['count'] ) : 0;
				if ( $count < 1 ) {
					continue;
				}

				$color = $palette[ $index % count( $palette ) ];
				$start = $cursor;
				$cursor += ( $count / $total ) * 100;
				$parts[] = sprintf( '%1$s %2$.4f%% %3$.4f%%', $color, $start, min( 100, $cursor ) );
				$legend[] = array(
					'label' => isset( $slice['label'] ) ? (string) $slice['label'] : '',
					'count' => $count,
					'color' => $color,
					'start' => round( $start, 4 ),
					'end'   => round( min( 100, $cursor ), 4 ),
				);
			}
		}

		$fill_style = ! empty( $parts )
			? 'conic-gradient(' . implode( ', ', $parts ) . ')'
			: 'conic-gradient(rgba(var(--authica-ui-secondary-rgb), 0.14) 0 100%)';
		$legend_json = wp_json_encode( $legend );

		if ( '' === $center_value ) {
			$center_value = (string) number_format_i18n( $total );
		}

		if ( '' === $center_label ) {
			$center_label = __( 'Total', 'authica' );
		}
		?>
		<div class="authica-dashboard-reports-panel">
			<div class="authica-dashboard-reports-panel__head">
				<h3 class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-reports-panel__title' ) ) ); ?>"><?php echo esc_html( $title ); ?></h3>
			</div>
			<?php if ( $total > 0 ) : ?>
				<div class="authica-dashboard-reports-panel__body">
					<div class="authica-dashboard-report-donut" data-authica-report-slices="<?php echo esc_attr( $legend_json ); ?>" style="<?php echo esc_attr( '--authica-dashboard-report-fill:' . $fill_style . ';' ); ?>">
						<div class="authica-dashboard-report-donut__center">
							<strong class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-report-donut__value' ) ) ); ?>"<?php echo null !== $center_count ? ' data-authica-count-target="' . esc_attr( (string) $center_count ) . '"' : ''; ?>><?php echo esc_html( $center_value ); ?></strong>
							<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-report-donut__label' ) ) ); ?>"<?php echo null !== $center_label_count ? ' data-authica-count-target="' . esc_attr( (string) $center_label_count ) . '" data-authica-count-prefix="' . esc_attr( $center_label_prefix ) . '" data-authica-count-suffix="' . esc_attr( $center_label_suffix ) . '"' : ''; ?>><?php echo esc_html( $center_label ); ?></span>
						</div>
					</div>
					<ul class="authica-dashboard-report-legend">
						<?php foreach ( $legend as $entry ) : ?>
							<li class="authica-dashboard-report-legend__item">
								<span class="authica-dashboard-report-legend__swatch" style="<?php echo esc_attr( '--authica-dashboard-report-color:' . $entry['color'] . ';' ); ?>" aria-hidden="true"></span>
								<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-report-legend__label' ) ) ); ?>"><?php echo esc_html( $entry['label'] ); ?></span>
								<strong class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-report-legend__count' ) ) ); ?>" data-authica-count-target="<?php echo esc_attr( (string) (int) $entry['count'] ); ?>"><?php echo esc_html( number_format_i18n( (int) $entry['count'] ) ); ?></strong>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php else : ?>
				<p class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-reports-panel__empty' ) ) ); ?>"><?php echo esc_html( $empty ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}

if ( ! function_exists( 'authica_admin_ui_get_preset_palette_map' ) ) {
	function authica_admin_ui_get_preset_palette_map(): array {
		return array(
			'light' => array(
				'default' => array(
					'primary'   => '#ffffff',
					'secondary' => '#0f172a',
					'accent'    => '#2563eb',
				),
				'amber'   => array( 'primary' => '#fff8eb', 'secondary' => '#3f2400', 'accent' => '#f59e0b' ),
				'blue'    => array( 'primary' => '#f4f8ff', 'secondary' => '#0f1f3d', 'accent' => '#2563eb' ),
				'cyan'    => array( 'primary' => '#eefcff', 'secondary' => '#07303a', 'accent' => '#06b6d4' ),
				'emerald' => array( 'primary' => '#f1fdf8', 'secondary' => '#073b2a', 'accent' => '#10b981' ),
				'fuchsia' => array( 'primary' => '#fff4fe', 'secondary' => '#42103c', 'accent' => '#d946ef' ),
				'green'   => array( 'primary' => '#f4fdf4', 'secondary' => '#14371f', 'accent' => '#22c55e' ),
				'indigo'  => array( 'primary' => '#f5f6ff', 'secondary' => '#1c1d5a', 'accent' => '#6366f1' ),
				'lime'    => array( 'primary' => '#fbffe9', 'secondary' => '#314013', 'accent' => '#84cc16' ),
				'orange'  => array( 'primary' => '#fff5ef', 'secondary' => '#47210c', 'accent' => '#f97316' ),
				'pink'    => array( 'primary' => '#fff3f9', 'secondary' => '#4a1631', 'accent' => '#ec4899' ),
			),
			'dark'  => array(
				'default' => array(
					'primary'   => '#111827',
					'secondary' => '#e5eefc',
					'accent'    => '#60a5fa',
				),
				'amber'   => array( 'primary' => '#1f1708', 'secondary' => '#fef3c7', 'accent' => '#f59e0b' ),
				'blue'    => array( 'primary' => '#0f172f', 'secondary' => '#dbeafe', 'accent' => '#3b82f6' ),
				'cyan'    => array( 'primary' => '#091e24', 'secondary' => '#cffafe', 'accent' => '#06b6d4' ),
				'emerald' => array( 'primary' => '#071d16', 'secondary' => '#d1fae5', 'accent' => '#10b981' ),
				'fuchsia' => array( 'primary' => '#231026', 'secondary' => '#fae8ff', 'accent' => '#d946ef' ),
				'green'   => array( 'primary' => '#0f1f14', 'secondary' => '#dcfce7', 'accent' => '#22c55e' ),
				'indigo'  => array( 'primary' => '#151632', 'secondary' => '#e0e7ff', 'accent' => '#818cf8' ),
				'lime'    => array( 'primary' => '#1a2109', 'secondary' => '#ecfccb', 'accent' => '#84cc16' ),
				'orange'  => array( 'primary' => '#23130a', 'secondary' => '#ffedd5', 'accent' => '#f97316' ),
				'pink'    => array( 'primary' => '#27111c', 'secondary' => '#fce7f3', 'accent' => '#ec4899' ),
			),
		);
	}
}

if ( ! function_exists( 'authica_admin_ui_get_defaults' ) ) {
	function authica_admin_ui_get_defaults(): array {
		$presets = authica_admin_ui_get_preset_palette_map();
		$base    = $presets['light']['default'];

		return array(
			'mode'          => 'light',
			'auto_daylight' => 0,
			'preset'        => 'default',
			'primary'       => $base['primary'],
			'secondary'     => $base['secondary'],
			'accent'        => $base['accent'],
			'radius_tl'     => 16,
			'radius_tr'     => 16,
			'radius_br'     => 16,
			'radius_bl'     => 16,
		);
	}
}

if ( ! function_exists( 'authica_admin_ui_normalize_hex' ) ) {
	function authica_admin_ui_normalize_hex( string $hex, string $fallback ): string {
		$hex = trim( $hex );

		if ( preg_match( '/^#?[a-f0-9]{3}$/i', $hex ) ) {
			$hex = ltrim( $hex, '#' );
			return '#' . strtolower( $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2] );
		}

		if ( preg_match( '/^#?[a-f0-9]{6}$/i', $hex ) ) {
			return '#' . strtolower( ltrim( $hex, '#' ) );
		}

		return $fallback;
	}
}

if ( ! function_exists( 'authica_admin_ui_hex_to_rgb' ) ) {
	function authica_admin_ui_hex_to_rgb( string $hex ): array {
		$hex = authica_admin_ui_normalize_hex( $hex, '#000000' );
		$hex = ltrim( $hex, '#' );

		return array(
			hexdec( substr( $hex, 0, 2 ) ),
			hexdec( substr( $hex, 2, 2 ) ),
			hexdec( substr( $hex, 4, 2 ) ),
		);
	}
}

if ( ! function_exists( 'authica_admin_ui_hex_to_rgb_string' ) ) {
	function authica_admin_ui_hex_to_rgb_string( string $hex ): string {
		return implode( ', ', authica_admin_ui_hex_to_rgb( $hex ) );
	}
}

if ( ! function_exists( 'authica_admin_ui_rgba' ) ) {
	function authica_admin_ui_rgba( string $hex, float $opacity ): string {
		$rgb     = authica_admin_ui_hex_to_rgb( $hex );
		$opacity = max( 0, min( 1, $opacity ) );

		return sprintf(
			'rgba(%1$d, %2$d, %3$d, %4$s)',
			$rgb[0],
			$rgb[1],
			$rgb[2],
			rtrim( rtrim( number_format( $opacity, 3, '.', '' ), '0' ), '.' )
		);
	}
}

if ( ! function_exists( 'authica_admin_ui_mix_hex' ) ) {
	function authica_admin_ui_mix_hex( string $base_hex, string $mix_hex, float $ratio ): string {
		$ratio    = max( 0, min( 1, $ratio ) );
		$base_rgb = authica_admin_ui_hex_to_rgb( $base_hex );
		$mix_rgb  = authica_admin_ui_hex_to_rgb( $mix_hex );
		$out      = array();

		for ( $i = 0; $i < 3; $i++ ) {
			$out[ $i ] = (int) round( ( $base_rgb[ $i ] * ( 1 - $ratio ) ) + ( $mix_rgb[ $i ] * $ratio ) );
		}

		return sprintf( '#%02x%02x%02x', $out[0], $out[1], $out[2] );
	}
}

if ( ! function_exists( 'authica_admin_ui_luminance' ) ) {
	function authica_admin_ui_luminance( string $hex ): float {
		$rgb      = authica_admin_ui_hex_to_rgb( $hex );
		$channels = array();

		foreach ( $rgb as $channel ) {
			$channel   /= 255;
			$channels[] = ( $channel <= 0.03928 ) ? ( $channel / 12.92 ) : pow( ( ( $channel + 0.055 ) / 1.055 ), 2.4 );
		}

		return ( 0.2126 * $channels[0] ) + ( 0.7152 * $channels[1] ) + ( 0.0722 * $channels[2] );
	}
}

if ( ! function_exists( 'authica_admin_ui_sanitize_settings' ) ) {
	function authica_admin_ui_sanitize_settings( $raw ): array {
		$defaults        = authica_admin_ui_get_defaults();
		$presets         = authica_admin_ui_get_preset_palette_map();
		$allowed_modes   = array_keys( $presets );
		$allowed_presets = array_keys( $presets['light'] );
		$settings        = is_array( $raw ) ? $raw : array();
		$mode            = isset( $settings['mode'] ) ? sanitize_key( (string) $settings['mode'] ) : $defaults['mode'];
		$preset          = isset( $settings['preset'] ) ? sanitize_key( (string) $settings['preset'] ) : $defaults['preset'];

		if ( ! in_array( $mode, $allowed_modes, true ) ) {
			$mode = $defaults['mode'];
		}

		if ( ! in_array( $preset, $allowed_presets, true ) && 'custom' !== $preset ) {
			$preset = $defaults['preset'];
		}

		$clean = array(
			'mode'          => $mode,
			'auto_daylight' => ! empty( $settings['auto_daylight'] ) ? 1 : 0,
			'preset'        => $preset,
		);

		foreach ( array( 'radius_tl', 'radius_tr', 'radius_br', 'radius_bl' ) as $radius_key ) {
			$clean[ $radius_key ] = isset( $settings[ $radius_key ] ) ? max( 0, min( 48, absint( $settings[ $radius_key ] ) ) ) : $defaults[ $radius_key ];
		}

		if ( 'custom' !== $preset && isset( $presets[ $mode ][ $preset ] ) ) {
			$clean['primary']   = $presets[ $mode ][ $preset ]['primary'];
			$clean['secondary'] = $presets[ $mode ][ $preset ]['secondary'];
			$clean['accent']    = $presets[ $mode ][ $preset ]['accent'];
		} else {
			$clean['primary']   = authica_admin_ui_normalize_hex( isset( $settings['primary'] ) ? (string) $settings['primary'] : $defaults['primary'], $defaults['primary'] );
			$clean['secondary'] = authica_admin_ui_normalize_hex( isset( $settings['secondary'] ) ? (string) $settings['secondary'] : $defaults['secondary'], $defaults['secondary'] );
			$clean['accent']    = authica_admin_ui_normalize_hex( isset( $settings['accent'] ) ? (string) $settings['accent'] : $defaults['accent'], $defaults['accent'] );
		}

		return $clean;
	}
}

if ( ! function_exists( 'authica_admin_ui_get_settings' ) ) {
	function authica_admin_ui_get_settings(): array {
		$stored = get_option( 'authica_admin_ui_settings', array() );
		return authica_admin_ui_sanitize_settings( is_array( $stored ) ? $stored : array() );
	}
}

if ( ! function_exists( 'authica_admin_ui_get_effective_mode' ) ) {
	function authica_admin_ui_get_effective_mode( ?array $settings = null ): string {
		$settings = is_array( $settings ) ? authica_admin_ui_sanitize_settings( $settings ) : authica_admin_ui_get_settings();

		if ( empty( $settings['auto_daylight'] ) ) {
			return ( 'dark' === $settings['mode'] ) ? 'dark' : 'light';
		}

		$timestamp = function_exists( 'current_time' ) ? (int) current_time( 'timestamp' ) : time();
		$hour      = (int) gmdate( 'G', $timestamp );

		return ( $hour >= 7 && $hour < 19 ) ? 'light' : 'dark';
	}
}

if ( ! function_exists( 'authica_admin_ui_get_runtime_tokens' ) ) {
	function authica_admin_ui_get_runtime_tokens( ?array $settings = null ): array {
		$settings        = is_array( $settings ) ? authica_admin_ui_sanitize_settings( $settings ) : authica_admin_ui_get_settings();
		$effective_mode  = authica_admin_ui_get_effective_mode( $settings );
		$primary         = $settings['primary'];
		$secondary       = $settings['secondary'];
		$accent          = $settings['accent'];

		if ( 'custom' !== $settings['preset'] ) {
			$presets = authica_admin_ui_get_preset_palette_map();
			if ( isset( $presets[ $effective_mode ][ $settings['preset'] ] ) ) {
				$primary   = $presets[ $effective_mode ][ $settings['preset'] ]['primary'];
				$secondary = $presets[ $effective_mode ][ $settings['preset'] ]['secondary'];
				$accent    = $presets[ $effective_mode ][ $settings['preset'] ]['accent'];
			}
		}

		$is_dark         = 'dark' === $effective_mode;
		$luma            = authica_admin_ui_luminance( $primary );
		$page_bg         = $is_dark
			? ( ( $luma <= 0.05 ) ? authica_admin_ui_mix_hex( $primary, '#ffffff', 0.20 ) : authica_admin_ui_mix_hex( $primary, '#000000', 0.20 ) )
			: authica_admin_ui_mix_hex( authica_admin_ui_mix_hex( $primary, $accent, 0.10 ), '#000000', 0.15 );
		$elevated        = $is_dark ? authica_admin_ui_mix_hex( $primary, '#ffffff', 0.06 ) : authica_admin_ui_mix_hex( $primary, '#ffffff', 0.24 );
		$shade           = $is_dark ? authica_admin_ui_mix_hex( $primary, '#000000', 0.26 ) : authica_admin_ui_mix_hex( $primary, '#000000', 0.08 );
		$input_bg        = $is_dark ? authica_admin_ui_mix_hex( $primary, '#ffffff', 0.04 ) : authica_admin_ui_mix_hex( $primary, '#ffffff', 0.54 );
		$accent_soft     = authica_admin_ui_mix_hex( $accent, $primary, 0.82 );
		$accent_contrast = authica_admin_ui_luminance( $accent ) > 0.56 ? '#111827' : '#ffffff';
		$control_radius  = (int) round( ( $settings['radius_tl'] + $settings['radius_tr'] + $settings['radius_br'] + $settings['radius_bl'] ) / 4 );

		return array(
			'primary'          => $primary,
			'primary_rgb'      => authica_admin_ui_hex_to_rgb_string( $primary ),
			'primary_elevated' => $elevated,
			'card_shade'       => $shade,
			'secondary'        => $secondary,
			'secondary_rgb'    => authica_admin_ui_hex_to_rgb_string( $secondary ),
			'accent'           => $accent,
			'accent_rgb'       => authica_admin_ui_hex_to_rgb_string( $accent ),
			'accent_soft'      => $accent_soft,
			'accent_contrast'  => $accent_contrast,
			'page_bg'          => $page_bg,
			'input_bg'         => $input_bg,
			'muted'            => authica_admin_ui_rgba( $secondary, $is_dark ? 0.74 : 0.68 ),
			'border'           => authica_admin_ui_rgba( $secondary, $is_dark ? 0.18 : 0.12 ),
			'border_strong'    => authica_admin_ui_rgba( $accent, $is_dark ? 0.34 : 0.26 ),
			'shadow'           => sprintf( '0 2px 5px %s', authica_admin_ui_rgba( '#000000', $is_dark ? 0.26 : 0.10 ) ),
			'control_shadow'   => sprintf( '0 2px 4px %s', authica_admin_ui_rgba( '#000000', $is_dark ? 0.20 : 0.08 ) ),
			'hairline'         => authica_admin_ui_rgba( '#ffffff', $is_dark ? 0.08 : 0.55 ),
			'mode'             => $effective_mode,
			'stored_mode'      => $settings['mode'],
			'auto_daylight'    => ! empty( $settings['auto_daylight'] ) ? 1 : 0,
			'radius_tl'        => $settings['radius_tl'] . 'px',
			'radius_tr'        => $settings['radius_tr'] . 'px',
			'radius_br'        => $settings['radius_br'] . 'px',
			'radius_bl'        => $settings['radius_bl'] . 'px',
			'control_radius'   => max( 0, min( 22, $control_radius ) ) . 'px',
		);
	}
}

if ( ! function_exists( 'authica_admin_ui_get_inline_css_variables' ) ) {
	function authica_admin_ui_get_inline_css_variables( ?array $settings = null ): string {
		$tokens = authica_admin_ui_get_runtime_tokens( $settings );

		return sprintf(
			'body.authica-admin-ui-page, .wrap.authica-saas-admin{' .
			'--authica-admin-primary:%1$s;' .
			'--authica-admin-primary-rgb:%2$s;' .
			'--authica-admin-primary-elevated:%3$s;' .
			'--authica-admin-card-shade:%4$s;' .
			'--authica-admin-secondary:%5$s;' .
			'--authica-admin-secondary-rgb:%6$s;' .
			'--authica-admin-accent:%7$s;' .
			'--authica-admin-accent-rgb:%8$s;' .
			'--authica-admin-accent-soft:%9$s;' .
			'--authica-admin-accent-contrast:%10$s;' .
			'--authica-admin-page-bg:%11$s;' .
			'--authica-admin-input-bg:%12$s;' .
			'--authica-admin-muted:%13$s;' .
			'--authica-admin-border:%14$s;' .
			'--authica-admin-border-strong:%15$s;' .
			'--authica-admin-shadow:%16$s;' .
			'--authica-admin-control-shadow:%17$s;' .
			'--authica-admin-hairline:%18$s;' .
			'--authica-admin-radius-tl:%19$s;' .
			'--authica-admin-radius-tr:%20$s;' .
			'--authica-admin-radius-br:%21$s;' .
			'--authica-admin-radius-bl:%22$s;' .
			'--authica-admin-control-radius:%23$s;' .
			'color-scheme:%24$s;' .
			'}',
			esc_html( $tokens['primary'] ),
			esc_html( $tokens['primary_rgb'] ),
			esc_html( $tokens['primary_elevated'] ),
			esc_html( $tokens['card_shade'] ),
			esc_html( $tokens['secondary'] ),
			esc_html( $tokens['secondary_rgb'] ),
			esc_html( $tokens['accent'] ),
			esc_html( $tokens['accent_rgb'] ),
			esc_html( $tokens['accent_soft'] ),
			esc_html( $tokens['accent_contrast'] ),
			esc_html( $tokens['page_bg'] ),
			esc_html( $tokens['input_bg'] ),
			esc_html( $tokens['muted'] ),
			esc_html( $tokens['border'] ),
			esc_html( $tokens['border_strong'] ),
			esc_html( $tokens['shadow'] ),
			esc_html( $tokens['control_shadow'] ),
			esc_html( $tokens['hairline'] ),
			esc_html( $tokens['radius_tl'] ),
			esc_html( $tokens['radius_tr'] ),
			esc_html( $tokens['radius_br'] ),
			esc_html( $tokens['radius_bl'] ),
			esc_html( $tokens['control_radius'] ),
			( 'dark' === $tokens['mode'] ) ? 'dark' : 'light'
		);
	}
}

// License display helpers (keep “site limit” label, but no “used” counts).
if ( ! function_exists( 'authica_get_site_limit_for_plan' ) ) {
	function authica_get_site_limit_for_plan( string $plan ): int {
		$slug = strtolower( str_replace( array( '_', ' ' ), '-', $plan ) );

		$map = array(
			'single'  => 1,
			'5-sites' => 5,
			'5'       => 5,
			'agency'  => 0, // 0 = Unlimited.
			'free'    => 0,
		);

		$limit = isset( $map[ $slug ] ) ? $map[ $slug ] : 0;

		// Freemius quota override when available.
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

add_action(
	'admin_menu',
	function () {
		// Admin menu label: "Dashboard" (works for both normal + whitelabel/agency).
		$menu_title = __( 'Dashboard', 'authica' );

		add_submenu_page(
			'authica',
			$menu_title,
			$menu_title,
			'manage_options',
			'authica-dashboard', // renamed slug.
			'authica_about_page' // keep the callback name (no need to rename).
		);
	}
);

// Hide the duplicate first submenu item ("Authica").
add_action(
	'admin_menu',
	function () {
		remove_submenu_page( 'authica', 'authica' ); // parent slug, same slug.
	},
	999
);

if ( ! function_exists( 'authica_saas_pretty_url' ) ) {
	function authica_saas_pretty_url( $url ): string {
		$url = trim( (string) $url );
		if ( '' === $url ) {
			return '';
		}

		// Strip scheme.
		$pretty = preg_replace( '#^[a-z][a-z0-9+\-.]*://#i', '', $url );
		$pretty = preg_replace( '#^//#', '', $pretty );

		// If relative path, prefix host + optional WP subdir.
		if ( isset( $pretty[0] ) && '/' === $pretty[0] ) {
			$home  = home_url( '/' );
			$parts = wp_parse_url( $home );

			$host = isset( $parts['host'] ) ? (string) $parts['host'] : '';
			$port = isset( $parts['port'] ) ? ':' . (int) $parts['port'] : '';
			$path = isset( $parts['path'] ) ? (string) $parts['path'] : '';

			$path = '/' . ltrim( $path, '/' );
			$path = rtrim( $path, '/' );

			if ( '' !== $host ) {
				$pretty = $host . $port . $path . $pretty;
			} else {
				$pretty = ltrim( $pretty, '/' );
			}
		}

		return (string) preg_replace( '#/+#', '/', $pretty );
	}
}

// Stored statistic the Brute Force page uses (Dashboard should match it).
if ( ! function_exists( 'authica_saas_get_brute_auto_added_total' ) ) {
	function authica_saas_get_brute_auto_added_total(): int {
		// Prefer the Brute module helper if present.
		if ( function_exists( 'authica_brute_get_auto_block_events_total' ) ) {
			return max( 0, (int) authica_brute_get_auto_block_events_total() );
		}

		return max( 0, (int) get_option( 'authica_brute_total_blocked', 0 ) );
	}
}

// Successful logins today
if ( ! function_exists( 'authica_saas_get_successful_logins_today' ) ) {
	/**
	 * Count successful logins for "today" using Authica's logging table (WP timezone).
	 *
	 * @return int|null int when available; null if logging table is missing/unavailable.
	 */
	function authica_saas_get_successful_logins_today() {

		// Allow other modules to provide this cheaply (cache, etc).
		$pre = apply_filters( 'authica_login_count_today', null );
		if ( null !== $pre && is_numeric( $pre ) ) {
			return max( 0, (int) $pre );
		}

		global $wpdb;
		if ( ! isset( $wpdb ) || ! ( $wpdb instanceof wpdb ) ) {
			return null;
		}

		// WP timezone boundaries (used for cache key and query window).
		try {
			$tz    = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
			$start = new DateTimeImmutable( 'today', $tz );
			$end   = $start->modify( '+1 day' );
		} catch ( Exception $e ) {
			return null;
		}

		$start_ts = (int) $start->getTimestamp();
		$end_ts   = (int) $end->getTimestamp();

		$day_key  = $start->format( 'Y-m-d' );
		$cache_g  = 'authica';
		$cache_k  = 'success_logins_today_' . $day_key;

		$cached = wp_cache_get( $cache_k, $cache_g );
		if ( false !== $cached && is_numeric( $cached ) ) {
			return max( 0, (int) $cached );
		}

		// ------------------------------------------------------------------
		// Resolve + WHITELIST table name (Plugin Check friendly).
		// ------------------------------------------------------------------
		$default_table = $wpdb->prefix . 'authica_log';

		$maybe_table = '';
		if ( function_exists( 'authica_logging_get_table_name' ) ) {
			$maybe_table = (string) authica_logging_get_table_name();
		} elseif ( defined( 'AUTHICA_LOG_TABLE' ) && AUTHICA_LOG_TABLE ) {
			$maybe_table = (string) AUTHICA_LOG_TABLE;
		} else {
			$maybe_table = (string) apply_filters( 'authica_logging_table', $default_table );
		}

		// Whitelist tables (add more entries here if your plugin truly supports them).
		$allowed_tables = array( $default_table );

		$table = in_array( $maybe_table, $allowed_tables, true ) ? $maybe_table : $default_table;

		// Confirm table exists.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$exists = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT TABLE_NAME
				 FROM INFORMATION_SCHEMA.TABLES
				 WHERE TABLE_SCHEMA = DATABASE()
				   AND TABLE_NAME = %s
				 LIMIT 1",
				$table
			)
		);
		if ( $exists !== $table ) {
			return null;
		}

		// ------------------------------------------------------------------
		// Pick columns ONLY from hardcoded candidates + existence checks.
		// ------------------------------------------------------------------
		$time_candidates  = array( 'created_at', 'created', 'created_gmt', 'timestamp', 'time', 'ts', 'date_created' );
		$event_candidates = array( 'event', 'event_type', 'type', 'name' );
		$ctx_candidates   = array( 'action', 'context', 'content', 'area', 'source' );

		$time_col  = '';
		$event_col = '';
		$ctx_col   = '';

		foreach ( $time_candidates as $cand ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$hit = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COLUMN_NAME
					 FROM INFORMATION_SCHEMA.COLUMNS
					 WHERE TABLE_SCHEMA = DATABASE()
					   AND TABLE_NAME = %s
					   AND COLUMN_NAME = %s
					 LIMIT 1",
					$table,
					$cand
				)
			);
			if ( $hit === $cand ) {
				$time_col = $cand;
				break;
			}
		}

		foreach ( $event_candidates as $cand ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$hit = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COLUMN_NAME
					 FROM INFORMATION_SCHEMA.COLUMNS
					 WHERE TABLE_SCHEMA = DATABASE()
					   AND TABLE_NAME = %s
					   AND COLUMN_NAME = %s
					 LIMIT 1",
					$table,
					$cand
				)
			);
			if ( $hit === $cand ) {
				$event_col = $cand;
				break;
			}
		}

		foreach ( $ctx_candidates as $cand ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$hit = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COLUMN_NAME
					 FROM INFORMATION_SCHEMA.COLUMNS
					 WHERE TABLE_SCHEMA = DATABASE()
					   AND TABLE_NAME = %s
					   AND COLUMN_NAME = %s
					 LIMIT 1",
					$table,
					$cand
				)
			);
			if ( $hit === $cand ) {
				$ctx_col = $cand;
				break;
			}
		}

		if ( '' === $time_col || ( '' === $event_col && '' === $ctx_col ) ) {
			return null;
		}

		// Determine time column type.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$time_type = (string) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COLUMN_TYPE
				 FROM INFORMATION_SCHEMA.COLUMNS
				 WHERE TABLE_SCHEMA = DATABASE()
				   AND TABLE_NAME = %s
				   AND COLUMN_NAME = %s
				 LIMIT 1",
				$table,
				$time_col
			)
		);

		$time_type   = strtolower( $time_type );
		$time_is_int = ( false !== strpos( $time_type, 'int' ) );

		$datetime_is_local = (bool) apply_filters( 'authica_logging_datetime_is_local', false );
		$success_key       = (string) apply_filters( 'authica_login_success_event_key', 'login_success' );
		$success_keys      = array_values(
			array_unique(
				array_filter(
					array_map(
						'sanitize_key',
						array( $success_key, 'passkey_login_success' )
					)
				)
			)
		);

		// ------------------------------------------------------------------
		// If explicit success events exist, prefer them.
		// NOTE: Inline esc_sql() at the sink to satisfy PluginCheck taint rules.
		// ------------------------------------------------------------------
		$has_success = false;

        if ( '' !== $event_col && ! empty( $success_keys ) ) {
            $table_name  = (string) $table;
            $column_name = (string) $event_col;

            if (
                ! preg_match( '/^[A-Za-z0-9_]+$/', $table_name ) ||
                ! preg_match( '/^[A-Za-z0-9_]+$/', $column_name )
            ) {
                $has_success = false;
            } else {
                $success_placeholders = implode( ', ', array_fill( 0, count( $success_keys ), '%s' ) );

                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
                $has_success = (bool) $wpdb->get_var(
                    $wpdb->prepare(
                        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Table/column names are strictly validated and the dynamic IN() placeholder count intentionally matches the prepared value array.
                        "SELECT 1 FROM `{$table_name}` WHERE `{$column_name}` IN ($success_placeholders) LIMIT 1",
                        array_values( $success_keys )
                    )
                );
            }
        }

		$count = 0;

        if ( $time_is_int ) {

            $table_name = (string) $table;
            $event_name = (string) $event_col;
            $time_name  = (string) $time_col;

            if (
                ! preg_match( '/^[A-Za-z0-9_]+$/', $table_name ) ||
                ( '' !== $event_name && ! preg_match( '/^[A-Za-z0-9_]+$/', $event_name ) ) ||
                ( '' !== $time_name && ! preg_match( '/^[A-Za-z0-9_]+$/', $time_name ) )
            ) {
                $count = 0;

            } elseif ( '' !== $event_name && $has_success ) {

                $success_placeholders = implode( ', ', array_fill( 0, count( $success_keys ), '%s' ) );
                $prepare_args         = array_merge( array_values( $success_keys ), array( (int) $start_ts, (int) $end_ts ) );

                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
                $count = (int) $wpdb->get_var(
                    // phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
                    $wpdb->prepare(
                        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Table/column identifiers are strictly validated; dynamic IN() placeholder count matches the prepared value array.
                        "SELECT COUNT(1) FROM `{$table_name}` WHERE `{$event_name}` IN ($success_placeholders) AND `{$time_name}` >= %d AND `{$time_name}` < %d",
                        $prepare_args
                    )
                );

            } elseif ( '' !== $event_name ) {

                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
                $count = (int) $wpdb->get_var(
                    $wpdb->prepare(
                        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Table/column identifiers are strictly validated before interpolation.
                        "SELECT COUNT(1) FROM `{$table_name}` WHERE `{$event_name}` LIKE %s AND `{$event_name}` != %s AND `{$time_name}` >= %d AND `{$time_name}` < %d",
                        'login%',
                        'login_failed',
                        (int) $start_ts,
                        (int) $end_ts
                    )
                );

            } elseif ( '' !== $ctx_col ) {

				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
				$count = (int) $wpdb->get_var(
					$wpdb->prepare(
						'SELECT COUNT(1) FROM `' . esc_sql( $table ) . '` WHERE `' . esc_sql( $ctx_col ) . '` = %s AND `' . esc_sql( $time_col ) . '` >= %d AND `' . esc_sql( $time_col ) . '` < %d',
						'login',
						$start_ts,
						$end_ts
					)
				);

			} else {
				return null;
			}

		} else {

			$start_sql = ( $datetime_is_local && function_exists( 'wp_date' ) )
				? wp_date( 'Y-m-d H:i:s', $start_ts )
				: gmdate( 'Y-m-d H:i:s', $start_ts );

			$end_sql = ( $datetime_is_local && function_exists( 'wp_date' ) )
				? wp_date( 'Y-m-d H:i:s', $end_ts )
				: gmdate( 'Y-m-d H:i:s', $end_ts );

            if ( '' !== $event_col && $has_success ) {

                $table_name = (string) $table;
                $event_name = (string) $event_col;
                $time_name  = (string) $time_col;

                if (
                    ! preg_match( '/^[A-Za-z0-9_]+$/', $table_name ) ||
                    ! preg_match( '/^[A-Za-z0-9_]+$/', $event_name ) ||
                    ! preg_match( '/^[A-Za-z0-9_]+$/', $time_name )
                ) {
                    $count = 0;
                } else {
                    $success_placeholders = implode( ', ', array_fill( 0, count( $success_keys ), '%s' ) );
                    $prepare_args         = array_merge( array_values( $success_keys ), array( $start_sql, $end_sql ) );

                    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
                    $count = (int) $wpdb->get_var(
                        // phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
                        $wpdb->prepare(
                            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Table/column identifiers are strictly validated; dynamic IN() placeholder count matches the prepared value array.
                            "SELECT COUNT(1) FROM `{$table_name}` WHERE `{$event_name}` IN ($success_placeholders) AND `{$time_name}` >= %s AND `{$time_name}` < %s",
                            $prepare_args
                        )
                    );
                }

            } elseif ( '' !== $event_col ) {

				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
				$count = (int) $wpdb->get_var(
					$wpdb->prepare(
						'SELECT COUNT(1) FROM `' . esc_sql( $table ) . '` WHERE `' . esc_sql( $event_col ) . '` LIKE %s AND `' . esc_sql( $event_col ) . '` != %s AND `' . esc_sql( $time_col ) . '` >= %s AND `' . esc_sql( $time_col ) . '` < %s',
						'login%',
						'login_failed',
						$start_sql,
						$end_sql
					)
				);

			} elseif ( '' !== $ctx_col ) {

				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
				$count = (int) $wpdb->get_var(
					$wpdb->prepare(
						'SELECT COUNT(1) FROM `' . esc_sql( $table ) . '` WHERE `' . esc_sql( $ctx_col ) . '` = %s AND `' . esc_sql( $time_col ) . '` >= %s AND `' . esc_sql( $time_col ) . '` < %s',
						'login',
						$start_sql,
						$end_sql
					)
				);

			} else {
				return null;
			}
		}

		$count = max( 0, (int) $count );

		// Cache for 5 minutes.
		wp_cache_set( $cache_k, $count, $cache_g, 300 );

		return $count;
	}
}


/**
 * Get today's Turnstile attempts from cached Turnstile Analytics data.
 *
 * Attempts for the card should equal the sum of chart buckets:
 * Visitor solved + API solved + Siteverify failed + Unclassified + Other.
 *
 * @return int|null Attempts count, or null if unavailable.
 */
function authica_get_turnstile_attempts_today(): ?int {
	if ( ! function_exists( 'authica_turnstile_analytics_get_data' ) ) {
		return null;
	}

	$data = authica_turnstile_analytics_get_data( false ); // use cache when available
	if ( is_wp_error( $data ) || empty( $data['series'] ) || ! is_array( $data['series'] ) ) {
		return null;
	}

	$series = $data['series'];

	// The series is chronological; last entry is "today" (partial day).
	$last = end( $series );
	if ( ! is_array( $last ) ) {
		return null;
	}

	// Sum the buckets that correspond to the chart legend.
	// (Keys may vary by implementation; include safe fallbacks.)
	$keys = array(
		'visitor_solved',
		'visitorSolved',
		'solved',
		'solved_visitor',

		'api_solved',
		'apiSolved',
		'api',

		'siteverify_failed',
		'siteverifyFailed',
		'siteverify',
		'failed_siteverify',

		'unclassified',

		'other',
	);

	$total = 0;
	$seen  = array();

	foreach ( $keys as $k ) {
		// Avoid double-counting if multiple aliases exist in the payload.
		if ( isset( $seen[ $k ] ) ) {
			continue;
		}
		$seen[ $k ] = true;

		if ( isset( $last[ $k ] ) && is_numeric( $last[ $k ] ) ) {
			$total += (int) $last[ $k ];
		}
	}

	// If we didn’t find any of the bucket keys, fall back to issued if present.
	if ( 0 === $total && isset( $last['issued'] ) && is_numeric( $last['issued'] ) ) {
		$total = (int) $last['issued'];
	}

	return max( 0, (int) $total );
}

/**
 * Geo Access summary line for the Dashboard card.
 * Shows: "Geo access: Enabled • Allow: CA, US" (or Block)
 */
if ( ! function_exists( 'authica_saas_get_geo_access_card_line' ) ) {
	function authica_saas_get_geo_access_card_line(): string {

		// Try multiple option keys (so this works even if you renamed keys internally).
		$enabled_keys = array(
			'authica_geo_access_enabled',
			'authica_geo_access_control_enabled',
			'authica_gac_enabled',
			'authica_geo_enabled',
		);

		$mode_keys = array(
			'authica_geo_access_mode',
			'authica_geo_access_policy',
			'authica_gac_mode',
			'authica_gac_policy',
		);

		$allow_list_keys = array(
			'authica_geo_access_allow_countries',
			'authica_gac_allow_countries',
			'authica_geo_allow_countries',
			'authica_geo_access_countries', // generic
			'authica_gac_countries',        // generic
		);

		$block_list_keys = array(
			'authica_geo_access_block_countries',
			'authica_gac_block_countries',
			'authica_geo_block_countries',
			'authica_geo_access_countries', // generic
			'authica_gac_countries',        // generic
		);

		// Resolve enabled (default false if not present).
		$enabled = false;
		foreach ( $enabled_keys as $k ) {
			$v = get_option( $k, null );
			if ( null !== $v ) {
				$enabled = (bool) $v;
				break;
			}
		}

		if ( ! $enabled ) {
			return __( 'Geo access: Disabled.', 'authica' );
		}

		// Resolve mode (allow/block) with safe fallbacks.
		$mode_raw = '';
		foreach ( $mode_keys as $k ) {
			$v = get_option( $k, null );
			if ( null !== $v ) {
				$mode_raw = (string) $v;
				break;
			}
		}

		$mode_raw = strtolower( trim( $mode_raw ) );

		$mode = 'allow';
		if ( in_array( $mode_raw, array( 'block', 'deny', 'denied', 'blacklist' ), true ) ) {
			$mode = 'block';
		} elseif ( in_array( $mode_raw, array( 'allow', 'permit', 'whitelist' ), true ) ) {
			$mode = 'allow';
		} elseif ( '' === $mode_raw ) {
			// If no explicit mode, infer from which list key has content.
			$maybe_block = '';
			foreach ( $block_list_keys as $k ) {
				$v = get_option( $k, null );
				if ( null !== $v && '' !== trim( is_array( $v ) ? implode( ',', $v ) : (string) $v ) ) {
					$maybe_block = '1';
					break;
				}
			}
			$mode = ( '' !== $maybe_block ) ? 'block' : 'allow';
		}

		// Pick countries based on mode.
		$raw = null;
		$list_keys = ( 'block' === $mode ) ? $block_list_keys : $allow_list_keys;

		foreach ( $list_keys as $k ) {
			$v = get_option( $k, null );
			if ( null !== $v ) {
				$raw = $v;
				break;
			}
		}

		// Normalize to an array of 2-letter country codes.
		$codes = array();

		if ( is_array( $raw ) ) {
			$codes = $raw;
		} else {
			$s = trim( (string) $raw );

			// If JSON, try to decode.
			if ( '' !== $s && ( '[' === $s[0] || '{' === $s[0] ) ) {
				$decoded = json_decode( $s, true );
				if ( is_array( $decoded ) ) {
					$codes = $decoded;
				}
			}

			if ( empty( $codes ) && '' !== $s ) {
				$parts = preg_split( '/[,\s]+/u', $s ) ?: array();
				$codes = $parts;
			}
		}

		// Extract valid A-Z{2} codes and de-dupe.
		$clean = array();
		foreach ( (array) $codes as $c ) {
			$c = strtoupper( trim( (string) $c ) );
			if ( preg_match( '/^[A-Z]{2}$/', $c ) ) {
				$clean[ $c ] = true;
			}
		}
		$clean = array_keys( $clean );

		// Clamp so the card doesn’t overflow.
		$shown = array_slice( $clean, 0, 5 );
		$extra = max( 0, count( $clean ) - count( $shown ) );

		$list = ! empty( $shown ) ? implode( ', ', $shown ) : '—';
		if ( $extra > 0 ) {
			$list .= ' +' . (int) $extra;
		}

		$mode_label = ( 'block' === $mode ) ? __( 'Block', 'authica' ) : __( 'Allow', 'authica' );

		/* translators: 1: mode label (Allow/Block), 2: country codes (e.g. "CA, US" or "CA, US +3") */
		return sprintf( __( 'Geo access: Enabled • %1$s: %2$s', 'authica' ), $mode_label, $list );
	}
}


function authica_about_page() {
	$is_pro     = authica_is_pro_active();
	$plan       = $is_pro ? authica_get_license_plan() : 'free'; // 'free'|'single'|'5-sites'|'agency'.
	$wl         = authica_whitelabel_enabled();
	$licensee   = (string) get_option( 'authica_license_customer', '' ); // fill from license SDK later.
	$is_agency  = ( 'agency' === $plan );
	$is_trial   = false;
	$pro_badge  = $is_pro ? __( 'PRO', 'authica' ) : __( 'FREE', 'authica' );

	if ( $is_pro && function_exists( 'authica_fs' ) ) {
		$fs = authica_fs();

		if ( method_exists( $fs, 'is_trial' ) && $fs->is_trial() ) {
			$is_trial  = true;
			$pro_badge = __( 'PRO Trial', 'authica' );
		}
	}

	$agency_notes_raw        = get_option( 'authica_agency_site_notes', '' );
	$agency_note_max_length = 2000;
	$agency_notes            = array(
		'1' => '',
		'2' => '',
		'3' => '',
		'4' => '',
	);
	$visible_note_slots      = array( '1', '2', '3' );
	$dashboard_tabs          = $is_agency ? array( '1', '2', '3', 's' ) : array( 'i', '1', '2', '3', 's' );
	$default_active_tab      = $is_agency ? '1' : 'i';
	$agency_notes_active     = $default_active_tab;
	$notes_saved             = false;
	$theme_settings            = authica_admin_ui_get_settings();
	$theme_presets             = authica_admin_ui_get_preset_palette_map();
	$theme_mode_options        = array( 'light' => __( 'Light', 'authica' ), 'dark' => __( 'Dark', 'authica' ) );
	$theme_auto_checkbox_token = ! empty( $theme_settings['auto_daylight'] ) ? 'authica-ui-checkbox-30-checked' : 'authica-ui-checkbox-30-unchecked';
	$theme_preset_options      = array(
		'default' => __( 'Default', 'authica' ),
		'amber'   => __( 'Amber', 'authica' ),
		'blue'    => __( 'Blue', 'authica' ),
		'cyan'    => __( 'Cyan', 'authica' ),
		'emerald' => __( 'Emerald', 'authica' ),
		'fuchsia' => __( 'Fuchsia', 'authica' ),
		'green'   => __( 'Green', 'authica' ),
		'indigo'  => __( 'Indigo', 'authica' ),
		'lime'    => __( 'Lime', 'authica' ),
		'orange'  => __( 'Orange', 'authica' ),
		'pink'    => __( 'Pink', 'authica' ),
		'custom'  => __( 'Custom', 'authica' ),
	);

	if ( is_array( $agency_notes_raw ) ) {
		if ( isset( $agency_notes_raw['slots'] ) && is_array( $agency_notes_raw['slots'] ) ) {
			foreach ( array_keys( $agency_notes ) as $slot_key ) {
				if ( isset( $agency_notes_raw['slots'][ $slot_key ] ) ) {
					$agency_notes[ $slot_key ] = (string) $agency_notes_raw['slots'][ $slot_key ];
				}
			}
		}

		if ( isset( $agency_notes_raw['active'] ) && in_array( (string) $agency_notes_raw['active'], $dashboard_tabs, true ) ) {
			$agency_notes_active = (string) $agency_notes_raw['active'];
		}
	} elseif ( is_string( $agency_notes_raw ) && '' !== $agency_notes_raw ) {
		$agency_notes['1'] = $agency_notes_raw;
	}

	if (
		isset( $_POST['authica_agency_notes_nonce'] )
		&& current_user_can( 'manage_options' )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['authica_agency_notes_nonce'] ) ), 'authica_save_agency_notes' )
	) {
		$posted_active = isset( $_POST['authica_agency_site_notes_active'] ) ? sanitize_key( wp_unslash( $_POST['authica_agency_site_notes_active'] ) ) : $default_active_tab;
		if ( ! in_array( $posted_active, $dashboard_tabs, true ) ) {
			$posted_active = $default_active_tab;
		}

        $used_payload = false;

        if ( isset( $_POST['authica_agency_site_notes_payload'] ) ) {
            // JSON payload is decoded first; individual values are sanitized after decoding.
            // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            $payload_raw = wp_unslash( $_POST['authica_agency_site_notes_payload'] );

            if ( is_string( $payload_raw ) && '' !== $payload_raw ) {
                $payload = json_decode( $payload_raw, true );

                if ( is_array( $payload ) ) {
                    if ( isset( $payload['active'] ) ) {
                        $maybe_active = sanitize_key( (string) $payload['active'] );

                        if ( in_array( $maybe_active, $dashboard_tabs, true ) ) {
                            $posted_active = $maybe_active;
                        }
                    }

                    if ( isset( $payload['slots'] ) && is_array( $payload['slots'] ) ) {
                        foreach ( array_keys( $agency_notes ) as $slot_key ) {
                            if ( array_key_exists( $slot_key, $payload['slots'] ) ) {
                                $slot_value = sanitize_textarea_field( (string) $payload['slots'][ $slot_key ] );
                                if ( function_exists( 'mb_substr' ) ) {
                                    $slot_value = mb_substr( $slot_value, 0, $agency_note_max_length );
                                } else {
                                    $slot_value = substr( $slot_value, 0, $agency_note_max_length );
                                }
                                $agency_notes[ $slot_key ] = $slot_value;
                            }
                        }

                        $used_payload = true;
                    }
                }
            }
        }

        if ( ! $used_payload ) {
            $posted_slots = array();

            if ( isset( $_POST['authica_agency_site_notes_slots'] ) && is_array( $_POST['authica_agency_site_notes_slots'] ) ) {
                // Posted slots are sanitized as an array before use.
                // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
                $posted_slots = map_deep( wp_unslash( $_POST['authica_agency_site_notes_slots'] ), 'sanitize_textarea_field' );
            }

            foreach ( array_keys( $agency_notes ) as $slot_key ) {
                if ( isset( $posted_slots[ $slot_key ] ) ) {
                    $slot_value = $posted_slots[ $slot_key ];
                    if ( function_exists( 'mb_substr' ) ) {
                        $slot_value = mb_substr( $slot_value, 0, $agency_note_max_length );
                    } else {
                        $slot_value = substr( $slot_value, 0, $agency_note_max_length );
                    }
                    $agency_notes[ $slot_key ] = $slot_value;
                }
            }

            if ( isset( $_POST['authica_agency_site_notes_editor'] ) ) {
                if ( array_key_exists( $posted_active, $agency_notes ) ) {
                    $slot_value = sanitize_textarea_field(
                        wp_unslash( $_POST['authica_agency_site_notes_editor'] )
                    );
                    if ( function_exists( 'mb_substr' ) ) {
                        $slot_value = mb_substr( $slot_value, 0, $agency_note_max_length );
                    } else {
                        $slot_value = substr( $slot_value, 0, $agency_note_max_length );
                    }
                    $agency_notes[ $posted_active ] = $slot_value;
                }
            }
        }

		$agency_notes_active = $posted_active;

		if ( isset( $_POST['authica_admin_ui'] ) && is_array( $_POST['authica_admin_ui'] ) ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized immediately by helper.
			$theme_settings = authica_admin_ui_sanitize_settings( wp_unslash( $_POST['authica_admin_ui'] ) );
			update_option( 'authica_admin_ui_settings', $theme_settings, false );
		}

		update_option(
			'authica_agency_site_notes',
			array(
				'slots'  => $agency_notes,
				'active' => $agency_notes_active,
			),
			false
		);
		$notes_saved = true;
	}

	// Assets (hide logo in whitelabel).
	$show_logo = ! $wl;

	// Version info (optional).
	$authica_ver = defined( 'AUTHICA_VERSION' ) ? AUTHICA_VERSION : ( defined( 'AUTHICA_VER' ) ? AUTHICA_VER : '' );

	// License display bits (no “used” count anywhere).
	$site_limit_label = authica_get_site_limit_label( $plan );
	$wl_label         = authica_get_whitelabel_label( $plan, $wl );

	// Status: Email & Bot Protection (Pro only toggles).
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

	// Status: Hide / Rename Login (Pro only).
	if ( $is_pro ) {
		$hide_on   = (bool) get_option( 'authica_hide_login_enabled', 0 );
		$hide_mode = $hide_on ? (string) get_option( 'authica_wp_login_block_mode', '404' ) : '';
		$hide_page = (int) get_option( 'authica_block_page_id', 0 );

		$hide_slug = sanitize_title( (string) get_option( 'authica_public_login_slug', 'authica-login' ) );
		if ( '' === $hide_slug ) {
			$hide_slug = 'authica-login';
		}
	} else {
		$hide_on   = false;
		$hide_mode = '';
		$hide_page = 0;
		$hide_slug = 'authica-login';
	}

	if ( $hide_on ) {
		$hide_hint = ( 'page' === $hide_mode )
			? sprintf(
				/* translators: %s: page title or (none) */
				__( 'Custom page: %s', 'authica' ),
				$hide_page ? get_the_title( $hide_page ) : __( '(none)', 'authica' )
			)
			: __( '404', 'authica' );
	} else {
		$hide_hint = '';
	}

	// Compute Redirects status + hint.
    $redirect_on   = false;
    $redirect_hint = '';

    if ( $is_pro && function_exists( 'authica_get_redirect_rules' ) ) {

        $rr = (array) authica_get_redirect_rules();

        $fallback_url = trim( (string) ( $rr['fallback'] ?? '' ) );
        $logout_url   = trim( (string) ( $rr['logout'] ?? '' ) );

        // Your rule: green only when BOTH are non-empty.
        $redirect_on = ( $fallback_url !== '' && $logout_url !== '' );

    } else {
        $redirect_on = false; // Free -> yellow
}

	// IP Restriction status.
	$ip_on   = false;
	$ip_hint = '';

	if ( $is_pro ) {
		$ip_on = (bool) get_option( 'authica_ip_restriction_enabled', 0 );

		if ( $ip_on ) {
			$policy = (string) get_option( 'authica_ip_default_policy', 'allow' );
			if ( 'deny' === $policy ) {
				$ip_hint = __( 'Policy: Deny unknown IPs. • Allow only allow-listed IPs.', 'authica' );
			} else {
				$ip_hint = __( 'Policy: Allow unknown IPs. • Block only deny-listed IPs.', 'authica' );
			}
		}
	}

	// Brute Force Protection status.
	if ( $is_pro ) {
		$brute_on        = (bool) get_option( 'authica_brute_enabled', 0 );
		$brute_threshold = max( 1, (int) get_option( 'authica_brute_threshold', 5 ) );
		$brute_window    = max( 1, (int) get_option( 'authica_brute_window', 10 ) );

		$stealth_on        = (bool) get_option( 'authica_stealth_404_enabled', 0 );
		$stealth_threshold = max( 1, (int) get_option( 'authica_stealth_404_threshold', 30 ) );
		$stealth_duration  = max( 1, (int) get_option( 'authica_stealth_404_duration', 24 ) );

		$brute_hint = '';
		if ( $brute_on ) {
			$brute_hint = sprintf(
				/* translators: 1: attempt count, 2: time window in minutes. */
				__( 'Brute: %1$d attempts in %2$d minutes.', 'authica' ),
				$brute_threshold,
				$brute_window
			);

			if ( $stealth_on ) {
				$brute_hint .= ' • ' . sprintf(
					/* translators: 1: blocked-hit threshold, 2: duration in hours. */
					__( 'Stealth: %1$d attempts for %2$d hours.', 'authica' ),
					$stealth_threshold,
					$stealth_duration
				);
			} else {
				$brute_hint .= ' • ' . __( 'Stealth 404: Off.', 'authica' );
			}
		}
	} else {
		$brute_on   = false;
		$brute_hint = '';
		$stealth_on = false;
	}

	// 2FA status.
	$twofa_on   = false;
	$twofa_hint = '';

	if ( $is_pro && function_exists( 'authica_2fa_is_enabled_globally' ) ) {
		$twofa_on = (bool) authica_2fa_is_enabled_globally();
		if ( $twofa_on ) {
			$twofa_hint = __( 'TOTP codes are required for users in the configured scope.', 'authica' );
		}
	}

    // Logging & Alerts status.
    $logging_enabled = (bool) get_option( 'authica_logging_enabled', 1 );
    $alerts_enabled  = (bool) get_option( 'authica_alerts_enabled', 0 );

    if ( ! $is_pro ) {

        $log_feature_on = false;

        $log_line_1 = __( 'Record important security events and send alerts.', 'authica' );
        $log_line_2 = authica_saas_get_upgrade_link_html();
        $log_line_3 = '';

    } else {

        $log_feature_on = ( $logging_enabled || $alerts_enabled );

        // Line 1 (same meaning as before)
        $log_line_1 = $logging_enabled
            ? __( 'Logging is enabled.', 'authica' )
            : __( 'Logging is disabled.', 'authica' );

        // Line 2: Retention: X days • Y entries
        $retention_days = (int) get_option( 'authica_logging_retention_days', 30 );
        $retention_days = max( 1, min( 365, $retention_days ) );

        $max_rows = (int) get_option( 'authica_logging_max_rows', 5000 );
        $max_rows = max( 100, min( 50000, $max_rows ) );

        $days_text = sprintf(
            /* translators: %s: number of days */
            _n( '%s day', '%s days', $retention_days, 'authica' ),
            number_format_i18n( $retention_days )
        );

        $max_text = sprintf(
            /* translators: %s: max number of log entries stored */
            _n( '%s entry', '%s entries', $max_rows, 'authica' ),
            number_format_i18n( $max_rows )
        );

        $log_line_2 = sprintf(
            /* translators: 1: retention days (e.g. "30 days"), 2: max entries (e.g. "5,000 entries") */
            __( 'Retention: %1$s • %2$s', 'authica' ),
            $days_text,
            $max_text
        );

        // Line 3: keep Alerts en/di (your requirement)
        $log_line_3 = $alerts_enabled
            ? __( 'Alerts are enabled.', 'authica' )
            : __( 'Alerts are disabled.', 'authica' );
    }

	// Emergency Lockout.
	$em_lock = (array) get_option( 'authica_emergency_lockout', array() );
	$em_on   = $is_pro && ! empty( $em_lock['enabled'] );
	$em_hint = '';

	if ( $em_on ) {
		$em_scope = isset( $em_lock['scope'] ) ? (string) $em_lock['scope'] : 'login_admin';
		$em_resp  = isset( $em_lock['response'] ) ? (string) $em_lock['response'] : '404';

        switch ( $em_scope ) {

            // Whole site (Front-end + Login + WP Admin)
            case 'whole_site':
            case 'site':
            case 'all':
                $scope_label = __( 'Apply to: Whole site', 'authica' );
                break;

            // Login + WP Admin (recommended)
            case 'login_admin':
            case 'login+admin':
            case 'login_and_admin':
            default:
                $scope_label = __( 'Apply to: Login + WP Admin', 'authica' );
                break;

            // Login only
            case 'login_only':
            case 'login':
                $scope_label = __( 'Apply to: Login only', 'authica' );
                break;

            // WP Admin only
            case 'admin_only':
            case 'wp_admin_only':
            case 'wp_admin':
            case 'admin':
                $scope_label = __( 'Apply to: WP Admin only', 'authica' );
                break;
        }

        // Respond label: show "404" OR the actual custom page URL (no scheme).
        $resp_url   = '';
        $resp_label = '404';

        if ( 'page' === $em_resp ) {

            // Try to read page id from common keys (use the one your settings actually store).
            $page_id = absint(
                $em_lock['page_id']
                    ?? $em_lock['response_page_id']
                    ?? $em_lock['page']
                    ?? 0
            );

            if ( $page_id > 0 ) {
                $resp_url = get_permalink( $page_id );
            }

            $resp_label = $resp_url ? authica_saas_pretty_url( $resp_url ) : __( 'custom page', 'authica' );
        }

        // End text: Full month name + timezone at the end (UTC/EST/etc.)
        $finish_text = '';
        $enabled_at  = isset( $em_lock['enabled_at'] ) ? absint( $em_lock['enabled_at'] ) : 0;
        $mins        = isset( $em_lock['auto_disable_mins'] ) ? absint( $em_lock['auto_disable_mins'] ) : 0;

        if ( $enabled_at > 0 && $mins > 0 ) {
            $finish_ts = $enabled_at + ( $mins * MINUTE_IN_SECONDS );

            // Hide year if the same year (keeps it shorter), but keep full month name.
            $now_year    = (int) ( function_exists( 'wp_date' ) ? wp_date( 'Y' ) : date_i18n( 'Y' ) );
            $finish_year = (int) ( function_exists( 'wp_date' ) ? wp_date( 'Y', $finish_ts ) : date_i18n( 'Y', $finish_ts ) );

            $fmt = ( $finish_year === $now_year ) ? 'F j g:i A' : 'F j Y g:i A';

            $finish_date = function_exists( 'wp_date' )
                ? wp_date( $fmt, $finish_ts )
                : date_i18n( $fmt, $finish_ts );

            // Timezone abbreviation (UTC/EST/EDT/etc.) appended at the end.
            $tz_abbr = function_exists( 'wp_date' )
                ? wp_date( 'T', $finish_ts )
                : date_i18n( 'T', $finish_ts );

            $tz_abbr = trim( (string) $tz_abbr );
            if ( '' === $tz_abbr ) {
                $tz_abbr = (string) get_option( 'timezone_string' );
                $tz_abbr = ( '' !== trim( $tz_abbr ) ) ? $tz_abbr : 'UTC';
            }

            /* translators: 1: end date/time (e.g. "January 11 7:02 PM"), 2: timezone (e.g. "UTC") */
            $finish_text = sprintf( __( 'End: %1$s %2$s', 'authica' ), $finish_date, $tz_abbr );
        } elseif ( $mins <= 0 ) {
            $finish_text = __( 'End: Manual', 'authica' );
        }

        // Build hint: 3 parts so your card shows them as 3 lines.
        if ( '' !== $finish_text ) {
            /* translators: 1: scope label, 2: response label, 3: end label */
            $em_hint = sprintf( __( '%1$s • Respond: %2$s • %3$s', 'authica' ), $scope_label, $resp_label, $finish_text );
        } else {
            /* translators: 1: scope label, 2: response label */
            $em_hint = sprintf( __( '%1$s • Respond: %2$s', 'authica' ), $scope_label, $resp_label );
        }
	}

	// -----------------------------
	// Build card lines (max 3 lines)
	// -----------------------------

	// Email Verification: unverified count + expiry.
	$unverified_count = 0;
	if ( $is_pro && $email_on ) {
		if ( function_exists( 'authica_get_unverified_users' ) ) {
			$u = authica_get_unverified_users();
			if ( is_array( $u ) ) {
				$unverified_count = count( $u );
			}
		} else {
			/* phpcs:disable WordPress.DB.SlowDBQuery.slow_db_query_meta_query */
			$uq = new WP_User_Query(
				array(
					'fields'      => 'ids',
					'number'      => 1,
					'count_total' => true,
					'meta_query'  => array(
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
	}

	$expiry_hours = (int) get_option( 'authica_email_verification_expiry', 24 );
	$expiry_hours = max( 1, $expiry_hours );

	$unverified_text = sprintf(
		/* translators: %s: number of users */
		_n( '%s unverified user.', '%s unverified users.', $unverified_count, 'authica' ),
		number_format_i18n( $unverified_count )
	);

	$expiry_text = sprintf(
		/* translators: %s: number of hours */
		_n( 'Verification Link Expiry %s hour.', 'Verification Link Expiry %s hours.', $expiry_hours, 'authica' ),
		number_format_i18n( $expiry_hours )
	);

	// Hide login mode label.
	$hide_mode       = (string) get_option( 'authica_wp_login_block_mode', '404' ); // 404 | page.
	$hide_mode_label = ( 'page' === $hide_mode ) ? __( 'custom page', 'authica' ) : __( '404', 'authica' );

	$hide_respond_text = sprintf(
		/* translators: %s: 404 or custom page */
		__( 'Respond with %s.', 'authica' ),
		$hide_mode_label
	);

    // Helper: split hint into <=3 lines (cards will still clamp to 3 total).
    $authica_saas_split_hint = static function ( $hint, int $max_parts = 2 ) {
        $hint = (string) $hint;
        $hint = trim( preg_replace( '/\s+/', ' ', $hint ) );
        if ( '' === $hint ) {
            return array();
        }

        $parts = preg_split( '/\s*(?:\||·|•|;)\s*/u', $hint );
        $parts = array_values( array_filter( array_map( 'trim', (array) $parts ) ) );

        if ( empty( $parts ) ) {
            return array( $hint );
        }

        $max_parts = max( 1, min( 3, (int) $max_parts ) );
        return array_slice( $parts, 0, $max_parts );
    };

	?>
	<div class="wrap authica-admin-wrap authica-saas-admin authica-ui-scope authica-dashboard-preload <?php echo esc_attr( $is_pro ? 'is-pro' : 'is-free' ); ?> <?php echo esc_attr( $wl ? 'authica-dashboard-no-attribution' : 'authica-dashboard-has-attribution' ); ?>">
		<!-- SaaS Header -->
		<div class="authica-saas-header">
			<div class="authica-saas-header__left">
				<?php if ( $show_logo ) : ?>
					<span class="authica-saas-logo" aria-hidden="true"></span>
				<?php endif; ?>

				<div class="authica-saas-header__copy">
                    <h1 class="authica-saas-title">
                        <?php if ( $wl ) : ?>
							<span class="authica-brand-word authica-brand-word--wl"><?php echo esc_html__( 'Login Security', 'authica' ); ?></span>
                        <?php else : ?>
                            <span class="authica-brand-word"><?php echo esc_html__( 'Authica', 'authica' ); ?></span><span class="authica-tm" aria-hidden="true">™</span>
                        <?php endif; ?>
                    </h1>

					<?php if ( ! $wl ) : ?>
						<p class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-page-subtitle', array( 'authica-saas-subtitle' ) ) ); ?>">
							<?php esc_html_e( 'Secure, stylish, and smart login for WordPress, built for great UX and stronger protection.', 'authica' ); ?>
						</p>
					<?php endif; ?>

					<div class="authica-saas-badges">
						<?php authica_dashboard_render_pill( 'authica-ui-pill-primary-30', $pro_badge ); ?>

						<?php if ( $is_pro ) : ?>
							<?php authica_dashboard_render_pill( 'authica-ui-pill-secondary-30', $site_limit_label ); ?>
						<?php endif; ?>

						<?php if ( $wl_label ) : ?>
							<?php authica_dashboard_render_pill( 'authica-ui-pill-secondary-30', $wl_label ); ?>
						<?php endif; ?>

						<?php if ( $is_pro && '' !== trim( $licensee ) ) : ?>
							<?php
							authica_dashboard_render_pill(
								'authica-ui-pill-secondary-30',
								sprintf(
									/* translators: %s: licensee/customer name */
									__( 'Licensed to: %s', 'authica' ),
									$licensee
								)
							);
							?>
						<?php endif; ?>

						<?php if ( '' !== trim( (string) $authica_ver ) ) : ?>
							<?php
							authica_dashboard_render_pill(
								'authica-ui-pill-secondary-30',
								sprintf(
									/* translators: %s: plugin version number */
									__( 'Version %s', 'authica' ),
									(string) $authica_ver
								)
							);
							?>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="authica-saas-header__actions" aria-label="<?php esc_attr_e( 'Authica actions', 'authica' ); ?>">
				<a
					class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-header-action' ) ) ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-account' ) ); ?>"
					title="<?php esc_attr_e( 'Account', 'authica' ); ?>"
					aria-label="<?php esc_attr_e( 'Account', 'authica' ); ?>"
					draggable="false"
				>
					<span class="dashicons dashicons-admin-users" aria-hidden="true"></span>
				</a>

				<a
					class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-dashboard-header-action' ) ) ); ?>"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>"
					title="<?php esc_attr_e( 'Pricing', 'authica' ); ?>"
					aria-label="<?php esc_attr_e( 'Pricing', 'authica' ); ?>"
					draggable="false"
				>
					<span class="dashicons dashicons-cart" aria-hidden="true"></span>
				</a>
			</div>
		</div>
		<!-- /SaaS Header -->

		<?php settings_errors(); ?>

		<div class="authica-saas-grid">

			<!-- 9 FEATURE CARDS (with accent bar) -->

            <?php
            // Card: Email Verification.
            $email_lines = array();

            if ( $is_pro && $email_on ) {

                // Always keep Expiry + Cooldown on top, and move "Unverified" to line 3.
                $expiry_line   = $expiry_text;
                $cooldown_mins = (int) get_option( 'authica_email_verification_resend_cooldown', 10 );
                $cooldown_mins = max( 1, min( 1440, $cooldown_mins ) );

                /* translators: %s: number of minutes */
                $cooldown_tpl  = _n( 'Resend Cooldown %s minute.', 'Resend Cooldown %s minutes.', $cooldown_mins, 'authica' );
                $cooldown_line = sprintf( $cooldown_tpl, number_format_i18n( $cooldown_mins ) );

                $unverified_line = sprintf(
                    /* translators: %s: number of unverified users */
                    _n( 'Unverified user: %s', 'Unverified users: %s', $unverified_count, 'authica' ),
                    number_format_i18n( $unverified_count )
                );

                $email_lines[] = $expiry_line;      // line 1
                $email_lines[] = $cooldown_line;    // line 2
                $email_lines[] = $unverified_line;  // line 3

            } elseif ( ! $is_pro ) {
                $email_lines[] = __( 'Users have to confirm their email address before log in.', 'authica' );
                $email_lines[] = authica_saas_get_upgrade_link_html();
            } else {
                $email_lines[] = __( 'Helps protect your site by requiring users to confirm their email address before log in.', 'authica' );
            }

            $email_lines  = array_slice( $email_lines, 0, 3 );
            $email_accent = ! $is_pro ? 'is-neutral' : ( $email_on ? 'is-green' : 'is-red' );
            ?>

            <div class="<?php echo esc_attr( authica_dashboard_card_class( $email_accent ) ); ?>">
                <div class="authica-ui-card__head">
                    <div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Email Verification', 'authica' ); ?></div>
                    <a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-email_verification' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Email Verification', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-ui-card__body authica-saas-clamp">
                    <?php foreach ( $email_lines as $line ) : ?>
                        <span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

			<?php
			// Card: Bot Protection.
			$bp_lines = array();

            if ( ! $is_pro ) {

                $bp_lines[] = __( 'Helps protect your login, registration and password forms.', 'authica' );
                $bp_lines[] = authica_saas_get_upgrade_link_html();

            } else {

                if ( $bp_on ) {

                    $bp_lines[] = __( 'Turnstile is enabled.', 'authica' );

                    // Line 2: ALWAYS show Geo Access (even when analytics is off).
                    $bp_lines[] = authica_saas_get_geo_access_card_line();

                    $ts_analytics_enabled = (bool) get_option( 'authica_turnstile_analytics_enabled', 0 );

                    if ( $ts_analytics_enabled ) {

                        $today_logins = function_exists( 'authica_saas_get_successful_logins_today' )
                            ? authica_saas_get_successful_logins_today()
                            : null;

                        $today_attempts = function_exists( 'authica_get_turnstile_attempts_today' )
                            ? authica_get_turnstile_attempts_today()
                            : null;

                        // Treat null as 0 so UI never shows dashes.
                        $today_logins   = ( null === $today_logins ) ? 0 : (int) $today_logins;
                        $today_attempts = ( null === $today_attempts ) ? 0 : (int) $today_attempts;

                        $logins_text = sprintf(
                            /* translators: %s: number of logins today */
                            _n( 'Today: %s login', 'Today: %s logins', (int) $today_logins, 'authica' ),
                            number_format_i18n( $today_logins )
                        );

                        $attempts_text = sprintf(
                            /* translators: %s: number of attempts today */
                            _n( '%s attempt', '%s attempts', (int) $today_attempts, 'authica' ),
                            number_format_i18n( $today_attempts )
                        );

                        $bp_lines[] = sprintf(
                            /* translators: 1: logins today text, 2: attempts today text */
                            __( '%1$s • %2$s', 'authica' ),
                            $logins_text,
                            $attempts_text
                        );

                    } else {

                        $bp_lines[] = __( 'Analytics not enabled.', 'authica' );

                    }

                } else {

                    $bp_lines[] = __( 'Helps protect your login, registration, and password reset forms from bots and abuse.', 'authica' );

                }

            }

			$bp_lines  = array_slice( $bp_lines, 0, 3 );
			$bp_accent = ! $is_pro ? 'is-neutral' : ( $bp_on ? 'is-green' : 'is-red' );
			?>

			<div class="<?php echo esc_attr( authica_dashboard_card_class( $bp_accent ) ); ?>">
				<div class="authica-ui-card__head">
					<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Turnstile & Edge Security', 'authica' ); ?></div>
					<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-captcha' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Turnstile & Edge Security', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-ui-card__body authica-saas-clamp">
					<?php foreach ( $bp_lines as $line ) : ?>
						<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<?php
			// Card: Hide WP Login.
			$hide_lines = array();

            if ( $hide_on ) {
                $hide_lines[] = $hide_respond_text;

                $hide_lines[] = sprintf(
                    /* translators: %s: custom login slug */
                    __( 'Custom slug: %s', 'authica' ),
                    $hide_slug
                );

                // 3rd line: show "domain/subdir/slug" (no scheme, not clickable).
                $home  = home_url( '/' );
                $parts = wp_parse_url( $home );

                $host = isset( $parts['host'] ) ? (string) $parts['host'] : '';
                $port = isset( $parts['port'] ) ? ':' . (int) $parts['port'] : '';
                $path = isset( $parts['path'] ) ? (string) $parts['path'] : '';

                $path = '/' . ltrim( $path, '/' );
                $path = rtrim( $path, '/' );

                if ( '' !== $host ) {
                    $pretty_login = $host . $port . $path . '/' . ltrim( (string) $hide_slug, '/' );
                    $pretty_login = preg_replace( '#/+#', '/', $pretty_login ); // collapse double slashes
                } else {
                    $pretty_login = ltrim( (string) $hide_slug, '/' );
                }

                $hide_lines[] = sprintf(
                    /* translators: %s: public login path shown as domain/slug (no scheme) */
                    __( 'Login URL: %s', 'authica' ),
                    $pretty_login
                );
            } elseif ( ! $is_pro ) {
                $hide_lines[] = __( 'Block direct access to wp-login.php and logged-out wp-admin pages.', 'authica' );
                $hide_lines[] = authica_saas_get_upgrade_link_html();
            } else {
                $hide_lines[] = __( 'Block direct access to wp-login.php and logged-out wp-admin pages and choose your custom slug.', 'authica' );
            }

			$hide_lines  = array_slice( $hide_lines, 0, 3 );
			$hide_accent = ! $is_pro ? 'is-neutral' : ( $hide_on ? 'is-green' : 'is-red' );
			?>

			<div class="<?php echo esc_attr( authica_dashboard_card_class( $hide_accent ) ); ?>">
				<div class="authica-ui-card__head">
					<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Hide WP Login', 'authica' ); ?></div>
					<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-hide-login' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Hide WP Login', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-ui-card__body authica-saas-clamp">
					<?php foreach ( $hide_lines as $line ) : ?>
						<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

            <?php
            // Card: Redirect Rules.
            $redir_lines = array();

            if ( $is_pro && function_exists( 'authica_get_redirect_rules' ) ) {

                $rr = (array) authica_get_redirect_rules();

                $fallback_url = trim( (string) ( $rr['fallback'] ?? '' ) );
                $logout_url   = trim( (string) ( $rr['logout'] ?? '' ) );

                // Count role rules with non-empty URL.
                $cnt = 0;
                if ( ! empty( $rr['by_role'] ) && is_array( $rr['by_role'] ) ) {
                    foreach ( $rr['by_role'] as $u ) {
                        if ( ! empty( $u ) ) {
                            $cnt++;
                        }
                    }
                }

                if ( $redirect_on ) {

                    $redir_lines[] = sprintf(
                        /* translators: %s: Login redirect URL. */
                        __( 'Login URL: %1$s', 'authica' ),
                        authica_saas_pretty_url( $fallback_url )
                    );

                    $redir_lines[] = sprintf(
                        /* translators: %s: Logout redirect URL. */
                        __( 'Logout URL: %1$s', 'authica' ),
                        authica_saas_pretty_url( $logout_url )
                    );

                    $redir_lines[] = sprintf(
                        /* translators: %s: Number of role-based redirect rules. */
                        __( 'Role-based redirection: %1$s', 'authica' ),
                        number_format_i18n( $cnt )
                    );

                } else {

                    $redir_lines[] = __( 'Redirect rules are not configured.', 'authica' );
                    $redir_lines[] = __( 'Set a Fallback Login Redirect and a Logout Redirect.', 'authica' );

                    $redir_lines[] = sprintf(
                        /* translators: %s: Number of role-based redirect rules. */
                        __( 'Role-based rules set: %1$s', 'authica' ),
                        number_format_i18n( $cnt )
                    );
                }

            } else {

                $redir_lines[] = __( 'Control where users land after login or logout.', 'authica' );
                $redir_lines[] = authica_saas_get_upgrade_link_html();
            }

            $redir_lines  = array_slice( $redir_lines, 0, 3 );

            // Your requirement: yellow when off (including Free), green when configured.
            $redir_accent = $redirect_on ? 'is-green' : 'is-neutral';
            ?>

            <div class="<?php echo esc_attr( authica_dashboard_card_class( $redir_accent ) ); ?>">
                <div class="authica-ui-card__head">
                    <div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Redirect Rules', 'authica' ); ?></div>
                    <a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-redirects' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Redirect Rules', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-ui-card__body authica-saas-clamp">
                    <?php foreach ( $redir_lines as $line ) : ?>
                        <span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

			<?php
			// Card: IP Restriction.
            $ip_lines = array();

            if ( $ip_on ) {
                $ip_lines = array_merge( $ip_lines, $authica_saas_split_hint( $ip_hint ) );

                if ( empty( $ip_lines ) ) {
                    $ip_lines[] = __( 'IP restriction is enabled.', 'authica' );
                }

                // Keep max 2 lines from policy hint so we always have room for counts on line 3.
                $ip_lines = array_slice( $ip_lines, 0, 2 );

                // ---- Deny List count (unique entries) ----
                $deny_raw   = (string) get_option( 'authica_ip_deny_list', '' );
                $deny_seen  = array();
                $deny_count = 0;

                if ( '' !== trim( $deny_raw ) ) {
                    $deny_lines = preg_split( '/\R/u', $deny_raw ) ?: array();
                    foreach ( $deny_lines as $line ) {
                        $line = trim( (string) $line );
                        if ( '' === $line ) {
                            continue;
                        }

                        // Skip pure comment lines.
                        if ( isset( $line[0] ) && '#' === $line[0] ) {
                            continue;
                        }

                        // Same tokenization style you use elsewhere: stop at whitespace, #, or |.
                        $val = trim( (string) ( preg_split( '/\s+|#|\|/', $line, 2 )[0] ?? '' ) );
                        if ( '' === $val ) {
                            continue;
                        }

                        $deny_seen[ $val ] = true;
                    }

                    $deny_count = count( $deny_seen );
                }

                // ---- Stealth List count (active entries) ----
                $stealth_count = 0;

                if ( function_exists( 'authica_get_stealth_404_rows' ) ) {
                    $rows = authica_get_stealth_404_rows();
                    if ( is_array( $rows ) ) {
                        $stealth_count = count( $rows );
                    }
                } else {
                    // Fallback (if helper isn't loaded here): count non-expired rows from meta.
                    $meta = get_option( 'authica_stealth_404_meta', array() );
                    if ( is_array( $meta ) && ! empty( $meta ) ) {
                        $now           = time();
                        $default_hours = (int) get_option( 'authica_stealth_404_duration', 24 );
                        $default_hours = max( 0, $default_hours );

                        foreach ( $meta as $ip => $data ) {
                            $ip = trim( (string) $ip );
                            if ( '' === $ip ) {
                                continue;
                            }

                            $added = 0;
                            $hours = $default_hours;

                            if ( is_array( $data ) ) {
                                if ( isset( $data['added'] ) ) {
                                    $added = (int) $data['added'];
                                } elseif ( isset( $data['first_seen'] ) ) {
                                    $added = (int) $data['first_seen'];
                                }

                                if ( isset( $data['duration'] ) ) {
                                    $hours = max( 0, (int) $data['duration'] );
                                }
                            } elseif ( is_numeric( $data ) ) {
                                $added = (int) $data;
                            }

                            // Skip expired timed entries.
                            if ( $added > 0 && $hours > 0 ) {
                                $expires_ts = $added + ( $hours * HOUR_IN_SECONDS );
                                if ( $expires_ts <= $now ) {
                                    continue;
                                }
                            }

                            $stealth_count++;
                        }
                    }
                }

                $ip_lines[] = sprintf(
                    /* translators: 1: deny list count, 2: stealth list count */
                    __( 'Deny List: %1$s • Stealth List: %2$s', 'authica' ),
                    number_format_i18n( $deny_count ),
                    number_format_i18n( $stealth_count )
                );

            } elseif ( ! $is_pro ) {
                $ip_lines[] = __( 'Control who can access your login, admin area and API endpoints.', 'authica' );
                $ip_lines[] = authica_saas_get_upgrade_link_html();
            } else {
                $ip_lines[] = __( 'Control who can access your login, admin area and API endpoints based on their IP address.', 'authica' );
            }

            $ip_lines  = array_slice( $ip_lines, 0, 3 );
            $ip_accent = $ip_on ? 'is-green' : ( ! $is_pro ? 'is-neutral' : 'is-red' );
			?>

			<div class="<?php echo esc_attr( authica_dashboard_card_class( $ip_accent ) ); ?>">
				<div class="authica-ui-card__head">
					<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'IP Restriction', 'authica' ); ?></div>
					<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-ip_restriction' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open IP Restriction', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-ui-card__body authica-saas-clamp">
					<?php foreach ( $ip_lines as $line ) : ?>
						<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

            <?php
            // Card: Brute Force Protection.
            $brute_lines = array();

            if ( $brute_on ) {
                $brute_lines = array_merge( $brute_lines, $authica_saas_split_hint( $brute_hint ) );

                if ( empty( $brute_lines ) ) {
                    $brute_lines[] = __( 'Brute force protection is enabled.', 'authica' );
                }

                // Keep only 2 lines from the hint so we always have room for the counter on line 3.
                $brute_lines = array_slice( $brute_lines, 0, 2 );

                $events = authica_saas_get_brute_auto_added_total();

                $events_text = sprintf(
                    /* translators: %s: number of auto-block events */
                    _n( '%s event', '%s events', $events, 'authica' ),
                    number_format_i18n( $events )
                );

                $brute_lines[] = sprintf(
                    /* translators: %s: auto-block events text (e.g. "3 events") */
                    __( 'Auto-block: %s', 'authica' ),
                    $events_text
                );

            } elseif ( ! $is_pro ) {
                $brute_lines[] = __( 'Monitors failed login attempts and blocks aggressive attackers.', 'authica' );
                $brute_lines[] = authica_saas_get_upgrade_link_html();
            } else {
                $brute_lines[] = __( 'Monitors failed login attempts by IP and automatically blocks aggressive attackers.', 'authica' );
            }

            $brute_lines  = array_slice( $brute_lines, 0, 3 );
            $brute_accent = $brute_on ? 'is-green' : ( ! $is_pro ? 'is-neutral' : 'is-red' );
            ?>

            <div class="<?php echo esc_attr( authica_dashboard_card_class( $brute_accent ) ); ?>">
                <div class="authica-ui-card__head">
                    <div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></div>
                    <a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-brute' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Brute Force Protection', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-ui-card__body authica-saas-clamp">
                    <?php foreach ( $brute_lines as $line ) : ?>
                        <span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php

            // Card: 2FA (TOTP).
            $twofa_lines     = array();
            $twofa_available = ( $is_pro && function_exists( 'authica_2fa_is_enabled_globally' ) );

            if ( $twofa_on ) {

                // Pull current settings from the 2FA page options (same ones used in authica-2fa.php).
                $enforcement = sanitize_key( (string) get_option( 'authica_2fa_enforcement', 'optional' ) );
                $scope       = sanitize_key( (string) get_option( 'authica_2fa_scope', 'admins' ) );

                // Short, dashboard-friendly labels (prevents overflow).
                switch ( $enforcement ) {
                    case 'required':
                        $enforcement_label = __( 'Required', 'authica' );
                        break;
                    case 'optional':
                    default:
                        $enforcement_label = __( 'Optional', 'authica' );
                        break;
                }

                switch ( $scope ) {
                    case 'all':
                        $scope_label = __( 'All users', 'authica' );
                        break;
                    case 'editor_plus':
                        $scope_label = __( 'Editors and higher', 'authica' );
                        break;
                    case 'admins':
                    default:
                        $scope_label = __( 'Administrators only', 'authica' );
                        break;
                }

                // First 2 lines: Enforcement + Scope.
                $twofa_lines[] = sprintf(
                    /* translators: %s: enforcement mode label (Optional/Required) */
                    __( 'Enforcement mode: %s', 'authica' ),
                    $enforcement_label
                );

                $twofa_lines[] = sprintf(
                    /* translators: %s: scope label (who is affected) */
                    __( 'Who is affected: %s', 'authica' ),
                    $scope_label
                );

                // Third line: enrolled count (unchanged).
                $enrolled = function_exists( 'authica_2fa_count_enrolled_users' )
                    ? authica_2fa_count_enrolled_users()
                    : 0;

                $enrolled = ( null === $enrolled ) ? 0 : (int) $enrolled;

                $twofa_lines[] = sprintf(
                    /* translators: %s: number of users currently enrolled in TOTP 2FA */
                    __( 'Currently enrolled in TOTP 2FA: %s', 'authica' ),
                    number_format_i18n( $enrolled )
                );

            } elseif ( ! $is_pro ) {

                $twofa_lines[] = __( 'Require one-time codes (TOTP) to log in for selected users or roles.', 'authica' );
                $twofa_lines[] = authica_saas_get_upgrade_link_html();

            } else {

                $twofa_lines[] = __( 'Require one-time codes (TOTP) to log in for selected users or roles.', 'authica' );

                // Only show an explicit disabled line if the 2FA module is actually available.
                if ( $twofa_available ) {
                    $twofa_lines[] = __( 'Two-Factor Authentication is disabled.', 'authica' );
                }
            }

            $twofa_lines  = array_slice( $twofa_lines, 0, 3 );
            $twofa_accent = $twofa_on ? 'is-green' : ( ! $is_pro ? 'is-neutral' : 'is-red' );
            ?>

            <div class="<?php echo esc_attr( authica_dashboard_card_class( $twofa_accent ) ); ?>">
                <div class="authica-ui-card__head">
                    <div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Two-Factor Authentication', 'authica' ); ?></div>
                    <a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-2fa' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open 2FA (TOTP)', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-ui-card__body authica-saas-clamp">
                    <?php foreach ( $twofa_lines as $line ) : ?>
                        <span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

			<?php
            // Card: Logging & Alerts.
            $log_lines = $is_pro
                ? array( (string) $log_line_1, (string) $log_line_2, (string) $log_line_3 )
                : array( (string) $log_line_1, (string) $log_line_2 );

            $log_lines = array_values(
                array_filter(
                    $log_lines,
                    static function ( $v ) {
                        return '' !== trim( (string) $v );
                    }
                )
            );

            $log_lines  = array_slice( $log_lines, 0, 3 );
            $log_accent = ! $is_pro ? 'is-neutral' : ( $log_feature_on ? 'is-green' : 'is-neutral' );
			?>

			<div class="<?php echo esc_attr( authica_dashboard_card_class( $log_accent ) ); ?>">
				<div class="authica-ui-card__head">
					<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Logging, Reports & Alerts', 'authica' ); ?></div>
					<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-logging' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Logging, Reports & Alerts', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-ui-card__body authica-saas-clamp">
					<?php foreach ( $log_lines as $line ) : ?>
						<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<?php
			// Card: Emergency Lockout (red when enabled).
			$em_lines = array();

            if ( $em_on ) {
                $em_lines = array_merge( $em_lines, $authica_saas_split_hint( $em_hint, 3 ) );
                if ( empty( $em_lines ) ) {
                    $em_lines[] = __( 'Emergency lockout is enabled.', 'authica' );
                }
			} elseif ( ! $is_pro ) {
				$em_lines[] = __( 'Temporarily blocks logins during suspicious activity.', 'authica' );
				$em_lines[] = authica_saas_get_upgrade_link_html();
			} else {
				$em_lines[] = __( 'Temporarily blocks logins if you suspect a breach, suspicious logins, malware or brute-force attacks.', 'authica' );
			}

			$em_lines  = array_slice( $em_lines, 0, 3 );
			$em_accent = $em_on ? 'is-red' : ( ! $is_pro ? 'is-neutral' : 'is-green' );
			?>

			<div class="<?php echo esc_attr( authica_dashboard_card_class( $em_accent ) ); ?>">
				<div class="authica-ui-card__head">
					<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Emergency Lockout', 'authica' ); ?></div>
					<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-emergency_lockout' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Emergency Lockout', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-ui-card__body authica-saas-clamp">
					<?php foreach ( $em_lines as $line ) : ?>
						<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- 3 UTILITY CARDS (reversed gradient, no accent bar) -->

			<div class="<?php echo esc_attr( authica_dashboard_card_class( 'plain', array( 'authica-dashboard-card--appearance' ) ) ); ?>">
				<div class="authica-ui-card__head">
					<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Appearance', 'authica' ); ?></div>
					<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-customizer' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Appearance', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-ui-card__body authica-saas-clamp">
					<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php esc_html_e( 'Style every part of the login page using WordPress Customizer with live preview and instant updates.', 'authica' ); ?></span>
				</div>
			</div>

			<div class="<?php echo esc_attr( authica_dashboard_card_class( 'plain' ) ); ?>">
				<div class="authica-ui-card__head">
					<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Backup & Restore', 'authica' ); ?></div>
					<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-backup' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Backup & Restore', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-ui-card__body authica-saas-clamp">
					<span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php esc_html_e( 'Save a backup of your settings and restore them anytime. Perfect for testing, recovery or migrations.', 'authica' ); ?></span>
				</div>
			</div>
            <?php
            // Card: Login Methods.
            $sl_lines = array();

            $sl_on            = false;
            $prov_count       = 0;
            $pk_on            = false;
            $pk_enrolled_cnt  = 0;
            $ml_on            = false;
            $ml_user_cnt      = 0;

            if ( $is_pro ) {
                $sl_on = (bool) get_option( 'authica_social_login_enabled', false );

                $prov = get_option( 'authica_social_login_providers', array() );
                if ( is_array( $prov ) ) {
                    foreach ( $prov as $row ) {
                        if ( is_array( $row ) && ! empty( $row['enabled'] ) ) {
                            $prov_count++;
                        }
                    }
                }

                $pk_on = (bool) get_option( 'authica_passkeys_enabled', false );

				if ( function_exists( 'authica_passkeys_count_enrolled_users' ) ) {
					$pk_enrolled_cnt = (int) authica_passkeys_count_enrolled_users();
				}

                $ml_on = (bool) get_option( 'authica_auto_login_enabled', false );
                $ids   = get_option( 'authica_auto_login_user_ids', array() );
                if ( is_array( $ids ) ) {
                    $ids = array_filter( array_map( 'absint', $ids ) );
                    foreach ( $ids as $uid ) {
                        if ( $uid > 0 && get_user_by( 'id', (int) $uid ) ) {
                            $ml_user_cnt++;
                        }
                    }
                }
            }

            if ( ! $is_pro ) {
                $sl_lines[] = __( 'Social sign-in, Passkeys, and Magic Links help users sign in faster.', 'authica' );
                $sl_lines[] = authica_saas_get_upgrade_link_html();
            } else {
                if ( $sl_on ) {
                    $line1 = __( 'Social login is enabled.', 'authica' );
                    if ( $prov_count > 0 ) {
                      $line1 .= ' ' . sprintf(
                          /* translators: %s: number of enabled social login providers. */
                          _n( '%s provider.', '%s providers.', (int) $prov_count, 'authica' ),
                          number_format_i18n( (int) $prov_count )
                      );
                    }
                } else {
                    $line1 = __( 'Social login is disabled.', 'authica' );
                }

                if ( $pk_on ) {
                    /* translators: %s: number of users enrolled in passkeys. */
                    $line2 = __( 'Passkeys are enabled.', 'authica' ) . ' ' . sprintf(
                        /* translators: %s: number of users enrolled in passkeys. */
                        _n( '%s user.', '%s users.', (int) $pk_enrolled_cnt, 'authica' ),
                        number_format_i18n( (int) $pk_enrolled_cnt )
                    );
                } else {
                    $line2 = __( 'Passkeys are disabled.', 'authica' );
                }

                if ( $ml_on ) {
                    /* translators: %s: number of users with Magic Links enabled. */
                    $line3 = __( 'Magic Links are enabled.', 'authica' ) . ' ' . sprintf(
                        /* translators: %s: number of users with Magic Links. */
                        _n( '%s user.', '%s users.', (int) $ml_user_cnt, 'authica' ),
                        number_format_i18n( (int) $ml_user_cnt )
                    );
                } else {
                    $line3 = __( 'Magic Links are disabled.', 'authica' );
                }

                $sl_lines[] = $line1;
                $sl_lines[] = $line2;
                $sl_lines[] = $line3;
            }

            $sl_lines = array_slice( $sl_lines, 0, 3 );
            ?>

            <div class="<?php echo esc_attr( authica_dashboard_card_class( 'plain' ) ); ?>">
                <div class="authica-ui-card__head">
                    <div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php echo esc_html( __( 'Login Methods', 'authica' ) ); ?></div>

                    <a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-card-link' ) ) ); ?>"
                        href="<?php echo esc_url( admin_url( 'admin.php?page=authica-social-login' ) ); ?>"
                        draggable="false"
                        aria-label="<?php echo esc_attr( __( 'Open Login Methods', 'authica' ) ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>

                <div class="authica-ui-card__body authica-saas-clamp">
                    <?php foreach ( $sl_lines as $line ) : ?>
                        <span class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-ui-card__line' ) ) ); ?>"><?php authica_saas_render_card_line( (string) $line ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>


			<!-- RIGHT SIDE TEXT COLUMN -->
			<aside class="authica-saas-side" aria-label="<?php esc_attr_e( 'Authica sidebar', 'authica' ); ?>">
				<section class="authica-saas-side__section authica-saas-side__section--notes authica-saas-side__section--last">
					<form method="post" class="authica-saas-side__notes-form" data-authica-notes-form="1" autocomplete="off" data-has-info-tab="<?php echo $is_agency ? '0' : '1'; ?>" data-max-length="<?php echo esc_attr( $agency_note_max_length ); ?>" data-initial-theme="<?php echo esc_attr( wp_json_encode( $theme_settings ) ); ?>">
						<?php wp_nonce_field( 'authica_save_agency_notes', 'authica_agency_notes_nonce' ); ?>
						<label class="screen-reader-text" for="authica-agency-site-notes"><?php esc_html_e( 'Site Notes', 'authica' ); ?></label>
						<input type="hidden" name="authica_agency_site_notes_active" value="<?php echo esc_attr( $agency_notes_active ); ?>" class="authica-saas-side__notes-active" data-initial-active="<?php echo esc_attr( $agency_notes_active ); ?>">
						<input type="hidden" name="authica_agency_site_notes_payload" value="" class="authica-saas-side__notes-payload">
						<?php foreach ( array_keys( $agency_notes ) as $slot_key ) : ?>
							<input
								type="hidden"
								name="authica_agency_site_notes_slots[<?php echo esc_attr( $slot_key ); ?>]"
								value="<?php echo esc_attr( isset( $agency_notes[ $slot_key ] ) ? (string) $agency_notes[ $slot_key ] : '' ); ?>"
								class="authica-saas-side__notes-slot"
								data-slot="<?php echo esc_attr( $slot_key ); ?>"
								data-initial-value="<?php echo esc_attr( isset( $agency_notes[ $slot_key ] ) ? (string) $agency_notes[ $slot_key ] : '' ); ?>"
								autocomplete="off"
							>
						<?php endforeach; ?>

						<?php if ( ! $is_agency ) : ?>
							<div class="authica-saas-side__info-box<?php echo ( 'i' === $agency_notes_active ) ? ' is-active authica-is-active' : ''; ?>" data-authica-notes-info<?php echo ( 'i' === $agency_notes_active ) ? '' : ' hidden'; ?>>
								<?php if ( ! $wl && 'agency' !== $plan ) : ?>
									<?php $creator_url = (string) apply_filters( 'authica_creator_program_url', 'https://authica.net/creator-program/' ); ?>
                                    <div class="authica-saas-side__info-group">
                                        <div class="authica-saas-side__info-title"><?php esc_html_e( 'Creator Program', 'authica' ); ?></div>
                                        <p class="authica-saas-side__info-text"><?php esc_html_e( 'We’re inviting WordPress creators to publish an honest Authica walkthrough on YouTube.', 'authica' ); ?></p>
                                        <div class="authica-saas-side__info-links">
                                            <a href="<?php echo esc_url( $creator_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Find out more →', 'authica' ); ?></a>
                                        </div>
                                    </div>
								<?php endif; ?>

								<?php if ( ! $wl ) : ?>
									<div class="authica-saas-side__info-group">
										<div class="authica-saas-side__info-title"><?php esc_html_e( 'Help others discover Authica!', 'authica' ); ?></div>
										<p class="authica-saas-side__info-text"><?php esc_html_e( 'If Authica helps you, a quick note goes a long way:', 'authica' ); ?></p>
										<div class="authica-saas-side__info-links">
											<a href="https://wordpress.org/plugins/authica/#reviews" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Leave a five-star review on WordPress.org', 'authica' ); ?>">
												<?php
												/* translators: %s: five star rating (★★★★★). */
												printf( esc_html__( 'Leave a %s review', 'authica' ), '★★★★★' );
												?>
											</a>
											<a href="https://wordpress.org/support/plugin/authica/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Report an issue', 'authica' ); ?></a>
											<a href="https://authica.net/contact/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Request a feature', 'authica' ); ?></a>
										</div>
									</div>
								<?php endif; ?>

								<div class="authica-saas-side__info-group">
									<div class="authica-saas-side__info-title"><?php esc_html_e( 'Coming Soon', 'authica' ); ?></div>
									<p class="authica-saas-side__info-text"><?php esc_html_e( 'We’re actively building more security and control features.', 'authica' ); ?></p>
									<p class="authica-saas-side__info-text">
										<?php esc_html_e( 'Have a request? We’d love to hear it!', 'authica' ); ?>
										<?php if ( ! $wl ) : ?>
											<br><a href="<?php echo esc_url( 'https://authica.net/contact/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Contact us.', 'authica' ); ?></a>
										<?php endif; ?>
									</p>
								</div>

								<div class="authica-saas-side__info-group">
									<div class="authica-saas-side__info-title"><?php esc_html_e( 'Resources', 'authica' ); ?></div>
									<?php if ( ! $wl ) : ?>
										<div class="authica-saas-side__info-links authica-saas-side__info-links--row">
											<a href="<?php echo esc_url( 'https://authica.net' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Website', 'authica' ); ?></a>
											<a href="<?php echo esc_url( 'https://authica.net/documentation/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Documentation', 'authica' ); ?></a>
											<a href="<?php echo esc_url( 'https://authica.net/contact/' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Support', 'authica' ); ?></a>
										</div>
									<?php else : ?>
										<p class="authica-saas-side__info-text"><?php esc_html_e( 'Contact your site provider for support.', 'authica' ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-regular', array( 'authica-saas-side__settings-box' ) ) ); ?><?php echo ( 's' === $agency_notes_active ) ? ' is-active authica-is-active' : ''; ?>" data-authica-notes-settings<?php echo ( 's' === $agency_notes_active ) ? '' : ' hidden'; ?>>
							<div class="authica-ui-card__body authica-saas-side__settings-body">
								<div class="authica-ui-card__head authica-saas-side__settings-head">
									<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title', 'authica-saas-side__info-title' ) ) ); ?>"><?php esc_html_e( 'Admin Settings', 'authica' ); ?></div>
								</div>

								<div class="authica-saas-side__auto-theme-row">
									<label class="<?php echo esc_attr( authica_dashboard_ui_token_class( $theme_auto_checkbox_token, array( 'authica-saas-side__auto-theme-toggle' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $theme_auto_checkbox_token ); ?>">
										<input type="checkbox" name="authica_admin_ui[auto_daylight]" value="1" data-authica-theme-auto="1" <?php checked( ! empty( $theme_settings['auto_daylight'] ) ); ?> />
										<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
										<span class="authica-ui-check-control__text"><?php esc_html_e( 'Automatic Light/Dark Mode', 'authica' ); ?></span>
									</label>
								</div>

								<div class="authica-saas-side__settings-grid">
									<label class="authica-saas-side__field">
										<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Theme Mode', 'authica' ); ?></span>
										<?php
										authica_dashboard_render_selectbox(
											array(
												'name'              => 'authica_admin_ui[mode]',
												'current'           => $theme_settings['mode'],
												'options'           => $theme_mode_options,
												'select_data_attr'  => 'data-authica-theme-mode',
												'wrapper_data_attr' => 'data-authica-dashboard-theme-mode',
												'menu_id'           => 'authica-dashboard-theme-mode-menu',
											)
										);
										?>
									</label>

									<label class="authica-saas-side__field">
										<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Palette', 'authica' ); ?></span>
										<?php
										authica_dashboard_render_selectbox(
											array(
												'name'              => 'authica_admin_ui[preset]',
												'current'           => $theme_settings['preset'],
												'options'           => $theme_preset_options,
												'select_data_attr'  => 'data-authica-theme-preset',
												'wrapper_data_attr' => 'data-authica-dashboard-theme-preset',
												'menu_id'           => 'authica-dashboard-theme-preset-menu',
											)
										);
										?>
									</label>
								</div>

								<div class="authica-saas-side__swatches">
									<label class="authica-saas-side__swatchfield">
										<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Primary', 'authica' ); ?></span>
										<div class="authica-saas-side__swatchcontrol">
											<span class="authica-saas-side__swatchshell">
												<input type="color" name="authica_admin_ui[primary]" value="<?php echo esc_attr( $theme_settings['primary'] ); ?>" data-authica-theme-color="primary">
											</span>
											<code class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>" data-authica-theme-value="primary"><?php echo esc_html( strtoupper( $theme_settings['primary'] ) ); ?></code>
										</div>
									</label>
									<label class="authica-saas-side__swatchfield">
										<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Secondary', 'authica' ); ?></span>
										<div class="authica-saas-side__swatchcontrol">
											<span class="authica-saas-side__swatchshell">
												<input type="color" name="authica_admin_ui[secondary]" value="<?php echo esc_attr( $theme_settings['secondary'] ); ?>" data-authica-theme-color="secondary">
											</span>
											<code class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>" data-authica-theme-value="secondary"><?php echo esc_html( strtoupper( $theme_settings['secondary'] ) ); ?></code>
										</div>
									</label>
									<label class="authica-saas-side__swatchfield">
										<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Accent', 'authica' ); ?></span>
										<div class="authica-saas-side__swatchcontrol">
											<span class="authica-saas-side__swatchshell">
												<input type="color" name="authica_admin_ui[accent]" value="<?php echo esc_attr( $theme_settings['accent'] ); ?>" data-authica-theme-color="accent">
											</span>
											<code class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>" data-authica-theme-value="accent"><?php echo esc_html( strtoupper( $theme_settings['accent'] ) ); ?></code>
										</div>
									</label>
								</div>

								<div class="authica-saas-side__info-group authica-saas-side__info-group--settings">
									<div class="authica-saas-side__info-title <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Corner Radius', 'authica' ); ?></div>
									<div class="authica-saas-side__radius-grid">
										<label class="authica-saas-side__radiusfield">
											<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Top Left', 'authica' ); ?></span>
											<?php authica_dashboard_render_numberbox( array( 'name' => 'authica_admin_ui[radius_tl]', 'value' => $theme_settings['radius_tl'], 'min' => 0, 'max' => 48, 'step' => 1, 'data_attr_name' => 'data-authica-theme-radius', 'data_attr_value' => 'radius_tl', 'id' => 'authica-dashboard-radius-tl' ) ); ?>
										</label>
										<label class="authica-saas-side__radiusfield">
											<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Top Right', 'authica' ); ?></span>
											<?php authica_dashboard_render_numberbox( array( 'name' => 'authica_admin_ui[radius_tr]', 'value' => $theme_settings['radius_tr'], 'min' => 0, 'max' => 48, 'step' => 1, 'data_attr_name' => 'data-authica-theme-radius', 'data_attr_value' => 'radius_tr', 'id' => 'authica-dashboard-radius-tr' ) ); ?>
										</label>
										<label class="authica-saas-side__radiusfield">
											<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Bottom Right', 'authica' ); ?></span>
											<?php authica_dashboard_render_numberbox( array( 'name' => 'authica_admin_ui[radius_br]', 'value' => $theme_settings['radius_br'], 'min' => 0, 'max' => 48, 'step' => 1, 'data_attr_name' => 'data-authica-theme-radius', 'data_attr_value' => 'radius_br', 'id' => 'authica-dashboard-radius-br' ) ); ?>
										</label>
										<label class="authica-saas-side__radiusfield">
											<span class="authica-saas-side__field-label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Bottom Left', 'authica' ); ?></span>
											<?php authica_dashboard_render_numberbox( array( 'name' => 'authica_admin_ui[radius_bl]', 'value' => $theme_settings['radius_bl'], 'min' => 0, 'max' => 48, 'step' => 1, 'data_attr_name' => 'data-authica-theme-radius', 'data_attr_value' => 'radius_bl', 'id' => 'authica-dashboard-radius-bl' ) ); ?>
										</label>
									</div>
								</div>
							</div>
						</div>
						<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-regular', array( 'authica-saas-side__notes-box' ) ) ); ?><?php echo ( ( ! $is_agency && 'i' === $agency_notes_active ) || 's' === $agency_notes_active ) ? '' : ' is-active authica-is-active'; ?>" data-authica-notes-box<?php echo ( ( ! $is_agency && 'i' === $agency_notes_active ) || 's' === $agency_notes_active ) ? ' hidden' : ''; ?>>
							<div class="authica-ui-card__body authica-saas-side__notes-box-body">
								<textarea
							id="authica-agency-site-notes"
							name="authica_agency_site_notes_editor"
							class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-textarea-70', array( 'authica-dashboard-notes-editor', 'authica-ui-body' ) ) ); ?><?php echo ( ( ! $is_agency && 'i' === $agency_notes_active ) || 's' === $agency_notes_active ) ? ' is-hidden' : ''; ?>"
							rows="9"
							autocomplete="off"
							spellcheck="false"
							placeholder="<?php echo esc_attr__( 'Site notes and reminders.', 'authica' ); ?>"
							<?php echo ( ( ! $is_agency && 'i' === $agency_notes_active ) || 's' === $agency_notes_active ) ? ' disabled' : ''; ?>
						><?php echo esc_textarea( isset( $agency_notes[ $agency_notes_active ] ) ? $agency_notes[ $agency_notes_active ] : '' ); ?></textarea>
							</div>
						</div>
						<div class="authica-saas-side__toolbar">
							<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-tabs-30', array( 'authica-dashboard-toolbar-tabs' ), array( 'authica-saas-side__tabs' ) ) ); ?>" role="tablist" data-authica-ui-tabs="1" aria-label="<?php esc_attr_e( 'Dashboard utility tabs', 'authica' ); ?>">
								<?php if ( ! $is_agency ) : ?>
									<button
										type="button"
										class="authica-saas-side__tab authica-ui-tabs__item authica-saas-side__tab--info<?php echo ( 'i' === $agency_notes_active ) ? ' authica-is-active' : ''; ?>"
										data-slot="i"
										role="tab"
										aria-selected="<?php echo ( 'i' === $agency_notes_active ) ? 'true' : 'false'; ?>"
										aria-pressed="<?php echo ( 'i' === $agency_notes_active ) ? 'true' : 'false'; ?>"
										aria-label="<?php esc_attr_e( 'Info', 'authica' ); ?>"
									>
										<span class="authica-ui-tabs__label authica-saas-side__tab-info-glyph" aria-hidden="true">i</span>
										<span class="screen-reader-text"><?php esc_html_e( 'Info', 'authica' ); ?></span>
									</button>
								<?php endif; ?>
								<?php foreach ( $visible_note_slots as $slot_key ) : ?>
									<button
										type="button"
										class="authica-saas-side__tab authica-ui-tabs__item<?php echo ( $agency_notes_active === $slot_key ) ? ' authica-is-active' : ''; ?>"
										data-slot="<?php echo esc_attr( $slot_key ); ?>"
										role="tab"
										aria-selected="<?php echo ( $agency_notes_active === $slot_key ) ? 'true' : 'false'; ?>"
										aria-pressed="<?php echo ( $agency_notes_active === $slot_key ) ? 'true' : 'false'; ?>"
									>
										<span class="authica-ui-tabs__label"><?php echo esc_html( $slot_key ); ?></span>
									</button>
								<?php endforeach; ?>
								<button
									type="button"
									class="authica-saas-side__tab authica-ui-tabs__item authica-saas-side__tab--settings<?php echo ( 's' === $agency_notes_active ) ? ' authica-is-active' : ''; ?>"
									data-slot="s"
									role="tab"
									aria-selected="<?php echo ( 's' === $agency_notes_active ) ? 'true' : 'false'; ?>"
									aria-pressed="<?php echo ( 's' === $agency_notes_active ) ? 'true' : 'false'; ?>"
									aria-label="<?php esc_attr_e( 'Settings', 'authica' ); ?>"
									>
										<span class="authica-ui-tabs__label" aria-hidden="true"><span class="dashicons dashicons-admin-generic"></span></span>
										<span class="screen-reader-text"><?php esc_html_e( 'Settings', 'authica' ); ?></span>
									</button>
							</div>
							<button type="submit" class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-dashboard-notes-save' ), array( 'authica-saas-side__save' ) ) ); ?>" data-label-default="<?php echo esc_attr__( 'Save Changes', 'authica' ); ?>" data-label-saving="<?php echo esc_attr__( 'Saving...', 'authica' ); ?>" data-label-saved="<?php echo esc_attr__( 'Saved', 'authica' ); ?>" data-label-too-long="<?php echo esc_attr__( 'Too Long', 'authica' ); ?>"><span class="authica-ui-btn__label"><?php esc_html_e( 'Save Changes', 'authica' ); ?></span></button>
						</div>
						<div class="authica-saas-side__notes-status" aria-live="polite"></div>
					</form>
				</section>
			</aside>
			<!-- /RIGHT SIDE -->

		</div>
		<!-- /GRID -->

		<?php
		$dashboard_security_reports_enabled = $is_pro && authica_dashboard_security_reports_widget_enabled();
		$dashboard_security_reports_range   = (string) apply_filters( 'authica_dashboard_security_reports_range', '7d' );
		$dashboard_security_reports_label   = authica_dashboard_security_reports_range_label( $dashboard_security_reports_range );
		$dashboard_security_reports_cards   = array();

		if (
			$dashboard_security_reports_enabled &&
			function_exists( 'authica_logging_get_filtered_rows' ) &&
			function_exists( 'authica_logging_build_report_data' )
		) {
			$dashboard_security_report_rows = authica_logging_get_filtered_rows( array( 'range' => $dashboard_security_reports_range ) );
			$dashboard_security_report_data = authica_logging_build_report_data( $dashboard_security_report_rows, $dashboard_security_reports_range );
			$dashboard_security_reports_slice_limit = authica_dashboard_security_reports_slice_limit();
			$timeline_slices = authica_dashboard_security_reports_prepare_timeline( isset( $dashboard_security_report_data['timeline'] ) && is_array( $dashboard_security_report_data['timeline'] ) ? $dashboard_security_report_data['timeline'] : array(), $dashboard_security_reports_slice_limit );
			$timeline_focus = authica_dashboard_security_reports_get_focus_slice( $timeline_slices );
			$event_counts = isset( $dashboard_security_report_data['events_all'] ) && is_array( $dashboard_security_report_data['events_all'] ) ? $dashboard_security_report_data['events_all'] : ( isset( $dashboard_security_report_data['events'] ) && is_array( $dashboard_security_report_data['events'] ) ? $dashboard_security_report_data['events'] : array() );
			$event_slices = authica_dashboard_security_reports_prepare_ranked(
				$event_counts,
				$dashboard_security_reports_slice_limit,
				function ( string $event_type ): string {
					return function_exists( 'authica_logging_get_report_event_label' ) ? authica_logging_get_report_event_label( $event_type ) : $event_type;
				},
				__( 'The Others', 'authica' ),
				false
			);
			$event_total = array_sum( array_map( 'intval', $event_counts ) );
			$country_slices = authica_dashboard_security_reports_prepare_ranked(
				isset( $dashboard_security_report_data['countries_all'] ) && is_array( $dashboard_security_report_data['countries_all'] ) ? $dashboard_security_report_data['countries_all'] : ( isset( $dashboard_security_report_data['countries'] ) && is_array( $dashboard_security_report_data['countries'] ) ? $dashboard_security_report_data['countries'] : array() ),
				$dashboard_security_reports_slice_limit,
				null,
				__( 'The Others', 'authica' ),
				false
			);
			$country_focus = authica_dashboard_security_reports_get_focus_slice( $country_slices );
			$username_slices = authica_dashboard_security_reports_prepare_ranked(
				isset( $dashboard_security_report_data['usernames_all'] ) && is_array( $dashboard_security_report_data['usernames_all'] ) ? $dashboard_security_report_data['usernames_all'] : ( isset( $dashboard_security_report_data['usernames'] ) && is_array( $dashboard_security_report_data['usernames'] ) ? $dashboard_security_report_data['usernames'] : array() ),
				$dashboard_security_reports_slice_limit,
				null,
				__( 'The Others', 'authica' ),
				false
			);
			$username_primary = ! empty( $username_slices[0] ) && is_array( $username_slices[0] ) ? $username_slices[0] : array();

			$dashboard_security_reports_cards = array(
				array(
					'title'               => __( 'Event Volume Over Time', 'authica' ),
					'slices'              => $timeline_slices,
					'center_value'        => ! empty( $timeline_focus ) ? (string) number_format_i18n( (int) $timeline_focus['count'] ) : '',
					'center_label'        => ! empty( $timeline_focus['label'] ) ? (string) $timeline_focus['label'] : '',
					'center_count_target' => ! empty( $timeline_focus ) ? (int) $timeline_focus['count'] : null,
					'legend_sort'         => 'count_desc',
				),
				array(
					'title'               => __( 'Top Event Types', 'authica' ),
					'slices'              => $event_slices,
					'center_count_target' => (int) $event_total,
				),
				array(
					'title'               => __( 'Top Countries', 'authica' ),
					'slices'              => $country_slices,
					'center_value'        => ! empty( $country_focus ) ? number_format_i18n( (int) $country_focus['count'] ) : '',
					'center_label'        => ! empty( $country_focus['label'] ) ? (string) $country_focus['label'] : '',
					'center_count_target' => ! empty( $country_focus ) ? (int) $country_focus['count'] : null,
				),
				array(
					'title'               => __( 'Most Targeted Usernames', 'authica' ),
					'slices'              => $username_slices,
					'center_value'        => ! empty( $username_primary ) ? number_format_i18n( (int) $username_primary['count'] ) : '',
					'center_label'        => ! empty( $username_primary['label'] ) ? (string) $username_primary['label'] : '',
					'center_count_target' => ! empty( $username_primary ) ? (int) $username_primary['count'] : null,
				),
			);
		}

		$ts_analytics_on      = (bool) get_option( 'authica_turnstile_analytics_enabled', 0 );
		$ts_analytics_token   = (string) get_option( 'authica_turnstile_analytics_api_token', '' );
		$ts_analytics_account = (string) get_option( 'authica_turnstile_analytics_account_id', '' );
		$ts_analytics_days    = (int) get_option( 'authica_turnstile_analytics_range_days', 7 );
		$ts_analytics_days    = max( 1, min( 29, $ts_analytics_days ) );
		$dashboard_has_turnstile_widget = $is_pro && $bp_on && $ts_analytics_on;
		$dashboard_activity_enabled     = $is_pro && authica_dashboard_activity_widget_enabled();
		$dashboard_widget_keys          = array();
		if ( $dashboard_security_reports_enabled ) {
			$dashboard_widget_keys[] = 'reports';
		}
		if ( $dashboard_has_turnstile_widget ) {
			$dashboard_widget_keys[] = 'turnstile';
		}
		if ( $dashboard_activity_enabled ) {
			$dashboard_widget_keys[] = 'activity';
		}
		$dashboard_can_reorder_widgets     = count( $dashboard_widget_keys ) > 1;
		$dashboard_widget_order            = authica_dashboard_widget_order_list( $dashboard_widget_keys );
		$dashboard_security_reports_markup = '';
		$dashboard_turnstile_markup        = '';
		$dashboard_activity_markup         = '';
		?>

		<?php if ( $dashboard_security_reports_enabled ) : ?>
			<?php ob_start(); ?>
			<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-regular', array( 'authica-saas-analytics', 'authica-dashboard-analytics', 'authica-dashboard-reports-widget' ) ) ); ?>" id="authica-security-reports-widget" data-authica-dashboard-widget="reports">
				<div class="authica-dashboard-reports-widget__inner">
					<div class="authica-dashboard-reports-widget__head">
						<div class="authica-dashboard-reports-widget__copy">
							<h2 class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-dashboard-reports-widget__title' ) ) ); ?>"><?php esc_html_e( 'Security Reports', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-reports-widget__desc' ) ) ); ?>">
								<?php
								printf(
									/* translators: %s: selected report range label. */
									esc_html__( 'Snapshot from Logging, Reports & Alerts for %s.', 'authica' ),
									esc_html( $dashboard_security_reports_label )
								);
								?>
							</p>
						</div>
						<div class="authica-dashboard-widget-actions authica-dashboard-reports-widget__actions">
							<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-reports-widget__link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-logging&authica_tab=reports' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Security Reports', 'authica' ); ?>">
								<span class="authica-ui-btn__label"><?php esc_html_e( 'Open Reports', 'authica' ); ?></span>
							</a>
							<?php if ( $dashboard_can_reorder_widgets ) : ?>
								<span class="authica-dashboard-widget-order-spinner" role="group" aria-label="<?php esc_attr_e( 'Move Security Reports widget', 'authica' ); ?>">
									<button type="button" class="authica-dashboard-widget-order-step authica-dashboard-widget-order-step--up" data-authica-dashboard-order-widget="reports" data-authica-dashboard-order-direction="up" aria-label="<?php esc_attr_e( 'Move Security Reports widget up', 'authica' ); ?>">
										<svg class="authica-dashboard-widget-order-icon" viewBox="0 0 12 12" focusable="false" aria-hidden="true"><path d="M2.25 7.75 6 4l3.75 3.75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</button>
									<button type="button" class="authica-dashboard-widget-order-step authica-dashboard-widget-order-step--down" data-authica-dashboard-order-widget="reports" data-authica-dashboard-order-direction="down" aria-label="<?php esc_attr_e( 'Move Security Reports widget down', 'authica' ); ?>">
										<svg class="authica-dashboard-widget-order-icon" viewBox="0 0 12 12" focusable="false" aria-hidden="true"><path d="M2.25 4.25 6 8l3.75-3.75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</button>
								</span>
							<?php endif; ?>
						</div>
					</div>
					<div class="authica-dashboard-reports-widget__grid">
						<?php if ( ! empty( $dashboard_security_reports_cards ) ) : ?>
							<?php foreach ( $dashboard_security_reports_cards as $dashboard_security_reports_card ) : ?>
								<?php authica_dashboard_security_reports_render_chart( $dashboard_security_reports_card ); ?>
							<?php endforeach; ?>
						<?php else : ?>
							<div class="authica-dashboard-reports-panel authica-dashboard-reports-panel--empty-state">
								<p class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-reports-widget__empty' ) ) ); ?>"><?php esc_html_e( 'No report data is available yet. Logging & Alerts will populate this widget after Authica records some activity.', 'authica' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<?php $dashboard_security_reports_markup = (string) ob_get_clean(); ?>
		<?php endif; ?>

		<!-- Turnstile Analytics (same features, SaaS padding/fit) -->

		<?php if ( $dashboard_has_turnstile_widget ) : ?>
			<?php ob_start(); ?>
			<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-regular', array( 'authica-saas-analytics', 'authica-dashboard-analytics', 'authica-dashboard-analytics--turnstile' ) ) ); ?>" id="authica-turnstile-analytics" data-authica-dashboard-widget="turnstile">
				<div class="authica-ts-inner">
					<div class="authica-ts-head">
						<div class="authica-ts-head__copy">
							<h2 class="authica-ts-head__title <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Turnstile Analytics', 'authica' ); ?></h2>
							<p class="authica-ts-head__desc <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body' ) ); ?>">
								<?php esc_html_e( 'Real Turnstile analytics pulled from Cloudflare (GraphQL).', 'authica' ); ?>
							</p>
						</div>

						<div class="authica-dashboard-widget-actions authica-ts-head__actions">
							<button type="button" class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-analytics-refresh' ) ) ); ?>" id="authica-turnstile-refresh">
								<span class="authica-ui-btn__label"><?php esc_html_e( 'Refresh', 'authica' ); ?></span>
							</button>
							<?php if ( $dashboard_can_reorder_widgets ) : ?>
								<span class="authica-dashboard-widget-order-spinner" role="group" aria-label="<?php esc_attr_e( 'Move Turnstile Analytics widget', 'authica' ); ?>">
									<button type="button" class="authica-dashboard-widget-order-step authica-dashboard-widget-order-step--up" data-authica-dashboard-order-widget="turnstile" data-authica-dashboard-order-direction="up" aria-label="<?php esc_attr_e( 'Move Turnstile Analytics widget up', 'authica' ); ?>">
										<svg class="authica-dashboard-widget-order-icon" viewBox="0 0 12 12" focusable="false" aria-hidden="true"><path d="M2.25 7.75 6 4l3.75 3.75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</button>
									<button type="button" class="authica-dashboard-widget-order-step authica-dashboard-widget-order-step--down" data-authica-dashboard-order-widget="turnstile" data-authica-dashboard-order-direction="down" aria-label="<?php esc_attr_e( 'Move Turnstile Analytics widget down', 'authica' ); ?>">
										<svg class="authica-dashboard-widget-order-icon" viewBox="0 0 12 12" focusable="false" aria-hidden="true"><path d="M2.25 4.25 6 8l3.75-3.75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</button>
								</span>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( '' === trim( $ts_analytics_token ) || '' === trim( $ts_analytics_account ) ) : ?>
						<div class="notice notice-warning inline authica-ts-notice-missing">
							<p class="authica-ts-notice-missing__p">
								<?php
								$bp_link = sprintf(
									'<a href="%s">%s</a>',
									esc_url( admin_url( 'admin.php?page=authica-captcha' ) ),
									esc_html__( 'Bot Protection', 'authica' )
								);

                                $allowed = array(
                                    'a' => array(
                                        'href' => true,
                                    ),
                                );

                                /* translators: %s: link to the Bot Protection settings page */
                                echo wp_kses(
                                    sprintf(
                                        /* translators: %s: link to the Bot Protection settings page */
                                        __( 'Analytics is enabled, but the Cloudflare API token or Account ID is missing. Configure Turnstile Analytics in %s.', 'authica' ),
                                        $bp_link
                                    ),
                                    $allowed
                                );
								?>
							</p>
						</div>
					<?php else : ?>
						<div class="authica-ts-meta">
							<p class="authica-ts-meta__item <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body' ) ); ?>">
								<?php esc_html_e( 'Range:', 'authica' ); ?>
								<strong id="authica-ts-range"><?php echo (int) $ts_analytics_days; ?></strong>
							</p>

							<p class="authica-ts-meta__item <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body' ) ); ?>">
								<?php esc_html_e( 'Last updated:', 'authica' ); ?>
								<span id="authica-ts-updated">—</span>
							</p>
						</div>

						<div class="authica-ts-kpis">
							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Issued', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-total">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Visitor solved', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-solved">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'API solved', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-api-solved">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Failures', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-failed">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Siteverify fail', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-siteverify-failed">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Unclassified', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-unclassified">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Other', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-other">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-label' ) ); ?>"><?php esc_html_e( 'Solve rate', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-solve-rate">—</div>
							</div>
						</div>

						<p class="authica-ts-totals-desc <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body' ) ); ?>">
							<?php esc_html_e( 'Totals are aggregated across the selected range. The chart below shows daily totals by event bucket.', 'authica' ); ?>
						</p>

						<div class="authica-ts-chart">
							<canvas id="authica-turnstile-chart" height="260"></canvas>
						</div>

						<h3 class="authica-ts-breakdown-title <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Event breakdown', 'authica' ); ?></h3>

						<div class="authica-ts-breakdown-wrap authica-ui-table-shell">
							<table class="authica-ts-breakdown-table authica-ui-table">
								<thead>
									<tr>
										<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Event type', 'authica' ); ?></th>
										<th class="authica-ts-ta-right <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Count', 'authica' ); ?></th>
										<th class="authica-ts-ta-right <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( '% of issued', 'authica' ); ?></th>
										<th class="authica-ts-ta-right <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( '% of failures', 'authica' ); ?></th>
									</tr>
								</thead>
								<tbody id="authica-ts-events">
									<tr>
										<td colspan="4" class="authica-ts-loading <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'Loading…', 'authica' ); ?></td>
									</tr>
								</tbody>
							</table>
						</div>

						<p class="authica-ts-note <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body' ) ); ?>">
							<?php esc_html_e( 'Note: Event types represent events (not unique challenges). A single Turnstile challenge can generate multiple events (issued, solved, siteverify), so percentages may overlap.', 'authica' ); ?>
						</p>

						<div class="notice notice-warning inline" id="authica-ts-error">
							<p class="authica-ts-error__p"></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php $dashboard_turnstile_markup = (string) ob_get_clean(); ?>
		<?php endif; ?>

		<?php if ( $dashboard_activity_enabled ) : ?>
			<?php
			$dashboard_activity_rows = authica_dashboard_get_recent_activity_rows( 50 );
			ob_start();
			?>
			<div class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-regular', array( 'authica-saas-analytics', 'authica-dashboard-analytics', 'authica-dashboard-activity-widget' ) ) ); ?>" id="authica-dashboard-activity-widget" data-authica-dashboard-widget="activity">
				<div class="authica-dashboard-activity-widget__inner">
					<div class="authica-dashboard-activity-widget__head">
						<div class="authica-dashboard-activity-widget__copy">
							<h2 class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-card-title', array( 'authica-dashboard-activity-widget__title' ) ) ); ?>"><?php esc_html_e( 'Recent Activities', 'authica' ); ?></h2>
							<p class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-activity-widget__desc' ) ) ); ?>"><?php esc_html_e( 'Snapshot from Logging, Reports & Alerts for the last 50 activities.', 'authica' ); ?></p>
						</div>
						<div class="authica-dashboard-widget-actions authica-dashboard-activity-widget__actions">
							<a class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-activity-widget__link' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-logging&authica_tab=activity' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Recent Activities', 'authica' ); ?>">
								<span class="authica-ui-btn__label"><?php esc_html_e( 'Open Activities', 'authica' ); ?></span>
							</a>
							<?php if ( $dashboard_can_reorder_widgets ) : ?>
								<span class="authica-dashboard-widget-order-spinner" role="group" aria-label="<?php esc_attr_e( 'Move Recent Activities widget', 'authica' ); ?>">
									<button type="button" class="authica-dashboard-widget-order-step authica-dashboard-widget-order-step--up" data-authica-dashboard-order-widget="activity" data-authica-dashboard-order-direction="up" aria-label="<?php esc_attr_e( 'Move Recent Activities widget up', 'authica' ); ?>">
										<svg class="authica-dashboard-widget-order-icon" viewBox="0 0 12 12" focusable="false" aria-hidden="true"><path d="M2.25 7.75 6 4l3.75 3.75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</button>
									<button type="button" class="authica-dashboard-widget-order-step authica-dashboard-widget-order-step--down" data-authica-dashboard-order-widget="activity" data-authica-dashboard-order-direction="down" aria-label="<?php esc_attr_e( 'Move Recent Activities widget down', 'authica' ); ?>">
										<svg class="authica-dashboard-widget-order-icon" viewBox="0 0 12 12" focusable="false" aria-hidden="true"><path d="M2.25 4.25 6 8l3.75-3.75" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</button>
								</span>
							<?php endif; ?>
						</div>
					</div>
					<?php if ( ! empty( $dashboard_activity_rows ) ) : ?>
						<div class="authica-dashboard-activity-table-shell authica-ui-table-shell">
							<div class="authica-dashboard-activity-table-wrap">
								<table class="authica-dashboard-activity-table authica-ui-table">
									<colgroup>
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--date" />
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--severity" />
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--event" />
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--context" />
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--user" />
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--ip" />
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--details" />
										<col class="authica-dashboard-activity-col authica-dashboard-activity-col--actions" />
									</colgroup>
									<thead>
										<tr>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Date', 'authica' ); ?></th>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Severity', 'authica' ); ?></th>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Event', 'authica' ); ?></th>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Context', 'authica' ); ?></th>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'User', 'authica' ); ?></th>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'IP', 'authica' ); ?></th>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Details', 'authica' ); ?></th>
											<th class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-table-heading' ) ); ?>"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $dashboard_activity_rows as $row ) : ?>
											<?php
											$created_ts  = ! empty( $row->created_at ) ? strtotime( (string) $row->created_at . ' UTC' ) : 0;
											$severity    = function_exists( 'authica_logging_get_severity' ) ? authica_logging_get_severity( $row->event_type, $row->context, $row ) : 'low';
											$country     = function_exists( 'authica_logging_get_row_country' ) ? authica_logging_get_row_country( $row ) : '';
											$row_ip      = is_string( $row->ip ) ? preg_replace( '/\s+/', '', trim( $row->ip ) ) : '';
											$username    = function_exists( 'authica_logging_get_row_username' ) ? authica_logging_get_row_username( $row ) : '';
											$user_label  = '';
											if ( ! empty( $row->user_id ) ) {
												$user = get_userdata( (int) $row->user_id );
												if ( $user ) {
													$user_label = $user->user_login . ' (#' . $user->ID . ')';
												}
											}
											$date_lines  = function_exists( 'authica_logging_get_table_date_lines' ) ? authica_logging_get_table_date_lines( $created_ts ) : array( '', '' );
											$user_lines  = function_exists( 'authica_logging_get_table_user_lines' ) ? authica_logging_get_table_user_lines( $user_label ? $user_label : ( $username ? $username : '' ), (int) $row->user_id, $username ) : array( '', '' );
											$ip_lines    = function_exists( 'authica_logging_get_table_ip_lines' ) ? authica_logging_get_table_ip_lines( $country, $row_ip ) : array( $row_ip, '' );
											$event_text  = function_exists( 'authica_logging_get_event_label' ) ? authica_logging_get_event_label( (string) $row->event_type ) : (string) $row->event_type;
											$detail_text = function_exists( 'authica_logging_strip_internal_message_markers' ) ? authica_logging_strip_internal_message_markers( (string) $row->message ) : (string) $row->message;
											$is_ip       = '' !== $row_ip && ( filter_var( $row_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) || filter_var( $row_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) );
											$maps        = authica_dashboard_activity_state_maps();
											$in_stealth  = $is_ip && ! empty( $maps['stealth_meta'] ) && isset( $maps['stealth_meta'][ $row_ip ] );
											$in_deny     = $is_ip && isset( $maps['deny_ip_sources'][ $row_ip ] );
											$in_allow    = $is_ip && isset( $maps['allow_exact'][ $row_ip ] );
											if ( $is_ip && ! $in_stealth && function_exists( 'authica_is_ip_in_active_stealth_404' ) ) {
												$in_stealth = (bool) authica_is_ip_in_active_stealth_404( $row_ip );
											}
											if ( $is_ip && ! $in_allow && ! empty( $maps['allow_patterns'] ) && function_exists( 'authica_ip_restriction_match_pattern' ) ) {
												foreach ( $maps['allow_patterns'] as $pattern ) {
													if ( authica_ip_restriction_match_pattern( $row_ip, $pattern ) ) {
														$in_allow = true;
														break;
													}
												}
											}
											$dashboard_activity_redirect = esc_url_raw( admin_url( 'admin.php?page=authica-dashboard' ) );
											?>
											<tr>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--date"><span class="authica-dashboard-activity-cell__line"><?php echo esc_html( $date_lines[0] ); ?></span><?php if ( '' !== $date_lines[1] ) : ?><span class="authica-dashboard-activity-cell__line authica-dashboard-activity-cell__line--meta authica-dashboard-activity-cell__line--time"><?php echo esc_html( $date_lines[1] ); ?></span><?php endif; ?></td>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--severity"><span class="authica-ui-pill authica-ui-pill--secondary" data-authica-ui-token="authica-ui-pill-secondary-30"><span class="authica-ui-pill__label"><?php echo esc_html( function_exists( 'authica_logging_get_severity_label' ) ? authica_logging_get_severity_label( $severity ) : ucfirst( (string) $severity ) ); ?></span></span></td>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--event"><span class="authica-dashboard-activity-event-label"><?php echo esc_html( $event_text ); ?></span></td>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--context"><?php echo esc_html( ucwords( str_replace( '_', ' ', (string) $row->context ) ) ); ?></td>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--user"><span class="authica-dashboard-activity-cell__line"><?php echo esc_html( $user_lines[0] ); ?></span><?php if ( '' !== $user_lines[1] ) : ?><span class="authica-dashboard-activity-cell__line authica-dashboard-activity-cell__line--meta"><?php echo esc_html( $user_lines[1] ); ?></span><?php endif; ?></td>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--ip"><?php if ( '' !== $ip_lines[1] ) : ?><span class="authica-dashboard-activity-cell__line authica-dashboard-activity-cell__line--meta"><?php echo esc_html( $ip_lines[0] ); ?></span><span class="authica-dashboard-activity-cell__line"><?php echo esc_html( $ip_lines[1] ); ?></span><?php else : ?><span class="authica-dashboard-activity-cell__line"><?php echo esc_html( $ip_lines[0] ); ?></span><?php endif; ?></td>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--details"><?php echo esc_html( $detail_text ); ?></td>
												<td class="authica-dashboard-activity-cell authica-dashboard-activity-cell--actions">
													<?php if ( $is_ip && $in_allow ) : ?>
														<span class="authica-dashboard-activity-muted"><?php esc_html_e( 'Allow List', 'authica' ); ?></span>
													<?php elseif ( $is_ip && $in_deny ) : ?>
														<span class="authica-dashboard-activity-muted"><?php esc_html_e( 'Deny List', 'authica' ); ?></span>
													<?php elseif ( $is_ip && $in_stealth ) : ?>
														<span class="authica-dashboard-activity-muted"><?php esc_html_e( 'Stealth 404', 'authica' ); ?></span>
													<?php elseif ( $is_ip ) : ?>
														<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="authica-dashboard-activity-inline-form">
															<?php wp_nonce_field( 'authica_add_stealth_404', 'authica_add_stealth_404_nonce' ); ?>
															<input type="hidden" name="action" value="authica_add_stealth_404" />
															<input type="hidden" name="ip" value="<?php echo esc_attr( $row_ip ); ?>" />
															<input type="hidden" name="authica_country" value="<?php echo esc_attr( $country ); ?>" />
															<input type="hidden" name="authica_redirect" value="<?php echo esc_attr( $dashboard_activity_redirect ); ?>" />
															<button type="submit" class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-dashboard-activity-row-action' ) ) ); ?>"><span class="authica-ui-btn__label"><?php esc_html_e( '404 Block', 'authica' ); ?></span></button>
														</form>
													<?php else : ?>
														<span class="authica-dashboard-activity-muted">—</span>
													<?php endif; ?>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
					<?php else : ?>
						<div class="authica-dashboard-activity-widget__empty-state">
							<p class="<?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body', array( 'authica-dashboard-activity-widget__empty' ) ) ); ?>"><?php esc_html_e( 'No activity is available yet. Logging, Reports & Alerts will populate this widget after Authica records some events.', 'authica' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php $dashboard_activity_markup = (string) ob_get_clean(); ?>
		<?php endif; ?>

		<?php
		$dashboard_widget_markup = array(
			'reports'   => $dashboard_security_reports_markup,
			'turnstile' => $dashboard_turnstile_markup,
			'activity'  => $dashboard_activity_markup,
		);

		foreach ( $dashboard_widget_order as $dashboard_widget_key ) {
			if ( empty( $dashboard_widget_markup[ $dashboard_widget_key ] ) ) {
				continue;
			}

			echo $dashboard_widget_markup[ $dashboard_widget_key ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>

		<!-- /Turnstile Analytics -->

	<?php if ( ! authica_whitelabel_enabled() ) : ?>
		<p class="authica-saas-attribution <?php echo esc_attr( authica_dashboard_ui_token_class( 'authica-ui-body' ) ); ?>">
			<?php echo esc_html__( 'Authica™ is a trademark claimed by Emil Simunovic', 'authica' ); ?>
		</p>
	<?php endif; ?>
	</div>
	<?php
}
