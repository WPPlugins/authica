<?php
/**
 * Authica – Web Application Firewall (Free Demo)
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! defined( 'AUTHICA_WAF_SLUG' ) ) {
	define( 'AUTHICA_WAF_SLUG', 'authica-waf' );
}

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'authica',
			__( 'Web Application Firewall', 'authica' ),
			__( 'WAF', 'authica' ) . ' ' . __( '(Pro)', 'authica' ),
			'manage_options',
			AUTHICA_WAF_SLUG,
			'authica_waf_demo_page'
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

		echo '<style>#adminmenu a[href="admin.php?page=' . esc_attr( AUTHICA_WAF_SLUG ) . '"]{display:none !important;}</style>';
	}
);

add_action( 'admin_enqueue_scripts', 'authica_waf_demo_enqueue_assets' );

function authica_waf_demo_enqueue_assets( $hook ): void {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( AUTHICA_WAF_SLUG ) ) {
		return;
	}

	$style_path = plugin_dir_path( __FILE__ ) . 'authica-waf.css';
	$script_path = plugin_dir_path( __FILE__ ) . 'authica-waf.js';

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-waf-demo', plugin_dir_url( __FILE__ ) . 'authica-waf.css', array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}

	if ( file_exists( $script_path ) ) {
		wp_enqueue_script( 'authica-waf-demo', plugin_dir_url( __FILE__ ) . 'authica-waf.js', array( 'authica-ui-elements' ), (string) filemtime( $script_path ), true );
	}
}

if ( ! function_exists( 'authica_waf_demo_render_toggle' ) ) {
	function authica_waf_demo_render_toggle( string $label, bool $checked = true ): void {
		$token = $checked ? 'authica-ui-checkbox-30-checked-disabled' : 'authica-ui-checkbox-30-unchecked-disabled';
		?>
		<label class="<?php echo esc_attr( authica_ui_token_class( $token, array( 'authica-waf-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="<?php echo esc_attr( $token ); ?>">
			<input type="checkbox" value="1" <?php checked( $checked ); ?> disabled="disabled" aria-disabled="true" />
			<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
			<span class="authica-ui-check-control__text"><?php echo esc_html( $label ); ?></span>
		</label>
		<?php
	}
}

if ( ! function_exists( 'authica_waf_demo_render_selectbox' ) ) {
	/**
	 * @param array<string, string> $options Options.
	 */
	function authica_waf_demo_render_selectbox( string $current, array $options, string $menu_id, array $wrapper_classes = array() ): void {
		if ( function_exists( 'authica_ui_render_selectbox' ) ) {
			$classes = array_merge( array( 'authica-waf-selectbox', 'authica-is-disabled' ), array_map( 'sanitize_html_class', $wrapper_classes ) );

			authica_ui_render_selectbox(
				array(
					'token_class'           => 'authica-ui-selectbox-30-disabled',
					'current'               => $current,
					'options'               => $options,
					'menu_id'               => $menu_id,
					'include_native_select' => true,
					'disabled'              => true,
					'wrapper_classes'       => array_values( array_unique( array_filter( $classes ) ) ),
					'wrapper_data_attr'     => 'data-authica-ui-dropdown-fixed',
				)
			);
		}
	}
}

function authica_waf_demo_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
	}

	$tab = sanitize_key( (string) filter_input( INPUT_GET, 'tab', FILTER_UNSAFE_RAW ) );
	$tab = $tab ? $tab : 'rules';
	$tabs = array( 'rules', 'mode', 'exclusions', 'responses', 'stats' );

	if ( ! in_array( $tab, $tabs, true ) ) {
		$tab = 'rules';
	}

	$base_url = admin_url( 'admin.php?page=' . rawurlencode( AUTHICA_WAF_SLUG ) );
	$authica_waf_skip_preload = '1' === sanitize_key( (string) filter_input( INPUT_GET, 'authica_skip_preload', FILTER_UNSAFE_RAW ) );
	$authica_waf_page_classes = 'wrap authica-saas-admin authica-admin-wrap authica-ui-scope authica-saas-page authica-saas-page--waf is-demo';

	if ( ! $authica_waf_skip_preload ) {
		$authica_waf_page_classes .= ' authica-dashboard-preload';
	}

	$doc_urls = array(
		'rules'      => 'https://authica.net/documentation/waf-rules/',
		'mode'       => 'https://authica.net/documentation/waf-sensitivity-mode/',
		'exclusions' => 'https://authica.net/documentation/waf-exclusions/',
		'responses'  => 'https://authica.net/documentation/waf-block-responses/',
		'stats'      => 'https://authica.net/documentation/waf-statistics/',
	);
	$doc_url  = $doc_urls[ $tab ] ?? $doc_urls['rules'];
	?>
	<div class="<?php echo esc_attr( $authica_waf_page_classes ); ?>">
		<div class="authica-waf-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Web Application Firewall', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-waf-pagehead__subtitle"><?php esc_html_e( 'Pro feature preview: inspect exploit patterns, create WAF Block events, feed Recent Activities and Security Reports, trigger alerts, and optionally push blocked IPs to the IP Restriction Deny List.', 'authica' ); ?></p>
			</div>
			<div class="authica-waf-pagehead__actions authica-ui-elements-button-scope">
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-waf-documentation-button' ) ) ); ?>" href="<?php echo esc_url( $doc_url ); ?>" target="_blank" rel="noopener noreferrer" draggable="false"><span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span></a>
				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-waf-back-button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-dashboard' ) ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false"><span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span></a>
			</div>
		</div>

		<div class="authica-waf-tabs-row">
			<div class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-waf-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-tabs-lock-width="152" data-authica-ui-token="authica-ui-tabs-46" style="--authica-ui-tabs-item-min-width:152px;">
				<?php foreach ( array( 'rules' => __( 'Firewall Rules', 'authica' ), 'mode' => __( 'Sensitivity / Mode', 'authica' ), 'exclusions' => __( 'Exclusions', 'authica' ), 'responses' => __( 'Block Responses', 'authica' ), 'stats' => __( 'Statistics', 'authica' ) ) as $key => $label ) : ?>
					<a href="<?php echo esc_url( add_query_arg( array( 'tab' => $key, 'authica_skip_preload' => '1' ), $base_url ) ); ?>" class="authica-ui-tabs__item<?php echo $tab === $key ? ' authica-is-active' : ''; ?>" aria-current="<?php echo $tab === $key ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php echo esc_html( $label ); ?></span></a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="authica-waf-stack">
			<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-waf-demo-callout' ) ) ); ?>

			<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-waf-card' ) ) ); ?>">
				<div class="authica-ui-card__body">
					<?php if ( 'rules' === $tab ) : ?>
						<div class="authica-waf-card__head"><h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Firewall Rules', 'authica' ); ?></h2><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-waf-card__intro' ) ) ); ?>"><?php esc_html_e( 'Preview the request-inspection rules included with Authica Pro WAF.', 'authica' ); ?></p></div>
						<div class="authica-waf-toggle-list authica-waf-toggle-list--rules">
							<?php foreach ( array( 'Enable Web Application Firewall', 'SQL Injection', 'Cross-Site Scripting', 'Path Traversal', 'Remote Code Execution', 'Scanner / Sensitive File Probe', 'Known Malicious User-Agent' ) as $label ) : ?>
								<?php authica_waf_demo_render_toggle( $label, true ); ?>
							<?php endforeach; ?>
						</div>
					<?php elseif ( 'mode' === $tab ) : ?>
						<div class="authica-waf-card__head"><h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Sensitivity / Mode', 'authica' ); ?></h2><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-waf-card__intro' ) ) ); ?>"><?php esc_html_e( 'Block mode stops matched requests. Monitor mode records matches without interrupting traffic.', 'authica' ); ?></p></div>
						<div class="authica-waf-settings-grid">
							<div class="authica-waf-field-row authica-waf-field-row--toggle">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'Recent Activities', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control"><?php authica_waf_demo_render_toggle( __( 'Log monitor-mode matches into Recent Activities', 'authica' ), true ); ?></div>
							</div>
							<div class="authica-waf-field-row">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'WAF Mode', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control"><?php authica_waf_demo_render_selectbox( 'block', array( 'block' => __( 'Block', 'authica' ), 'monitor' => __( 'Monitor only', 'authica' ) ), 'authica-waf-demo-mode-menu', array( 'authica-waf-selectbox--compact' ) ); ?></div>
							</div>
							<div class="authica-waf-field-row">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'WAF Sensitivity', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control"><?php authica_waf_demo_render_selectbox( 'balanced', array( 'low' => __( 'Low', 'authica' ), 'balanced' => __( 'Balanced', 'authica' ), 'high' => __( 'High', 'authica' ) ), 'authica-waf-demo-sensitivity-menu', array( 'authica-waf-selectbox--compact' ) ); ?></div>
							</div>
						</div>
					<?php elseif ( 'exclusions' === $tab ) : ?>
						<div class="authica-waf-card__head"><h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Exclusions', 'authica' ); ?></h2><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-waf-card__intro' ) ) ); ?>"><?php esc_html_e( 'Trusted paths and noisy parameter names can be excluded to avoid false positives.', 'authica' ); ?></p></div>
						<div class="authica-waf-settings-grid">
							<div class="authica-waf-field-row">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'Excluded URI Patterns', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control">
									<div class="authica-ui-control-shell authica-ui-textarea-shell authica-waf-textarea-shell authica-is-disabled" data-authica-ui-resizable-textarea>
										<textarea rows="7" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textarea-70-disabled', array( 'authica-waf-textarea', 'authica-ui-body' ) ) ); ?>" data-authica-ui-token="authica-ui-textarea-70-disabled" disabled="disabled" aria-disabled="true">/wp-json/wp/v2/media*
/wp-admin/admin-ajax.php*</textarea>
									</div>
								</div>
							</div>
							<div class="authica-waf-field-row">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'Excluded Parameter Names', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-waf-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" value="authica_custom_css,authica_custom_js" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled', array( 'authica-waf-textbox' ) ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled="disabled" aria-disabled="true" /></span>
								</div>
							</div>
						</div>
					<?php elseif ( 'responses' === $tab ) : ?>
						<div class="authica-waf-card__head"><h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Block Responses', 'authica' ); ?></h2><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-waf-card__intro' ) ) ); ?>"><?php esc_html_e( 'Choose 403 or stealth 404 responses and optionally add blocked IPs to the deny list.', 'authica' ); ?></p></div>
						<div class="authica-waf-settings-grid">
							<div class="authica-waf-field-row authica-waf-field-row--toggle">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'IP Restriction', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control"><?php authica_waf_demo_render_toggle( __( 'Add blocked IPs to IP Restriction Deny List', 'authica' ), false ); ?></div>
							</div>
							<div class="authica-waf-field-row">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'HTTP Status', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control"><?php authica_waf_demo_render_selectbox( '403', array( '403' => __( '403 Forbidden', 'authica' ), '404' => __( '404 Not Found', 'authica' ) ), 'authica-waf-demo-code-menu', array( 'authica-waf-selectbox--medium' ) ); ?></div>
							</div>
							<div class="authica-waf-field-row">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'Response Format', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control"><?php authica_waf_demo_render_selectbox( 'auto', array( 'auto' => __( 'Auto', 'authica' ), 'html' => __( 'Plain text / HTML', 'authica' ), 'json' => __( 'JSON', 'authica' ) ), 'authica-waf-demo-format-menu', array( 'authica-waf-selectbox--medium' ) ); ?></div>
							</div>
							<div class="authica-waf-field-row">
								<div class="authica-waf-field__label-wrap"><span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-waf-field__label' ) ) ); ?>"><?php esc_html_e( 'Response Message', 'authica' ); ?></span></div>
								<div class="authica-waf-field__control"><span class="authica-ui-control-shell authica-ui-textbox-shell authica-waf-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled"><input type="text" value="<?php echo esc_attr__( 'Request blocked by Authica Web Application Firewall.', 'authica' ); ?>" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled', array( 'authica-waf-textbox' ) ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled="disabled" aria-disabled="true" /></span></div>
							</div>
						</div>
					<?php else : ?>
						<div class="authica-waf-card__head"><h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Statistics', 'authica' ); ?></h2><p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-waf-card__intro' ) ) ); ?>"><?php esc_html_e( 'WAF Block events are designed to feed Recent Activities, Security Reports, and configured Alerts.', 'authica' ); ?></p></div>
						<div class="authica-waf-stats"><div><span><?php esc_html_e( 'Requests checked', 'authica' ); ?></span><strong>18,420</strong></div><div><span><?php esc_html_e( 'Total blocks', 'authica' ); ?></span><strong>236</strong></div><div><span><?php esc_html_e( 'Today', 'authica' ); ?></span><strong>12</strong></div><div><span><?php esc_html_e( 'Monitor matches', 'authica' ); ?></span><strong>31</strong></div></div>
						<div class="authica-waf-rule-stats">
							<div class="authica-waf-rule-stat"><span><?php esc_html_e( 'SQL Injection', 'authica' ); ?></span><strong>48</strong></div>
							<div class="authica-waf-rule-stat"><span><?php esc_html_e( 'Cross-Site Scripting', 'authica' ); ?></span><strong>96</strong></div>
							<div class="authica-waf-rule-stat"><span><?php esc_html_e( 'Path Traversal', 'authica' ); ?></span><strong>31</strong></div>
							<div class="authica-waf-rule-stat"><span><?php esc_html_e( 'Remote Code Execution', 'authica' ); ?></span><strong>18</strong></div>
							<div class="authica-waf-rule-stat"><span><?php esc_html_e( 'Scanner / Sensitive File Probe', 'authica' ); ?></span><strong>29</strong></div>
							<div class="authica-waf-rule-stat"><span><?php esc_html_e( 'Known Malicious User-Agent', 'authica' ); ?></span><strong>14</strong></div>
						</div>
					<?php endif; ?>
				</div>
			</section>
		</div>

		<div class="authica-waf-cta authica-ui-elements-button-scope authica-ui-cta-pair">
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-waf-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span>
			</a>
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-waf-cta__button' ) ) ); ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=authica-pricing' ) ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span>
			</a>
		</div>
	</div>
	<?php
}
