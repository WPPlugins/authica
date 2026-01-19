<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * =========================================================
 * Authica – Brute retention + Stealth 404 meta cleanup
 * =========================================================
 *
 * 1) Fixed meta pruning bug: always unset by original array key (not trimmed value).
 * 2) Avoid redundant cleanup calls: housekeeping only runs allow-list cleanup;
 *    brute/stealth cleanup is already handled by the existing init/cron pipeline.
 * 3) Keep housekeeping rate-limited to once every 5 minutes.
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
 * Brute-force retention + Stealth 404 meta cleanup (shared).
 *
 * Goals:
 * - Best-effort cleanup within ~5 minutes via WP-Cron + request fallback.
 * - Deny-list retention cleanup runs only when retention_hours > 0.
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
	 * - Deny retention cleanup only runs when retention_hours > 0.
	 * - Stealth meta prune runs when stealth is enabled OR meta exists.
	 */
	function authica_brute_run_cleanup() {
		if ( function_exists( 'wp_installing' ) && wp_installing() ) {
			return;
		}

		$now = time();
		update_option( 'authica_brute_last_cleanup', $now, false );

		// 1) Deny retention cleanup (only if retention enabled).
		$retention_hours = (int) get_option( 'authica_brute_retention_days', 0 );
		if ( $retention_hours > 0 && function_exists( 'authica_brute_cleanup_expired_blocks' ) ) {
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
	 * Remove expired brute-added deny entries and prune stale brute metadata.
	 *
	 * IMPORTANT:
	 * - Only brute-added IPs (tracked in authica_brute_deny_meta) are removed.
	 * - Manual deny-list entries are preserved.
	 */
	function authica_brute_cleanup_expired_blocks() {

		$retention_hours = (int) get_option( 'authica_brute_retention_days', 0 );
		if ( $retention_hours <= 0 ) {
			return;
		}

		$meta = get_option( 'authica_brute_deny_meta', array() );
		if ( ! is_array( $meta ) || empty( $meta ) ) {
			return;
		}

		$deny_raw = (string) get_option( 'authica_ip_deny_list', '' );
		if ( '' === trim( $deny_raw ) ) {
			update_option( 'authica_brute_deny_meta', array(), false );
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
			update_option( 'authica_brute_deny_meta', array(), false );
			return;
		}

		// Build token map for fast existence checks.
		$token_map = array();
		foreach ( $entries as $e ) {
			if ( '' !== $e['token'] ) {
				$token_map[ $e['token'] ] = true;
			}
		}

		$now = time();
		$ttl = $retention_hours * HOUR_IN_SECONDS;

		$meta_changed  = false;
		$deny_changed  = false;
		$remove_tokens = array(); // tokens to remove from deny list.

		foreach ( $meta as $meta_key => $row ) {
			$ip = trim( (string) $meta_key );
			if ( '' === $ip ) {
				unset( $meta[ $meta_key ] );
				$meta_changed = true;
				continue;
			}

			// If token isn't in deny list anymore (manual removal), drop meta.
			if ( ! isset( $token_map[ $ip ] ) ) {
				unset( $meta[ $meta_key ] );
				$meta_changed = true;
				continue;
			}

			$row   = is_array( $row ) ? $row : array();
			$added = isset( $row['added'] ) ? (int) $row['added'] : 0;

			if ( $added <= 0 ) {
				unset( $meta[ $meta_key ] );
				$meta_changed = true;
				continue;
			}

			if ( ( $added + $ttl ) <= $now ) {
				unset( $meta[ $meta_key ] );
				$meta_changed = true;

				$remove_tokens[ $ip ] = true;
				$deny_changed         = true;
			}
		}

		if ( ! $meta_changed && ! $deny_changed ) {
			return;
		}

		update_option( 'authica_brute_deny_meta', $meta, false );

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

		// Authica screens are typically:
		// - toplevel_page_authica
		// - authica_page_authica-...
		if ( 'toplevel_page_authica' !== $screen_id && 0 !== strpos( $screen_id, 'authica_page_' ) ) {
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
