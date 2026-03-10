<?php
/**
 * Authica – Logging & Alerts (Demo in Free)
 *
 * File: includes/pro/authica-logging.php
 *
 * This file is intentionally converted into a visual-only demo for the Free build:
 * - No DB tables
 * - No direct queries
 * - No event hooks
 * - No settings registration or saving
 * - No admin-post actions
 *
 * The UI remains as a preview, with controls disabled.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------
 * Admin menu + settings page (kept)
 * -------------------------------------------------------------- */

// Register Logging & Alerts under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {

	add_submenu_page(
		'authica',
		__( 'Logging & Alerts', 'authica' ),
		__( 'Logging & Alerts', 'authica' ),
		'manage_options',
		'authica-logging',
		'authica_logging_admin_page'
	);

}, 20 );

// Hide the submenu link in the left menu UI (safe: does NOT break access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-logging"] { display:none !important; }
	</style>';
} );


/**
 * Admin page renderer (demo only).
 */
if ( ! function_exists( 'authica_logging_admin_page' ) ) {
	function authica_logging_admin_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
		}

		// ---- Active tab (query-based; persists across links) ----------------
		$tab = 'logging';
		if ( isset( $_GET['authica_tab'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$maybe_tab = sanitize_key( (string) wp_unslash( $_GET['authica_tab'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( in_array( $maybe_tab, array( 'logging', 'alerts', 'activity' ), true ) ) {
				$tab = $maybe_tab;
			}
		}

		// ---- URLs -----------------------------------------------------------
		$base_admin_url = admin_url( 'admin.php' );

		$url_logging = add_query_arg(
			array(
				'page'        => 'authica-logging',
				'authica_tab' => 'logging',
			),
			$base_admin_url
		);

		$url_alerts = add_query_arg(
			array(
				'page'        => 'authica-logging',
				'authica_tab' => 'alerts',
			),
			$base_admin_url
		);

		$url_activity = add_query_arg(
			array(
				'page'        => 'authica-logging',
				'authica_tab' => 'activity',
			),
			$base_admin_url
		);

		// Demo defaults (display only).
		$logging_on       = true;
		$log_ip_blocks    = true;
		$log_login_ok     = false;
		$log_login_fail   = true;
		$retention_days   = 30;
		$max_rows         = 5000;

		$alerts_on        = false;
		$alerts_email     = '';
		$alerts_threshold = 10;
		$admin_email      = (string) get_option( 'admin_email' );

		// Demo activity rows (static preview).
		$demo_events = array(
			(object) array(
				'created_at' => gmdate( 'Y-m-d H:i:s', time() - 60 ),
				'event_type' => 'ip_block',
				'context'    => 'ip_restriction',
				'user_id'    => 0,
				'ip'         => '203.0.113.10',
				'message'    => __( 'IP 203.0.113.10 was blocked in context "login" (reason: deny_list).', 'authica' ),
			),
			(object) array(
				'created_at' => gmdate( 'Y-m-d H:i:s', time() - 300 ),
				'event_type' => 'login_failed',
				'context'    => 'login',
				'user_id'    => 0,
				'ip'         => '198.51.100.24',
				'message'    => __( 'Failed login attempt for username "admin".', 'authica' ),
			),
			(object) array(
				'created_at' => gmdate( 'Y-m-d H:i:s', time() - 900 ),
				'event_type' => 'login_success',
				'context'    => 'login',
				'user_id'    => 1,
				'ip'         => '192.0.2.55',
				'message'    => __( 'User admin successfully logged in.', 'authica' ),
			),
		);

		?>
		<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--logging authica-saas-page--demo">

			<div class="authica-saas-header authica-saas-pagehead">
				<div class="authica-saas-header__left authica-saas-pagehead__left">
					<div class="authica-saas-pagehead__text">
                        <h1 class="authica-saas-pagehead__title authica-saas-title--lock">
                            <?php esc_html_e( 'Logging and Alerts', 'authica' ); ?>
                            <span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
                        </h1>
						<p class="authica-saas-pagehead__subtitle">
							<?php esc_html_e( 'Record important security events (IP blocks and login activity) and optionally receive email alerts when suspicious behavior is detected. Retention and size limits help keep the log fast and tidy on busy sites.', 'authica' ); ?>
							<br>
							<strong><?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?></strong>
						</p>
					</div>
				</div>

				<div class="authica-saas-header__actions">
					<a class="authica-saas-iconbtn authica-saas-iconbtn--back"
					   href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
					   aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
					   title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
						<span class="dashicons dashicons-undo" aria-hidden="true"></span>
					</a>
				</div>
			</div>

			<nav class="authica-saas-tabs" aria-label="<?php echo esc_attr__( 'Logging & Alerts tabs', 'authica' ); ?>">
				<a class="authica-saas-tab <?php echo ( 'logging' === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url_logging ); ?>">
					<?php esc_html_e( 'Settings', 'authica' ); ?>
				</a>
				<a class="authica-saas-tab <?php echo ( 'alerts' === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url_alerts ); ?>">
					<?php esc_html_e( 'Alerts', 'authica' ); ?>
				</a>
				<a class="authica-saas-tab <?php echo ( 'activity' === $tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url_activity ); ?>">
					<?php esc_html_e( 'Recent Activity', 'authica' ); ?>
				</a>
			</nav>

			<div class="authica-saas-stack">

				<?php if ( 'logging' === $tab ) : ?>

					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Logging Settings', 'authica' ); ?></h2>
						<p class="authica-saas-help">
							<?php esc_html_e( 'Preview only. In Pro, enable logging to store security-related events in a dedicated Authica table. Use retention and maximum row limits to control database growth.', 'authica' ); ?>
						</p>

						<table class="form-table authica-saas-form-table" role="presentation">
							<tr>
								<th scope="row">
									<label for="authica_logging_enabled"><?php esc_html_e( 'Enable Logging', 'authica' ); ?></label>
								</th>
								<td>
									<label>
										<input type="checkbox" id="authica_logging_enabled" value="1" <?php checked( $logging_on ); ?> disabled />
										<?php esc_html_e( 'Record security-related events in the Authica log table.', 'authica' ); ?>
									</label>
								</td>
							</tr>

							<tr>
								<th scope="row"><?php esc_html_e( 'Events to Log', 'authica' ); ?></th>
								<td>
									<fieldset>
										<label>
											<input type="checkbox" value="1" <?php checked( $log_ip_blocks ); ?> disabled />
											<?php esc_html_e( 'IP Restriction blocks', 'authica' ); ?>
										</label>
										<br />
										<label>
											<input type="checkbox" value="1" <?php checked( $log_login_fail ); ?> disabled />
											<?php esc_html_e( 'Failed login attempts', 'authica' ); ?>
										</label>
										<br />
										<label>
											<input type="checkbox" value="1" <?php checked( $log_login_ok ); ?> disabled />
											<?php esc_html_e( 'Successful logins', 'authica' ); ?>
										</label>
									</fieldset>
									<p class="description authica-saas-help">
										<?php esc_html_e( 'On very busy sites, you can keep successful login logging disabled to reduce noise.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_logging_retention_days"><?php esc_html_e( 'Retention (days)', 'authica' ); ?></label>
								</th>
								<td>
									<div class="authica-saas-inline">
										<input type="number"
											   min="1" max="365"
											   id="authica_logging_retention_days"
											   value="<?php echo esc_attr( $retention_days ); ?>"
											   class="authica-saas-input authica-saas-input--num"
											   disabled />
										<span class="authica-saas-unit"><?php esc_html_e( 'days', 'authica' ); ?></span>
									</div>
									<p class="description authica-saas-help">
										<?php esc_html_e( 'Events older than this period are removed automatically.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_logging_max_rows"><?php esc_html_e( 'Max log entries', 'authica' ); ?></label>
								</th>
								<td>
									<div class="authica-saas-inline">
										<input type="number"
											   min="100" max="50000"
											   id="authica_logging_max_rows"
											   value="<?php echo esc_attr( $max_rows ); ?>"
											   class="authica-saas-input authica-saas-input--num"
											   disabled />
										<span class="authica-saas-unit"><?php esc_html_e( 'entries', 'authica' ); ?></span>
									</div>
									<p class="description authica-saas-help">
										<?php esc_html_e( 'If the log grows beyond this limit, Authica keeps the newest events and removes the oldest.', 'authica' ); ?>
									</p>
								</td>
							</tr>
						</table>

						<!-- No Save button in demo -->
					</div>

				<?php elseif ( 'alerts' === $tab ) : ?>

					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2"><?php esc_html_e( 'Alerts', 'authica' ); ?></h2>
						<p class="authica-saas-help">
							<?php esc_html_e( 'Preview only. In Pro, email alerts help you react faster to repeated suspicious activity. Alerts are rate-limited per IP to avoid inbox spam.', 'authica' ); ?>
						</p>

						<table class="form-table authica-saas-form-table" role="presentation">
							<tr>
								<th scope="row">
									<label for="authica_alerts_enabled"><?php esc_html_e( 'Enable Email Alerts', 'authica' ); ?></label>
								</th>
								<td>
									<label>
										<input type="checkbox" id="authica_alerts_enabled" value="1" <?php checked( $alerts_on ); ?> disabled />
										<?php esc_html_e( 'Send email alerts when suspicious activity is detected.', 'authica' ); ?>
									</label>
									<p class="description authica-saas-help">
										<?php esc_html_e( 'Alerts are rate-limited per IP to reduce email noise.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_alerts_email"><?php esc_html_e( 'Alert Email Address', 'authica' ); ?></label>
								</th>
								<td>
									<input type="email"
										   id="authica_alerts_email"
										   value="<?php echo esc_attr( $alerts_email ); ?>"
										   class="authica-saas-input"
										   disabled />
									<p class="description authica-saas-help">
										<?php
										printf(
											/* translators: 1: admin email fallback. */
											esc_html__( 'Leave empty to use the site admin email: %1$s', 'authica' ),
											'<code>' . esc_html( $admin_email ) . '</code>'
										);
										?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_alerts_ip_block_threshold"><?php esc_html_e( 'IP Block Alert Threshold', 'authica' ); ?></label>
								</th>
								<td>
									<div class="authica-saas-inline">
										<input type="number"
											   min="3" max="1000"
											   id="authica_alerts_ip_block_threshold"
											   value="<?php echo esc_attr( $alerts_threshold ); ?>"
											   class="authica-saas-input authica-saas-input--num"
											   disabled />
										<span class="authica-saas-unit"><?php esc_html_e( 'blocks / 10 minutes', 'authica' ); ?></span>
									</div>
									<p class="description authica-saas-help">
										<?php esc_html_e( 'Send an alert if one IP is blocked this many times within 10 minutes.', 'authica' ); ?>
									</p>
								</td>
							</tr>
						</table>

						<!-- No Save button in demo -->
					</div>

				<?php else : // activity ?>

					<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-card--locked">
						<h2 class="authica-saas-h2">
							<?php esc_html_e( 'Recent Activity (preview)', 'authica' ); ?>
						</h2>

						<p class="description authica-saas-help">
							<?php esc_html_e( 'Preview only. In Pro, events (IP blocks, login failures, etc.) will appear here in real time and can be cleared or acted on.', 'authica' ); ?>
						</p>

						<div class="authica-saas-logbar">
							<div class="authica-saas-logbar__left">
								<span class="button button-table authica-saas-logbar__btn disabled" aria-disabled="true">
									<?php esc_html_e( 'Clear Log', 'authica' ); ?>
								</span>
							</div>

							<div class="authica-saas-logbar__right">
								<div class="authica-saas-logbar__limit">
									<span class="authica-saas-logbar__label"><?php esc_html_e( 'Show', 'authica' ); ?></span>
									<select disabled>
										<option selected="selected">50</option>
									</select>
								</div>

								<div class="authica-saas-logbar__pager">
									<span class="button button-table authica-saas-logbar__btn disabled" aria-disabled="true">
										<?php esc_html_e( 'Previous', 'authica' ); ?>
									</span>

									<span class="authica-saas-logbar__page">1/1</span>

									<span class="button button-table authica-saas-logbar__btn disabled" aria-disabled="true">
										<?php esc_html_e( 'Next', 'authica' ); ?>
									</span>
								</div>
							</div>
						</div>

						<div class="authica-saas-tablewrap">
							<table class="widefat fixed striped authica-saas-table authica-log-table">
								<thead>
									<tr>
										<th class="column-date" scope="col"><?php esc_html_e( 'Date', 'authica' ); ?></th>
										<th class="column-event" scope="col"><?php esc_html_e( 'Event', 'authica' ); ?></th>
										<th class="column-context" scope="col"><?php esc_html_e( 'Context', 'authica' ); ?></th>
										<th class="column-user" scope="col"><?php esc_html_e( 'User', 'authica' ); ?></th>
										<th class="column-ip" scope="col"><?php esc_html_e( 'IP', 'authica' ); ?></th>
										<th class="column-details" scope="col"><?php esc_html_e( 'Details', 'authica' ); ?></th>
										<th class="column-actions" scope="col"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
									</tr>
								</thead>
								<tbody>
								<?php foreach ( $demo_events as $row ) : ?>
									<tr>
										<td class="column-date" data-label="<?php esc_attr_e( 'Date', 'authica' ); ?>">
											<?php
											$created_gmt = (string) $row->created_at;
											$created_ts  = $created_gmt ? strtotime( $created_gmt . ' UTC' ) : 0;

											if ( $created_ts ) {
												$date_str = wp_date( get_option( 'date_format' ), $created_ts, wp_timezone() );
												$time_str = wp_date( get_option( 'time_format' ), $created_ts, wp_timezone() );

												echo esc_html( $date_str . "\n" . $time_str );
											} else {
												echo '—';
											}
											?>
										</td>

										<td class="column-event" data-label="<?php esc_attr_e( 'Event', 'authica' ); ?>">
											<code><?php echo esc_html( (string) $row->event_type ); ?></code>
										</td>

										<td class="column-context" data-label="<?php esc_attr_e( 'Context', 'authica' ); ?>">
											<?php echo esc_html( (string) $row->context ); ?>
										</td>

										<td class="column-user" data-label="<?php esc_attr_e( 'User', 'authica' ); ?>">
											<?php
											if ( ! empty( $row->user_id ) ) {
												echo esc_html( 'admin (#' . (int) $row->user_id . ')' );
											} else {
												echo '—';
											}
											?>
										</td>

										<td class="column-ip" data-label="<?php esc_attr_e( 'IP', 'authica' ); ?>">
											<?php echo ! empty( $row->ip ) ? esc_html( (string) $row->ip ) : '—'; ?>
										</td>

										<td class="column-details" data-label="<?php esc_attr_e( 'Details', 'authica' ); ?>">
											<?php echo ! empty( $row->message ) ? esc_html( (string) $row->message ) : '—'; ?>
										</td>

										<td class="column-actions" data-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>">
											<span class="authica-muted"><?php esc_html_e( 'Pro only', 'authica' ); ?></span>
										</td>
									</tr>
								<?php endforeach; ?>
								</tbody>
							</table>
						</div>

						<div class="authica-saas-logbar authica-saas-logpager-bottom">
							<div class="authica-saas-logbar__left"></div>
							<div class="authica-saas-logbar__right">
								<div class="authica-saas-logbar__limit">
									<span class="authica-saas-logbar__label"><?php esc_html_e( 'Show', 'authica' ); ?></span>
									<select disabled>
										<option selected="selected">50</option>
									</select>
								</div>

								<div class="authica-saas-logbar__pager">
									<span class="button button-table authica-saas-logbar__btn disabled" aria-disabled="true">
										<?php esc_html_e( 'Previous', 'authica' ); ?>
									</span>

									<span class="authica-saas-logbar__page">1/1</span>

									<span class="button button-table authica-saas-logbar__btn disabled" aria-disabled="true">
										<?php esc_html_e( 'Next', 'authica' ); ?>
									</span>
								</div>
							</div>
						</div>
					</div>

				<?php endif; ?>

				<!-- CTA at the end -->
                <p class="authica-cta authica-saas-demo-cta">
                    <a class="button button-primary button-hero"
                       href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
                        <?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
                    </a>
                </p>

			</div><!-- /.authica-saas-stack -->
		</div><!-- /.wrap -->
		<?php
	}
}
