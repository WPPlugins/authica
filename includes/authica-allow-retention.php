<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allow-list retention cleanup (shared).
 * - Schedules an hourly cleanup event when there are expiring allow entries.
 * - Includes an init fallback (max once every 30 minutes).
 * - Removes expired allow entries from authica_ip_allow_list and prunes authica_ip_allow_meta.
 */

if ( ! function_exists( 'authica_allow_has_expiring_entries' ) ) {
	function authica_allow_has_expiring_entries() {
		$meta = get_option( 'authica_ip_allow_meta', array() );
		if ( ! is_array( $meta ) || empty( $meta ) ) {
			return false;
		}
		foreach ( $meta as $row ) {
			if ( is_array( $row ) && ! empty( $row['duration'] ) ) {
				return true;
			}
		}
		return false;
	}
}

if ( ! function_exists( 'authica_allow_schedule_cleanup' ) ) {
	function authica_allow_schedule_cleanup() {
		if ( function_exists( 'wp_installing' ) && wp_installing() ) {
			return;
		}

		$hook = 'authica_ip_allow_cleanup_event';

		// Only schedule if there are expiring allow entries.
		if ( ! authica_allow_has_expiring_entries() ) {
			if ( function_exists( 'wp_next_scheduled' ) && wp_next_scheduled( $hook ) ) {
				wp_clear_scheduled_hook( $hook );
			}
			return;
		}

		if ( ! function_exists( 'wp_next_scheduled' ) || ! function_exists( 'wp_schedule_event' ) ) {
			return;
		}

		if ( ! wp_next_scheduled( $hook ) ) {
			wp_schedule_event( time() + ( 5 * MINUTE_IN_SECONDS ), 'hourly', $hook );
		}
	}
}

if ( ! function_exists( 'authica_allow_maybe_run_cleanup' ) ) {
	function authica_allow_maybe_run_cleanup() {
		// Fallback run (covers cases where WP-Cron timing is unreliable).
		$last = (int) get_option( 'authica_ip_allow_last_cleanup', 0 );
		$now  = time();

		if ( $last > 0 && ( $now - $last ) < ( 30 * MINUTE_IN_SECONDS ) ) {
			return;
		}

		// Only do work if expiring entries exist.
		if ( ! authica_allow_has_expiring_entries() ) {
			return;
		}

		update_option( 'authica_ip_allow_last_cleanup', $now, false );
		authica_allow_cleanup_expired_entries();
	}
}

if ( ! function_exists( 'authica_allow_cleanup_expired_entries' ) ) {
	function authica_allow_cleanup_expired_entries() {
		$meta = get_option( 'authica_ip_allow_meta', array() );
		if ( ! is_array( $meta ) || empty( $meta ) ) {
			return;
		}

		$allow_raw = (string) get_option( 'authica_ip_allow_list', '' );
		$lines     = preg_split( '/\r\n|\r|\n/', $allow_raw );
		if ( ! is_array( $lines ) ) {
			$lines = array();
		}

		$lines = array_values(
			array_filter(
				array_map(
					static function ( $l ) {
						return trim( (string) $l );
					},
					$lines
				),
				static function ( $l ) {
					return '' !== $l;
				}
			)
		);

		$line_map = array_flip( $lines );

		$now          = time();
		$meta_changed = false;
		$list_changed = false;

		foreach ( $meta as $pattern => $row ) {
			$pattern = trim( (string) $pattern );

			if ( '' === $pattern ) {
				unset( $meta[ $pattern ] );
				$meta_changed = true;
				continue;
			}

			// If pattern is no longer in allow list (manual removal), drop meta.
			if ( ! isset( $line_map[ $pattern ] ) ) {
				unset( $meta[ $pattern ] );
				$meta_changed = true;
				continue;
			}

			$row = is_array( $row ) ? $row : array();

			$added = isset( $row['added'] ) ? (int) $row['added'] : 0;
			$dur_h = isset( $row['duration'] ) ? (int) $row['duration'] : 0;

			// If no duration, treat as permanent allow entry.
			if ( $added <= 0 || $dur_h <= 0 ) {
				continue;
			}

			$expires = $added + ( $dur_h * HOUR_IN_SECONDS );

			if ( $expires <= $now ) {
				// Remove from allow list + meta.
				unset( $line_map[ $pattern ] );
				unset( $meta[ $pattern ] );
				$meta_changed = true;
				$list_changed = true;
			}
		}

		if ( $list_changed ) {
			$new_lines = array_keys( $line_map );
			update_option( 'authica_ip_allow_list', implode( "\n", $new_lines ) );
		}

		if ( $meta_changed ) {
			if ( empty( $meta ) ) {
				delete_option( 'authica_ip_allow_meta' );
			} else {
				update_option( 'authica_ip_allow_meta', $meta, false );
			}
		}
	}
}

add_action( 'init', 'authica_allow_schedule_cleanup', 9 );
add_action( 'init', 'authica_allow_maybe_run_cleanup', 12 );
add_action( 'authica_ip_allow_cleanup_event', 'authica_allow_cleanup_expired_entries' );
