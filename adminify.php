<?php
/*
  Plugin Name:  WP Adminify
  Plugin URI:   https://master-addons.com
  Description:  Ultimate Admin Dashboard Customizer Panel Theme UI will change your experience of WordPress Dashboard View.
  Version:      1.0.1
  Author: Jewel Theme
  Text Domain: wp-adminify
  License: GPL-2.0+
  License URI: http://www.gnu.org/licenses/gpl-2.0.txt
  Author URI:   https://jeweltheme.com
  */



// No Direct Access Sire !!!
defined('ABSPATH') || exit;
if ( ! function_exists( 'wp_adminify' ) ) {
    // Create a helper function for easy SDK access.
    function wp_adminify() {
        global $wp_adminify;

        if ( ! isset( $wp_adminify ) ) {
            // Activate multisite network integration.
            if ( ! defined( 'WP_FS__PRODUCT_7829_MULTISITE' ) ) {
                define( 'WP_FS__PRODUCT_7829_MULTISITE', true );
            }

            // Include Freemius SDK.
            require_once dirname(__FILE__) . '/inc/freemius/start.php';

            $wp_adminify = fs_dynamic_init( array(
                'id'                  => '7829',
                'slug'                => 'adminify',
                'type'                => 'plugin',
                'public_key'          => 'pk_a0ea61beae7126eb845f7e58a03e5',
                'is_premium'          => false,
                'has_addons'          => false,
                'has_paid_plans'      => false,
                'menu'                => array(
                    'slug'           => 'wp_adminify',
                    'first-path'     => 'themes.php?page=wp_adminify',
                    'account'        => false,
                    'contact'        => false,
                    'support'        => false,
                    'parent'         => array(
                        'slug' => 'themes.php',
                    ),
                ),
            ) );
        }

        return $wp_adminify;
    }

    // Init Freemius.
    wp_adminify();
    // Signal that SDK was initiated.
    do_action( 'wp_adminify_loaded' );
}


// Instantiate Master Addons Class
if ( !class_exists( 'WP_Adminify' ) ) {
    require_once dirname( __FILE__ ) . '/class-wp-adminify.php';
}
