<?php
/**
 * Authica – Logging & Alerts (Free Placeholder)
 *
 * Visual-only page for WordPress.org build.
 * - No DB table creation
 * - No log writes
 * - No alerts
 * - No admin-post handlers
 * - All inputs disabled
 * - Upgrade CTA only
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin menu: Logging & Alerts (Pro)
 */
add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Logging & Alerts', 'authica' ),
			__( 'Logging & Alerts', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			'authica-logging',
			'authica_logging_demo_page'
		);
	}
);

/**
 * Demo renderer – all controls disabled, static sample rows.
 */
if ( ! function_exists( 'authica_logging_demo_page' ) ) {
	function authica_logging_demo_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
		}

		// Fake limits + sample events for preview.
		$allowed_limits = array( 50, 100, 250, 500 );
		$limit          = 50;

		$demo_events = array(
			array(
				'created_at' => '2025-12-04 16:52:49',
				'event_type' => 'ip_block',
				'context'    => 'login',
				'user_label' => '—',
				'ip'         => '37.19.213.153',
				'message'    => __( 'IP 37.19.213.153 was blocked in context "login" (reason: default).', 'authica' ),
			),
			array(
				'created_at' => '2025-12-03 10:15:12',
				'event_type' => 'login_failed',
				'context'    => 'login',
				'user_label' => '—',
				'ip'         => '198.51.100.42',
				'message'    => __( 'Failed login attempt for username "demo_user".', 'authica' ),
			),
		);

		$admin_email = (string) get_option( 'admin_email' );
		?>
		<div class="wrap authica-admin-wrap is-free">
			<h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
				<?php esc_html_e( 'Logging & Alerts', 'authica' ); ?>
				<span class="dashicons dashicons-lock" aria-hidden="true"></span>
			</h1>

			<!-- Intro card -->
			<div class="authica-card authica-card--decor">
				<p class="description authica-desc-wide">
					<?php esc_html_e(
						'Authica can record important security events (IP blocks, login attempts, verification flows) and send alerts when suspicious activity is detected.',
						'authica'
					); ?>
					<br />
					<strong>
						<?php esc_html_e(
							'This is a Pro feature. The UI below is a preview and disabled in the Free version.',
							'authica'
						); ?>
					</strong>
				</p>
			</div>

			<!-- Settings form (visual only, disabled) -->
			<form class="authica-settings-form authica-card--locked" action="#" method="post" onsubmit="return false;">

				<!-- Logging Settings card -->
				<div class="authica-card authica-card--decor authica-card--locked">
					<h2><?php esc_html_e( 'Logging Settings', 'authica' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_logging_enabled_demo">
									<?php esc_html_e( 'Enable Logging', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox" id="authica_logging_enabled_demo" checked disabled />
									<?php esc_html_e( 'Record security-related events in the Authica log table.', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row"><?php esc_html_e( 'Events to Log', 'authica' ); ?></th>
							<td>
								<fieldset>
									<label>
										<input type="checkbox" checked disabled />
										<?php esc_html_e( 'IP Restriction blocks', 'authica' ); ?>
									</label>
									<br />
									<label>
										<input type="checkbox" checked disabled />
										<?php esc_html_e( 'Failed login attempts', 'authica' ); ?>
									</label>
									<br />
									<label>
										<input type="checkbox" disabled />
										<?php esc_html_e( 'Successful logins', 'authica' ); ?>
									</label>
								</fieldset>
								<p class="description">
									<?php esc_html_e( 'You can keep successful login logging disabled on busy sites to reduce noise.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_logging_retention_days_demo">
									<?php esc_html_e( 'Retention (days)', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="number" min="1" max="365" id="authica_logging_retention_days_demo"
									   value="30" style="width:80px;" disabled />
								<p class="description">
									<?php esc_html_e( 'Older events are automatically removed based on this retention period.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_logging_max_rows_demo">
									<?php esc_html_e( 'Max log entries', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="number" min="100" max="50000" id="authica_logging_max_rows_demo"
									   value="5000" style="width:100px;" disabled />
								<p class="description">
									<?php esc_html_e( 'Authica will keep the most recent events and delete older ones when this limit is reached.', 'authica' ); ?>
								</p>
							</td>
						</tr>
					</table>
				</div>

				<!-- Alerts card -->
				<div class="authica-card authica-card--decor authica-card--locked">
					<h2><?php esc_html_e( 'Alerts', 'authica' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_alerts_enabled_demo">
									<?php esc_html_e( 'Enable Email Alerts', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox" id="authica_alerts_enabled_demo" disabled />
									<?php esc_html_e( 'Send email alerts when suspicious activity is detected.', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_alerts_email_demo">
									<?php esc_html_e( 'Alert Email Address', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="email" id="authica_alerts_email_demo"
									   value="<?php echo esc_attr( $admin_email ); ?>"
									   class="regular-text" disabled />
								<p class="description">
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
								<label for="authica_alerts_ip_block_threshold_demo">
									<?php esc_html_e( 'IP Block Alert Threshold', 'authica' ); ?>
								</label>
							</th>
							<td>
								<input type="number" min="3" max="1000" id="authica_alerts_ip_block_threshold_demo"
									   value="10" style="width:80px;" disabled />
								<p class="description">
									<?php esc_html_e( 'Send an alert if one IP is blocked this many times within 10 minutes. Alerts per IP are rate-limited to avoid spam.', 'authica' ); ?>
								</p>
							</td>
						</tr>
					</table>
				</div>

				<!-- No submit button in demo -->
			</form>

			<!-- Activity Log (demo) -->
			<div class="authica-card authica-card--decor authica-card--locked">
				<h2>
					<?php
					printf(
						/* translators: %d: number of events. */
						esc_html__( 'Recent Activity (last %d events)', 'authica' ),
						(int) $limit
					);
					?>
				</h2>

				<p class="description" style="margin-top:-4px;">
					<?php esc_html_e( 'Preview only. In Pro, this table shows recent security events stored in the Authica log.', 'authica' ); ?>
				</p>

                <div class="authica-log-controls">

                    <!-- Limit dropdown + Apply (demo, disabled) -->
                    <form method="get"
                          action="#"
                          class="authica-log-controls__limit"
                          onsubmit="return false;">
                        <span class="authica-log-label">
                            <?php esc_html_e( 'Show', 'authica' ); ?>
                        </span>

                        <select id="authica_log_limit_demo" name="authica_log_limit_demo" disabled>
                            <?php foreach ( $allowed_limits as $l ) : ?>
                                <option value="<?php echo esc_attr( $l ); ?>" <?php selected( $limit, $l ); ?>>
                                    <?php echo esc_html( $l ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <span class="authica-log-label authica-log-label--events">
                            <?php esc_html_e( 'events', 'authica' ); ?>
                        </span>

                        <button class="button button-table authica-log-btn" type="button" disabled>
                            <?php esc_html_e( 'Apply', 'authica' ); ?>
                        </button>
                    </form>

                    <div class="authica-log-controls__pager">
                        <span class="authica-log-pager__meta">
                            <?php
                            $from = ( $page - 1 ) * $limit + 1;
                            $to   = min( $total, $page * $limit );

                            if ( $total < 1 ) {
                                $from = 0;
                                $to   = 0;
                            }

                            $label = sprintf(
                                /* translators: 1: first item number, 2: last item number, 3: total items. */
                                __( 'Showing %1$s–%2$s of %3$s', 'authica' ),
                                number_format_i18n( $from ),
                                number_format_i18n( $to ),
                                number_format_i18n( $total )
                            );

                            echo esc_html( $label );
                            ?>
                        </span>
                        <div class="authica-log-pager__buttons">
                            <span class="button button-table authica-log-btn disabled" aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></span>
                            <span class="button button-table authica-log-btn disabled" aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></span>
                        </div>
                    </div>



                    <!-- Clear log button (demo, disabled) -->
                    <form method="post"
                          action="#"
                          class="authica-log-controls__clear"
                          onsubmit="return false;">
                        <button type="button"
                                class="button button-table authica-log-btn authica-log-btn--clear"
                                disabled>
                            <?php esc_html_e( 'Clear Log', 'authica' ); ?>
                        </button>
                    </form>
                </div>

                <div class="authica-log-table-wrap">
                    <table class="widefat fixed striped authica-log-table">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Date (UTC)', 'authica' ); ?></th>
                                <th><?php esc_html_e( 'Event', 'authica' ); ?></th>
                                <th><?php esc_html_e( 'Context', 'authica' ); ?></th>
                                <th><?php esc_html_e( 'User', 'authica' ); ?></th>
                                <th><?php esc_html_e( 'IP', 'authica' ); ?></th>
                                <th><?php esc_html_e( 'Details', 'authica' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ( $demo_events as $row ) : ?>
                            <tr>
                                <td data-label="<?php esc_attr_e( 'Date (UTC)', 'authica' ); ?>">
                                    <?php echo esc_html( $row['created_at'] ); ?>
                                </td>
                                <td data-label="<?php esc_attr_e( 'Event', 'authica' ); ?>">
                                    <code><?php echo esc_html( $row['event_type'] ); ?></code>
                                </td>
                                <td data-label="<?php esc_attr_e( 'Context', 'authica' ); ?>">
                                    <?php echo esc_html( $row['context'] ); ?>
                                </td>
                                <td data-label="<?php esc_attr_e( 'User', 'authica' ); ?>">
                                    <?php echo esc_html( $row['user_label'] ); ?>
                                </td>
                                <td data-label="<?php esc_attr_e( 'IP', 'authica' ); ?>">
                                    <?php echo esc_html( $row['ip'] ); ?>
                                </td>
                                <td data-label="<?php esc_attr_e( 'Details', 'authica' ); ?>">
                                    <?php echo esc_html( $row['message'] ); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
		</div>
          
			<p class="authica-cta" style="margin-top:16px;">
				<a class="button button-primary button-hero"
				   href="<?php echo esc_url( 'https://authica.net' ); ?>"
				   target="_blank" rel="noopener">
					<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
				</a>
			</p>

		<?php
	}
}
