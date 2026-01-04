<?php
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Authica — Redirects (Demo)
 * File: includes/demo/authica-redirect.php
 *
 * • UI mirrors Pro, but inputs are disabled and there is no Save button.
 * • No login/logout redirect hooks are registered here.
 * • Left menu shows "(Pro)".
 * • A "Get Authica™ Pro" CTA appears OUTSIDE the card (beneath the form).
 */

// -------------------------------
// Constants
// -------------------------------
if ( ! defined( 'AUTHICA_REDIRECT_SLUG' ) ) {
	define( 'AUTHICA_REDIRECT_SLUG', 'authica-redirects' );
}

// -------------------------------
// Helpers (guarded)
// -------------------------------
if ( ! function_exists( 'authica_get_editable_roles_list' ) ) {
	function authica_get_editable_roles_list() {
		$roles = get_editable_roles(); // wp-admin/includes/user.php
		$order = array( 'administrator','editor','author','contributor','subscriber','customer','shop_manager' );
		uksort( $roles, static function( $a, $b ) use ( $order ) {
			$ia = array_search( $a, $order, true );
			$ib = array_search( $b, $order, true );
			if ( $ia === false && $ib === false ) return strcmp( $a, $b );
			if ( $ia === false ) return 1;
			if ( $ib === false ) return -1;
			return $ia <=> $ib;
		});
		return $roles;
	}
}

if ( ! function_exists( 'authica_get_redirect_rules' ) ) {
	function authica_get_redirect_rules() {
		$defaults = array(
			'respect_requested' => 1,
			'fallback'          => home_url('/'),
			'logout'            => home_url('/'),
			'by_role'           => array(),
		);
		$rules = get_option( 'authica_redirect_rules', array() );
		if ( ! is_array( $rules ) ) $rules = array();
		$rules = array_merge( $defaults, $rules );
		if ( empty( $rules['by_role'] ) || ! is_array( $rules['by_role'] ) ) {
			$rules['by_role'] = array();
		}
		return $rules;
	}
}

if ( ! function_exists( 'authica_sanitize_redirect_rules' ) ) {
	function authica_sanitize_redirect_rules( $input ) {
		$roles = array_keys( authica_get_editable_roles_list() );
		$out = array(
			'respect_requested' => 0,
			'fallback'          => home_url('/'),
			'logout'            => home_url('/'),
			'by_role'           => array(),
		);
		if ( is_array( $input ) ) {
			$out['respect_requested'] = empty( $input['respect_requested'] ) ? 0 : 1;
			$out['fallback'] = isset( $input['fallback'] ) ? esc_url_raw( $input['fallback'] ) : home_url('/');
			$out['logout']   = isset( $input['logout'] )   ? esc_url_raw( $input['logout'] )   : home_url('/');
			if ( ! empty( $input['by_role'] ) && is_array( $input['by_role'] ) ) {
				foreach ( $input['by_role'] as $role_key => $url ) {
					if ( in_array( $role_key, $roles, true ) ) {
						$out['by_role'][ $role_key ] = esc_url_raw( (string) $url );
					}
				}
			}
		}
		return $out;
	}
}

// -------------------------------
// Admin Page
// -------------------------------
add_action( 'admin_menu', function () {
	add_submenu_page(
		'authica',
		__( 'Redirect after login / logout', 'authica' ),
		__( 'Redirect Rules (Pro)', 'authica' ), // <- show (Pro) in left menu
		'manage_options',
		AUTHICA_REDIRECT_SLUG,
		'authica_redirects_demo_page'
	);
});

add_action( 'admin_init', function () {
	// Register so fields can render with current values (even though disabled).
	register_setting(
		'authica_redirect_group',
		'authica_redirect_rules',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'authica_sanitize_redirect_rules',
			'default'           => array(),
		)
	);
});

add_action( 'admin_enqueue_scripts', function( $hook ) {
	if ( $hook !== 'authica_page_' . AUTHICA_REDIRECT_SLUG ) return;

	// Your existing admin CSS:
	$css_rel  = 'assets/css/admin.css';
	$css_path = plugin_dir_path( AUTHICA_FILE ) . $css_rel;
	$css_url  = plugin_dir_url( AUTHICA_FILE ) . $css_rel;
	if ( file_exists( $css_path ) ) {
		wp_enqueue_style( 'authica-admin', $css_url, array(), (string) filemtime( $css_path ) );
	}
});

function authica_redirects_demo_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
	}

	$rules       = authica_get_redirect_rules();
	$roles_list  = authica_get_editable_roles_list();

	$disabled    = ' disabled="disabled" aria-disabled="true" tabindex="-1" ';
	$upgrade_url = 'https://authica.net/pricing/'; // keep consistent with your other demos
	$is_disabled = ! empty( $disabled );
	?>
	<div class="wrap authica-admin-wrap is-free">

		<h1 style="display:flex;align-items:center;gap:.4em;margin-bottom:.4em;">
			<?php esc_html_e( 'Redirect after login / logout', 'authica' ); ?>
			<span class="dashicons dashicons-lock" aria-hidden="true"></span>
		</h1>

		<div class="authica-card authica-card--decor">
			<p class="description authica-desc-wide">
				<?php esc_html_e( 'Control where users land after login or logout. Map roles to custom URLs, define fallbacks, and optionally respect a safe redirect_to parameter.', 'authica' ); ?>
				<br>
				<strong><?php esc_html_e( 'This is a Pro feature. The UI below is a preview and disabled in the Free version.', 'authica' ); ?></strong>
			</p>
		</div>

		<form action="#" method="post" onsubmit="return false;">
			<?php // settings_fields intentionally omitted to avoid confusion in Demo ?>

			<!-- Card: General redirect settings (disabled preview) -->
			<div class="authica-card authica-card--decor">
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="authica_respect_requested">
								<?php esc_html_e( 'Respect ?redirect_to', 'authica' ); ?>
							</label>
						</th>
						<td>
							<label>
								<input
									type="checkbox"
									id="authica_respect_requested"
									name="authica_redirect_rules[respect_requested]"
									value="1"
									<?php
										checked( ! empty( $rules['respect_requested'] ) );
										disabled( $is_disabled );
									?>
								/>
								<span class="description">
									<?php esc_html_e( 'If present and same-origin, honor the requested redirect_to URL after login.', 'authica' ); ?>
								</span>
							</label>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="authica_redirect_fallback">
								<?php esc_html_e( 'Fallback Login Redirect', 'authica' ); ?>
							</label>
						</th>
						<td>
							<input
								type="url"
								id="authica_redirect_fallback"
								class="regular-text authica-input-350"
								name="authica_redirect_rules[fallback]"
								value="<?php echo esc_attr( (string) ( $rules['fallback'] ?? '' ) ); ?>"
								<?php disabled( $is_disabled ); ?>
							/>
							<p class="description">
								<?php esc_html_e( 'Used if no role rule matches (or requested redirect is unsafe).', 'authica' ); ?>
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="authica_redirect_logout">
								<?php esc_html_e( 'Logout Redirect', 'authica' ); ?>
							</label>
						</th>
						<td>
							<input
								type="url"
								id="authica_redirect_logout"
								class="regular-text authica-input-350"
								name="authica_redirect_rules[logout]"
								value="<?php echo esc_attr( (string) ( $rules['logout'] ?? '' ) ); ?>"
								<?php disabled( $is_disabled ); ?>
							/>
							<p class="description">
								<?php esc_html_e( 'Where to send users after logout (safe same-origin validation applied).', 'authica' ); ?>
							</p>
						</td>
					</tr>
				</table>
			</div>

			<!-- Card: Role-based login redirects (separate, disabled preview) -->
			<div class="authica-card authica-card--decor">
				<h2><?php esc_html_e( 'Role-based Login Redirects', 'authica' ); ?></h2>

				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<?php esc_html_e( 'Per-role URLs', 'authica' ); ?>
						</th>
						<td>
							<div class="authica-keys-flex">
								<div class="authica-keys-left">
									<?php foreach ( $roles_list as $role_key => $role_data ) : ?>
										<div style="margin:8px 0;">
											<label for="authica_byrole_<?php echo esc_attr( $role_key ); ?>">
												<strong><?php echo esc_html( translate_user_role( $role_data['name'] ) ); ?></strong>
											</label><br>
											<input
												type="url"
												id="authica_byrole_<?php echo esc_attr( $role_key ); ?>"
												class="regular-text authica-input-350"
												name="authica_redirect_rules[by_role][<?php echo esc_attr( $role_key ); ?>]"
												value="<?php echo esc_attr( (string) ( $rules['by_role'][ $role_key ] ?? '' ) ); ?>"
												<?php disabled( $is_disabled ); ?>
											/>
										</div>
									<?php endforeach; ?>
									<p class="description authica-vspace-xs">
										<?php esc_html_e( 'First matched role wins. Leave blank to fall back to the default URL above.', 'authica' ); ?>
									</p>
								</div>
							</div>
						</td>
					</tr>
				</table>
			</div>

			<!-- No Save button in demo -->
		</form>

		<p class="authica-cta" style="margin-top:16px;">
			<a class="button button-primary button-hero"
			   href="<?php echo esc_url( $upgrade_url ); ?>"
			   target="_blank" rel="noopener">
				<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
			</a>
		</p>
	</div>
	<?php
}
