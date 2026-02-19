<?php
/**
 * Authica – Social Login (Free Placeholder)
 * Visual-only page for WordPress.org build.
 * - No settings registered
 * - No hooks beyond admin_menu/admin_head
 * - No reads/writes or AJAX
 * - No OAuth handling
 * - All controls disabled
 * - Upgrade button remains clickable
 */
defined( 'ABSPATH' ) || exit;

// -------------------------------
// Constants (keep same slug as Pro)
// -------------------------------
if ( ! defined( 'AUTHICA_SOCIAL_LOGIN_SLUG' ) ) {
	define( 'AUTHICA_SOCIAL_LOGIN_SLUG', 'authica-social-login' );
}

// -------------------------------
// Demo provider catalog (UI only)
// -------------------------------
function authica_social_login_placeholder_providers_catalog(): array {
	return array(
		'google'    => array(
			'label'       => 'Google',
			'setup_url'   => 'https://console.cloud.google.com/apis/credentials',
			'setup_label' => 'Google Cloud Console',
		),
		'facebook'  => array(
			'label'       => 'Facebook',
			'setup_url'   => 'https://developers.facebook.com/apps/',
			'setup_label' => 'Meta for Developers',
		),
		'github'    => array(
			'label'       => 'GitHub',
			'setup_url'   => 'https://github.com/settings/developers',
			'setup_label' => 'GitHub Developer Settings',
		),
		'microsoft' => array(
			'label'       => 'Microsoft',
			'setup_url'   => 'https://portal.azure.com/#view/Microsoft_AAD_RegisteredApps/ApplicationsListBlade',
			'setup_label' => 'Azure Portal (App registrations)',
		),
		'linkedin'  => array(
			'label'       => 'LinkedIn',
			'setup_url'   => 'https://www.linkedin.com/developers/apps',
			'setup_label' => 'LinkedIn Developers',
		),
		'discord'   => array(
			'label'       => 'Discord',
			'setup_url'   => 'https://discord.com/developers/applications',
			'setup_label' => 'Discord Developer Portal',
		),
		'x'         => array(
			'label'       => 'X',
			'setup_url'   => 'https://developer.x.com/en/portal/dashboard',
			'setup_label' => 'X Developer Portal',
		),
		'apple'     => array(
			'label'       => 'Apple',
			'setup_url'   => 'https://developer.apple.com/account/resources/identifiers/list/serviceId',
			'setup_label' => 'Apple Developer (Service IDs)',
		),
		'amazon'    => array(
			'label'       => 'Amazon',
			'svg'         => '<svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M14.4 11a4.2 5.2 0 1 0-8.4 0a4.2 5.2 0 1 0 8.4 0Zm-2.3.2a1.9 2.6 0 1 1-3.8 0a1.9 2.6 0 1 1 3.8 0Z"/><path d="M13.3 6.2h2.6c.9 0 1.6.7 1.6 1.6v8.7c0 .9-.7 1.6-1.6 1.6h-2.6V6.2Z"/><path d="M5.5 17c4.2 2.6 9.3 2.6 13.5 0l.8 1.3c-4.8 3-10.3 3-15.1 0l.8-1.3Z"/><path d="M19.3 17.1l-2.6.3.3-2.6 2.3 2.3Z"/></svg>',
		),
		'gitlab'    => array(
			'label'       => 'GitLab',
			'svg'         => '<svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M12 2.2L9.2 8.8H4.7l1.9 10.5L12 22l5.4-2.7l1.9-10.5h-4.5L12 2.2zM12 12.6l-1.8 3.4h3.6L12 12.6z"/></svg>',
			'setup_url'   => 'https://gitlab.com/-/profile/applications',
			'setup_label' => 'GitLab Applications',
		),

		// TikTok
		'tiktok'  => array(
			'label'       => 'TikTok',
			'setup_url'   => 'https://developers.tiktok.com/',
			'setup_label' => 'TikTok for Developers',
			'svg'         => '<svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 2h3c.4 2.4 1.8 4.2 4 4.8v3c-1.5-.1-2.9-.6-4-1.4v6.7A6.1 6.1 0 1 1 12 9.5v3.2c-.4-.2-.8-.3-1.3-.3a2.9 2.9 0 1 0 2.9 2.9V2z"/></svg>',
		),

		// Slack
		'slack'   => array(
			'label'       => 'Slack',
			'setup_url'   => 'https://api.slack.com/apps',
			'setup_label' => 'Slack API (Your Apps)',
			'svg'         => '<svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7.2 2.8h2.6v18.4H7.2zM14.2 2.8h2.6v18.4h-2.6zM2.8 7.2h18.4v2.6H2.8zM2.8 14.2h18.4v2.6H2.8z"/></svg>',
		),

		// Steam
		'steam'   => array(
			'label'       => 'Steam',
			'setup_url'   => 'https://partner.steamgames.com/',
			'setup_label' => 'Steamworks',
			'svg'         => '<svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M12 2.5a9.5 9.5 0 1 1 0 19a9.5 9.5 0 0 1 0-19zm0 3a6.5 6.5 0 1 0 0 13a6.5 6.5 0 0 0 0-13z"/><circle cx="17" cy="7.8" r="2.2"/><circle cx="9.2" cy="15.2" r="2.6"/><path d="M10.2 14.2l3 3 8.1-8.1-3-3z"/></svg>',
		),

		// Reddit
		'reddit'  => array(
			'label'       => 'Reddit',
			'setup_url'   => 'https://www.reddit.com/prefs/apps',
			'setup_label' => 'Reddit Apps',
			'svg'         => '<svg width="32" height="32" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill-rule="evenodd" d="M14.5 7.7l3.3-2.1.9 1.4-3.3 2.1-.9-1.4zM19 5.4m-1.3 0a1.3 1.3 0 1 0 2.6 0a1.3 1.3 0 1 0-2.6 0zM12 7c-3.8 0-6.9 2.3-6.9 5.2c0 3.3 3.4 6.6 6.9 6.6s6.9-3.3 6.9-6.6C18.9 9.3 15.8 7 12 7zM9.2 11.7m-1.05 0a1.05 1.05 0 1 0 2.1 0a1.05 1.05 0 1 0-2.1 0zM14.8 11.7m-1.05 0a1.05 1.05 0 1 0 2.1 0a1.05 1.05 0 1 0-2.1 0z"/></svg>',
		),

	);
}

/**
 * Demo-only base URL used to display callback examples (no OAuth behavior).
 */
function authica_social_login_placeholder_base_url(): string {
	// Prefer Authica public login endpoint if available.
	if ( function_exists( 'authica_login_base_url' ) ) {
		$base = (string) authica_login_base_url();
		if ( false === stripos( $base, '/wp-admin' ) ) {
			return $base;
		}
	}

	// Next best: Authica preview/login page permalink (public).
	if ( function_exists( 'authica_get_preview_url' ) ) {
		return (string) authica_get_preview_url( array( 'show' => 'login' ) );
	}

	// Last resort (still public).
	return (string) wp_login_url();
}

function authica_social_login_placeholder_callback_url( string $provider ): string {
	$provider = sanitize_key( $provider );
	return (string) add_query_arg(
		array( 'authica_sl_cb' => $provider ),
		authica_social_login_placeholder_base_url()
	);
}

// -------------------------------
// Admin page registration (Free demo)
// -------------------------------
add_action(
	'admin_menu',
	function () {

		add_submenu_page(
			'authica',
			__( 'Social Login', 'authica' ),
			__( 'Social Login', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			AUTHICA_SOCIAL_LOGIN_SLUG,
			'authica_social_login_placeholder_render'
		);

	},
	20
);

// Hide the submenu link in the left menu UI (do NOT remove_submenu_page).
add_action(
	'admin_head',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		echo '<style>
			#adminmenu a[href="admin.php?page=' . esc_attr( AUTHICA_SOCIAL_LOGIN_SLUG ) . '"] { display:none !important; }
		</style>';
	}
);

// -------------------------------
// Render (visual-only, disabled UI)
// -------------------------------
function authica_social_login_placeholder_render(): void {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
	}

	$active_tab = 'settings';
	$tmp_tab    = filter_input( INPUT_GET, 'tab', FILTER_UNSAFE_RAW );
	if ( is_string( $tmp_tab ) && '' !== $tmp_tab ) {
		$active_tab = sanitize_key( $tmp_tab );
	}
	if ( ! in_array( $active_tab, array( 'settings', 'providers' ), true ) ) {
		$active_tab = 'settings';
	}

	$catalog  = authica_social_login_placeholder_providers_catalog();
	$back_url = admin_url( 'admin.php?page=authica-dashboard' );

	?>
	<div class="wrap authica-saas-admin authica-admin-wrap is-free authica-saas-page authica-saas-page--social-login authica-saas-page--demo">

		<!-- Header -->
		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">

					<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
						<?php esc_html_e( 'Social Login', 'authica' ); ?>
						<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
					</h1>

					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e( 'Add modern sign-in options below your login button with clean, centered icon buttons.', 'authica' ); ?>
						<br>
						<strong>
							<?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?>
						</strong>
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
		<div class="authica-saas-tabs">
			<a class="authica-saas-tab <?php echo ( 'settings' === $active_tab ) ? 'is-active' : ''; ?>"
				href="<?php echo esc_url( admin_url( 'admin.php?page=' . AUTHICA_SOCIAL_LOGIN_SLUG . '&tab=settings' ) ); ?>">
				<?php esc_html_e( 'Settings', 'authica' ); ?>
			</a>
			<a class="authica-saas-tab <?php echo ( 'providers' === $active_tab ) ? 'is-active' : ''; ?>"
				href="<?php echo esc_url( admin_url( 'admin.php?page=' . AUTHICA_SOCIAL_LOGIN_SLUG . '&tab=providers' ) ); ?>">
				<?php esc_html_e( 'Providers', 'authica' ); ?>
			</a>
		</div>

		<div class="authica-saas-stack">

			<?php if ( 'settings' === $active_tab ) : ?>

				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Global settings', 'authica' ); ?></h2>

					<table class="form-table authica-saas-form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Enable Social Login', 'authica' ); ?></th>
							<td>
								<label class="authica-saas-checkline">
									<input type="checkbox" disabled aria-disabled="true" />
									<span><?php esc_html_e( 'Show provider icons below the login button', 'authica' ); ?></span>
								</label>
								<p class="description authica-saas-help"><?php esc_html_e( 'Icons appear only when enabled and at least one provider is configured and switched on.', 'authica' ); ?></p>
							</td>
						</tr>

						<tr>
							<th scope="row"><?php esc_html_e( 'Allow account creation', 'authica' ); ?></th>
							<td>
								<label class="authica-saas-checkline">
									<input type="checkbox" disabled aria-disabled="true" />
									<span><?php esc_html_e( 'Create a WordPress user if the email does not exist', 'authica' ); ?></span>
								</label>
								<p class="description authica-saas-help"><?php esc_html_e( 'If disabled, users must already have an account matching the provider email.', 'authica' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

			<?php else : ?>

				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Providers', 'authica' ); ?></h2>

					<p class="authica-saas-help" style="margin-top:0;">
						<?php esc_html_e( 'Enable the providers you want, then paste the OAuth Client ID and Client Secret from each provider dashboard.', 'authica' ); ?>
					</p>

					<table class="form-table authica-saas-form-table" role="presentation">
						<?php foreach ( $catalog as $key => $def ) : ?>
							<?php
							$label = (string) $def['label'];
							$cb    = authica_social_login_placeholder_callback_url( (string) $key );
							?>
							<tr>
								<th scope="row"><?php echo esc_html( $label ); ?></th>
								<td>
									<label class="authica-saas-checkline" style="margin-bottom:10px;">
										<input type="checkbox" disabled aria-disabled="true" />
										<span><?php esc_html_e( 'Enabled', 'authica' ); ?></span>
									</label>

									<div class="authica-saas-grid" style="grid-template-columns: 1fr; gap: 10px;">
									<input
										type="text"
										class="regular-text authica-saas-input"
										disabled aria-disabled="true"
										placeholder="<?php esc_attr_e( 'Client ID', 'authica' ); ?>" />

									<?php if ( 'apple' === $key ) : ?>
										<input
											type="text"
											class="regular-text authica-saas-input"
											disabled aria-disabled="true"
											placeholder="<?php esc_attr_e( 'Team ID', 'authica' ); ?>" />

										<input
											type="text"
											class="regular-text authica-saas-input"
											disabled aria-disabled="true"
											placeholder="<?php esc_attr_e( 'Key ID', 'authica' ); ?>" />

										<textarea
											class="large-text authica-saas-input"
											disabled aria-disabled="true"
											rows="6"
											placeholder="<?php esc_attr_e( 'Private Key (.p8)', 'authica' ); ?>"></textarea>
									<?php else : ?>
										<input
											type="password"
											class="regular-text authica-saas-input"
											disabled aria-disabled="true"
											placeholder="<?php echo esc_attr( ( 'x' === $key ) ? __( 'Client Secret (optional)', 'authica' ) : __( 'Client Secret', 'authica' ) ); ?>" />
									<?php endif; ?>
								</div>

									<p class="description authica-saas-help" style="margin-top:10px;">
										<?php esc_html_e( 'Callback / Redirect URI:', 'authica' ); ?>
										<code><?php echo esc_html( $cb ); ?></code>
									</p>

									<?php if ( ! empty( $def['setup_url'] ) ) : ?>
										<p class="description authica-saas-help" style="margin-top:6px;">
											<?php esc_html_e( 'Where to get Client ID & Secret:', 'authica' ); ?>
											<a href="<?php echo esc_url( (string) $def['setup_url'] ); ?>" target="_blank" rel="noopener noreferrer">
												<?php
												$setup_label = ! empty( $def['setup_label'] ) ? (string) $def['setup_label'] : (string) $label;
												/* translators: %s: provider name (e.g., Google, GitHub) */
												echo esc_html( sprintf( __( 'Open %s', 'authica' ), $setup_label ) );
												?>
											</a>
										</p>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</div>

			<?php endif; ?>

		</div>

		<!-- CTA (clickable) -->
		<p class="authica-cta authica-saas-demo-cta">
			<a class="button button-primary button-hero"
			   href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
				<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
			</a>
		</p>

	</div>
	<?php
}
