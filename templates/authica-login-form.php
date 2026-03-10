<?php
/**
 * Template Name: Authica Login Form
 * Description: Custom login preview template for Authica.
 */

defined('ABSPATH') || exit;

// Stealth 404: if this IP is in Stealth mode, show 404 instead of login form.
if ( function_exists( 'authica_brute_get_ip' ) ) {
	$authica_ip = authica_brute_get_ip();
} elseif ( function_exists( 'authica_get_client_ip' ) ) {
	$authica_ip = authica_get_client_ip();
} else {
	$authica_ip = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: '';
}

if (
	! empty( $authica_ip )
	&& get_option( 'authica_ip_restriction_enabled' )
	&& get_option( 'authica_ip_apply_login', 1 )
	&& function_exists( 'authica_brute_should_serve_stealth_404' )
	&& function_exists( 'authica_brute_send_stealth_404' )
	&& authica_brute_should_serve_stealth_404( $authica_ip )
) {
	authica_brute_send_stealth_404( $authica_ip );
}

// Load all variables and helper functions
include_once plugin_dir_path(__FILE__) . '../includes/authica-login-form-vars.php';

// Cookie and preview logic
if ( ! get_option('authica_preview_page_id') ) {
	wp_die('This page is not available.');
}
if ( ! headers_sent() ) {
	setcookie(TEST_COOKIE, 'WP Cookie check', 0, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true);
}

// Customizer Preview Class
if ( is_customize_preview() ) {
    $authica_body_classes[] = 'authica-in-customizer';
}

// Load Google Fonts for Authica preview, if configured.
if ( ! empty( $authica_google_fonts_url ) ) {
    wp_enqueue_style(
        'authica-google-fonts',
        $authica_google_fonts_url,
        array(),
        defined( 'AUTHICA_VERSION' )
            ? AUTHICA_VERSION
            : md5( $authica_google_fonts_url )
    );
}

?>
<?php header('X-Frame-Options: SAMEORIGIN'); ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta charset="<?php bloginfo('charset'); ?>">
	<title><?php echo esc_html( $authica_full_title ); ?></title>
	<?php if ( ! empty( $authica_favicon_url ) ) : ?>
		<link rel="icon" href="<?php echo esc_url( $authica_favicon_url ); ?>" type="image/x-icon" />
	<?php endif; ?>

	<?php wp_head(); ?>
</head>

<body <?php body_class( $authica_body_classes ); ?>
      data-authica-animation="<?php echo esc_attr( $authica_welcome_anim ); ?>"
      style="<?php echo esc_attr( $authica_body_style . ' position: relative; z-index: 0;' ); ?>">

	<div class="authica-viewport"
	     style="
            --footer-height: <?php echo esc_html( $authica_footer_enabled ? absint( $authica_footer_height ) . 'px' : '0px' ); ?>;
            --authica-form-border-radius: <?php echo esc_attr( $authica_form_border_radius_css ); ?>;
            --authica-form-shadow: <?php echo esc_attr( $authica_form_shadow ); ?>;
            --authica-message-font-family: <?php echo esc_attr( $authica_message_font_family ); ?>;
            --authica-message-font-size: <?php echo absint( $authica_message_font_size ); ?>px;
            --authica-message-border-size: <?php echo absint( $authica_message_border_size ); ?>px;
            <?php if ( ! empty( $authica_message_text_color ) ) : ?>--authica-message-text-color: <?php echo esc_attr( $authica_message_text_color ); ?>;<?php endif; ?>
            <?php if ( ! empty( $authica_message_bg_color ) ) : ?>--authica-message-bg: <?php echo esc_attr( $authica_message_bg_color ); ?>;<?php endif; ?>
            <?php if ( ! empty( $authica_message_border_rgba ) ) : ?>--authica-message-border-color: <?php echo esc_attr( $authica_message_border_rgba ); ?>;<?php endif; ?>
         ">

		<div class="authica-overlay-bg"
		     style="<?php echo esc_attr( $authica_overlay_style === 'none' ? 'display: none;' : $authica_overlay_css ); ?>"></div>

		<div class="authica-centerer <?php echo esc_attr( implode( ' ', $authica_form_classes ) ); ?>"
		     style="--authica-form-width: <?php echo esc_attr( $authica_form_width ); ?>px;
		            --authica-form-offset-factor: <?php echo esc_attr( $authica_form_offset_fac ); ?>;">

            <?php if ( $authica_captcha_visible && $authica_welcome_position === 'below' ) : ?>
                <div id="authica-captcha-bar"
                     class="authica-captcha-bar authica-captcha-pos-top"
                     style="<?php echo esc_attr( $authica_form_shadow_css ); ?>"></div>
            <?php endif; ?>

            <div id="authica-message-bar"
                 class="authica-welcome-message authica-welcome-pos-top"
                 style="<?php echo esc_attr( $authica_form_shadow_css ); ?>"></div>

			<div class="authica-form-overlay authica-form-card authica-login-overlay"
			     data-active="<?php echo esc_attr( $authica_initial ); ?>"
			     style="<?php echo esc_attr( $authica_form_overlay_full_style ); ?>">

				<?php if ( $authica_logo_url ) : ?>
					<div id="authica-logo-wrapper" class="authica-header no-bg" style="<?php echo $authica_show_logo ? '' : 'display:none;'; ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="authica-logo-link">
							<img
								src="<?php echo esc_url( $authica_logo_url ); ?>"
								alt="<?php echo esc_attr__( 'Authica logo', 'authica' ); ?>"
								class="authica-logo"
								style="<?php echo esc_attr( $authica_logo_inline_style ); ?>" />
						</a>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $authica_custom_title_text ) ) : ?>
                <h2 id="login-heading"
                    class="<?php echo esc_attr( implode( ' ', $authica_title_classes2 ) ); ?>"
                    style="<?php echo $authica_show_title ? '' : 'display:none;'; ?>
                           color: <?php echo esc_attr( $authica_title_color ); ?>;
                           font-family: '<?php echo esc_attr( $authica_title_font ); ?>', sans-serif;
                           font-size: <?php echo absint( $authica_title_size ); ?>px;
                           line-height: <?php echo esc_attr( $authica_title_line_height ); ?>;
                           margin-block: <?php echo absint( $authica_title_margin ); ?>px;  /* top & bottom */
                           margin-inline: 0;                                               /* left & right */
                           padding-block-end: <?php echo absint( $authica_title_padding ); ?>px;
                           text-shadow: 0 0 <?php echo absint( $authica_title_shadow ); ?>px <?php echo esc_attr( $authica_title_shadow_rgba ); ?>;">
					<?php echo esc_html( $authica_custom_title_text ); ?>
				</h2>
				<?php endif; ?>

				<form id="loginform" method="post" role="form" aria-labelledby="login-heading" novalidate>
					<div class="authica-password-wrap">
						<input
							type="text"
							name="log"
							id="user_login"
							class="authica-input"
							autocomplete="username"
							placeholder="<?php echo esc_attr__( 'Username', 'authica' ); ?>"
							style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
					</div>

					<div class="authica-password-wrap">
						<input
							type="password"
							name="pwd"
							id="user_pass"
							class="authica-input"
							autocomplete="current-password"
							placeholder="<?php echo esc_attr__( 'Password', 'authica' ); ?>"
							style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
						<span class="authica-toggle-password"
						      role="button"
						      tabindex="0"
						      aria-label="<?php echo esc_attr__( 'Show password', 'authica' ); ?>"
						      title="<?php echo esc_attr__( 'Show password', 'authica' ); ?>">
							<svg xmlns="http://www.w3.org/2000/svg"
							     class="authica-eye"
							     viewBox="0 0 24 24"
							     fill="currentColor"
							     style="<?php echo esc_attr( $authica_eye_style ); ?>">
								<path d="M12 4.5C7 4.5 2.73 8.11 1 12c1.73 3.89 6 7.5 11 7.5s9.27-3.61 11-7.5c-1.73-3.89-6-7.5-11-7.5zm0 13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-2a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
							</svg>
						</span>
					</div>

                      <p class="authica-remember-me authica-form-text<?php if ( $authica_disable_remember_me ) echo ' authica-remember-hidden'; ?>" style="margin:0;text-align:center;">
                          <label for="rememberme">
                              <input name="rememberme" type="checkbox" id="rememberme" value="forever" />
                              <?php esc_html_e( 'Remember Me', 'authica' ); ?>
                          </label>
                      </p>
                  
                    <input type="hidden" name="redirect_to" value="<?php echo esc_attr( $authica_redir_safe ); ?>" />
					<input type="hidden" name="testcookie" value="1">
					<input type="hidden" name="action" value="authica_ajax_login">

					<?php wp_nonce_field( 'authica_ajax_login', 'nonce', false ); ?>

					<div class="authica-custom-html-1 authica-form-text"
					     style="margin-top: <?php echo esc_attr( $authica_custom_html_1_margin ); ?>;<?php echo $authica_custom_html_1_enable ? '' : 'display:none;'; ?>">
						<?php echo wp_kses_post( $authica_custom_html_1 ); ?>
					</div>

					<?php
					$authica_has_passkey_button = function_exists( 'authica_passkeys_should_show_login_button' ) && authica_passkeys_should_show_login_button();
					?>
					<div class="authica-btn-wrap" style="text-align: <?php echo esc_attr( $authica_btn_wrap_align ); ?>;">
						<button type="submit" class="authica-login-btn authica-login-submit"
						        style="margin-top: <?php echo esc_attr( $authica_button_margin ); ?>; <?php echo esc_attr( $authica_button_style ); ?>">
							<span class="<?php echo esc_attr( implode( ' ', $authica_button_text_classes ) ); ?>"
							      style="display:inline-block; transform:translateY(<?php echo esc_attr( (int) round( $authica_button_text_vertical_offset ) ); ?>px);">
								Login
							</span>
						</button>
						<?php if ( $authica_has_passkey_button ) : ?>
							<div class="authica-passkey-link-row authica-form-text">
								<button type="button" class="authica-passkey-login-btn authica-passkey-login-link"
								        aria-label="<?php echo esc_attr__( 'Continue with passkey', 'authica' ); ?>"
								        title="<?php echo esc_attr__( 'Continue with passkey', 'authica' ); ?>">
									<?php esc_html_e( 'Continue with passkey', 'authica' ); ?>
								</button>
							</div>
						<?php endif; ?>
					</div>

                    <?php if ( function_exists( 'authica_social_login_is_enabled' ) && authica_social_login_is_enabled() ) : ?>
                        <?php $authica_sl_providers = authica_social_login_get_enabled_providers_public(); ?>
                        <?php if ( ! empty( $authica_sl_providers ) ) : ?>
                            <div class="authica-social-login-row" aria-label="<?php echo esc_attr__( 'Social login', 'authica' ); ?>">
                                <?php foreach ( $authica_sl_providers as $authica_sl_p ) : ?>
                                    <?php
                                    $authica_sl_key = isset( $authica_sl_p['key'] ) ? sanitize_key( (string) $authica_sl_p['key'] ) : '';
                                    if ( '' === $authica_sl_key ) {
                                        continue;
                                    }

                                    // Prefer explicit hint/name if your provider array includes them.
                                    $authica_sl_name = '';
                                    if ( isset( $authica_sl_p['name'] ) ) {
                                        $authica_sl_name = (string) $authica_sl_p['name'];
                                    } elseif ( isset( $authica_sl_p['label'] ) ) {
                                        $authica_sl_name = (string) $authica_sl_p['label'];
                                    }

                                    $authica_sl_hint = '';
                                    if ( isset( $authica_sl_p['hint'] ) ) {
                                        $authica_sl_hint = (string) $authica_sl_p['hint'];
                                    } else {
                                        // If label already looks like "Login with X", keep it. Otherwise build it.
                                        $authica_sl_raw_label = isset( $authica_sl_p['label'] ) ? (string) $authica_sl_p['label'] : '';

                                        if ( $authica_sl_raw_label && false !== stripos( $authica_sl_raw_label, 'login' ) && false !== stripos( $authica_sl_raw_label, 'with' ) ) {
                                            $authica_sl_hint = $authica_sl_raw_label;
                                        } else {
                                            $authica_sl_hint = sprintf(
                                                /* translators: %s: provider name (e.g., Google) */
                                                __( 'Login with %s', 'authica' ),
                                                ( '' !== $authica_sl_name ) ? $authica_sl_name : ucfirst( $authica_sl_key )
                                            );
                                        }
                                    }
                                    $authica_sl_configured = ! empty( $authica_sl_p['configured'] );
                                    $authica_sl_href       = ( $authica_sl_configured && ! empty( $authica_sl_p['url'] ) ) ? (string) $authica_sl_p['url'] : '#';
                                    ?>
                                    <a class="authica-social-btn authica-social-btn--<?php echo esc_attr( $authica_sl_key ); ?> <?php echo $authica_sl_configured ? '' : 'is-disabled'; ?>"
                                       href="<?php echo esc_url( $authica_sl_href ); ?>"
                                       rel="nofollow"
                                       aria-label="<?php echo esc_attr( $authica_sl_hint ); ?>"
                                       aria-disabled="<?php echo $authica_sl_configured ? 'false' : 'true'; ?>"
                                       data-authica-tooltip="<?php echo esc_attr( $authica_sl_hint ); ?>"
                                       data-authica-provider="<?php echo esc_attr( $authica_sl_key ); ?>"
                                       data-authica-configured="<?php echo $authica_sl_configured ? '1' : '0'; ?>">
                                        <span class="screen-reader-text"><?php echo esc_html( $authica_sl_hint ); ?></span>
                                        <?php echo wp_kses( (string) $authica_sl_p['svg'], authica_social_login_svg_allowed() ); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

					<div class="authica-custom-html-2 authica-form-text"
					     style="margin-top: <?php echo esc_attr( $authica_custom_html_2_margin ); ?>;<?php echo $authica_custom_html_2_enable ? '' : 'display:none;'; ?>">
						<?php echo wp_kses_post( $authica_custom_html_2 ); ?>
					</div>

					<div class="authica-custom-html-3 authica-form-text"
					     style="margin-top: <?php echo esc_attr( $authica_custom_html_3_margin ); ?>;<?php echo $authica_custom_html_3_enable ? '' : 'display:none;'; ?>">
						<?php echo wp_kses_post( $authica_custom_html_3 ); ?>
					</div>
				</form>

			</div> <!-- authica-form-overlay -->
   
            <?php if ( ! empty( $authica_2fa_show_field ) ) : ?>
                <div class="authica-form-overlay authica-form-card authica-2fa-overlay"
                     data-active="<?php echo esc_attr( $authica_initial ); ?>"
                     style="<?php echo esc_attr( $authica_form_overlay_full_style ); ?>">

                    <?php if ( $authica_logo_url ) : ?>
                        <div id="authica-logo-wrapper-2fa"
                             class="authica-header no-bg authica-logo-wrapper"
                             style="<?php echo $authica_show_logo ? '' : 'display:none;'; ?>">
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="authica-logo-link">
                                <img
                                    src="<?php echo esc_url( $authica_logo_url ); ?>"
                                    alt="<?php echo esc_attr__( 'Authica logo', 'authica' ); ?>"
                                    class="authica-logo"
                                    style="<?php echo esc_attr( $authica_logo_inline_style ); ?>" />
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $authica_custom_title_text ) ) : ?>
                        <h2 id="authica-2fa-heading"
                            class="<?php echo esc_attr( implode( ' ', $authica_title_classes2 ) ); ?>"
                            style="<?php echo $authica_show_title ? '' : 'display:none;'; ?>
                                   color: <?php echo esc_attr( $authica_title_color ); ?>;
                                   font-family: '<?php echo esc_attr( $authica_title_font ); ?>', sans-serif;
                                   font-size: <?php echo absint( $authica_title_size ); ?>px;
                                   line-height: <?php echo esc_attr( $authica_title_line_height ); ?>;
                                   margin-block: <?php echo absint( $authica_title_margin ); ?>px;
                                   margin-inline: 0;
                                   padding-block-end: <?php echo absint( $authica_title_padding ); ?>px;
                                   text-shadow: 0 0 <?php echo absint( $authica_title_shadow ); ?>px <?php echo esc_attr( $authica_title_shadow_rgba ); ?>;">
                            <?php echo esc_html( $authica_custom_title_text ); ?>
                        </h2>
                    <?php endif; ?>

                    <form id="authica-2fa-form"
                          method="post"
                          role="form"
                          aria-labelledby="authica-2fa-heading"
                          novalidate>

                        <div class="authica-password-wrap authica-2fa-wrap">
                            <input
                                type="text"
                                name="authica_2fa_code"
                                id="authica_2fa_code"
                                class="authica-input"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                autocomplete="one-time-code"
                                placeholder="<?php echo esc_attr( $authica_2fa_placeholder ); ?>"
                                aria-label="<?php echo esc_attr( $authica_2fa_label ); ?>"
                                style="<?php echo esc_attr( $authica_input_inline_style ); ?>"
                            />
                        </div>

                        <?php if ( ! empty( $authica_2fa_remember_enabled ) ) : ?>
                            <p class="authica-remember-me authica-remember-device authica-form-text centered">
                                <label for="authica_2fa_remember_box">
                                    <input
                                        type="checkbox"
                                        id="authica_2fa_remember_box"
                                        value="1"
                                        <?php checked( ! empty( $authica_2fa_remember_default ) ); ?>
                                    />
                                    <?php echo esc_html( $authica_2fa_remember_label ); ?>
                                </label>
                            </p>

                            <input type="hidden" name="authica_2fa_remember" id="authica_2fa_remember" value="0" />
                            <script>
                            (function () {
                                var box    = document.getElementById('authica_2fa_remember_box');
                                var hidden = document.getElementById('authica_2fa_remember');
                                if (!box || !hidden) return;
                                function sync() {
                                    hidden.value = box.checked ? '1' : '0';
                                }
                                box.addEventListener('change', sync);
                                sync();
                            })();
                            </script>
                        <?php endif; ?>

                        <div class="authica-btn-wrap"
                             style="text-align: <?php echo esc_attr( $authica_btn_wrap_align ); ?>;">
                            <button type="submit"
                                    class="authica-login-btn"
                                    style="margin-top: <?php echo esc_attr( $authica_button_margin ); ?>; <?php echo esc_attr( $authica_button_style ); ?>">
                                <span class="<?php echo esc_attr( implode( ' ', $authica_button_text_classes ) ); ?>"
                                      style="display:inline-block; transform: translateY(<?php echo (int) round( $authica_button_text_vertical_offset ); ?>px);">
                                    <?php esc_html_e( 'Login', 'authica' ); ?>
                                </span>
                            </button>
                        </div>

                        <div class="authica-form-links"
                             style="margin-top: 18px;">
                            <a href="#"
                               class="authica-show-login authica-form-text">
                                &larr; <?php esc_html_e( 'Back to login', 'authica' ); ?>
                            </a>
                        </div>

                    </form>
                </div> <!-- .authica-2fa-overlay -->
            <?php endif; ?>   

			<?php if ( get_option( 'users_can_register' ) ) : ?> <!-- registration on/off check -->

			<div class="authica-register-overlay authica-form-card authica-form-overlay"
			     style="<?php echo esc_attr( $authica_form_overlay_full_style ); ?>">

				<?php if ( $authica_logo_url ) : ?>
					<div id="authica-logo-wrapper" class="authica-header no-bg" style="<?php echo $authica_show_logo ? '' : 'display:none;'; ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="authica-logo-link">
							<img
								src="<?php echo esc_url( $authica_logo_url ); ?>"
								alt="<?php echo esc_attr__( 'Authica logo', 'authica' ); ?>"
								class="authica-logo"
								style="<?php echo esc_attr( $authica_logo_inline_style ); ?>" />
						</a>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $authica_custom_title_text ) ) : ?>
                <h2 id="register-heading"
                    class="<?php echo esc_attr( implode( ' ', $authica_title_classes2 ) ); ?>"
                    style="<?php echo $authica_show_title ? '' : 'display:none;'; ?>
                           color: <?php echo esc_attr( $authica_title_color ); ?>;
                           font-family: '<?php echo esc_attr( $authica_title_font ); ?>', sans-serif;
                           font-size: <?php echo absint( $authica_title_size ); ?>px;
                           line-height: <?php echo esc_attr( $authica_title_line_height ); ?>;
                           margin-block: <?php echo absint( $authica_title_margin ); ?>px;  /* top & bottom */
                           margin-inline: 0;                                               /* left & right */
                           padding-block-end: <?php echo absint( $authica_title_padding ); ?>px;
                           text-shadow: 0 0 <?php echo absint( $authica_title_shadow ); ?>px <?php echo esc_attr( $authica_title_shadow_rgba ); ?>;">
					<?php echo esc_html( $authica_custom_title_text ); ?>
				</h2>
				<?php endif; ?>

				<form id="registerform" method="post" action="#" aria-labelledby="register-heading" novalidate>
					<div class="authica-password-wrap">
						<input type="text" name="reg_username" placeholder="Username" class="authica-input" style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
					</div>

					<div class="authica-password-wrap">
						<input type="email" name="reg_email" placeholder="Email" class="authica-input" style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
					</div>

					<div class="authica-password-wrap">
						<input type="password" name="reg_password" placeholder="Password" class="authica-input" style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
						<span class="authica-toggle-password"
						      role="button"
						      tabindex="0"
						      aria-label="<?php echo esc_attr__( 'Show password', 'authica' ); ?>"
						      title="<?php echo esc_attr__( 'Show password', 'authica' ); ?>">
							<svg xmlns="http://www.w3.org/2000/svg"
							     class="authica-eye"
							     viewBox="0 0 24 24"
							     fill="currentColor"
							     style="<?php echo esc_attr( $authica_eye_style ); ?>">
								<path d="M12 4.5C7 4.5 2.73 8.11 1 12c1.73 3.89 6 7.5 11 7.5s9.27-3.61 11-7.5c-1.73-3.89-6-7.5-11-7.5zm0 13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-2a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
							</svg>
						</span>
					</div>

					<div class="authica-btn-wrap" style="text-align: <?php echo esc_attr( $authica_btn_wrap_align ); ?>;">
						<button type="submit" class="authica-login-btn"
						        style="margin-top: <?php echo esc_attr( $authica_button_margin ); ?>; <?php echo esc_attr( $authica_button_style ); ?>">
							<span class="<?php echo esc_attr( implode( ' ', $authica_button_text_classes ) ); ?>"
							      style="display:inline-block; transform:translateY(<?php echo esc_attr( (int) round( $authica_button_text_vertical_offset ) ); ?>px);">
								Register
							</span>
						</button>
					</div>

					<div class="authica-form-links"
					     style="font-family:<?php echo esc_attr( $authica_form_text_font ); ?>;
					            font-size:<?php echo esc_attr( $authica_form_text_size ); ?>px;
					            margin-top:<?php echo esc_attr( $authica_button_margin ); ?>;">
						<a href="#" class="authica-show-login authica-form-text">← Back to login</a>
					</div>
				</form>

			</div> <!-- authica-register-overlay -->

			<?php endif; ?> <!-- registration on/off check -->

			<div class="authica-lostpass-overlay authica-form-card authica-form-overlay"
			     style="<?php echo esc_attr( $authica_form_overlay_full_style ); ?>">

				<?php if ( $authica_logo_url ) : ?>
					<div id="authica-logo-wrapper" class="authica-header no-bg" style="<?php echo $authica_show_logo ? '' : 'display:none;'; ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="authica-logo-link">
							<img
								src="<?php echo esc_url( $authica_logo_url ); ?>"
								alt="<?php echo esc_attr__( 'Authica logo', 'authica' ); ?>"
								class="authica-logo"
								style="<?php echo esc_attr( $authica_logo_inline_style ); ?>" />
						</a>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $authica_custom_title_text ) ) : ?>
                <h2 id="lostpass-heading"
                    class="<?php echo esc_attr( implode( ' ', $authica_title_classes2 ) ); ?>"
                    style="<?php echo $authica_show_title ? '' : 'display:none;'; ?>
                           color: <?php echo esc_attr( $authica_title_color ); ?>;
                           font-family: '<?php echo esc_attr( $authica_title_font ); ?>', sans-serif;
                           font-size: <?php echo absint( $authica_title_size ); ?>px;
                           line-height: <?php echo esc_attr( $authica_title_line_height ); ?>;
                           margin-block: <?php echo absint( $authica_title_margin ); ?>px;  /* top & bottom */
                           margin-inline: 0;                                               /* left & right */
                           padding-block-end: <?php echo absint( $authica_title_padding ); ?>px;
                           text-shadow: 0 0 <?php echo absint( $authica_title_shadow ); ?>px <?php echo esc_attr( $authica_title_shadow_rgba ); ?>;">
					<?php echo esc_html( $authica_custom_title_text ); ?>
				</h2>
				<?php endif; ?>

				<form id="lostpasswordform" method="post" action="#" aria-labelledby="lostpass-heading" novalidate>
					<div class="authica-password-wrap">
						<input type="email" name="email" placeholder="Email" class="authica-input" style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
					</div>

					<div class="authica-btn-wrap" style="text-align: <?php echo esc_attr( $authica_btn_wrap_align ); ?>;">
						<button type="submit" class="authica-login-btn"
						        style="margin-top: <?php echo esc_attr( $authica_button_margin ); ?>; <?php echo esc_attr( $authica_button_style ); ?>">
							<span class="<?php echo esc_attr( implode( ' ', $authica_button_text_classes ) ); ?>"
							      style="display:inline-block; transform:translateY(<?php echo esc_attr( (int) round( $authica_button_text_vertical_offset ) ); ?>px);">
								Reset
							</span>
						</button>
					</div>

					<div class="authica-form-links"
					     style="font-family:<?php echo esc_attr( $authica_form_text_font ); ?>;
					            font-size:<?php echo esc_attr( $authica_form_text_size ); ?>px;
					            margin-top:<?php echo esc_attr( $authica_button_margin ); ?>;">
						<a href="#" class="authica-show-login authica-form-text">← Back to login</a>
					</div>
				</form>

			</div> <!-- authica-lostpass-overlay -->

			<div class="authica-resetpass-overlay authica-form-card authica-form-overlay"
			     style="<?php echo esc_attr( $authica_form_overlay_full_style ); ?>">

				<?php if ( $authica_logo_url ) : ?>
					<div id="authica-logo-wrapper" class="authica-header no-bg" style="<?php echo $authica_show_logo ? '' : 'display:none;'; ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="authica-logo-link">
							<img
								src="<?php echo esc_url( $authica_logo_url ); ?>"
								alt="<?php echo esc_attr__( 'Authica logo', 'authica' ); ?>"
								class="authica-logo"
								style="<?php echo esc_attr( $authica_logo_inline_style ); ?>" />
						</a>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $authica_custom_title_text ) ) : ?>
                <h2 id="reset-heading"
                    class="<?php echo esc_attr( implode( ' ', $authica_title_classes2 ) ); ?>"
                    style="<?php echo $authica_show_title ? '' : 'display:none;'; ?>
                           color: <?php echo esc_attr( $authica_title_color ); ?>;
                           font-family: '<?php echo esc_attr( $authica_title_font ); ?>', sans-serif;
                           font-size: <?php echo absint( $authica_title_size ); ?>px;
                           line-height: <?php echo esc_attr( $authica_title_line_height ); ?>;
                           margin-block: <?php echo absint( $authica_title_margin ); ?>px;  /* top & bottom */
                           margin-inline: 0;                                               /* left & right */
                           padding-block-end: <?php echo absint( $authica_title_padding ); ?>px;
                           text-shadow: 0 0 <?php echo absint( $authica_title_shadow ); ?>px <?php echo esc_attr( $authica_title_shadow_rgba ); ?>;">
					<?php echo esc_html( $authica_custom_title_text ); ?>
				</h2>
				<?php endif; ?>

                <?php
                /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
                $authica_reset_login = isset( $_GET['login'] ) ? sanitize_text_field( wp_unslash( $_GET['login'] ) ) : '';
                /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
                $authica_reset_key   = isset( $_GET['key'] )   ? sanitize_text_field( wp_unslash( $_GET['key'] ) )   : '';
                ?>
				<form id="authica-resetform" method="post" role="form" aria-labelledby="reset-heading" novalidate>
					<div class="authica-password-wrap">
						<input type="password"
						       name="pass1"
						       id="pass1"
						       class="authica-input"
						       placeholder="<?php esc_attr_e( 'New password', 'authica' ); ?>"
						       autocomplete="new-password"
						       required
						       style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
					</div>

					<div class="authica-password-wrap">
						<input type="password"
						       name="pass2"
						       id="pass2"
						       class="authica-input"
						       placeholder="<?php esc_attr_e( 'Confirm new password', 'authica' ); ?>"
						       autocomplete="new-password"
						       required
						       style="<?php echo esc_attr( $authica_input_inline_style ); ?>">
					</div>

					<div id="pass-strength-result" class="authica-form-text hide-if-no-js">
						<?php esc_html_e( 'Strength indicator', 'authica' ); ?>
					</div>
					<p class="authica-form-text indicator-hint" style="margin-bottom:16px;">
						<?php echo wp_kses_post( wp_get_password_hint() ); ?>
					</p>

					<!-- Hidden fields populated from sanitized vars -->
					<input type="hidden" name="login" value="<?php echo esc_attr( $authica_reset_login ); ?>">
					<input type="hidden" name="key"   value="<?php echo esc_attr( $authica_reset_key ); ?>">

					<div class="authica-btn-wrap" style="text-align: <?php echo esc_attr( $authica_btn_wrap_align ); ?>;">
						<button type="submit" class="authica-login-btn" style="<?php echo esc_attr( $authica_button_style ); ?>">
							<span class="<?php echo esc_attr( implode( ' ', $authica_button_text_classes ) ); ?>"
							      style="display:inline-block; transform:translateY(<?php echo esc_attr( (int) round( $authica_button_text_vertical_offset ) ); ?>px);">
								<?php esc_html_e( 'Reset', 'authica' ); ?>
							</span>
						</button>
					</div>
				</form>

				<div class="authica-form-links"
				     style="font-family:<?php echo esc_attr( $authica_form_text_font ); ?>;
				            font-size:<?php echo esc_attr( $authica_form_text_size ); ?>px;
				            margin-top:<?php echo esc_attr( $authica_button_margin ); ?>;">
					<a href="#" class="authica-show-login authica-form-text">← Back to login</a>
				</div>

			</div> <!-- authica-resetpass-overlay -->

            <div id="authica-message-bar-below"
                 class="authica-welcome-message authica-welcome-pos-below"
                 style="<?php echo esc_attr( $authica_form_shadow_css ); ?>"></div>

            <?php if ( $authica_captcha_visible && $authica_welcome_position === 'top' ) : ?>
                <div id="authica-captcha-bar-below"
                     class="authica-captcha-bar authica-captcha-pos-below"
                     style="<?php echo esc_attr( $authica_form_shadow_css ); ?>"></div>
            <?php endif; ?>

		</div> <!-- authica-centerer -->

		<footer class="authica-footer-bar"
		        style="
		            display:<?php echo $authica_footer_enabled ? 'block' : 'none'; ?>;
		            padding-top:<?php echo (int) $authica_footer_padding; ?>px;
		            padding-bottom:<?php echo (int) $authica_footer_padding; ?>px;
		            background:<?php echo esc_attr( authica_hex2rgba( $authica_footer_bg_color, $authica_footer_opacity ) ); ?>;
		            box-shadow: <?php echo esc_attr( $authica_footer_box_shadow ); ?>;
		        ">
			<div class="authica-footer-row <?php echo esc_attr( $authica_single_class ); ?>">

				<div class="authica-footer-message authica-footer-left"
				     style="
                        display:<?php echo $authica_custom_html_4_enable ? 'block' : 'none'; ?>;
                        text-align:<?php echo esc_attr( $authica_custom_html_4_align ); ?>;
                        <?php if ( $authica_single_class ) echo 'width:100%;'; ?>
                        font-family:<?php echo esc_attr( $authica_footer_font ); ?>;
                        color:<?php echo esc_attr( $authica_footer_text_col ); ?>;
                        font-size:<?php echo (int) $authica_footer_text_size; ?>px;
                     ">
					<?php echo wp_kses_post( $authica_custom_html_4 ); ?>
				</div> <!-- authica-footer-left -->

				<div class="authica-footer-message authica-footer-right"
				     style="
                        display:<?php echo $authica_custom_html_5_enable ? 'block' : 'none'; ?>;
                        text-align:<?php echo esc_attr( $authica_custom_html_5_align ); ?>;
                        <?php if ( $authica_single_class ) echo 'width:100%;'; ?>
                        font-family:<?php echo esc_attr( $authica_footer_font ); ?>;
                        color:<?php echo esc_attr( $authica_footer_text_col ); ?>;
                        font-size:<?php echo (int) $authica_footer_text_size; ?>px;
                     ">
					<?php echo wp_kses_post( $authica_custom_html_5 ); ?>
				</div> <!-- authica-footer-right -->

			</div> <!-- authica-footer-row -->
		</footer>

	</div> <!-- authica-viewport -->

	<?php wp_footer(); ?>
</body>
</html>
