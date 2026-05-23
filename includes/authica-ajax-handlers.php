<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


if ( ! function_exists( 'authica_ajax_refresh_login_nonces' ) ) {
	function authica_ajax_refresh_login_nonces() {
		$payload = array(
			'login'    => array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'action'  => 'authica_ajax_login',
				'nonce'   => wp_create_nonce( 'authica_ajax_login' ),
			),
			'register' => array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'action'  => 'authica_register',
				'nonce'   => wp_create_nonce( 'authica_register' ),
			),
			'lost'     => array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'action'  => 'authica_lostpass',
				'nonce'   => wp_create_nonce( 'authica_lostpass' ),
			),
			'reset'    => array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'action'  => 'authica_reset_password_ajax',
				'nonce'   => wp_create_nonce( 'authica_reset_password_ajax' ),
			),
		);

		nocache_headers();
		wp_send_json_success( $payload );
	}
}
add_action( 'wp_ajax_nopriv_authica_refresh_login_nonces', 'authica_ajax_refresh_login_nonces' );
add_action( 'wp_ajax_authica_refresh_login_nonces', 'authica_ajax_refresh_login_nonces' );

// AJAX Login
function authica_ajax_login() {
    // Ensure POST request
    $method = isset( $_SERVER['REQUEST_METHOD'] )
        ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
        : '';

    if ( $method !== 'POST' ) {
        wp_send_json_error(
            array( 'message' => __( 'Invalid request method.', 'authica' ) ),
            405
        );
    }

    // Nonce
    if ( ! check_ajax_referer( 'authica_ajax_login', 'nonce', false ) ) {
        wp_send_json_error(
            array( 'message' => __( 'Invalid nonce.', 'authica' ) ),
            403
        );
    }

    // === STEALTH 404 GATE (AJAX) =================================
    // If this IP is already in Stealth 404 mode, do not attempt login at all.
    $ip = '';

    if ( function_exists( 'authica_brute_get_ip' ) ) {
        $ip = authica_brute_get_ip();
    } elseif ( function_exists( 'authica_get_client_ip' ) ) {
        $ip = authica_get_client_ip();
    } elseif ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
        /* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized */
        $ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
    }

    if (
        get_option( 'authica_ip_restriction_enabled' )
        && get_option( 'authica_ip_apply_login', 1 )
        && ! empty( $ip )
        && function_exists( 'authica_is_ip_in_active_stealth_404' )
        && authica_is_ip_in_active_stealth_404( $ip )
    ) {
        // IMPORTANT: from AJAX, send JSON 404 and stop.
        if ( function_exists( 'authica_brute_send_stealth_404' ) ) {
            authica_brute_send_stealth_404( $ip, true );
        } else {
            wp_send_json_error(
                array(
                    'message'     => __( 'Not found.', 'authica' ),
                    'stealth_404' => true,
                ),
                404
            );
        }
    }

    // =============================================================

    // Peek login identifier early (needed for Username Protection override and per-user IP lock).
    $login_peek = '';
    foreach ( array( 'log', 'username', 'user_login', 'email' ) as $key ) {
        /* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below */
        if ( isset( $_POST[ $key ] ) ) {
            $login_peek = ( 'email' === $key )
                ? sanitize_email( (string) wp_unslash( $_POST[ $key ] ) )
                : sanitize_text_field( (string) wp_unslash( $_POST[ $key ] ) );
            break;
        }
    }
    $login_peek = trim( (string) $login_peek );

    // === IP RESTRICTION (Pro) ====================================
    // Only reached if NOT in Stealth 404 mode.
    if ( function_exists( 'authica_ip_decision' ) ) {
        $ip_check = authica_ip_decision( 'login' ); // reuse "login" scope
        if ( ! empty( $ip_check['blocked'] ) ) {

            // Username Protection override:
            // If a protected username is used, always serve Stealth 404 (when enabled),
            // even if the IP is restricted by default/deny policy. This prevents leaking policy info.
            $userp_enabled  = (int) get_option( 'authica_username_protection_enabled', 0 );
            $stealth_first  = (int) get_option( 'authica_username_protection_stealth_first', 0 );
            $stealth_active = (int) get_option( 'authica_stealth_404_enabled', 0 );

            if (
                $userp_enabled
                && $stealth_first
                && $stealth_active
                && ! empty( $ip )
                && ! empty( $login_peek )
                && function_exists( 'authica_username_protection_is_protected' )
                && authica_username_protection_is_protected( (string) $login_peek )
            ) {
                $duration_hours = (int) get_option( 'authica_stealth_404_duration', 24 );
                if ( $duration_hours < 1 ) {
                    $duration_hours = 24;
                }

                $already_stealth = false;
                if ( function_exists( 'authica_is_ip_in_active_stealth_404' ) ) {
                    $already_stealth = (bool) authica_is_ip_in_active_stealth_404( $ip );
                } else {
                    $already_stealth = (bool) get_transient( 'authica_stealth_404_' . md5( $ip ) );
                }

                $added = false;
                if ( function_exists( 'authica_username_protection_add_ip_to_stealth' ) ) {
                    $added = (bool) authica_username_protection_add_ip_to_stealth( $ip, $duration_hours );
                }

                if ( $added && ! $already_stealth && function_exists( 'authica_brute_inc_auto_block_events_total' ) ) {
                    authica_brute_inc_auto_block_events_total( 1 );
                    if ( function_exists( 'authica_brute_stats_record_auto_block_ip' ) ) {
                        authica_brute_stats_record_auto_block_ip( $ip );
                    }
                }

                if ( $added && function_exists( 'authica_log_event' ) ) {
                    $message = sprintf(
                        /* translators: 1: username, 2: IP, 3: duration hours */
                        __( 'Protected username "%1$s" was used while the IP was restricted. IP %2$s entered Stealth 404 mode.', 'authica' ),
                        (string) $login_peek,
                        $ip,
                        $duration_hours
                    );
                    authica_log_event( 'username_protection', 'login', $message, 0, $ip );
                }

                if ( function_exists( 'authica_brute_send_stealth_404' ) ) {
                    authica_brute_send_stealth_404( $ip, true, 'login' );
                }

                wp_send_json_error(
                    array(
                        'message'     => __( 'Not found.', 'authica' ),
                        'stealth_404' => true,
                    ),
                    404
                );
            }

            wp_send_json_error(
                array(
                    'message' => $ip_check['message'],
                    'code'    => 'authica_ip_blocked',
                ),
                403
            );
        }
    }
    // =============================================================

    // === PER-USER LOGIN IP RESTRICTION (Pro) =====================
    // Block BEFORE captcha verification to avoid consuming captcha tokens unnecessarily.
    if ( function_exists( 'authica_user_ip_lock_precheck_by_login' ) ) {

        $pre = authica_user_ip_lock_precheck_by_login( $login_peek );
        if ( is_wp_error( $pre ) ) {
            wp_send_json_error(
                array(
                    'message' => $pre->get_error_message(),
                    'code'    => $pre->get_error_code(),
                ),
                403
            );
        }
    }

    // --- 2FA code (used only to detect which step we are on) -----
    $twofa_code = '';
    if ( isset( $_POST['authica_2fa_code'] ) ) {
        /* phpcs:ignore WordPress.Security.NonceVerification.Missing */
        $twofa_code = sanitize_text_field( wp_unslash( $_POST['authica_2fa_code'] ) );
        $twofa_code = trim( (string) $twofa_code );
    }

    // Optional bot protection (Pro)
    $bot_enabled = function_exists( 'authica_is_bot_protection_enabled' )
        ? authica_is_bot_protection_enabled( 'login' )
        : false;

    // IMPORTANT:
    // Only require Turnstile on the FIRST step (no 2FA code yet).
    $need_captcha = $bot_enabled && $twofa_code === '';

    if ( $need_captcha ) {
        $secret_key = (string) get_option( 'authica_turnstile_secret_key', '' );

        /* phpcs:ignore WordPress.Security.NonceVerification.Missing */
        $token = isset( $_POST['turnstile_token'] )
            ? sanitize_text_field( wp_unslash( $_POST['turnstile_token'] ) )
            : '';

if ( '' === $token ) {
wp_send_json_error(
                array( 'message' => __( 'Please complete the captcha challenge.', 'authica' ) ),
                400
            );
        }

        if (
            ! function_exists( 'authica_verify_turnstile_token' ) ||
            ! authica_verify_turnstile_token( $token, $secret_key )
        ) {
wp_send_json_error(
                array( 'message' => __( 'Captcha verification failed.', 'authica' ) ),
                400
            );
        }
    }
    // If $need_captcha is false (2FA step), we skip captcha entirely.

    // Messages
    $show_errors              = get_theme_mod( 'authica_error_enable', true );
    $error_empty_username     = get_theme_mod( 'authica_error_empty_username',   __( 'Empty Username', 'authica' ) );
    $error_empty_password     = get_theme_mod( 'authica_error_empty_password',   __( 'Empty Password', 'authica' ) );
    $error_incorrect_password = get_theme_mod( 'authica_error_incorrect_password', __( 'Incorrect password', 'authica' ) );
    $error_invalid_username   = get_theme_mod( 'authica_error_incorrect_username', __( 'Incorrect username', 'authica' ) );
    $error_not_verified       = get_theme_mod( 'authica_error_not_verified',    __( 'Please verify your email', 'authica' ) );

    $not_verified_codes = array(
        'unverified_user',
        'user_not_verified',
        'pending_approval',
        'email_confirmation_required',
        'not_activated',
        'not_verified',
    );

    // -------- Inputs (nonce already verified) --------

    // ===================== LOGIN INPUTS =====================

    // Username / email (accept several field names)
    $login_raw = '';
    foreach ( array( 'log', 'username', 'user_login', 'email' ) as $key ) {
        /* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- presence check only; value is sanitized on read below */
        if ( isset( $_POST[ $key ] ) ) {
            $login_raw = ( 'email' === $key )
                ? sanitize_email( (string) wp_unslash( $_POST[ $key ] ) )
                : sanitize_text_field( (string) wp_unslash( $_POST[ $key ] ) );
            break;
        }
    }
    $login_raw = trim( (string) $login_raw );

    if ( '' === $login_raw ) {
        wp_send_json_error(
            array( 'message' => ( $show_errors ? $error_empty_username : '' ) ),
            400
        );
    }

    // Normalize: if an email was typed into a username box
    if ( false !== strpos( $login_raw, '@' ) ) {
        $maybe_email = sanitize_email( $login_raw );
        if ( '' !== $maybe_email ) {
            $login_raw = $maybe_email;
        }
    }

    // Final identifier for auth
    $login = is_email( $login_raw ) ? $login_raw : sanitize_user( $login_raw, true );

    // Password (raw; do NOT sanitize—only unslash & cast)
    $pass = '';
    /* phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing */
    if ( isset( $_POST['pwd'] ) ) {
        $pass = (string) wp_unslash( $_POST['pwd'] );
    } elseif ( isset( $_POST['password'] ) ) {
        $pass = (string) wp_unslash( $_POST['password'] );
    }
    /* phpcs:enable */
    if ( '' === $pass ) {
        wp_send_json_error(
            array( 'message' => ( $show_errors ? $error_empty_password : '' ) ),
            400
        );
    }

    // ===== Remember me (boolean) — sanitize AFTER read =====
    $remember_raw = '';
    /* phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing */
    if ( isset( $_POST['remember'] ) ) {
        $remember_raw = wp_unslash( $_POST['remember'] );
    } elseif ( isset( $_POST['rememberme'] ) ) {
        $remember_raw = wp_unslash( $_POST['rememberme'] );
    }
    /* phpcs:enable */

    $remember = rest_sanitize_boolean( $remember_raw );
    if ( 'forever' === $remember_raw ) {
        $remember = true; // core sometimes sends "forever"
    }

    // Empty-field checks (again, just to be safe)
    if ( '' === $login_raw ) {
        wp_send_json_error(
            array( 'message' => ( $show_errors ? $error_empty_username : '' ) ),
            400
        );
    }
    if ( '' === $pass ) {
        wp_send_json_error(
            array( 'message' => ( $show_errors ? $error_empty_password : '' ) ),
            400
        );
    }

    // Normalize username/email (password stays raw)
    if ( is_email( $login_raw ) ) {
        $username = sanitize_email( $login_raw );
    } else {
        $username = sanitize_user( $login_raw, false );
    }

    // Attempt login (2FA enforcement hooks will run here and can return WP_Error
    // with codes like authica_2fa_code_missing / authica_2fa_code_invalid, etc.)
    $user = wp_signon(
        array(
            'user_login'    => $username,
            'user_password' => $pass,
            'remember'      => $remember,
        ),
        is_ssl()
    );

    if ( is_wp_error( $user ) ) {
        $code = $user->get_error_code();

        if ( in_array( $code, $not_verified_codes, true ) ) {
            wp_send_json_error(
                array(
                    'message' => $error_not_verified,
                    'code'    => $code,
                ),
                200
            );
        }

        $message = '';
        if ( $show_errors ) {
            if ( 'incorrect_password' === $code ) {
                $message = $error_incorrect_password;
            } elseif ( in_array( $code, array( 'invalid_username', 'invalid_email' ), true ) ) {
                $message = $error_invalid_username;
            } else {
                $message = $user->get_error_message(); // fallback
            }
        }

        wp_send_json_error(
            array(
                'message' => $message,
                'code'    => $code,
            ),
            200
        );
    }

    // ===== Success =====

    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- reading core login form param; no state change here
    $raw_requested = filter_input( INPUT_POST, 'redirect_to', FILTER_UNSAFE_RAW, FILTER_NULL_ON_FAILURE );
    $raw_requested = is_string( $raw_requested ) ? wp_unslash( $raw_requested ) : '';

    $requested = esc_url_raw( $raw_requested );             // sanitize
    $requested = wp_validate_redirect( $requested, '' );    // validate (same-origin default)

    if ( function_exists( 'authica_resolve_post_login_redirect' ) ) {
        $target = authica_resolve_post_login_redirect( $user, $requested );
    } else {
        $target = home_url( '/' ); // safe fallback
    }

    wp_send_json_success(
        array(
            'redirect'     => $target,
            'redirect_url' => $target,
        )
    );
}
add_action( 'wp_ajax_nopriv_authica_ajax_login', 'authica_ajax_login' );
add_action( 'wp_ajax_authica_ajax_login',        'authica_ajax_login' );
// Login END


// Registration
function authica_handle_register() {
    // Ensure POST (sanitized)
    $method = isset( $_SERVER['REQUEST_METHOD'] )
        ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
        : '';
    if ( 'POST' !== $method ) {
        wp_send_json_error( array( 'message' => __( 'Invalid request method.', 'authica' ) ) );
    }

    // Nonce (MUST match your localized nonce + param name "nonce")
    if ( ! check_ajax_referer( 'authica_register', 'nonce', false ) ) {
        wp_send_json_error(
            array(
                'message' => __( 'Invalid nonce.', 'authica' ),
                'code'    => 'authica_bad_nonce',
            ),
            403
        );
    }

    // Ensure POST (sanitized)
    $method = isset( $_SERVER['REQUEST_METHOD'] )
        ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
        : '';
    if ( 'POST' !== $method ) {
        wp_send_json_error( array( 'message' => __( 'Invalid request method.', 'authica' ) ) );
    }

    // Nonce
    if ( ! check_ajax_referer( 'authica_register', 'nonce', false ) ) {
        wp_send_json_error(
            array(
                'message' => __( 'Invalid nonce.', 'authica' ),
                'code'    => 'authica_bad_nonce',
            ),
            403
        );
    }

    // === IP RESTRICTION (Pro) =====================================
    if ( function_exists( 'authica_ip_decision' ) ) {
        $ip_check = authica_ip_decision( 'login' ); // treat registration like login scope
        if ( ! empty( $ip_check['blocked'] ) ) {
            wp_send_json_error(
                array(
                    'message' => $ip_check['message'],
                    'code'    => 'authica_ip_blocked',
                ),
                403
            );
        }
    }
    // =============================================================

    // Bot protection state
    $bot_enabled = function_exists( 'authica_is_bot_protection_enabled' )
    ? authica_is_bot_protection_enabled( 'login' )
    : false;

    // --- Turnstile Captcha verification (Pro only) ---
    if ( $bot_enabled ) {
        $secret_key = (string) get_option( 'authica_turnstile_secret_key', '' );
        /* phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above */
        $token = isset( $_POST['turnstile_token'] ) ? sanitize_text_field( wp_unslash( $_POST['turnstile_token'] ) ) : '';
        if ( '' === $token ) {
            wp_send_json_error( array( 'message' => __( 'Please complete the captcha challenge.', 'authica' ) ) );
        }
        if ( ! function_exists( 'authica_verify_turnstile_token' ) || ! authica_verify_turnstile_token( $token, $secret_key ) ) {
            wp_send_json_error( array( 'message' => __( 'Captcha verification failed.', 'authica' ) ) );
        }
    }

    // Custom messages (keep your existing IDs)
    $show_errors   = get_theme_mod( 'authica_error_enable', true );
    $show_success  = get_theme_mod( 'authica_welcome_enable', true );

    $error_empty_username  = get_theme_mod( 'authica_error_empty_username',   __( 'Empty Username', 'authica' ) );
    $error_empty_email     = get_theme_mod( 'authica_error_empty_email',      __( 'Empty Email', 'authica' ) );
    $error_invalid_email   = get_theme_mod( 'authica_error_invalid_email',    __( 'Invalid Email', 'authica' ) );
    $error_empty_password  = get_theme_mod( 'authica_error_empty_password',   __( 'Empty Password', 'authica' ) );
    $error_username_exists = get_theme_mod( 'authica_error_username_exists',  __( 'Username Already Exists', 'authica' ) );
    $error_email_exists    = get_theme_mod( 'authica_error_email_exists',     __( 'Email Already Exists', 'authica' ) );
    $success_registration  = get_theme_mod( 'authica_success_registration',   __( 'Registration successful!', 'authica' ) );
    $error_not_verified    = get_theme_mod( 'authica_error_not_verified',     __( 'Please verify your email', 'authica' ) );

    // --- Read inputs (PHPCS-friendly) ---
    /* phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above */
    $post = is_array( $_POST ) ? wp_unslash( $_POST ) : [];

    $reg_user = isset( $post['reg_username'] ) ? (string) $post['reg_username'] : '';
    $reg_mail = isset( $post['reg_email'] )    ? (string) $post['reg_email']    : '';
    // Password must NOT be sanitized (may contain any chars); only cast to string.
    $reg_pass = isset( $post['reg_password'] ) ? (string) $post['reg_password'] : '';

    // Normalize + sanitize username/email (password stays raw)
    $reg_user_raw = trim( $reg_user );
    $reg_mail_raw = trim( $reg_mail );

    $username = sanitize_user( $reg_user_raw, false );
    $email    = sanitize_email( $reg_mail_raw );
    $password = $reg_pass;

    // --- Validate (use your custom messages) ---
    if ( $reg_user_raw === '' || $username === '' ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_empty_username : '' ) ), 400 );
    }
    if ( $reg_mail_raw === '' ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_empty_email : '' ) ), 400 );
    }
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_invalid_email : '' ) ), 400 );
    }
    if ( $password === '' ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_empty_password : '' ) ), 400 );
    }

    // Password policy (min length + strength)
    if ( function_exists( 'authica_password_policy_check' ) ) {
        $pw_res = authica_password_policy_check( $password, $username, $email );
        if ( is_wp_error( $pw_res ) ) {
            $msg = function_exists( 'authica_password_policy_message' )
                ? authica_password_policy_message( $pw_res )
                : $pw_res->get_error_message();

            wp_send_json_error(
                array(
                    'message' => ( $show_errors ? $msg : '' ),
                    'code'    => $pw_res->get_error_code(),
                ),
                400
            );
        }
    }

    if ( username_exists( $username ) ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_username_exists : '' ) ), 409 );
    }
    if ( email_exists( $email ) ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_email_exists : '' ) ), 409 );
    }

    // Create user
    $user_id = wp_create_user( $username, $password, $email );

    if ( is_wp_error( $user_id ) ) {
        $code = $user_id->get_error_code();

        if ( ! $show_errors ) {
            $msg = '';
        } elseif ( 'existing_user_login' === $code ) {
            $msg = $error_username_exists;
        } elseif ( 'existing_user_email' === $code ) {
            $msg = $error_email_exists;
        } elseif ( 'empty_username' === $code ) {
            $msg = $error_empty_username;
        } elseif ( 'empty_email' === $code ) {
            $msg = $error_empty_email;
        } elseif ( 'empty_password' === $code ) {
            $msg = $error_empty_password;
        } elseif ( 'invalid_email' === $code ) {
            $msg = $error_invalid_email;
        } else {
            $msg = $user_id->get_error_message();
        }

        wp_send_json_error( array( 'message' => $msg ) );
    }

    // Success → email verification or immediate success
    if ( authica_is_email_verification_enabled() ) {
        if ( function_exists( 'authica_handle_registration_verification' ) ) {
            authica_handle_registration_verification( $user_id );
        }
        wp_send_json_success( array(
            'message' => ( $show_success ? $error_not_verified : '' ),
            'verify'  => true,
        ) );
    } else {
        wp_send_json_success( array(
            'message' => ( $show_success ? $success_registration : '' ),
            'verify'  => false,
        ) );
    }
}
add_action( 'wp_ajax_nopriv_authica_register', 'authica_handle_register' );
add_action( 'wp_ajax_authica_register', 'authica_handle_register' );
// Registration END


//Lost Password
function authica_ajax_lostpass() {
    // Ensure POST (sanitized)
    $method = isset( $_SERVER['REQUEST_METHOD'] )
        ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
        : '';
    if ( 'POST' !== $method ) {
        wp_send_json_error( array( 'message' => __( 'Invalid request method.', 'authica' ) ) );
    }

    // Nonce — must match what your JS sends for Lost Password
    if ( ! check_ajax_referer( 'authica_lostpass', 'nonce', false ) ) {
        wp_send_json_error( array( 'message' => __( 'Invalid nonce.', 'authica' ) ), 403 );
    }

    // Ensure POST (sanitized)
    $method = isset( $_SERVER['REQUEST_METHOD'] )
        ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
        : '';
    if ( 'POST' !== $method ) {
        wp_send_json_error( array( 'message' => __( 'Invalid request method.', 'authica' ) ) );
    }

    // Nonce
    if ( ! check_ajax_referer( 'authica_lostpass', 'nonce', false ) ) {
        wp_send_json_error( array( 'message' => __( 'Invalid nonce.', 'authica' ) ), 403 );
    }

    // === IP RESTRICTION (Pro) =====================================
    if ( function_exists( 'authica_ip_decision' ) ) {
        $ip_check = authica_ip_decision( 'login' ); // same scope as login
        if ( ! empty( $ip_check['blocked'] ) ) {
            wp_send_json_error(
                array(
                    'message' => $ip_check['message'],
                    'code'    => 'authica_ip_blocked',
                ),
                403
            );
        }
    }
    // =============================================================

    // Bot protection state
    $bot_enabled = function_exists( 'authica_is_bot_protection_enabled' )
    ? authica_is_bot_protection_enabled( 'login' )
    : false;

    // --- Turnstile Captcha verification (Pro only) ---
    if ( $bot_enabled ) {
        $secret_key = (string) get_option( 'authica_turnstile_secret_key', '' );
        /* phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above */
        $token = isset( $_POST['turnstile_token'] ) ? sanitize_text_field( wp_unslash( $_POST['turnstile_token'] ) ) : '';
        if ( '' === $token ) {
            wp_send_json_error( array( 'message' => __( 'Please complete the captcha challenge.', 'authica' ) ) );
        }
        if ( ! authica_verify_turnstile_token( $token, $secret_key ) ) {
            wp_send_json_error( array( 'message' => __( 'Captcha verification failed.', 'authica' ) ) );
        }
    }

    // Custom messages
    $show_errors   = get_theme_mod( 'authica_error_enable', true );
    $show_success  = get_theme_mod( 'authica_welcome_enable', true );

    $error_empty_email     = get_theme_mod( 'authica_error_empty_email',       __( 'Empty Email', 'authica' ) );
    $error_invalid_email   = get_theme_mod( 'authica_error_invalid_email',     __( 'Invalid Email', 'authica' ) );
    $error_email_not_found = get_theme_mod( 'authica_error_email_not_found',   __( 'No user found with this email.', 'authica' ) );
    $success_message       = get_theme_mod( 'authica_welcome_lost_password_sent', __( 'Password reset link sent!', 'authica' ) );

    // Read email (unslash + sanitize on the same line so PHPCS is happy)
    /* phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified above */
    $email_raw = trim( sanitize_text_field( wp_unslash( $_POST['email'] ?? '' ) ) );
    $email     = sanitize_email( $email_raw );

    // Validate
    if ( '' === $email_raw ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_empty_email : '' ) ) );
    }
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_invalid_email : '' ) ) );
    }

    // Check user exists
    $user = get_user_by( 'email', $email );
    if ( ! $user ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $error_email_not_found : '' ) ) );
    }

    // Send reset email (use username to be extra compatible)
    // Temporarily set From: "Site Name <no-reply@yourdomain>"
    $site_name  = wp_specialchars_decode( get_bloginfo('name'), ENT_QUOTES );
    $host       = preg_replace('/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ));
    $from_email = 'no-reply@' . $host;

    $filter_from_name = function( $name ) use ( $site_name ) {
        return $site_name ?: $name;
    };
    $filter_from_addr = function( $email ) use ( $from_email ) {
        return is_email( $from_email ) ? $from_email : $email;
    };
    $filter_subject = function ( $title /*, $user_login = '', $user_data = null */ ) use ( $site_name ) {
        // Ensure site name is safe for email subjects if not already sanitized upstream:
        $site = wp_specialchars_decode( (string) $site_name, ENT_QUOTES );

        return sprintf(
            /* translators: 1: Site name. */
            __( 'Reset your password for %1$s', 'authica' ),
            $site
        );
    };

    add_filter( 'wp_mail_from_name',      $filter_from_name, 99 );
    add_filter( 'wp_mail_from',           $filter_from_addr, 99 );
    add_filter( 'retrieve_password_title', $filter_subject,   99, 1 );

    // Call core sender (it will pick up our temporary filters)
    $reset = retrieve_password( $user->user_login );

    // Clean up so other emails aren’t affected
    remove_filter( 'wp_mail_from_name',      $filter_from_name, 99 );
    remove_filter( 'wp_mail_from',           $filter_from_addr, 99 );
    remove_filter( 'retrieve_password_title', $filter_subject,   99 );

    // Handle result
    if ( is_wp_error( $reset ) ) {
        wp_send_json_error( array( 'message' => ( $show_errors ? $reset->get_error_message() : '' ) ) );
    }

    // Success
    wp_send_json_success( array( 'message' => ( $show_success ? $success_message : '' ) ) );
}
add_action( 'wp_ajax_nopriv_authica_lostpass', 'authica_ajax_lostpass' );
add_action( 'wp_ajax_authica_lostpass', 'authica_ajax_lostpass' );
// Lost Password END


// Reset Password
function authica_handle_reset_password_ajax() {
    // Must be POST
    $method = isset($_SERVER['REQUEST_METHOD'])
        ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
        : '';
    if ($method !== 'POST') {
        wp_send_json_error(['code' => 'bad_method', 'message' => __('Invalid request method.', 'authica')]);
    }

    // Nonce
    if ( ! check_ajax_referer('authica_reset_password_ajax', 'nonce', false) ) {
        wp_send_json_error(['code' => 'bad_nonce', 'message' => __('Invalid nonce.', 'authica')], 403);
    }

    // Must be POST
    $method = isset($_SERVER['REQUEST_METHOD'])
        ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) )
        : '';
    if ($method !== 'POST') {
        wp_send_json_error(['code' => 'bad_method', 'message' => __('Invalid request method.', 'authica')]);
    }

    // Nonce
    if ( ! check_ajax_referer('authica_reset_password_ajax', 'nonce', false) ) {
        wp_send_json_error(['code' => 'bad_nonce', 'message' => __('Invalid nonce.', 'authica')], 403);
    }

    // === IP RESTRICTION (Pro) =====================================
    if ( function_exists( 'authica_ip_decision' ) ) {
        $ip_check = authica_ip_decision( 'login' ); // treat as login-related
        if ( ! empty( $ip_check['blocked'] ) ) {
            wp_send_json_error(
                array(
                    'message' => $ip_check['message'],
                    'code'    => 'authica_ip_blocked',
                ),
                403
            );
        }
    }
    // =============================================================

    $bot_enabled = function_exists( 'authica_is_bot_protection_enabled' )
    ? authica_is_bot_protection_enabled( 'login' )
    : false;

    // -------- Read POST (per-key, unslash once), sanitize identifiers only --------

    /* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- Passwords must not be sanitized; nonce verified above */
    $pass1 = isset( $_POST['pass1'] ) ? (string) wp_unslash( $_POST['pass1'] ) : '';

    /* phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- Passwords must not be sanitized; nonce verified above */
    $pass2 = isset( $_POST['pass2'] ) ? (string) wp_unslash( $_POST['pass2'] ) : '';

    /* phpcs:ignore WordPress.Security.NonceVerification.Missing */
    $login = isset( $_POST['login'] )
        ? sanitize_user( (string) wp_unslash( $_POST['login'] ), true )
        : '';

    /* phpcs:ignore WordPress.Security.NonceVerification.Missing */
    $key = isset( $_POST['key'] )
        ? sanitize_text_field( (string) wp_unslash( $_POST['key'] ) )
        : '';

    // -------- Messages (theme mods or defaults) --------
    $show_success      = get_theme_mod('authica_welcome_enable', true);
    $show_errors       = get_theme_mod('authica_error_enable', true);
    $msg_empty_login   = get_theme_mod('authica_error_empty_username',       __('Username required', 'authica'));
    $msg_empty_pass    = get_theme_mod('authica_error_empty_password',       __('Password required', 'authica'));
    $msg_no_match      = get_theme_mod('authica_error_passwords_dont_match', __('Passwords do not match', 'authica'));
    $msg_invalid_key   = get_theme_mod('authica_error_invalid_reset_key',    __('Invalid or expired reset link', 'authica'));
    $msg_success_reset = get_theme_mod('authica_success_reset_password',     __('Your password has been reset successfully!', 'authica'));

    // -------- Quick field validation --------
    if ($login === '') {
        wp_send_json_error(['code' => 'empty_login', 'message' => $msg_empty_login]);
    }
    if ($pass1 === '' || $pass2 === '') {
        wp_send_json_error(['code' => 'empty_password', 'message' => $msg_empty_pass]);
    }
    // Use hash_equals to avoid timing leaks (still fine if lengths differ)
    if (!hash_equals($pass1, $pass2)) {
        wp_send_json_error(['code' => 'password_mismatch', 'message' => $msg_no_match]);
    }
    if ($key === '') {
        wp_send_json_error(['code' => 'invalid_key', 'message' => $msg_invalid_key]);
    }

    // -------- Validate reset key --------
    $user = check_password_reset_key($key, $login);
    if (is_wp_error($user)) {
        $code = $user->get_error_code(); // 'expired_key' | 'invalid_key'
        wp_send_json_error([
            'code'    => $code ?: 'invalid_key',
            'message' => $msg_invalid_key,
        ]);
    }

	    // Block re-using the current password.
	    if ( '' !== $pass1 && wp_check_password( $pass1, (string) $user->user_pass, (int) $user->ID ) ) {
	        $pw_res = new WP_Error( 'authica_pw_same_as_old', 'same_as_old' );
	        $msg    = function_exists( 'authica_password_policy_message' )
	            ? authica_password_policy_message( $pw_res )
	            : __( 'New password must be different from your current password.', 'authica' );

	        wp_send_json_error(
	            array(
	                'code'    => $pw_res->get_error_code(),
	                'message' => ( $show_errors ? $msg : '' ),
	            ),
	            400
	        );
	    }


    // Password policy (min length + strength)
    if ( function_exists( 'authica_password_policy_check' ) ) {
        $pw_res = authica_password_policy_check( $pass1, $user->user_login, $user->user_email );
        if ( is_wp_error( $pw_res ) ) {
            $msg = function_exists( 'authica_password_policy_message' )
                ? authica_password_policy_message( $pw_res )
                : $pw_res->get_error_message();

            wp_send_json_error(
                array(
                    'code'    => $pw_res->get_error_code(),
                    'message' => ( $show_errors ? $msg : '' ),
                ),
                400
            );
        }
    }

    // -------- (Pro) Turnstile verification --------
    if ($bot_enabled) {
        $secret_key = (string) get_option('authica_turnstile_secret_key', '');
        /* phpcs:ignore WordPress.Security.NonceVerification.Missing */
        $token = isset($_POST['turnstile_token']) ? sanitize_text_field( (string) wp_unslash($_POST['turnstile_token']) ) : '';

        if ($token === '') {
            wp_send_json_error(['message' => __('Please complete the captcha challenge.', 'authica')]);
        }
        if ( ! authica_verify_turnstile_token($token, $secret_key) ) {
            wp_send_json_error(['message' => __('Captcha verification failed.', 'authica')]);
        }
    }

    // Before reset_password(): temporary overrides for this send
    $site = wp_specialchars_decode( get_bloginfo('name'), ENT_QUOTES );
    $host = preg_replace('/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ));
    $from = 'no-reply@' . $host;

    $fn_from_name = function( $n ) use ( $site ) { return $site ?: $n; };
    $fn_from_addr = function( $e ) use ( $from ) { return is_email($from) ? $from : $e; };
    $fn_pw_email = function ( $email ) use ( $site, $from ) {
        $email['subject'] = sprintf(
            /* translators: 1: Site name. */
            __( 'Your password was changed on %1$s', 'authica' ),
            $site
        );

        $headers   = isset( $email['headers'] ) ? (array) $email['headers'] : array();
        $headers[] = 'From: ' . $site . ' <' . $from . '>';
        $email['headers'] = $headers;

        return $email;
    };

    add_filter( 'wp_mail_from_name',      $fn_from_name, 99 );
    add_filter( 'wp_mail_from',           $fn_from_addr, 99 );
    add_filter( 'password_change_email',  $fn_pw_email,  99 );

    // -------- Reset password (also invalidates the key) --------
    reset_password( $user, $pass1 );

    // Clean up so other emails aren’t affected
    remove_filter( 'wp_mail_from_name',     $fn_from_name, 99 );
    remove_filter( 'wp_mail_from',          $fn_from_addr, 99 );
    remove_filter( 'password_change_email', $fn_pw_email,  99 );

    wp_send_json_success([
        'message' => ($show_success ? $msg_success_reset : ''),
    ]);
}
add_action('wp_ajax_nopriv_authica_reset_password_ajax', 'authica_handle_reset_password_ajax');
add_action('wp_ajax_authica_reset_password_ajax',        'authica_handle_reset_password_ajax');
//Reset Password END


// Email Verification (AJAX) — upgraded to short link (?s=...)
if ( ! function_exists('authica_handle_registration_verification') ) {
	function authica_handle_registration_verification( $user_id ) {
		$user_id = absint( $user_id );
		if ( ! $user_id ) return;
		if ( ! authica_is_email_verification_enabled() ) return;

		// Per-request de-dupe (prevents double fire in the same PHP request)
		static $sent_in_request = [];
		if ( isset( $sent_in_request[ $user_id ] ) ) return;
		$sent_in_request[ $user_id ] = true;

		// De-dupe across rapid consecutive hooks (5s window)
		$last_sent = (int) get_user_meta( $user_id, 'authica_verification_last_sent', true );
		if ( $last_sent && ( time() - $last_sent ) < 5 ) {
			return; // ignore duplicate within 5 seconds
		}

		// Already verified? nothing to do
		if ( get_user_meta( $user_id, 'authica_email_verified', true ) === '1' ) return;

		// Mark unverified
		update_user_meta( $user_id, 'authica_email_verified', '0' );

		// Ensure token + timestamp
		$token = get_user_meta( $user_id, 'authica_email_verification_token', true );
		if ( ! is_string( $token ) || $token === '' ) {
			$token = function_exists('authica_generate_email_token')
				? authica_generate_email_token(16)
				: wp_generate_password(32, false);
			update_user_meta( $user_id, 'authica_email_verification_token', $token );
		}
		update_user_meta( $user_id, 'authica_email_verification_time', time() );

		// Recipient
		$user = get_userdata( $user_id );
		if ( ! $user || ! is_email( $user->user_email ) ) return;

		// Always build SHORT slug link (?s=...)
		if ( ! function_exists('authica_get_verification_link') ) return;
		$verify_url = authica_get_verification_link( $user_id );

		// Subject & message (support multiple placeholders for link)
		$subject = get_option( 'authica_email_verification_subject', 'Verify your email address' );
		$subject = wp_strip_all_tags( (string) $subject );

		$message = get_option(
			'authica_email_verification_message',
			'Hi {user_login}, please click the link below to verify your email: {verify_link}'
		);
		$message = (string) $message;

		$repl = [
			'{site_name}'          => (string) get_bloginfo('name'),
			'{user_login}'         => (string) $user->user_login,
			'{verification_link}'  => esc_url_raw($verify_url),
			'{verify_link}'        => esc_url_raw($verify_url),
			'{link}'               => esc_url_raw($verify_url),
		];

		$subject = strtr( $subject, $repl );
		$message = strtr( $message, $repl );

		/* === FROM override just for this email ========================== */
		$site_name  = wp_specialchars_decode( get_bloginfo('name'), ENT_QUOTES );
		$host       = preg_replace('/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		$from_email = 'no-reply@' . $host; // DMARC/SPF alignment on your domain

		$fn_from_name = function( $name ) use ( $site_name ) {
			return $site_name ?: $name;
		};
		$fn_from_addr = function( $email ) use ( $from_email ) {
			return is_email( $from_email ) ? $from_email : $email;
		};

		add_filter( 'wp_mail_from_name', $fn_from_name, 99 );
		add_filter( 'wp_mail_from',      $fn_from_addr, 99 );

		// Optional: make this message HTML (uncomment if your $message is HTML)
		// $fn_ct = function(){ return 'text/html; charset=UTF-8'; };
		// add_filter( 'wp_mail_content_type', $fn_ct, 99 );

		// Optional: Reply-To admin
		$headers = [];
		$admin_email = get_option('admin_email');
		if ( is_email( $admin_email ) ) {
			$headers[] = 'Reply-To: ' . $admin_email;
		}
		/* ================================================================ */

		// Send it
		wp_mail( $user->user_email, $subject, $message, $headers );

		// Clean up (don’t affect other emails)
		remove_filter( 'wp_mail_from_name', $fn_from_name, 99 );
		remove_filter( 'wp_mail_from',      $fn_from_addr, 99 );
		// if ( isset($fn_ct) ) remove_filter( 'wp_mail_content_type', $fn_ct, 99 );

		// Record send time; keep old flag for legacy checks
		update_user_meta( $user_id, 'authica_verification_last_sent', time() );
		update_user_meta( $user_id, 'authica_verification_sent', 1 );
	}
}
// Email Verification END


// Captcha
function authica_verify_turnstile_token( $token, $secret_key ) {
    // Build body with required fields first
    $body = array(
        'secret'   => (string) $secret_key, // already sanitized upstream
        'response' => (string) $token,      // already sanitized upstream
    );

    // Include client IP if present and valid (single-pass validation)
    $remote_ip = filter_input( INPUT_SERVER, 'REMOTE_ADDR', FILTER_VALIDATE_IP );
    $remote_ip = $remote_ip ? (string) $remote_ip : '';

    if ( $remote_ip ) {
        $body['remoteip'] = $remote_ip;
    }

    $response = wp_remote_post(
        'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        array(
            'body'    => $body,
            'timeout' => 10,
        )
    );

    if ( is_wp_error( $response ) ) {
        return false;
    }

    $json = json_decode( wp_remote_retrieve_body( $response ), true );
    return ! empty( $json['success'] );
}

// Check Email Verification enabled
if ( ! function_exists('authica_is_email_verification_enabled') ) {
	function authica_is_email_verification_enabled() {
		$enabled = (
			! is_customize_preview()
			&& defined('AUTHICA_PRO_ACTIVE')
			&& AUTHICA_PRO_ACTIVE
			&& (bool) get_option('authica_email_verification_enabled', 0)
		);

		// Optional: let devs override via filter
		return (bool) apply_filters('authica_is_email_verification_enabled', $enabled);
	}
}

// Check bot protection enabled (global + per-request)
function authica_is_bot_protection_enabled( $context = 'login' ) {
    // 1) Global switch: Pro & setting
    $enabled = (
        ! is_customize_preview()
        && defined( 'AUTHICA_PRO_ACTIVE' )
        && AUTHICA_PRO_ACTIVE
        && get_option( 'authica_bot_protection_enabled' )
    );

    if ( ! $enabled ) {
        return false;
    }

    // 2) If IP Restriction is active and IP is in Allow List,
    //    we can optionally skip captcha for this request.
    if ( function_exists( 'authica_get_client_ip' ) && function_exists( 'authica_parse_ip_list' ) && function_exists( 'authica_ip_in_patterns' ) ) {
        $ip = authica_get_client_ip();
        if ( $ip ) {
            $allow_raw  = (string) get_option( 'authica_ip_allow_list', '' );
            $allow_list = authica_parse_ip_list( $allow_raw );

            if ( ! empty( $allow_list ) && authica_ip_in_patterns( $ip, $allow_list ) ) {
                /**
                 * Filter: allow developers to override skipping captcha
                 * for allow-listed IPs.
                 *
                 * @param bool   $skip    Default true.
                 * @param string $ip      Client IP.
                 * @param string $context Request context (login, register, lostpass, reset).
                 */
                $skip = apply_filters( 'authica_skip_captcha_for_allowlist', true, $ip, $context );

                if ( $skip ) {
                    return false; // <-- captcha disabled for this request
                }
            }
        }
    }

    return true;
}
