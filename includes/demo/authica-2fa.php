<?php
/**
 * Authica – 2FA (TOTP) – Demo/Preview (Free).
 *
 * IMPORTANT:
 * - Keep same submenu slug/naming as Pro ("authica-2fa", function authica_2fa_page).
 * - Disable all functionality (no saving, no reset, no profile hooks, no authenticate filter).
 * - UI is visible as a locked preview, with CTA to pricing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Admin menu: 2FA (TOTP) settings page (Demo)
 * ---------------------------------------------------------------------- */

// Register 2FA (TOTP) under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {

	add_submenu_page(
		'authica',
		__( '2FA (TOTP)', 'authica' ),
		__( '2FA (TOTP)', 'authica' ),
		'manage_options',
		'authica-2fa',
		'authica_2fa_page'
	);

}, 20 );

// Hide the submenu link in the left menu UI (do NOT remove_submenu_page).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-2fa"] { display:none !important; }
	</style>';
} );

/**
 * Render the 2FA (TOTP) settings page (Demo).
 *
 * @return void
 */
function authica_2fa_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage these settings.', 'authica' ) );
	}

	// Demo defaults (read-only preview).
	$enabled          = false;
	$enforcement      = 'optional';
	$scope            = 'admins';
	$grace_days       = 7;
	$remember_enabled = true;
	$remember_days    = 30;

	?>
	<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--2fa authica-saas-page--demo">

		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">
					<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
						<?php esc_html_e( 'Two-factor authentication', 'authica' ); ?>
						<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
					</h1>

					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e( 'Add a second step to WordPress logins using time-based one-time passwords (TOTP). Users confirm sign-in with a 6-digit code from an authenticator app, making stolen passwords significantly less useful for attackers.', 'authica' ); ?>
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

		<div class="authica-saas-stack">

			<!-- Global Settings (Demo / disabled) -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-demo-block">
				<h2 class="authica-saas-h2"><?php esc_html_e( 'Global Settings', 'authica' ); ?></h2>

				<p class="authica-saas-help">
					<?php esc_html_e( 'These controls determine whether 2FA is active, who is prompted or required to enroll, and whether trusted devices can bypass repeated prompts for a limited time. Compatible with standard TOTP apps including 1Password, Google Authenticator, Authy, Microsoft Authenticator, and most TOTP-compatible authenticators.', 'authica' ); ?>
				</p>

				<form method="post" action="" class="authica-saas-demo-form" aria-disabled="true">
					<table class="form-table authica-saas-form-table" role="presentation">

						<tr>
							<th scope="row">
								<label for="authica_2fa_enabled">
									<?php esc_html_e( 'Enable 2FA (TOTP)', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										id="authica_2fa_enabled"
										name="authica_2fa_enabled"
										value="1"
										<?php checked( $enabled, true ); ?>
										disabled="disabled"
									/>
									<?php esc_html_e( 'Require a 6-digit TOTP code after the username and password step.', 'authica' ); ?>
								</label>
								<p class="authica-saas-help">
									<?php esc_html_e( 'When disabled, users will not be prompted for a code. Existing enrollments remain stored but are ignored until re-enabled.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_2fa_enforcement">
									<?php esc_html_e( 'Enforcement mode', 'authica' ); ?>
								</label>
							</th>
							<td>
								<select id="authica_2fa_enforcement" name="authica_2fa_enforcement" disabled="disabled">
									<option value="optional" <?php selected( $enforcement, 'optional' ); ?>>
										<?php esc_html_e( 'Optional – let users opt in to 2FA', 'authica' ); ?>
									</option>
									<option value="required" <?php selected( $enforcement, 'required' ); ?>>
										<?php esc_html_e( 'Required – block login until 2FA is configured', 'authica' ); ?>
									</option>
								</select>
								<p class="authica-saas-help">
									<?php esc_html_e( 'Optional mode allows users to enable 2FA from their profile. Required mode enforces enrollment for the selected scope after the grace period.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_2fa_scope">
									<?php esc_html_e( 'Who is affected?', 'authica' ); ?>
								</label>
							</th>
							<td>
								<select id="authica_2fa_scope" name="authica_2fa_scope" disabled="disabled">
									<option value="admins" <?php selected( $scope, 'admins' ); ?>>
										<?php esc_html_e( 'Administrators only', 'authica' ); ?>
									</option>
									<option value="editor_plus" <?php selected( $scope, 'editor_plus' ); ?>>
										<?php esc_html_e( 'Editors and higher (Editor, Author, Administrator, etc.)', 'authica' ); ?>
									</option>
									<option value="all" <?php selected( $scope, 'all' ); ?>>
										<?php esc_html_e( 'All users who can log in', 'authica' ); ?>
									</option>
								</select>
								<p class="authica-saas-help">
									<?php esc_html_e( 'This scope is used when enforcement mode is set to “Required”. In optional mode, it also determines which users will see enrollment prompts.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_2fa_grace_days">
									<?php esc_html_e( 'Grace period (days)', 'authica' ); ?>
								</label>
							</th>
							<td>
								<div class="authica-saas-inline">
									<input type="number"
										min="0"
										max="30"
										id="authica_2fa_grace_days"
										name="authica_2fa_grace_days"
										value="<?php echo esc_attr( $grace_days ); ?>"
										class="authica-saas-input authica-saas-input--num"
										disabled="disabled"
									/>
									<span class="authica-saas-unit"><?php esc_html_e( 'days', 'authica' ); ?></span>
								</div>
								<p class="authica-saas-help">
									<?php esc_html_e( 'When 2FA is required, users in scope may log in without 2FA during this grace period. After it expires, they must enroll to continue.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_2fa_remember_enabled">
									<?php esc_html_e( 'Remember trusted devices', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										id="authica_2fa_remember_enabled"
										name="authica_2fa_remember_enabled"
										value="1"
										<?php checked( $remember_enabled, true ); ?>
										disabled="disabled"
									/>
									<?php esc_html_e( 'Allow users to mark a device as trusted so 2FA is not required on every login.', 'authica' ); ?>
								</label>
								<p class="authica-saas-help">
									<?php esc_html_e( 'Trusted devices are stored using a secure cookie and expire automatically.', 'authica' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="authica_2fa_remember_days">
									<?php esc_html_e( 'Trusted device duration (days)', 'authica' ); ?>
								</label>
							</th>
							<td>
								<div class="authica-saas-inline">
									<input type="number"
										min="0"
										max="365"
										id="authica_2fa_remember_days"
										name="authica_2fa_remember_days"
										value="<?php echo esc_attr( $remember_days ); ?>"
										class="authica-saas-input authica-saas-input--num"
										disabled="disabled"
									/>
									<span class="authica-saas-unit"><?php esc_html_e( 'days', 'authica' ); ?></span>
								</div>
								<p class="authica-saas-help">
									<?php esc_html_e( 'Set to 0 to always require 2FA, even when the user checks “Remember this device” during login.', 'authica' ); ?>
								</p>
							</td>
						</tr>

					</table>

					<!-- Save button intentionally removed in demo -->
				</form>
			</div>

			<!-- Enrolled Users & Maintenance (Demo / disabled) -->
			<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-saas-demo-block">
				<h2 class="authica-saas-h2"><?php esc_html_e( 'Enrolled Users & Maintenance', 'authica' ); ?></h2>

				<p class="authica-saas-help">
					<?php esc_html_e( 'Estimated users currently enrolled in TOTP 2FA: —', 'authica' ); ?>
				</p>

				<p class="authica-saas-help">
					<?php esc_html_e( 'Resetting enrollments removes stored secrets and trusted devices for all users. Everyone will need to set up 2FA again.', 'authica' ); ?>
				</p>

				<form method="post" action="" class="authica-saas-demo-form" aria-disabled="true">
					<p class="submit">
						<button type="button" class="button" disabled="disabled">
							<?php esc_html_e( 'Reset all 2FA enrollments', 'authica' ); ?>
						</button>
					</p>
				</form>
			</div>

			<!-- CTA (clickable) -->
			<p class="authica-cta authica-saas-demo-cta">
				<a class="button button-primary button-hero"
					href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
					<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
				</a>
			</p>

		</div><!-- /.authica-saas-stack -->
	</div><!-- /.wrap -->

	<style>
		/* Light-touch demo disabling (keeps your SaaS UI look consistent) */
		.authica-saas-page--demo .authica-saas-demo-block{
			position: relative;
		}
		.authica-saas-page--demo .authica-saas-demo-form{
			opacity: 0.85;
		}
		.authica-saas-page--demo .authica-saas-demo-form :is(input, select, textarea, button){
			pointer-events: none;
		}
		.authica-saas-page--demo .authica-saas-demo-cta{
			margin-top: 18px;
		}
	</style>
	<?php
}
