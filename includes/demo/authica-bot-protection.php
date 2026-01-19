<?php
/**
 * Authica – Bot Protection (Free Placeholder)
 * Visual-only page for WordPress.org build.
 * - No settings registered
 * - No reads/writes or AJAX
 * - All controls disabled
 * - CTA remains clickable
 */
defined( 'ABSPATH' ) || exit;

// Register Bot Protection under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {

	add_submenu_page(
		'authica',
		__( 'Bot Protection', 'authica' ),
		__( 'Bot Protection', 'authica' ),
		'manage_options',
		'authica-captcha',
		'authica_captcha_page'
	);

}, 20 );

// Hide the submenu link in the left menu UI (do NOT remove_submenu_page).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-captcha"] { display:none !important; }
	</style>';
} );

function authica_captcha_page() {

	// Always build links for the CURRENT site (never hardcode authica.net).
	$page_base   = admin_url( 'admin.php?page=authica-captcha' );
	$pricing_url = admin_url( 'admin.php?page=authica-pricing' );
	$back_url    = admin_url( 'admin.php?page=authica-dashboard' );

	/* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- demo UI only */
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'settings';
	if ( ! in_array( $tab, array( 'settings', 'analytics' ), true ) ) {
		$tab = 'settings';
	}

	// Tabs remain functional via ?tab= on the current site.
	$settings_url  = add_query_arg( 'tab', 'settings', $page_base );
	$analytics_url = add_query_arg( 'tab', 'analytics', $page_base );
	?>
	<div class="wrap authica-saas-admin authica-admin-wrap <?php echo esc_attr( authica_is_pro_active() ? 'is-pro' : 'is-free' ); ?> authica-saas-page authica-saas-page--bot-protection authica-saas-page--demo">

		<!-- Header -->
		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">
					<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
						<?php esc_html_e( 'Bot Protection', 'authica' ); ?>
						<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
					</h1>

					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e( 'Cloudflare Turnstile helps protect your login, registration, and password reset forms from bots and automated abuse.', 'authica' ); ?>
						<br>
						<strong><?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?></strong>
					</p>
				</div>
			</div>

			<div class="authica-saas-header__actions">
				<a class="authica-saas-iconbtn authica-saas-iconbtn--back"
				   href="<?php echo esc_url( $back_url ); ?>"
				   aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
				   title="<?php echo esc_attr__( 'Back', 'authica' ); ?>">
					<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
				</a>
			</div>
		</div>

		<!-- Tabs -->
		<div class="authica-saas-tabs" role="tablist" aria-label="<?php echo esc_attr__( 'Bot Protection Tabs', 'authica' ); ?>">
			<a href="<?php echo esc_url( $settings_url ); ?>"
			   class="authica-saas-tab <?php echo ( 'settings' === $tab ) ? 'is-active' : ''; ?>"
			   role="tab"
			   aria-selected="<?php echo ( 'settings' === $tab ) ? 'true' : 'false'; ?>">
				<?php esc_html_e( 'Settings', 'authica' ); ?>
			</a>

			<a href="<?php echo esc_url( $analytics_url ); ?>"
			   class="authica-saas-tab <?php echo ( 'analytics' === $tab ) ? 'is-active' : ''; ?>"
			   role="tab"
			   aria-selected="<?php echo ( 'analytics' === $tab ) ? 'true' : 'false'; ?>">
				<?php esc_html_e( 'Analytics', 'authica' ); ?>
			</a>
		</div>

		<div class="authica-saas-stack">
			<?php if ( 'settings' === $tab ) : ?>

				<!-- Settings Panel -->
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Cloudflare Turnstile', 'authica' ); ?></h2>

					<p class="description authica-desc-wide" style="margin:0 0 12px 0;">
						<?php esc_html_e( 'Enter your Turnstile site key and secret, then select appearance.', 'authica' ); ?>
						<br>
						<?php esc_html_e( 'Learn more at', 'authica' ); ?>
						<a href="https://www.cloudflare.com/products/turnstile/" target="_blank" rel="noopener">Cloudflare Turnstile</a>.
					</p>

					<table class="form-table authica-saas-form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="authica_bot_protection_enabled"><?php esc_html_e( 'Enable Bot Protection', 'authica' ); ?></label>
								</th>
								<td>
									<label class="authica-saas-checkline">
										<input type="checkbox" id="authica_bot_protection_enabled" disabled aria-disabled="true">
										<span class="description"><?php esc_html_e( 'Require Turnstile verification for login, register, and lost password forms.', 'authica' ); ?></span>
									</label>
								</td>
							</tr>

							<tr>
								<th scope="row"><?php esc_html_e( 'Turnstile Mode', 'authica' ); ?></th>
								<td>
									<p class="description authica-desc-medium" style="margin:0;">
										<strong><?php esc_html_e( 'Important:', 'authica' ); ?></strong>
										<?php esc_html_e( ' In your Cloudflare Turnstile dashboard, set this site’s widget to ', 'authica' ); ?>
										<strong><?php esc_html_e( 'Non-interactive', 'authica' ); ?></strong>.
										<?php esc_html_e( ' Authica uses non-interactive mode for consistent UX.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_turnstile_site_key"><?php esc_html_e( 'Turnstile Site Key', 'authica' ); ?></label>
								</th>
								<td>
									<input type="text"
									       id="authica_turnstile_site_key"
									       class="regular-text authica-saas-input"
									       value="0x4AAAAAABxxxxxxxxxxxxxxxxxx"
									       disabled aria-disabled="true">
									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'Find your site key in your ', 'authica' ); ?>
										<a href="https://dash.cloudflare.com/" target="_blank" rel="noopener"><?php esc_html_e( 'Cloudflare dashboard', 'authica' ); ?></a>.
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row">
									<label for="authica_turnstile_secret_key"><?php esc_html_e( 'Turnstile Secret Key', 'authica' ); ?></label>
								</th>
								<td>
									<input type="password"
									       id="authica_turnstile_secret_key"
									       class="regular-text authica-saas-input"
									       value="••••••••••••••••••••••••••••••••"
									       disabled aria-disabled="true">
									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'Your secret key is used for server-side verification. Keep it safe!', 'authica' ); ?>
									</p>

									<p style="margin:10px 0 0 0;">
										<button type="button" class="button" disabled aria-disabled="true"><?php esc_html_e( 'Check keys', 'authica' ); ?></button>
										<span class="authica-check-result" style="margin-left:8px;color:#565656;"><?php esc_html_e( 'Demo only', 'authica' ); ?></span>
									</p>

									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'Press "Check keys" to render a non-interactive Turnstile widget and validate this Site Key + Secret Key pair.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_turnstile_theme"><?php esc_html_e( 'Theme', 'authica' ); ?></label></th>
								<td>
									<select id="authica_turnstile_theme" disabled aria-disabled="true">
										<option><?php esc_html_e( 'Light', 'authica' ); ?></option>
										<option><?php esc_html_e( 'Dark', 'authica' ); ?></option>
										<option><?php esc_html_e( 'Auto', 'authica' ); ?></option>
									</select>
									<p class="description" style="margin:6px 0 0 0;"><?php esc_html_e( 'Choose widget color to match your site’s appearance.', 'authica' ); ?></p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_turnstile_size"><?php esc_html_e( 'Captcha Size', 'authica' ); ?></label></th>
								<td>
									<div class="authica-saas-inline">
										<input type="range" id="authica_turnstile_size" min="70" max="120" step="1" value="100" disabled aria-disabled="true">
										<span class="authica-saas-unit">100%</span>
									</div>
									<p class="description" style="margin:6px 0 0 0;"><?php esc_html_e( 'Adjust widget scale (70%–120%).', 'authica' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

			<?php else : ?>

				<!-- Analytics Panel -->
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Turnstile Analytics', 'authica' ); ?></h2>

					<p class="description authica-desc-wide" style="margin:0 0 12px 0;">
						<?php esc_html_e( 'Enable real Turnstile analytics pulled from Cloudflare (GraphQL). This uses an Account API token created in your Cloudflare user profile — not the Global API Key.', 'authica' ); ?>
						<br>
						<a href="https://dash.cloudflare.com/profile/api-tokens" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Open Cloudflare Dashboard → My Profile → API Tokens', 'authica' ); ?>
						</a>
					</p>

					<table class="form-table authica-saas-form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row"><?php esc_html_e( 'Enable', 'authica' ); ?></th>
								<td>
									<label class="authica-saas-checkline">
										<input type="checkbox" disabled aria-disabled="true">
										<?php esc_html_e( 'Enable Turnstile Analytics', 'authica' ); ?>
									</label>
									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'When enabled, the Analytics card will appear on the Authica dashboard and fetch real data from Cloudflare.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_turnstile_analytics_api_token"><?php esc_html_e( 'Cloudflare API token', 'authica' ); ?></label></th>
								<td>
									<input type="password"
									       id="authica_turnstile_analytics_api_token"
									       class="regular-text authica-saas-input"
									       value=""
									       placeholder="<?php echo esc_attr__( 'Paste token to set/replace', 'authica' ); ?>"
									       disabled aria-disabled="true">
									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'Token permissions required: Account Analytics (Read). Optional: Zone Analytics (Read).', 'authica' ); ?>
										<strong style="margin-left:6px;"><?php esc_html_e( 'Demo only.', 'authica' ); ?></strong>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_turnstile_analytics_account_id"><?php esc_html_e( 'Cloudflare Account ID', 'authica' ); ?></label></th>
								<td>
									<input type="text"
									       id="authica_turnstile_analytics_account_id"
									       class="regular-text authica-saas-input"
									       value="xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
									       disabled aria-disabled="true">
									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'Find this in Cloudflare → Account Home → right sidebar (Account ID).', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_turnstile_analytics_range_days"><?php esc_html_e( 'Range (days)', 'authica' ); ?></label></th>
								<td>
									<input type="number"
									       id="authica_turnstile_analytics_range_days"
									       value="29"
									       min="1" max="29" step="1"
									       class="authica-saas-input authica-saas-input--num"
									       disabled aria-disabled="true">
									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'The maximum overall range is 29 days.', 'authica' ); ?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_turnstile_analytics_cache_minutes"><?php esc_html_e( 'Auto-refresh (minutes)', 'authica' ); ?></label></th>
								<td>
									<input type="number"
									       id="authica_turnstile_analytics_cache_minutes"
									       value="30"
									       min="1" max="1440" step="1"
									       class="authica-saas-input authica-saas-input--num"
									       disabled aria-disabled="true">
									<p class="description" style="margin:6px 0 0 0;">
										<?php esc_html_e( 'Cache analytics for this many minutes to avoid reloading data on every page visit.', 'authica' ); ?>
									</p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

			<?php endif; ?>

			<!-- CTA (clickable) -->
			<p class="authica-saas-demo-cta authica-cta">
				<a class="button button-primary button-hero"
				   href="<?php echo esc_url( $pricing_url ); ?>"
				   target="_blank" rel="noopener">
					<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
				</a>
			</p>

		</div>
	</div>
	<?php
}
