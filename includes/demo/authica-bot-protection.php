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

$authica_ui_dev_library = dirname( __DIR__ ) . '/ui-core/authica-ui-library.php';
if ( file_exists( $authica_ui_dev_library ) ) {
	require_once $authica_ui_dev_library;
}

if ( ! function_exists( 'authica_is_pro_active' ) ) {
	function authica_is_pro_active(): bool {
		return defined( 'AUTHICA_PRO_ACTIVE' ) && AUTHICA_PRO_ACTIVE;
	}
}

if ( ! function_exists( 'authica_bot_protection_render_selectbox' ) ) {
	/**
	 * Render Bot Protection selectbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Selectbox args.
	 */
	function authica_bot_protection_render_selectbox( array $args ): void {
		static $dropdown_index = 0;

		$disabled              = ! empty( $args['disabled'] );
		$token_class           = $disabled ? 'authica-ui-selectbox-30-disabled' : 'authica-ui-selectbox-30';
		$options               = isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : array();
		$current               = isset( $args['current'] ) ? (string) $args['current'] : '';
		$name                  = isset( $args['name'] ) ? (string) $args['name'] : '';
		$input_id              = isset( $args['id'] ) ? sanitize_html_class( (string) $args['id'] ) : '';
		$button_label          = isset( $args['button_label'] ) ? (string) $args['button_label'] : '';
		$extra_wrapper_classes = isset( $args['wrapper_classes'] ) && is_array( $args['wrapper_classes'] ) ? $args['wrapper_classes'] : array();

		if ( isset( $args['menu_id'] ) && '' !== (string) $args['menu_id'] ) {
			$menu_id = sanitize_html_class( (string) $args['menu_id'] );
		} else {
			$dropdown_index++;
			$menu_id = 'authica-bot-protection-select-menu-' . $dropdown_index;
		}

		foreach ( $options as $option_value => $option_label ) {
			if ( (string) $option_value === $current ) {
				$button_label = (string) $option_label;
				break;
			}
		}

		if ( '' === $button_label && ! empty( $options ) ) {
			$first_label  = reset( $options );
			$button_label = is_string( $first_label ) ? $first_label : '';
		}

		$wrapper_classes = array_merge(
			array( 'authica-ui-control-shell', 'authica-ui-select-demo', 'authica-is-disabled' ),
			$extra_wrapper_classes
		);
		$wrapper_classes = array_values( array_unique( array_filter( array_map( 'trim', $wrapper_classes ) ) ) );
		$button_classes  = authica_ui_token_class( $token_class, array( 'authica-is-disabled' ) );
		?>
		<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>" data-authica-ui-dropdown data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>">
			<select name="<?php echo esc_attr( $name ); ?>" class="authica-ui-select-native"<?php echo '' !== $input_id ? ' id="' . esc_attr( $input_id ) . '"' : ''; ?> disabled="disabled" aria-disabled="true">
				<?php foreach ( $options as $option_value => $option_label ) : ?>
					<option value="<?php echo esc_attr( (string) $option_value ); ?>" <?php selected( $current, (string) $option_value ); ?>><?php echo esc_html( (string) $option_label ); ?></option>
				<?php endforeach; ?>
			</select>
			<button
				type="button"
				class="<?php echo esc_attr( $button_classes ); ?>"
				data-authica-ui-token="<?php echo esc_attr( $token_class ); ?>"
				aria-label="<?php echo esc_attr( $button_label ); ?>"
				aria-haspopup="listbox"
				aria-expanded="false"
				aria-controls="<?php echo esc_attr( $menu_id ); ?>"
				disabled="disabled"
				aria-disabled="true"
				tabindex="-1"
			>
				<span class="authica-ui-selectbox__value"><?php echo esc_html( $button_label ); ?></span>
				<span class="authica-ui-selectbox__arrow" aria-hidden="true"></span>
			</button>
			<div class="authica-ui-select-demo__menu" id="<?php echo esc_attr( $menu_id ); ?>" role="listbox" hidden>
				<?php foreach ( $options as $option_value => $option_label ) : ?>
					<button type="button" class="authica-ui-select-demo__option<?php echo ( (string) $option_value === $current ) ? ' authica-is-selected' : ''; ?>" role="option" aria-selected="<?php echo ( (string) $option_value === $current ) ? 'true' : 'false'; ?>" data-value="<?php echo esc_attr( (string) $option_value ); ?>" disabled="disabled" aria-disabled="true" tabindex="-1"><?php echo esc_html( (string) $option_label ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'authica_bot_protection_render_numberbox' ) ) {
	/**
	 * Render Bot Protection numberbox via shared UI Core.
	 *
	 * @param array<string, mixed> $args Numberbox args.
	 */
	function authica_bot_protection_render_numberbox( array $args ): void {
		$args['disabled']    = true;
		$args['token_class'] = 'authica-ui-numberbox-30-disabled';

		if ( empty( $args['wrapper_classes'] ) || ! is_array( $args['wrapper_classes'] ) ) {
			$args['wrapper_classes'] = array();
		}

		$args['wrapper_classes'][] = 'authica-bot-protection-numberbox';

		authica_ui_render_numberbox( $args );
	}
}

if ( ! function_exists( 'authica_bot_protection_render_pill_button' ) ) {
	/**
	 * Render Bot Protection utility button/link.
	 *
	 * @param array<string, mixed> $args Button args.
	 */
	function authica_bot_protection_render_pill_button( array $args ): void {
		$tag           = isset( $args['tag'] ) ? strtolower( (string) $args['tag'] ) : 'button';
		$tag           = in_array( $tag, array( 'a', 'button', 'span' ), true ) ? $tag : 'button';
		$variant       = isset( $args['variant'] ) && 'primary' === (string) $args['variant'] ? 'primary' : 'secondary';
		$disabled      = ! empty( $args['disabled'] );
		$size          = isset( $args['size'] ) && '46' === (string) $args['size'] ? '46' : '30';
		$token         = 'primary' === $variant ? 'authica-ui-button-primary-' . $size : 'authica-ui-button-secondary-' . $size;
		if ( $disabled ) {
			$token .= '-disabled';
		}
		$label         = isset( $args['label'] ) ? (string) $args['label'] : '';
		$id            = isset( $args['id'] ) ? (string) $args['id'] : '';
		$href          = isset( $args['href'] ) ? (string) $args['href'] : '';
		$target        = isset( $args['target'] ) ? (string) $args['target'] : '';
		$rel           = isset( $args['rel'] ) ? (string) $args['rel'] : '';
		$name          = isset( $args['name'] ) ? (string) $args['name'] : '';
		$value         = isset( $args['value'] ) ? (string) $args['value'] : '';
		$type          = isset( $args['type'] ) ? (string) $args['type'] : 'button';
		$title         = isset( $args['title'] ) ? (string) $args['title'] : '';
		$aria_label    = isset( $args['aria_label'] ) ? (string) $args['aria_label'] : '';
		$extra_classes = isset( $args['extra_classes'] ) && is_array( $args['extra_classes'] ) ? $args['extra_classes'] : array();
		$data_attrs    = isset( $args['data_attrs'] ) && is_array( $args['data_attrs'] ) ? $args['data_attrs'] : array();

		$classes = array_merge(
			array( 'authica-bot-protection-pill-button' ),
			$extra_classes
		);

		$class_attr = authica_ui_token_class( $token, $classes );

		$attr = '';
		if ( '' !== $id ) {
			$attr .= ' id="' . esc_attr( $id ) . '"';
		}
		if ( '' !== $title ) {
			$attr .= ' title="' . esc_attr( $title ) . '"';
		}
		if ( '' !== $aria_label ) {
			$attr .= ' aria-label="' . esc_attr( $aria_label ) . '"';
		}
		$attr .= ' class="' . esc_attr( $class_attr ) . '"';
		$attr .= ' data-authica-ui-token="' . esc_attr( $token ) . '"';

		foreach ( $data_attrs as $data_name => $data_value ) {
			$attr .= ' data-' . esc_attr( sanitize_key( (string) $data_name ) ) . '="' . esc_attr( (string) $data_value ) . '"';
		}

		if ( 'a' === $tag ) {
			$attr .= ' href="' . esc_url( $href ) . '"';
			if ( '' !== $target ) {
				$attr .= ' target="' . esc_attr( $target ) . '"';
			}
			if ( '' !== $rel ) {
				$attr .= ' rel="' . esc_attr( $rel ) . '"';
			}
			if ( $disabled ) {
				$attr .= ' aria-disabled="true"';
			}
		} elseif ( 'button' === $tag ) {
			$attr .= ' type="' . esc_attr( $type ) . '"';
			if ( '' !== $name ) {
				$attr .= ' name="' . esc_attr( $name ) . '"';
			}
			if ( '' !== $value ) {
				$attr .= ' value="' . esc_attr( $value ) . '"';
			}
			if ( $disabled ) {
				$attr .= ' disabled="disabled" aria-disabled="true"';
			}
		}

		printf( '<%1$s%2$s><span class="authica-ui-btn__label">%3$s</span></%1$s>', esc_html( $tag ), $attr, esc_html( $label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}


// Register Bot Protection under Authica (keeps it accessible by direct URL).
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

// Hide the submenu link in the left menu UI (do NOT remove_submenu_page).
add_action( 'admin_head', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<style>#adminmenu a[href="admin.php?page=authica-captcha"] { display:none !important; }</style>';
} );

add_action( 'admin_enqueue_scripts', 'authica_bot_protection_demo_admin_enqueue' );

function authica_bot_protection_demo_admin_enqueue( $hook ) {
	unset( $hook );

	if ( ! function_exists( 'authica_is_admin_plugin_page' ) || ! authica_is_admin_plugin_page( 'authica-captcha' ) ) {
		return;
	}

	$style_rel  = 'includes/demo/authica-bot-protection.css';
	$style_path = plugin_dir_path( AUTHICA_FILE ) . $style_rel;
	$style_url  = plugin_dir_url( AUTHICA_FILE ) . $style_rel;

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'authica-bot-protection-demo', $style_url, array( 'authica-ui-elements' ), (string) filemtime( $style_path ) );
	}
}

function authica_captcha_page() {
	$page_base   = admin_url( 'admin.php?page=authica-captcha' );
	$pricing_url = admin_url( 'admin.php?page=authica-pricing' );
	$back_url    = admin_url( 'admin.php?page=authica-dashboard' );

	/* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- demo UI only */
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'turnstile';

	if ( 'settings' === $tab ) {
		$tab = 'turnstile';
	}
	if ( ! in_array( $tab, array( 'turnstile', 'geo', 'analytics' ), true ) ) {
		$tab = 'turnstile';
	}

	$authica_referrer   = wp_get_referer();
	$authica_tab_referrer = is_string( $authica_referrer ) && false !== strpos( $authica_referrer, 'page=authica-captcha' );

	$turnstile_url              = add_query_arg( 'tab', 'turnstile', $page_base );
	$geo_url                    = add_query_arg( 'tab', 'geo', $page_base );
	$analytics_url              = add_query_arg( 'tab', 'analytics', $page_base );
	$authica_documentation_urls = array(
		'turnstile' => 'https://authica.net/turnstile/',
		'geo'       => 'https://authica.net/geo-access/',
		'analytics' => 'https://authica.net/turnstile-analytics/',
	);
	$authica_documentation_url  = isset( $authica_documentation_urls[ $tab ] ) ? $authica_documentation_urls[ $tab ] : $authica_documentation_urls['turnstile'];

	$demo_site_key         = '0x4AAAAAABxxxxxxxxxxxxxxxxxx';
	$demo_secret_key       = '••••••••••••••••••••••••••••••••';
	$demo_geo_codes        = 'US, CA, GB';
	$demo_theme            = 'light';
	$demo_size             = 100;
	$demo_geo_mode         = 'allow';
	$demo_geo_scope        = 'login';
	$demo_geo_unknown      = 'block';
	$demo_geo_response     = '403';
	$demo_range_days       = '7';
	$demo_cache_minutes    = '30';
	$authica_keys_scale    = 1.0;
	$login_path            = (string) wp_parse_url( site_url( 'wp-login.php', 'login' ), PHP_URL_PATH );
	$login_path            = $login_path !== '' ? ( '/' . ltrim( $login_path, '/' ) ) : '/wp-login.php';
	$wpadmin_base          = (string) wp_parse_url( admin_url( '/' ), PHP_URL_PATH );
	$wpadmin_base          = $wpadmin_base !== '' ? ( '/' . ltrim( $wpadmin_base, '/' ) ) : '/wp-admin/';
	$wpadmin_base          = rtrim( $wpadmin_base, '/' );
	$set                   = '{"US" "CA" "GB"}';
	$scope_expr            = '(http.request.uri.path eq "' . $login_path . '")';
	$cond                  = '(not (ip.src.country in ' . $set . ')) and ip.src.country ne "XX"';
	$demo_cf_expr          = $scope_expr . ' and ' . $cond;
	$turnstile_theme_options = array(
		'light' => __( 'Light', 'authica' ),
		'dark'  => __( 'Dark', 'authica' ),
		'auto'  => __( 'Auto', 'authica' ),
	);
	$geo_mode_options = array(
		'allow' => __( 'Allow selected countries (block all others)', 'authica' ),
		'block' => __( 'Block selected countries (allow all others)', 'authica' ),
	);
	$geo_scope_options = array(
		'login'   => __( 'Login / Registration / Password reset', 'authica' ),
		'wpadmin' => __( 'WP Admin (/wp-admin)', 'authica' ),
		'site'    => __( 'Whole site', 'authica' ),
	);
	$geo_unknown_options = array(
		'allow' => __( 'Allow', 'authica' ),
		'block' => __( 'Block', 'authica' ),
	);
	$geo_response_options = array(
		'403'      => __( '403 Forbidden', 'authica' ),
		'404'      => __( '404 Not Found (Stealth)', 'authica' ),
		'redirect' => __( 'Redirect to URL', 'authica' ),
	);

	?>
	<div class="<?php echo esc_attr( implode( ' ', array(
		'wrap',
		'authica-admin-wrap',
		'authica-saas-admin',
		'authica-ui-scope',
		'authica-saas-page',
		'authica-saas-page--bot-protection',
		$authica_tab_referrer ? '' : 'authica-dashboard-preload',
		'authica-saas-page--demo',
		'is-free',
	) ) ); ?>">
		<div class="authica-bot-protection-pagehead">
			<div class="authica-saas-pagehead__text">
				<h1 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-title' ) ); ?>"><?php esc_html_e( 'Turnstile & Edge Security', 'authica' ); ?></h1>
				<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-page-subtitle' ) ); ?> authica-bot-protection-pagehead__subtitle"><?php esc_html_e( 'Cloudflare Turnstile helps protect your login, registration, and password reset forms from bots and automated abuse.', 'authica' ); ?></p>
				<?php authica_ui_render_callout( array( 'extra_classes' => array( 'authica-bot-protection-pagehead__callout' ) ) ); ?>
			</div>
			<div class="authica-bot-protection-pagehead__actions authica-ui-elements-button-scope">
				<a
					class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-primary-30', array( 'authica-bot-protection-documentation-button' ) ) ); ?>"
					href="<?php echo esc_url( $authica_documentation_url ); ?>"
					aria-label="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					title="<?php echo esc_attr__( 'Documentation', 'authica' ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					draggable="false"
				>
					<span class="authica-ui-btn__label"><?php esc_html_e( 'Documentation', 'authica' ); ?></span>
				</a>

				<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30', array( 'authica-bot-protection-back-button' ) ) ); ?>" href="<?php echo esc_url( $back_url ); ?>" aria-label="<?php echo esc_attr__( 'Back', 'authica' ); ?>" title="<?php echo esc_attr__( 'Back', 'authica' ); ?>" draggable="false">
					<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
				</a>
			</div>
		</div>

		<div class="authica-bot-protection-tabs-row">
			<div class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-tabs-46', array( 'authica-bot-protection-tabs' ) ) ); ?>" data-authica-ui-tabs data-authica-ui-tabs-lock-width="103" data-authica-ui-token="authica-ui-tabs-46" style="--authica-ui-tabs-item-min-width:103px;">
			<a href="<?php echo esc_url( $turnstile_url ); ?>" class="authica-ui-tabs__item<?php echo 'turnstile' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'turnstile' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'Turnstile', 'authica' ); ?></span></a>
			<a href="<?php echo esc_url( $geo_url ); ?>" class="authica-ui-tabs__item<?php echo 'geo' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'geo' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'Geo Access', 'authica' ); ?></span></a>
			<a href="<?php echo esc_url( $analytics_url ); ?>" class="authica-ui-tabs__item<?php echo 'analytics' === $tab ? ' authica-is-active' : ''; ?>" aria-current="<?php echo 'analytics' === $tab ? 'page' : 'false'; ?>"><span class="authica-ui-tabs__label"><?php esc_html_e( 'Analytics', 'authica' ); ?></span></a>
			</div>
		</div>

		<div class="authica-bot-protection-stack">
			<?php if ( 'turnstile' === $tab ) : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-bot-protection-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-bot-protection-card__head">
							<div>
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Cloudflare Turnstile', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-bot-protection-card__intro' ) ) ); ?>"><?php esc_html_e( 'Enter your Turnstile site key and secret, then select appearance.', 'authica' ); ?></p>
							</div>
							<div class="authica-bot-protection-card__utility">
								<?php authica_bot_protection_render_pill_button( array( 'tag' => 'a', 'variant' => 'secondary', 'label' => __( 'Cloudflare Docs', 'authica' ), 'href' => 'https://www.cloudflare.com/products/turnstile/', 'target' => '_blank', 'rel' => 'noopener noreferrer', 'extra_classes' => array( 'authica-bot-protection-pill-button--link' ) ) ); ?>
							</div>
						</div>

						<div class="authica-bot-protection-form">
							<div class="authica-bot-protection-field authica-bot-protection-field--toggle">
								<div class="authica-bot-protection-field__label-wrap">
									<label for="authica_bot_protection_enabled" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Bot Protection', 'authica' ); ?></label>
								</div>
								<div class="authica-bot-protection-field__control">
									<div class="authica-bot-protection-toggle-row">
										<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-bot-protection-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
											<input type="checkbox" id="authica_bot_protection_enabled" disabled aria-disabled="true" />
											<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
											<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable Bot Protection', 'authica' ); ?></span>
										</label>
										<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help', 'authica-bot-protection-field__help--inline' ) ) ); ?>"><?php esc_html_e( 'Require Turnstile verification for login, register, and lost password forms.', 'authica' ); ?></p>
									</div>
								</div>
							</div>

							<div class="authica-bot-protection-field authica-bot-protection-field--copy">
								<div class="authica-bot-protection-field__label-wrap">
									<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Turnstile Mode', 'authica' ); ?></span>
								</div>
								<div class="authica-bot-protection-field__control">
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-bot-protection-field__copy' ) ) ); ?>"><?php esc_html_e( 'In your Cloudflare Turnstile dashboard, this site’s widget can be set to Managed, Non-interactive, or Invisible. Authica works with all three modes. If you switch modes, Cloudflare may take a minute or two to propagate the change.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap">
									<label for="authica_turnstile_site_key" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Turnstile Site Key', 'authica' ); ?></label>
								</div>
								<div class="authica-bot-protection-field__control">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
										<input type="text" id="authica_turnstile_site_key" value="<?php echo esc_attr( $demo_site_key ); ?>" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
									</span>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'Find your site key in your Cloudflare dashboard.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap">
									<label for="authica_turnstile_secret_key" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Turnstile Secret Key', 'authica' ); ?></label>
								</div>
								<div class="authica-bot-protection-field__control">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
										<input type="password" id="authica_turnstile_secret_key" value="<?php echo esc_attr( $demo_secret_key ); ?>" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
									</span>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'Your secret key is used for server-side verification. Keep it safe.', 'authica' ); ?></p>
									<div class="authica-bot-protection-inline-tools authica-ui-elements-button-scope">
										<button type="button" id="authica-check-keys" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-secondary-30-disabled', array( 'authica-bot-protection-check-button', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-button-secondary-30-disabled" disabled aria-disabled="true"><span class="authica-ui-btn__label"><?php esc_html_e( 'Check keys', 'authica' ); ?></span></button>
										<span class="authica-check-result"><?php esc_html_e( 'Demo only', 'authica' ); ?></span>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'Press "Check keys" to render a non-interactive Turnstile widget and validate this Site Key + Secret Key pair.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap">
									<label for="authica_turnstile_theme" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Theme', 'authica' ); ?></label>
								</div>
								<div class="authica-bot-protection-field__control">
									<?php authica_bot_protection_render_selectbox( array( 'id' => 'authica_turnstile_theme', 'name' => 'authica_turnstile_theme', 'options' => $turnstile_theme_options, 'current' => $demo_theme, 'menu_id' => 'authica-turnstile-theme-menu', 'wrapper_classes' => array( 'authica-bot-protection-selectbox--theme' ), 'disabled' => true ) ); ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'Choose widget color to match your site’s appearance.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field authica-bot-protection-field--size">
								<div class="authica-bot-protection-field__label-wrap">
									<label for="authica_turnstile_size" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Captcha Size', 'authica' ); ?></label>
								</div>
								<div class="authica-bot-protection-field__control">
									<div class="authica-turnstile-preview-block">
										<div id="authica-keys-scale-outer" class="authica-turnstile-preview-shell" data-theme="light" style="width: <?php echo esc_attr( (string) ceil( 300 * $authica_keys_scale ) ); ?>px; height: <?php echo esc_attr( (string) ceil( 64 * $authica_keys_scale ) ); ?>px;">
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
									<?php
									if ( function_exists( 'authica_ui_render_slider' ) ) {
										authica_ui_render_slider(
											array(
												'token_class'     => 'authica-ui-slider-30-disabled',
												'disabled'        => true,
												'label'           => __( 'ADJUST WIDGET SCALE', 'authica' ),
												'value'           => $demo_size,
												'min'             => 70,
												'max'             => 120,
												'step'            => 1,
												'id'              => 'authica_turnstile_size',
												'name'            => 'authica_turnstile_size',
												'wrapper_classes' => array( 'authica-bot-protection-slider' ),
											)
										);
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</section>

			<?php elseif ( 'geo' === $tab ) : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-bot-protection-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-bot-protection-card__head">
							<div>
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Geo Access Control', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-bot-protection-card__intro' ) ) ); ?>"><?php esc_html_e( 'Limit access by visitor country (ISO codes like US, CA, GB). Works only when your site is behind Cloudflare proxy (orange cloud).', 'authica' ); ?></p>
							</div>
							<div class="authica-bot-protection-card__utility">
								<?php authica_bot_protection_render_pill_button( array( 'tag' => 'a', 'variant' => 'secondary', 'label' => __( 'Open Cloudflare Custom Rules', 'authica' ), 'href' => 'https://dash.cloudflare.com/?to=/%3Aaccount/%3Azone/security/security-rules', 'target' => '_blank', 'rel' => 'noopener noreferrer', 'extra_classes' => array( 'authica-bot-protection-pill-button--link' ) ) ); ?>
							</div>
						</div>

						<div class="authica-bot-protection-form">
							<div class="authica-bot-protection-field authica-bot-protection-field--toggle authica-bot-protection-field--toggle-top">
								<div class="authica-bot-protection-field__label-wrap">
									<label for="authica_geo_access_enabled" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Geo Access', 'authica' ); ?></label>
								</div>
								<div class="authica-bot-protection-field__control">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-bot-protection-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
										<input type="checkbox" id="authica_geo_access_enabled" disabled aria-disabled="true" />
										<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
										<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable Geo Access', 'authica' ); ?></span>
									</label>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'When enabled, Authica enforces this locally in WordPress. Cloudflare rules are separate and will still run at the edge.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_geo_access_mode" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Mode', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<?php authica_bot_protection_render_selectbox( array( 'id' => 'authica_geo_access_mode', 'name' => 'authica_geo_access_mode', 'options' => $geo_mode_options, 'current' => $demo_geo_mode, 'menu_id' => 'authica-geo-mode-menu', 'wrapper_classes' => array( 'authica-bot-protection-selectbox--wide' ), 'disabled' => true ) ); ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'Choose whether your list is an allow list or a block list.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_geo_access_scope" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Apply to', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<?php authica_bot_protection_render_selectbox( array( 'id' => 'authica_geo_access_scope', 'name' => 'authica_geo_access_scope', 'options' => $geo_scope_options, 'current' => $demo_geo_scope, 'menu_id' => 'authica-geo-scope-menu', 'wrapper_classes' => array( 'authica-bot-protection-selectbox--wide' ), 'disabled' => true ) ); ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'Controls which paths your Geo Access rule targets.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_geo_access_countries_text" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Country codes', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<div class="authica-ui-control-shell authica-ui-textarea-shell authica-bot-protection-textarea-shell authica-is-disabled">
										<textarea id="authica_geo_access_countries_text" rows="3" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textarea-70-disabled', array( 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-textarea-70-disabled" disabled aria-disabled="true"><?php echo esc_textarea( $demo_geo_codes ); ?></textarea>
									</div>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>">
										<?php
										printf(
											/* translators: 1: opening link tag, 2: closing link tag */
											esc_html__( 'Use %1$sISO 3166-1 alpha-2 country codes%2$s, comma/space separated.', 'authica' ),
											'<a href="https://developers.cloudflare.com/fundamentals/reference/http-request-headers/#cf-ipcountry" target="_blank" rel="noopener noreferrer">',
											'</a>'
										);
										?>
									</p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_geo_access_unknown" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'If country is unknown', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<?php authica_bot_protection_render_selectbox( array( 'id' => 'authica_geo_access_unknown', 'name' => 'authica_geo_access_unknown', 'options' => $geo_unknown_options, 'current' => $demo_geo_unknown, 'menu_id' => 'authica-geo-unknown-menu', 'wrapper_classes' => array( 'authica-bot-protection-selectbox--small' ), 'disabled' => true ) ); ?>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'Cloudflare often reports unknown country as "XX". Authica treats missing or invalid country as unknown too.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_geo_access_response" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Response', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<?php authica_bot_protection_render_selectbox( array( 'id' => 'authica_geo_access_response', 'name' => 'authica_geo_access_response', 'options' => $geo_response_options, 'current' => $demo_geo_response, 'menu_id' => 'authica-geo-response-menu', 'wrapper_classes' => array( 'authica-bot-protection-selectbox--medium' ), 'disabled' => true ) ); ?>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_geo_access_redirect_url" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Redirect URL', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
										<input type="url" id="authica_geo_access_redirect_url" value="https://example.com/" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
									</span>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica-geo-expression" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Cloudflare rule expression', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<div class="authica-ui-control-shell authica-ui-textarea-shell authica-bot-protection-textarea-shell authica-is-disabled">
										<textarea id="authica-geo-expression" rows="4" readonly class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textarea-70-disabled', array( 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-textarea-70-disabled" disabled aria-disabled="true"><?php echo esc_textarea( $demo_cf_expr ); ?></textarea>
									</div>
								</div>
							</div>

							<div class="authica-bot-protection-form__actions authica-ui-elements-button-scope">
								<?php authica_bot_protection_render_pill_button( array( 'tag' => 'button', 'variant' => 'secondary', 'size' => '46', 'label' => __( 'Check / Copy', 'authica' ), 'id' => 'authica-geo-copy-btn', 'type' => 'button', 'disabled' => true, 'extra_classes' => array( 'authica-is-disabled' ) ) ); ?>
								<span class="authica-check-result"><?php esc_html_e( 'Demo only', 'authica' ); ?></span>
							</div>
						</div>
					</div>
				</section>

			<?php else : ?>
				<section class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-regular', array( 'authica-bot-protection-card' ) ) ); ?>">
					<div class="authica-ui-card__body">
						<div class="authica-bot-protection-card__head">
							<div>
								<h2 class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-ui-card__title' ) ) ); ?>"><?php esc_html_e( 'Turnstile Analytics', 'authica' ); ?></h2>
								<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body', array( 'authica-bot-protection-card__intro' ) ) ); ?>"><?php esc_html_e( 'Enable real Turnstile analytics pulled from Cloudflare (GraphQL). This uses an Account API token created in your Cloudflare user profile.', 'authica' ); ?></p>
							</div>
							<div class="authica-bot-protection-card__utility">
								<?php authica_bot_protection_render_pill_button( array( 'tag' => 'a', 'variant' => 'secondary', 'label' => __( 'API Tokens', 'authica' ), 'href' => 'https://dash.cloudflare.com/profile/api-tokens', 'target' => '_blank', 'rel' => 'noopener noreferrer', 'extra_classes' => array( 'authica-bot-protection-pill-button--link' ) ) ); ?>
							</div>
						</div>

						<div class="authica-bot-protection-form">
							<div class="authica-bot-protection-field authica-bot-protection-field--toggle authica-bot-protection-field--toggle-top">
								<div class="authica-bot-protection-field__label-wrap">
									<label for="authica_turnstile_analytics_enabled" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Enable Turnstile Analytics', 'authica' ); ?></label>
								</div>
								<div class="authica-bot-protection-field__control">
									<label class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-checkbox-30-unchecked-disabled', array( 'authica-bot-protection-toggle', 'authica-is-disabled' ) ) ); ?>" data-authica-ui-token="authica-ui-checkbox-30-unchecked-disabled">
										<input type="checkbox" id="authica_turnstile_analytics_enabled" disabled aria-disabled="true" />
										<span class="authica-ui-check-control__switch" aria-hidden="true"><span class="authica-ui-check-control__thumb"></span></span>
										<span class="authica-ui-check-control__text screen-reader-text"><?php esc_html_e( 'Enable Turnstile Analytics', 'authica' ); ?></span>
									</label>
									<p class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-muted', array( 'authica-bot-protection-field__help' ) ) ); ?>"><?php esc_html_e( 'The Analytics card appears on the Authica dashboard in Pro and fetches real data from Cloudflare.', 'authica' ); ?></p>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_turnstile_analytics_api_token" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Cloudflare API token', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
										<input type="password" id="authica_turnstile_analytics_api_token" value="" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" placeholder="<?php echo esc_attr__( 'Paste token to set/replace', 'authica' ); ?>" disabled aria-disabled="true" />
									</span>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_turnstile_analytics_account_id" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Cloudflare Account ID', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<span class="authica-ui-control-shell authica-ui-textbox-shell authica-is-disabled" data-authica-ui-token="authica-ui-textbox-30-disabled">
										<input type="text" id="authica_turnstile_analytics_account_id" value="1234567890abcdef1234567890abcdef" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-textbox-30-disabled' ) ); ?>" data-authica-ui-token="authica-ui-textbox-30-disabled" disabled aria-disabled="true" />
									</span>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_turnstile_analytics_range_days" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Range (days)', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<div class="authica-bot-protection-inline-control">
										<?php authica_bot_protection_render_numberbox( array( 'id' => 'authica_turnstile_analytics_range_days', 'value' => $demo_range_days, 'min' => '1', 'max' => '29', 'step' => '1' ) ); ?>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'days', 'authica' ); ?></span>
									</div>
								</div>
							</div>

							<div class="authica-bot-protection-field">
								<div class="authica-bot-protection-field__label-wrap"><label for="authica_turnstile_analytics_cache_minutes" class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-card-title', array( 'authica-bot-protection-field__label' ) ) ); ?>"><?php esc_html_e( 'Auto-refresh', 'authica' ); ?></label></div>
								<div class="authica-bot-protection-field__control">
									<div class="authica-bot-protection-inline-control">
										<?php authica_bot_protection_render_numberbox( array( 'id' => 'authica_turnstile_analytics_cache_minutes', 'value' => $demo_cache_minutes, 'min' => '1', 'max' => '1440', 'step' => '1' ) ); ?>
										<span class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-body' ) ); ?>"><?php esc_html_e( 'minutes', 'authica' ); ?></span>
									</div>
								</div>
							</div>

							<div class="authica-bot-protection-form__actions authica-ui-elements-button-scope">
								<?php authica_bot_protection_render_pill_button( array( 'tag' => 'button', 'variant' => 'secondary', 'size' => '46', 'label' => __( 'Check', 'authica' ), 'id' => 'authica-check-analytics', 'type' => 'button', 'disabled' => true, 'extra_classes' => array( 'authica-is-disabled' ) ) ); ?>
								<span class="authica-check-result"><?php esc_html_e( 'Demo only', 'authica' ); ?></span>
							</div>
						</div>
					</div>
				</section>
			<?php endif; ?>
		</div>


		<div class="authica-bot-protection-cta authica-ui-elements-button-scope authica-ui-cta-pair">
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-trial-46', array( 'authica-bot-protection-cta__button' ) ) ); ?>" href="<?php echo esc_url( authica_ui_get_trial_url() ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-controls-play"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-trial-46' ) ); ?></span>
			</a>
			<a class="<?php echo esc_attr( authica_ui_token_class( 'authica-ui-button-cta-secondary-46', array( 'authica-bot-protection-cta__button' ) ) ); ?>" href="<?php echo esc_url( $pricing_url ); ?>" draggable="false">
				<span class="authica-ui-btn__icon" aria-hidden="true"><span class="dashicons dashicons-cart"></span></span>
				<span class="authica-ui-btn__label"><?php echo esc_html( authica_ui_token_label( 'authica-ui-button-cta-secondary-46' ) ); ?></span>
			</a>
		</div>
	</div>
	<?php
}
