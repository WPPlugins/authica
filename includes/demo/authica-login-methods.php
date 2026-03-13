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
// Admin assets (Enabled users table row menu)
// -------------------------------

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		unset( $hook );

		if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( AUTHICA_SOCIAL_LOGIN_SLUG ) ) {
			return;
		}

		$js_path = plugin_dir_path( __FILE__ ) . 'authica-login-methods.js';
		if ( ! file_exists( $js_path ) ) {
			return;
		}

		wp_enqueue_script(
			'authica-admin-login-methods-demo',
			plugin_dir_url( __FILE__ ) . 'authica-login-methods.js',
			array(),
			(string) filemtime( $js_path ),
			true
		);
	},
	20
);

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
			__( 'Login Methods', 'authica' ),
			__( 'Login Methods', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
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

	$active_tab = 'social-login';
	$tmp_tab    = filter_input( INPUT_GET, 'tab', FILTER_UNSAFE_RAW );
	if ( is_string( $tmp_tab ) && '' !== $tmp_tab ) {
		$active_tab = sanitize_key( $tmp_tab );
	}
	if ( 'settings' === $active_tab || 'providers' === $active_tab ) {
		$active_tab = 'social-login';
	} elseif ( 'auto-login' === $active_tab ) {
		$active_tab = 'magic-links';
	}
	if ( ! in_array( $active_tab, array( 'social-login', 'passkeys', 'magic-links' ), true ) ) {
		$active_tab = 'social-login';
	}

	$catalog  = authica_social_login_placeholder_providers_catalog();
	$back_url = admin_url( 'admin.php?page=authica-dashboard' );
	$wp_roles = wp_roles();
	$role_map = is_object( $wp_roles ) && isset( $wp_roles->roles ) && is_array( $wp_roles->roles ) ? $wp_roles->roles : array();
	?>
	<div class="wrap authica-saas-admin authica-admin-wrap is-free authica-saas-page authica-saas-page--social-login authica-saas-page--demo">

		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left authica-saas-pagehead__left">
				<div class="authica-saas-pagehead__text">
					<h1 class="authica-saas-pagehead__title authica-saas-title--lock">
						<?php esc_html_e( 'Login Methods', 'authica' ); ?>
						<span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
					</h1>
					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e( 'Preview Social Login, Passkeys, and Magic Links in one place.', 'authica' ); ?>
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

		<div class="authica-saas-tabs">
			<a class="authica-saas-tab <?php echo ( 'social-login' === $active_tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . AUTHICA_SOCIAL_LOGIN_SLUG . '&tab=social-login' ) ); ?>"><?php esc_html_e( 'Social Login', 'authica' ); ?></a>
			<a class="authica-saas-tab <?php echo ( 'passkeys' === $active_tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . AUTHICA_SOCIAL_LOGIN_SLUG . '&tab=passkeys' ) ); ?>"><?php esc_html_e( 'Passkeys', 'authica' ); ?></a>
			<a class="authica-saas-tab <?php echo ( 'magic-links' === $active_tab ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . AUTHICA_SOCIAL_LOGIN_SLUG . '&tab=magic-links' ) ); ?>"><?php esc_html_e( 'Magic Links', 'authica' ); ?></a>
		</div>

		<div class="authica-saas-stack">
			<?php if ( 'social-login' === $active_tab ) : ?>
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Social Login', 'authica' ); ?></h2>
					<p class="authica-saas-help" style="margin-top:0;"><?php esc_html_e( 'Offer fast sign-in with trusted providers and control account creation for new provider users.', 'authica' ); ?></p>
					<table class="form-table authica-saas-form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Enable Social Login', 'authica' ); ?></th>
							<td>
								<label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" /><span><?php esc_html_e( 'Show provider icons below the login button', 'authica' ); ?></span></label>
								<p class="description authica-saas-help"><?php esc_html_e( 'Icons appear only when Social Login is enabled and at least one provider is configured and switched on.', 'authica' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Allow account creation', 'authica' ); ?></th>
							<td>
								<label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" /><span><?php esc_html_e( 'Create a WordPress user if the email does not exist', 'authica' ); ?></span></label>
								<p class="description authica-saas-help"><?php esc_html_e( 'If disabled, users must already have a matching account.', 'authica' ); ?></p>
							</td>
						</tr>
					</table>

					<h2 class="authica-saas-h2" style="margin-top:24px;"><?php esc_html_e( 'Providers', 'authica' ); ?></h2>
					<p class="authica-saas-help" style="margin-top:0;">
						<?php esc_html_e( 'Enable the providers you want, then paste the OAuth Client ID and Client Secret from each provider dashboard.', 'authica' ); ?><br />
						<?php esc_html_e( 'Use the dropdown to focus on one provider at a time instead of showing all provider settings at once.', 'authica' ); ?>
					</p>
					<?php
					$initial_provider_picker = 'all';
					$tmp_provider_picker     = filter_input( INPUT_POST, 'authica_social_provider_picker', FILTER_UNSAFE_RAW );
					if ( is_string( $tmp_provider_picker ) && '' !== $tmp_provider_picker ) {
						$tmp_provider_picker = sanitize_key( $tmp_provider_picker );
						if ( 'all' === $tmp_provider_picker || isset( $catalog[ $tmp_provider_picker ] ) ) {
							$initial_provider_picker = $tmp_provider_picker;
						}
					}
					if ( 'all' === $initial_provider_picker && ! empty( $catalog ) ) {
						$provider_keys = array_keys( $catalog );
						$initial_provider_picker = (string) reset( $provider_keys );
					}
					?>
					<div class="authica-social-provider-picker-wrap" style="margin:18px 0 18px;">
						<select id="authica-social-provider-picker" name="authica_social_provider_picker" class="regular-text authica-saas-input" style="width:auto;max-width:100%;min-width:320px;">
							<option value="all" <?php selected( 'all', $initial_provider_picker ); ?>><?php esc_html_e( 'Show all providers', 'authica' ); ?></option>
							<?php foreach ( $catalog as $provider_key => $provider_def ) : ?>
								<option value="<?php echo esc_attr( (string) $provider_key ); ?>" <?php selected( (string) $provider_key, $initial_provider_picker ); ?>><?php echo esc_html( (string) $provider_def['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<table class="form-table authica-saas-form-table" role="presentation">
						<?php foreach ( $catalog as $key => $def ) : ?>
							<?php $label = (string) $def['label']; $cb = authica_social_login_placeholder_callback_url( (string) $key ); ?>
							<tr class="authica-social-provider-row" data-provider-key="<?php echo esc_attr( (string) $key ); ?>" data-provider-enabled="0"<?php echo ( 'all' !== $initial_provider_picker && (string) $key !== $initial_provider_picker ) ? ' style="display:none;"' : ''; ?>>
								<th scope="row"><?php echo esc_html( $label ); ?></th>
								<td>
									<label class="authica-saas-checkline" style="margin-bottom:10px;"><input type="checkbox" disabled aria-disabled="true" /><span><?php esc_html_e( 'Enabled', 'authica' ); ?></span></label>
									<div class="authica-saas-grid" style="grid-template-columns: 1fr; gap: 10px;">
										<input type="text" class="regular-text authica-saas-input" disabled aria-disabled="true" placeholder="<?php esc_attr_e( 'Client ID', 'authica' ); ?>" />
										<?php if ( 'apple' === $key ) : ?>
											<input type="text" class="regular-text authica-saas-input" disabled aria-disabled="true" placeholder="<?php esc_attr_e( 'Team ID', 'authica' ); ?>" />
											<input type="text" class="regular-text authica-saas-input" disabled aria-disabled="true" placeholder="<?php esc_attr_e( 'Key ID', 'authica' ); ?>" />
											<textarea class="large-text authica-saas-input" disabled aria-disabled="true" rows="6" placeholder="<?php esc_attr_e( 'Private Key (.p8)', 'authica' ); ?>"></textarea>
										<?php else : ?>
											<input type="password" class="regular-text authica-saas-input" disabled aria-disabled="true" placeholder="<?php echo esc_attr( ( 'x' === $key ) ? __( 'Client Secret (optional)', 'authica' ) : __( 'Client Secret', 'authica' ) ); ?>" />
										<?php endif; ?>
									</div>
									<p class="description authica-saas-help" style="margin-top:10px;"><?php esc_html_e( 'Callback / Redirect URI:', 'authica' ); ?> <code><?php echo esc_html( $cb ); ?></code></p>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</div>
			<?php elseif ( 'passkeys' === $active_tab ) : ?>
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Passkeys', 'authica' ); ?></h2>
					<p class="authica-saas-help" style="margin-top:0;"><?php esc_html_e( 'Prepare passwordless sign-in with passkey enrollment, device management, and fallback rules.', 'authica' ); ?></p>
					<table class="form-table authica-saas-form-table" role="presentation">
						<tr><th scope="row"><?php esc_html_e( 'Enable Passkeys', 'authica' ); ?></th><td><label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" /><span><?php esc_html_e( 'Show Passkeys as a login method in Authica', 'authica' ); ?></span></label></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Show Passkey button', 'authica' ); ?></th><td><label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" checked /><span><?php esc_html_e( 'Display a dedicated “Sign in with Passkey” button on the login form', 'authica' ); ?></span></label></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Allow multiple devices', 'authica' ); ?></th><td><label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" checked /><span><?php esc_html_e( 'Let each user register more than one passkey device', 'authica' ); ?></span></label></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Enrollment safeguards', 'authica' ); ?></th><td><label class="authica-saas-checkline" style="margin-bottom:8px;"><input type="checkbox" disabled aria-disabled="true" /><span><?php esc_html_e( 'Require verified email before passkey enrollment', 'authica' ); ?></span></label><label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" checked /><span><?php esc_html_e( 'Require recent password confirmation before adding or removing devices', 'authica' ); ?></span></label></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Fallback methods', 'authica' ); ?></th><td><label class="authica-saas-checkline" style="margin-bottom:8px;"><input type="checkbox" disabled aria-disabled="true" checked /><span><?php esc_html_e( 'Allow password fallback after passkey enrollment', 'authica' ); ?></span></label><label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" checked /><span><?php esc_html_e( 'Allow Magic Links as a recovery fallback', 'authica' ); ?></span></label></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Roles allowed', 'authica' ); ?></th><td><select id="authica-passkeys-roles-allowed-preview" class="regular-text authica-saas-input" multiple size="5" disabled aria-disabled="true"><?php foreach ( $role_map as $role_data ) : ?><option><?php echo esc_html( translate_user_role( (string) $role_data['name'] ) ); ?></option><?php endforeach; ?></select><div class="authica-passkeys-select-tools"><button type="button" class="button-link" disabled aria-disabled="true"><?php esc_html_e( 'Clear selection', 'authica' ); ?></button><span class="authica-saas-unit"><?php esc_html_e( 'Use Ctrl/Cmd-click to toggle individual roles in Pro.', 'authica' ); ?></span></div><p class="description authica-saas-help"><?php esc_html_e( 'Leave empty to allow passkeys for all roles.', 'authica' ); ?></p></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Roles required', 'authica' ); ?></th><td><select id="authica-passkeys-roles-required-preview" class="regular-text authica-saas-input" multiple size="5" disabled aria-disabled="true"><?php foreach ( $role_map as $role_data ) : ?><option><?php echo esc_html( translate_user_role( (string) $role_data['name'] ) ); ?></option><?php endforeach; ?></select><div class="authica-passkeys-select-tools"><button type="button" class="button-link" disabled aria-disabled="true"><?php esc_html_e( 'Clear selection', 'authica' ); ?></button><span class="authica-saas-unit"><?php esc_html_e( 'Use Ctrl/Cmd-click to toggle individual roles in Pro.', 'authica' ); ?></span></div><p class="description authica-saas-help"><?php esc_html_e( 'Use this to prepare future passkey enrollment requirements for high-trust roles.', 'authica' ); ?></p></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Enrollment grace period', 'authica' ); ?></th><td><input type="number" class="small-text authica-saas-input authica-saas-input--num" disabled aria-disabled="true" value="14" /></td></tr>
					</table>
				</div>
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Enrolled Users & Devices', 'authica' ); ?></h2>
					<p class="authica-saas-help" style="margin:0;"><?php esc_html_e( 'Users enrolled: 0', 'authica' ); ?></p>
					<p class="authica-saas-help" style="margin:0;"><?php esc_html_e( 'Devices registered: 0', 'authica' ); ?></p>
				</div>
			<?php else : ?>
				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel authica-card--locked">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Magic Links', 'authica' ); ?></h2>
					<p class="authica-saas-help" style="margin-top:0;"><?php esc_html_e( 'Generate passwordless sign-in links for selected users and control default policy, validity, and per-user overrides.', 'authica' ); ?></p>
					<table class="form-table authica-saas-form-table" role="presentation">
						<tr><th scope="row"><?php esc_html_e( 'Enable Magic Links', 'authica' ); ?></th><td><label class="authica-saas-checkline"><input type="checkbox" disabled aria-disabled="true" /><span><?php esc_html_e( 'Allow passwordless sign-in links for selected users', 'authica' ); ?></span></label></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Default link policy', 'authica' ); ?></th><td><select class="regular-text authica-saas-input authica-auto-login-default-policy" disabled aria-disabled="true"><option><?php esc_html_e( 'One-time (single use)', 'authica' ); ?></option><option><?php esc_html_e( 'Multi-use (reusable until expiry)', 'authica' ); ?></option></select></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Default link validity (days)', 'authica' ); ?></th><td><input type="number" class="small-text authica-saas-input authica-auto-login-default-validity" disabled aria-disabled="true" value="15" /></td></tr>
					</table>
					<div class="authica-saas-actions authica-ipr-toolbar authica-ipr-toolbar--top" data-table="authica-auto-login-table-demo"><button type="button" class="button authica-ipr-btn" disabled aria-disabled="true"><span class="dashicons dashicons-plus" aria-hidden="true"></span><span class="authica-ipr-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span></button><button type="button" class="button authica-ipr-btn" disabled aria-disabled="true"><span class="dashicons dashicons-trash" aria-hidden="true"></span><span class="authica-ipr-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span></button><select class="authica-saas-input authica-auto-login-userselect" disabled aria-disabled="true"><option><?php esc_html_e( 'Select a user…', 'authica' ); ?></option><option><?php esc_html_e( 'Olivia Carter — olivia@example.com', 'authica' ); ?></option><option><?php esc_html_e( 'Noah Bennett — noah@example.com', 'authica' ); ?></option><option><?php esc_html_e( 'Support Team — support@example.com', 'authica' ); ?></option><option><?php esc_html_e( 'Store Manager — store@example.com', 'authica' ); ?></option></select></div>
					<table id="authica-auto-login-table-demo" class="widefat striped authica-saas-table authica-ipr-table authica-auto-login-table"><thead><tr><th class="authica-ipr-col-check"><input type="checkbox" disabled aria-disabled="true" /></th><th><?php esc_html_e( 'User', 'authica' ); ?></th><th><?php esc_html_e( 'Policy', 'authica' ); ?></th><th><?php esc_html_e( 'Days', 'authica' ); ?></th><th><?php esc_html_e( 'Current link', 'authica' ); ?></th><th><?php esc_html_e( 'Expires', 'authica' ); ?></th><th><?php esc_html_e( 'Last used', 'authica' ); ?></th><th class="authica-al-actions-col"><?php esc_html_e( 'Actions', 'authica' ); ?></th></tr></thead><tbody><tr><td class="authica-ipr-col-check"><input type="checkbox" disabled aria-disabled="true" /></td><td data-label="<?php esc_attr_e( 'User', 'authica' ); ?>"><strong><?php esc_html_e( 'Olivia Carter', 'authica' ); ?></strong><br><span class="description">olivia@example.com</span></td><td data-label="<?php esc_attr_e( 'Policy', 'authica' ); ?>"><?php esc_html_e( 'One-time', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Days', 'authica' ); ?>">7</td><td data-label="<?php esc_attr_e( 'Current link', 'authica' ); ?>"><?php esc_html_e( 'One-time', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Expires', 'authica' ); ?>">Mar 14, 2026 9:30 am</td><td data-label="<?php esc_attr_e( 'Last used', 'authica' ); ?>">—</td><td class="authica-al-actions-cell" data-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>"><div class="authica-al-actions"><button type="button" class="authica-al-actions-toggle" aria-haspopup="true" aria-expanded="false"><span class="dashicons dashicons-menu" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'authica' ); ?></span></button><div class="authica-al-actions-menu" role="menu"><button type="button" class="authica-al-actions-item" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Generate link', 'authica' ); ?></button><button type="button" class="authica-al-actions-item is-danger" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Delete link', 'authica' ); ?></button></div></div></td></tr><tr><td class="authica-ipr-col-check"><input type="checkbox" disabled aria-disabled="true" /></td><td data-label="<?php esc_attr_e( 'User', 'authica' ); ?>"><strong><?php esc_html_e( 'Noah Bennett', 'authica' ); ?></strong><br><span class="description">noah@example.com</span></td><td data-label="<?php esc_attr_e( 'Policy', 'authica' ); ?>"><?php esc_html_e( 'Multi-use', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Days', 'authica' ); ?>">30</td><td data-label="<?php esc_attr_e( 'Current link', 'authica' ); ?>"><?php esc_html_e( 'Multi-use', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Expires', 'authica' ); ?>">Apr 6, 2026 4:00 pm</td><td data-label="<?php esc_attr_e( 'Last used', 'authica' ); ?>">Mar 8, 2026 6:42 pm</td><td class="authica-al-actions-cell" data-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>"><div class="authica-al-actions"><button type="button" class="authica-al-actions-toggle" aria-haspopup="true" aria-expanded="false"><span class="dashicons dashicons-menu" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'authica' ); ?></span></button><div class="authica-al-actions-menu" role="menu"><button type="button" class="authica-al-actions-item" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Generate link', 'authica' ); ?></button><button type="button" class="authica-al-actions-item is-danger" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Delete link', 'authica' ); ?></button></div></div></td></tr><tr><td class="authica-ipr-col-check"><input type="checkbox" disabled aria-disabled="true" /></td><td data-label="<?php esc_attr_e( 'User', 'authica' ); ?>"><strong><?php esc_html_e( 'Support Team', 'authica' ); ?></strong><br><span class="description">support@example.com</span></td><td data-label="<?php esc_attr_e( 'Policy', 'authica' ); ?>"><?php esc_html_e( 'One-time', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Days', 'authica' ); ?>">3</td><td data-label="<?php esc_attr_e( 'Current link', 'authica' ); ?>"><?php esc_html_e( 'One-time', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Expires', 'authica' ); ?>">Mar 11, 2026 1:15 pm</td><td data-label="<?php esc_attr_e( 'Last used', 'authica' ); ?>">—</td><td class="authica-al-actions-cell" data-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>"><div class="authica-al-actions"><button type="button" class="authica-al-actions-toggle" aria-haspopup="true" aria-expanded="false"><span class="dashicons dashicons-menu" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'authica' ); ?></span></button><div class="authica-al-actions-menu" role="menu"><button type="button" class="authica-al-actions-item" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Generate link', 'authica' ); ?></button><button type="button" class="authica-al-actions-item is-danger" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Delete link', 'authica' ); ?></button></div></div></td></tr><tr><td class="authica-ipr-col-check"><input type="checkbox" disabled aria-disabled="true" /></td><td data-label="<?php esc_attr_e( 'User', 'authica' ); ?>"><strong><?php esc_html_e( 'Store Manager', 'authica' ); ?></strong><br><span class="description">store@example.com</span></td><td data-label="<?php esc_attr_e( 'Policy', 'authica' ); ?>"><?php esc_html_e( 'Multi-use', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Days', 'authica' ); ?>">14</td><td data-label="<?php esc_attr_e( 'Current link', 'authica' ); ?>"><?php esc_html_e( 'Multi-use', 'authica' ); ?></td><td data-label="<?php esc_attr_e( 'Expires', 'authica' ); ?>">Mar 22, 2026 11:00 am</td><td data-label="<?php esc_attr_e( 'Last used', 'authica' ); ?>">Mar 7, 2026 8:10 am</td><td class="authica-al-actions-cell" data-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>"><div class="authica-al-actions"><button type="button" class="authica-al-actions-toggle" aria-haspopup="true" aria-expanded="false"><span class="dashicons dashicons-menu" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Actions', 'authica' ); ?></span></button><div class="authica-al-actions-menu" role="menu"><button type="button" class="authica-al-actions-item" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Generate link', 'authica' ); ?></button><button type="button" class="authica-al-actions-item is-danger" role="menuitem" disabled aria-disabled="true"><?php esc_html_e( 'Delete link', 'authica' ); ?></button></div></div></td></tr></tbody></table>

					<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom" data-table="authica-auto-login-table-demo">
						<div class="authica-ipr-toolbar__right" data-table="authica-auto-login-table-demo">
							<label class="authica-ipr-pagesize-wrap"><span class="authica-ipr-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span><select class="authica-ipr-pagesize" disabled aria-disabled="true"><option value="10">10</option><option value="20">20</option><option value="50" selected>50</option><option value="100">100</option></select></label>
							<div class="authica-ipr-nav"><button type="button" class="button authica-ipr-prev" disabled aria-disabled="true"><?php esc_html_e( 'Previous', 'authica' ); ?></button><span class="authica-ipr-pageinfo">1/1</span><button type="button" class="button authica-ipr-next" disabled aria-disabled="true"><?php esc_html_e( 'Next', 'authica' ); ?></button></div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<p class="authica-cta authica-saas-demo-cta"><a class="button button-primary button-hero" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>"><?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?></a></p>
	</div>
	<?php
}
