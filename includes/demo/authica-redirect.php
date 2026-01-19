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
 * • A "Get Authica™ Pro" CTA appears beneath the cards.
 */

// -------------------------------
// Constants
// -------------------------------
if ( ! defined( 'AUTHICA_REDIRECT_SLUG' ) ) {
	define( 'AUTHICA_REDIRECT_SLUG', 'authica-redirects' );
}

// -------------------------------
// Admin Page
// -------------------------------
// Register Redirect Rules under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {
	add_submenu_page(
		'authica',
		__( 'Redirect after login / logout', 'authica' ),
		__( 'Redirect Rules (Pro)', 'authica' ), // <- show (Pro) in left menu
		'manage_options',
		AUTHICA_REDIRECT_SLUG,
		'authica_redirects_demo_page'
	);
}, 20);

// Hide the submenu entry in the left menu UI (safe: does NOT break access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$slug = defined( 'AUTHICA_REDIRECT_SLUG' ) ? AUTHICA_REDIRECT_SLUG : 'authica-redirects';
	$href = 'admin.php?page=' . rawurlencode( $slug );

	echo '<style>
		#adminmenu a[href="' . esc_attr( $href ) . '"] { display:none !important; }
	</style>';
} );


add_action( 'admin_enqueue_scripts', function( $hook ) {
	if ( $hook !== 'authica_page_' . AUTHICA_REDIRECT_SLUG ) return;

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

	// Pull current values (for preview only). Defaults are just for display.
	$rules = get_option( 'authica_redirect_rules', array() );
	if ( ! is_array( $rules ) ) $rules = array();

	$rules = array_merge(
		array(
			'respect_requested' => 1,
			'fallback'          => home_url( '/' ),
			'logout'            => home_url( '/' ),
			'by_role'           => array(),
		),
		$rules
	);

	if ( empty( $rules['by_role'] ) || ! is_array( $rules['by_role'] ) ) {
		$rules['by_role'] = array();
	}

	$roles_list = get_editable_roles();

	// Tab routing via ?tab=settings|roles
    $active_tab = sanitize_key( (string) filter_input( INPUT_GET, 'tab', FILTER_UNSAFE_RAW ) );
    $active_tab = $active_tab ? $active_tab : 'settings';

	if ( ! in_array( $active_tab, array( 'settings', 'roles' ), true ) ) {
		$active_tab = 'settings';
	}

    $current_page = sanitize_key( (string) filter_input( INPUT_GET, 'page', FILTER_UNSAFE_RAW ) );
    $current_page = $current_page ? $current_page : AUTHICA_REDIRECT_SLUG;
	$base_url     = admin_url( 'admin.php?page=' . rawurlencode( $current_page ) );
	?>
	<div class="wrap authica-saas-admin authica-saas-page authica-saas-page--demo">

		<div class="authica-saas-header authica-saas-pagehead">
			<div class="authica-saas-header__left">
				<div>
                    <h1 class="authica-saas-pagehead__title authica-saas-title--lock">
                        <?php esc_html_e( 'Redirect Rules', 'authica' ); ?>
                        <span class="dashicons dashicons-lock authica-saas-title__lock" aria-hidden="true"></span>
                    </h1>

					<p class="authica-saas-pagehead__subtitle">
						<?php esc_html_e( 'Control where users land after login or logout. You can map roles to custom URLs, define a fallback for everyone else, and choose whether to respect a safe redirect_to parameter.', 'authica' ); ?>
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
				   aria-label="<?php esc_attr_e( 'Back', 'authica' ); ?>">
					<span class="dashicons dashicons-arrow-left-alt2" aria-hidden="true"></span>
				</a>
			</div>
		</div>

		<div class="authica-saas-tabs">
			<a class="authica-saas-tab <?php echo ( 'settings' === $active_tab ) ? 'is-active' : ''; ?>"
			   href="<?php echo esc_url( add_query_arg( 'tab', 'settings', $base_url ) ); ?>">
				<?php esc_html_e( 'General Settings', 'authica' ); ?>
			</a>

			<a class="authica-saas-tab <?php echo ( 'roles' === $active_tab ) ? 'is-active' : ''; ?>"
			   href="<?php echo esc_url( add_query_arg( 'tab', 'roles', $base_url ) ); ?>">
				<?php esc_html_e( 'Role-based redirections', 'authica' ); ?>
			</a>
		</div>

		<div class="authica-saas-stack">

			<?php if ( 'settings' === $active_tab ) : ?>

				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'General redirect settings', 'authica' ); ?></h2>

					<table class="form-table authica-saas-form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="authica_respect_requested">
									<?php esc_html_e( 'Respect ?redirect_to', 'authica' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										id="authica_respect_requested"
										disabled="disabled"
										<?php checked( ! empty( $rules['respect_requested'] ) ); ?> />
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
								<input type="url"
									id="authica_redirect_fallback"
									class="regular-text authica-saas-input"
									disabled="disabled"
									value="<?php echo esc_attr( (string) ( $rules['fallback'] ?? home_url( '/' ) ) ); ?>" />
								<p class="description authica-saas-help">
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
								<input type="url"
									id="authica_redirect_logout"
									class="regular-text authica-saas-input"
									disabled="disabled"
									value="<?php echo esc_attr( (string) ( $rules['logout'] ?? home_url( '/' ) ) ); ?>" />
								<p class="description authica-saas-help">
									<?php esc_html_e( 'Where to send users after logout (safe same-origin validation applied).', 'authica' ); ?>
								</p>
							</td>
						</tr>
					</table>
				</div>

			<?php else : ?>

				<div class="authica-saas-card authica-saas-card--plain authica-saas-card--panel">
					<h2 class="authica-saas-h2"><?php esc_html_e( 'Role-based Login Redirects', 'authica' ); ?></h2>

					<table class="form-table authica-saas-form-table" role="presentation">
						<tr>
							<th scope="row">
								<?php esc_html_e( 'Per-role URLs', 'authica' ); ?>
							</th>
							<td>
								<?php foreach ( $roles_list as $role_key => $role_data ) : ?>
									<div style="margin: 10px 0;">
										<label for="authica_byrole_<?php echo esc_attr( $role_key ); ?>">
											<strong><?php echo esc_html( translate_user_role( $role_data['name'] ) ); ?></strong>
										</label><br />
										<input
											type="url"
											id="authica_byrole_<?php echo esc_attr( $role_key ); ?>"
											class="regular-text authica-saas-input"
											disabled="disabled"
											value="<?php echo esc_attr( (string) ( $rules['by_role'][ $role_key ] ?? '' ) ); ?>"
										/>
									</div>
								<?php endforeach; ?>

								<p class="description authica-saas-help">
									<?php esc_html_e( 'First matched role wins. Leave blank to fall back to the default URL in the Settings tab.', 'authica' ); ?>
								</p>
							</td>
						</tr>
					</table>
				</div>

			<?php endif; ?>

			<p class="authica-cta authica-saas-demo-cta">
				<a class="button button-primary button-hero"
				   href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>">
					<?php esc_html_e( 'Get Authica™ Pro', 'authica' ); ?>
				</a>
			</p>

		</div>
	</div>
	<?php
}
