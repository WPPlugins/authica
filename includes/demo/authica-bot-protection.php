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

/**
 * Fallback (keeps this file drop-in safe).
 */
if ( ! function_exists( 'authica_is_pro_active' ) ) {
	function authica_is_pro_active(): bool {
		return defined( 'AUTHICA_PRO_ACTIVE' ) && AUTHICA_PRO_ACTIVE;
	}
}

/**
 * Register Bot Protection under Authica (keeps it accessible by direct URL).
 */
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

/**
 * Hide the submenu link in the left menu UI (do NOT remove_submenu_page).
 */
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-captcha"] { display:none !important; }
	</style>';
} );

function authica_captcha_page() {

	$page_base   = admin_url( 'admin.php?page=authica-captcha' );
	$pricing_url = admin_url( 'admin.php?page=authica-pricing' );
	$back_url    = admin_url( 'admin.php?page=authica-dashboard' );

	/* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- demo UI only */
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'turnstile';

	// Back-compat: old "settings" tab maps to "turnstile".
	if ( 'settings' === $tab ) {
		$tab = 'turnstile';
	}
	if ( ! in_array( $tab, array( 'turnstile', 'geo', 'analytics' ), true ) ) {
		$tab = 'turnstile';
	}

	$turnstile_url = add_query_arg( 'tab', 'turnstile', $page_base );
	$geo_url       = add_query_arg( 'tab', 'geo', $page_base );
	$analytics_url = add_query_arg( 'tab', 'analytics', $page_base );

	// Demo placeholders (no reads/writes).
	$demo_site_key   = '0x4AAAAAABxxxxxxxxxxxxxxxxxx';
	$demo_secret_key = '••••••••••••••••••••••••••••••••';
	$demo_geo_codes  = 'US, CA, GB';

	// Build a *demo* Cloudflare expression (dynamic paths, but still demo).
	$login_path = (string) wp_parse_url( site_url( 'wp-login.php', 'login' ), PHP_URL_PATH );
	$login_path = $login_path !== '' ? ( '/' . ltrim( $login_path, '/' ) ) : '/wp-login.php';

	$wpadmin_base = (string) wp_parse_url( admin_url( '/' ), PHP_URL_PATH ); // usually "/wp-admin/"
	$wpadmin_base = $wpadmin_base !== '' ? ( '/' . ltrim( $wpadmin_base, '/' ) ) : '/wp-admin/';
	$wpadmin_base = rtrim( $wpadmin_base, '/' );

	// Demo choices shown in disabled selects.
	$demo_mode   = 'allow';   // allow selected countries (block all others)
	$demo_scope  = 'login';   // login
	$demo_unknown = 'block';  // block unknown

	$set = '{"US" "CA" "GB"}';

	if ( 'login' === $demo_scope ) {
		$scope_expr = '(http.request.uri.path eq "' . $login_path . '")';
	} elseif ( 'wpadmin' === $demo_scope ) {
		$scope_expr = '((http.request.uri.path eq "' . $wpadmin_base . '") or starts_with(http.request.uri.path, "' . $wpadmin_base . '/"))';
	} else {
		$scope_expr = ''; // whole site
	}

	if ( 'allow' === $demo_mode ) {
		$cond = '(not (ip.src.country in ' . $set . '))';
		if ( 'allow' === $demo_unknown ) {
			$cond = '(' . $cond . ' and ip.src.country ne "XX")';
		}
	} else {
		$cond = '(ip.src.country in ' . $set . ')';
		if ( 'block' === $demo_unknown ) {
			$cond = '(' . $cond . ' or ip.src.country eq "XX")';
		}
	}

	$demo_cf_expr = ( '' !== $scope_expr ) ? ( $scope_expr . ' and ' . $cond ) : $cond;

	?>
	<div class="wrap authica-saas-admin authica-admin-wrap <?php echo esc_attr( authica_is_pro_active() ? 'is-pro' : 'is-free' ); ?> authica-saas-page authica-saas-page--bot-protection authica-saas-page--demo">

		<!-- Header -->
		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">
					<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
						<?php esc_html_e( 'Turnstile & Edge Security', 'authica' ); ?>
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
					<span class="dashicons dashicons-undo" aria-hidden="true"></span>
				</a>
			</div>
		</div>

		<!-- Tabs -->
		<nav class="authica-saas-tabs" aria-label="<?php echo esc_attr__( 'Bot Protection Tabs', 'authica' ); ?>">
			<a href="<?php echo esc_url( $turnstile_url ); ?>"
			   class="authica-saas-tab <?php echo ( 'turnstile' === $tab ) ? 'is-active' : ''; ?>"
			   role="tab"
			   aria-selected="<?php echo ( 'turnstile' === $tab ) ? 'true' : 'false'; ?>">
				<?php esc_html_e( 'Turnstile', 'authica' ); ?>
			</a>

			<a href="<?php echo esc_url( $geo_url ); ?>"
			   class="authica-saas-tab <?php echo ( 'geo' === $tab ) ? 'is-active' : ''; ?>"
			   role="tab"
			   aria-selected="<?php echo ( 'geo' === $tab ) ? 'true' : 'false'; ?>">
				<?php esc_html_e( 'Geo Access', 'authica' ); ?>
			</a>

			<a href="<?php echo esc_url( $analytics_url ); ?>"
			   class="authica-saas-tab <?php echo ( 'analytics' === $tab ) ? 'is-active' : ''; ?>"
			   role="tab"
			   aria-selected="<?php echo ( 'analytics' === $tab ) ? 'true' : 'false'; ?>">
				<?php esc_html_e( 'Analytics', 'authica' ); ?>
			</a>
		</nav>

		<div class="authica-saas-stack">

			<?php if ( 'turnstile' === $tab ) : ?>

				<!-- Turnstile Panel -->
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
										<?php esc_html_e( ' In your Cloudflare Turnstile dashboard, this site’s widget can be set to Managed, Non-interactive, or Invisible. Authica works with all three modes. If you switch modes, Cloudflare may take a minute or two to propagate the change.', 'authica' ); ?>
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
									       value="<?php echo esc_attr( $demo_site_key ); ?>"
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
									<div class="authica-keys-flex">
										<div class="authica-keys-left">
											<input type="password"
											       id="authica_turnstile_secret_key"
											       class="regular-text authica-saas-input"
											       value="<?php echo esc_attr( $demo_secret_key ); ?>"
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
										</div>
									</div>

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
									<?php $authica_keys_scale = 1.0; ?>
									<div class="authica-turnstile-preview-block">
										<div id="authica-keys-scale-outer" class="authica-turnstile-preview-shell" data-theme="light" style="width: <?php echo esc_attr( (string) ceil( 300 * $authica_keys_scale ) ); ?>px; height: <?php echo esc_attr( (string) ceil( 65 * $authica_keys_scale ) ); ?>px;">
											<div id="authica-keys-scale-wrap" style="transform: scale(<?php echo esc_attr( sprintf( '%.2f', $authica_keys_scale ) ); ?>); transform-origin: 0 0;">
												<div id="authica-keys-test-widget" class="authica-turnstile-preview-widget">
													<div class="authica-turnstile-mock" aria-hidden="true">
														<div class="authica-turnstile-mock__inner">
															<div class="authica-turnstile-mock__left">
																<span class="authica-turnstile-mock__checkbox">
																	<svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">
																		<path d="M5.5 10.2l2.6 2.8 6.4-6.5" />
																	</svg>
																</span>
																<span class="authica-turnstile-mock__text">
																	<span class="authica-turnstile-mock__title"><?php esc_html_e( 'Verifying you are human', 'authica' ); ?></span>
																	<span class="authica-turnstile-mock__line"></span>
																</span>
															</div>
															<div class="authica-turnstile-mock__right">
																<svg class="authica-turnstile-mock__logo" viewBox="0 0 28 28" aria-hidden="true" focusable="false">
																	<path d="M14 2.5l8 3.2v6.3c0 6.1-3.6 10.6-8 13.5-4.4-2.9-8-7.4-8-13.5V5.7l8-3.2z" />
																	<path d="M14 7.2l3.8 1.5v3.2c0 3.1-1.7 5.7-3.8 7.3-2.1-1.6-3.8-4.2-3.8-7.3V8.7L14 7.2z" />
																</svg>
																<span class="authica-turnstile-mock__brand"><?php esc_html_e( 'Turnstile', 'authica' ); ?></span>
																<span class="authica-turnstile-mock__sub"><?php esc_html_e( 'Preview', 'authica' ); ?></span>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>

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

			<?php elseif ( 'geo' === $tab ) : ?>

				<!-- Geo Panel -->
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Geo Access Control', 'authica' ); ?></h2>

					<p class="description authica-desc-wide" style="margin:0 0 12px 0;">
						<?php esc_html_e( 'Limit access by visitor country (ISO codes like US, CA, GB).', 'authica' ); ?><br />
						<?php esc_html_e( 'Authica can display country prefixes and improve GEO-aware features when your site is behind the Cloudflare proxy and the CF-IPCountry header is available.', 'authica' ); ?><br />
						<?php esc_html_e( 'Authica can also enforce these rules locally in WordPress by reading the visitor country header.', 'authica' ); ?><br />
						<?php esc_html_e( 'For best protection and to reduce server load, you can also deploy the generated expression as a Cloudflare WAF Custom Rule — Cloudflare will then stop traffic at the edge before it reaches WordPress.', 'authica' ); ?><br />
						<a href="https://dash.cloudflare.com/?to=/%3Aaccount/%3Azone/security/security-rules" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Open Cloudflare → Security rules (Custom rules)', 'authica' ); ?>
						</a>
					</p>

					<table class="form-table authica-saas-form-table" role="presentation">
						<tbody>

							<tr>
								<th scope="row">
									<label for="authica_geo_access_enabled"><?php esc_html_e( 'Enable Geo Access', 'authica' ); ?></label>
								</th>
								<td>
									<label class="authica-saas-checkline">
										<input type="checkbox" id="authica_geo_access_enabled" disabled aria-disabled="true">
										<span class="description"><?php esc_html_e( 'When enabled, Authica enforces this locally in WordPress. Cloudflare rules (if you created them) are separate and will still run at the edge.', 'authica' ); ?></span>
									</label>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_geo_access_mode"><?php esc_html_e( 'Mode', 'authica' ); ?></label></th>
								<td>
									<select id="authica_geo_access_mode" disabled aria-disabled="true">
										<option selected><?php esc_html_e( 'Allow selected countries (block all others)', 'authica' ); ?></option>
										<option><?php esc_html_e( 'Block selected countries (allow all others)', 'authica' ); ?></option>
									</select>
									<p class="description"><?php esc_html_e( 'Choose whether your list is an allow list or a block list.', 'authica' ); ?></p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_geo_access_scope"><?php esc_html_e( 'Apply to', 'authica' ); ?></label></th>
								<td>
									<select id="authica_geo_access_scope" disabled aria-disabled="true">
										<option selected><?php esc_html_e( 'Login / Registration / Password reset', 'authica' ); ?></option>
										<option><?php esc_html_e( 'WP Admin (/wp-admin)', 'authica' ); ?></option>
										<option><?php esc_html_e( 'Whole site', 'authica' ); ?></option>
									</select>
									<p class="description"><?php esc_html_e( 'Controls which paths your Geo Access rule targets.', 'authica' ); ?></p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_geo_access_countries_text"><?php esc_html_e( 'Country codes', 'authica' ); ?></label></th>
								<td>
									<textarea id="authica_geo_access_countries_text"
									          rows="3"
									          class="large-text authica-saas-input"
									          disabled aria-disabled="true"><?php echo esc_textarea( $demo_geo_codes ); ?></textarea>

									<p class="description">
										<?php
										printf(
											/* translators: 1: opening link tag, 2: closing link tag */
											esc_html__( 'Use %1$sISO 3166-1 alpha-2 country codes%2$s, comma/space separated.', 'authica' ),
											'<a href="https://developers.cloudflare.com/fundamentals/reference/http-request-headers/#cf-ipcountry" target="_blank" rel="noopener noreferrer">',
											'</a>'
										);
										?>
									</p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_geo_access_unknown"><?php esc_html_e( 'If country is unknown', 'authica' ); ?></label></th>
								<td>
									<select id="authica_geo_access_unknown" disabled aria-disabled="true">
										<option><?php esc_html_e( 'Allow', 'authica' ); ?></option>
										<option selected><?php esc_html_e( 'Block', 'authica' ); ?></option>
									</select>
									<p class="description"><?php esc_html_e( 'Cloudflare often reports unknown country as "XX". Authica treats missing/invalid country as unknown too.', 'authica' ); ?></p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_geo_access_response"><?php esc_html_e( 'Response', 'authica' ); ?></label></th>
								<td>
									<select id="authica_geo_access_response" disabled aria-disabled="true">
										<option selected><?php esc_html_e( '403 Forbidden', 'authica' ); ?></option>
										<option><?php esc_html_e( '404 Not Found (Stealth)', 'authica' ); ?></option>
										<option><?php esc_html_e( 'Redirect to URL', 'authica' ); ?></option>
									</select>
									<p class="description"><?php esc_html_e( 'This controls Authica’s local (WordPress) response. In Cloudflare, the Action (Block/Challenge/Redirect/etc) is configured inside the Cloudflare rule.', 'authica' ); ?></p>
								</td>
							</tr>

							<tr>
								<th scope="row"><label for="authica_geo_access_redirect_url"><?php esc_html_e( 'Redirect URL', 'authica' ); ?></label></th>
								<td>
									<input type="url"
									       id="authica_geo_access_redirect_url"
									       class="regular-text authica-saas-input"
									       value=""
									       placeholder="https://example.com/"
									       disabled aria-disabled="true" />
									<p class="description"><?php esc_html_e( 'Used only if Response is set to Redirect (local enforcement). If you set a Redirect action in Cloudflare, enter the redirect target in Cloudflare.', 'authica' ); ?></p>
								</td>
							</tr>

							<tr>
								<th scope="row"><?php esc_html_e( 'Cloudflare rule expression (optional)', 'authica' ); ?></th>
								<td>
									<textarea class="large-text authica-saas-input" rows="4" readonly disabled="disabled" aria-disabled="true"><?php echo esc_textarea( $demo_cf_expr ); ?></textarea>

									<p class="description"><?php esc_html_e( 'Paste this into Cloudflare WAF / Custom Rules as the expression, then deploy it as a Custom Rule.', 'authica' ); ?></p>

									<ol class="description" style="margin:8px 0 0 18px;">
										<li>
											<a href="https://dash.cloudflare.com/?to=/%3Aaccount/%3Azone/security/security-rules"
											   target="_blank" rel="noopener noreferrer">
												<?php esc_html_e( 'Go to Security → WAF → Custom rules', 'authica' ); ?>
											</a>
											<?php esc_html_e( ' (sometimes shown as Security → Security rules).', 'authica' ); ?>
										</li>
										<li><?php esc_html_e( 'Select your website (zone) in Cloudflare (not just the account overview).', 'authica' ); ?></li>
										<li><?php esc_html_e( 'Click Create rule / Create a custom rule.', 'authica' ); ?></li>
										<li><?php esc_html_e( 'Open Edit expression / Expression Editor.', 'authica' ); ?></li>
										<li><?php esc_html_e( 'Paste the expression, then choose an Action (Block / Managed Challenge / JS Challenge / Redirect / Skip).', 'authica' ); ?></li>
										<li><?php esc_html_e( 'Deploy / Save the rule.', 'authica' ); ?></li>
									</ol>
								</td>
							</tr>

						</tbody>
					</table>

					<div class="authica-saas-actions">
						<button type="button" class="button" disabled aria-disabled="true">
							<?php esc_html_e( 'Check / Copy', 'authica' ); ?>
						</button>
						<span class="authica-check-result" style="margin-left:8px;color:#565656;"><?php esc_html_e( 'Demo only', 'authica' ); ?></span>
					</div>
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

					<div class="authica-saas-actions">
						<button type="button" class="button" disabled aria-disabled="true">
							<?php esc_html_e( 'Check', 'authica' ); ?>
						</button>
						<span class="authica-check-result" style="margin-left:8px;color:#565656;"><?php esc_html_e( 'Demo only', 'authica' ); ?></span>
					</div>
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
