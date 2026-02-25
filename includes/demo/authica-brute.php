<?php
/**
 * Authica – Brute Force Protection (Demo / Free)
 *
 * UI preview only (disabled). This file should be used in the Free version.
 * - Same menu slug: authica-brute
 * - Four tabs: Brute Force Protection / Stealth 404 Protection / Hardening / Username Protection
 * - No saving, no processing, no side effects
 * - CTA button at the end stays clickable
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
add_action(
	'admin_head',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		echo '<style>
			#adminmenu a[href="admin.php?page=authica-brute"] { display:none !important; }
		</style>';
	}
);

if ( ! function_exists( 'authica_brute_demo_page' ) ) {
	/**
	 * Render the Brute / Stealth / Username Protection demo page.
	 */
	function authica_brute_demo_page() {

		// Active tab.
		/* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'brute';
		if ( ! in_array( $tab, array( 'brute', 'stealth', 'hardening', 'username' ), true ) ) {
			$tab = 'brute';
		}

		$base_url      = admin_url( 'admin.php?page=authica-brute' );
		$url_brute     = add_query_arg( 'tab', 'brute', $base_url );
		$url_stealth   = add_query_arg( 'tab', 'stealth', $base_url );
		$url_hardening = add_query_arg( 'tab', 'hardening', $base_url );
		$url_username  = add_query_arg( 'tab', 'username', $base_url );

		// Optional notice (demo): show warning if IP Restriction is off (read-only; no changes).
		$ip_restriction_on = (int) get_option( 'authica_ip_restriction_enabled', 0 );

		// Demo defaults (display-only).
		$demo_enabled               = false;
		$demo_threshold             = 5;
		$demo_window_minutes        = 10;
		$demo_brute_duration_hours  = 6;

		$demo_stealth_enabled   = false;
		$demo_stealth_threshold = 30;
		$demo_stealth_duration  = 24;

		$demo_username_enabled        = false;
		$demo_username_stealth_first  = false;
		$demo_username_block_author   = false;

		// Hardening (XML-RPC) demo defaults (display-only).
		$demo_xmlrpc_disable_all            = 0;
		$demo_xmlrpc_disable_auth_methods   = 0;
		$demo_xmlrpc_disable_pingbacks      = 0;
		$demo_xmlrpc_remove_pingback_header = 0;
		$demo_xmlrpc_remove_rsd_link        = 0;

		// Demo list (render-only).
		$username_lines = array(); // empty demo by default (shows empty row)
		$username_usernames_raw = implode( "\n", $username_lines );

		// Render pro-active class safely (demo will usually be free, but keep your class logic).
		$is_pro_class = ( function_exists( 'authica_is_pro_active' ) && authica_is_pro_active() ) ? 'is-pro' : 'is-free';

		// Demo notice slot (kept for layout parity).
		$notice_html = '';

		?>
		<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--demo <?php echo esc_attr( $is_pro_class ); ?>">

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
							<strong><?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?></strong>
						</p>
					</div>
				</div>

				<?php
				// Notices.
				if ( $notice_html ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo $notice_html;
				}
				?>

				<div class="authica-saas-header__actions">
					<a class="authica-saas-iconbtn authica-saas-iconbtn--back"
						href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
						aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
						<span class="dashicons dashicons-undo" aria-hidden="true"></span>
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
				<a class="authica-saas-tab <?php echo ( 'hardening' === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url_hardening ); ?>">
					<?php esc_html_e( 'Hardening', 'authica' ); ?>
				</a>
				<a class="authica-saas-tab <?php echo ( 'username' === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url_username ); ?>">
					<?php esc_html_e( 'Username Protection', 'authica' ); ?>
				</a>
			</nav>

			<div class="authica-saas-stack">

				<?php if ( 'brute' === $tab ) : ?>

					<!-- Brute Force Protection (Demo / Disabled) -->
					<form method="post" action="">
						<?php wp_nonce_field( 'authica_brute_save', 'authica_brute_nonce' ); ?>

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
										<input type="hidden" name="authica_brute_enabled" value="0" />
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
					</form>

					<!-- Statistics (Demo / Disabled) -->
					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Statistics', 'authica' ); ?></h2>

						<p class="authica-saas-help">
							<?php
							printf(
								/* translators: %d: number of auto-block events. */
								esc_html__( 'Auto-block events (lifetime): %d', 'authica' ),
								0
							);
							echo '<br />';
							printf(
								/* translators: %d: number of unique IPs currently blocked by brute force. */
								esc_html__( 'Unique IPs currently blocked by brute force: %d', 'authica' ),
								0
							);
							?>
						</p>

						<form method="post" action="">
							<?php wp_nonce_field( 'authica_brute_reset', 'authica_brute_reset_nonce' ); ?>
							<?php submit_button( __( 'Reset Statistics', 'authica' ), 'secondary', 'authica_brute_reset_stats', false, array( 'disabled' => true ) ); ?>
						</form>

						<p class="authica-saas-help">
							<?php esc_html_e( 'Statistics are available in Pro. In the Free version, this is a disabled preview.', 'authica' ); ?>
						</p>
					</div>

				<?php elseif ( 'hardening' === $tab ) : ?>

					<!-- Hardening (Demo / Disabled) -->
					<form method="post" action="">
						<?php wp_nonce_field( 'authica_hardening_save', 'authica_hardening_nonce' ); ?>

						<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
							<h2 class="authica-saas-h2"><?php esc_html_e( 'Hardening', 'authica' ); ?></h2>

							<p class="authica-saas-help">
								<?php esc_html_e( 'Optional XML-RPC hardening controls. Use these only if your site does not rely on the affected XML-RPC features (for example Jetpack, the WordPress mobile app, or external publishing tools).', 'authica' ); ?>
							</p>

							<table class="form-table authica-saas-form-table" role="presentation">
								<tr>
									<th scope="row"><?php esc_html_e( 'Disable XML-RPC completely', 'authica' ); ?></th>
									<td>
										<label>
											<input
												type="checkbox"
												name="authica_xmlrpc_hardening_disable_all"
												value="1"
												<?php checked( $demo_xmlrpc_disable_all, 1 ); ?>
												disabled
											/>
											<?php esc_html_e( 'Block all requests to xmlrpc.php (recommended if unused).', 'authica' ); ?>
										</label>
										<p class="authica-saas-help" style="margin-top:6px;">
											<?php esc_html_e( 'This is the strongest option. It disables XML-RPC login methods, pingbacks, and all other XML-RPC methods by blocking the endpoint request.', 'authica' ); ?>
										</p>
									</td>
								</tr>

								<tr>
									<th scope="row"><?php esc_html_e( 'Disable XML-RPC authenticated methods', 'authica' ); ?></th>
									<td>
										<label>
											<input
												type="checkbox"
												name="authica_xmlrpc_hardening_disable_auth_methods"
												value="1"
												<?php checked( $demo_xmlrpc_disable_auth_methods, 1 ); ?>
												disabled
											/>
											<?php esc_html_e( 'Disable XML-RPC methods that require a username/password.', 'authica' ); ?>
										</label>
										<p class="authica-saas-help" style="margin-top:6px;">
											<?php esc_html_e( 'Useful if you want to keep the endpoint reachable but do not want XML-RPC authentication. Ignored if “Disable XML-RPC completely” is enabled.', 'authica' ); ?>
										</p>
									</td>
								</tr>

								<tr>
									<th scope="row"><?php esc_html_e( 'Disable XML-RPC pingbacks', 'authica' ); ?></th>
									<td>
										<label>
											<input
												type="checkbox"
												name="authica_xmlrpc_hardening_disable_pingbacks"
												value="1"
												<?php checked( $demo_xmlrpc_disable_pingbacks, 1 ); ?>
												disabled
											/>
											<?php esc_html_e( 'Disable pingback XML-RPC methods only.', 'authica' ); ?>
										</label>
										<p class="authica-saas-help" style="margin-top:6px;">
											<?php esc_html_e( 'This keeps other XML-RPC methods available while removing the most commonly abused pingback methods. Ignored if XML-RPC is fully disabled.', 'authica' ); ?>
										</p>
									</td>
								</tr>

								<tr>
									<th scope="row"><?php esc_html_e( 'Hide XML-RPC hints', 'authica' ); ?></th>
									<td>
										<fieldset>
											<label style="display:block; margin-bottom:8px;">
												<input
													type="checkbox"
													name="authica_xmlrpc_hardening_remove_pingback_header"
													value="1"
													<?php checked( $demo_xmlrpc_remove_pingback_header, 1 ); ?>
													disabled
												/>
												<?php esc_html_e( 'Remove X-Pingback HTTP header.', 'authica' ); ?>
											</label>
											<label style="display:block;">
												<input
													type="checkbox"
													name="authica_xmlrpc_hardening_remove_rsd_link"
													value="1"
													<?php checked( $demo_xmlrpc_remove_rsd_link, 1 ); ?>
													disabled
												/>
												<?php esc_html_e( 'Remove RSD discovery link from page header.', 'authica' ); ?>
											</label>
										</fieldset>
										<p class="authica-saas-help" style="margin-top:6px;">
											<?php esc_html_e( 'These do not disable XML-RPC by themselves. They only reduce exposure/discovery hints.', 'authica' ); ?>
										</p>
									</td>
								</tr>
							</table>
						</div>
					</form>

				<?php elseif ( 'stealth' === $tab ) : ?>

					<!-- Stealth 404 Protection (Demo / Disabled) -->
					<form method="post" action="">
						<?php wp_nonce_field( 'authica_stealth_save', 'authica_stealth_nonce' ); ?>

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
										<input type="hidden" name="authica_stealth_404_enabled" value="0" />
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
					</form>

				<?php else : ?>

					<!-- Username Protection (Demo / Disabled) -->
					<form method="post" action="">
						<?php wp_nonce_field( 'authica_username_save', 'authica_username_nonce' ); ?>

						<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
							<h2 class="authica-saas-h2"><?php esc_html_e( 'Username Protection', 'authica' ); ?></h2>

							<p class="authica-saas-help">
								<?php
								esc_html_e(
									'Hardens your site against username discovery and “slow” bot attacks that rotate IPs. Bots often try to figure out your login username first, then brute-force the password. If your public author URL uses the same name as your login (example: /author/john/), you are effectively giving attackers half the key.',
									'authica'
								);
								echo '<br>';
								esc_html_e(
									'Best practice: keep your public author slug/display name different from your login username.',
									'authica'
								);
								?>
							</p>

							<table class="form-table authica-saas-form-table" role="presentation">

								<tr>
									<th scope="row">
										<label for="authica_username_protection_enabled">
											<?php esc_html_e( 'Enable Username Protection', 'authica' ); ?>
										</label>
									</th>
									<td>
										<input type="hidden" name="authica_username_protection_enabled" value="0" />
										<label>
											<input
												type="checkbox"
												id="authica_username_protection_enabled"
												name="authica_username_protection_enabled"
												value="1"
												<?php checked( $demo_username_enabled, 1 ); ?>
												disabled
											/>
											<?php esc_html_e( 'Enable username-focused hardening features', 'authica' ); ?>
										</label>
									</td>
								</tr>

								<tr>
									<th scope="row">
										<?php esc_html_e( 'Protected Usernames', 'authica' ); ?>
									</th>
									<td>
										<input type="hidden" name="authica_username_protection_stealth_first" value="0" />
										<label>
											<input
												type="checkbox"
												id="authica_username_protection_stealth_first"
												name="authica_username_protection_stealth_first"
												value="1"
												<?php checked( $demo_username_stealth_first, 1 ); ?>
												disabled
											/>
											<?php esc_html_e( 'If a protected username is used, immediately serve a Stealth 404 response on the first attempt.', 'authica' ); ?>
										</label>

										<p class="authica-saas-help" style="margin-top:8px;">
											<?php esc_html_e( 'Protected usernames (one per line). Use your admin author slug(s), common bot targets like "admin", and any decoy names you want to trap.', 'authica' ); ?>
										</p>

										<!-- Hidden textarea is the saved source of truth; JS keeps it in sync. -->
										<textarea
											id="authica_username_protection_usernames"
											name="authica_username_protection_usernames"
											class="large-text"
											rows="6"
											style="display:none;"
											disabled
										><?php echo esc_textarea( $username_usernames_raw ); ?></textarea>

										<div class="authica-up-editor" data-textarea="#authica_username_protection_usernames" style="margin-top:10px;">

											<!-- TOP: actions only (DISABLED in demo) -->
											<div class="authica-ipr-toolbar authica-ipr-toolbar--top">
												<div class="authica-ipr-toolbar__left">
													<button type="button"
														class="button authica-ipr-btn authica-up-add"
														data-action="add"
														aria-label="<?php echo esc_attr__( 'Add', 'authica' ); ?>"
														title="<?php echo esc_attr__( 'Add', 'authica' ); ?>"
														disabled>
														<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
														<span class="authica-ipr-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span>
													</button>

													<button type="button"
														class="button authica-ipr-btn authica-up-delete"
														data-action="delete"
														aria-label="<?php echo esc_attr__( 'Delete selected', 'authica' ); ?>"
														title="<?php echo esc_attr__( 'Delete selected', 'authica' ); ?>"
														disabled>
														<span class="dashicons dashicons-trash" aria-hidden="true"></span>
														<span class="authica-ipr-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span>
													</button>
												</div>
											</div>

											<table class="widefat striped authica-ipr-table" id="authica-up-table" style="margin-top:10px;">
												<thead>
													<tr>
														<th class="authica-ipr-col-check">
															<input type="checkbox" class="authica-up-check-all" aria-label="<?php echo esc_attr__( 'Select all', 'authica' ); ?>" disabled />
														</th>
														<th><?php esc_html_e( 'Username', 'authica' ); ?></th>
													</tr>
												</thead>
												<tbody>
													<?php if ( ! empty( $username_lines ) ) : ?>
														<?php foreach ( $username_lines as $u ) : ?>
															<tr>
																<td class="authica-ipr-col-check">
																	<input type="checkbox" class="authica-up-row-check" disabled />
																</td>
																<td>
																	<input
																		type="text"
																		class="authica-ipr-input authica-deny-input"
																		value="<?php echo esc_attr( $u ); ?>"
																		autocomplete="off"
																		disabled
																	/>
																</td>
															</tr>
														<?php endforeach; ?>
													<?php else : ?>
														<tr class="authica-ipr-empty">
															<td class="authica-ipr-col-check"></td>
															<td><em><?php esc_html_e( 'No protected usernames yet. Click + to add one.', 'authica' ); ?></em></td>
														</tr>
													<?php endif; ?>
												</tbody>
											</table>

											<!-- BOTTOM: paging (DISABLED in demo) -->
											<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom">
												<div class="authica-ipr-toolbar__right">
													<p class="authica-ipr-pagesize-wrap">
														<label for="authica-up-pagesize"><?php esc_html_e( 'Show', 'authica' ); ?></label>
														<select id="authica-up-pagesize" class="authica-ipr-pagesize" disabled>
															<option value="10">10</option>
															<option value="50" selected>50</option>
															<option value="100">100</option>
															<option value="250">250</option>
															<option value="500">500</option>
														</select>
													</p>

													<div class="authica-ipr-nav">
														<button type="button" class="button authica-ipr-navbtn authica-up-prev" data-action="prev" disabled>
															<?php esc_html_e( 'Previous', 'authica' ); ?>
														</button>
														<span class="authica-ipr-pageinfo authica-up-pageinfo">1/1</span>
														<button type="button" class="button authica-ipr-navbtn authica-up-next" data-action="next" disabled>
															<?php esc_html_e( 'Next', 'authica' ); ?>
														</button>
													</div>
												</div>
											</div>

											<p class="authica-saas-help" style="margin-top:8px;">
												<?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?>
											</p>
										</div>
									</td>
								</tr>

								<tr>
									<th scope="row">
										<label for="authica_username_protection_block_author_enum">
											<?php esc_html_e( 'Block Author Enumeration', 'authica' ); ?>
										</label>
									</th>
									<td>
										<input type="hidden" name="authica_username_protection_block_author_enum" value="0" />
										<label>
											<input
												type="checkbox"
												id="authica_username_protection_block_author_enum"
												name="authica_username_protection_block_author_enum"
												value="1"
												<?php checked( $demo_username_block_author, 1 ); ?>
												disabled
											/>
											<?php esc_html_e( 'Block /?author= enumeration and prevent author archive pages from revealing user slugs.', 'authica' ); ?>
										</label>
									</td>
								</tr>

							</table>
						</div>
					</form>

				<?php endif; ?>

				<!-- CTA (clickable) — untouched -->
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
