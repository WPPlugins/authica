<?php
/**
 * Authica — Emergency Lockout (Demo)
 * File: includes/demo/emergency-lockout.php
 *
 * • UI mirrors Pro, but inputs are disabled and there is no Save button.
 * • No lockout enforcement hooks are registered here.
 * • Left menu shows "(Pro)".
 * • A "Get Authica™ Pro" CTA appears beneath the form.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------
 * Admin menu (Demo)
 * -------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Emergency Lockout', 'authica' ),
			__( 'Emergency Lock (Pro)', 'authica' ),
			'manage_options',
			'authica-emergency_lockout',
			'authica_demo_emergency_lockout_page'
		);
	}
);

/* --------------------------------------------------------------
 * Demo helpers
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_demo_emlock_defaults' ) ) {
	function authica_demo_emlock_defaults() {
		return array(
			'enabled'           => 0,
			'scope'             => 'login_admin', // login_admin | login | admin
			'response'          => '404',         // 404 | page
			'page_id'           => 0,
			'allow_list'        => '',
			'auto_disable_mins' => 60,             // 0 = never
			'enabled_at'        => 0,
			'noindex'           => 1,
		);
	}
}

if ( ! function_exists( 'authica_demo_emlock_get_settings' ) ) {
	function authica_demo_emlock_get_settings() {
		$raw = get_option( 'authica_emergency_lockout', array() );
		$raw = is_array( $raw ) ? $raw : array();
		return wp_parse_args( $raw, authica_demo_emlock_defaults() );
	}
}

if ( ! function_exists( 'authica_demo_emlock_ip_matches_pattern' ) ) {
	function authica_demo_emlock_ip_matches_pattern( $ip, $pattern ) {
		$ip      = trim( (string) $ip );
		$pattern = trim( (string) $pattern );

		if ( '' === $ip || '' === $pattern ) {
			return false;
		}

		if ( false === strpos( $pattern, '/' ) ) {
			return ( $pattern === $ip );
		}

		list( $net_ip, $prefix ) = explode( '/', $pattern, 2 );
		$net_ip = trim( (string) $net_ip );
		$prefix = (int) trim( (string) $prefix );

		$ip_bin  = @inet_pton( $ip );
		$net_bin = @inet_pton( $net_ip );

		if ( false === $ip_bin || false === $net_bin || strlen( $ip_bin ) !== strlen( $net_bin ) ) {
			return false;
		}

		$bytes = intdiv( $prefix, 8 );
		$bits  = $prefix % 8;

		if ( $bytes > 0 ) {
			if ( substr( $ip_bin, 0, $bytes ) !== substr( $net_bin, 0, $bytes ) ) {
				return false;
			}
		}

		if ( 0 === $bits ) {
			return true;
		}

		$mask = chr( ( 0xFF << ( 8 - $bits ) ) & 0xFF );

		return ( ( $ip_bin[ $bytes ] & $mask ) === ( $net_bin[ $bytes ] & $mask ) );
	}
}

if ( ! function_exists( 'authica_demo_emlock_ip_is_allowed' ) ) {
	function authica_demo_emlock_ip_is_allowed( $ip, $s ) {
		$list = isset( $s['allow_list'] ) ? trim( (string) $s['allow_list'] ) : '';
		if ( '' === $list ) {
			return false;
		}

		$lines = preg_split( '/\r\n|\r|\n/', $list );
		if ( ! is_array( $lines ) || empty( $lines ) ) {
			return false;
		}

		foreach ( $lines as $pattern ) {
			$pattern = trim( (string) $pattern );
			if ( '' === $pattern ) {
				continue;
			}

			if ( function_exists( 'authica_ip_matches_pattern' ) ) {
				if ( authica_ip_matches_pattern( $ip, $pattern ) ) {
					return true;
				}
				continue;
			}

			if ( authica_demo_emlock_ip_matches_pattern( $ip, $pattern ) ) {
				return true;
			}
		}

		return false;
	}
}

/* --------------------------------------------------------------
 * Demo page
 * -------------------------------------------------------------- */

if ( ! function_exists( 'authica_demo_emergency_lockout_page' ) ) {
	function authica_demo_emergency_lockout_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$current_ip = '';
		if ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
			/* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized */
			$current_ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		$s          = authica_demo_emlock_get_settings();
		$is_allowed = ( ! empty( $current_ip ) ) ? authica_demo_emlock_ip_is_allowed( $current_ip, $s ) : false;

		$pages = get_pages(
			array(
				'sort_column' => 'post_title',
				'sort_order'  => 'ASC',
			)
		);

		$upgrade_url = function_exists( 'authica_get_upgrade_url' )
			? (string) authica_get_upgrade_url()
			: 'https://authica.net/pricing/';

		$is_pro = function_exists( 'authica_is_pro_active' ) && authica_is_pro_active();

		// Normalize allow rows for display.
		$allow_rows = preg_split( '/\r\n|\r|\n/', (string) $s['allow_list'] );
		$allow_rows = is_array( $allow_rows ) ? $allow_rows : array();
		$allow_rows = array_values(
			array_filter(
				array_map(
					static function ( $line ) {
						return trim( (string) $line );
					},
					$allow_rows
				)
			)
		);

		if ( empty( $allow_rows ) ) {
			// Demo-friendly placeholder.
			$allow_rows = array( $current_ip ? $current_ip : '203.0.113.5', '203.0.113.0/24', '2001:db8::/48' );
		}

		?>
		<div class="wrap authica-admin-wrap <?php echo esc_attr( $is_pro ? 'is-pro' : 'is-free' ); ?>">

			<h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
			<?php esc_html_e( 'Emergency Lockout', 'authica' ); ?>
			<span class="dashicons dashicons-lock" aria-hidden="true"></span>
			</h1>

			<!-- Card: Intro -->
			<div class="authica-card authica-card--decor">
				<p class="description authica-desc-wide">
					<strong><?php esc_html_e( 'Emergency Lockout (Panic Switch)', 'authica' ); ?></strong>
					<?php esc_html_e( ' instantly blocks access to protected areas for everyone except allowlisted IP addresses.', 'authica' ); ?>
				</p>
				<p class="description authica-desc-wide">
					<?php esc_html_e(
						'Use this during an incident (suspicious activity, brute-force spikes, suspected compromise) to reduce attack surface. You can return a stealth 404 or redirect to a custom page.',
						'authica'
					); ?>
				</p>
				<p class="description authica-desc-wide">
					<?php esc_html_e( 'To avoid accidental lockouts, consider adding your current IP and setting an auto-disable timer.', 'authica' ); ?>
					<br />
					<strong>
						<?php esc_html_e(
							'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
							'authica'
						); ?>
					</strong>
				</p>
			</div>

			<form method="post" action="" id="authica-emlock-form" class="authica-emlock-form" onsubmit="return false;">

				<!-- Card: Core settings -->
				<div class="authica-card authica-card--decor">
					<table class="form-table" role="presentation">

						<tr>
							<th scope="row">
								<label for="authica_emlock_enabled">
									<?php esc_html_e( 'Enable Emergency Lockout', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input
										type="checkbox"
										id="authica_emlock_enabled"
										name="authica_emlock_enabled"
										value="1"
										<?php checked( 1, (int) $s['enabled'] ); ?>
										disabled
									/>
									<?php esc_html_e( 'Enable lockout (deny-by-default except Allowed IPs).', 'authica' ); ?>
								</label>

								<?php if ( ! empty( $current_ip ) ) : ?>
									<p class="description" style="margin-top:8px;">
										<strong><?php esc_html_e( 'Your current IP:', 'authica' ); ?></strong>
										<code><?php echo esc_html( $current_ip ); ?></code>
										<?php if ( $is_allowed ) : ?>
											<span style="margin-left:8px;"><?php esc_html_e( '(Allowed)', 'authica' ); ?></span>
										<?php else : ?>
											<span style="margin-left:8px;"><?php esc_html_e( '(Not allowed)', 'authica' ); ?></span>
										<?php endif; ?>
									</p>

									<p class="description" style="margin-top:6px;">
										<button type="button" class="button" disabled>
											<?php esc_html_e( 'Add my current IP', 'authica' ); ?>
										</button>
									</p>
								<?php endif; ?>

								<p class="description" style="margin-top:10px;">
									<?php esc_html_e( 'Demo mode: controls are disabled.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_emlock_scope">
									<?php esc_html_e( 'Apply lockout to', 'authica' ); ?>
								</label>
							</th>
							<td>
								<select id="authica_emlock_scope" name="authica_emlock_scope" disabled>
									<option value="login_admin" <?php selected( (string) $s['scope'], 'login_admin' ); ?>>
										<?php esc_html_e( 'Login + WP Admin (recommended)', 'authica' ); ?>
									</option>
									<option value="login" <?php selected( (string) $s['scope'], 'login' ); ?>>
										<?php esc_html_e( 'Login only', 'authica' ); ?>
									</option>
									<option value="admin" <?php selected( (string) $s['scope'], 'admin' ); ?>>
										<?php esc_html_e( 'WP Admin only', 'authica' ); ?>
									</option>
								</select>

								<p class="description">
									<?php esc_html_e( 'Login includes wp-login.php and Authica’s public login endpoint (if enabled). WP Admin includes /wp-admin/ (admin-ajax.php is excluded).', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_emlock_response">
									<?php esc_html_e( 'When blocked, respond with', 'authica' ); ?>
								</label>
							</th>
							<td>
								<select id="authica_emlock_response" name="authica_emlock_response" disabled>
									<option value="404" <?php selected( (string) $s['response'], '404' ); ?>>
										<?php esc_html_e( 'Send 404 (stealth)', 'authica' ); ?>
									</option>
									<option value="page" <?php selected( (string) $s['response'], 'page' ); ?>>
										<?php esc_html_e( 'Redirect to custom page', 'authica' ); ?>
									</option>
								</select>

								<p class="description">
									<?php esc_html_e( '404 is stealthier. Redirect can show a branded maintenance/security page.', 'authica' ); ?>
								</p>

								<div class="authica-emlock-page-wrap" style="margin-top:10px;">
									<label for="authica_emlock_page_id" style="display:inline-block;min-width:160px;">
										<?php esc_html_e( 'Custom page', 'authica' ); ?>
									</label>
									<select id="authica_emlock_page_id" name="authica_emlock_page_id" disabled>
										<option value="0"><?php esc_html_e( '— Select —', 'authica' ); ?></option>
										<?php foreach ( $pages as $p ) : ?>
											<option value="<?php echo esc_attr( (string) $p->ID ); ?>" <?php selected( (int) $s['page_id'], (int) $p->ID ); ?>>
												<?php
												echo esc_html(
													$p->post_title
														? $p->post_title
														: sprintf(
															/* translators: %d: page ID. */
															__( 'Page #%d', 'authica' ),
															(int) $p->ID
														)
												);
												?>
											</option>
										<?php endforeach; ?>
									</select>
									<p class="description" style="margin-top:8px;">
										<?php esc_html_e( 'Only used when “Redirect to custom page” is selected.', 'authica' ); ?>
									</p>
								</div>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_emlock_auto_disable_mins">
									<?php esc_html_e( 'Auto-disable after', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input
									type="number"
									min="0"
									step="1"
									id="authica_emlock_auto_disable_mins"
									name="authica_emlock_auto_disable_mins"
									value="<?php echo esc_attr( (string) (int) $s['auto_disable_mins'] ); ?>"
									disabled
								/>
								<span><?php esc_html_e( 'minutes', 'authica' ); ?></span>

								<p class="description">
									<?php esc_html_e( 'Recommended: 60 minutes (1 hour). Set 0 to disable auto-disable (lockout stays active until you turn it off).', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_emlock_noindex">
									<?php esc_html_e( 'Noindex blocked responses', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input
										type="checkbox"
										id="authica_emlock_noindex"
										name="authica_emlock_noindex"
										value="1"
										<?php checked( 1, (int) $s['noindex'] ); ?>
										disabled
									/>
									<?php esc_html_e( 'Send X-Robots-Tag: noindex, nofollow for blocked requests.', 'authica' ); ?>
								</label>
							</td>
						</tr>

                        <tr>
                            <th scope="row">
                                <label for="authica_emlock_log_blocked"><?php esc_html_e( 'Log blocked attempts', 'authica' ); ?></label>
                            </th>
                            <td>
                                <label>
                                    <input type="checkbox"
                                        id="authica_emlock_log_blocked"
                                        name="authica_emlock_log_blocked"
                                        value="1"
                                        <?php checked( ! empty( $s['log_blocked'] ) ); ?>
                                        disabled
                                        aria-disabled="true"
                                    />
                                    <?php esc_html_e( 'Enable rate-limited logging while Emergency Lockout is active.', 'authica' ); ?>
                                </label>

                                <p class="description" style="margin-top:6px;">
                                    <?php esc_html_e( 'This is a middle ground: it records blocked hits without flooding the logs during a site-wide lockout.', 'authica' ); ?>
                                </p>

                                <div style="margin-top:10px;">
                                    <label for="authica_emlock_log_interval_mins" style="display:block; margin-bottom:12px;">
                                        <?php esc_html_e( 'Log at most once per IP every', 'authica' ); ?>
                                    </label>

                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <input type="number"
                                            id="authica_emlock_log_interval_mins"
                                            name="authica_emlock_log_interval_mins"
                                            class="small-text"
                                            min="1"
                                            max="1440"
                                            step="1"
                                            value="<?php echo esc_attr( (string) (int) $s['log_interval_mins'] ); ?>"
                                            disabled
                                            aria-disabled="true"
                                        />
                                        <span><?php esc_html_e( 'minutes', 'authica' ); ?></span>
                                    </div>
                                </div>
                            </td>
                        </tr>

					</table>
				</div>

				<!-- Card: Allowed IPs -->
				<div class="authica-card authica-card--decor">
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_emlock_allow_list">
									<?php esc_html_e( 'Allowed IPs', 'authica' ); ?>
								</label>
							</th>
							<td>
								<p class="description">
									<?php esc_html_e(
										'One IP address or CIDR range per line. For example: 203.0.113.5, 203.0.113.0/24, 2001:db8::/48.',
										'authica'
									); ?>
								</p>

								<div class="authica-deny-list-editor authica-emlock-list-editor">
									<div class="authica-deny-list-scroll">
										<table class="widefat striped authica-deny-meta-table">
											<thead>
												<tr>
													<th><?php esc_html_e( 'IP / CIDR', 'authica' ); ?></th>
													<th class="column-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ( $allow_rows as $row ) : ?>
													<tr class="authica-emlock-row">
														<td>
															<input
																type="text"
																class="authica-deny-input"
																value="<?php echo esc_attr( $row ); ?>"
																disabled
															/>
														</td>
														<td class="authica-deny-actions">
															<button type="button" class="button-link" disabled aria-label="<?php esc_attr_e( 'Add row', 'authica' ); ?>">
																<span class="dashicons dashicons-plus-alt2"></span>
															</button>
															<button type="button" class="button-link" disabled aria-label="<?php esc_attr_e( 'Remove row', 'authica' ); ?>">
																<span class="dashicons dashicons-trash"></span>
															</button>
														</td>
													</tr>
												<?php endforeach; ?>
											</tbody>
										</table>
									</div>

									<p class="description">
										<?php esc_html_e( 'Demo mode: the list editor is read-only.', 'authica' ); ?>
									</p>

									<textarea
										id="authica_emlock_allow_list"
										name="authica_emlock_allow_list"
										rows="8"
										cols="50"
										style="display:none;"><?php echo esc_textarea( implode( "\n", $allow_rows ) ); ?></textarea>
								</div>
							</td>
						</tr>
					</table>
				</div>

				<!-- Card: Emergency Recovery -->
				<div class="authica-card authica-card--decor">
					<h2><?php esc_html_e( 'Emergency Recovery', 'authica' ); ?></h2>

					<p class="description authica-desc-wide">
						<?php esc_html_e( 'If you use Authica’s recovery parameter (also used by Hide WP Login), a valid token will bypass Emergency Lockout.', 'authica' ); ?>
					</p>

					<?php
					$recovery_url = function_exists( 'authica_get_recovery_url' ) ? (string) authica_get_recovery_url() : '';
					if ( $recovery_url ) :
						?>
						<p class="description authica-desc-wide">
							<strong><?php esc_html_e( 'Recovery URL:', 'authica' ); ?></strong><br/>
							<code style="display:block;white-space:normal;word-break:break-all;"><?php echo esc_html( $recovery_url ); ?></code>
						</p>
						<p class="description authica-desc-wide">
							<?php esc_html_e( 'Keep this URL private. You can append the same token to wp-admin URLs if needed.', 'authica' ); ?>
						</p>
					<?php else : ?>
						<p class="description authica-desc-wide">
							<?php esc_html_e( 'Recovery URL is not available (Hide WP Login module may be disabled or missing).', 'authica' ); ?>
						</p>
					<?php endif; ?>
				</div>

			</form>

        <p class="authica-cta">
            <a class="button button-primary button-hero"
               href="<?php echo esc_url( 'https://authica.net' ); ?>"
               target="_blank" rel="noopener">
                <?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
            </a>
        </p>

		</div>
		<?php
	}
}
