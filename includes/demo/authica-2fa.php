<?php
/**
 * Authica – 2FA (TOTP) (Free Placeholder)
 * Visual-only page for WordPress.org / Free build.
 *
 * - No settings registered
 * - No hooks beyond admin_menu
 * - No reads/writes to options or users
 * - All controls disabled
 * - Upgrade buttons link to https://authica.net and remain clickable
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica', // parent slug (main Authica menu).
			__( '2FA (TOTP)', 'authica' ),
			__( '2FA (TOTP)', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			'authica-2fa',
			'authica_2fa_placeholder_render'
		);
	}
);

/**
 * Render visual-only, disabled UI for 2FA.
 *
 * @return void
 */
function authica_2fa_placeholder_render() {
	?>
	<div class="wrap authica-admin-wrap is-free">

		<h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
			<?php esc_html_e( 'Two-factor authentication (TOTP)', 'authica' ); ?>
			<span class="dashicons dashicons-lock" aria-hidden="true"></span>
		</h1>

		<!-- Card: Overview -->
		<div class="authica-card authica-card--decor">
			<p class="description authica-desc-wide">
				<strong><?php esc_html_e( 'Protect logins with TOTP two-factor authentication.', 'authica' ); ?></strong>
				<?php
				esc_html_e(
					'2FA (TOTP) adds a second step to the login process using a 6-digit code from an authenticator app.',
					'authica'
				);
				?>
				<?php
				esc_html_e(
					' Authica works with popular apps like 1Password, Bitwarden, Google Authenticator, Authy, and most TOTP-compatible authenticators.',
					'authica'
				);
				?>
			</p>

			<p class="description authica-desc-wide">
				<?php
				esc_html_e(
					'Use the settings below (available in the Pro version) to decide who must use 2FA, how quickly it becomes mandatory, and whether trusted devices can be remembered.',
					'authica'
				);
				?>
			</p>

			<p class="description authica-desc-wide">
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

		<!-- Card: Global Settings (disabled preview) -->
		<div class="authica-card authica-card--decor authica-card--locked">
			<h2 style="display:flex;align-items:center;gap:.3em;">
				<?php esc_html_e( 'Global Settings', 'authica' ); ?>
			</h2>

			<table class="form-table" role="presentation">
				<tbody>

				<!-- Enable 2FA -->
				<tr>
					<th scope="row">
						<label for="authica_2fa_enabled_demo">
							<?php esc_html_e( 'Enable 2FA (TOTP)', 'authica' ); ?>
						</label>
					</th>
					<td>
						<label>
							<input type="checkbox" id="authica_2fa_enabled_demo" disabled />
							<?php
							esc_html_e(
								'Require a 6-digit TOTP code after the username and password step.',
								'authica'
							);
							?>
						</label>
						<p class="description">
							<?php
							esc_html_e(
								'When disabled, no user will be asked for a TOTP code and any existing enrollments will be ignored (but not deleted).',
								'authica'
							);
							?>
						</p>
					</td>
				</tr>

				<!-- Enforcement mode -->
				<tr>
					<th scope="row">
						<label for="authica_2fa_enforcement_demo">
							<?php esc_html_e( 'Enforcement mode', 'authica' ); ?>
						</label>
					</th>
					<td>
						<select id="authica_2fa_enforcement_demo" disabled>
							<option selected="selected">
								<?php esc_html_e( 'Optional – let users opt in to 2FA', 'authica' ); ?>
							</option>
							<option>
								<?php esc_html_e( 'Required – block login until 2FA is configured', 'authica' ); ?>
							</option>
						</select>
						<p class="description">
							<?php
							esc_html_e(
								'In optional mode, users can choose to enable 2FA from their profile or a dedicated 2FA page. In required mode, users in the selected scope must enable 2FA within the grace period.',
								'authica'
							);
							?>
						</p>
					</td>
				</tr>

				<!-- Scope -->
				<tr>
					<th scope="row">
						<label for="authica_2fa_scope_demo">
							<?php esc_html_e( 'Who is affected?', 'authica' ); ?>
						</label>
					</th>
					<td>
						<select id="authica_2fa_scope_demo" disabled>
							<option selected="selected">
								<?php esc_html_e( 'Administrators only', 'authica' ); ?>
							</option>
							<option>
								<?php esc_html_e( 'Editors and higher (Editor, Author, Administrator, etc.)', 'authica' ); ?>
							</option>
							<option>
								<?php esc_html_e( 'All users who can log in', 'authica' ); ?>
							</option>
						</select>
						<p class="description">
							<?php
							esc_html_e(
								'This scope is used when enforcement mode is set to “Required”. In optional mode, it determines which users will see prompts to enable 2FA.',
								'authica'
							);
							?>
						</p>
					</td>
				</tr>

				<!-- Grace period -->
				<tr>
					<th scope="row">
						<label for="authica_2fa_grace_days_demo">
							<?php esc_html_e( 'Grace period (days)', 'authica' ); ?>
						</label>
					</th>
					<td>
						<input
							type="number"
							min="0"
							max="30"
							id="authica_2fa_grace_days_demo"
							value="7"
							style="width:80px;"
							disabled
						/>
						<p class="description">
							<?php
							esc_html_e(
								'When 2FA is required, users in the selected scope can log in without 2FA during this grace period. After it expires, they must complete 2FA to continue.',
								'authica'
							);
							?>
						</p>
					</td>
				</tr>

				<!-- Remember trusted devices -->
				<tr>
					<th scope="row">
						<label for="authica_2fa_remember_enabled_demo">
							<?php esc_html_e( 'Remember trusted devices', 'authica' ); ?>
						</label>
					</th>
					<td>
						<label>
							<input type="checkbox" id="authica_2fa_remember_enabled_demo" checked="checked" disabled />
							<?php
							esc_html_e(
								'Allow users to mark a device as trusted so 2FA is not required on every login.',
								'authica'
							);
							?>
						</label>
						<p class="description">
							<?php
							esc_html_e(
								'Trusted devices are tracked using a secure cookie. If this option is disabled, users will be asked for a code on every login.',
								'authica'
							);
							?>
						</p>
					</td>
				</tr>

				<!-- Trusted device duration -->
				<tr>
					<th scope="row">
						<label for="authica_2fa_remember_days_demo">
							<?php esc_html_e( 'Trusted device duration (days)', 'authica' ); ?>
						</label>
					</th>
					<td>
						<input
							type="number"
							min="0"
							max="365"
							id="authica_2fa_remember_days_demo"
							value="30"
							style="width:80px;"
							disabled
						/>
						<p class="description">
							<?php
							esc_html_e(
								'How long a trusted device stays trusted. Set to 0 to always require 2FA even when “Remember Me” is checked.',
								'authica'
							);
							?>
						</p>
					</td>
				</tr>

				</tbody>
			</table>
		</div>

		<!-- Card: Enrollment & Maintenance (disabled preview) -->
		<div class="authica-card authica-card--decor authica-card--locked">
			<h2 style="display:flex;align-items:center;gap:.3em;">
				<?php esc_html_e( 'Enrolled Users & Maintenance', 'authica' ); ?>
			</h2>

			<p class="description authica-desc-wide" style="margin-top:-4px;">
				<?php
				esc_html_e(
					'In the Pro version, Authica tracks which users have 2FA enabled and lets you reset secrets if a device is lost or compromised.',
					'authica'
				);
				?>
			</p>

			<table class="form-table" role="presentation">
				<tbody>
				<tr>
					<th scope="row">
						<?php esc_html_e( 'Example stats', 'authica' ); ?>
					</th>
					<td>
						<ul class="ul-disc">
							<li>
								<?php
								esc_html_e(
									'Users with 2FA enabled: 7 (example)',
									'authica'
								);
								?>
							</li>
							<li>
								<?php
								esc_html_e(
									'Users in scope without 2FA yet: 3 (example)',
									'authica'
								);
								?>
							</li>
							<li>
								<?php
								esc_html_e(
									'Trusted devices (remembered logins) are stored per user and can be cleared if needed.',
									'authica'
								);
								?>
							</li>
						</ul>
					</td>
				</tr>

				<tr>
					<th scope="row">
						<?php esc_html_e( 'Reset enrollments', 'authica' ); ?>
					</th>
					<td>
						<p class="description">
							<?php
							esc_html_e(
								'In Pro, you can reset all TOTP secrets, backup codes, and trusted devices with a single action if a secret key is ever compromised.',
								'authica'
							);
							?>
						</p>
						<p>
							<button type="button" class="button button-secondary" disabled>
								<?php esc_html_e( 'Reset all 2FA enrollments', 'authica' ); ?>
							</button>
						</p>
					</td>
				</tr>
				</tbody>
			</table>
		</div>

		<!-- Card: User Experience (read-only explanation) -->
		<div class="authica-card authica-card--decor">
			<h2><?php esc_html_e( 'How it works (Pro)', 'authica' ); ?></h2>
			<ol class="authica-step-list">
				<li>
					<?php
					esc_html_e(
						'Users visit their profile (or an Authica-branded 2FA page) and scan a QR code with their authenticator app.',
						'authica'
					);
					?>
				</li>
				<li>
					<?php
					esc_html_e(
						'They confirm setup by entering a valid 6-digit code before saving.',
						'authica'
					);
					?>
				</li>
				<li>
					<?php
					esc_html_e(
						'On the login form, Authica asks for the username, password, and a 6-digit code.',
						'authica'
					);
					?>
				</li>
				<li>
					<?php
					esc_html_e(
						'If “Remember trusted devices” is enabled, checking “Remember Me” marks the browser as trusted for a configurable number of days.',
						'authica'
					);
					?>
				</li>
				<li>
					<?php
					esc_html_e(
						'Admins can require 2FA for specific roles and enforce a grace period so users have time to enroll.',
						'authica'
					);
					?>
				</li>
			</ol>
		</div>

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
