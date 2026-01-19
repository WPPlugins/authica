<?php
/**
 * Authica – Brute Force Protection (Demo / Free)
 *
 * UI preview only (disabled). This file should be used in the Free version.
 * - Same menu slug: authica-brute
 * - Two tabs: Brute Force Protection / Stealth 404 Protection
 * - No saving, no processing, no side effects
 * - No reset functions (not needed; managed via lists in Pro)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------
 * Admin menu: Brute Force Protection (Demo)
 * -------------------------------------------------------------- */

// Register Brute Force Protection under Authica (keeps it accessible by direct URL).
add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Brute Force Protection', 'authica' ),
			__( 'Brute Force', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			'authica-brute',
			'authica_brute_demo_page'
		);
	}
);

// Hide the submenu link in the left menu UI (do NOT use remove_submenu_page — it breaks access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-brute"] { display:none !important; }
	</style>';
} );

if ( ! function_exists( 'authica_brute_demo_page' ) ) {
	/**
	 * Render the Brute Force Protection / Stealth 404 demo page.
	 */
	function authica_brute_demo_page() {

		// Active tab (query arg, like Bot Protection page).
		/* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'brute';
		if ( ! in_array( $tab, array( 'brute', 'stealth' ), true ) ) {
			$tab = 'brute';
		}

		$base_url    = admin_url( 'admin.php?page=authica-brute' );
		$url_brute   = add_query_arg( 'tab', 'brute', $base_url );
		$url_stealth = add_query_arg( 'tab', 'stealth', $base_url );

		// Demo defaults (display-only).
		$demo_enabled             = false;
		$demo_threshold           = 5;
		$demo_window_minutes      = 10;
		$demo_brute_duration_hours = 6;

		$demo_stealth_enabled   = false;
		$demo_stealth_threshold = 30;
		$demo_stealth_duration  = 24;

		// Optional: show warning if IP Restriction is off (read-only; no changes).
		$ip_restriction_on = (int) get_option( 'authica_ip_restriction_enabled', 0 );
		?>
		<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--demo authica-saas-page--brute">

			<div class="authica-saas-header authica-saas-pagehead">
				<div class="authica-saas-header__left authica-saas-pagehead__left">
					<div class="authica-saas-pagehead__text">
						<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
							<?php esc_html_e( 'Brute Force Protection', 'authica' ); ?>
							<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
						</h1>

						<p class="authica-saas-pagehead__subtitle">
							<?php esc_html_e( 'Configure automated blocking and stealth responses for repeated login abuse. Both features integrate with IP Restriction, so enforcement and exceptions stay centralized in one place.', 'authica' ); ?>
							<br>
							<strong>
								<?php
								esc_html_e(
									'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
									'authica'
								);
								?>
							</strong>
						</p>
					</div>
				</div>

				<div class="authica-saas-header__actions">
					<a class="authica-saas-iconbtn authica-saas-iconbtn--back"
						href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
						aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
						<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
					</a>
				</div>
			</div>

			<nav class="authica-saas-tabs" aria-label="<?php esc_attr_e( 'Brute protection tabs', 'authica' ); ?>">
				<a class="authica-saas-tab <?php echo ( 'brute' === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url_brute ); ?>">
					<?php esc_html_e( 'Brute Force Protection', 'authica' ); ?>
				</a>
				<a class="authica-saas-tab <?php echo ( 'stealth' === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url_stealth ); ?>">
					<?php esc_html_e( 'Stealth 404 Protection', 'authica' ); ?>
				</a>
			</nav>

			<?php if ( ! $ip_restriction_on ) : ?>
				<div class="notice notice-warning">
					<p>
						<?php esc_html_e( 'IP Restriction is currently disabled. In Pro, auto-blocked IPs are still added to the Deny List, but enforcement only happens when IP Restriction is enabled.', 'authica' ); ?>
					</p>
				</div>
			<?php endif; ?>

			<div class="authica-saas-stack">

				<?php if ( 'brute' === $tab ) : ?>

					<!-- Brute Force Protection (Demo) -->
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></h2>

						<p class="authica-saas-help">
							<?php
							esc_html_e(
								'Monitors failed login attempts by IP and automatically blocks aggressive attackers. When the number of failed attempts from the same IP exceeds your threshold within a time window, Authica adds that IP to your IP Restriction Deny List.',
								'authica'
							);
							?>
						</p>

						<table class="form-table authica-saas-form-table" role="presentation">
							<tr>
								<th scope="row">
									<label for="authica_brute_enabled">
										<?php esc_html_e( 'Enable Brute Force Protection', 'authica' ); ?>
									</label>
								</th>
								<td>
									<label>
										<input
											type="checkbox"
											id="authica_brute_enabled"
											name="authica_brute_enabled"
											value="1"
											<?php checked( $demo_enabled, true ); ?>
											disabled
										/>
										<?php esc_html_e( 'Monitor failed logins and automatically block abusive IP addresses.', 'authica' ); ?>
									</label>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_brute_threshold">
										<?php esc_html_e( 'Failed Attempts Threshold', 'authica' ); ?>
									</label>
								</th>
								<td>
									<input
										class="authica-saas-input authica-saas-input--num"
										type="number"
										id="authica_brute_threshold"
										name="authica_brute_threshold"
										min="1"
										step="1"
										value="<?php echo esc_attr( $demo_threshold ); ?>"
										disabled
									/>
									<p class="authica-saas-help">
										<?php esc_html_e( 'Number of failed login attempts from a single IP before it is added to the deny list.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_brute_window">
										<?php esc_html_e( 'Time Window (minutes)', 'authica' ); ?>
									</label>
								</th>
								<td>
									<input
										class="authica-saas-input authica-saas-input--num"
										type="number"
										id="authica_brute_window"
										name="authica_brute_window"
										min="1"
										step="1"
										value="<?php echo esc_attr( $demo_window_minutes ); ?>"
										disabled
									/>
									<p class="authica-saas-help">
										<?php esc_html_e( 'Time window in minutes over which failed attempts are counted per IP. Each failed attempt refreshes this window.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_brute_retention_days">
										<?php esc_html_e( 'Brute Force Duration (hours)', 'authica' ); ?>
									</label>
								</th>
								<td>
									<input
										class="authica-saas-input authica-saas-input--num"
										type="number"
										id="authica_brute_retention_days"
										name="authica_brute_retention_days"
										min="0"
										step="1"
										value="<?php echo esc_attr( $demo_brute_duration_hours ); ?>"
										disabled
									/>
									<p class="authica-saas-help">
										<?php esc_html_e( 'In Pro, automatic IP blocks created by Brute Force Protection can be removed from the deny list after this many hours. Set to 0 to never expire these blocks. Manual entries are never auto-removed.', 'authica' ); ?>
									</p>
								</td>
							</tr>
						</table>
					</div>

					<!-- Statistics (Demo) — below on Brute tab -->
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Statistics', 'authica' ); ?></h2>

						<p class="authica-saas-help">
							<?php
							printf(
								/* translators: %d: number of IPs. */
								esc_html__( 'Total IPs automatically added to the Deny List by brute force protection: %d', 'authica' ),
								0
							);
							?>
						</p>

						<p class="authica-saas-help">
							<?php esc_html_e( 'Statistics are available in Pro. In the Free version, this is a disabled preview.', 'authica' ); ?>
						</p>

						<p>
							<button type="button" class="button" disabled>
								<?php esc_html_e( 'Reset Statistics', 'authica' ); ?>
							</button>
						</p>
					</div>

				<?php else : ?>

					<!-- Stealth 404 Protection (Demo) -->
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Stealth 404 Protection', 'authica' ); ?></h2>

						<p class="authica-saas-help">
							<?php
							esc_html_e(
								'Extra camouflage layer on top of brute force protection. Once an IP is already blocked by your deny list and keeps hitting the login page, Authica counts those blocked hits. After the Stealth threshold is reached, that IP will see a normal 404 "Not Found" page instead of the login form for a period of time.',
								'authica'
							);
							?>
						</p>

						<table class="form-table authica-saas-form-table" role="presentation">
							<tr>
								<th scope="row">
									<label for="authica_stealth_404_enabled">
										<?php esc_html_e( 'Enable Stealth 404 protection', 'authica' ); ?>
									</label>
								</th>
								<td>
									<label>
										<input
											type="checkbox"
											id="authica_stealth_404_enabled"
											name="authica_stealth_404_enabled"
											value="1"
											<?php checked( $demo_stealth_enabled, 1 ); ?>
											disabled
										/>
										<?php esc_html_e( 'Serve a 404 page to IPs that reach the Stealth 404 threshold while they are already blocked by the deny list.', 'authica' ); ?>
									</label>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_stealth_404_threshold">
										<?php esc_html_e( 'Stealth 404 Attempts Threshold', 'authica' ); ?>
									</label>
								</th>
								<td>
									<input
										class="authica-saas-input authica-saas-input--num"
										type="number"
										id="authica_stealth_404_threshold"
										name="authica_stealth_404_threshold"
										min="1"
										step="1"
										value="<?php echo esc_attr( $demo_stealth_threshold ); ?>"
										disabled
									/>
									<p class="authica-saas-help">
										<?php esc_html_e( 'Number of blocked login hits from an already-denied IP before it starts seeing a 404 page instead of the login form.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_stealth_404_duration">
										<?php esc_html_e( 'Stealth 404 Duration (hours)', 'authica' ); ?>
									</label>
								</th>
								<td>
									<input
										class="authica-saas-input authica-saas-input--num"
										type="number"
										id="authica_stealth_404_duration"
										name="authica_stealth_404_duration"
										min="1"
										step="1"
										value="<?php echo esc_attr( $demo_stealth_duration ); ?>"
										disabled
									/>
									<p class="authica-saas-help">
										<?php esc_html_e( 'How long an IP remains in Stealth 404 mode after exceeding the threshold. Default is 24 hours.', 'authica' ); ?>
									</p>
								</td>
							</tr>
						</table>
					</div>

				<?php endif; ?>

				<!-- CTA (clickable) -->
				<p class="authica-cta authica-saas-demo-cta">
					<a class="button button-primary button-hero"
						href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
						<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
					</a>
				</p>

			</div>
		</div>
		<?php
	}
}
