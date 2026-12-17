<?php

/*
Plugin Name: Authica
Plugin URI: https://authica.net
Description: Customizable, secure, branded login for WordPress with Turnstile, TOTP 2FA, lockouts, and login redirects.
Version: 3.4.2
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
// During an edition switch, the active copy owns the shared bootstrap.
if ( function_exists( 'authica_fs' ) ) {
    $authica_active_fs = authica_fs();
    $authica_active_fs->set_basename( !$authica_active_fs->is_premium(), __FILE__ );
    return;
}
if ( defined( 'AUTHICA_FILE' ) ) {
    return;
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
define( 'AUTHICA_VERSION', '3.4.2' );
define( 'AUTHICA_FILE', __FILE__ );
define( 'AUTHICA_DIR', plugin_dir_path( __FILE__ ) );
define( 'AUTHICA_URL', plugin_dir_url( __FILE__ ) );
require_once AUTHICA_DIR . 'includes/authica-bootstrap.php';