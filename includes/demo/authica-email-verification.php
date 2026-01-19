<?php
/**
 * Authica – Email Verification (Free Placeholder)
 * Visual-only page for WordPress.org build.
 * - No settings registered
 * - No hooks beyond admin_menu
 * - No reads/writes or AJAX
 * - All controls disabled
 * - Upgrade buttons link to https://authica.net and remain clickable
 */
defined( 'ABSPATH' ) || exit;

// Register Email Verification under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {
	add_submenu_page(
		'authica', // parent slug (your main Authica menu)
		__( 'Email Verification', 'authica' ),
		__( 'Email Verification', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
		'manage_options',
		'authica-email_verification',
		'authica_email_verification_placeholder_render'
	);
}, 20);

// Hide the submenu link in the left menu UI (do NOT use remove_submenu_page — it breaks access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-email_verification"] { display:none !important; }
	</style>';
} );

// Render visual-only, disabled UI (SaaS layout)
function authica_email_verification_placeholder_render() { ?>

	<div class="wrap authica-saas-admin authica-admin-wrap is-free authica-saas-page authica-saas-page--email-verification authica-saas-page--demo">

		<!-- Header -->
		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">

                    <h1 class="authica-saas-pagehead__title authica-saas-title--lock">
                        <?php esc_html_e( 'Email Verification', 'authica' ); ?>
                        <span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
                    </h1>

					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e(
							'Email Verification helps protect your site by requiring users to confirm their email address before they can log in. When enabled, new users receive a unique verification link via email after registering. Their account will remain inactive until they verify their address. This prevents fake registrations, increases security, and ensures you always have a working email on file.',
							'authica'
						); ?>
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
                <a class="authica-saas-iconbtn authica-saas-iconbtn--back"
                   href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
                   aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
                   title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
                    <span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
                </a>
			</div>
		</div>

		<div class="authica-saas-stack">

			<!-- Card: General Settings (disabled preview) -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">

				<table class="form-table authica-saas-form-table" role="presentation">
					<tbody>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_enabled"><?php esc_html_e( 'Enable Email Verification', 'authica' ); ?></label>
							</th>
							<td>
								<label class="authica-saas-checkline">
									<input type="checkbox" id="authica_email_verification_enabled" disabled aria-disabled="true" />
									<?php esc_html_e( 'Activate email verification for new registrations', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_subject"><?php esc_html_e( 'Verification Email Subject', 'authica' ); ?></label>
							</th>
							<td>
								<input type="text"
									   class="regular-text authica-saas-input"
									   id="authica_email_verification_subject"
									   placeholder="<?php echo esc_attr__( 'Verify your email address', 'authica' ); ?>"
									   disabled aria-disabled="true" />
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_message"><?php esc_html_e( 'Verification Email Message', 'authica' ); ?></label>
							</th>
							<td>
								<textarea id="authica_email_verification_message"
										  rows="6"
										  class="large-text authica-saas-textarea"
										  disabled aria-disabled="true"
										  placeholder="<?php echo esc_attr__( 'Hi {user_login}, please click the link below to verify your email: {verification_link}', 'authica' ); ?>"></textarea>
								<p class="description authica-saas-help">
									<?php esc_html_e( 'Available tags: {site_name}, {user_login}, {verification_link}', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_expiry"><?php esc_html_e( 'Verification Link Expiry', 'authica' ); ?></label>
							</th>
							<td class="authica-saas-inline">
								<input type="number"
									   min="1" max="168"
									   id="authica_email_verification_expiry"
									   value="24"
									   class="authica-saas-input authica-saas-input--num"
									   disabled aria-disabled="true" />
								<span class="authica-saas-unit"><?php esc_html_e( 'hours', 'authica' ); ?></span>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_resend_enabled"><?php esc_html_e( 'Allow Resend Verification Email', 'authica' ); ?></label>
							</th>
							<td>
								<label class="authica-saas-checkline">
									<input type="checkbox" id="authica_email_verification_resend_enabled" checked disabled aria-disabled="true" />
									<?php esc_html_e( 'Users can request a new verification email', 'authica' ); ?>
								</label>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_email_verification_resend_cooldown"><?php esc_html_e( 'Resend Cooldown', 'authica' ); ?></label>
							</th>
							<td class="authica-saas-inline">
								<input type="number"
									   min="1" max="1440"
									   id="authica_email_verification_resend_cooldown"
									   value="10"
									   class="authica-saas-input authica-saas-input--num"
									   disabled aria-disabled="true" />
								<span class="authica-saas-unit"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
							</td>
						</tr>

					</tbody>
				</table>

			</div>

			<!-- Card: Unverified users table (DEMO - locked) -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">

				<h2 class="authica-saas-h2"><?php esc_html_e( 'Unverified Users', 'authica' ); ?></h2>

				<?php
				// DEMO sample rows (locked).
				$demo_unverified_users = array(
					array(
						'ID'              => 101,
						'user_login'      => 'john',
						'user_email'      => 'john@smith.net',
						'user_registered' => '2025-12-14 18:26:00',
					),
					array(
						'ID'              => 102,
						'user_login'      => 'maria',
						'user_email'      => 'maria@example.com',
						'user_registered' => '2025-12-12 09:14:00',
					),
					array(
						'ID'              => 103,
						'user_login'      => 'agency-admin',
						'user_email'      => 'agency@example.com',
						'user_registered' => '2025-12-10 21:40:00',
					),
				);
				?>

				<div class="authica-unverified-table-wrap authica-saas-tablewrap" style="max-width:none;">
					<table class="widefat fixed striped authica-saas-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Username', 'authica' ); ?></th>
								<th><?php esc_html_e( 'Email', 'authica' ); ?></th>
								<th><?php esc_html_e( 'Registered', 'authica' ); ?></th>
								<th class="authica-saas-col-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th>
							</tr>
						</thead>

						<tbody>
							<?php foreach ( $demo_unverified_users as $user ) : ?>
								<?php $registered = date_i18n( 'Y-m-d H:i', strtotime( (string) $user['user_registered'] ) ); ?>
								<tr>
									<td><?php echo esc_html( (string) $user['user_login'] ); ?></td>
									<td><?php echo esc_html( (string) $user['user_email'] ); ?></td>
									<td><?php echo esc_html( $registered ); ?></td>
									<td class="authica-saas-actions-cell">
										<button class="button button-secondary" type="button" disabled aria-disabled="true">
											<?php esc_html_e( 'Resend Email', 'authica' ); ?>
										</button>

										<button class="button authica-danger-button" type="button" disabled aria-disabled="true">
											<?php esc_html_e( 'Delete User', 'authica' ); ?>
										</button>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>

					</table>
				</div>

			</div>

		</div>

		<!-- CTA (clickable) -->
        <p class="authica-cta authica-saas-demo-cta">
            <a class="button button-primary button-hero"
               href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
                <?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
            </a>
        </p>

	</div>

<?php }
