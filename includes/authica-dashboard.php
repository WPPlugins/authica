<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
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
	$is_pro   = authica_is_pro_active();
	$plan     = $is_pro ? authica_get_license_plan() : 'free'; // 'free'|'single'|'5-sites'|'agency'.
	$wl       = authica_whitelabel_enabled();
	$licensee = (string) get_option( 'authica_license_customer', '' ); // fill from license SDK later.
	$is_agency = ( 'agency' === $plan );

	$agency_notes_raw        = get_option( 'authica_agency_site_notes', '' );
	$agency_note_max_length = 2000;
	$agency_notes            = array(
		'1' => '',
		'2' => '',
		'3' => '',
		'4' => '',
	);
	$dashboard_tabs      = $is_agency ? array( '1', '2', '3', '4' ) : array( 'i', '1', '2', '3', '4' );
	$default_active_tab  = $is_agency ? '1' : 'i';
	$agency_notes_active = $default_active_tab;
	$notes_saved         = false;

	if ( is_array( $agency_notes_raw ) ) {
		if ( isset( $agency_notes_raw['slots'] ) && is_array( $agency_notes_raw['slots'] ) ) {
			foreach ( array_keys( $agency_notes ) as $slot_key ) {
				if ( isset( $agency_notes_raw['slots'][ $slot_key ] ) ) {
					$agency_notes[ $slot_key ] = (string) $agency_notes_raw['slots'][ $slot_key ];
				}
			}
		}

		if ( $is_agency && isset( $agency_notes_raw['active'] ) && in_array( (string) $agency_notes_raw['active'], $dashboard_tabs, true ) ) {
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
	$logo_url = $wl ? '' : AUTHICA_URL . 'assets/images/authicashield.png';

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
	<div class="wrap authica-admin-wrap authica-saas-admin <?php echo esc_attr( $is_pro ? 'is-pro' : 'is-free' ); ?>">
		<!-- SaaS Header -->
		<div class="authica-saas-header">
			<div class="authica-saas-header__left">
				<?php if ( $logo_url ) : ?>
					<img
						src="<?php echo esc_url( $logo_url ); ?>"
						alt="<?php esc_attr_e( 'Authica logo', 'authica' ); ?>"
						class="authica-saas-logo"
						draggable="false"
					>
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
						<p class="authica-saas-subtitle">
							<?php esc_html_e( 'Secure, stylish, and smart login for WordPress, built for great UX and stronger protection.', 'authica' ); ?>
						</p>
					<?php endif; ?>

					<div class="authica-saas-badges">
						<span class="authica-saas-badge <?php echo $is_pro ? 'is-pro' : 'is-free'; ?>">
							<?php echo $is_pro ? esc_html__( 'PRO', 'authica' ) : esc_html__( 'FREE', 'authica' ); ?>
						</span>

						<?php if ( $is_pro ) : ?>
							<span class="authica-saas-badge is-sites">
								<?php echo esc_html( $site_limit_label ); ?>
							</span>
						<?php endif; ?>

						<?php if ( $wl_label ) : ?>
							<span class="authica-saas-badge <?php echo $wl ? 'is-wl-on' : 'is-wl-off'; ?>">
								<?php echo esc_html( $wl_label ); ?>
							</span>
						<?php endif; ?>

						<?php if ( $is_pro && '' !== trim( $licensee ) ) : ?>
							<span class="authica-saas-badge is-licensee">
								<?php
								printf(
									/* translators: %s: licensee/customer name */
									esc_html__( 'Licensed to: %s', 'authica' ),
									esc_html( $licensee )
								);
								?>
							</span>
						<?php endif; ?>

						<?php if ( '' !== trim( (string) $authica_ver ) ) : ?>
							<span class="authica-saas-badge is-version">
								<?php
								/* translators: %s: plugin version number */
								printf( esc_html__( 'Version %s', 'authica' ), esc_html( (string) $authica_ver ) );
								?>
							</span>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="authica-saas-header__actions" aria-label="<?php esc_attr_e( 'Authica actions', 'authica' ); ?>">
				<a
					class="authica-saas-iconbtn"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-account' ) ); ?>"
					title="<?php esc_attr_e( 'Account', 'authica' ); ?>"
					aria-label="<?php esc_attr_e( 'Account', 'authica' ); ?>"
                    draggable="false"
				>
					<span class="dashicons dashicons-admin-users" aria-hidden="true"></span>
				</a>

				<a
					class="authica-saas-iconbtn"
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

            <div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $email_accent ); ?>">
                <div class="authica-saas-card__head">
                    <div class="authica-saas-card__title"><?php esc_html_e( 'Email Verification', 'authica' ); ?></div>
                    <a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-email_verification' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Email Verification', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-saas-card__body authica-saas-clamp">
                    <?php foreach ( $email_lines as $line ) : ?>
                        <span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

			<div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $bp_accent ); ?>">
				<div class="authica-saas-card__head">
					<div class="authica-saas-card__title"><?php esc_html_e( 'Turnstile & Edge Security', 'authica' ); ?></div>
					<a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-captcha' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Turnstile & Edge Security', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-saas-card__body authica-saas-clamp">
					<?php foreach ( $bp_lines as $line ) : ?>
						<span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

			<div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $hide_accent ); ?>">
				<div class="authica-saas-card__head">
					<div class="authica-saas-card__title"><?php esc_html_e( 'Hide WP Login', 'authica' ); ?></div>
					<a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-hide-login' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Hide WP Login', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-saas-card__body authica-saas-clamp">
					<?php foreach ( $hide_lines as $line ) : ?>
						<span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

            <div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $redir_accent ); ?>">
                <div class="authica-saas-card__head">
                    <div class="authica-saas-card__title"><?php esc_html_e( 'Redirect Rules', 'authica' ); ?></div>
                    <a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-redirects' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Redirect Rules', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-saas-card__body authica-saas-clamp">
                    <?php foreach ( $redir_lines as $line ) : ?>
                        <span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

			<div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $ip_accent ); ?>">
				<div class="authica-saas-card__head">
					<div class="authica-saas-card__title"><?php esc_html_e( 'IP Restriction', 'authica' ); ?></div>
					<a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-ip_restriction' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open IP Restriction', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-saas-card__body authica-saas-clamp">
					<?php foreach ( $ip_lines as $line ) : ?>
						<span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

            <div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $brute_accent ); ?>">
                <div class="authica-saas-card__head">
                    <div class="authica-saas-card__title"><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></div>
                    <a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-brute' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Brute Force Protection', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-saas-card__body authica-saas-clamp">
                    <?php foreach ( $brute_lines as $line ) : ?>
                        <span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

            <div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $twofa_accent ); ?>">
                <div class="authica-saas-card__head">
                    <div class="authica-saas-card__title"><?php esc_html_e( 'Two-Factor Authentication', 'authica' ); ?></div>
                    <a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-2fa' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open 2FA (TOTP)', 'authica' ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>
                <div class="authica-saas-card__body authica-saas-clamp">
                    <?php foreach ( $twofa_lines as $line ) : ?>
                        <span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

			<div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $log_accent ); ?>">
				<div class="authica-saas-card__head">
					<div class="authica-saas-card__title"><?php esc_html_e( 'Logging & Alerts', 'authica' ); ?></div>
					<a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-logging' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Logging & Alerts', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-saas-card__body authica-saas-clamp">
					<?php foreach ( $log_lines as $line ) : ?>
						<span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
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

			<div class="authica-saas-card authica-saas-card--accent <?php echo esc_attr( $em_accent ); ?>">
				<div class="authica-saas-card__head">
					<div class="authica-saas-card__title"><?php esc_html_e( 'Emergency Lockout', 'authica' ); ?></div>
					<a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-emergency_lockout' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Emergency Lockout', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-saas-card__body authica-saas-clamp">
					<?php foreach ( $em_lines as $line ) : ?>
						<span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- 3 UTILITY CARDS (reversed gradient, no accent bar) -->

			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--appearance">
				<div class="authica-saas-card__head">
					<div class="authica-saas-card__title"><?php esc_html_e( 'Appearance', 'authica' ); ?></div>
					<a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-customizer' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Appearance', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-saas-card__body authica-saas-clamp">
					<span class="authica-saas-card__line"><?php esc_html_e( 'Style every part of the login page using WordPress Customizer with live preview and instant updates.', 'authica' ); ?></span>
				</div>
			</div>

			<div class="authica-saas-card authica-saas-card--plain">
				<div class="authica-saas-card__head">
					<div class="authica-saas-card__title"><?php esc_html_e( 'Backup & Restore', 'authica' ); ?></div>
					<a class="authica-saas-card__go" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-backup' ) ); ?>" draggable="false" aria-label="<?php esc_attr_e( 'Open Backup & Restore', 'authica' ); ?>">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
				</div>
				<div class="authica-saas-card__body authica-saas-clamp">
					<span class="authica-saas-card__line"><?php esc_html_e( 'Save a backup of your settings and restore them anytime. Perfect for testing, recovery or migrations.', 'authica' ); ?></span>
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

            <div class="authica-saas-card authica-saas-card--plain">
                <div class="authica-saas-card__head">
                    <div class="authica-saas-card__title"><?php echo esc_html( __( 'Login Methods', 'authica' ) ); ?></div>

                    <a class="authica-saas-card__go"
                        href="<?php echo esc_url( admin_url( 'admin.php?page=authica-social-login' ) ); ?>"
                        draggable="false"
                        aria-label="<?php echo esc_attr( __( 'Open Login Methods', 'authica' ) ); ?>">
                        <span class="dashicons dashicons-external" aria-hidden="true"></span>
                    </a>
                </div>

                <div class="authica-saas-card__body authica-saas-clamp">
                    <?php foreach ( $sl_lines as $line ) : ?>
                        <span class="authica-saas-card__line"><?php authica_saas_render_card_line( (string) $line ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>


			<!-- RIGHT SIDE TEXT COLUMN -->
			<aside class="authica-saas-side" aria-label="<?php esc_attr_e( 'Authica sidebar', 'authica' ); ?>">
				<section class="authica-saas-side__section authica-saas-side__section--notes authica-saas-side__section--last">
					<form method="post" class="authica-saas-side__notes-form" data-authica-notes-form="1" autocomplete="off" data-has-info-tab="<?php echo $is_agency ? '0' : '1'; ?>" data-max-length="<?php echo esc_attr( $agency_note_max_length ); ?>">
						<?php wp_nonce_field( 'authica_save_agency_notes', 'authica_agency_notes_nonce' ); ?>
						<label class="screen-reader-text" for="authica-agency-site-notes"><?php esc_html_e( 'Site Notes', 'authica' ); ?></label>
						<input type="hidden" name="authica_agency_site_notes_active" value="<?php echo esc_attr( $agency_notes_active ); ?>" class="authica-saas-side__notes-active" data-initial-active="<?php echo esc_attr( $agency_notes_active ); ?>">
						<input type="hidden" name="authica_agency_site_notes_payload" value="" class="authica-saas-side__notes-payload">
						<?php foreach ( array( '1', '2', '3', '4' ) as $slot_key ) : ?>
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
							<div class="authica-saas-side__info-box<?php echo ( 'i' === $agency_notes_active ) ? ' is-active' : ''; ?>" data-authica-notes-info<?php echo ( 'i' === $agency_notes_active ) ? '' : ' hidden'; ?>>
								<?php if ( ! $wl && 'agency' !== $plan ) : ?>
									<?php $creator_url = (string) apply_filters( 'authica_creator_program_url', 'https://authica.net/creator-program/' ); ?>
									<div class="authica-saas-side__info-group">
										<div class="authica-saas-side__info-title"><?php esc_html_e( 'Creator Program', 'authica' ); ?></div>
										<p class="authica-saas-side__info-text"><?php esc_html_e( 'We’re inviting WordPress creators to publish an honest Authica walkthrough on YouTube.', 'authica' ); ?></p>
										<p class="authica-saas-side__info-links"><a href="<?php echo esc_url( $creator_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Find out more →', 'authica' ); ?></a></p>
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

						<textarea
							id="authica-agency-site-notes"
							name="authica_agency_site_notes_editor"
							class="authica-saas-side__notes<?php echo ( ! $is_agency && 'i' === $agency_notes_active ) ? ' is-hidden' : ''; ?>"
							rows="9"
							autocomplete="off"
							spellcheck="false"
							placeholder="<?php echo esc_attr__( 'Site notes and reminders.', 'authica' ); ?>"
							<?php echo ( ! $is_agency && 'i' === $agency_notes_active ) ? ' disabled' : ''; ?>
						><?php echo esc_textarea( isset( $agency_notes[ $agency_notes_active ] ) ? $agency_notes[ $agency_notes_active ] : '' ); ?></textarea>
						<div class="authica-saas-side__toolbar">
							<div class="authica-saas-side__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Site note tabs', 'authica' ); ?>">
								<?php if ( ! $is_agency ) : ?>
									<button
										type="button"
										class="authica-saas-side__tab authica-saas-side__tab--info<?php echo ( 'i' === $agency_notes_active ) ? ' is-active' : ''; ?>"
										data-slot="i"
										role="tab"
										aria-selected="<?php echo ( 'i' === $agency_notes_active ) ? 'true' : 'false'; ?>"
										aria-label="<?php esc_attr_e( 'Info', 'authica' ); ?>"
									>
										<span class="authica-saas-side__tab-info-glyph" aria-hidden="true">i</span>
										<span class="screen-reader-text"><?php esc_html_e( 'Info', 'authica' ); ?></span>
									</button>
								<?php endif; ?>
								<?php foreach ( array( '1', '2', '3', '4' ) as $slot_key ) : ?>
									<button
										type="button"
										class="authica-saas-side__tab<?php echo ( $agency_notes_active === $slot_key ) ? ' is-active' : ''; ?>"
										data-slot="<?php echo esc_attr( $slot_key ); ?>"
										role="tab"
										aria-selected="<?php echo ( $agency_notes_active === $slot_key ) ? 'true' : 'false'; ?>"
									>
										<?php echo esc_html( $slot_key ); ?>
									</button>
								<?php endforeach; ?>
							</div>
							<button type="submit" class="button button-primary authica-saas-side__save" data-label-default="<?php echo esc_attr__( 'Save Notes', 'authica' ); ?>" data-label-saving="<?php echo esc_attr__( 'Saving...', 'authica' ); ?>" data-label-saved="<?php echo esc_attr__( 'Saved', 'authica' ); ?>" data-label-too-long="<?php echo esc_attr__( 'Too Long', 'authica' ); ?>"<?php echo ( ! $is_agency && 'i' === $agency_notes_active ) ? ' disabled aria-disabled="true"' : ''; ?>><?php esc_html_e( 'Save Notes', 'authica' ); ?></button>
						</div>
						<div class="authica-saas-side__notes-status" aria-live="polite"></div>
					</form>
					<script>
					(function () {
						var form = document.querySelector('[data-authica-notes-form="1"]');
						if (!form) {
							return;
						}

						var editor = form.querySelector('#authica-agency-site-notes');
						var infoBox = form.querySelector('[data-authica-notes-info]');
						var hasInfoTab = !!infoBox;
						var activeInput = form.querySelector('.authica-saas-side__notes-active');
						var payloadInput = form.querySelector('.authica-saas-side__notes-payload');
						var tabButtons = form.querySelectorAll('.authica-saas-side__tab');
						var saveButton = form.querySelector('.authica-saas-side__save');
						var statusNode = form.querySelector('.authica-saas-side__notes-status');
						var maxLength = parseInt(form.getAttribute('data-max-length'), 10) || 2000;
						var slotInputs = {};
						var slotState = {};
						var defaultActive = hasInfoTab ? 'i' : '1';
						var initialActive = activeInput.getAttribute('data-initial-active') || activeInput.value || defaultActive;

						var hydrateFromDom = function () {
							slotInputs = {};
							slotState = {};
							form.querySelectorAll('.authica-saas-side__notes-slot').forEach(function (input) {
								var slot = input.getAttribute('data-slot');
								var initialValue = input.getAttribute('data-initial-value') || input.defaultValue || '';
								slotInputs[slot] = input;
								slotState[slot] = initialValue;
								input.value = initialValue;
							});

							initialActive = activeInput.getAttribute('data-initial-active') || activeInput.value || defaultActive;
							if ('i' !== initialActive && !slotInputs[initialActive]) {
								initialActive = defaultActive;
							}
							if (!hasInfoTab && 'i' === initialActive) {
								initialActive = '1';
							}
						};

						var updatePayload = function () {
							if (!payloadInput) {
								return;
							}

							payloadInput.value = window.JSON.stringify({
								slots: slotState,
								active: activeInput.value || initialActive || defaultActive
							});
						};

						var getLength = function (value) {
							return Array.from(String(value || '')).length;
						};

						var getOversizedSlots = function () {
							return Object.keys(slotState).filter(function (slot) {
								return getLength(slotState[slot]) > maxLength;
							});
						};

						var updateStatus = function () {
							if (!statusNode || !editor) {
								return;
							}

							var activeSlot = activeInput.value;
							var currentLength = activeSlot !== 'i' ? getLength(editor.value) : 0;
							var oversizedSlots = getOversizedSlots();
							var isTooLong = oversizedSlots.length > 0;
							var activeTooLong = oversizedSlots.indexOf(activeSlot) !== -1;

							statusNode.classList.toggle('is-too-long', isTooLong);

							if (activeSlot === 'i') {
								statusNode.textContent = '';
								return;
							}

							if (activeTooLong) {
								statusNode.textContent = 'This note is too long.';
							} else if (isTooLong) {
								statusNode.textContent = 'Another note tab is too long.';
							} else {
								statusNode.textContent = '';
							}
						};

						var setSaveEnabled = function (enabled) {
							if (!saveButton) {
								return;
							}

							var isTooLong = getOversizedSlots().length > 0;

							saveButton.disabled = !enabled || isTooLong;
							saveButton.classList.toggle('is-too-long', isTooLong);

							if (enabled && !isTooLong) {
								saveButton.removeAttribute('aria-disabled');
								saveButton.textContent = saveButton.getAttribute('data-label-default') || saveButton.textContent;
							} else {
								saveButton.setAttribute('aria-disabled', 'true');
								saveButton.classList.remove('is-saving');
								saveButton.classList.remove('is-saved');
								saveButton.textContent = isTooLong ? (saveButton.getAttribute('data-label-too-long') || 'Too Long') : (saveButton.getAttribute('data-label-default') || saveButton.textContent);
							}

							updateStatus();
						};

						var renderActive = function (slot) {
							var isInfo = hasInfoTab && slot === 'i';
							activeInput.value = slot;

							if (infoBox) {
								infoBox.hidden = !isInfo;
								infoBox.classList.toggle('is-active', isInfo);
							}

							if (editor) {
								editor.classList.toggle('is-hidden', isInfo);
								editor.disabled = isInfo;

								if (!isInfo && slotInputs[slot]) {
									editor.value = slotState[slot] || '';
									editor.defaultValue = slotState[slot] || '';
								} else if (isInfo) {
									editor.value = '';
									editor.defaultValue = '';
								}
							}

							setSaveEnabled(!isInfo);
							updatePayload();
							updateStatus();

							tabButtons.forEach(function (button) {
								var isActive = button.getAttribute('data-slot') === slot;
								button.classList.toggle('is-active', isActive);
								button.setAttribute('aria-selected', isActive ? 'true' : 'false');
							});
						};

						var syncCurrentEditor = function () {
							var slot = activeInput.value;
							if (slotInputs[slot] && editor) {
								slotState[slot] = editor.value;
								slotInputs[slot].value = editor.value;
								updatePayload();
								setSaveEnabled(slot !== 'i');
							} else {
								updateStatus();
							}
						};

						var setActive = function (slot) {
							if ('i' !== slot && !slotInputs[slot]) {
								return;
							}

							syncCurrentEditor();
							renderActive(slot);
						};

						var resetToServerState = function () {
							form.reset();
							hydrateFromDom();
							renderActive(initialActive);
						};

						hydrateFromDom();
						renderActive(initialActive);
						if (editor) {
							editor.addEventListener('input', syncCurrentEditor);
						}
						window.requestAnimationFrame(resetToServerState);
						window.setTimeout(resetToServerState, 0);
						window.addEventListener('pageshow', function () {
							window.setTimeout(resetToServerState, 0);
						});

						tabButtons.forEach(function (button) {
							button.addEventListener('click', function () {
								setActive(button.getAttribute('data-slot'));
							});
						});

						var defaultButtonText = saveButton ? (saveButton.getAttribute('data-label-default') || saveButton.textContent) : '';
						var savingButtonText = saveButton ? (saveButton.getAttribute('data-label-saving') || 'Saving...') : 'Saving...';
						var savedButtonText = saveButton ? (saveButton.getAttribute('data-label-saved') || 'Saved') : 'Saved';
						var savedTimeout = null;

						form.addEventListener('submit', function (event) {
							event.preventDefault();
							syncCurrentEditor();

							if (!saveButton || saveButton.disabled) {
								return;
							}

							if (savedTimeout) {
								window.clearTimeout(savedTimeout);
								savedTimeout = null;
							}

							saveButton.classList.remove('is-saved');
							saveButton.classList.add('is-saving');
							saveButton.textContent = savingButtonText;

							window.fetch(window.location.href, {
								method: 'POST',
								body: new window.FormData(form),
								credentials: 'same-origin'
							}).then(function (response) {
								if (!response.ok) {
									throw new Error('Save failed');
								}
								return response.text();
							}).then(function () {
								Object.keys(slotInputs).forEach(function (slot) {
									var value = slotState[slot] || '';
									slotInputs[slot].value = value;
									slotInputs[slot].setAttribute('data-initial-value', value);
								});
								activeInput.setAttribute('data-initial-active', activeInput.value);
								saveButton.classList.remove('is-saving');
								saveButton.classList.add('is-saved');
								saveButton.textContent = savedButtonText;
								savedTimeout = window.setTimeout(function () {
									saveButton.classList.remove('is-saved');
									saveButton.textContent = defaultButtonText;
								}, 3000);
							}).catch(function () {
								saveButton.classList.remove('is-saving');
								saveButton.classList.remove('is-saved');
								saveButton.textContent = defaultButtonText;
							});
						});
					})();
					</script>
				</section>
			</aside>
			<!-- /RIGHT SIDE -->

		</div>
		<!-- /GRID -->

		<!-- Turnstile Analytics (same features, SaaS padding/fit) -->
		<?php
		$ts_analytics_on      = (bool) get_option( 'authica_turnstile_analytics_enabled', 0 );
		$ts_analytics_token   = (string) get_option( 'authica_turnstile_analytics_api_token', '' );
		$ts_analytics_account = (string) get_option( 'authica_turnstile_analytics_account_id', '' );
		$ts_analytics_days    = (int) get_option( 'authica_turnstile_analytics_range_days', 7 );
		$ts_analytics_days    = max( 1, min( 29, $ts_analytics_days ) );
		?>

		<?php if ( $is_pro && $bp_on && $ts_analytics_on ) : ?>
			<div class="authica-saas-analytics" id="authica-turnstile-analytics">
				<div class="authica-ts-inner">
					<div class="authica-ts-head">
						<div class="authica-ts-head__copy">
							<h2><?php esc_html_e( 'Turnstile Analytics', 'authica' ); ?></h2>
							<p class="description authica-ts-head__desc">
								<?php esc_html_e( 'Real Turnstile analytics pulled from Cloudflare (GraphQL).', 'authica' ); ?>
							</p>
						</div>

						<button type="button" class="button" id="authica-turnstile-refresh">
							<?php esc_html_e( 'Refresh', 'authica' ); ?>
						</button>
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
							<p class="description">
								<?php esc_html_e( 'Range:', 'authica' ); ?>
								<strong id="authica-ts-range"><?php echo (int) $ts_analytics_days; ?></strong>
							</p>

							<p class="description">
								<?php esc_html_e( 'Last updated:', 'authica' ); ?>
								<span id="authica-ts-updated">—</span>
							</p>
						</div>

						<div class="authica-ts-kpis">
							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'Issued', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-total">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'Visitor solved', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-solved">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'API solved', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-api-solved">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'Failures', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-failed">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'Siteverify failed', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-siteverify-failed">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'Unclassified', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-unclassified">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'Other', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-other">—</div>
							</div>

							<div class="authica-ts-kpi">
								<div class="authica-ts-kpi__label"><?php esc_html_e( 'Solve rate', 'authica' ); ?></div>
								<div class="authica-ts-kpi__value" id="authica-ts-solve-rate">—</div>
							</div>
						</div>

						<p class="description authica-ts-totals-desc">
							<?php esc_html_e( 'Totals are aggregated across the selected range. The chart below shows daily totals by event bucket.', 'authica' ); ?>
						</p>

						<div class="authica-ts-chart">
							<canvas id="authica-turnstile-chart" height="260"></canvas>
						</div>

						<h3 class="authica-ts-breakdown-title"><?php esc_html_e( 'Event breakdown', 'authica' ); ?></h3>

						<div class="authica-ts-breakdown-wrap">
							<table class="widefat striped authica-ts-breakdown-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Event type', 'authica' ); ?></th>
										<th class="authica-ts-ta-right"><?php esc_html_e( 'Count', 'authica' ); ?></th>
										<th class="authica-ts-ta-right"><?php esc_html_e( '% of issued', 'authica' ); ?></th>
										<th class="authica-ts-ta-right"><?php esc_html_e( '% of failures', 'authica' ); ?></th>
									</tr>
								</thead>
								<tbody id="authica-ts-events">
									<tr>
										<td colspan="4" class="authica-ts-loading"><?php esc_html_e( 'Loading…', 'authica' ); ?></td>
									</tr>
								</tbody>
							</table>
						</div>

						<p class="description authica-ts-note">
							<?php esc_html_e( 'Note: Event types represent events (not unique challenges). A single Turnstile challenge can generate multiple events (issued, solved, siteverify), so percentages may overlap.', 'authica' ); ?>
						</p>

						<div class="notice notice-warning inline" id="authica-ts-error">
							<p class="authica-ts-error__p"></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
		<!-- /Turnstile Analytics -->

	</div>

	<?php if ( ! authica_whitelabel_enabled() ) : ?>
		<p class="authica-saas-attribution">
			<?php echo esc_html__( 'Authica™ is a trademark claimed by Emil Simunovic', 'authica' ); ?>
		</p>
	<?php endif; ?>
	<?php
}
