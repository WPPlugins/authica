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

	$allow_raw = (string) get_option( 'authica_ip_allow_list', '' );
	$deny_raw  = (string) get_option( 'authica_ip_deny_list', '' );

	$allow_rows = preg_split( '/\r\n|\r|\n/', $allow_raw );
	$allow_rows = is_array( $allow_rows ) ? $allow_rows : array();
	$allow_rows = array_values(
		array_filter(
			array_map(
				static function ( $line ) {
					return trim( (string) $line );
				},
				$allow_rows
			),
			static function ( $line ) {
				return '' !== $line;
			}
		)
	);

	$deny_patterns = preg_split( '/\r\n|\r|\n/', $deny_raw );
	$deny_patterns = is_array( $deny_patterns ) ? $deny_patterns : array();
	$deny_patterns = array_values(
		array_filter(
			array_map(
				static function ( $line ) {
					return trim( (string) $line );
				},
				$deny_patterns
			),
			static function ( $line ) {
				return '' !== $line;
			}
		)
	);

	$brute_meta = get_option( 'authica_brute_deny_meta', array() );
	if ( ! is_array( $brute_meta ) ) {
		$brute_meta = array();
	}

	$retention_hours = (int) get_option( 'authica_brute_retention_days', 6 );

	$stealth_meta = get_option( 'authica_stealth_404_meta', array() );
	if ( ! is_array( $stealth_meta ) ) {
		$stealth_meta = array();
	}

	$default_hours = (int) get_option( 'authica_stealth_404_duration', 24 );
	$default_hours = max( 0, $default_hours );

	$now         = time();
	$stealth_rows = array();

	// Build Stealth rows (display-only; do not modify options).
	foreach ( $stealth_meta as $ip => $data ) {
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

		// Filter expired for display.
		if ( $added > 0 && $hours > 0 ) {
			$expires_ts = $added + ( $hours * HOUR_IN_SECONDS );
			if ( $expires_ts <= $now ) {
				continue;
			}
		}

		$stealth_rows[ $ip ] = array(
			'added'    => $added,
			'duration' => $hours,
		);
	}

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
	<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--ip-restriction">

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
						<?php esc_html_e( 'One IP address or CIDR range per row.', 'authica' ); ?>
					</p>

					<div class="authica-saas-tablewrap">
						<table id="authica-allow-meta-table" class="widefat striped authica-saas-table authica-deny-meta-table" data-min-empty="1">
							<thead>
								<tr>
									<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
									<th class="authica-ipr-col-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
								</tr>
							</thead>

							<tbody>
								<?php
								$min_rows  = 20;
								$entries   = array();
								foreach ( $allow_rows as $pattern ) {
									$pattern = trim( (string) $pattern );
									if ( '' === $pattern ) {
										continue;
									}
									$entries[] = $pattern;
								}

								$count = count( $entries );
								$total = max( $min_rows, $count );

								for ( $i = 0; $i < $total; $i++ ) {
									$is_filled = ( $i < $count );
									$is_edit   = ( ! $is_filled && $i === $count );

									echo '<tr class="authica-allow-row">';

									if ( $is_filled ) {
										$val = (string) $entries[ $i ];
										echo '<td><input type="text" class="authica-deny-input" data-authica-list="authica_ip_allow_list" value="' . esc_attr( $val ) . '" disabled="disabled" aria-disabled="true" /></td>';
										echo '<td class="authica-ipr-col-actions">';
										echo '  <button type="button" class="button-link authica-deny-add authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Add row', 'authica' ) . '"><span class="dashicons dashicons-plus-alt2"></span></button>';
										echo '  <button type="button" class="button-link authica-deny-del authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Remove row', 'authica' ) . '"><span class="dashicons dashicons-trash"></span></button>';
										echo '</td>';
									} elseif ( $is_edit ) {
										echo '<td><input type="text" class="authica-deny-input" data-authica-list="authica_ip_allow_list" value="" disabled="disabled" aria-disabled="true" /></td>';
										echo '<td class="authica-ipr-col-actions">';
										echo '  <button type="button" class="button-link authica-deny-add authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Add row', 'authica' ) . '"><span class="dashicons dashicons-plus-alt2"></span></button>';
										echo '  <button type="button" class="button-link authica-deny-del authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="' . esc_attr__( 'Remove row', 'authica' ) . '"><span class="dashicons dashicons-trash"></span></button>';
										echo '</td>';
									} else {
										echo '<td>&nbsp;</td><td class="authica-ipr-col-actions">&nbsp;</td>';
									}

									echo '</tr>';
								}
								?>
							</tbody>
						</table>
					</div>

					<textarea id="authica_ip_allow_list" name="authica_ip_allow_list" rows="8" cols="50" style="display:none;" disabled="disabled" aria-disabled="true"><?php
						echo esc_textarea( $allow_raw );
					?></textarea>

					<!-- Save button intentionally removed for demo -->
				</div>

			<?php elseif ( 'deny' === $tab ) : ?>

				<div class="<?php echo esc_attr( $panel_card ); ?>">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Deny List', 'authica' ); ?></h2>
					<p class="authica-saas-help">
						<?php esc_html_e( 'IPs and CIDR ranges in the deny list are always blocked, regardless of the default policy.', 'authica' ); ?>
					</p>

					<div class="authica-saas-tablewrap">
						<table
							id="authica-deny-meta-table"
							class="widefat striped authica-saas-table authica-deny-meta-table"
							data-min-empty="1"
							data-manual-label="<?php echo esc_attr__( 'Manual / Import', 'authica' ); ?>"
						>
							<thead>
								<tr>
									<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
									<th><?php esc_html_e( 'Source', 'authica' ); ?></th>
									<th><?php esc_html_e( 'Added on', 'authica' ); ?></th>
									<th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th>
									<th class="authica-ipr-col-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
								</tr>
							</thead>

							<tbody>
								<?php
								$rendered = 0;

								if ( ! empty( $deny_patterns ) ) :
									foreach ( $deny_patterns as $pattern ) :
										$pattern = trim( (string) $pattern );
										if ( '' === $pattern ) {
											continue;
										}

										$rendered++;

										$is_brute = ( isset( $brute_meta[ $pattern ] ) && is_array( $brute_meta[ $pattern ] ) );

										$added_ts  = 0;
										if ( $is_brute && isset( $brute_meta[ $pattern ]['added'] ) ) {
											$added_ts = (int) $brute_meta[ $pattern ]['added'];
										}

										$added_str = $added_ts
											? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $added_ts, wp_timezone() )
											: '—';

										$expires_str = '—';
										if ( $is_brute && $retention_hours > 0 && $added_ts > 0 ) {
											$expires_ts  = $added_ts + ( HOUR_IN_SECONDS * $retention_hours );
											$expires_str = wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $expires_ts, wp_timezone() );
										}
										?>
										<tr>
											<td><input type="text" class="authica-deny-input" value="<?php echo esc_attr( $pattern ); ?>" disabled="disabled" aria-disabled="true" /></td>
											<td><?php echo $is_brute ? esc_html__( 'Brute Force Protection', 'authica' ) : esc_html__( 'Manual / Import', 'authica' ); ?></td>
											<td><?php echo esc_html( $added_str ); ?></td>
											<td><?php echo esc_html( $expires_str ); ?></td>
											<td class="authica-ipr-col-actions">
												<button type="button" class="button-link authica-deny-add authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Add row', 'authica' ); ?>">
													<span class="dashicons dashicons-plus-alt2"></span>
												</button>
												<button type="button" class="button-link authica-deny-del authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Remove row', 'authica' ); ?>">
													<span class="dashicons dashicons-trash"></span>
												</button>
											</td>
										</tr>
										<?php
									endforeach;
								endif;

								$min_rows = 20;
								$pad      = max( 0, $min_rows - $rendered );

								for ( $i = 0; $i < $pad; $i++ ) :
									?>
									<tr class="authica-deny-row authica-deny-row--empty <?php echo ( 0 === $i ) ? 'authica-deny-row--control' : ''; ?>">
										<td><input type="text" class="authica-deny-input" value="" disabled="disabled" aria-disabled="true" /></td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
										<td class="authica-ipr-col-actions">
											<?php if ( 0 === $i ) : ?>
												<button type="button" class="button-link authica-deny-add authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Add row', 'authica' ); ?>">
													<span class="dashicons dashicons-plus-alt2"></span>
												</button>
												<button type="button" class="button-link authica-deny-del authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Remove row', 'authica' ); ?>">
													<span class="dashicons dashicons-trash"></span>
												</button>
											<?php else : ?>
												&nbsp;
											<?php endif; ?>
										</td>
									</tr>
								<?php endfor; ?>
							</tbody>
						</table>
					</div>

					<textarea id="authica_ip_deny_list" name="authica_ip_deny_list" rows="8" cols="50" style="display:none;" disabled="disabled" aria-disabled="true"><?php
						echo esc_textarea( $deny_raw );
					?></textarea>

					<!-- Save button intentionally removed for demo -->
				</div>

			<?php else : /* stealth */ ?>

				<div class="<?php echo esc_attr( $panel_card ); ?>">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Stealth 404 List', 'authica' ); ?></h2>
					<p class="authica-saas-help">
						<?php esc_html_e( 'These IPs are temporarily protected by Stealth 404. You can remove an IP manually using the trash icon.', 'authica' ); ?>
					</p>

					<div class="authica-saas-tablewrap">
						<table class="widefat striped authica-saas-table">
							<thead>
								<tr>
									<th><?php esc_html_e( 'IP', 'authica' ); ?></th>
									<th><?php esc_html_e( 'Added on', 'authica' ); ?></th>
									<th><?php esc_html_e( 'Auto-expires', 'authica' ); ?></th>
									<th class="authica-ipr-col-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$rendered = 0;

								if ( ! empty( $stealth_rows ) ) :
									foreach ( $stealth_rows as $ip => $info ) :
										$rendered++;

										$added_ts = isset( $info['added'] ) ? (int) $info['added'] : 0;
										$dur_h    = isset( $info['duration'] ) ? (int) $info['duration'] : $default_hours;

										$added_str = $added_ts
											? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $added_ts, wp_timezone() )
											: '—';

										$expires_str = '—';
										if ( $added_ts > 0 && $dur_h > 0 ) {
											$expires_ts  = $added_ts + ( $dur_h * HOUR_IN_SECONDS );
											$expires_str = wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $expires_ts, wp_timezone() );
										}
										?>
										<tr>
											<td><?php echo esc_html( $ip ); ?></td>
											<td><?php echo esc_html( $added_str ); ?></td>
											<td><?php echo esc_html( $expires_str ); ?></td>
											<td class="authica-ipr-col-actions">
												<button type="button" class="button-link authica-ipr-actionbtn" disabled="disabled" aria-disabled="true" aria-label="<?php esc_attr_e( 'Remove IP from Stealth 404 list', 'authica' ); ?>">
													<span class="dashicons dashicons-trash"></span>
												</button>
											</td>
										</tr>
										<?php
									endforeach;
								endif;

								$min_rows = 20;
								$pad      = max( 0, $min_rows - $rendered );
								for ( $i = 0; $i < $pad; $i++ ) :
									?>
									<tr>
										<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td class="authica-ipr-col-actions">&nbsp;</td>
									</tr>
								<?php endfor; ?>
							</tbody>
						</table>
					</div>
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
