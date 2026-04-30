<?php
/**
 * Authica – Hide WP Login (Free Placeholder)
 * Visual-only page for WordPress.org build.
 * - No settings registered
 * - No rewrites or login hooks
 * - No saves or side effects
 * - All controls disabled
 * - Upgrade button links to pricing page
 */

defined( 'ABSPATH' ) || exit;

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! function_exists( 'authica_hide_login_demo_using_pretty_permalinks' ) ) {
	function authica_hide_login_demo_using_pretty_permalinks(): bool {
		return (string) get_option( 'permalink_structure', '' ) !== '';
	}
}

if ( ! function_exists( 'authica_hide_login_demo_public_slug' ) ) {
	function authica_hide_login_demo_public_slug(): string {
		return 'authica';
	}
}

if ( ! function_exists( 'authica_hide_login_demo_login_base_url' ) ) {
	function authica_hide_login_demo_login_base_url(): string {
		$preview_id = function_exists( 'authica_preview_page_id' )
			? authica_preview_page_id()
			: (int) get_option( 'authica_preview_page_id', 0 );

		if ( $preview_id > 0 ) {
			$permalink = get_permalink( $preview_id );
			if ( is_string( $permalink ) && $permalink !== '' ) {
				return $permalink;
			}
		}

		if ( authica_hide_login_demo_using_pretty_permalinks() ) {
			return user_trailingslashit( home_url( '/' . authica_hide_login_demo_public_slug() ) );
		}

		return add_query_arg( 'authica_login', '1', home_url( '/' ) );
	}
}

if ( ! function_exists( 'authica_hide_login_get_page_options' ) ) {
	/**
	 * Build shared page dropdown options.
	 *
	 * @return array<string, string>
	 */
	function authica_hide_login_get_page_options(): array {
		$options = array(
			'0' => __( '— Select a page —', 'authica' ),
		);

		$pages = get_pages(
			array(
				'sort_column' => 'menu_order,post_title',
				'sort_order'  => 'ASC',
			)
		);

		foreach ( $pages as $page ) {
			if ( ! isset( $page->ID, $page->post_title ) ) {
				continue;
			}

			$title = (string) $page->post_title;
			if ( '' === $title ) {
				$title = sprintf(
					/* translators: %d: page ID. */
					__( '(no title) #%d', 'authica' ),
					(int) $page->ID
				);
			}

			$options[ (string) $page->ID ] = $title;
		}

		return $options;
	}
}

if ( ! function_exists( 'authica_hide_login_render_selectbox' ) ) {
	/**
	 * Render Hide WP Login selectbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Selectbox args.
	 */
	function authica_hide_login_render_selectbox( array $args ): void {
		$disabled            = ! empty( $args['disabled'] );
		$args['token_class'] = $disabled ? 'authica-ui-selectbox-30-disabled' : 'authica-ui-selectbox-30';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_selectbox( $args );
	}
}

// Register Hide WP Login under Authica (keeps it accessible by direct URL).
add_action( 'admin_menu', function () {
	add_submenu_page(
		'authica',
		__( 'Hide WP Login', 'authica' ),
		__( 'Hide WP Login', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
		'manage_options',
		'authica-hide-login',
		'authica_hide_login_demo_render'
	);
}, 20 );

// Hide the submenu link in the left menu UI (do NOT use remove_submenu_page — it breaks access).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>
		#adminmenu a[href="admin.php?page=authica-hide-login"] { display:none !important; }
	</style>';
} );

add_action( 'admin_enqueue_scripts', 'authica_hide_login_demo_admin_enqueue' );

function authica_hide_login_demo_admin_enqueue( $hook ) {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-hide-login' ) ) {
		return;
	}

	$style_rel   = 'includes/demo/authica-hide-login.css';
	$style_path  = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url   = plugin_dir_url( AUTHICA_FILE ) . $style_rel;
	$script_rel  = 'includes/demo/authica-hide-login.js';
	$script_path = plugin_dir_path( AUTHICA_FILE ) . $script_rel;
	$script_url  = plugin_dir_url( AUTHICA_FILE ) . $script_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-hide-login-demo', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-hide-login-demo', $script_url, array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );
	}
}

if ( ! function_exists( 'authica_hide_login_demo_render' ) ) {
	function authica_hide_login_demo_render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$is_pretty = authica_hide_login_demo_using_pretty_permalinks();

		$public_slug = authica_hide_login_demo_public_slug();

		$base_ui         = authica_hide_login_demo_login_base_url();
		$base_ui_display = untrailingslashit( $base_ui );
		$login_url    = add_query_arg( 'show', 'login', $base_ui );
		$ui_login     = add_query_arg( 'show', 'login', $base_ui );
		$ui_register  = add_query_arg( 'show', 'register', $base_ui );
		$ui_lostpass  = add_query_arg( 'show', 'lostpass', $base_ui );
		$recovery_url = site_url( 'wp-login.php?authica-recovery=XXXXXXXXXXXXXXX', 'login' );

		$demo_enabled = false;
		$demo_mode    = '404';
		$demo_page_id = '0';
		$page_options = authica_hide_login_get_page_options();

		$wrapper_classes = array(
			'wrap',
			'authica-admin-wrap',
			'authica-saas-admin',
			'authica-ui-scope',
			'authica-saas-page',
			'authica-saas-page--hide-login',
			'authica-dashboard-preload',
			'authica-saas-page--demo',
			'is-free',
		);
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
			<div class="authica-hide-login-pagehead">
				<div class="authica-saas-pagehead__text">
					<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Hide WP Login', 'authica' ); ?></h1>
					<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle', array( 'authica-hide-login-pagehead__subtitle' ) ) ); ?>">
						<?php esc_html_e( 'Hide WP Login blocks direct access to wp-login.php and logged-out wp-admin redirects. Choose whether blocked requests should return a stealthy 404 or redirect to a custom page.', 'authica' ); ?>
					</p>
					<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-hide-login-pagehead__callout' ) ) ); ?>
				</div>
				<div class="authica-hide-login-pagehead__actions authica-ui-elements-button-scope">
					<a
						class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-hide-login-documentation-button' ) ) ); ?>"
						href="<?php echo esc_url( 'https://authica.net/hide-wp-login/' ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						draggable="false"
					>
						<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
					</a>
					<a
						class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-hide-login-back-button' ) ) ); ?>"
						href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>"
						aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Back', 'authica' ); ?>"
						draggable="false"
					>
						<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
					</a>
				</div>
			</div>

			<div class="authica-hide-login-stack">
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-hide-login-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-hide-login-form">
							<div class="authica-hide-login-field authica-hide-login-field--toggle">
								<div class="authica-hide-login-field__label-wrap">
									<label for="authica_hide_login_enabled_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-hide-login-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Hide Login', 'authica' ); ?></label>
								</div>
								<div class="authica-hide-login-field__control">
									<label class="<?php echo esc_attr( authica_ui_token_class( $demo_enabled ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-hide-login-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $demo_enabled ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled' ); ?>">
										<input type="checkbox" id="authica_hide_login_enabled_demo" disabled aria-disabled="true" />
										<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
										<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable Hide Login', 'authica' ); ?></span>
									</label>
								</div>
							</div>

							<div class="authica-hide-login-field">
								<div class="authica-hide-login-field__label-wrap">
									<label for="authica_wp_login_block_mode_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-hide-login-field__label' ) ) ); ?>"><?php esc_html_e( 'When blocked, respond with', 'authica' ); ?></label>
								</div>
								<div class="authica-hide-login-field__control">
									<?php
									authica_hide_login_render_selectbox(
										array(
											'options'         => array(
												'404'  => __( 'Send 404 (recommended)', 'authica' ),
												'page' => __( 'Redirect to custom page', 'authica' ),
											),
											'current'         => $demo_mode,
											'disabled'        => true,
											'menu_id'         => 'authica-hide-login-mode-menu-demo',
											'wrapper_classes' => array( 'authica-hide-login-mode-select' ),
										)
									);
									?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-field__help' ) ) ); ?>"><?php esc_html_e( '404 is stealthier; a custom page is useful for a branded message.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-hide-login-field">
								<div class="authica-hide-login-field__label-wrap">
									<label for="authica_block_page_id_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-hide-login-field__label' ) ) ); ?>"><?php esc_html_e( 'Custom page (if selected above)', 'authica' ); ?></label>
								</div>
								<div class="authica-hide-login-field__control">
									<?php
									authica_hide_login_render_selectbox(
										array(
											'options'         => $page_options,
											'current'         => (string) $demo_page_id,
											'disabled'        => true,
											'menu_id'         => 'authica-hide-login-page-menu-demo',
											'wrapper_classes' => array( 'authica-hide-login-page-select' ),
										)
									);
									?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-field__help' ) ) ); ?>"><?php esc_html_e( 'Used only when “Redirect to custom page” is selected above.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-hide-login-field">
								<div class="authica-hide-login-field__label-wrap">
									<label for="authica_recovery_url_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-hide-login-field__label' ) ) ); ?>"><?php esc_html_e( 'Emergency Recovery URL', 'authica' ); ?></label>
								</div>
								<div class="authica-hide-login-field__control authica-hide-login-field__control--wide">
									<div class="authica-hide-login-inline-control authica-ui-elements-button-scope">
										<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled">
											<input type="text" id="authica_recovery_url_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" value="<?php echo esc_attr( $recovery_url ); ?>" readonly disabled aria-disabled="true" data-authica-ui-token="authica-ui-textbox-30-disabled" />
										</span>
										<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-hide-login-copy-button' ) ) ); ?>" disabled aria-disabled="true">
											<span class="authica-ui-btn__label"><?php esc_html_e( 'Copy', 'authica' ); ?></span>
										</button>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-field__help' ) ) ); ?>">
										<?php esc_html_e( 'Use this only if you get locked out.', 'authica' ); ?> <?php esc_html_e( 'Opening the Recovery URL in your browser temporarily unlocks wp-login.php for 10 minutes and sets a short-lived cookie (this browser only).', 'authica' ); ?><br>
										<?php esc_html_e( 'The link only works on wp-login.php; visiting it anywhere else does nothing. Do not share it publicly.', 'authica' ); ?><br>
										<?php esc_html_e( 'A new recovery code is generated whenever you enable/disable Hide Login or change the login slug.', 'authica' ); ?>
									</p>
								</div>
							</div>

							<div class="authica-hide-login-field">
								<div class="authica-hide-login-field__label-wrap">
									<label for="authica_public_login_slug_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-hide-login-field__label' ) ) ); ?>"><?php esc_html_e( 'Custom slug (Pretty permalinks only)', 'authica' ); ?></label>
								</div>
								<div class="authica-hide-login-field__control authica-hide-login-field__control--wide">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-hide-login-slug-shell authica-is-disabled">
										<input type="text" id="authica_public_login_slug_demo" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" value="<?php echo esc_attr( $public_slug ); ?>" readonly disabled aria-disabled="true" data-authica-ui-token="authica-ui-textbox-30-disabled" />
									</span>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-field__help' ) ) ); ?>">
										<?php
										echo esc_html(
											$is_pretty
												? __( 'Shown only when permalinks are Pretty. These URLs keep ?show=… for the correct view state.', 'authica' )
												: __( 'Permalinks are Plain: the slug is ignored. Use the query URLs below.', 'authica' )
										);
										?>
									</p>

									</div>
								</div>

								<div class="authica-hide-login-field authica-hide-login-final-urls-field">
								<div class="authica-hide-login-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-hide-login-field__label' ) ) ); ?>"><?php esc_html_e( 'Final URLs', 'authica' ); ?></label>
								</div>
								<div class="authica-hide-login-field__control authica-hide-login-field__control--wide">
									<div class="authica-hide-login-url-list">
										<div class="authica-hide-login-url-row">
											<span class="authica-hide-login-url-pill"><?php echo esc_html( $base_ui_display ); ?></span>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-url-row__meta' ) ) ); ?>"><?php esc_html_e( 'Login', 'authica' ); ?></span>
										</div>
										<div class="authica-hide-login-url-row">
											<span class="authica-hide-login-url-pill"><?php echo esc_html( $ui_login ); ?></span>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-url-row__meta' ) ) ); ?>"><?php esc_html_e( 'Login (show=login)', 'authica' ); ?></span>
										</div>
										<div class="authica-hide-login-url-row">
											<span class="authica-hide-login-url-pill"><?php echo esc_html( $ui_register ); ?></span>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-url-row__meta' ) ) ); ?>"><?php esc_html_e( 'Register', 'authica' ); ?></span>
										</div>
										<div class="authica-hide-login-url-row">
											<span class="authica-hide-login-url-pill"><?php echo esc_html( $ui_lostpass ); ?></span>
											<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-hide-login-url-row__meta' ) ) ); ?>"><?php esc_html_e( 'Lost Password', 'authica' ); ?></span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
			</div>


			<div class="authica-hide-login-cta authica-ui-elements-button-scope authica-ui-cta-pair">
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-hide-login-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span>
					<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span>
				</a>
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-hide-login-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span>
					<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span>
				</a>
			</div>
		</div>
		<?php
	}
}
