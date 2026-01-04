<?php
/**
 * Authica – Brute Force Protection DEMO
 *
 * This file is meant for the public DEMO site only.
 * All controls are disabled; no settings are saved.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------
 * Admin menu (DEMO): Brute Force Protection
 * -------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Brute Force Protection', 'authica' ),
			__( 'Brute Force ', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			'authica-brute',
			'authica_brute_page_demo'
		);
	}
);

/**
 * DEMO renderer – same layout as real page, but everything disabled.
 */
if ( ! function_exists( 'authica_brute_page_demo' ) ) {
	function authica_brute_page_demo() {
		// Read current values (just to show realistic demo numbers).
		$enabled           = (bool) get_option( 'authica_brute_enabled', 1 );
		$threshold         = (int) get_option( 'authica_brute_threshold', 5 );
		$window_minutes    = (int) get_option( 'authica_brute_window', 10 );
		$total_blocked     = (int) get_option( 'authica_brute_total_blocked', 123 );
		$ip_restriction_on = (int) get_option( 'authica_ip_restriction_enabled', 1 );

		$stealth_404_enabled   = (int) get_option( 'authica_stealth_404_enabled', 1 );
        $stealth_404_threshold = (int) get_option( 'authica_stealth_404_threshold', 30 );
        $stealth_404_duration  = (int) get_option( 'authica_stealth_404_duration', 24 );

        $brute_retention_days = (int) get_option( 'authica_brute_retention_days', 6 );

		?>
		<div class="wrap authica-admin-wrap is-pro">
		<h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
			<?php esc_html_e( 'Brute Force Protection', 'authica' ); ?>
			<span class="dashicons dashicons-lock" aria-hidden="true"></span>
		</h1>

			<!-- Card: Intro -->
			<div class="authica-card authica-card--decor">
				<p class="description authica-desc-wide">
					<strong><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></strong>
					<?php esc_html_e( ' monitors failed login attempts by IP and automatically blocks aggressive attackers.', 'authica' ); ?>
					<?php esc_html_e( ' When the number of failed attempts from the same IP exceeds your threshold within a time window, Authica adds that IP to your IP Restriction Deny List.', 'authica' ); ?>
				</p>
				<p class="description authica-desc-wide">
					<strong><?php esc_html_e( 'Stealth 404 protection', 'authica' ); ?></strong>
					<?php esc_html_e( ' is an extra camouflage layer on top of brute force protection.', 'authica' ); ?>
					<?php esc_html_e( ' Once an IP is already blocked by your deny list and keeps hitting the login page, Authica counts those blocked hits. After the Stealth threshold is reached, that IP will see a normal 404 "Not Found" page instead of the login form for a period of time.', 'authica' ); ?>
					<br />
					<strong>
						<?php esc_html_e(
							'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
							'authica'
						); ?>
					</strong>
				</p>
			</div>

			<?php if ( ! $ip_restriction_on ) : ?>
				<div class="notice notice-warning">
					<p>
						<?php esc_html_e( 'IP Restriction is currently disabled. Auto-blocked IPs will still be added to the Deny List, but they will not be enforced until IP Restriction is enabled.', 'authica' ); ?>
					</p>
				</div>
			<?php endif; ?>

			<!-- Shared form (DEMO only – everything disabled) -->
			<form method="post" action="">
				<!-- Card: Brute Force settings -->
				<div class="authica-card authica-card--decor">
					<h2><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_brute_enabled_demo">
									<?php esc_html_e( 'Enable Brute Force Protection', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										id="authica_brute_enabled_demo"
										value="1"
										<?php checked( $enabled, true ); ?>
										disabled="disabled"
									/>
									<?php esc_html_e( 'Monitor failed logins and automatically block abusive IP addresses.', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_brute_threshold_demo">
									<?php esc_html_e( 'Failed Attempts Threshold', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="number"
									id="authica_brute_threshold_demo"
									min="1"
									step="1"
									value="<?php echo esc_attr( $threshold ); ?>"
									disabled="disabled"
								/>
								<p class="description">
									<?php esc_html_e( 'Number of failed login attempts from a single IP before it is added to the deny list.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_brute_window_demo">
									<?php esc_html_e( 'Time Window (minutes)', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="number"
									id="authica_brute_window_demo"
									min="1"
									step="1"
									value="<?php echo esc_attr( $window_minutes ); ?>"
									disabled="disabled"
								/>
								<p class="description">
									<?php esc_html_e( 'Time window in minutes over which failed attempts are counted per IP. Each failed attempt refreshes this window.', 'authica' ); ?>
								</p>
							</td>
						</tr>

                        <tr>
                            <th scope="row">
                                <label for="authica_brute_retention_days_demo">
                                    <?php esc_html_e( 'Brute Force Duration (hours)', 'authica' ); ?>
                                </label>
                            </th>
                            <td>
                                <input type="number"
                                    id="authica_brute_retention_days_demo"
                                    min="0"
                                    step="1"
                                    value="<?php echo esc_attr( $brute_retention_days ); ?>"
                                    disabled="disabled"
                                />
                                <p class="description">
                                    <?php esc_html_e( 'Automatic IP blocks created by Brute Force Protection will be removed from the deny list after this many hours. Set to 0 to never expire these blocks. Manual entries in the deny list are never auto-removed.', 'authica' ); ?>
                                </p>
                            </td>
                        </tr>
					</table>
				</div>

				<!-- Card: Stealth 404 protection -->
				<div class="authica-card authica-card--decor">
					<h2><?php esc_html_e( 'Stealth 404 protection', 'authica' ); ?></h2>

					<p class="description authica-desc-wide">
						<?php esc_html_e( 'Stealth 404 works together with Brute Force Protection and IP Restriction.', 'authica' ); ?>
						<?php esc_html_e( ' After an IP has been added to the deny list (for example by brute force protection) and keeps trying to access the login page, Authica counts those blocked hits.', 'authica' ); ?>
						<?php esc_html_e( ' When the number of blocked hits reaches your Stealth 404 threshold, that IP will see a normal 404 "Not Found" page instead of the login form for the configured duration.', 'authica' ); ?>
					</p>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_stealth_404_enabled_demo">
									<?php esc_html_e( 'Enable Stealth 404 protection', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										id="authica_stealth_404_enabled_demo"
										value="1"
										<?php checked( $stealth_404_enabled, 1 ); ?>
										disabled="disabled"
									/>
									<?php esc_html_e( 'Serve a 404 page to IPs that reach the Stealth 404 threshold while they are already blocked by the deny list.', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_stealth_404_threshold_demo">
									<?php esc_html_e( 'Stealth 404 Attempts Threshold', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="number"
									id="authica_stealth_404_threshold_demo"
									min="1"
									step="1"
									value="<?php echo esc_attr( $stealth_404_threshold ); ?>"
									disabled="disabled"
								/>
								<p class="description">
									<?php esc_html_e( 'Number of times an IP is blocked on the login page (ip_block events with reason "deny_list") before it starts seeing a 404 page instead of the login form.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_stealth_404_duration_demo">
									<?php esc_html_e( 'Stealth 404 Duration (hours)', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="number"
									id="authica_stealth_404_duration_demo"
									min="1"
									step="1"
									value="<?php echo esc_attr( $stealth_404_duration ); ?>"
									disabled="disabled"
								/>
								<p class="description">
									<?php esc_html_e( 'How long an IP remains in Stealth 404 mode after exceeding the threshold. Default is 24 hours.', 'authica' ); ?>
								</p>
							</td>
						</tr>
					</table>
				</div>

                <p class="authica-cta">
                    <a class="button button-primary button-hero"
                       href="<?php echo esc_url( 'https://authica.net' ); ?>"
                       target="_blank" rel="noopener">
                        <?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
                    </a>
                </p>
              
			</form>

			<!-- Card: Statistics (read-only) -->
			<div class="authica-card authica-card--decor">
				<h2><?php esc_html_e( 'Statistics', 'authica' ); ?></h2>

				<p class="description">
					<?php
					printf(
						/* translators: 1: number of IPs. */
						esc_html__( 'Total IPs automatically added to the Deny List by brute force protection: %1$d', 'authica' ),
						(int) $total_blocked
					);
					?>
				</p>

				<form>
					<button type="button" class="button" disabled="disabled">
						<?php esc_html_e( 'Reset Statistics', 'authica' ); ?>
					</button>
					<p class="description">
						<?php esc_html_e( 'Demo only – resetting statistics is disabled here.', 'authica' ); ?>
					</p>
				</form>
			</div>
		</div>
		<?php
	}
}
