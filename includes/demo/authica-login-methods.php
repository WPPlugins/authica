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

		$style_path = plugin_dir_path( __FILE__ ) . 'authica-login-methods.css';
		if ( file_exists( $style_path ) ) {
			wp_enqueue_style(
				'authica-admin-login-methods-demo',
				plugin_dir_url( __FILE__ ) . 'authica-login-methods.css',
				array( 'authica-ui-elements' ),
				(string) filemtime( $style_path )
			);
		}

		$js_path = plugin_dir_path( __FILE__ ) . 'authica-login-methods.js';
		if ( ! file_exists( $js_path ) ) {
			return;
		}

		wp_enqueue_script(
			'authica-admin-login-methods-demo',
			plugin_dir_url( __FILE__ ) . 'authica-login-methods.js',
			array( 'authica-ui-elements' ),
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

// -------------------------------
// Shared UI helpers
// -------------------------------
if ( ! function_exists( 'authica_login_methods_render_checkbox' ) ) {
	/**
	 * Render a shared UI checkbox/toggle control.
	 *
	 * @param array<string, mixed> $args Checkbox config.
	 * @return void
	 */
	function authica_login_methods_render_checkbox( array $args ): void {
		$checked       = ! empty( $args['checked'] );
		$disabled      = ! empty( $args['disabled'] );
		$id            = isset( $args['id'] ) ? (string) $args['id'] : '';
		$name          = isset( $args['name'] ) ? (string) $args['name'] : '';
		$value         = isset( $args['value'] ) ? (string) $args['value'] : '1';
		$text          = isset( $args['text'] ) ? (string) $args['text'] : '';
		$screen_reader = ! empty( $args['screen_reader'] );
		$extra_classes = isset( $args['extra_classes'] ) && is_array( $args['extra_classes'] ) ? $args['extra_classes'] : array();
		$input_classes = isset( $args['input_classes'] ) && is_array( $args['input_classes'] ) ? $args['input_classes'] : array();
		$token         = $disabled
			? ( $checked ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled' )
			: ( $checked ? 'authica-ui-checkbox-30-checked' : 'authica-ui-checkbox-30-unchecked' );
		?>
		<label class="<?php echo esc_attr( authica_ui_token_class( $token, array_merge( array( 'authica-login-methods-checkbox' ), $disabled ? array( 'authica-is-disabled' ) : array(), $extra_classes ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $token ); ?>">
			<input<?php echo '' !== $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?> type="checkbox"<?php echo '' !== $name ? ' name="' . esc_attr( $name ) . '"' : ''; ?> value="<?php echo esc_attr( $value ); ?>" class="<?php echo esc_attr( implode( ' ', array_filter( array_map( 'trim', $input_classes ) ) ) ); ?>" <?php checked( $checked ); ?><?php echo $disabled ? ' disabled="disabled" aria-disabled="true"' : ''; ?> />
			<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
			<span class="authica-ui-check-control__text<?php echo $screen_reader ? ' screen-reader-text' : ''; ?>"><?php echo esc_html( $text ); ?></span>
		</label>
		<?php
	}
}

if ( ! function_exists( 'authica_login_methods_render_textbox' ) ) {
	/**
	 * Render a shared UI textbox shell.
	 *
	 * @param array<string, mixed> $args Textbox config.
	 * @return void
	 */
	function authica_login_methods_render_textbox( array $args ): void {
		$type             = isset( $args['type'] ) ? (string) $args['type'] : 'text';
		$id               = isset( $args['id'] ) ? (string) $args['id'] : '';
		$name             = isset( $args['name'] ) ? (string) $args['name'] : '';
		$value            = isset( $args['value'] ) ? (string) $args['value'] : '';
		$placeholder      = isset( $args['placeholder'] ) ? (string) $args['placeholder'] : '';
		$disabled         = ! empty( $args['disabled'] );
		$readonly         = ! empty( $args['readonly'] );
		$autocomplete     = isset( $args['autocomplete'] ) ? (string) $args['autocomplete'] : '';
		$spellcheck       = isset( $args['spellcheck'] ) ? (string) $args['spellcheck'] : '';
		$extra_classes    = isset( $args['extra_classes'] ) && is_array( $args['extra_classes'] ) ? $args['extra_classes'] : array();
		$wrapper_classes  = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();
		$data_attrs       = isset( $args['data_attrs'] ) && is_array( $args['data_attrs'] ) ? $args['data_attrs'] : array();
		$token            = $disabled ? 'authica-ui-textbox-30-disabled' : 'authica-ui-textbox-30';
		$wrapper_classes  = array_merge( array( 'authica-ui-control-shell', 'authica-ui-textbox-shell', 'authica-login-methods-textbox-shell' ), $disabled ? array( 'authica-is-disabled' ) : array(), $wrapper_classes );
		$wrapper_class    = implode( ' ', array_filter( array_unique( array_map( 'trim', $wrapper_classes ) ) ) );
		$input_class      = authica_ui_token_class( $token, array_merge( array( 'authica-login-methods-textbox' ), $extra_classes ) );
		?>
		<span class="<?php echo esc_attr( $wrapper_class ); ?>" data-authica-ui-token="<?php echo esc_attr( $token ); ?>">
			<input<?php echo '' !== $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?> type="<?php echo esc_attr( $type ); ?>"<?php echo '' !== $name ? ' name="' . esc_attr( $name ) . '"' : ''; ?> value="<?php echo esc_attr( $value ); ?>" class="<?php echo esc_attr( $input_class ); ?>" data-authica-ui-token="<?php echo esc_attr( $token ); ?>"<?php echo '' !== $placeholder ? ' placeholder="' . esc_attr( $placeholder ) . '"' : ''; ?><?php echo '' !== $autocomplete ? ' autocomplete="' . esc_attr( $autocomplete ) . '"' : ''; ?><?php echo '' !== $spellcheck ? ' spellcheck="' . esc_attr( $spellcheck ) . '"' : ''; ?><?php echo $readonly ? ' readonly="readonly"' : ''; ?><?php echo $disabled ? ' disabled="disabled" aria-disabled="true"' : ''; ?><?php foreach ( $data_attrs as $data_key => $data_value ) : ?> <?php echo esc_attr( (string) $data_key ); ?>="<?php echo esc_attr( (string) $data_value ); ?>"<?php endforeach; ?> />
		</span>
		<?php
	}
}

if ( ! function_exists( 'authica_login_methods_render_textarea' ) ) {
	/**
	 * Render a shared UI textarea shell.
	 *
	 * @param array<string, mixed> $args Textarea config.
	 * @return void
	 */
	function authica_login_methods_render_textarea( array $args ): void {
		$id              = isset( $args['id'] ) ? (string) $args['id'] : '';
		$name            = isset( $args['name'] ) ? (string) $args['name'] : '';
		$value           = isset( $args['value'] ) ? (string) $args['value'] : '';
		$rows            = isset( $args['rows'] ) ? (int) $args['rows'] : 4;
		$placeholder     = isset( $args['placeholder'] ) ? (string) $args['placeholder'] : '';
		$disabled        = ! empty( $args['disabled'] );
		$readonly        = ! empty( $args['readonly'] );
		$extra_classes   = isset( $args['extra_classes'] ) && is_array( $args['extra_classes'] ) ? $args['extra_classes'] : array();
		$wrapper_classes = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();
		$token           = $disabled ? 'authica-ui-textarea-70-disabled' : 'authica-ui-textarea-70';
		$wrapper_classes = array_merge( array( 'authica-ui-control-shell', 'authica-ui-textarea-shell', 'authica-login-methods-textarea-shell' ), $disabled ? array( 'authica-is-disabled' ) : array(), $wrapper_classes );
		$wrapper_class   = implode( ' ', array_filter( array_unique( array_map( 'trim', $wrapper_classes ) ) ) );
		?>
		<div class="<?php echo esc_attr( $wrapper_class ); ?>" data-authica-ui-resizable-textarea>
			<textarea<?php echo '' !== $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?><?php echo '' !== $name ? ' name="' . esc_attr( $name ) . '"' : ''; ?> rows="<?php echo esc_attr( (string) $rows ); ?>" class="<?php echo esc_attr( authica_ui_token_class( $token, $extra_classes ) ); ?><?php echo $disabled ? ' authica-is-disabled' : ''; ?>" data-authica-ui-token="<?php echo esc_attr( $token ); ?>"<?php echo '' !== $placeholder ? ' placeholder="' . esc_attr( $placeholder ) . '"' : ''; ?><?php echo $readonly ? ' readonly="readonly"' : ''; ?><?php echo $disabled ? ' disabled="disabled" aria-disabled="true"' : ''; ?>><?php echo esc_textarea( $value ); ?></textarea>
			<span class="authica-ui-textarea-resize-handle" aria-hidden="true"></span>
		</div>
		<?php
	}
}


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

	$catalog      = authica_social_login_placeholder_providers_catalog();
	$skip_preload = '1' === (string) filter_input( INPUT_GET, 'authica_skip_preload', FILTER_UNSAFE_RAW );
	$back_url     = admin_url( 'admin.php?page=authica-dashboard' );
	$page_base    = admin_url( 'admin.php?page=' . AUTHICA_SOCIAL_LOGIN_SLUG );
	$authica_documentation_urls = array(
		'social-login' => 'https://authica.net/social-login/',
		'passkeys'     => 'https://authica.net/passkey/',
		'magic-links'  => 'https://authica.net/magic-link/',
	);
	$authica_documentation_url  = isset( $authica_documentation_urls[ $active_tab ] ) ? $authica_documentation_urls[ $active_tab ] : $authica_documentation_urls['social-login'];
	$wp_roles             = wp_roles();
	$role_map = is_object( $wp_roles ) && isset( $wp_roles->roles ) && is_array( $wp_roles->roles ) ? $wp_roles->roles : array();
	?>
	<div class="<?php echo esc_attr( implode( ' ', array_filter( array(
		'wrap',
		'authica-admin-wrap',
		'authica-saas-admin',
		'authica-ui-scope',
		'authica-saas-page',
		'authica-saas-page--login-methods',
		$skip_preload ? 'authica-dashboard-ready' : 'authica-dashboard-preload',
		'authica-saas-page--demo',
		'is-free',
	) ) ) ); ?>">

		<div class="authica-login-methods-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Login Methods', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle', array( 'authica-login-methods-pagehead__subtitle' ) ) ); ?>"><?php esc_html_e( 'Preview Social Login, Passkeys, and Magic Links in one place.', 'authica' ); ?></p>
				<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-login-methods-pagehead__callout' ) ) ); ?>
			</div>
			<div class="authica-login-methods-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-login-methods-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( $authica_documentation_url ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-login-methods-back-button' ) ) ); ?>" href="<?php echo esc_url( $back_url ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

			<?php if ( ! $skip_preload ) : ?>
		<script>
		(function(){
			var markReady = function(){
				var root = document.querySelector('.wrap.authica-saas-admin.authica-ui-scope.authica-saas-page--login-methods');
				if (!root) {
					return;
				}
				root.classList.remove('authica-dashboard-preload');
				root.classList.add('authica-dashboard-ready');
			};
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function(){
					window.requestAnimationFrame(function(){
						window.requestAnimationFrame(markReady);
					});
				});
			} else {
				window.requestAnimationFrame(function(){
					window.requestAnimationFrame(markReady);
				});
			}
		})();
		</script>
		<?php endif; ?>

		<div class="authica-login-methods-tabs-row">
			<nav class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-login-methods-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-tabs-lock-width="103" data-authica-ui-token="authica-ui-tabs-46" style="--authica-ui-tabs-item-min-width:103px;" aria-label="<?php echo esc_attr__( 'Login Methods tabs', 'authica' ); ?>">
				<a class="authica-ui-tabs__item<?php echo ( 'social-login' === $active_tab ) ? ' authica-is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'tab' => 'social-login', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" aria-current="<?php echo ( 'social-login' === $active_tab ) ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'Social Login', 'authica' ); ?></span></a>
				<a class="authica-ui-tabs__item<?php echo ( 'passkeys' === $active_tab ) ? ' authica-is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'tab' => 'passkeys', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" aria-current="<?php echo ( 'passkeys' === $active_tab ) ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'Passkeys', 'authica' ); ?></span></a>
				<a class="authica-ui-tabs__item<?php echo ( 'magic-links' === $active_tab ) ? ' authica-is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'tab' => 'magic-links', 'authica_skip_preload' => '1' ), $page_base ) ); ?>" aria-current="<?php echo ( 'magic-links' === $active_tab ) ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'Magic Links', 'authica' ); ?></span></a>
			</nav>
		</div>


<div class="authica-saas-stack authica-login-methods-stack">
	<?php
	$provider_picker_options = array( 'all' => __( 'Show all providers', 'authica' ) );
	foreach ( $catalog as $provider_key => $provider_def ) {
		$provider_picker_options[ (string) $provider_key ] = (string) $provider_def['label'];
	}
	?>
	<?php if ( 'social-login' === $active_tab ) : ?>
		<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-login-methods-card', 'authica-login-methods-card--demo' ) ) ); ?>">
			<div class="authica-ui-card__body">
				<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Social Login', 'authica' ); ?></h2>

				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-card__intro' ) ) ); ?>"><?php esc_html_e( 'Offer fast sign-in with trusted providers and control account creation for new provider users.', 'authica' ); ?></p>
				<table class="form-table authica-login-methods-form-table" role="presentation">
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Enable Social Login', 'authica' ); ?></span></th><td><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => __( 'Enable Social Login', 'authica' ), 'screen_reader' => true ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Show provider icons below the login button', 'authica' ); ?></span></div><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>"><?php esc_html_e( 'Icons appear only when Social Login is enabled and at least one provider is configured and switched on.', 'authica' ); ?></p></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Allow account creation', 'authica' ); ?></span></th><td><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => __( 'Allow account creation', 'authica' ), 'screen_reader' => true ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Create a WordPress user if the email does not exist', 'authica' ); ?></span></div><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>"><?php esc_html_e( 'If disabled, users must already have a matching account.', 'authica' ); ?></p></td></tr>
					<tr>
						<th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Providers', 'authica' ); ?></span></th>
						<td>
							<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-card__intro', 'authica-login-methods-card__intro--tight', 'authica-login-methods-provider-copy' ) ) ); ?>"><?php esc_html_e( 'Enable the providers you want, then paste the OAuth Client ID and Client Secret from each provider dashboard.', 'authica' ); ?><br /><?php esc_html_e( 'Use the dropdown to focus on one provider at a time instead of showing all provider settings at once.', 'authica' ); ?></p>
							<div class="authica-login-methods-provider-picker-wrap"><?php authica_ui_render_selectbox( array( 'id' => 'authica-social-provider-picker', 'name' => 'authica_social_provider_picker', 'current' => 'google', 'options' => $provider_picker_options, 'include_native_select' => true, 'wrapper_classes' => array( 'authica-login-methods-provider-picker-selectbox' ), 'menu_id' => 'authica-social-provider-picker-menu-demo' ) ); ?></div>
						</td>
					</tr>
				</table>
				<table class="form-table authica-login-methods-form-table authica-login-methods-provider-table" role="presentation">
					<?php foreach ( $catalog as $key => $def ) : ?>
						<?php $label = (string) $def['label']; $cb = authica_social_login_placeholder_callback_url( (string) $key ); ?>
						<tr class="authica-social-provider-row" data-provider-key="<?php echo esc_attr( (string) $key ); ?>" data-provider-enabled="0"<?php echo ( 'google' !== (string) $key ) ? ' style="display:none;"' : ''; ?>>
							<th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label', 'authica-login-methods-field-label--empty' ) ) ); ?>"></span></th>
							<td>
								<div class="authica-login-methods-toggle-row authica-login-methods-toggle-row--provider">
									<?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => $label, 'screen_reader' => true ) ); ?>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-toggle-row__text' ) ) ); ?>"><?php echo esc_html( $label ); ?></span>
								</div>
								<div class="authica-login-methods-provider-fields"><?php authica_login_methods_render_textbox( array( 'disabled' => true, 'placeholder' => __( 'Client ID', 'authica' ) ) ); ?><?php if ( 'apple' === $key ) : ?><?php authica_login_methods_render_textbox( array( 'disabled' => true, 'placeholder' => __( 'Team ID', 'authica' ) ) ); ?><?php authica_login_methods_render_textbox( array( 'disabled' => true, 'placeholder' => __( 'Key ID', 'authica' ) ) ); ?><?php authica_login_methods_render_textarea( array( 'disabled' => true, 'rows' => 6, 'placeholder' => __( 'Private Key (.p8)', 'authica' ) ) ); ?><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>"><?php esc_html_e( 'Apple requires a signed JWT client secret. Paste your .p8 private key exactly as provided by Apple.', 'authica' ); ?></p><?php else : ?><?php authica_login_methods_render_textbox( array( 'type' => 'password', 'disabled' => true, 'placeholder' => ( 'x' === $key ) ? __( 'Client Secret (optional)', 'authica' ) : __( 'Client Secret', 'authica' ) ) ); ?><?php endif; ?></div>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>"><span class="authica-login-methods-help-label"><?php esc_html_e( 'Callback / Redirect URI:', 'authica' ); ?></span> <code><?php echo esc_html( $cb ); ?></code></p>
								<?php if ( ! empty( $def['setup_url'] ) ) : ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>">
										<span class="authica-login-methods-help-label"><?php esc_html_e( 'Where to get Client ID & Secret:', 'authica' ); ?></span>
										<a class="authica-login-methods-inline-link" href="<?php echo esc_url( (string) $def['setup_url'] ); ?>" target="_blank" rel="noopener noreferrer">
											<?php
											$setup_label = ! empty( $def['setup_label'] ) ? (string) $def['setup_label'] : (string) $label;
											/* translators: %s: social provider setup destination label. */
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
		</section>
	<?php elseif ( 'passkeys' === $active_tab ) : ?>
		<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-login-methods-card', 'authica-login-methods-card--demo' ) ) ); ?>">
			<div class="authica-ui-card__body">
				<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Passkeys', 'authica' ); ?></h2>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-card__intro' ) ) ); ?>"><?php esc_html_e( 'Prepare passwordless sign-in with passkey enrollment, device management, and fallback rules.', 'authica' ); ?></p>
				<table class="form-table authica-login-methods-form-table" role="presentation">
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Enable Passkeys', 'authica' ); ?></span></th><td><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => __( 'Enable Passkeys', 'authica' ), 'screen_reader' => true ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Show Passkeys as a login method in Authica', 'authica' ); ?></span></div></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Show Passkey button', 'authica' ); ?></span></th><td><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => true, 'text' => __( 'Show Passkey button', 'authica' ), 'screen_reader' => true ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Display a dedicated “Sign in with Passkey” button on the login form', 'authica' ); ?></span></div></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Allow multiple devices', 'authica' ); ?></span></th><td><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => true, 'text' => __( 'Allow multiple devices', 'authica' ), 'screen_reader' => true ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Let each user register more than one passkey device', 'authica' ); ?></span></div></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Enrollment safeguards', 'authica' ); ?></span></th><td><div class="authica-login-methods-option-stack"><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => __( 'Require verified email before passkey enrollment', 'authica' ) ) ); ?></div><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => true, 'text' => __( 'Require recent password confirmation before adding or removing devices', 'authica' ) ) ); ?></div></div></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Fallback methods', 'authica' ); ?></span></th><td><div class="authica-login-methods-option-stack"><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => true, 'text' => __( 'Allow password fallback after passkey enrollment', 'authica' ) ) ); ?></div><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => true, 'text' => __( 'Allow Magic Links as a recovery fallback', 'authica' ) ) ); ?></div></div></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Roles allowed', 'authica' ); ?></span></th><td><div class="authica-login-methods-role-checklist"><?php foreach ( $role_map as $role_key => $role_data ) : ?><div class="authica-login-methods-role-option"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => in_array( (string) $role_key, array( 'administrator', 'editor' ), true ), 'text' => translate_user_role( (string) $role_data['name'] ) ) ); ?></div><?php endforeach; ?></div></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Roles required', 'authica' ); ?></span></th><td><div class="authica-login-methods-role-checklist"><?php foreach ( $role_map as $role_key => $role_data ) : ?><div class="authica-login-methods-role-option"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => 'administrator' === (string) $role_key, 'text' => translate_user_role( (string) $role_data['name'] ) ) ); ?></div><?php endforeach; ?></div></td></tr>
					<tr class="authica-login-methods-row--enrollment-grace"><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Enrollment grace period', 'authica' ); ?></span></th><td><div class="authica-login-methods-inline-control"><?php authica_ui_render_numberbox( array( 'value' => '14', 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-numberbox', 'authica-login-methods-numberbox--short' ) ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-inline-unit' ) ) ); ?>"><?php esc_html_e( 'days', 'authica' ); ?></span></div></td></tr>
				</table>
			</div>
		</section>
	<?php else : ?>
		<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-login-methods-card', 'authica-login-methods-card--demo' ) ) ); ?>">
			<div class="authica-ui-card__body">
				<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Magic Links', 'authica' ); ?></h2>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-card__intro' ) ) ); ?>"><?php esc_html_e( 'Generate passwordless sign-in links for selected users and control default policy, validity, and per-user overrides.', 'authica' ); ?></p>
				<table class="form-table authica-login-methods-form-table" role="presentation">
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Enable Magic Links', 'authica' ); ?></span></th><td><div class="authica-login-methods-toggle-row"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'checked' => true, 'text' => __( 'Enable Magic Links', 'authica' ), 'screen_reader' => true ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-toggle-row__text' ) ) ); ?>"><?php esc_html_e( 'Allow passwordless sign-in links for selected users', 'authica' ); ?></span></div><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>"><?php esc_html_e( 'Links are generated from the table below. Default policy and validity can be overridden per user.', 'authica' ); ?></p></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Default link policy', 'authica' ); ?></span></th><td><?php authica_ui_render_selectbox( array( 'current' => 'one_time', 'options' => array( 'one_time' => __( 'One-time (single use)', 'authica' ), 'multi_use' => __( 'Multi-use (reusable until expiry)', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-selectbox', 'authica-auto-login-default-policy' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-auto-login-mode-menu-demo' ) ); ?><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>"><?php esc_html_e( 'One-time links are invalidated after a successful login. Multi-use links can be used repeatedly until they expire or you generate a new one.', 'authica' ); ?></p></td></tr>
					<tr><th scope="row"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-field-label' ) ) ); ?>"><?php esc_html_e( 'Default link validity', 'authica' ); ?></span></th><td><div class="authica-login-methods-inline-control"><?php authica_ui_render_numberbox( array( 'value' => '15', 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-numberbox', 'authica-auto-login-default-validity' ) ) ); ?><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-inline-unit' ) ) ); ?>"><?php esc_html_e( 'days', 'authica' ); ?></span></div><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-field-help' ) ) ); ?>"><?php esc_html_e( 'Set to 0 for never expires (multi-use only). One-time links always expire.', 'authica' ); ?></p></td></tr>
				</table>
				<div class="authica-login-methods-section-head authica-login-methods-section-head--top-gap"><h3 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-login-methods-section-title' ) ) ); ?>"><?php esc_html_e( 'Enabled users', 'authica' ); ?></h3></div>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-login-methods-card__intro', 'authica-login-methods-card__intro--tight' ) ) ); ?>"><?php esc_html_e( 'Enable selected users and generate a sign-in link when you need passwordless access.', 'authica' ); ?></p>
				<div class="authica-login-methods-disabled-region authica-is-disabled" aria-disabled="true">
					<div class="authica-login-methods-toolbar authica-ipr-toolbar authica-ipr-toolbar--top authica-ui-elements-button-scope authica-is-disabled" data-table="authica-auto-login-table-demo" aria-disabled="true"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-ipr-btn' ) ) ); ?>" disabled aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-plus"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span></button><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-ipr-btn' ) ) ); ?>" disabled aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-trash"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span></button><div class="authica-login-methods-userselect-wrap"><?php authica_ui_render_selectbox( array( 'current' => '0', 'options' => array( '0' => __( 'Select a user…', 'authica' ), '1' => __( 'Olivia Carter — olivia@example.com', 'authica' ), '2' => __( 'Noah Bennett — noah@example.com', 'authica' ), '3' => __( 'Support Team — support@example.com', 'authica' ), '4' => __( 'Store Manager — store@example.com', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-userselect' ), 'menu_id' => 'authica-auto-login-userselect-menu-demo' ) ); ?></div></div>
					<div class="authica-ui-table-shell authica-login-methods-table-shell authica-login-methods-table-shell--disabled authica-is-disabled" aria-disabled="true"><table id="authica-auto-login-table-demo" class="authica-ui-table authica-auto-login-table authica-is-disabled"><thead><tr><th class="authica-login-methods-col-check"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => __( 'Select all', 'authica' ), 'screen_reader' => true ) ); ?></th><th class="authica-login-methods-col-user"><?php esc_html_e( 'User', 'authica' ); ?></th><th class="authica-login-methods-col-policy"><?php esc_html_e( 'Policy', 'authica' ); ?></th><th class="authica-login-methods-col-days"><?php esc_html_e( 'Days', 'authica' ); ?></th><th class="authica-login-methods-col-current"><?php esc_html_e( 'Current link', 'authica' ); ?></th><th class="authica-login-methods-col-expires"><?php esc_html_e( 'Expires', 'authica' ); ?></th><th class="authica-login-methods-col-last"><?php esc_html_e( 'Last used', 'authica' ); ?></th><th class="authica-login-methods-col-actions"><?php esc_html_e( 'Actions', 'authica' ); ?></th></tr></thead><tbody><tr><td class="authica-login-methods-col-check"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => __( 'Select user', 'authica' ), 'screen_reader' => true ) ); ?></td><td><strong class="authica-login-methods-user-name"><?php esc_html_e( 'Olivia Carter', 'authica' ); ?></strong><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-user-email' ) ) ); ?>">olivia@example.com</span></td><td><?php authica_ui_render_selectbox( array( 'current' => 'one_time', 'options' => array( 'one_time' => __( 'One-time', 'authica' ), 'multi_use' => __( 'Multi-use', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-table-selectbox' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-demo-policy-1' ) ); ?></td><td><?php authica_ui_render_numberbox( array( 'value' => '7', 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-table-numberbox' ) ) ); ?></td><td><?php esc_html_e( 'One-time', 'authica' ); ?></td><td>Mar 14, 2026 9:30 am</td><td>—</td><td class="authica-login-methods-action-menu-cell"><div class="authica-ui-control-shell authica-ui-menu-demo authica-ui-select-demo authica-login-methods-action-menu authica-is-disabled" data-authica-ui-dropdown data-authica-ui-menu-popup="1" data-authica-ui-dropdown-fixed="1" data-authica-ui-popup-align="right" data-authica-ui-token="authica-ui-menu-button-30-disabled"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-menu-button-30-disabled', array( 'authica-ui-dropdown-trigger' ) ) ); ?>" title="<?php esc_attr_e( 'Actions', 'authica' ); ?>" aria-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>" aria-haspopup="menu" aria-expanded="false" disabled aria-disabled="true"><span class="authica-ui-menu-btn__line"></span><span class="authica-ui-menu-btn__line"></span><span class="authica-ui-menu-btn__line"></span></button><div class="authica-ui-select-demo__menu authica-login-methods-actions-menu" role="menu" hidden><button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option" role="menuitem" disabled aria-disabled="true" tabindex="-1"><?php esc_html_e( 'Generate link', 'authica' ); ?></button><button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option authica-ui-menu-demo__option--danger" role="menuitem" disabled aria-disabled="true" tabindex="-1"><?php esc_html_e( 'Delete link', 'authica' ); ?></button></div></div></td></tr><tr><td class="authica-login-methods-col-check"><?php authica_login_methods_render_checkbox( array( 'disabled' => true, 'text' => __( 'Select user', 'authica' ), 'screen_reader' => true ) ); ?></td><td><strong class="authica-login-methods-user-name"><?php esc_html_e( 'Noah Bennett', 'authica' ); ?></strong><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-login-methods-user-email' ) ) ); ?>">noah@example.com</span></td><td><?php authica_ui_render_selectbox( array( 'current' => 'multi_use', 'options' => array( 'one_time' => __( 'One-time', 'authica' ), 'multi_use' => __( 'Multi-use', 'authica' ) ), 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-table-selectbox' ), 'wrapper_data_attr' => 'data-authica-ui-dropdown-fixed', 'menu_id' => 'authica-demo-policy-2' ) ); ?></td><td><?php authica_ui_render_numberbox( array( 'value' => '30', 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-table-numberbox' ) ) ); ?></td><td><?php esc_html_e( 'Multi-use', 'authica' ); ?></td><td>Apr 6, 2026 4:00 pm</td><td><span class="authica-login-methods-datetime"><span class="authica-login-methods-datetime__date">Mar 8, 2026</span><span class="authica-login-methods-datetime__time">6:42 pm</span></span></td><td class="authica-login-methods-action-menu-cell"><div class="authica-ui-control-shell authica-ui-menu-demo authica-ui-select-demo authica-login-methods-action-menu authica-is-disabled" data-authica-ui-dropdown data-authica-ui-menu-popup="1" data-authica-ui-dropdown-fixed="1" data-authica-ui-popup-align="right" data-authica-ui-token="authica-ui-menu-button-30-disabled"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-menu-button-30-disabled', array( 'authica-ui-dropdown-trigger' ) ) ); ?>" title="<?php esc_attr_e( 'Actions', 'authica' ); ?>" aria-label="<?php esc_attr_e( 'Actions', 'authica' ); ?>" aria-haspopup="menu" aria-expanded="false" disabled aria-disabled="true"><span class="authica-ui-menu-btn__line"></span><span class="authica-ui-menu-btn__line"></span><span class="authica-ui-menu-btn__line"></span></button><div class="authica-ui-select-demo__menu authica-login-methods-actions-menu" role="menu" hidden><button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option" role="menuitem" disabled aria-disabled="true" tabindex="-1"><?php esc_html_e( 'Generate link', 'authica' ); ?></button><button type="button" class="authica-ui-select-demo__option authica-ui-menu-demo__option authica-ui-menu-demo__option--danger" role="menuitem" disabled aria-disabled="true" tabindex="-1"><?php esc_html_e( 'Delete link', 'authica' ); ?></button></div></div></td></tr></tbody></table></div>
					<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom authica-login-methods-toolbar authica-ui-elements-button-scope authica-is-disabled" data-table="authica-auto-login-table-demo" aria-disabled="true"><div class="authica-ipr-toolbar__right" data-table="authica-auto-login-table-demo"><label class="authica-login-methods-pagesize-wrap"><span class="authica-ipr-pagesize-label"><?php esc_html_e( 'Show', 'authica' ); ?></span><?php authica_ui_render_selectbox( array( 'current' => '50', 'options' => array( '10' => '10', '20' => '20', '50' => '50', '100' => '100' ), 'disabled' => true, 'wrapper_classes' => array( 'authica-login-methods-pagesize-select' ), 'menu_id' => 'authica-demo-pagesize' ) ); ?></label><div class="authica-ipr-nav"><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-ipr-prev' ) ) ); ?>" disabled aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button><span class="authica-ipr-pageinfo">1/1</span><button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-ipr-next' ) ) ); ?>" disabled aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button></div></div></div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</div>


		<div class="authica-login-methods-cta authica-ui-elements-button-scope authica-ui-cta-pair">
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-login-methods-demo-cta-button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span></a>
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-login-methods-demo-cta-button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span><span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span></a>
		</div>
	</div>
	<?php
}
