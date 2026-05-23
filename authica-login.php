<?php

/*
Plugin Name: Authica
Plugin URI: https://authica.net
Description: Customizable, secure, branded login for WordPress with Turnstile, TOTP 2FA, lockouts, and login redirects.
Version: 3.3.1
Author: Emil Simunovic
Author URI: https://www.authica.net
Text Domain: authica
Domain Path: /languages
Requires at least: 6.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Trademark notice: Authica™ is a trademark claimed by Emil Simunovic. Registration pending.
*/
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( !defined( 'AUTHICA_FORCE_DEMO' ) ) {
    define( 'AUTHICA_FORCE_DEMO', false );
}
/**
 * Freemius bootstrap for Authica.
 * Function name from wizard: authica_fs
 */
if ( !function_exists( 'authica_fs' ) && !AUTHICA_FORCE_DEMO ) {
    // Create a helper function for easy SDK access.
    function authica_fs() {
        global $authica_fs;
        if ( !isset( $authica_fs ) ) {
            // Include Freemius SDK.
            require_once dirname( __FILE__ ) . '/vendor/freemius/start.php';
            $authica_fs = fs_dynamic_init( array(
                'id'               => '21026',
                'slug'             => 'authica',
                'premium_slug'     => 'authica-pro',
                'type'             => 'plugin',
                'public_key'       => 'pk_06e7aa6e09e0b260900cb71d05538',
                'is_premium'       => false,
                'has_addons'       => false,
                'has_paid_plans'   => true,
                'is_org_compliant' => true,
                'trial'            => array(
                    'days'               => 14,
                    'is_require_payment' => false,
                ),
                'menu'             => array(
                    'slug'       => 'authica',
                    'first-path' => 'admin.php?page=authica',
                    'contact'    => false,
                    'support'    => false,
                ),
                'is_live'          => true,
            ) );
        }
        return $authica_fs;
    }

    // Init Freemius.
    authica_fs();
    // Signal that SDK was initiated.
    do_action( 'authica_fs_loaded' );
}
/**
 * Cleanup after uninstall via Freemius.
 */
if ( function_exists( 'authica_fs' ) ) {
    authica_fs()->add_action( 'after_uninstall', 'authica_fs_uninstall_cleanup' );
}
if ( !function_exists( 'authica_fs_uninstall_cleanup' ) ) {
    function authica_fs_uninstall_cleanup() : void {
        $preview_opt = 'authica_preview_page_id';
        // Delete ONLY the preview page + its option.
        $preview_id = (int) get_option( $preview_opt );
        if ( $preview_id > 0 && get_post_status( $preview_id ) ) {
            // Force delete, skip trash.
            wp_delete_post( $preview_id, true );
        }
        // Remove option (single + network just in case).
        delete_option( $preview_opt );
        if ( function_exists( 'is_multisite' ) && is_multisite() ) {
            delete_site_option( $preview_opt );
        }
    }

}
define( 'AUTHICA_VERSION', '3.3.1' );
define( 'AUTHICA_FILE', __FILE__ );
define( 'AUTHICA_DIR', plugin_dir_path( __FILE__ ) );
define( 'AUTHICA_URL', plugin_dir_url( __FILE__ ) );
//Store and upgrade the installed version
register_activation_hook( AUTHICA_FILE, function () {
    update_option( 'authica_version', AUTHICA_VERSION );
} );
// Clear scheduled Turnstile Analytics auto-refresh when Authica is deactivated.
// Note: “Real cron accuracy” is achieved by configuring a *server cron* to trigger wp-cron.php.
register_deactivation_hook( AUTHICA_FILE, function () {
    if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
        wp_clear_scheduled_hook( 'authica_ts_analytics_cron' );
    }
} );
add_action( 'plugins_loaded', function () {
    $installed = get_option( 'authica_version' );
    if ( $installed !== AUTHICA_VERSION ) {
        update_option( 'authica_version', AUTHICA_VERSION );
    }
} );
// ---- Authica sanitizers (define once globally) ----
if ( !function_exists( 'authica_absfloat' ) ) {
    function authica_absfloat(  $val  ) {
        return max( 0, min( 1, floatval( $val ) ) );
    }

}
if ( !function_exists( 'authica_sanitize_integer' ) ) {
    function authica_sanitize_integer(  $value  ) {
        return intval( $value );
    }

}
if ( !function_exists( 'authica_sanitize_bool' ) ) {
    function authica_sanitize_bool(  $v  ) {
        return (int) (bool) $v;
    }

}
if ( !function_exists( 'authica_sanitize_text' ) ) {
    function authica_sanitize_text(  $v  ) {
        return sanitize_text_field( (string) $v );
    }

}
if ( !function_exists( 'authica_sanitize_uint_range' ) ) {
    function authica_sanitize_uint_range(
        $v,
        $min,
        $max,
        $default = null
    ) {
        $i = absint( $v );
        if ( 0 === $i && null !== $default ) {
            $i = (int) $default;
        }
        if ( $i < $min ) {
            $i = (int) $min;
        }
        if ( $i > $max ) {
            $i = (int) $max;
        }
        return $i;
    }

}
if ( !function_exists( 'authica_sanitize_message_border_size' ) ) {
    function authica_sanitize_message_border_size(  $v  ) {
        return authica_sanitize_uint_range(
            $v,
            0,
            10,
            0
        );
    }

}
if ( !function_exists( 'authica_sanitize_email_template' ) ) {
    function authica_sanitize_email_template(  $v  ) {
        $allowed = array(
            'a'      => array(
                'href'   => true,
                'rel'    => true,
                'target' => true,
                'title'  => true,
            ),
            'strong' => array(),
            'b'      => array(),
            'em'     => array(),
            'i'      => array(),
            'br'     => array(),
            'p'      => array(),
            'ul'     => array(),
            'ol'     => array(),
            'li'     => array(),
        );
        return wp_kses( (string) $v, $allowed );
    }

}
if ( !function_exists( 'authica_sanitize_turnstile_theme' ) ) {
    function authica_sanitize_turnstile_theme(  $v  ) {
        $v = sanitize_key( $v );
        $allowed = array('light', 'dark', 'auto');
        return ( in_array( $v, $allowed, true ) ? $v : 'light' );
    }

}
if ( !function_exists( 'authica_sanitize_turnstile_size' ) ) {
    function authica_sanitize_turnstile_size(  $v  ) {
        $n = absint( $v );
        // if you store a number (px/percent)
        if ( $n < 20 ) {
            $n = 20;
        }
        if ( $n > 200 ) {
            $n = 200;
        }
        return $n;
        // If you store strings instead, use:
        // $v = sanitize_key( $v );
        // return in_array( $v, array( 'normal','compact' ), true ) ? $v : 'normal';
    }

}
if ( !function_exists( 'authica_hex2rgba' ) ) {
    function authica_hex2rgba(  $hex, $opacity  ) {
        // Only allow valid hex, otherwise fallback to black
        $hex = trim( $hex );
        if ( preg_match( '/^#?([a-fA-F0-9]{3}|[a-fA-F0-9]{6})$/', $hex ) ) {
            $hex = ltrim( $hex, '#' );
            if ( strlen( $hex ) === 3 ) {
                $r = hexdec( str_repeat( $hex[0], 2 ) );
                $g = hexdec( str_repeat( $hex[1], 2 ) );
                $b = hexdec( str_repeat( $hex[2], 2 ) );
            } else {
                $r = hexdec( substr( $hex, 0, 2 ) );
                $g = hexdec( substr( $hex, 2, 2 ) );
                $b = hexdec( substr( $hex, 4, 2 ) );
            }
            $opacity = floatval( $opacity );
            if ( $opacity < 0 ) {
                $opacity = 0;
            }
            if ( $opacity > 1 ) {
                $opacity = 1;
            }
            return "rgba({$r}, {$g}, {$b}, {$opacity})";
        }
        // Not a valid hex, fallback to transparent black
        return "rgba(0,0,0," . (( floatval( $opacity ) ?: 1 )) . ")";
    }

}
// ---- /sanitizers ----
// === Password Policy (Registration + Password Changes) ====================
if ( !function_exists( 'authica_password_policy_check' ) ) {
    /**
     * Validate password against Authica policy.
     *
     * @param string $password Raw password (do not sanitize).
     * @param string $username Optional username (for similarity checks).
     * @param string $email    Optional email (for similarity checks).
     * @return true|WP_Error
     */
    function authica_password_policy_check(  $password, $username = '', $email = ''  ) {
        $password = (string) $password;
        $min_len = (int) apply_filters( 'authica_password_min_length', 8 );
        if ( $min_len < 6 ) {
            $min_len = 6;
        }
        if ( $min_len > 128 ) {
            $min_len = 128;
        }
        if ( strlen( $password ) < $min_len ) {
            return new WP_Error('authica_pw_too_short', 'too_short', array(
                'min' => $min_len,
            ));
        }
        // Common weak passwords (small list; filterable).
        $pw_lc = strtolower( $password );
        $common = apply_filters( 'authica_password_common_list', array(
            'password',
            'password1',
            'password123',
            '123456',
            '1234567',
            '12345678',
            '123456789',
            'qwerty',
            'qwerty123',
            'letmein',
            'welcome',
            'admin',
            'admin123',
            'iloveyou',
            '11111111',
            '00000000',
            'abc123',
            'monkey'
        ) );
        if ( is_array( $common ) ) {
            $common_lc = array_map( 'strtolower', $common );
            if ( in_array( $pw_lc, $common_lc, true ) ) {
                return new WP_Error('authica_pw_too_weak', 'too_simple');
            }
        }
        // All the same character (e.g. "aaaaaaaa" or "11111111").
        if ( preg_match( '/^(.)\\1+$/', $password ) ) {
            return new WP_Error('authica_pw_too_weak', 'too_simple');
        }
        // Avoid including username/email local-part.
        $needles = array();
        $u = strtolower( trim( (string) $username ) );
        if ( $u !== '' ) {
            $needles[] = $u;
        }
        $e = strtolower( trim( (string) $email ) );
        if ( $e !== '' ) {
            $parts = explode( '@', $e );
            if ( !empty( $parts[0] ) ) {
                $needles[] = (string) $parts[0];
            }
        }
        foreach ( $needles as $n ) {
            $n = preg_replace( '/\\s+/', '', (string) $n );
            if ( strlen( $n ) >= 3 && false !== strpos( $pw_lc, $n ) ) {
                return new WP_Error('authica_pw_too_weak', 'too_simple');
            }
        }
        // Character class count.
        $classes = 0;
        if ( preg_match( '/[a-z]/', $password ) ) {
            $classes++;
        }
        if ( preg_match( '/[A-Z]/', $password ) ) {
            $classes++;
        }
        if ( preg_match( '/[0-9]/', $password ) ) {
            $classes++;
        }
        if ( preg_match( '/[^a-zA-Z0-9]/', $password ) ) {
            $classes++;
        }
        $min_classes = (int) apply_filters( 'authica_password_min_classes', 3 );
        if ( $min_classes < 1 ) {
            $min_classes = 1;
        }
        if ( $min_classes > 4 ) {
            $min_classes = 4;
        }
        // Allow slightly simpler passwords if they are long.
        if ( strlen( $password ) >= 12 ) {
            $min_classes = min( $min_classes, 2 );
        }
        if ( $classes < $min_classes ) {
            return new WP_Error('authica_pw_too_weak', 'too_simple');
        }
        return true;
    }

}
if ( !function_exists( 'authica_password_policy_message' ) ) {
    /**
     * Convert policy error codes to message (Customizer-aware).
     *
     * @param WP_Error $err
     * @return string
     */
    function authica_password_policy_message(  $err  ) {
        $min_len = (int) apply_filters( 'authica_password_min_length', 8 );
        if ( $min_len < 6 ) {
            $min_len = 6;
        }
        if ( $min_len > 128 ) {
            $min_len = 128;
        }
        /* translators: %d: Minimum password length in characters. */
        $default_short_tpl = __( 'Password must be at least %d characters.', 'authica' );
        $default_short = sprintf( $default_short_tpl, $min_len );
        $msg_short = get_theme_mod( 'authica_error_password_too_short', $default_short );
        $default_weak = __( 'Please choose a stronger password.', 'authica' );
        $msg_weak = get_theme_mod( 'authica_error_password_too_simple', $default_weak );
        $default_same = __( 'New password must be different from your current password.', 'authica' );
        $msg_same = get_theme_mod( 'authica_error_password_same_as_old', $default_same );
        $code = ( is_wp_error( $err ) ? $err->get_error_code() : '' );
        if ( 'authica_pw_too_short' === $code ) {
            return (string) $msg_short;
        }
        if ( 'authica_pw_too_weak' === $code ) {
            return (string) $msg_weak;
        }
        if ( 'authica_pw_same_as_old' === $code ) {
            return (string) $msg_same;
        }
        return __( 'Invalid password.', 'authica' );
    }

}
// Enforce policy on core WordPress flows too (register, profile, reset).
add_filter(
    'registration_errors',
    function ( $errors, $sanitized_user_login, $user_email ) {
        // This hook runs during core registration processing. We only validate.
        // Passwords must remain unsanitized to preserve symbols.
        // phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        if ( isset( $_POST['user_pass'] ) ) {
            $pass = (string) wp_unslash( $_POST['user_pass'] );
            $res = authica_password_policy_check( $pass, $sanitized_user_login, $user_email );
            if ( is_wp_error( $res ) ) {
                $errors->add( $res->get_error_code(), authica_password_policy_message( $res ) );
            }
        }
        // phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        return $errors;
    },
    10,
    3
);
add_filter(
    'validate_password_reset',
    function ( $errors, $user ) {
        if ( !$user || is_wp_error( $user ) ) {
            return $errors;
        }
        // This runs during core password reset processing. We only validate.
        // Passwords must remain unsanitized to preserve symbols.
        // phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        if ( isset( $_POST['pass1'] ) ) {
            $pass = (string) wp_unslash( $_POST['pass1'] );
            // Block re-using the current password.
            if ( '' !== $pass && wp_check_password( $pass, (string) $user->user_pass, (int) $user->ID ) ) {
                $errors->add( 'authica_pw_same_as_old', authica_password_policy_message( new WP_Error('authica_pw_same_as_old', 'same_as_old') ) );
                return $errors;
            }
            $res = authica_password_policy_check( $pass, $user->user_login, $user->user_email );
            if ( is_wp_error( $res ) ) {
                $errors->add( $res->get_error_code(), authica_password_policy_message( $res ) );
            }
        }
        // phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        return $errors;
    },
    10,
    2
);
add_action(
    'user_profile_update_errors',
    function ( $errors, $update, $user ) {
        if ( !$user || !is_object( $user ) ) {
            return;
        }
        // Core profile update; we only validate here.
        // Passwords must remain unsanitized to preserve symbols.
        // phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        $pass1 = ( isset( $_POST['pass1'] ) ? (string) wp_unslash( $_POST['pass1'] ) : '' );
        $pass2 = ( isset( $_POST['pass2'] ) ? (string) wp_unslash( $_POST['pass2'] ) : '' );
        // phpcs:enable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        if ( '' !== $pass1 || '' !== $pass2 ) {
            if ( $pass1 !== $pass2 ) {
                // Core already handles mismatch.
                return;
            }
            // Block re-using the current password.
            if ( '' !== $pass1 && wp_check_password( $pass1, (string) $user->user_pass, (int) $user->ID ) ) {
                $errors->add( 'authica_pw_same_as_old', authica_password_policy_message( new WP_Error('authica_pw_same_as_old', 'same_as_old') ) );
                return;
            }
            $res = authica_password_policy_check( $pass1, (string) $user->user_login, (string) $user->user_email );
            if ( is_wp_error( $res ) ) {
                $errors->add( $res->get_error_code(), authica_password_policy_message( $res ) );
            }
        }
    },
    10,
    3
);
// === /Password Policy ======================================================
// === Licence Helpers (production) =====================================
if ( !function_exists( 'authica_is_demo_mode' ) ) {
    function authica_is_demo_mode() : bool {
        return defined( 'AUTHICA_FORCE_DEMO' ) && AUTHICA_FORCE_DEMO;
    }

}
if ( !function_exists( 'authica_is_pro_active' ) ) {
    function authica_is_pro_active() : bool {
        if ( function_exists( 'authica_is_demo_mode' ) && authica_is_demo_mode() ) {
            return false;
        }
        // Cache after plugins_loaded so Freemius state is reliable.
        static $cached;
        if ( isset( $cached ) && did_action( 'plugins_loaded' ) ) {
            /** Allow overrides in tests/edge cases. */
            return (bool) apply_filters( 'authica_is_pro_active', $cached );
        }
        // 1) Separate Pro add-on model.
        if ( defined( 'AUTHICA_PRO_ACTIVE' ) && AUTHICA_PRO_ACTIVE ) {
            $active = true;
        } else {
            // 2) Single-plugin + Freemius plans model.
            $licensed = false;
            if ( function_exists( 'authica_fs' ) ) {
                $fs = authica_fs();
                $licensed = method_exists( $fs, 'is_paying_or_trial' ) && $fs->is_paying_or_trial();
            }
            // Require the PRO payload to be present in this build.
            $base = plugin_dir_path( __FILE__ );
            $pro_dir = $base . 'includes/pro/';
            $has_pro_files = is_dir( $pro_dir ) && file_exists( $pro_dir . 'authica-email-verification.php' ) && file_exists( $pro_dir . 'authica-bot-protection.php' );
            $active = $licensed && $has_pro_files;
        }
        if ( did_action( 'plugins_loaded' ) ) {
            $cached = $active;
        }
        /**
         * Filter: authica_is_pro_active
         *
         * @param bool $active Computed active state.
         */
        return (bool) apply_filters( 'authica_is_pro_active', $active );
    }

}
function authica_has_feature(  string $feature  ) : bool {
    if ( function_exists( 'authica_is_demo_mode' ) && authica_is_demo_mode() ) {
        return false;
    }
    // If you model features in Freemius, prefer that:
    if ( function_exists( 'authica_fs' ) && method_exists( authica_fs(), 'has_feature' ) ) {
        return authica_fs()->has_feature( $feature );
    }
    // Back-compat: if Pro add-on is present, all features are available.
    return defined( 'AUTHICA_PRO_ACTIVE' ) && AUTHICA_PRO_ACTIVE;
}

// Helper to require the right file depending on a feature flag
function authica_require_feature(  string $feature, string $pro_path, string $demo_path  ) : void {
    $base = plugin_dir_path( __FILE__ );
    $file = ( authica_has_feature( $feature ) || authica_is_pro_active() ? $base . $pro_path : $base . $demo_path );
    if ( file_exists( $file ) ) {
        require_once $file;
    }
}

function authica_get_license_plan() : string {
    if ( function_exists( 'authica_is_demo_mode' ) && authica_is_demo_mode() ) {
        return 'free';
    }
    // 'free' | 'single' | '5-sites' | 'agency'
    $plan = get_option( 'authica_license_plan', 'free' );
    // normalize just in case
    $allowed = [
        'free',
        'single',
        '5-sites',
        'agency'
    ];
    if ( !in_array( $plan, $allowed, true ) ) {
        $plan = 'free';
    }
    // allow Pro to override without touching options
    return (string) apply_filters( 'authica_license_plan', $plan );
}

function authica_whitelabel_enabled() : bool {
    $wl = (bool) get_option( 'authica_whitelabel', false );
    if ( !$wl && authica_is_pro_active() && authica_get_license_plan() === 'agency' ) {
        $wl = true;
        // auto-enable for Agency
    }
    return (bool) apply_filters( 'authica_whitelabel_enabled', $wl );
}

if ( !function_exists( 'authica_admin_menu_brand_name' ) ) {
    function authica_admin_menu_brand_name() : string {
        return ( authica_whitelabel_enabled() ? __( 'Login Security', 'authica' ) : __( 'Authica', 'authica' ) );
    }

}
if ( !function_exists( 'authica_is_admin_plugin_page' ) ) {
    function authica_is_admin_plugin_page(  string $page_slug = ''  ) : bool {
        $current_page = authica_admin_current_page_slug();
        if ( '' !== $page_slug ) {
            return $current_page === $page_slug;
        }
        if ( '' === $current_page ) {
            return false;
        }
        return 'authica' === $current_page || 0 === strpos( $current_page, 'authica-' ) || 0 === strpos( $current_page, 'authica_' );
    }

}
add_filter( 'admin_body_class', function ( $classes ) {
    if ( function_exists( 'authica_is_admin_plugin_page' ) && authica_is_admin_plugin_page() ) {
        $classes .= ' authica-admin-ui-page';
        if ( function_exists( 'authica_admin_ui_get_effective_mode' ) ) {
            $classes .= ( 'dark' === authica_admin_ui_get_effective_mode() ? ' authica-admin-ui-mode-dark' : ' authica-admin-ui-mode-light' );
        } elseif ( function_exists( 'authica_admin_ui_get_settings' ) ) {
            $authica_admin_ui_settings = authica_admin_ui_get_settings();
            $classes .= ( isset( $authica_admin_ui_settings['mode'] ) && 'dark' === $authica_admin_ui_settings['mode'] ? ' authica-admin-ui-mode-dark' : ' authica-admin-ui-mode-light' );
        }
    }
    return $classes;
} );
if ( !function_exists( 'authica_get_site_limit_for_plan' ) ) {
    function authica_get_site_limit_for_plan(  string $plan  ) : int {
        // Map plans → numeric limit (0 = Unlimited)
        switch ( $plan ) {
            case 'single':
                return 1;
            case '5-sites':
            case '5_sites':
            case '5':
                return 5;
            case 'agency':
                return 0;
            // unlimited
            default:
                return 0;
        }
    }

}
// === Licence Helpers (production) =====================================
// === Bridge Licensing (production) ====================================
function authica_provider_state() : ?array {
    if ( function_exists( 'authica_is_demo_mode' ) && authica_is_demo_mode() ) {
        return array(
            'plan'    => 'free',
            'status'  => 'inactive',
            'source'  => 'forced_demo',
            'license' => null,
        );
    }
    if ( function_exists( 'authica_fs' ) ) {
        $fs = authica_fs();
        $plan = 'free';
        if ( method_exists( $fs, 'is_paying_or_trial' ) && $fs->is_paying_or_trial() ) {
            $plan_obj = ( method_exists( $fs, 'get_plan' ) ? $fs->get_plan() : null );
            // Prefer a slug-like source if available:
            $raw = '';
            if ( $plan_obj && isset( $plan_obj->name ) && is_string( $plan_obj->name ) ) {
                $raw = strtolower( trim( $plan_obj->name ) );
            }
            // Map a few common variants to your internal slugs:
            switch ( $raw ) {
                case 'single':
                case 'single site':
                case 'single-site':
                    $plan = 'single';
                    break;
                case '5 sites':
                case '5-sites':
                case '5_sites':
                case '5':
                    $plan = '5-sites';
                    break;
                case 'agency':
                case 'unlimited':
                    $plan = 'agency';
                    break;
                default:
                    $plan = 'single';
            }
        }
        $limit = authica_get_site_limit_for_plan( $plan );
        $wl = 'agency' === $plan || method_exists( $fs, 'has_feature' ) && $fs->has_feature( 'white_label' );
        $licensee = '';
        if ( method_exists( $fs, 'is_paying' ) && $fs->is_paying() && method_exists( $fs, 'get_account' ) ) {
            $acct = $fs->get_account();
            if ( is_object( $acct ) && !empty( $acct->email ) ) {
                $licensee = (string) $acct->email;
            }
        }
        return array(
            'plan'     => $plan,
            'limit'    => $limit,
            'used'     => 0,
            'wl'       => (bool) $wl,
            'licensee' => $licensee,
        );
    }
    return null;
}

add_filter( 'authica_license_plan', function ( $plan ) {
    $s = authica_provider_state();
    return ( $s && !empty( $s['plan'] ) ? (string) $s['plan'] : $plan );
} );
add_filter(
    'authica_site_limit',
    function ( $limit, $plan ) {
        $s = authica_provider_state();
        return ( $s && isset( $s['limit'] ) ? (int) $s['limit'] : $limit );
    },
    10,
    2
);
add_filter( 'authica_sites_used', function ( $used ) {
    $s = authica_provider_state();
    return ( $s && isset( $s['used'] ) ? (int) $s['used'] : $used );
} );
add_filter( 'authica_whitelabel_enabled', function ( $wl ) {
    $s = authica_provider_state();
    return ( $s && isset( $s['wl'] ) ? (bool) $s['wl'] : $wl );
} );
/** Keep licensee in one place */
add_action( 'admin_init', function () {
    $s = authica_provider_state();
    if ( $s && !empty( $s['licensee'] ) ) {
        $current = get_option( 'authica_license_customer' );
        if ( $current !== (string) $s['licensee'] ) {
            update_option( 'authica_license_customer', (string) $s['licensee'] );
        }
    }
} );
// === Bridge Licensing (production) ====================================
add_filter( 'allowed_redirect_hosts', function ( $hosts ) {
    $hosts[] = 'accounts.google.com';
    $hosts[] = 'github.com';
    $hosts[] = 'www.facebook.com';
    $hosts[] = 'login.microsoftonline.com';
    $hosts[] = 'login.live.com';
    $hosts[] = 'discord.com';
    $hosts[] = 'www.linkedin.com';
    return array_unique( $hosts );
} );
if ( !function_exists( 'authica_admin_current_page_slug' ) ) {
    function authica_admin_current_page_slug() {
        if ( !is_admin() ) {
            return '';
        }
        if ( function_exists( 'get_current_screen' ) ) {
            $screen = get_current_screen();
            if ( $screen instanceof WP_Screen ) {
                if ( !empty( $screen->base ) && false !== strpos( $screen->base, 'authica-' ) ) {
                    if ( isset( $screen->id ) ) {
                        $id = (string) $screen->id;
                        if ( preg_match( '/(?:^|_page_)(authica-[a-z0-9\\-_]+)/', $id, $m ) ) {
                            return sanitize_key( $m[1] );
                        }
                    }
                }
            }
        }
        // Reading the current admin page slug for enqueue/routing only; no state change is performed.
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        return ( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '' );
    }

}
// Load Customizer sections (inside this file, use `add_action('customize_register', ...)`)
require_once plugin_dir_path( __FILE__ ) . 'includes/authica-customize-login.php';
/* ── Customizer CONTROLS (left panel) ─────────────────────────────── */
add_action( 'customize_controls_enqueue_scripts', function () {
    // CSS
    $css_path = plugin_dir_path( __FILE__ ) . 'assets/css/authica-customizer.css';
    if ( file_exists( $css_path ) ) {
        wp_enqueue_style(
            'authica-customizer',
            plugin_dir_url( __FILE__ ) . 'assets/css/authica-customizer.css',
            [],
            filemtime( $css_path )
        );
    }
    // JS (register → translations → enqueue)
    $handle = 'authica-customizer-controls';
    $js_path = plugin_dir_path( __FILE__ ) . 'assets/js/authica-customizer-sidebar.js';
    $js_url = plugin_dir_url( __FILE__ ) . 'assets/js/authica-customizer-sidebar.js';
    if ( file_exists( $js_path ) ) {
        wp_register_script(
            $handle,
            $js_url,
            ['customize-controls', 'wp-i18n'],
            filemtime( $js_path ),
            true
        );
        if ( function_exists( 'wp_set_script_translations' ) ) {
            wp_set_script_translations( $handle, 'authica', plugin_dir_path( __FILE__ ) . 'languages' );
        }
        wp_enqueue_script( $handle );
    }
}, 1000 );
/* ── Customizer PREVIEW (right iframe) ────────────────────────────── */
add_action( 'customize_preview_init', function () {
    $handle = 'authica-customizer-preview';
    $js_path = plugin_dir_path( __FILE__ ) . 'assets/js/authica-customizer-preview.js';
    $js_url = plugin_dir_url( __FILE__ ) . 'assets/js/authica-customizer-preview.js';
    if ( file_exists( $js_path ) ) {
        wp_register_script(
            $handle,
            $js_url,
            ['customize-preview', 'wp-i18n', 'jquery'],
            filemtime( $js_path ),
            true
        );
        if ( function_exists( 'wp_set_script_translations' ) ) {
            wp_set_script_translations( $handle, 'authica', plugin_dir_path( __FILE__ ) . 'languages' );
        }
        wp_localize_script( $handle, 'AuthicaFonts', array(
            'options'      => authica_get_combined_font_labels_for_control(),
            'google_fonts' => authica_get_google_fonts(),
            'system_fonts' => authica_get_system_fonts(),
        ) );
        wp_enqueue_script( $handle );
    }
} );
/* ── Front-end CSS (ONLY Authica preview page) ────────────────────── */
add_action( 'wp_enqueue_scripts', function () {
    // Load only on the Authica preview page.
    $preview_id = (int) get_option( 'authica_preview_page_id' );
    if ( !$preview_id || !is_page( $preview_id ) ) {
        return;
    }
    $path = plugin_dir_path( __FILE__ ) . 'assets/css/authica-login.css';
    if ( file_exists( $path ) ) {
        wp_enqueue_style(
            'authica-style',
            plugin_dir_url( __FILE__ ) . 'assets/css/authica-login.css',
            array(),
            filemtime( $path )
        );
    }
    // If you want Google Fonts on the preview page too:
    if ( function_exists( 'authica_enqueue_google_fonts_style' ) ) {
        authica_enqueue_google_fonts_style();
    }
}, 20 );
/* ── WP Login screen CSS (wp-login.php only) ──────────────────────── */
add_action( 'login_enqueue_scripts', function () {
    $path = plugin_dir_path( __FILE__ ) . 'assets/css/authica-login.css';
    if ( file_exists( $path ) ) {
        wp_enqueue_style(
            'authica-style',
            plugin_dir_url( __FILE__ ) . 'assets/css/authica-login.css',
            array(),
            filemtime( $path )
        );
    }
    if ( function_exists( 'authica_enqueue_google_fonts_style' ) ) {
        authica_enqueue_google_fonts_style();
    }
}, 20 );
add_filter( 'body_class', function ( $classes ) {
    $preview_id = (int) get_option( 'authica_preview_page_id' );
    if ( $preview_id && is_page( $preview_id ) ) {
        $classes[] = 'authica-preview';
    }
    return $classes;
} );
// Load JS in Live Login Page
add_action( 'wp_enqueue_scripts', function () {
    if ( is_page( 'authica' ) || is_page_template( 'templates/authica-login-form.php' ) ) {
        wp_enqueue_script(
            'authica-customizer',
            plugin_dir_url( __FILE__ ) . 'assets/js/authica-login.js',
            ['jquery'],
            filemtime( plugin_dir_path( __FILE__ ) . 'assets/js/authica-login.js' ),
            true
        );
        wp_localize_script( 'authica-customizer', 'AuthicaInputVars', [
            'borderWidth'  => absint( get_theme_mod( 'authica_input_border_width', 1 ) ),
            'borderEmpty'  => get_theme_mod( 'authica_input_border_empty', '#1e73be' ),
            'borderFilled' => get_theme_mod( 'authica_input_border_filled', '#59d600' ),
        ] );
        wp_localize_script( 'authica-customizer', 'AuthicaMessages', [
            'welcome_enabled'            => (bool) get_theme_mod( 'authica_welcome_enable', true ),
            'welcome_style'              => get_theme_mod( 'authica_welcome_style', 'follow' ),
            'welcome_anim'               => get_theme_mod( 'authica_welcome_animation', 'bounce' ),
            'welcome_position'           => get_theme_mod( 'authica_welcome_position', 'top' ),
            'messages_gap'               => absint( get_theme_mod( 'authica_messages_gap', 40 ) ),
            'welcome_login'              => get_theme_mod( 'authica_welcome_login', __( 'Welcome', 'authica' ) ),
            'welcome_registration'       => get_theme_mod( 'authica_welcome_register', __( 'Register For This Site', 'authica' ) ),
            'welcome_lost_password'      => get_theme_mod( 'authica_welcome_lostpass', __( 'Forgot password?', 'authica' ) ),
            'welcome_logout'             => get_theme_mod( 'authica_welcome_logout', __( 'Logout', 'authica' ) ),
            'success_registration'       => get_theme_mod( 'authica_success_registration', __( 'Registration successful!', 'authica' ) ),
            'lost_password_sent'         => get_theme_mod( 'authica_welcome_lost_password_sent', __( 'Password reset link sent!', 'authica' ) ),
            'welcome_resetpass'          => get_theme_mod( 'authica_welcome_resetpass', __( 'Please enter your new password', 'authica' ) ),
            'success_reset_password'     => get_theme_mod( 'authica_success_reset_password', __( 'Your password has been reset successfully!', 'authica' ) ),
            'error_enabled'              => (bool) get_theme_mod( 'authica_error_enable', true ),
            'error_incorrect_username'   => get_theme_mod( 'authica_error_incorrect_username', __( 'Incorrect username', 'authica' ) ),
            'error_incorrect_password'   => get_theme_mod( 'authica_error_incorrect_password', __( 'Incorrect password', 'authica' ) ),
            'error_empty_username'       => get_theme_mod( 'authica_error_empty_username', __( 'Empty Username', 'authica' ) ),
            'error_empty_password'       => get_theme_mod( 'authica_error_empty_password', __( 'Empty Password', 'authica' ) ),
            'error_invalid_email'        => get_theme_mod( 'authica_error_invalid_email', __( 'Invalid Email', 'authica' ) ),
            'error_empty_email'          => get_theme_mod( 'authica_error_empty_email', __( 'Empty Email', 'authica' ) ),
            'error_username_exists'      => get_theme_mod( 'authica_error_username_exists', __( 'Username Already Exist', 'authica' ) ),
            'error_email_exists'         => get_theme_mod( 'authica_error_email_exists', __( 'Email Already Exist', 'authica' ) ),
            'error_forgot_password'      => get_theme_mod( 'authica_error_forgot_password', __( 'Forget Password', 'authica' ) ),
            'error_login_with_email'     => get_theme_mod( 'authica_error_login_with_email', __( 'Login with Email', 'authica' ) ),
            'error_passwords_dont_match' => get_theme_mod( 'authica_error_passwords_dont_match', __( 'Passwords Don\'t Match', 'authica' ) ),
            'error_not_verified'         => get_theme_mod( 'authica_error_not_verified', __( 'Please verify your email', 'authica' ) ),
            'error_email_not_found'      => get_theme_mod( 'authica_error_email_not_found', __( 'No user found with this email.', 'authica' ) ),
            'error_verify_invalid'       => get_theme_mod( 'authica_verify_invalid', __( 'Verification link is invalid or already used.', 'authica' ) ),
        ] );
    }
} );
// Load Google Fonts on the Authica login preview page only
add_action( 'wp_enqueue_scripts', function () {
    if ( is_page_template( 'templates/authica-login-form.php' ) || is_page( 'authica' ) ) {
        authica_enqueue_google_fonts_style();
    }
}, 20 );
// Load AJAX handlers
require_once plugin_dir_path( __FILE__ ) . 'includes/authica-ajax-handlers.php';
// Load Authica login JS
function authica_enqueue_login_js() {
    wp_enqueue_script(
        'authica-login',
        plugin_dir_url( __FILE__ ) . 'assets/js/authica-ajax-login.js',
        array(),
        filemtime( plugin_dir_path( __FILE__ ) . 'assets/js/authica-ajax-login.js' ),
        true
    );
    wp_localize_script( 'authica-login', 'AuthicaLogin', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'action'  => 'authica_ajax_login',
        'nonce'   => wp_create_nonce( 'authica_ajax_login' ),
    ) );
    wp_localize_script( 'authica-login', 'AuthicaRegister', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'action'  => 'authica_register',
        'nonce'   => wp_create_nonce( 'authica_register' ),
    ) );
    wp_localize_script( 'authica-login', 'AuthicaLost', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'action'  => 'authica_lostpass',
        'nonce'   => wp_create_nonce( 'authica_lostpass' ),
    ) );
    wp_localize_script( 'authica-login', 'AuthicaReset', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'action'  => 'authica_reset_password_ajax',
        'nonce'   => wp_create_nonce( 'authica_reset_password_ajax' ),
    ) );
}

add_action( 'login_enqueue_scripts', 'authica_enqueue_login_js' );
add_action( 'wp_enqueue_scripts', 'authica_enqueue_login_js' );
// Remove jquery-migrate from front-end only
add_filter( 'wp_default_scripts', function ( $scripts ) {
    if ( !is_admin() && isset( $scripts->registered['jquery'] ) ) {
        $scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, ['jquery-migrate'] );
    }
} );
// Deregister if enqueued separately (front-end only)
add_action( 'wp_enqueue_scripts', function () {
    if ( !is_admin() && !is_customize_preview() ) {
        wp_deregister_script( 'jquery-migrate' );
    }
}, 20 );
add_filter( 'wp_font_face_headers', '__return_empty_array', 0 );
ob_start();
// Permalink-safe helpers
function authica_get_preview_page_id() : int {
    $id = (int) get_option( 'authica_preview_page_id', 0 );
    return ( $id && get_post_status( $id ) ? $id : 0 );
}

function authica_get_preview_url(  array $args = []  ) : string {
    $id = authica_get_preview_page_id();
    if ( function_exists( 'authica_login_base_url' ) && (bool) get_option( 'authica_hide_login_enabled', false ) ) {
        $base = (string) authica_login_base_url();
    } else {
        $base = ( $id ? get_permalink( $id ) : wp_login_url() );
        // works for Pretty or Plain
    }
    return ( $args ? add_query_arg( array_map( 'rawurlencode', $args ), $base ) : $base );
}

function authica_is_authica_screen() : bool {
    $id = authica_get_preview_page_id();
    return $id && is_page( $id ) || is_page_template( 'templates/authica-login-form.php' );
}

// Activation hook: create preview page
register_activation_hook( __FILE__, function () {
    $page_id = get_option( 'authica_preview_page_id' );
    // If page ID exists but page was deleted or trashed, remove the option
    $page_status = ( $page_id ? get_post_status( $page_id ) : false );
    if ( $page_id && ($page_status === false || $page_status === 'trash') ) {
        delete_option( 'authica_preview_page_id' );
        $page_id = false;
    }
    // Create new preview page if needed
    if ( !$page_id ) {
        $page_id = wp_insert_post( [
            'post_title'   => 'Authica',
            'post_name'    => 'authica',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '[authica_preview_form]',
        ] );
        if ( $page_id && !is_wp_error( $page_id ) ) {
            update_option( 'authica_preview_page_id', $page_id );
            update_post_meta( $page_id, '_wp_page_template', 'templates/authica-login-form.php' );
            if ( empty( get_theme_mod( 'authica_logo_image' ) ) ) {
                set_theme_mod( 'authica_logo_image', plugin_dir_url( __FILE__ ) . 'assets/images/authicavertical.png' );
            }
            if ( empty( get_theme_mod( 'authica_site_icon' ) ) ) {
                set_theme_mod( 'authica_site_icon', plugin_dir_url( __FILE__ ) . 'assets/images/authicashield.png' );
            }
        }
        // --- FLUSH PERMALINKS ---
        flush_rewrite_rules();
    }
} );
/**
 * Authica – Hide preview page
 */
// Preview page ID helper
if ( !function_exists( 'authica_preview_page_id' ) ) {
    function authica_preview_page_id() : int {
        $id = (int) get_option( 'authica_preview_page_id', 0 );
        if ( $id > 0 && 'page' === get_post_type( $id ) ) {
            return $id;
        }
        // Fallback by known preview slugs.
        foreach ( array('authica', 'authica-login-preview') as $preview_slug ) {
            $page = get_page_by_path( $preview_slug, OBJECT, 'page' );
            if ( $page instanceof WP_Post && !empty( $page->ID ) ) {
                $found = (int) $page->ID;
                update_option( 'authica_preview_page_id', $found );
                return $found;
            }
        }
        return 0;
    }

}
if ( !function_exists( 'authica_is_customizer_controls_request' ) ) {
    function authica_is_customizer_controls_request() : bool {
        if ( !is_admin() ) {
            return false;
        }
        global $pagenow;
        if ( 'customize.php' === (string) $pagenow ) {
            return true;
        }
        if ( function_exists( 'get_current_screen' ) ) {
            $screen = get_current_screen();
            if ( $screen instanceof WP_Screen && 'customize' === (string) $screen->id ) {
                return true;
            }
        }
        return false;
    }

}
if ( !function_exists( 'authica_is_authica_customizer_controls_request' ) ) {
    function authica_is_authica_customizer_controls_request() : bool {
        if ( !authica_is_customizer_controls_request() ) {
            return false;
        }
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $authica_flag = ( isset( $_GET['authica'] ) ? sanitize_text_field( wp_unslash( $_GET['authica'] ) ) : '' );
        if ( '1' === $authica_flag ) {
            return true;
        }
        $autofocus_panel = '';
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if ( isset( $_GET['autofocus']['panel'] ) && !is_array( $_GET['autofocus']['panel'] ) ) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            $autofocus_panel = sanitize_key( wp_unslash( $_GET['autofocus']['panel'] ) );
        }
        if ( 'authica_panel' === $autofocus_panel ) {
            return true;
        }
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $preview_url = ( isset( $_GET['url'] ) ? esc_url_raw( wp_unslash( $_GET['url'] ) ) : '' );
        return false !== strpos( $preview_url, 'authica-preview' ) || false !== strpos( $preview_url, 'authica-initial' );
    }

}
add_filter( 'admin_body_class', function ( $classes ) {
    if ( function_exists( 'authica_is_authica_customizer_controls_request' ) && authica_is_authica_customizer_controls_request() ) {
        $classes .= ' authica-customizer authica-customizer-preload';
    }
    return $classes;
} );
if ( !function_exists( 'authica_customizer_boot_lock_css' ) ) {
    function authica_customizer_boot_lock_css() : string {
        return 'html.authica-customizer-boot-lock,html.authica-customizer-boot-lock body{background:#f0f2f5!important;}html.authica-customizer-boot-lock body{overflow:hidden!important;}html.authica-customizer-boot-lock #customize-controls,html.authica-customizer-boot-lock #customize-preview,html.authica-customizer-boot-lock #customize-footer-actions,html.authica-customizer-boot-lock .wp-full-overlay-sidebar,html.authica-customizer-boot-lock .wp-full-overlay-main{opacity:0!important;visibility:hidden!important;pointer-events:none!important;}html.authica-customizer-boot-lock::before,html.authica-customizer-boot-lock::after{content:"";position:fixed;z-index:2147483647;pointer-events:all;}html.authica-customizer-boot-lock::before{inset:0;background:#f0f2f5;}html.authica-customizer-boot-lock::after{inset:50% auto auto 50%;width:46px;height:46px;margin:-23px 0 0 -23px;border:3px solid rgba(34,113,177,.18);border-top-color:#2271b1;border-radius:999px;animation:authica-customizer-preload-spin .8s linear infinite;}@keyframes authica-customizer-preload-spin{to{transform:rotate(360deg);}}';
    }

}
if ( !function_exists( 'authica_add_customizer_html_boot_lock_class' ) ) {
    function authica_add_customizer_html_boot_lock_class(  string $output  ) : string {
        if ( !function_exists( 'authica_is_authica_customizer_controls_request' ) || !authica_is_authica_customizer_controls_request() ) {
            return $output;
        }
        if ( false !== strpos( $output, 'authica-customizer-boot-lock' ) ) {
            return $output;
        }
        if ( preg_match( '/class=(["\'])(.*?)\\1/', $output ) ) {
            return preg_replace(
                '/class=(["\'])(.*?)\\1/',
                'class=$1$2 authica-customizer-boot-lock$1',
                $output,
                1
            );
        }
        return trim( $output . ' class="authica-customizer-boot-lock"' );
    }

}
add_filter(
    'language_attributes',
    'authica_add_customizer_html_boot_lock_class',
    20,
    1
);
if ( !function_exists( 'authica_inject_customizer_prepaint_lock' ) ) {
    function authica_inject_customizer_prepaint_lock(  string $html  ) : string {
        if ( false === stripos( $html, '<html' ) || false === stripos( $html, '<head' ) ) {
            return $html;
        }
        if ( false === strpos( $html, 'authica-customizer-boot-lock' ) ) {
            $html = preg_replace_callback(
                '/<html\\b([^>]*)>/i',
                static function ( array $matches ) : string {
                    $attributes = $matches[1];
                    if ( preg_match( '/class=(["\'])(.*?)\\1/i', $attributes ) ) {
                        $attributes = preg_replace(
                            '/class=(["\'])(.*?)\\1/i',
                            'class=$1$2 authica-customizer-boot-lock$1',
                            $attributes,
                            1
                        );
                    } else {
                        $attributes .= ' class="authica-customizer-boot-lock"';
                    }
                    return '<html' . $attributes . '>';
                },
                $html,
                1
            );
        }
        if ( false !== strpos( $html, 'id="authica-customizer-prepaint-style"' ) ) {
            return $html;
        }
        $boot_lock_css = wp_kses( authica_customizer_boot_lock_css(), array() );
        $payload = '<style id="authica-customizer-prepaint-style">' . $boot_lock_css . '</style>' . "\n";
        $payload .= '<script id="authica-customizer-prepaint-script">document.documentElement.classList.add("authica-customizer-boot-lock");</script>' . "\n";
        return preg_replace(
            '/<head([^>]*)>/i',
            '<head$1>' . "\n" . $payload,
            $html,
            1
        );
    }

}
if ( !function_exists( 'authica_start_customizer_prepaint_buffer' ) ) {
    function authica_start_customizer_prepaint_buffer() : void {
        if ( !function_exists( 'authica_is_authica_customizer_controls_request' ) || !authica_is_authica_customizer_controls_request() ) {
            return;
        }
        ob_start( 'authica_inject_customizer_prepaint_lock' );
    }

}
add_action(
    'load-customize.php',
    'authica_start_customizer_prepaint_buffer',
    0,
    0
);
if ( !function_exists( 'authica_print_customizer_boot_lock_head' ) ) {
    function authica_print_customizer_boot_lock_head() : void {
        if ( !function_exists( 'authica_is_authica_customizer_controls_request' ) || !authica_is_authica_customizer_controls_request() ) {
            return;
        }
        echo '<style id="authica-customizer-boot-lock-style">';
        echo wp_kses( authica_customizer_boot_lock_css(), array() );
        echo '</style>' . "\n";
        echo '<script id="authica-customizer-boot-lock-script">document.documentElement.classList.add("authica-customizer-boot-lock");</script>' . "\n";
    }

}
add_action(
    'admin_head-customize.php',
    'authica_print_customizer_boot_lock_head',
    0,
    0
);
add_action(
    'customize_controls_enqueue_scripts',
    function () {
        if ( !function_exists( 'authica_is_authica_customizer_controls_request' ) || !authica_is_authica_customizer_controls_request() ) {
            return;
        }
        $boot_css = authica_customizer_boot_lock_css() . '
			body.authica-customizer:not(.authica-customizer-ready) #customize-controls,
			body.authica-customizer:not(.authica-customizer-ready) #customize-preview,
			body.authica-customizer:not(.authica-customizer-ready) #customize-footer-actions,
			body.authica-customizer:not(.authica-customizer-ready) .wp-full-overlay-sidebar,
			body.authica-customizer:not(.authica-customizer-ready) .wp-full-overlay-main {
				opacity: 0 !important;
				visibility: hidden !important;
				pointer-events: none !important;
			}

			body.authica-customizer.authica-customizer-preload::before,
			body.authica-customizer.authica-customizer-preload::after {
				content: "";
				position: fixed;
				z-index: 2147483647;
				pointer-events: all;
			}

			body.authica-customizer.authica-customizer-preload::before {
				inset: 0;
				background: #f0f2f5;
			}

			body.authica-customizer.authica-customizer-preload::after {
				inset: 50% auto auto 50%;
				width: 46px;
				height: 46px;
				margin: -23px 0 0 -23px;
				border: 3px solid rgba(34, 113, 177, .18);
				border-top-color: #2271b1;
				border-radius: 999px;
				animation: authica-customizer-preload-spin .8s linear infinite;
			}

			body.authica-customizer.authica-customizer-ready.authica-customizer-preload::before,
			body.authica-customizer.authica-customizer-ready.authica-customizer-preload::after {
				opacity: 0;
				visibility: hidden;
				pointer-events: none;
				transition: opacity .13s ease, visibility .13s ease;
			}
		';
        wp_register_style(
            'authica-customizer-preload-boot',
            false,
            array(),
            '1.0.0'
        );
        wp_enqueue_style( 'authica-customizer-preload-boot' );
        wp_add_inline_style( 'authica-customizer-preload-boot', $boot_css );
    },
    1,
    0
);
if ( !function_exists( 'authica_prime_customizer_global_post' ) ) {
    function authica_prime_customizer_global_post() : void {
        if ( !authica_is_customizer_controls_request() ) {
            return;
        }
        global $post;
        if ( $post instanceof WP_Post ) {
            return;
        }
        $preview_id = authica_preview_page_id();
        if ( $preview_id < 1 ) {
            return;
        }
        $preview_post = get_post( $preview_id );
        if ( !$preview_post instanceof WP_Post ) {
            return;
        }
        $post = $preview_post;
        $GLOBALS['post'] = $preview_post;
    }

}
add_action(
    'admin_init',
    'authica_prime_customizer_global_post',
    1,
    0
);
add_action(
    'current_screen',
    'authica_prime_customizer_global_post',
    1,
    0
);
add_action(
    'load-customize.php',
    'authica_prime_customizer_global_post',
    1,
    0
);
add_action(
    'customize_controls_init',
    'authica_prime_customizer_global_post',
    1,
    0
);
add_action(
    'admin_head-customize.php',
    'authica_prime_customizer_global_post',
    1,
    0
);
add_action(
    'admin_footer-customize.php',
    'authica_prime_customizer_global_post',
    1,
    0
);
// Keep Authica's internal preview page out of navigation menus.
// This also removes old/stale Authica preview menu items from admin/nav UI.
if ( !function_exists( 'authica_cleanup_preview_menu_items' ) ) {
    function authica_cleanup_preview_menu_items() : void {
        if ( !is_admin() || !current_user_can( 'edit_theme_options' ) ) {
            return;
        }
        if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
            return;
        }
        $preview_id = authica_preview_page_id();
        $menu_items = get_posts( array(
            'post_type'              => 'nav_menu_item',
            'post_status'            => 'any',
            'posts_per_page'         => -1,
            'fields'                 => 'ids',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
            'meta_query'             => array(
                // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
                array(
                    'key'   => '_menu_item_type',
                    'value' => 'post_type',
                ),
                array(
                    'key'   => '_menu_item_object',
                    'value' => 'page',
                ),
            ),
        ) );
        foreach ( $menu_items as $menu_item_id ) {
            $menu_item_id = (int) $menu_item_id;
            $object_id = (int) get_post_meta( $menu_item_id, '_menu_item_object_id', true );
            $linked_page = ( $object_id > 0 ? get_post( $object_id ) : null );
            $item_title = get_the_title( $menu_item_id );
            $is_current_preview = $preview_id > 0 && $object_id === $preview_id;
            $is_orphaned_page = $object_id > 0 && !$linked_page instanceof WP_Post;
            $is_authica_title = is_string( $item_title ) && false !== stripos( $item_title, 'authica' );
            $is_missing_authica = $is_orphaned_page && $is_authica_title;
            $is_authica_page = $linked_page instanceof WP_Post && 'page' === $linked_page->post_type && ('authica' === $linked_page->post_name || 'authica-login-preview' === $linked_page->post_name || false !== strpos( (string) $linked_page->post_content, '[authica_preview_form]' ));
            if ( $is_current_preview || $is_orphaned_page || $is_missing_authica || $is_authica_page ) {
                wp_delete_post( $menu_item_id, true );
            }
        }
    }

}
add_action( 'admin_init', 'authica_cleanup_preview_menu_items', 1 );
// Also strip hidden/broken preview page menu items at runtime, in case another
// admin screen reads nav menu items before the cleanup delete has completed.
add_filter(
    'wp_get_nav_menu_items',
    function ( $items ) {
        if ( !is_admin() || !is_array( $items ) || empty( $items ) ) {
            return $items;
        }
        $preview_id = authica_preview_page_id();
        return array_values( array_filter( $items, function ( $item ) use($preview_id) {
            if ( !$item instanceof WP_Post ) {
                return false;
            }
            $item_type = ( isset( $item->type ) ? (string) $item->type : (string) get_post_meta( $item->ID, '_menu_item_type', true ) );
            $object = ( isset( $item->object ) ? (string) $item->object : (string) get_post_meta( $item->ID, '_menu_item_object', true ) );
            if ( 'post_type' !== $item_type || 'page' !== $object ) {
                return true;
            }
            $object_id = ( isset( $item->object_id ) ? (int) $item->object_id : (int) get_post_meta( $item->ID, '_menu_item_object_id', true ) );
            if ( $preview_id > 0 && $object_id === $preview_id ) {
                return false;
            }
            if ( $object_id > 0 && !get_post( $object_id ) instanceof WP_Post ) {
                return false;
            }
            return true;
        } ) );
    },
    10,
    1
);
// Hide from Pages list in admin for all users
add_action( 'pre_get_posts', function ( $query ) {
    if ( is_admin() && $query->is_main_query() && 'page' === (string) $query->get( 'post_type' ) ) {
        $preview_id = authica_preview_page_id();
        if ( $preview_id ) {
            $query->set( 'post__not_in', array($preview_id) );
        }
    }
} );
// Prevent from appearing in Menus
add_filter( 'get_pages', function ( $pages ) {
    $authica_page_id = authica_preview_page_id();
    if ( !$authica_page_id ) {
        return $pages;
    }
    return array_values( array_filter( $pages, function ( $page ) use($authica_page_id) {
        return $page instanceof WP_Post && (int) $page->ID !== (int) $authica_page_id;
    } ) );
} );
// Hide page count for hidden pages
add_filter( 'views_edit-page', function ( $views ) {
    $preview_id = authica_preview_page_id();
    if ( !$preview_id ) {
        return $views;
    }
    $status = get_post_status( $preview_id );
    // publish / draft / private / trash, etc.
    if ( !$status ) {
        return $views;
    }
    // Always decrement "All". Also decrement the bucket matching the preview page status if present.
    $keys = array('all');
    if ( isset( $views[$status] ) ) {
        $keys[] = $status;
    }
    foreach ( $keys as $key ) {
        if ( empty( $views[$key] ) ) {
            continue;
        }
        $views[$key] = preg_replace_callback(
            '/\\((\\d+)\\)/',
            function ( $m ) {
                return '(' . max( 0, (int) $m[1] - 1 ) . ')';
            },
            $views[$key],
            1
        );
    }
    return $views;
}, 999 );
// Hide Authica page from Site Editor / Gutenberg Pages
add_filter(
    'rest_post_dispatch',
    function ( $result, $server, $request ) {
        // Only handle REST responses we can edit.
        if ( !$result instanceof WP_REST_Response ) {
            return $result;
        }
        // Only the Pages collection endpoint.
        if ( '/wp/v2/pages' !== $request->get_route() ) {
            return $result;
        }
        // CRITICAL: Only filter LIST requests. Do NOT touch POST (create), PUT/PATCH (update), etc.
        if ( 'GET' !== $request->get_method() ) {
            return $result;
        }
        $preview_id = (int) authica_preview_page_id();
        if ( !$preview_id ) {
            return $result;
        }
        // Only for logged-in editors (admin UI calls use auth).
        if ( !is_user_logged_in() || !current_user_can( 'edit_pages' ) ) {
            return $result;
        }
        $data = $result->get_data();
        // Only filter COLLECTION responses (numeric array of items).
        // If it's a single page object (assoc array), leave it alone.
        if ( !is_array( $data ) || empty( $data ) || !isset( $data[0] ) || !is_array( $data[0] ) ) {
            return $result;
        }
        $data = array_values( array_filter( $data, function ( $item ) use($preview_id) {
            return (int) ($item['id'] ?? 0) !== $preview_id;
        } ) );
        $result->set_data( $data );
        return $result;
    },
    10,
    3
);
// Hide from Appearance menu
add_action( 'admin_menu', function () {
    // Hide Appearance → Customize
    remove_submenu_page( 'themes.php', 'customize.php' );
    // Hide Appearance → Authica
    remove_submenu_page( 'themes.php', 'authica-form-appearance' );
}, 9999 );
// Hide from Appearance menu CSS
add_action( 'admin_head', function () {
    if ( !current_user_can( 'manage_options' ) ) {
        return;
    }
    echo '<style>
		#adminmenu a[href="customize.php"] { display:none !important; }
		#adminmenu a[href^="customize.php?"] { display:none !important; }
	</style>';
} );
/**
 * Authica – Hide preview page END
 */
// Exclude Authica preview page from FRONT-END search results (VIP-safe: no post__not_in).
add_filter(
    'posts_where',
    function ( $where, $query ) {
        if ( is_admin() || !$query->is_main_query() || !$query->is_search() ) {
            return $where;
        }
        $preview_id = authica_preview_page_id();
        if ( !$preview_id ) {
            return $where;
        }
        global $wpdb;
        return $where . $wpdb->prepare( " AND {$wpdb->posts}.ID <> %d ", $preview_id );
    },
    10,
    2
);
// Yoast: noindex the preview page.
add_filter( 'wpseo_robots', function ( $robots ) {
    $preview_id = authica_preview_page_id();
    if ( $preview_id && is_page( $preview_id ) ) {
        return 'noindex, nofollow';
    }
    return $robots;
} );
// RankMath: noindex the preview page.
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
    $preview_id = authica_preview_page_id();
    if ( $preview_id && is_page( $preview_id ) ) {
        $robots['index'] = 'noindex';
        $robots['follow'] = 'nofollow';
    }
    return $robots;
} );
// Authica preview page redirects
add_action( 'template_redirect', function () {
    if ( is_admin() || wp_doing_ajax() ) {
        return;
    }
    $preview_id = (int) get_option( 'authica_preview_page_id', 0 );
    if ( !$preview_id || !is_page( $preview_id ) ) {
        return;
    }
    if ( function_exists( 'authica_login_base_url' ) && function_exists( 'authica_using_pretty_permalinks' ) && function_exists( 'authica_request_path' ) && function_exists( 'authica_current_request_uri_raw' ) && function_exists( 'authica_front_404_url_with_orig' ) && function_exists( 'authica_sanitize_local_uri' ) && !is_user_logged_in() && !is_customize_preview() && (bool) get_option( 'authica_hide_login_enabled', false ) ) {
        $allowed_request = false;
        if ( authica_using_pretty_permalinks() ) {
            $slug = sanitize_title( (string) get_option( 'authica_public_login_slug', 'authica-login' ) );
            $req = authica_request_path();
            if ( $slug !== '' && preg_match( '#^' . preg_quote( $slug, '#' ) . '/?$#i', $req ) ) {
                $allowed_request = true;
            }
        } else {
            $flag = (int) get_query_var( 'authica_login', 0 );
            if ( 1 !== $flag ) {
                $raw_flag = filter_input( INPUT_GET, 'authica_login', FILTER_UNSAFE_RAW );
                $flag = ( is_string( $raw_flag ) ? absint( wp_unslash( $raw_flag ) ) : 0 );
            }
            if ( 1 === $flag ) {
                $allowed_request = true;
            }
        }
        if ( !$allowed_request ) {
            $mode = (string) get_option( 'authica_wp_login_block_mode', '404' );
            $orig = authica_sanitize_local_uri( authica_current_request_uri_raw() );
            if ( 'page' === $mode ) {
                $block_page_id = (int) get_option( 'authica_block_page_id', 0 );
                $dest = ( $block_page_id && $block_page_id !== $preview_id ? get_permalink( $block_page_id ) : home_url( '/' ) );
                $dest = add_query_arg( array(
                    'authica_blocked_login' => '1',
                    'authica_orig'          => $orig,
                ), $dest );
            } else {
                $dest = authica_front_404_url_with_orig( $orig );
            }
            nocache_headers();
            wp_safe_redirect( $dest, 302 );
            exit;
        }
    }
    // If user is logged in (and not in Customizer), send them to the resolved post-login target
    if ( is_user_logged_in() && !is_customize_preview() ) {
        $user = wp_get_current_user();
        // Read-only param; sanitized+validated below. Nonce is not applicable here.
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only URL hint; no state change
        $raw_req = filter_input(
            INPUT_GET,
            'redirect_to',
            FILTER_UNSAFE_RAW,
            FILTER_NULL_ON_FAILURE
        );
        $raw_req = ( is_string( $raw_req ) ? wp_unslash( $raw_req ) : '' );
        $req = esc_url_raw( $raw_req );
        // sanitize
        $req = wp_validate_redirect( $req, '' );
        // validate (same-origin default)
        // Sanitize + validate (same-origin by default)
        $req = esc_url_raw( $raw_req );
        $req = wp_validate_redirect( $req, '' );
        $dest = ( function_exists( 'authica_resolve_post_login_redirect' ) ? authica_resolve_post_login_redirect( $user, $req ) : admin_url() );
        nocache_headers();
        wp_safe_redirect( $dest, 302 );
        exit;
    }
    // If registration is disabled, force login view when ?show=register is requested.
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
    $show = ( isset( $_GET['show'] ) ? sanitize_key( wp_unslash( $_GET['show'] ) ) : '' );
    if ( 'register' === $show && !get_option( 'users_can_register' ) ) {
        $target = add_query_arg( 'show', 'login', get_permalink( $preview_id ) );
        /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
        $current_show = ( isset( $_GET['show'] ) ? sanitize_key( wp_unslash( $_GET['show'] ) ) : '' );
        if ( 'login' !== $current_show ) {
            nocache_headers();
            wp_safe_redirect( $target );
            exit;
        }
    }
} );
// Favicon site-wide
add_filter( 'get_site_icon_url', function ( $default_url ) {
    $use_global = get_theme_mod( 'authica_favicon_global', false );
    $custom_id = get_theme_mod( 'authica_site_icon' );
    if ( $use_global && $custom_id ) {
        $custom_url = wp_get_attachment_url( $custom_id );
        if ( $custom_url ) {
            return $custom_url;
        }
    }
    return $default_url;
} );
// === Redirect helpers (prefixed) ===
if ( !function_exists( 'authica_same_origin' ) ) {
    function authica_same_origin(  string $url  ) : bool {
        if ( $url === '' ) {
            return false;
        }
        $home = wp_parse_url( home_url() );
        $dst = wp_parse_url( $url );
        // Relative URL → same origin
        if ( empty( $dst['host'] ) ) {
            return true;
        }
        // Normalize hosts (strip leading www.)
        $home_host = ( isset( $home['host'] ) ? preg_replace( '/^www\\./i', '', $home['host'] ) : '' );
        $dst_host = ( isset( $dst['host'] ) ? preg_replace( '/^www\\./i', '', $dst['host'] ) : '' );
        // Compare hosts only; allow http↔https and ignore ports
        return $home_host !== '' && $home_host === $dst_host;
    }

}
if ( !function_exists( 'authica_safe_redirect' ) ) {
    function authica_safe_redirect(  string $url, string $fallback  ) : string {
        $fallback = ( $fallback ?: home_url( '/' ) );
        // Same-origin only
        if ( !authica_same_origin( $url ) ) {
            $url = $fallback;
        }
        // Get current request path+query safely (fixes MissingUnslash/InputNotSanitized).
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only server param
        $request_uri = filter_input(
            INPUT_SERVER,
            'REQUEST_URI',
            FILTER_UNSAFE_RAW,
            FILTER_NULL_ON_FAILURE
        );
        $request_uri = ( is_string( $request_uri ) ? wp_unslash( $request_uri ) : '' );
        // Keep only path + query from the current request
        $cur_path = (string) (wp_parse_url( $request_uri, PHP_URL_PATH ) ?? '');
        $cur_query = (string) (wp_parse_url( $request_uri, PHP_URL_QUERY ) ?? '');
        $cur_pathq = $cur_path . (( $cur_query !== '' ? '?' . $cur_query : '' ));
        // Build absolute current URL (avoid passing a leading "/" into admin_url()).
        $current = ( is_admin() ? admin_url( ltrim( $cur_pathq, '/' ) ) : home_url( $cur_pathq ) );
        // Normalize destination to absolute for comparison
        $url_abs = wp_validate_redirect( $url, $fallback );
        // Prevent redirect loops: same path + same query => fall back
        if ( $url_abs && $current && (wp_parse_url( $url_abs, PHP_URL_PATH ) ?? '') === (wp_parse_url( $current, PHP_URL_PATH ) ?? '') && (wp_parse_url( $url_abs, PHP_URL_QUERY ) ?? '') === (wp_parse_url( $current, PHP_URL_QUERY ) ?? '') ) {
            return esc_url_raw( $fallback );
        }
        return esc_url_raw( wp_validate_redirect( $url, $fallback ) );
    }

}
// --- Unified resolver used by AJAX ---
if ( !function_exists( 'authica_resolve_post_login_redirect' ) ) {
    /**
     * Bridge so both Free and Pro use the same redirect rules.
     * If the Pro resolver exists, delegate to it. Otherwise, fall back
     * to the legacy/free options.
     */
    function authica_resolve_post_login_redirect(  WP_User $user, string $requested = ''  ) : string {
        // Pro path (reads authica_redirect_rules[...])
        if ( function_exists( 'authica_resolve_login_redirect_for_user' ) ) {
            return authica_resolve_login_redirect_for_user( $user, $requested );
        }
        // Legacy/free path (kept for Free build)
        $respect = (bool) get_option( 'authica_redirect_respect_param', true );
        $fallback = (string) get_option( 'authica_redirect_fallback', home_url( '/' ) );
        $role_map = (array) get_option( 'authica_redirect_roles', [] );
        if ( $respect && $requested !== '' && authica_same_origin( $requested ) ) {
            return authica_safe_redirect( $requested, $fallback );
        }
        foreach ( (array) $user->roles as $role ) {
            if ( !empty( $role_map[$role] ) ) {
                return authica_safe_redirect( (string) $role_map[$role], $fallback );
            }
        }
        return authica_safe_redirect( $fallback, home_url( '/' ) );
    }

}
// classic login redirect (run as late as possible)
add_filter(
    'login_redirect',
    function ( $redirect_to, $requested, $user ) {
        $fallback = esc_url_raw( (string) get_option( 'authica_redirect_fallback', home_url( '/' ) ) );
        // Prefer the value WordPress already resolved/passed in.
        $req = ( is_string( $requested ) ? $requested : '' );
        if ( $req === '' ) {
            // Read-only request param; sanitize + validate below.
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only redirect hint; no state change
            $req = (string) (filter_input(
                INPUT_POST,
                'redirect_to',
                FILTER_UNSAFE_RAW,
                FILTER_NULL_ON_FAILURE
            ) ?? '');
            if ( $req === '' ) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only redirect hint; no state change
                $req = (string) (filter_input(
                    INPUT_GET,
                    'redirect_to',
                    FILTER_UNSAFE_RAW,
                    FILTER_NULL_ON_FAILURE
                ) ?? '');
            }
            $req = esc_url_raw( wp_unslash( $req ) );
            // sanitize
            $req = wp_validate_redirect( $req, '' );
            // validate (same-origin default)
        }
        if ( $user instanceof WP_User ) {
            // Your resolver should also sanitize internally, but we pass a validated $req.
            return authica_resolve_post_login_redirect( $user, $req );
        }
        // Fall back to either WP's $redirect_to or our stored fallback, but make it safe.
        $candidate = ( $redirect_to !== '' ? $redirect_to : $fallback );
        return authica_safe_redirect( $candidate, $fallback );
    },
    999,
    3
);
// logout redirect (late)
add_filter(
    'logout_redirect',
    function ( $redirect_to, $requested, $user ) {
        // Sanitize the saved option
        $logout_fallback = esc_url_raw( (string) get_option( 'authica_redirect_logout', home_url( '/' ) ) );
        // Prefer WP's provided requested redirect
        $req = ( is_string( $requested ) ? $requested : '' );
        if ( $req === '' ) {
            // Read-only param; sanitize+validate below (no state change here).
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- reading a redirect hint only
            $req = (string) (filter_input(
                INPUT_POST,
                'redirect_to',
                FILTER_UNSAFE_RAW,
                FILTER_NULL_ON_FAILURE
            ) ?? '');
            if ( $req === '' ) {
                // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- reading a redirect hint only
                $req = (string) (filter_input(
                    INPUT_GET,
                    'redirect_to',
                    FILTER_UNSAFE_RAW,
                    FILTER_NULL_ON_FAILURE
                ) ?? '');
            }
            $req = esc_url_raw( wp_unslash( $req ) );
            // sanitize
            $req = wp_validate_redirect( $req, '' );
            // validate (same-origin default)
        }
        // If a valid requested redirect exists, use it; otherwise fall back to the saved logout URL
        $target = ( $req !== '' ? $req : $logout_fallback );
        // Final safety (prevents loops, enforces same-origin via your helper)
        return authica_safe_redirect( $target, $logout_fallback );
    },
    999,
    3
);
// (Optional) If you still link to the Customizer preview from here:
if ( !function_exists( 'authica_redirect_to_customizer' ) ) {
    function authica_redirect_to_customizer() {
        if ( !current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
        }
        $page_id = (int) get_option( 'authica_preview_page_id' );
        if ( !$page_id ) {
            wp_die( esc_html__( 'Preview page not found.', 'authica' ) );
        }
        $page_url = add_query_arg( array(
            'authica-preview' => '1',
            'authica-initial' => 'login',
        ), get_permalink( $page_id ) );
        // IMPORTANT: this controls where the Customizer "X / Close" returns.
        // Change this slug if your dashboard page slug differs.
        $return_url = admin_url( 'admin.php?page=authica-dashboard' );
        $customizer_url = add_query_arg( array(
            'url'              => rawurlencode( $page_url ),
            'return'           => rawurlencode( $return_url ),
            'authica'          => '1',
            'autofocus[panel]' => 'authica_panel',
        ), admin_url( 'customize.php' ) );
        wp_safe_redirect( $customizer_url );
        exit;
    }

}
/**
 * Ensure the Authica left menu highlights "Dashboard" when coming back
 * from Customizer entry pages (or if a page is just a redirect stub).
 */
add_filter( 'parent_file', function ( $parent_file ) {
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
    $page = ( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '' );
    if ( $page && 0 === strpos( $page, 'authica' ) ) {
        return 'authica';
    }
    return $parent_file;
}, 999 );
add_filter( 'submenu_file', function ( $submenu_file ) {
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
    $page = ( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '' );
    // If this is your Customizer entry page (or your theme-page redirect slug),
    // keep Dashboard highlighted.
    if ( in_array( $page, array('authica-customizer', 'authica-form-appearance'), true ) ) {
        return 'authica-dashboard';
        // change if your dashboard slug differs
    }
    return $submenu_file;
}, 999 );
// Shortcode for preview page
add_shortcode( 'authica_preview_form', function () {
    if ( !current_user_can( 'manage_options' ) ) {
        return '';
    }
    ob_start();
    ?>
    <div class="authica-login-wrapper">
        <form class="authica-login-box">
            <h2>Authica Login</h2>
            <input type="text" placeholder="Username" />
            <input type="password" placeholder="Password" />
            <button type="submit">Login</button>
        </form>
    </div>
    <?php 
    return ob_get_clean();
} );
// Shortcode [authica_links]
add_shortcode( 'authica_links', function () {
    $register_enabled = get_option( 'users_can_register' );
    // Detect Customizer preview
    $is_preview = function_exists( 'is_customize_preview' ) && is_customize_preview();
    $site_name = trim( get_bloginfo( 'name' ) );
    if ( '' === $site_name ) {
        $site_name = __( 'Home Page', 'authica' );
    }
    ob_start();
    ?>
    <div class="authica-links" style="text-align:center; margin:0; padding:0;">
        <div style="display:flex;justify-content:center;flex-wrap:wrap;line-height:1.5;margin:0;">
            <?php 
    if ( $register_enabled ) {
        ?>
                <a href="#" class="authica-show-register" style="margin:0 10px;">
                    <?php 
        esc_html_e( 'Register', 'authica' );
        ?>
                </a>
            <?php 
    }
    ?>
            <a href="#" class="authica-show-lostpass" style="margin:0 10px;">
                <?php 
    esc_html_e( 'Lost your password?', 'authica' );
    ?>
            </a>
        </div>

        <div style="margin-top:8px;">
          <?php 
    if ( $is_preview ) {
        ?>
              <!-- In Customizer preview: show as disabled, not a link -->
              <span class="authica-home-link is-disabled"
                    role="link"
                    aria-disabled="true"
                    title="<?php 
        echo esc_attr__( 'Disabled in Customizer preview', 'authica' );
        ?>"
                    style="margin-top:0px;">
                  &larr; <?php 
        /* translators: %s: Site name used in the "Go to %s" text when shown as disabled. */
        printf( esc_html__( 'Go to %s', 'authica' ), esc_html( $site_name ) );
        ?>
              </span>
          <?php 
    } else {
        ?>
              <!-- Live site: normal link -->
              <a class="authica-home-link"
                 href="<?php 
        echo esc_url( home_url( '/' ) );
        ?>"
                 style="margin-top:0px;">
                  &larr; <?php 
        /* translators: %s: Site name used in the "Go to %s" link text. */
        printf( esc_html__( 'Go to %s', 'authica' ), esc_html( $site_name ) );
        ?>
              </a>
          <?php 
    }
    ?>
        </div>
    </div>
    <?php 
    return ob_get_clean();
} );
// Shortcode [authica_home]
add_shortcode( 'authica_home', function () {
    $site_name = trim( get_bloginfo( 'name' ) );
    if ( $site_name === '' ) {
        $site_name = __( 'Home Page', 'authica' );
    }
    $is_preview = function_exists( 'is_customize_preview' ) && is_customize_preview();
    // Build inline element (no block wrappers, no leading/trailing whitespace)
    ob_start();
    ?>
<span class="authica-home-wrap" style="display:inline">
<?php 
    if ( $is_preview ) {
        ?>
  <span class="authica-home-link is-disabled"
        role="link"
        aria-disabled="true"
        title="<?php 
        echo esc_attr__( 'Disabled in Customizer preview', 'authica' );
        ?>">
    &larr; <?php 
        /* translators: %s: Site name used in the "Go to %s" text when shown as disabled. */
        printf( esc_html__( 'Go to %s', 'authica' ), esc_html( $site_name ) );
        ?>
  </span>
<?php 
    } else {
        ?>
  <a class="authica-home-link"
     href="<?php 
        echo esc_url( home_url( '/' ) );
        ?>"
     style="margin:0;">
    &larr; <?php 
        /* translators: %s: Site name used in the "Go to %s" link text. */
        printf( esc_html__( 'Go to %s', 'authica' ), esc_html( $site_name ) );
        ?>
  </a>
<?php 
    }
    ?>
</span>
    <?php 
    // Trim to avoid wpautop adding stray whitespace lines
    return trim( ob_get_clean() );
} );
// Shortcode [authica_forget_password]
add_shortcode( 'authica_forget_password', function () {
    return '<a href="#" class="authica-show-lostpass authica-forget-link">' . esc_html__( 'Lost your password?', 'authica' ) . '</a>';
} );
// Shortcode [authica_register]
add_shortcode( 'authica_register', function () {
    if ( get_option( 'users_can_register' ) ) {
        return '<a href="#" class="authica-show-register authica-register-link">' . esc_html__( 'Register', 'authica' ) . '</a>';
    }
    return '';
} );
// Shortcode [authica]
add_action( 'init', 'authica_register_shortcodes_and_filters' );
function authica_register_shortcodes_and_filters() {
    // [authica]
    add_shortcode( 'authica', 'authica_shortcode_render' );
    // Allow shortcodes inside these theme_mod fields.
    $hooks = [
        'theme_mod_authica_custom_html_1',
        'theme_mod_authica_custom_html_2',
        'theme_mod_authica_custom_html_3',
        'theme_mod_authica_custom_html_4',
        'theme_mod_authica_custom_html_5'
    ];
    foreach ( $hooks as $hook ) {
        add_filter( $hook, 'authica_do_shortcodes_in_text', 9 );
    }
}

// Shortcode callback: [authica]
function authica_shortcode_render() {
    return 'Authentication by <a href="https://authica.net" class="authica-link" target="_blank" rel="noopener">Authica™</a>';
}

// Run shortcodes if value is a string.
function authica_do_shortcodes_in_text(  $value  ) {
    return ( is_string( $value ) ? do_shortcode( $value ) : $value );
}

// Register custom page template inside the plugin
add_filter( 'theme_page_templates', function ( $templates ) {
    $templates['templates/authica-login-form.php'] = 'Authica Login Preview';
    return $templates;
} );
add_filter( 'template_include', function ( $template ) {
    if ( is_page() && get_the_ID() === intval( get_option( 'authica_preview_page_id' ) ) ) {
        $custom_template = plugin_dir_path( __FILE__ ) . 'templates/authica-login-form.php';
        if ( file_exists( $custom_template ) ) {
            return $custom_template;
        }
    }
    return $template;
} );
// Replace the default WordPress login/register/lost-password screens with your Authica page.
add_action( 'login_init', function () {
    // Don't interfere with AJAX, admin, or REST.
    if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
        return;
    }
    if ( is_admin() ) {
        return;
    }
    if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
        return;
    }
    // Only handle GET requests (POST must reach core).
    $method = ( isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET' );
    if ( $method === 'POST' ) {
        return;
    }
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
    $action = ( isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '' );
    // --- Let core handle these (no redirect) ---
    // Password reset handlers fire via login_form_rp/resetpass; don't pre-empt here.
    if ( $action === 'rp' || $action === 'resetpass' ) {
        return;
    }
    // Core informational/flow states – allow.
    if ( in_array( $action, [
        'checkemail',
        'confirm_admin_email',
        'postpass',
        'loggedout'
    ], true ) ) {
        return;
    }
    // --- Handle logout explicitly so cookies are cleared ---
    if ( $action === 'logout' ) {
        /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
        $nonce = ( isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '' );
        if ( wp_verify_nonce( $nonce, 'log-out' ) ) {
            wp_logout();
            $to = add_query_arg( 'loggedout', 'true', authica_get_preview_url( [
                'show' => 'login',
            ] ) );
            nocache_headers();
            wp_safe_redirect( $to );
            exit;
        }
        // Bad/missing nonce: let core render the error page.
        return;
    }
    // --- Your redirects ---
    if ( $action === 'register' ) {
        wp_safe_redirect( authica_get_preview_url( [
            'show' => 'register',
        ] ) );
        exit;
    }
    if ( $action === 'lostpassword' || $action === 'retrievepassword' ) {
        wp_safe_redirect( authica_get_preview_url( [
            'show' => 'lostpass',
        ] ) );
        exit;
    }
    // Bare /wp-login.php or 'login' → your login UI.
    wp_safe_redirect( authica_get_preview_url( [
        'show' => 'login',
    ] ) );
    exit;
} );
// Separate hook to redirect the reset password link
add_action( 'login_init', 'authica_catch_reset_links', 0 );
add_action( 'login_form_rp', 'authica_catch_reset_links', 0 );
add_action( 'login_form_resetpass', 'authica_catch_reset_links', 0 );
function authica_catch_reset_links() {
    // Only act on GET
    $method = ( isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '' );
    if ( $method === 'POST' ) {
        return;
    }
    // Only on rp/resetpass
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query param used for routing; no data is modified here. */
    $action = ( isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '' );
    if ( $action !== 'rp' && $action !== 'resetpass' ) {
        return;
    }
    // Read & sanitize args
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
    $login = ( isset( $_GET['login'] ) ? sanitize_user( wp_unslash( $_GET['login'] ), true ) : '' );
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended */
    $key = ( isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : '' );
    if ( $login === '' || $key === '' ) {
        return;
    }
    // Validate token with Core; if bad, let Core handle its own error UI
    $user = check_password_reset_key( $key, $login );
    if ( is_wp_error( $user ) ) {
        return;
    }
    // Set the cookie Core uses ("login:key"), session cookie
    $cookie_name = 'wp-resetpass-' . COOKIEHASH;
    $cookie_value = $login . ':' . $key;
    $path = wp_parse_url( site_url( '/' ), PHP_URL_PATH );
    if ( !$path ) {
        $path = '/';
    }
    setcookie(
        $cookie_name,
        $cookie_value,
        0,
        $path,
        COOKIE_DOMAIN,
        is_ssl(),
        true
    );
    // Build Authica reset page URL & preserve locale
    $dest = authica_get_preview_url( [
        'show' => 'resetpass',
    ] );
    $dest = add_query_arg( [
        'login' => $login,
        'key'   => $key,
    ], $dest );
    // Preserve wp_lang in the redirect (read-only param; no privileged action).
    /* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only localization param propagated to redirect; no data is modified */
    $wp_lang_raw = ( isset( $_GET['wp_lang'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['wp_lang'] ) ) : '' );
    if ( $wp_lang_raw !== '' ) {
        // Allow only safe chars, then validate against installed locales.
        $wp_lang = preg_replace( '/[^A-Za-z0-9_\\-]/', '', $wp_lang_raw );
        $allowed_locales = get_available_languages();
        if ( !in_array( 'en_US', $allowed_locales, true ) ) {
            $allowed_locales[] = 'en_US';
        }
        if ( in_array( $wp_lang, $allowed_locales, true ) ) {
            $dest = add_query_arg( 'wp_lang', $wp_lang, $dest );
        }
    }
    // Allow host for safe redirect
    add_filter( 'allowed_redirect_hosts', static function ( $hosts ) use($dest) {
        $h = wp_parse_url( $dest, PHP_URL_HOST );
        if ( $h ) {
            $hosts[] = $h;
            $hosts[] = ( strpos( $h, 'www.' ) === 0 ? substr( $h, 4 ) : 'www.' . $h );
        }
        return array_unique( $hosts );
    } );
    nocache_headers();
    if ( !headers_sent() ) {
        wp_safe_redirect( $dest, 302 );
        exit;
    }
    // Fallback if some notice already sent headers
    echo '<script>location.replace(' . wp_json_encode( $dest ) . ');</script>';
    exit;
}

// Strength Meter Loads on Enter New Pass Form
add_action( 'wp_enqueue_scripts', function () {
    // Use your actual Authica page check here!
    if ( authica_is_authica_screen() ) {
        wp_enqueue_script( 'zxcvbn-async' );
        wp_enqueue_script( 'password-strength-meter' );
    }
} );
// Force HTTPS for All Media URLs
add_filter( 'wp_get_attachment_url', function ( $url ) {
    return preg_replace( '/^http:/i', 'https:', $url );
} );
add_filter( 'wp_get_attachment_url', function ( $url ) {
    return preg_replace( '/^http:/i', 'https:', $url );
} );
// Force HTTPS for any media URL (used in Customizer preview)
function authica_force_https_url(  $url  ) {
    return preg_replace( '/^http:/i', 'https:', $url );
}

// Load System font stacks
function authica_get_system_fonts() {
    return array(
        'Arial'           => 'Arial, "Noto Sans", Helvetica, sans-serif',
        'Helvetica'       => '"Helvetica Neue", Helvetica, Arial, "Noto Sans", sans-serif',
        'Georgia'         => 'Georgia, "Noto Serif", serif',
        'Times New Roman' => '"Times New Roman", Times, "Noto Serif", "Droid Serif", serif',
        'Courier New'     => '"Courier New", Courier, "Noto Sans Mono", monospace',
        'Verdana'         => 'Verdana, "DejaVu Sans", "Noto Sans", sans-serif',
        'Tahoma'          => 'Tahoma, Verdana, "Noto Sans", sans-serif',
        'Trebuchet MS'    => '"Trebuchet MS", "Segoe UI", "Noto Sans", sans-serif',
        'Impact'          => 'Impact, Haettenschweiler, "Arial Narrow Bold", sans-serif',
        'Comic Sans MS'   => '"Comic Sans MS", "Comic Neue", "Noto Sans", cursive, sans-serif',
    );
}

// Load Google fonts: keep canonical keys/values
function authica_get_google_fonts() {
    return array(
        'Roboto'                => 'Roboto',
        'Open Sans'             => 'Open Sans',
        'Lato'                  => 'Lato',
        'Montserrat'            => 'Montserrat',
        'Poppins'               => 'Poppins',
        'Playfair Display'      => 'Playfair Display',
        'Oswald'                => 'Oswald',
        'Raleway'               => 'Raleway',
        'Pacifico'              => 'Pacifico',
        'Dancing Script'        => 'Dancing Script',
        'Great Vibes'           => 'Great Vibes',
        'Lobster'               => 'Lobster',
        'Caveat'                => 'Caveat',
        'Bangers'               => 'Bangers',
        'Shadows Into Light'    => 'Shadows Into Light',
        'Architects Daughter'   => 'Architects Daughter',
        'Indie Flower'          => 'Indie Flower',
        'Amatic SC'             => 'Amatic SC',
        'Baloo 2'               => 'Baloo 2',
        'Fredoka'               => 'Fredoka',
        'Nunito'                => 'Nunito',
        'Nunito Sans'           => 'Nunito Sans',
        'Inter'                 => 'Inter',
        'Work Sans'             => 'Work Sans',
        'Source Sans Pro'       => 'Source Sans Pro',
        'Noto Sans'             => 'Noto Sans',
        'Mulish'                => 'Mulish',
        'Rubik'                 => 'Rubik',
        'IBM Plex Sans'         => 'IBM Plex Sans',
        'DM Sans'               => 'DM Sans',
        'Mukta'                 => 'Mukta',
        'Fira Sans'             => 'Fira Sans',
        'Hind'                  => 'Hind',
        'Karla'                 => 'Karla',
        'Asap'                  => 'Asap',
        'Titillium Web'         => 'Titillium Web',
        'Exo 2'                 => 'Exo 2',
        'Barlow'                => 'Barlow',
        'Quicksand'             => 'Quicksand',
        'Maven Pro'             => 'Maven Pro',
        'Varela Round'          => 'Varela Round',
        'Jost'                  => 'Jost',
        'Heebo'                 => 'Heebo',
        'Prompt'                => 'Prompt',
        'Kanit'                 => 'Kanit',
        'Urbanist'              => 'Urbanist',
        'Plus Jakarta Sans'     => 'Plus Jakarta Sans',
        'Manrope'               => 'Manrope',
        'Be Vietnam Pro'        => 'Be Vietnam Pro',
        'Catamaran'             => 'Catamaran',
        'Libre Franklin'        => 'Libre Franklin',
        'Palanquin'             => 'Palanquin',
        'Signika'               => 'Signika',
        'Signika Negative'      => 'Signika Negative',
        'Merriweather'          => 'Merriweather',
        'Roboto Slab'           => 'Roboto Slab',
        'Lora'                  => 'Lora',
        'Crimson Text'          => 'Crimson Text',
        'Cormorant Garamond'    => 'Cormorant Garamond',
        'Bitter'                => 'Bitter',
        'Spectral'              => 'Spectral',
        'Domine'                => 'Domine',
        'PT Serif'              => 'PT Serif',
        'Noto Serif'            => 'Noto Serif',
        'Cardo'                 => 'Cardo',
        'Vollkorn'              => 'Vollkorn',
        'Alegreya'              => 'Alegreya',
        'Alegreya SC'           => 'Alegreya SC',
        'Playfair Display SC'   => 'Playfair Display SC',
        'Cormorant'             => 'Cormorant',
        'Libre Baskerville'     => 'Libre Baskerville',
        'Cinzel'                => 'Cinzel',
        'Cinzel Decorative'     => 'Cinzel Decorative',
        'Prata'                 => 'Prata',
        'Old Standard TT'       => 'Old Standard TT',
        'DM Serif Text'         => 'DM Serif Text',
        'DM Serif Display'      => 'DM Serif Display',
        'Abril Fatface'         => 'Abril Fatface',
        'Alfa Slab One'         => 'Alfa Slab One',
        'Arvo'                  => 'Arvo',
        'Zilla Slab'            => 'Zilla Slab',
        'Rokkitt'               => 'Rokkitt',
        'Francois One'          => 'Francois One',
        'Fjalla One'            => 'Fjalla One',
        'Anton'                 => 'Anton',
        'Bebas Neue'            => 'Bebas Neue',
        'Staatliches'           => 'Staatliches',
        'Righteous'             => 'Righteous',
        'Russo One'             => 'Russo One',
        'Yanone Kaffeesatz'     => 'Yanone Kaffeesatz',
        'Exo'                   => 'Exo',
        'Teko'                  => 'Teko',
        'Comfortaa'             => 'Comfortaa',
        'Baloo Bhai 2'          => 'Baloo Bhai 2',
        'Baloo Tamma 2'         => 'Baloo Tamma 2',
        'Fredoka One'           => 'Fredoka One',
        'Kodchasan'             => 'Kodchasan',
        'Sacramento'            => 'Sacramento',
        'Satisfy'               => 'Satisfy',
        'Courgette'             => 'Courgette',
        'Kaushan Script'        => 'Kaushan Script',
        'Alex Brush'            => 'Alex Brush',
        'Allura'                => 'Allura',
        'Parisienne'            => 'Parisienne',
        'Herr Von Muellerhoff'  => 'Herr Von Muellerhoff',
        'Tangerine'             => 'Tangerine',
        'Marck Script'          => 'Marck Script',
        'Yellowtail'            => 'Yellowtail',
        'Pinyon Script'         => 'Pinyon Script',
        'Handlee'               => 'Handlee',
        'Gloria Hallelujah'     => 'Gloria Hallelujah',
        'Patrick Hand'          => 'Patrick Hand',
        'Patrick Hand SC'       => 'Patrick Hand SC',
        'Covered By Your Grace' => 'Covered By Your Grace',
        'Permanent Marker'      => 'Permanent Marker',
        'Rock Salt'             => 'Rock Salt',
        'Nothing You Could Do'  => 'Nothing You Could Do',
        'Coming Soon'           => 'Coming Soon',
        'Reenie Beanie'         => 'Reenie Beanie',
        'Kalam'                 => 'Kalam',
        'Gochi Hand'            => 'Gochi Hand',
        'Short Stack'           => 'Short Stack',
        'Chewy'                 => 'Chewy',
        'Londrina Solid'        => 'Londrina Solid',
        'Londrina Outline'      => 'Londrina Outline',
        'Luckiest Guy'          => 'Luckiest Guy',
        'Boogaloo'              => 'Boogaloo',
        'Gluten'                => 'Gluten',
        'Concert One'           => 'Concert One',
        'Lilita One'            => 'Lilita One',
        'Bungee'                => 'Bungee',
        'Bungee Shade'          => 'Bungee Shade',
        'Source Code Pro'       => 'Source Code Pro',
        'JetBrains Mono'        => 'JetBrains Mono',
        'Inconsolata'           => 'Inconsolata',
        'Fira Code'             => 'Fira Code',
        'Share Tech Mono'       => 'Share Tech Mono',
        'Space Mono'            => 'Space Mono',
        'Major Mono Display'    => 'Major Mono Display',
    );
}

// Load Combined fonts for VALUE usage
function authica_get_combined_fonts() {
    $options = authica_get_system_fonts();
    if ( get_theme_mod( 'authica_enable_google_fonts', false ) ) {
        // Merge Google families as additional choices (value = canonical family name)
        $options = $options + authica_get_google_fonts();
    }
    return $options;
}

// Collect selected Google fonts from Customizer
function authica_get_selected_google_fonts() {
    if ( !get_theme_mod( 'authica_enable_google_fonts', false ) ) {
        return array();
    }
    // Fonts used by Authica (from theme_mods)
    $candidates = array(
        get_theme_mod( 'authica_title_font_family', '' ),
        get_theme_mod( 'authica_form_text_font', '' ),
        get_theme_mod( 'authica_input_font', '' ),
        get_theme_mod( 'authica_button_font_family', '' ),
        get_theme_mod( 'authica_message_font_family', '' ),
        get_theme_mod( 'authica_footer_font_family', '' )
    );
    $selected = array();
    foreach ( $candidates as $font ) {
        $font = trim( (string) $font );
        if ( $font === '' ) {
            continue;
        }
        // Strip " (Google)" suffix if it's ever stored that way
        $clean = preg_replace( '/\\s*\\(Google\\)\\s*$/', '', $font );
        if ( !in_array( $clean, $selected, true ) ) {
            $selected[] = $clean;
        }
    }
    return $selected;
}

function authica_get_google_fonts_url_from_settings() {
    // Get the list of selected Google font families (e.g. [ 'Poppins', 'Oswald' ])
    $fonts = authica_get_selected_google_fonts();
    if ( empty( $fonts ) ) {
        return '';
    }
    // Convert "Poppins" → "Poppins", "Playfair Display" → "Playfair+Display", etc.
    $families = array_map( static function ( $font ) {
        return str_replace( ' ', '+', trim( $font ) );
    }, $fonts );
    // Classic Google Fonts endpoint – very tolerant and reliable
    $family_param = implode( '|', $families );
    return 'https://fonts.googleapis.com/css?family=' . implode( '|', $families ) . '&display=swap';
}

function authica_enqueue_google_fonts_style() {
    $url = authica_get_google_fonts_url_from_settings();
    if ( $url ) {
        // Use plugin version (or theme version) as a generic cache-buster.
        $version = ( defined( 'AUTHICA_VERSION' ) ? AUTHICA_VERSION : wp_get_theme()->get( 'Version' ) );
        wp_enqueue_style(
            'authica-google-fonts',
            $url,
            array(),
            $version
        );
    }
}

// Separate helper for UI LABELS ONLY
function authica_get_combined_font_labels_for_control() {
    $labels = authica_get_system_fonts();
    // Convert stacks to clean labels for the dropdown
    foreach ( $labels as $k => $stack ) {
        $labels[$k] = $k;
    }
    if ( get_theme_mod( 'authica_enable_google_fonts', false ) ) {
        foreach ( authica_get_google_fonts() as $k => $v ) {
            $labels[$k] = $v . ' (Google)';
            // label decoration ONLY
        }
    }
    return $labels;
}

// Font localize to pass labels for the dropdown
add_action( 'customize_controls_enqueue_scripts', function () {
    wp_enqueue_script(
        'authica-font-picker',
        plugins_url( 'assets/js/authica-font-picker.js', __FILE__ ),
        array('jquery', 'customize-controls'),
        ( file_exists( plugin_dir_path( __FILE__ ) . 'assets/js/authica-font-picker.js' ) ? filemtime( plugin_dir_path( __FILE__ ) . 'assets/js/authica-font-picker.js' ) : (( defined( 'AUTHICA_VERSION' ) ? AUTHICA_VERSION : '1.0' )) ),
        true
    );
    wp_localize_script( 'authica-font-picker', 'AuthicaFonts', array(
        'options'      => authica_get_combined_font_labels_for_control(),
        'google_fonts' => authica_get_google_fonts(),
        'system_fonts' => authica_get_system_fonts(),
    ) );
} );
// Custom Query Vars
add_filter( 'query_vars', function ( $vars ) {
    $vars[] = 'authica_verify_result';
    $vars[] = 'msg';
    $vars[] = 'uid';
    $vars[] = 'token';
    return $vars;
} );
// Load shared Authica UI assets on Authica admin pages only.
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    unset($hook);
    if ( !function_exists( 'authica_is_admin_plugin_page' ) || !authica_is_admin_plugin_page() ) {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only current page check for asset loading.
    $page = ( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '' );
    $is_dashboard_page = in_array( $page, array('authica', 'authica-dashboard'), true );
    $is_ui_core_page = in_array( $page, array('authica-ui-elements-page', 'authica-ui-elements'), true );
    $is_email_verification_page = 'authica-email_verification' === $page;
    $is_bot_protection_page = 'authica-captcha' === $page;
    $is_hide_login_page = 'authica-hide-login' === $page;
    $is_redirect_rules_page = 'authica-redirects' === $page;
    $is_ip_restriction_page = 'authica-ip_restriction' === $page;
    $is_brute_page = 'authica-brute' === $page;
    $is_2fa_page = 'authica-2fa' === $page;
    $is_logging_page = 'authica-logging' === $page;
    $is_emergency_lockout_page = 'authica-emergency_lockout' === $page;
    $is_backup_page = 'authica-backup' === $page;
    $is_login_methods_page = 'authica-social-login' === $page;
    $is_waf_page = 'authica-waf' === $page;
    $is_admin_settings_page = 'authica-admin-settings' === $page;
    $shared_css_rel = 'includes/ui-core/authica-ui-elements.css';
    $shared_css_url = plugins_url( $shared_css_rel, __FILE__ );
    $shared_css_file = plugin_dir_path( __FILE__ ) . $shared_css_rel;
    $shared_css_ver = ( file_exists( $shared_css_file ) ? (string) filemtime( $shared_css_file ) : AUTHICA_VERSION );
    wp_enqueue_style(
        'authica-ui-elements',
        $shared_css_url,
        array(),
        $shared_css_ver
    );
    if ( function_exists( 'authica_admin_ui_get_inline_css_variables' ) ) {
        wp_add_inline_style( 'authica-ui-elements', authica_admin_ui_get_inline_css_variables() );
    }
    $shared_js_rel = 'includes/ui-core/authica-ui-elements.js';
    $shared_js_url = plugins_url( $shared_js_rel, __FILE__ );
    $shared_js_file = plugin_dir_path( __FILE__ ) . $shared_js_rel;
    $shared_js_ver = ( file_exists( $shared_js_file ) ? (string) filemtime( $shared_js_file ) : AUTHICA_VERSION );
    wp_enqueue_script(
        'authica-ui-elements',
        $shared_js_url,
        array(),
        $shared_js_ver,
        true
    );
    if ( $is_dashboard_page ) {
        $dashboard_css_rel = 'assets/css/authica-dashboard.css';
        $dashboard_css_url = plugins_url( $dashboard_css_rel, __FILE__ );
        $dashboard_css_file = plugin_dir_path( __FILE__ ) . $dashboard_css_rel;
        $dashboard_css_ver = ( file_exists( $dashboard_css_file ) ? (string) filemtime( $dashboard_css_file ) : AUTHICA_VERSION );
        wp_enqueue_style(
            'authica-dashboard',
            $dashboard_css_url,
            array('authica-ui-elements'),
            $dashboard_css_ver
        );
        $js_rel_path = 'assets/js/authica-dashboard.js';
        $js_url = plugins_url( $js_rel_path, __FILE__ );
        $js_file = plugin_dir_path( __FILE__ ) . $js_rel_path;
        $js_ver = ( file_exists( $js_file ) ? (string) filemtime( $js_file ) : AUTHICA_VERSION );
        wp_enqueue_script(
            'authica-dashboard',
            $js_url,
            array('authica-ui-elements'),
            $js_ver,
            true
        );
        if ( function_exists( 'authica_admin_ui_get_preset_palette_map' ) ) {
            wp_localize_script( 'authica-dashboard', 'AuthicaDashboardConfig', array(
                'presets'          => authica_admin_ui_get_preset_palette_map(),
                'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
                'widgetOrderNonce' => wp_create_nonce( 'authica_dashboard_widget_order' ),
            ) );
        }
    }
}, 20 );
// Show notice only on Authica > About (PHPCS-safe)
if ( !function_exists( 'authica_is_about_screen' ) ) {
    function authica_is_about_screen() : bool {
        if ( !is_admin() ) {
            return false;
        }
        // Slugs you consider "about/welcome" pages.
        $about_slugs = apply_filters( 'authica_about_slugs', array('authica-about', 'authica-welcome') );
        // 1) Prefer current screen id (no nonce needed, read-only)
        if ( function_exists( 'get_current_screen' ) ) {
            $screen = get_current_screen();
            if ( $screen ) {
                $about_ids = apply_filters( 'authica_about_screen_ids', array(
                    'toplevel_page_authica-about',
                    'toplevel_page_authica-welcome',
                    'authica_page_authica-about',
                    'authica_page_authica-welcome'
                ) );
                if ( in_array( $screen->id, $about_ids, true ) ) {
                    return true;
                }
            }
        }
        // 2) Fallback: read-only check of ?page= (no state change).
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only detection of current admin page.
        $page = ( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '' );
        return $page && in_array( $page, $about_slugs, true );
    }

}
// AJAX: persist dismissal notice per user
add_action( 'wp_ajax_authica_dismiss_notice', function () {
    check_ajax_referer( 'authica_notice_nonce' );
    $key = ( isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : '' );
    if ( $key === '' ) {
        wp_send_json_error( 'bad_key' );
    }
    $uid = get_current_user_id();
    if ( !$uid ) {
        wp_send_json_error( 'no_user' );
    }
    $map = get_user_meta( $uid, 'authica_dismissed_notices', true );
    if ( !is_array( $map ) ) {
        $map = [];
    }
    $map[$key] = time();
    update_user_meta( $uid, 'authica_dismissed_notices', $map );
    wp_send_json_success();
} );
// Show the notice if not dismissed yet
add_action( 'admin_notices', function () {
    if ( !authica_is_about_screen() ) {
        return;
    }
    // (optional) gate by Pro
    $is_pro = defined( 'AUTHICA_PRO_ACTIVE' ) && AUTHICA_PRO_ACTIVE || (bool) get_option( 'authica_is_pro', false );
    if ( !$is_pro ) {
        return;
    }
    // already dismissed?
    $key = 'pro_thanks_v1';
    $map = get_user_meta( get_current_user_id(), 'authica_dismissed_notices', true );
    if ( is_array( $map ) && isset( $map[$key] ) ) {
        return;
    }
    $nonce = wp_create_nonce( 'authica_notice_nonce' );
    echo '<div class="notice notice-success is-dismissible authica-pro-thanks" data-key="' . esc_attr( $key ) . '">
		<p>🎉 <strong>' . esc_html__( 'Thank you for purchasing Authica™ Pro!', 'authica' ) . '</strong> ' . esc_html__( 'You now have access to Email Verification and Bot Protection, with more on the way.', 'authica' ) . '</p>
	</div>
	<script>
	(function(){
		document.addEventListener("click",function(e){
			var btn = e.target.closest(".authica-pro-thanks .notice-dismiss");
			if(!btn) return;
			var box = btn.closest(".authica-pro-thanks");
			var fd = new FormData();
			fd.append("action","authica_dismiss_notice");
			fd.append("key", box.getAttribute("data-key"));
			fd.append("_ajax_nonce","' . esc_js( $nonce ) . '");
			fetch(ajaxurl,{method:"POST",credentials:"same-origin",body:fd});
		});
	})();
	</script>';
} );
// Temporary helper to reset notice (remove after use).
// Visit any Authica admin page with a nonce-protected URL to re-enable notices.
add_action( 'admin_init', function () {
    if ( !is_admin() || !current_user_can( 'manage_options' ) ) {
        return;
    }
    // Read-only check of the query var (nonce verified below before any mutation).
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Verified with check_admin_referer() before mutating.
    $reset_requested = isset( $_GET['authica_reset_notices'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['authica_reset_notices'] ) );
    if ( !$reset_requested ) {
        return;
    }
    // Verify nonce before doing anything that mutates state.
    check_admin_referer( 'authica_reset_notices', '_authica_nonce' );
    delete_user_meta( get_current_user_id(), 'authica_dismissed_notices' );
    // Clean up the URL (remove query args & nonce) and redirect safely.
    wp_safe_redirect( remove_query_arg( array('authica_reset_notices', '_authica_nonce') ) );
    exit;
} );
// --- Helper for branding ---------------------------------------------------------------
function authica_brand_from_header() : string {
    $site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
    $host = preg_replace( '/^www\\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
    return 'From: ' . $site . ' <no-reply@' . $host . '>';
}

/** 1) User changes their email address */
add_filter(
    'email_change_email',
    function ( $email, $user, $userdata ) {
        $site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
        $email['subject'] = sprintf( 
            /* translators: 1: Site name. */
            __( 'Your email address was changed on %1$s', 'authica' ),
            $site
         );
        $headers = ( isset( $email['headers'] ) ? (array) $email['headers'] : array() );
        $headers[] = authica_brand_from_header();
        $email['headers'] = $headers;
        return $email;
    },
    10,
    3
);
/** 2a) New user notification to the user */
add_filter(
    'wp_new_user_notification_email',
    function ( $email, $user, $blogname ) {
        $site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
        $email['subject'] = sprintf( 
            /* translators: 1: Site name. */
            __( 'Welcome to %1$s', 'authica' ),
            $site
         );
        $headers = ( isset( $email['headers'] ) ? (array) $email['headers'] : array() );
        $headers[] = authica_brand_from_header();
        $email['headers'] = $headers;
        return $email;
    },
    10,
    3
);
/** 2b) New user notification to the admin */
add_filter(
    'wp_new_user_notification_email_admin',
    function ( $email, $user, $blogname ) {
        $site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
        $email['subject'] = sprintf( 
            /* translators: 1: Site name. */
            __( 'New user registered on %1$s', 'authica' ),
            $site
         );
        $headers = ( isset( $email['headers'] ) ? (array) $email['headers'] : array() );
        $headers[] = authica_brand_from_header();
        $email['headers'] = $headers;
        return $email;
    },
    10,
    3
);
/** 3) Admin notification when a user’s password is changed (optional) */
add_filter(
    'wp_password_change_notification_email',
    function ( $email, $user, $blogname ) {
        $site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
        $email['subject'] = sprintf( 
            /* translators: 1: Site name. */
            __( 'A user’s password was changed on %1$s', 'authica' ),
            $site
         );
        $headers = ( isset( $email['headers'] ) ? (array) $email['headers'] : array() );
        $headers[] = authica_brand_from_header();
        $email['headers'] = $headers;
        return $email;
    },
    10,
    3
);
// --- Helper for branding ---------------------------------------------------------------
// --- Helpers for brute IPs -------------------------------------------------------------
if ( !function_exists( 'authica_delete_transients_by_prefix' ) ) {
    /**
     * Delete transients (and their timeouts) that match one or more name prefixes.
     *
     * @param array $prefixes List of transient name prefixes, e.g. array( 'authica_brute_' ).
     */
    function authica_delete_transients_by_prefix(  $prefixes  ) {
        if ( empty( $prefixes ) || !is_array( $prefixes ) ) {
            return;
        }
        global $wpdb;
        foreach ( $prefixes as $prefix ) {
            $prefix = (string) $prefix;
            if ( '' === $prefix ) {
                continue;
            }
            $like_transient = $wpdb->esc_like( '_transient_' . $prefix ) . '%';
            $like_timeout = $wpdb->esc_like( '_transient_timeout_' . $prefix ) . '%';
            /* phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching */
            $wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", $like_transient, $like_timeout ) );
        }
    }

}
if ( !function_exists( 'authica_demo_cleanup_pro_leftovers' ) ) {
    /**
     * When running the DEMO/Free build, clean up leftover Brute/Stealth state from Pro.
     *
     * - Removes brute-added IPs from the deny list (manual entries are preserved).
     * - Clears brute/stealth meta + transients.
     * - Clears the retention cron hook.
     *
     * Runs in admin only. Will re-run on the same version if leftovers exist
     * (fixes PRO → DEMO switching without bumping AUTHICA_VERSION).
     */
    function authica_demo_cleanup_pro_leftovers() {
        if ( !is_admin() || !current_user_can( 'manage_options' ) ) {
            return;
        }
        $ver = ( defined( 'AUTHICA_VERSION' ) ? (string) AUTHICA_VERSION : 'unknown' );
        $done = (string) get_option( 'authica_demo_cleanup_done', '' );
        // Detect leftovers before deciding to skip.
        $meta = get_option( 'authica_brute_deny_meta', array() );
        $stealth_meta = get_option( 'authica_stealth_404_meta', array() );
        $has_brute_leftovers = is_array( $meta ) && !empty( $meta );
        $has_stealth_leftovers = is_array( $stealth_meta ) && !empty( $stealth_meta );
        // If we've already run on this version AND there is nothing left to clean, bail out.
        if ( $done === $ver && !$has_brute_leftovers && !$has_stealth_leftovers ) {
            return;
        }
        // Remove brute-added IPs from the deny list (keep manual entries).
        if ( $has_brute_leftovers ) {
            $deny_raw = (string) get_option( 'authica_ip_deny_list', '' );
            $lines = preg_split( '/\\r\\n|\\r|\\n/', $deny_raw );
            if ( !is_array( $lines ) ) {
                $lines = array();
            }
            $lines = array_values( array_filter( array_map( static function ( $line ) {
                return trim( (string) $line );
            }, $lines ), static function ( $line ) {
                return '' !== $line;
            } ) );
            $remove = array_flip( array_map( 'strval', array_keys( $meta ) ) );
            $new_lines = array_values( array_filter( $lines, static function ( $line ) use($remove) {
                return !isset( $remove[$line] );
            } ) );
            if ( $new_lines !== $lines ) {
                update_option( 'authica_ip_deny_list', implode( "\n", $new_lines ) );
            }
        }
        // Clear stealth transients per-IP (more reliable than prefix-only).
        if ( $has_stealth_leftovers ) {
            foreach ( $stealth_meta as $ip => $row ) {
                $ip = trim( (string) $ip );
                if ( '' === $ip ) {
                    continue;
                }
                $hash = md5( $ip );
                delete_transient( 'authica_stealth_404_' . $hash );
                delete_transient( 'authica_stealth_hits_' . $hash );
            }
        }
        // Clear brute + stealth housekeeping and state.
        if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
            wp_clear_scheduled_hook( 'authica_brute_cleanup_event' );
        }
        delete_option( 'authica_brute_last_cleanup' );
        delete_option( 'authica_brute_deny_meta' );
        delete_option( 'authica_stealth_404_meta' );
        // Optional: if your helper exists, still do a broad transient cleanup.
        if ( function_exists( 'authica_delete_transients_by_prefix' ) ) {
            authica_delete_transients_by_prefix( array('authica_brute_', 'authica_stealth_404_', 'authica_stealth_hits_') );
        }
        update_option( 'authica_demo_cleanup_done', $ver, false );
    }

}
// --- Helpers for brute IPs -------------------------------------------------------------
// Main admin menu and submenus
add_action( 'admin_menu', function () {
    $brand = ( function_exists( 'authica_admin_menu_brand_name' ) ? authica_admin_menu_brand_name() : __( 'Authica', 'authica' ) );
    $settings_title = ( authica_whitelabel_enabled() ? __( 'Login Security Settings', 'authica' ) : __( 'Authica Settings', 'authica' ) );
    add_theme_page(
        $settings_title,
        $brand,
        'manage_options',
        'authica-form-appearance',
        'authica_redirect_to_customizer'
    );
    add_menu_page(
        $brand,
        $brand,
        'manage_options',
        'authica',
        'authica_about_page',
        'dashicons-shield-alt',
        58
    );
    remove_submenu_page( 'authica', 'authica' );
} );
// Load Dashboard and shared Authica admin pages.
if ( is_admin() ) {
    require_once plugin_dir_path( __FILE__ ) . 'includes/authica-security-checkup.php';
    require_once plugin_dir_path( __FILE__ ) . 'includes/authica-dashboard.php';
    require_once plugin_dir_path( __FILE__ ) . 'includes/authica-admin-settings.php';
}
if ( !function_exists( 'authica_should_show_start_trial_menu' ) ) {
    function authica_should_show_start_trial_menu() : bool {
        if ( function_exists( 'authica_is_demo_mode' ) && authica_is_demo_mode() ) {
            return true;
        }
        if ( !function_exists( 'authica_fs' ) ) {
            return false;
        }
        $freemius = authica_fs();
        if ( !is_object( $freemius ) ) {
            return false;
        }
        if ( method_exists( $freemius, 'is_paying_or_trial' ) ) {
            return !(bool) $freemius->is_paying_or_trial();
        }
        if ( method_exists( $freemius, 'can_use_premium_code' ) ) {
            return !(bool) $freemius->can_use_premium_code();
        }
        return true;
    }

}
if ( !function_exists( 'authica_get_start_trial_menu_url' ) ) {
    function authica_get_start_trial_menu_url() : string {
        if ( function_exists( 'authica_ui_get_trial_url' ) ) {
            $trial_url = authica_ui_get_trial_url();
            if ( is_string( $trial_url ) && '' !== trim( $trial_url ) ) {
                return $trial_url;
            }
        }
        return admin_url( 'admin.php?page=authica-pricing' );
    }

}
if ( !function_exists( 'authica_start_trial_menu_redirect' ) ) {
    function authica_start_trial_menu_redirect() : void {
        if ( !current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'authica' ) );
        }
        wp_safe_redirect( authica_get_start_trial_menu_url() );
        exit;
    }

}
add_action( 'admin_menu', function () {
    if ( !current_user_can( 'manage_options' ) || !authica_should_show_start_trial_menu() ) {
        return;
    }
    add_submenu_page(
        'authica',
        __( 'Start Pro Trial', 'authica' ),
        __( 'Start Pro Trial', 'authica' ),
        'manage_options',
        'authica-start-trial',
        'authica_start_trial_menu_redirect'
    );
}, 15 );
add_action( 'admin_menu', function () {
    global $submenu;
    if ( !authica_should_show_start_trial_menu() || empty( $submenu['authica'] ) || !is_array( $submenu['authica'] ) ) {
        return;
    }
    $items = $submenu['authica'];
    $dashboard = null;
    $start_trial = null;
    $others = array();
    foreach ( $items as $item ) {
        $slug = ( isset( $item[2] ) ? (string) $item[2] : '' );
        if ( 'authica-dashboard' === $slug ) {
            $dashboard = $item;
            continue;
        }
        if ( 'authica-start-trial' === $slug ) {
            $start_trial = $item;
            continue;
        }
        $others[] = $item;
    }
    if ( null === $start_trial ) {
        return;
    }
    $ordered = array();
    if ( null !== $dashboard ) {
        $ordered[] = $dashboard;
    }
    $ordered[] = $start_trial;
    foreach ( $others as $item ) {
        $ordered[] = $item;
    }
    $submenu['authica'] = array_values( $ordered );
}, 999 );
// Load Customizer (keeps the page REGISTERED so direct access works)
add_action( 'admin_menu', function () {
    add_submenu_page(
        'authica',
        __( 'Appearance', 'authica' ),
        __( 'Appearance', 'authica' ),
        'manage_options',
        'authica-customizer',
        'authica_redirect_to_customizer'
    );
}, 20 );
// Hide it from the left menu UI (safe: does NOT break access like remove_submenu_page does)
add_action( 'admin_head', function () {
    if ( !current_user_can( 'manage_options' ) ) {
        return;
    }
    echo '<style>
		#adminmenu a[href="admin.php?page=authica-customizer"] { display:none !important; }
	</style>';
} );
// Load Backup and Restore
if ( is_admin() ) {
    require_once plugin_dir_path( __FILE__ ) . 'includes/authica-backup.php';
}
// Load the others
add_action( 'plugins_loaded', function () {
    $base = plugin_dir_path( __FILE__ );
    // Always load shared brute retention cleanup (cron + fallback).
    $shared_cleanup = $base . 'includes/authica-brute-retention.php';
    if ( file_exists( $shared_cleanup ) ) {
        require_once $shared_cleanup;
    }
    // Always load shared allow-list retention cleanup (cron + fallback).
    $allow_cleanup = $base . 'includes/authica-allow-retention.php';
    if ( file_exists( $allow_cleanup ) ) {
        require_once $allow_cleanup;
    }
    $authica_ui_core_page = $base . 'includes/ui-core/authica-ui-elements-page.php';
    if ( file_exists( $authica_ui_core_page ) ) {
        require_once $authica_ui_core_page;
    }
    if ( authica_is_pro_active() ) {
        require_once $base . 'includes/pro/authica-email-verification.php';
        require_once $base . 'includes/pro/authica-bot-protection.php';
        require_once $base . 'includes/pro/authica-hide-login.php';
        require_once $base . 'includes/pro/authica-redirect.php';
        require_once $base . 'includes/pro/authica-ip-restriction.php';
        require_once $base . 'includes/pro/authica-user-ip-lock.php';
        require_once $base . 'includes/pro/authica-brute.php';
        require_once $base . 'includes/pro/authica-waf.php';
        require_once $base . 'includes/pro/authica-2fa.php';
        require_once $base . 'includes/pro/authica-logging.php';
        require_once $base . 'includes/pro/authica-emergency-lockout.php';
        require_once $base . 'includes/pro/authica-login-methods.php';
        require_once $base . 'includes/pro/authica-author-slug.php';
        require_once $base . 'includes/pro/authica-widget.php';
    } else {
        // DEMO / Free: clean up leftover Brute/Stealth state once (admin only).
        add_action( 'admin_init', 'authica_demo_cleanup_pro_leftovers' );
        require_once $base . 'includes/demo/authica-email-verification.php';
        require_once $base . 'includes/demo/authica-bot-protection.php';
        require_once $base . 'includes/demo/authica-hide-login.php';
        require_once $base . 'includes/demo/authica-redirect.php';
        require_once $base . 'includes/demo/authica-ip-restriction.php';
        require_once $base . 'includes/demo/authica-brute.php';
        require_once $base . 'includes/demo/authica-waf.php';
        require_once $base . 'includes/demo/authica-2fa.php';
        require_once $base . 'includes/demo/authica-logging.php';
        require_once $base . 'includes/demo/authica-emergency-lockout.php';
        require_once $base . 'includes/demo/authica-login-methods.php';
    }
}, 20 );