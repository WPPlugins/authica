<?php
defined( 'ABSPATH' ) || exit;

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

/**
 * Authica — Redirect Rules (Demo)
 * Visual-only Pro preview for the free build.
 */

if ( ! defined( 'AUTHICA_REDIRECT_SLUG' ) ) {
	define( 'AUTHICA_REDIRECT_SLUG', 'authica-redirects' );
}

if ( ! function_exists( 'authica_redirect_demo_get_editable_roles_list' ) ) {
	/**
	 * Return editable roles in a stable order.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	function authica_redirect_demo_get_editable_roles_list() {
		$roles = get_editable_roles();
		$order = array( 'administrator', 'editor', 'author', 'contributor', 'subscriber', 'customer', 'shop_manager' );

		uksort(
			$roles,
			static function ( $a, $b ) use ( $order ) {
				$ia = array_search( $a, $order, true );
				$ib = array_search( $b, $order, true );

				if ( false === $ia && false === $ib ) {
					return strcmp( $a, $b );
				}

				if ( false === $ia ) {
					return 1;
				}

				if ( false === $ib ) {
					return -1;
				}

				return $ia <=> $ib;
			}
		);

		return $roles;
	}
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Redirect Rules', 'authica' ),
			__( 'Redirect Rules', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			AUTHICA_REDIRECT_SLUG,
			'authica_redirects_demo_page'
		);
	},
	20
);

add_action(
	'admin_head',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$href = 'admin.php?page=' . rawurlencode( AUTHICA_REDIRECT_SLUG );

		echo '<style>#adminmenu a[href="' . esc_attr( $href ) . '"]{display:none !important;}</style>';
	}
);

add_action( 'admin_enqueue_scripts', 'authica_redirect_demo_admin_enqueue' );

/**
 * Enqueue Redirect Rules demo assets.
 *
 * @param string $hook Current admin hook.
 * @return void
 */
function authica_redirect_demo_admin_enqueue( $hook ) {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( AUTHICA_REDIRECT_SLUG ) ) {
		return;
	}

	$style_rel   = 'includes/demo/authica-redirect.css';
	$style_path  = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url   = plugin_dir_url( AUTHICA_FILE ) . $style_rel;
	$script_rel  = 'includes/demo/authica-redirect.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-redirect-demo', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-redirect-demo', $script_url, array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );
	}
}

/**
 * Render Redirect Rules demo page.
 *
 * @return void
 */
function authica_redirects_demo_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
	}

	$rules = get_option( 'authica_redirect_rules', array() );
	if ( ! is_array( $rules ) ) {
		$rules = array();
	}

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

	$roles_list                       = authica_redirect_demo_get_editable_roles_list();
	$respect_requested_checked        = ! empty( $rules['respect_requested'] );
	$respect_requested_checkbox_token = $respect_requested_checked ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
	$active_tab                       = sanitize_key( (string) filter_input( INPUT_GET, 'tab', FILTER_UNSAFE_RAW ) );
	$active_tab                       = $active_tab ? $active_tab : 'settings';

	if ( ! in_array( $active_tab, array( 'settings', 'roles' ), true ) ) {
		$active_tab = 'settings';
	}

	$current_page               = sanitize_key( (string) filter_input( INPUT_GET, 'page', FILTER_UNSAFE_RAW ) );
	$current_page               = $current_page ? $current_page : AUTHICA_REDIRECT_SLUG;
	$base_url                   = admin_url( 'admin.php?page=' . rawurlencode( $current_page ) );
	$authica_documentation_urls = array(
		'settings' => 'https://authica.net/redirect-settings/',
		'roles'    => 'https://authica.net/role-based-redirections/',
	);
	$authica_documentation_url  = isset( $authica_documentation_urls[ $active_tab ] ) ? $authica_documentation_urls[ $active_tab ] : $authica_documentation_urls['settings'];
	$skip_preload               = '1' === (string) filter_input( INPUT_GET, 'authica_skip_preload', FILTER_UNSAFE_RAW );

	$wrapper_classes = array(
		'wrap',
		'authica-admin-wrap',
		'authica-saas-admin',
		'authica-ui-scope',
		'authica-saas-page',
		'authica-saas-page--redirect',
		'authica-saas-page--demo',
	);

	if ( ! $skip_preload ) {
		$wrapper_classes[] = 'authica-dashboard-preload';
	}

	$wrapper_classes[] = 'is-free';
	?>
	<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
		<div class="authica-redirect-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Redirect Rules', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-redirect-pagehead__subtitle"><?php esc_html_e( 'Control where users land after login or logout. You can map roles to custom URLs, define a fallback for everyone else, and choose whether to respect a safe redirect_to parameter.', 'authica' ); ?></p>
				<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-redirect-pagehead__callout' ) ) ); ?>
			</div>
			<div class="authica-redirect-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-redirect-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( $authica_documentation_url ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-redirect-back-button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

		<div class="authica-redirect-tabs-row">
			<div class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-redirect-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-tabs-lock-width="168" data-authica-ui-token="authica-ui-tabs-46" style="--authica-ui-tabs-item-min-width:168px;">
				<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'settings', 'authica_skip_preload' => '1' ), $base_url ) ); ?>" class="authica-ui-tabs__item<?php echo 'settings' === $active_tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'settings' === $active_tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'General Settings', 'authica' ); ?></span></a>
				<a href="<?php echo esc_url( add_query_arg( array( 'tab' => 'roles', 'authica_skip_preload' => '1' ), $base_url ) ); ?>" class="authica-ui-tabs__item<?php echo 'roles' === $active_tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'roles' === $active_tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'Role-based Redirections', 'authica' ); ?></span></a>
			</div>
		</div>

		<div class="authica-redirect-stack">
			<?php if ( 'settings' === $active_tab ) : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-redirect-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-redirect-form">
							<div class="authica-redirect-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'General Redirect Settings', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-redirect-card__intro' ) ) ); ?>"><?php esc_html_e( 'Set the default login and logout destinations for your site, and optionally honor a safe redirect_to value after login.', 'authica' ); ?></p>
							</div>

							<div class="authica-redirect-field authica-redirect-field--toggle">
								<div class="authica-redirect-field__label-wrap">
									<label for="authica_respect_requested" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-redirect-field__label' ) ) ); ?>"><?php esc_html_e( 'Respect redirect_to', 'authica' ); ?></label>
								</div>
								<div class="authica-redirect-field__control">
									<div class="authica-redirect-toggle-row">
										<label class="<?php echo esc_attr( authica_ui_token_class( $respect_requested_checkbox_token, array( 'authica-redirect-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $respect_requested_checkbox_token ); ?>">
											<input type="checkbox" id="authica_respect_requested" disabled aria-disabled="true" <?php checked( $respect_requested_checked ); ?> />
											<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
											<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Respect redirect_to', 'authica' ); ?></span>
										</label>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-redirect-field__help', 'authica-redirect-field__help--inline' ) ) ); ?>"><?php esc_html_e( 'If present and same-origin, honor the requested redirect_to URL after login.', 'authica' ); ?></p>
									</div>
								</div>
							</div>

							<div class="authica-redirect-field">
								<div class="authica-redirect-field__label-wrap">
									<label for="authica_redirect_fallback" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-redirect-field__label' ) ) ); ?>"><?php esc_html_e( 'Fallback Login Redirect', 'authica' ); ?></label>
								</div>
								<div class="authica-redirect-field__control authica-redirect-field__control--wide">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
										<input type="url" id="authica_redirect_fallback" value="<?php echo esc_attr( (string) $rules['fallback'] ); ?>" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
									</span>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-redirect-field__help' ) ) ); ?>"><?php esc_html_e( 'Used if no role rule matches, or when a requested redirect is unsafe.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-redirect-field">
								<div class="authica-redirect-field__label-wrap">
									<label for="authica_redirect_logout" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-redirect-field__label' ) ) ); ?>"><?php esc_html_e( 'Logout Redirect', 'authica' ); ?></label>
								</div>
								<div class="authica-redirect-field__control authica-redirect-field__control--wide">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
										<input type="url" id="authica_redirect_logout" value="<?php echo esc_attr( (string) $rules['logout'] ); ?>" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
									</span>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-redirect-field__help' ) ) ); ?>"><?php esc_html_e( 'Where to send users after logout. Safe same-origin validation is always applied.', 'authica' ); ?></p>
								</div>
							</div>
						</div>
					</div>
				</section>
			<?php else : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-redirect-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-redirect-form">
							<div class="authica-redirect-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Role-based Login Redirects', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-redirect-card__intro' ) ) ); ?>"><?php esc_html_e( 'Assign a destination for each user role. The first matched role wins. Leave a field blank to fall back to the default login redirect in the Settings tab.', 'authica' ); ?></p>
							</div>

							<div class="authica-redirect-role-fields">
								<?php foreach ( $roles_list as $role_key => $role_data ) : ?>
									<div class="authica-redirect-field">
										<div class="authica-redirect-field__label-wrap">
											<label for="authica_byrole_<?php echo esc_attr( $role_key ); ?>" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-redirect-field__label' ) ) ); ?>"><?php echo esc_html( translate_user_role( $role_data['name'] ) ); ?></label>
										</div>
										<div class="authica-redirect-field__control authica-redirect-field__control--wide">
											<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
												<input type="url" id="authica_byrole_<?php echo esc_attr( $role_key ); ?>" value="<?php echo esc_attr( (string) ( $rules['by_role'][ $role_key ] ?? '' ) ); ?>" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
											</span>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</section>
			<?php endif; ?>
		</div>


		<div class="authica-redirect-cta authica-ui-elements-button-scope authica-ui-cta-pair">
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-redirect-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span>
			</a>
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-redirect-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span>
			</a>
		</div>
	</div>
	<?php
}
