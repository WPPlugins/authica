<?php
/**
 * Authica – Brute Force Protection (Demo / Free)
 *
 * UI preview only (disabled).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! function_exists( 'authica_brute_demo_render_selectbox' ) ) {
	/**
	 * Render a disabled shared UI selectbox.
	 *
	 * @param array<string, mixed> $args Selectbox args.
	 */
	function authica_brute_demo_render_selectbox( array $args ): void {
		$args['disabled']    = true;
		$args['token_class'] = 'authica-ui-selectbox-30-disabled';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_selectbox( $args );
	}
}

if ( ! function_exists( 'authica_brute_demo_render_numberbox' ) ) {
	/**
	 * Render a disabled shared UI numberbox.
	 *
	 * @param array<string, mixed> $args Numberbox args.
	 */
	function authica_brute_demo_render_numberbox( array $args ): void {
		$args['disabled']    = true;
		$args['token_class'] = 'authica-ui-numberbox-30-disabled';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		authica_ui_render_numberbox( $args );
	}
}

if ( ! function_exists( 'authica_brute_demo_render_table_checkbox' ) ) {
	/**
	 * Render a disabled UI Core checkbox for tables.
	 *
	 * @param string $input_class Input class.
	 * @param string $label       Accessible label.
	 * @param bool   $checked     Whether checkbox is checked.
	 * @return string
	 */
	function authica_brute_demo_render_table_checkbox( $input_class, $label, $checked = false ) {
		$token_class = $checked ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
		$class_attr  = function_exists( 'authica_ui_token_class' )
			? authica_ui_token_class( $token_class, array( 'authica-ipr-table-check', 'authica-is-disabled' ) )
			: 'authica-ui-check-control authica-ipr-table-check authica-is-disabled';

		ob_start();
		?>
		<label class="<?php echo esc_attr( $class_attr ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<input type="checkbox" class="<?php echo esc_attr( $input_class ); ?>" <?php checked( $checked ); ?> disabled="disabled" aria-disabled="true" aria-label="<?php echo esc_attr( $label ); ?>" />
			<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
			<span class="authica-ui-check-control__text screen-reader-text"><?php echo esc_html( $label ); ?></span>
		</label>
		<?php
		return trim( (string) ob_get_clean() );
	}
}

if ( ! function_exists( 'authica_brute_demo_render_toggle' ) ) {
	/**
	 * Render a disabled Brute toggle.
	 *
	 * @param string $label   Accessible label.
	 * @param bool   $checked Whether checked.
	 */
	function authica_brute_demo_render_toggle( $label, $checked = false ): void {
		$token_class = $checked ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
		?>
		<label class="<?php echo esc_attr( authica_ui_token_class( $token_class, array( 'authica-brute-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<input type="checkbox" disabled="disabled" aria-disabled="true" <?php checked( $checked ); ?> />
			<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
			<span class="authica-ui-check-control__text screen-reader-text"><?php echo esc_html( $label ); ?></span>
		</label>
		<?php
	}
}

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		unset( $hook );

		if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-brute' ) ) {
			return;
		}

		$style_path = plugin_dir_path( __FILE__ ) . 'authica-brute.css';
		if ( file_exists( $style_path ) ) {
			wp_enqueue_style(
				'authica-brute-demo',
				plugin_dir_url( __FILE__ ) . 'authica-brute.css',
				array( 'authica-ui-elements' ),
				filemtime( $style_path )
			);
		}

		$script_path = plugin_dir_path( __FILE__ ) . 'authica-brute.js';
		if ( file_exists( $script_path ) ) {
			wp_enqueue_script(
				'authica-brute-demo',
				plugin_dir_url( __FILE__ ) . 'authica-brute.js',
				array( 'authica-ui-elements' ),
				filemtime( $script_path ),
				true
			);
		}
	}
);

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Brute Force Protection', 'authica' ),
			__( 'Brute Force', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			'authica-brute',
			'authica_brute_demo_page'
		);
	}
);

add_action(
	'admin_head',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		echo '<style>
			#adminmenu a[href="admin.php?page=authica-brute"] { display:none !important; }
		</style>';
	}
);

if ( ! function_exists( 'authica_brute_demo_get_preview_page_count' ) ) {
	/**
	 * Get preview page count.
	 *
	 * @param int $items_count Number of items.
	 * @param int $page_size   Preview page size.
	 * @return int
	 */
	function authica_brute_demo_get_preview_page_count( $items_count, $page_size = 50 ) {
		$items_count = max( 0, (int) $items_count );
		$page_size   = max( 1, (int) $page_size );

		return max( 1, (int) ceil( $items_count / $page_size ) );
	}
}

if ( ! function_exists( 'authica_brute_demo_page' ) ) {
	/**
	 * Render the Brute Force Protection demo page.
	 */
	function authica_brute_demo_page() {
		/* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'brute';
		if ( ! in_array( $tab, array( 'brute', 'stealth', 'hardening', 'username' ), true ) ) {
			$tab = 'brute';
		}

		/* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
		$skip_preload = isset( $_GET['authica_skip_preload'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['authica_skip_preload'] ) );

		$base_url = admin_url( 'admin.php?page=authica-brute' );

		$url_brute = add_query_arg( array( 'tab' => 'brute', 'authica_skip_preload' => '1' ), $base_url );
		$url_stealth = add_query_arg( array( 'tab' => 'stealth', 'authica_skip_preload' => '1' ), $base_url );
		$url_hardening = add_query_arg( array( 'tab' => 'hardening', 'authica_skip_preload' => '1' ), $base_url );
		$url_username = add_query_arg( array( 'tab' => 'username', 'authica_skip_preload' => '1' ), $base_url );

		$authica_documentation_urls = array(
			'brute'     => 'https://authica.net/brute-force/',
			'stealth'   => 'https://authica.net/brute-404/',
			'hardening' => 'https://authica.net/hardening/',
			'username'  => 'https://authica.net/username-protection/',
		);
		$authica_documentation_url  = isset( $authica_documentation_urls[ $tab ] ) ? $authica_documentation_urls[ $tab ] : $authica_documentation_urls['brute'];

		$username_lines = array( 'admin', 'administrator', 'wpadmin', 'webmaster', 'support', 'root' );
		$pagesize_options = array( '10' => '10', '50' => '50', '100' => '100', '250' => '250', '500' => '500' );

		$wrapper_classes = array(
			'wrap',
			'authica-admin-wrap',
			'authica-saas-admin',
			'authica-ui-scope',
			'authica-saas-page',
			'authica-saas-page--brute',
			'authica-saas-page--demo',
			'is-free',
		);

		if ( ! $skip_preload ) {
			$wrapper_classes[] = 'authica-dashboard-preload';
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">
			<div class="authica-brute-pagehead">
				<div class="authica-saas-pagehead__text">
					<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></h1>
					<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle', array( 'authica-brute-pagehead__subtitle' ) ) ); ?>"><?php esc_html_e( 'Configure automated blocking and stealth responses for repeated login abuse. Both features integrate with IP Restriction, so enforcement and exceptions stay centralized in one place.', 'authica' ); ?></p>
					<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-brute-pagehead__callout' ) ) ); ?>
				</div>

				<div class="authica-brute-pagehead__actions authica-ui-elements-button-scope">
					<a
						class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-brute-documentation-button' ) ) ); ?>"
						href="<?php echo esc_url( $authica_documentation_url ); ?>"
						aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
						title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						draggable="false"
					>
						<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
					</a>


					<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-brute-back-button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false">
						<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
					</a>
				</div>
			</div>

			<div class="authica-brute-tabs-row">
				<div class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-brute-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-token="authica-ui-tabs-46">
					<a href="<?php echo esc_url( $url_brute ); ?>" class="authica-ui-tabs__item<?php echo 'brute' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'brute' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-brute-tab-label--desktop"><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></span><span class="authica-brute-tab-label--mobile"><?php esc_html_e( 'Brute', 'authica' ); ?></span></span></a>
					<a href="<?php echo esc_url( $url_stealth ); ?>" class="authica-ui-tabs__item<?php echo 'stealth' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'stealth' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-brute-tab-label--desktop"><?php esc_html_e( 'Stealth 404 Protection', 'authica' ); ?></span><span class="authica-brute-tab-label--mobile"><?php esc_html_e( 'Stealth', 'authica' ); ?></span></span></a>
					<a href="<?php echo esc_url( $url_hardening ); ?>" class="authica-ui-tabs__item<?php echo 'hardening' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'hardening' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-brute-tab-label--desktop"><?php esc_html_e( 'Hardening', 'authica' ); ?></span><span class="authica-brute-tab-label--mobile"><?php esc_html_e( 'Hardening', 'authica' ); ?></span></span></a>
					<a href="<?php echo esc_url( $url_username ); ?>" class="authica-ui-tabs__item<?php echo 'username' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'username' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><span class="authica-brute-tab-label--desktop"><?php esc_html_e( 'Username Protection', 'authica' ); ?></span><span class="authica-brute-tab-label--mobile"><?php esc_html_e( 'Username', 'authica' ); ?></span></span></a>
				</div>
			</div>

			<div class="authica-brute-stack">
				<?php if ( 'brute' === $tab ) : ?>
					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-brute-card' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-brute-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Brute Force Protection', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-card__intro' ) ) ); ?>"><?php esc_html_e( 'Monitors failed login attempts by IP and automatically blocks aggressive attackers. When the number of failed attempts from the same IP exceeds your threshold within a time window, Authica adds that IP to your IP Restriction Deny List.', 'authica' ); ?></p>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Brute Force Protection', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<?php authica_brute_demo_render_toggle( __( 'Enable Brute Force Protection', 'authica' ) ); ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline', 'authica-brute-field__help--toggle-gap' ) ) ); ?>"><?php esc_html_e( 'Monitor failed logins and automatically block abusive IP addresses.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-brute-field">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Failed Attempts Threshold', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<?php authica_brute_demo_render_numberbox( array( 'id' => 'authica_brute_threshold', 'value' => '5', 'wrapper_classes' => array( 'authica-brute-numberbox' ) ) ); ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help' ) ) ); ?>"><?php esc_html_e( 'Number of failed login attempts from a single IP before it is added to the deny list.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-brute-field">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Time Window', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-inline-control">
										<?php authica_brute_demo_render_numberbox( array( 'id' => 'authica_brute_window', 'value' => '10', 'wrapper_classes' => array( 'authica-brute-numberbox' ) ) ); ?>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help' ) ) ); ?>"><?php esc_html_e( 'Time window in minutes over which failed attempts are counted per IP. Each failed attempt refreshes this window.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-brute-field">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Brute Force Duration', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-inline-control">
										<?php authica_brute_demo_render_numberbox( array( 'id' => 'authica_brute_retention_days', 'value' => '6', 'wrapper_classes' => array( 'authica-brute-numberbox' ) ) ); ?>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'hours', 'authica' ); ?></span>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help' ) ) ); ?>"><?php esc_html_e( 'Automatic IP blocks created by Brute Force Protection will be removed from the deny list after this many hours. Set to 0 to never expire these blocks. Manual entries in the deny list are never auto-removed.', 'authica' ); ?></p>
								</div>
							</div>
						</div>
					</section>

					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-brute-card', 'authica-brute-card--stats' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-brute-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Statistics', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-card__intro' ) ) ); ?>"><?php esc_html_e( 'Quick visibility into how often Brute Force Protection has blocked abusive activity.', 'authica' ); ?></p>
							</div>

							<div class="authica-brute-stats">
								<div class="authica-brute-stats__item">
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-stats__label' ) ) ); ?>"><?php esc_html_e( 'Auto-block events (lifetime)', 'authica' ); ?></span>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-stats__value' ) ) ); ?>">27</span>
								</div>
								<div class="authica-brute-stats__item">
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-stats__label' ) ) ); ?>"><?php esc_html_e( 'Unique IPs currently blocked', 'authica' ); ?></span>
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-stats__value' ) ) ); ?>">4</span>
								</div>
							</div>
						</div>
					</section>

				<?php elseif ( 'stealth' === $tab ) : ?>
					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-brute-card' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-brute-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Stealth 404 Protection', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-card__intro' ) ) ); ?>"><?php esc_html_e( 'Extra camouflage layer on top of brute force protection. Once an IP is already blocked by your deny list and keeps hitting the login page, Authica counts those blocked hits. After the Stealth threshold is reached, that IP will see a normal 404 page instead of the login form for a period of time.', 'authica' ); ?></p>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Stealth 404 Protection', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<?php authica_brute_demo_render_toggle( __( 'Enable Stealth 404 Protection', 'authica' ) ); ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline', 'authica-brute-field__help--toggle-gap' ) ) ); ?>"><?php esc_html_e( 'Serve a 404 page to IPs that keep probing the login screen while already blocked.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-brute-field">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Stealth Threshold', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-inline-control">
										<?php authica_brute_demo_render_numberbox( array( 'id' => 'authica_stealth_404_threshold', 'value' => '30', 'wrapper_classes' => array( 'authica-brute-numberbox' ) ) ); ?>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'blocked hits', 'authica' ); ?></span>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help' ) ) ); ?>"><?php esc_html_e( 'How many blocked login hits from the same IP are required before the stealth 404 response starts.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-brute-field">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Stealth 404 Duration', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-inline-control">
										<?php authica_brute_demo_render_numberbox( array( 'id' => 'authica_stealth_404_duration', 'value' => '24', 'wrapper_classes' => array( 'authica-brute-numberbox' ) ) ); ?>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-inline-control__unit' ) ) ); ?>"><?php esc_html_e( 'hours', 'authica' ); ?></span>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help' ) ) ); ?>"><?php esc_html_e( 'How long the login form should remain disguised as a normal 404 page once the stealth threshold is reached.', 'authica' ); ?></p>
								</div>
							</div>
						</div>
					</section>

				<?php elseif ( 'hardening' === $tab ) : ?>
					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-brute-card' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-brute-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'XML-RPC Hardening', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-card__intro' ) ) ); ?>"><?php esc_html_e( 'Reduce attack surface by disabling or hiding XML-RPC endpoints and hints that bots commonly abuse during password spraying, discovery, and amplification attempts.', 'authica' ); ?></p>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Disable XML-RPC completely', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-checklist">
										<div class="authica-brute-checklist__item">
											<?php authica_brute_demo_render_toggle( __( 'Disable XML-RPC completely', 'authica' ) ); ?>
											<div class="authica-brute-checklist__text">
												<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Block all requests to xmlrpc.php (recommended if unused).', 'authica' ); ?></span>
												<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline-block' ) ) ); ?>"><?php esc_html_e( 'This is the strongest option. It disables XML-RPC login methods, pingbacks, and all other XML-RPC methods by blocking the endpoint request.', 'authica' ); ?></p>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Disable XML-RPC authenticated methods', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-checklist">
										<div class="authica-brute-checklist__item">
											<?php authica_brute_demo_render_toggle( __( 'Disable XML-RPC authenticated methods', 'authica' ) ); ?>
											<div class="authica-brute-checklist__text">
												<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Disable XML-RPC methods that require a username/password.', 'authica' ); ?></span>
												<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline-block' ) ) ); ?>"><?php esc_html_e( 'Useful if you want to keep the endpoint reachable but do not want XML-RPC authentication. Ignored if “Disable XML-RPC completely” is enabled.', 'authica' ); ?></p>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Disable XML-RPC pingbacks', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-checklist">
										<div class="authica-brute-checklist__item">
											<?php authica_brute_demo_render_toggle( __( 'Disable XML-RPC pingbacks', 'authica' ) ); ?>
											<div class="authica-brute-checklist__text">
												<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Disable pingback XML-RPC methods only.', 'authica' ); ?></span>
												<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline-block' ) ) ); ?>"><?php esc_html_e( 'This keeps other XML-RPC methods available while removing the most commonly abused pingback methods. Ignored if XML-RPC is fully disabled.', 'authica' ); ?></p>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Hide XML-RPC hints', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-checklist">
										<div class="authica-brute-checklist__item">
											<?php authica_brute_demo_render_toggle( __( 'Remove X-Pingback HTTP header', 'authica' ) ); ?>
											<div class="authica-brute-checklist__text">
												<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Remove X-Pingback HTTP header.', 'authica' ); ?></span>
											</div>
										</div>
										<div class="authica-brute-checklist__item">
											<?php authica_brute_demo_render_toggle( __( 'Remove RSD discovery link', 'authica' ) ); ?>
											<div class="authica-brute-checklist__text">
												<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title' ) ); ?>"><?php esc_html_e( 'Remove RSD discovery link from page header.', 'authica' ); ?></span>
											</div>
										</div>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help' ) ) ); ?>"><?php esc_html_e( 'These do not disable XML-RPC by themselves. They only reduce exposure and discovery hints.', 'authica' ); ?></p>
								</div>
							</div>
						</div>
					</section>

				<?php else : ?>
					<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-brute-card', 'authica-brute-card--username' ) ) ); ?>">
						<div class="authica-ui-card__body">
							<div class="authica-brute-card__head">
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Username Protection', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-brute-card__intro' ) ) ); ?>"><?php esc_html_e( 'Hardens your site against username discovery and slow bot attacks that rotate IPs. Best practice: keep your public author slug and display name different from your login username.', 'authica' ); ?></p>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Username Protection', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-toggle-row">
										<?php authica_brute_demo_render_toggle( __( 'Enable Username Protection', 'authica' ) ); ?>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline' ) ) ); ?>"><?php esc_html_e( 'Enable username-focused hardening features and optional stealth responses.', 'authica' ); ?></p>
									</div>
								</div>
							</div>

							<div class="authica-brute-field">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Protected Usernames', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control authica-brute-field__control--wide">
									<div class="authica-brute-field__stack">
										<div class="authica-brute-toggle-row">
											<?php authica_brute_demo_render_toggle( __( 'Immediate Stealth 404 on protected username', 'authica' ) ); ?>
											<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline' ) ) ); ?>"><?php esc_html_e( 'If a protected username is used, immediately serve a Stealth 404 response on the first attempt.', 'authica' ); ?></p>
										</div>

										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help' ) ) ); ?>"><?php esc_html_e( 'Protected usernames (one per line). Use your admin author slug(s), common bot targets like “admin”, and any decoy names you want to trap.', 'authica' ); ?></p>

										<div class="authica-up-editor authica-is-disabled">
											<div class="authica-ipr-toolbar authica-ipr-toolbar--top authica-ui-elements-button-scope">
												<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-up-add', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-plus-alt2"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Add', 'authica' ); ?></span></button>
												<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-ipr-btn', 'authica-up-delete', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-trash"></span></span><span class="authica-ui-btn__label"><?php esc_html_e( 'Delete', 'authica' ); ?></span></button>
											</div>

											<div class="authica-brute-table-shell authica-ui-table-shell authica-is-disabled">
												<table id="authica-up-table" class="authica-ui-table authica-ipr-table authica-ipr-table--allow authica-is-disabled">
													<thead>
														<tr>
															<th class="authica-ipr-col-check"><?php echo authica_brute_demo_render_table_checkbox( 'authica-up-check-all', __( 'Select all', 'authica' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup. ?></th>
															<th><?php esc_html_e( 'Username', 'authica' ); ?></th>
														</tr>
													</thead>
													<tbody>
														<?php foreach ( $username_lines as $username_line ) : ?>
															<tr>
																<td class="authica-ipr-col-check"><?php echo authica_brute_demo_render_table_checkbox( 'authica-up-row-check', __( 'Select row', 'authica' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper returns escaped checkbox markup. ?></td>
																<td data-colname="<?php echo esc_attr__( 'Username', 'authica' ); ?>">
																	<div class="authica-ipr-ipfield">
																		<span class="authica-ui-control-shell authica-ui-textbox-shell authica-ipr-table-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
																			<input type="text" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled', array( 'authica-ipr-input', 'authica-deny-input', 'authica-ipr-table-textbox' ) ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" value="<?php echo esc_attr( $username_line ); ?>" autocomplete="off" disabled="disabled" aria-disabled="true" />
																		</span>
																	</div>
																</td>
															</tr>
														<?php endforeach; ?>
													</tbody>
												</table>
											</div>

											<div class="authica-ipr-toolbar authica-ipr-toolbar--bottom">
												<div class="authica-ipr-toolbar__right">
													<label class="authica-ipr-pagesize-wrap">
														<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pagesize-label' ) ) ); ?>"><?php esc_html_e( 'Show', 'authica' ); ?></span>
														<?php authica_brute_demo_render_selectbox( array( 'options' => $pagesize_options, 'current' => '50', 'include_native_select' => true, 'native_select_class' => 'authica-up-pagesize', 'menu_id' => 'authica-brute-usernames-pagesize-menu-demo', 'wrapper_classes' => array( 'authica-ipr-pagesize-select' ) ) ); ?>
													</label>
													<div class="authica-ipr-nav authica-ui-elements-button-scope">
														<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-up-prev', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Previous', 'authica' ); ?></span></button>
														<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-ipr-pageinfo', 'authica-up-pageinfo' ) ) ); ?>">1/<?php echo esc_html( authica_brute_demo_get_preview_page_count( count( $username_lines ), 50 ) ); ?></span>
														<button type="button" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-up-next', 'authica-is-disabled' ) ) ); ?>" disabled="disabled" aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Next', 'authica' ); ?></span></button>
													</div>
												</div>
											</div>

											<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-ipr-tip' ) ) ); ?>"><?php esc_html_e( 'Tip: Paste multiple lines into a row and the editor will split them into separate entries.', 'authica' ); ?></p>
										</div>
									</div>
								</div>
							</div>

							<div class="authica-brute-field authica-brute-field--toggle">
								<div class="authica-brute-field__label-wrap">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-brute-field__label' ) ) ); ?>"><?php esc_html_e( 'Block Author Enumeration', 'authica' ); ?></label>
								</div>
								<div class="authica-brute-field__control">
									<div class="authica-brute-toggle-row">
										<?php authica_brute_demo_render_toggle( __( 'Block Author Enumeration', 'authica' ) ); ?>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-brute-field__help', 'authica-brute-field__help--inline', 'authica-brute-field__help--author' ) ) ); ?>"><?php esc_html_e( 'Block /?author= enumeration and prevent author archive pages from revealing user slugs.', 'authica' ); ?></p>
									</div>
								</div>
							</div>
						</div>
					</section>
				<?php endif; ?>
			</div>


			<div class="authica-brute-cta authica-ui-elements-button-scope authica-ui-cta-pair">
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-brute-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span>
					<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span>
				</a>
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-brute-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span>
					<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span>
				</a>
			</div>
		</div>
		<?php
	}
}
