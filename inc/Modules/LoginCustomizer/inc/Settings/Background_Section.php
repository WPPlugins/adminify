<?php

namespace WPAdminify\Inc\Modules\LoginCustomizer\Inc\Settings;

use  WPAdminify\Inc\Utils ;
use  WPAdminify\Inc\Modules\LoginCustomizer\Inc\Customize_Model ;
if ( !defined( 'ABSPATH' ) ) {
    die;
}
// Cannot access directly.
class Background_Section extends Customize_Model
{
    public function __construct()
    {
        $this->adminify_background_customizer();
    }
    
    public function get_defaults()
    {
        return [
            'jltwp_adminify_login_bg_video_type'        => 'self_hosted',
            'jltwp_adminify_login_bg_video_self_hosted' => '',
            'jltwp_adminify_login_bg_video_youtube'     => '',
            'jltwp_adminify_login_bg_video_loop'        => true,
            'jltwp_adminify_login_bg_video_poster'      => '',
            'jltwp_adminify_login_bg_slideshow'         => '',
            'jltwp_adminify_login_bg_type'              => 'color_image',
            'jltwp_adminify_login_bg_color_opt'         => 'color',
            'jltwp_adminify_login_bg_color'             => array(
            'background-color'      => '',
            'background-position'   => 'center center',
            'background-repeat'     => 'repeat-x',
            'background-attachment' => 'fixed',
            'background-size'       => 'cover',
        ),
            'jltwp_adminify_login_gradient_bg'          => array(
            'background-color'              => '#009e44',
            'background-gradient-color'     => '#81d742',
            'background-gradient-direction' => '135deg',
            'background-position'           => 'center center',
            'background-repeat'             => 'repeat-x',
            'background-attachment'         => 'fixed',
            'background-size'               => 'cover',
            'background-origin'             => 'border-box',
            'background-clip'               => 'padding-box',
            'background-blend-mode'         => 'normal',
        ),
        ];
    }
    
    /**
     * Background Settings
     */
    public function login_customizer_bg_settings( &$bg_fields )
    {
        $bg_fields[] = array(
            'id'      => 'jltwp_adminify_login_bg_type',
            'type'    => 'button_set',
            'options' => array(
            'color_image' => __( 'Color/Image', WP_ADMINIFY_TD ),
            'video'       => __( 'Video', WP_ADMINIFY_TD ),
            'slideshow'   => __( 'Slideshow', WP_ADMINIFY_TD ),
        ),
            'default' => $this->get_default_field( 'jltwp_adminify_login_bg_type' ),
        );
        $bg_fields[] = array(
            'id'         => 'jltwp_adminify_login_bg_color_opt',
            'type'       => 'button_set',
            'options'    => array(
            'color'    => __( 'Color ', WP_ADMINIFY_TD ),
            'gradient' => __( 'Gradient', WP_ADMINIFY_TD ),
        ),
            'default'    => $this->get_default_field( 'jltwp_adminify_login_bg_color_opt' ),
            'dependency' => array(
            'jltwp_adminify_login_bg_type',
            '==',
            'color_image',
            true
        ),
        );
        $bg_fields[] = array(
            'id'         => 'jltwp_adminify_login_bg_color',
            'type'       => 'background',
            'title'      => 'Background',
            'default'    => $this->get_default_field( 'jltwp_adminify_login_bg_color' ),
            'dependency' => array(
            'jltwp_adminify_login_bg_type|jltwp_adminify_login_bg_color_opt',
            '==|==',
            'color_image|color',
            true
        ),
        );
        $bg_fields[] = array(
            'type'       => 'notice',
            'title'      => __( 'Background', WP_ADMINIFY_TD ),
            'style'      => 'warning',
            'content'    => Utils::adminify_upgrade_pro(),
            'dependency' => array(
            'jltwp_adminify_login_bg_type|jltwp_adminify_login_bg_color_opt',
            '==|==',
            'color_image|gradient',
            true
        ),
        );
        $bg_fields[] = array(
            'type'       => 'notice',
            'style'      => 'warning',
            'content'    => Utils::adminify_upgrade_pro(),
            'dependency' => array( 'jltwp_adminify_login_bg_type', 'any', 'video,slideshow' ),
        );
    }
    
    public function adminify_background_customizer()
    {
        if ( !class_exists( 'ADMINIFY' ) ) {
            return;
        }
        $bg_fields = [];
        $this->login_customizer_bg_settings( $bg_fields );
        /**
         * Section: Background Section
         */
        \ADMINIFY::createSection( $this->prefix, array(
            'assign' => 'jltwp_adminify_customizer_bg_section',
            'title'  => __( 'Background', WP_ADMINIFY_TD ),
            'fields' => $bg_fields,
        ) );
    }

}