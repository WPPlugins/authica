<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================
 * Authica – Brute/WAF deny retention + Stealth 404 meta cleanup
 * =========================================================
 *
 * 1) Fixed meta pruning bug: always unset by original array key (not trimmed value).
 * 2) Avoid redundant cleanup calls: housekeeping only runs allow-list cleanup;
 *    brute/stealth cleanup is already handled by the existing init/cron pipeline.
 * 3) Keep housekeeping rate-limited to once every 5 minutes.
 * 4) Include WAF auto-deny metadata in the same expiry cleanup pipeline.
 */

// Run lightweight housekeeping inside normal requests (rate-limited).
add_action( 'init', 'authica_housekeeping_tick', 3 );

if ( ! function_exists( 'authica_housekeeping_tick' ) ) {
	function authica_housekeeping_tick(): void {
		// Avoid doing work on AJAX/cron requests.
		if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
			return;
		}
		if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
			return;
		}
		if ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() ) {
			return;
		}
		if ( defined( 'DOING_CRON' ) && DOING_CRON ) {
			return;
		}

		$now  = time();
		$last = (int) get_option( 'authica_housekeeping_last', 0 );

		// Run at most once every 5 minutes.
		if ( ( $now - $last ) < 5 * MINUTE_IN_SECONDS ) {
			return;
		}

		update_option( 'authica_housekeeping_last', $now, false );

		// Allow list expiry cleanup (separate from brute/stealth pipeline).
		if ( function_exists( 'authica_allow_cleanup_expired_allow_list' ) ) {
			authica_allow_cleanup_expired_allow_list();
		}
	}
}

/**
 * Brute-force/WAF deny retention + Stealth 404 meta cleanup (shared).
 *
 * Goals:
 * - Best-effort cleanup within ~5 minutes via WP-Cron + request fallback.
 * - Deny-list retention cleanup runs when brute retention is enabled or WAF timed meta exists.
 * - Stealth 404 meta pruning runs when Stealth 404 is enabled (or meta exists),
 *   even if deny retention is disabled.
 *
 * Important reality check:
 * - WP-Cron only fires when wp-cron.php is hit (traffic or server cron).
 * - To GUARANTEE <=5 minutes on a low-traffic site, add a real server cron that
 *   hits wp-cron.php every 1–5 minutes.
 */

if ( ! function_exists( 'authica_brute_cleanup_should_schedule' ) ) {
	/**
	 * Decide if the 5-min cleanup event should be scheduled at all.
	 *
	 * We schedule if:
	 * - deny retention is enabled (>0 hours), OR
	 * - timed WAF deny metadata exists, OR
	 * - Stealth 404 is enabled, OR
	 * - Stealth meta exists (so we can prune stale rows).
	 *
	 * @return bool
	 */
	function authica_brute_cleanup_should_schedule() {
		$retention_hours = (int) get_option( 'authica_brute_retention_days', 0 );
		if ( $retention_hours > 0 ) {
			return true;
		}

		$waf_meta = get_option( 'authica_waf_deny_meta', array() );
		if ( is_array( $waf_meta ) && ! empty( $waf_meta ) ) {
			foreach ( $waf_meta as $row ) {
				$row      = is_array( $row ) ? $row : array();
				$expires  = isset( $row['expires'] ) ? (int) $row['expires'] : 0;
				$duration = isset( $row['duration'] ) ? (int) $row['duration'] : 0;

				if ( $expires > 0 || $duration > 0 ) {
					return true;
				}
			}
		}

		$stealth_enabled = (int) get_option( 'authica_stealth_404_enabled', 0 );
		if ( $stealth_enabled > 0 ) {
			return true;
		}

		$meta = get_option( 'authica_stealth_404_meta', array() );
		return ( is_array( $meta ) && ! empty( $meta ) );
	}
}

if ( ! function_exists( 'authica_brute_register_5min_schedule' ) ) {
	/**
	 * Add a 5-minute cron schedule.
	 *
	 * @param array $schedules Existing schedules.
	 * @return array
	 */
	function authica_brute_register_5min_schedule( $schedules ) {
		if ( ! is_array( $schedules ) ) {
			$schedules = array();
		}

		if ( ! isset( $schedules['authica_5min'] ) ) {
			$schedules['authica_5min'] = array(
				'interval' => 5 * MINUTE_IN_SECONDS,
				'display'  => __( 'Every 5 Minutes (Authica)', 'authica' ),
			);
		}

		return $schedules;
	}
}

add_filter( 'cron_schedules', 'authica_brute_register_5min_schedule' );

if ( ! function_exists( 'authica_brute_schedule_cleanup' ) ) {
	/**
	 * Ensure the 5-min cleanup event is scheduled when needed.
	 * Clears it when no longer needed.
	 */
	function authica_brute_schedule_cleanup() {
		if ( function_exists( 'wp_installing' ) && wp_installing() ) {
			return;
		}

		if ( ! function_exists( 'wp_next_scheduled' ) || ! function_exists( 'wp_schedule_event' ) ) {
			return;
		}

		$should_schedule = authica_brute_cleanup_should_schedule();

		// If not needed, clear any previously scheduled event.
		if ( ! $should_schedule ) {
			if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
				wp_clear_scheduled_hook( 'authica_brute_cleanup_event' );
			}
			return;
		}

		// Schedule if missing.
		if ( ! wp_next_scheduled( 'authica_brute_cleanup_event' ) ) {
			wp_schedule_event( time() + 60, 'authica_5min', 'authica_brute_cleanup_event' );
		}
	}
}

if ( ! function_exists( 'authica_brute_run_cleanup' ) ) {
	/**
	 * Run both cleanup routines (best effort), and stamp last-run time.
	 *
	 * - Deny retention cleanup runs for Brute Force rows and timed WAF auto-deny rows.
	 * - Stealth meta prune runs when stealth is enabled OR meta exists.
	 */
	function authica_brute_run_cleanup() {
		if ( function_exists( 'wp_installing' ) && wp_installing() ) {
			return;
		}

		$now = time();
		update_option( 'authica_brute_last_cleanup', $now, false );

		// 1) Deny retention cleanup (brute + WAF auto-deny rows).
		$retention_hours = (int) get_option( 'authica_brute_retention_days', 0 );
		$waf_meta        = get_option( 'authica_waf_deny_meta', array() );
		$has_waf_meta    = is_array( $waf_meta ) && ! empty( $waf_meta );

		if ( ( $retention_hours > 0 || $has_waf_meta ) && function_exists( 'authica_brute_cleanup_expired_blocks' ) ) {
			authica_brute_cleanup_expired_blocks();
		}

		// 2) Stealth meta pruning (if enabled or meta exists).
		if ( function_exists( 'authica_stealth_prune_meta' ) ) {
			authica_stealth_prune_meta();
		}
	}
}

if ( ! function_exists( 'authica_brute_maybe_run_cleanup' ) ) {
	/**
	 * Fallback: run at most once every 5 minutes on any site request.
	 * This covers cases where scheduled cron is delayed.
	 */
	function authica_brute_maybe_run_cleanup() {
		if ( function_exists( 'wp_installing' ) && wp_installing() ) {
			return;
		}

		// If nothing to do, avoid needless work.
		if ( ! authica_brute_cleanup_should_schedule() ) {
			return;
		}

		$last = (int) get_option( 'authica_brute_last_cleanup', 0 );
		$now  = time();

		if ( $last > 0 && ( $now - $last ) < ( 5 * MINUTE_IN_SECONDS ) ) {
			return;
		}

		if ( function_exists( 'authica_brute_run_cleanup' ) ) {
			authica_brute_run_cleanup();
		}
	}
}

if ( ! function_exists( 'authica_brute_run_cleanup_when_doing_cron' ) ) {
	/**
	 * Ensure cleanup runs during wp-cron.php hits (server cron or traffic-driven).
	 */
	function authica_brute_run_cleanup_when_doing_cron() {
		if ( ! defined( 'DOING_CRON' ) || ! DOING_CRON ) {
			return;
		}

		if ( ! authica_brute_cleanup_should_schedule() ) {
			return;
		}

		if ( function_exists( 'authica_brute_run_cleanup' ) ) {
			authica_brute_run_cleanup();
		}
	}
}

if ( ! function_exists( 'authica_stealth_prune_meta' ) ) {
	/**
	 * Prune expired Stealth 404 rows from authica_stealth_404_meta.
	 *
	 * Enforcement is via transients (they expire automatically),
	 * but the option-based "meta table" can go stale without pruning.
	 *
	 * Always unset by the original array key ($meta_key), not the trimmed value.
	 */
	function authica_stealth_prune_meta() {
		$meta = get_option( 'authica_stealth_404_meta', array() );
		if ( ! is_array( $meta ) || empty( $meta ) ) {
			return;
		}

		$now       = time();
		$default_h = (int) get_option( 'authica_stealth_404_duration', 24 );
		$default_h = ( $default_h < 1 ) ? 24 : $default_h;
		$dirty     = false;

		foreach ( $meta as $meta_key => $row ) {
			$ip = trim( (string) $meta_key );

			if ( '' === $ip ) {
				unset( $meta[ $meta_key ] );
				$dirty = true;
				continue;
			}

			$row      = is_array( $row ) ? $row : array();
			$added    = isset( $row['added'] ) ? (int) $row['added'] : 0;
			$per_ip_h = isset( $row['duration'] ) ? (int) $row['duration'] : $default_h;
			$hours    = ( $per_ip_h < 1 ) ? $default_h : $per_ip_h;

			// If meta is malformed, drop it.
			if ( $added <= 0 ) {
				unset( $meta[ $meta_key ] );
				$dirty = true;
				continue;
			}

			$ttl = $hours * HOUR_IN_SECONDS;

			// If expired, remove meta row and proactively delete related transients.
			if ( ( $added + $ttl ) <= $now ) {
				unset( $meta[ $meta_key ] );
				$dirty = true;

				$hash = md5( $ip );
				delete_transient( 'authica_stealth_404_' . $hash );
				delete_transient( 'authica_stealth_hits_' . $hash );
			}
		}

		if ( $dirty ) {
			update_option( 'authica_stealth_404_meta', $meta, false );
		}
	}
}

if ( ! function_exists( 'authica_brute_cleanup_expired_blocks' ) ) {
	/**
	 * Remove expired automatic deny entries and prune stale metadata.
	 *
	 * IMPORTANT:
	 * - Brute Force rows are tracked in authica_brute_deny_meta.
	 * - WAF auto-deny rows are tracked in authica_waf_deny_meta.
	 * - Manual/import deny-list entries are preserved because only metadata-tracked
	 *   automatic rows are eligible for removal.
	 */
	function authica_brute_cleanup_expired_blocks() {

		$retention_hours = (int) get_option( 'authica_brute_retention_days', 0 );
		$retention_hours = max( 0, $retention_hours );

		$brute_meta = get_option( 'authica_brute_deny_meta', array() );
		$waf_meta   = get_option( 'authica_waf_deny_meta', array() );

		$brute_meta = is_array( $brute_meta ) ? $brute_meta : array();
		$waf_meta   = is_array( $waf_meta ) ? $waf_meta : array();

		if ( empty( $brute_meta ) && empty( $waf_meta ) ) {
			return;
		}

		$deny_raw = (string) get_option( 'authica_ip_deny_list', '' );
		if ( '' === trim( $deny_raw ) ) {
			if ( ! empty( $brute_meta ) ) {
				update_option( 'authica_brute_deny_meta', array(), false );
			}
			if ( ! empty( $waf_meta ) ) {
				update_option( 'authica_waf_deny_meta', array(), false );
			}
			return;
		}

		$lines = preg_split( '/\r\n|\r|\n/', $deny_raw );
		if ( ! is_array( $lines ) ) {
			$lines = array();
		}

		// Normalize: keep original raw line, plus a "token" (pattern) for matching.
		$entries = array();
		foreach ( $lines as $line ) {
			$raw = trim( wp_strip_all_tags( (string) $line ) );
			if ( '' === $raw ) {
				continue;
			}

			// Token = first segment before whitespace OR '#'.
			$token = preg_split( '/\s|#/', $raw, 2 );
			$token = is_array( $token ) && isset( $token[0] ) ? trim( (string) $token[0] ) : '';

			$entries[] = array(
				'raw'   => $raw,
				'token' => $token,
			);
		}

		if ( empty( $entries ) ) {
			if ( ! empty( $brute_meta ) ) {
				update_option( 'authica_brute_deny_meta', array(), false );
			}
			if ( ! empty( $waf_meta ) ) {
				update_option( 'authica_waf_deny_meta', array(), false );
			}
			return;
		}

		// Build token map for fast existence checks.
		$token_map = array();
		foreach ( $entries as $e ) {
			if ( '' !== $e['token'] ) {
				$token_map[ $e['token'] ] = true;
			}
		}

		$now            = time();
		$brute_ttl      = $retention_hours * HOUR_IN_SECONDS;
		$brute_changed  = false;
		$waf_changed    = false;
		$deny_changed   = false;
		$expired_tokens = array();

		foreach ( $brute_meta as $meta_key => $row ) {
			$ip = trim( (string) $meta_key );
			if ( '' === $ip ) {
				unset( $brute_meta[ $meta_key ] );
				$brute_changed = true;
				continue;
			}

			// If token isn't in deny list anymore (manual removal), drop meta.
			if ( ! isset( $token_map[ $ip ] ) ) {
				unset( $brute_meta[ $meta_key ] );
				$brute_changed = true;
				continue;
			}

			$row   = is_array( $row ) ? $row : array();
			$added = isset( $row['added'] ) ? (int) $row['added'] : 0;

			if ( $added <= 0 ) {
				unset( $brute_meta[ $meta_key ] );
				$brute_changed = true;
				continue;
			}

			if ( $retention_hours > 0 && ( $added + $brute_ttl ) <= $now ) {
				unset( $brute_meta[ $meta_key ] );
				$brute_changed         = true;
				$expired_tokens[ $ip ] = true;
			}
		}

		foreach ( $waf_meta as $meta_key => $row ) {
			$ip = trim( (string) $meta_key );
			if ( '' === $ip ) {
				unset( $waf_meta[ $meta_key ] );
				$waf_changed = true;
				continue;
			}

			// If token isn't in deny list anymore (manual removal or Stealth conversion), drop meta.
			if ( ! isset( $token_map[ $ip ] ) ) {
				unset( $waf_meta[ $meta_key ] );
				$waf_changed = true;
				continue;
			}

			$row      = is_array( $row ) ? $row : array();
			$added    = isset( $row['added'] ) ? (int) $row['added'] : 0;
			$duration = isset( $row['duration'] ) ? (int) $row['duration'] : $retention_hours;
			$duration = max( 0, $duration );
			$expires  = isset( $row['expires'] ) ? (int) $row['expires'] : 0;

			if ( $expires <= 0 && $added > 0 && $duration > 0 ) {
				$expires = $added + ( $duration * HOUR_IN_SECONDS );

				// Backfill missing expiry data so the UI and cleanup agree.
				$waf_meta[ $meta_key ]['duration'] = $duration;
				$waf_meta[ $meta_key ]['expires']  = $expires;
				$waf_changed = true;
			}

			// Malformed WAF meta should not remove the deny row; treat that row as manual.
			if ( $added <= 0 && $expires <= 0 ) {
				unset( $waf_meta[ $meta_key ] );
				$waf_changed = true;
				continue;
			}

			if ( $expires > 0 && $expires <= $now ) {
				unset( $waf_meta[ $meta_key ] );
				$waf_changed           = true;
				$expired_tokens[ $ip ] = true;
			}
		}

		$remove_tokens = array();
		foreach ( array_keys( $expired_tokens ) as $token ) {
			if ( ! isset( $brute_meta[ $token ] ) && ! isset( $waf_meta[ $token ] ) ) {
				$remove_tokens[ $token ] = true;
			}
		}

		if ( ! empty( $remove_tokens ) ) {
			$deny_changed = true;
		}

		if ( ! $brute_changed && ! $waf_changed && ! $deny_changed ) {
			return;
		}

		if ( $brute_changed ) {
			update_option( 'authica_brute_deny_meta', $brute_meta, false );
		}

		if ( $waf_changed ) {
			update_option( 'authica_waf_deny_meta', $waf_meta, false );
		}

		if ( $deny_changed ) {
			$new_lines = array();
			foreach ( $entries as $e ) {
				if ( '' !== $e['token'] && isset( $remove_tokens[ $e['token'] ] ) ) {
					continue;
				}
				$new_lines[] = $e['raw'];
			}

			// Prevent deny-list update handler from clearing Stealth state.
			global $authica_brute_auto_cleanup;
			$prev_flag                  = isset( $authica_brute_auto_cleanup ) ? $authica_brute_auto_cleanup : null;
			$authica_brute_auto_cleanup = true;

			update_option( 'authica_ip_deny_list', implode( "\n", $new_lines ) );

			if ( null === $prev_flag ) {
				unset( $authica_brute_auto_cleanup );
			} else {
				$authica_brute_auto_cleanup = $prev_flag;
			}
		}
	}
}

add_action(
	'current_screen',
	function ( $screen ) {

		if ( ! is_admin() ) {
			return;
		}

		// Optional hardening: only run for admins who can access Authica pages.
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( ! is_object( $screen ) || empty( $screen->id ) ) {
			return;
		}

		$screen_id = (string) $screen->id;
		$page_slug = function_exists( 'authica_admin_current_page_slug' ) ? authica_admin_current_page_slug() : '';

		// White-label / agency mode can change the generated screen id prefix because it
		// is derived from the visible menu title. The page slug stays stable.
		if ( '' === $page_slug && 'toplevel_page_authica' !== $screen_id && 0 !== strpos( $screen_id, 'authica_page_' ) ) {
			return;
		}

		if ( '' !== $page_slug && ! function_exists( 'authica_is_admin_plugin_page' ) ) {
			return;
		}

		if ( '' !== $page_slug && ! authica_is_admin_plugin_page() ) {
			return;
		}

		if ( ! authica_brute_cleanup_should_schedule() ) {
			return;
		}

		$now  = time();
		$last = (int) get_option( 'authica_brute_last_cleanup', 0 );

		// Throttle: at most once every 5 minutes.
		if ( $last && ( $now - $last ) < 300 ) {
			return;
		}

		authica_brute_run_cleanup();
	},
	20
);


// Hooks (shared)
add_action( 'init', 'authica_brute_run_cleanup_when_doing_cron', 2 );
add_action( 'init', 'authica_brute_schedule_cleanup', 9 );
add_action( 'init', 'authica_brute_maybe_run_cleanup', 12 );
add_action( 'authica_brute_cleanup_event', 'authica_brute_run_cleanup' );

/**
 * If key settings change, re-evaluate scheduling immediately.
 */
add_action(
	'update_option_authica_brute_retention_days',
	function () {
		if ( function_exists( 'authica_brute_schedule_cleanup' ) ) {
			authica_brute_schedule_cleanup();
		}
	},
	10,
	0
);

add_action(
	'update_option_authica_stealth_404_enabled',
	function () {
		if ( function_exists( 'authica_brute_schedule_cleanup' ) ) {
			authica_brute_schedule_cleanup();
		}
	},
	10,
	0
);

add_action(
	'update_option_authica_stealth_404_duration',
	function () {
		if ( function_exists( 'authica_brute_schedule_cleanup' ) ) {
			authica_brute_schedule_cleanup();
		}
	},
	10,
	0
);
