<?php

namespace WPAdminify\Inc\Modules\LoginCustomizer\Inc\Settings;

use  WPAdminify\Inc\Utils ;
use  WPAdminify\Inc\Modules\LoginCustomizer\Inc\Customize_Model ;
if ( !defined( 'ABSPATH' ) ) {
    die;
}
// Cannot access directly.
class Login_Form_Fields extends Customize_Model
{
    public function __construct()
    {
        $this->login_form_fields_customizer();
    }
    
    public function get_defaults()
    {
        return [
            'login_form_fields' => array(
            'label_username'          => __( 'Username or Email Address', WP_ADMINIFY_TD ),
            'fields_user_placeholder' => __( 'Username/Email', WP_ADMINIFY_TD ),
            'fields_pass_placeholder' => __( 'Password', WP_ADMINIFY_TD ),
            'label_password'          => __( 'Password', WP_ADMINIFY_TD ),
            'label_remember_me'       => __( 'Remember Me', WP_ADMINIFY_TD ),
            'input_login'             => __( 'Log In', WP_ADMINIFY_TD ),
            'label_lost_password'     => __( 'Lost your password?', WP_ADMINIFY_TD ),
            'label_back_to_site'      => __( 'Back to ', WP_ADMINIFY_TD ),
            'label_register'          => __( 'Register', WP_ADMINIFY_TD ),
            'style_label_font_size'   => 16,
            'style_fields_height'     => 50,
            'style_fields_font_size'  => 16,
            'style_fields_bg'         => '',
            'style_label_color'       => '',
            'style_fields_color'      => '',
            'style_border'            => '',
            'style_border_radius'     => '',
            'fields_margin'           => '',
            'fields_padding'          => '',
            'fields_bs_color'         => 'transparent',
            'fields_bs_hz'            => '',
            'fields_bs_ver'           => '',
            'fields_bs_blur'          => '',
            'fields_bs_spread'        => '',
            'fields_bs_spread_pos'    => '',
        ),
        ];
    }
    
    /**
     * Login Form Fields: Label
     *
     * @param [type] $login_form_fields
     *
     * @return void
     */
    public function login_form_field_label_settings( &$login_form_fields )
    {
        $login_form_fields[] = array(
            'id'      => 'label_username',
            'title'   => __( 'Username', WP_ADMINIFY_TD ),
            'type'    => 'text',
            'default' => $this->get_default_field( 'login_form_fields' )['label_username'],
        );
        $login_form_fields[] = array(
            'id'      => 'label_password',
            'type'    => 'text',
            'title'   => __( 'Password', WP_ADMINIFY_TD ),
            'default' => $this->get_default_field( 'login_form_fields' )['label_password'],
        );
        $login_form_fields[] = array(
            'id'      => 'label_remember_me',
            'type'    => 'text',
            'title'   => __( 'Remember Me', WP_ADMINIFY_TD ),
            'default' => $this->get_default_field( 'login_form_fields' )['label_remember_me'],
        );
        $login_form_fields[] = array(
            'id'      => 'input_login',
            'type'    => 'text',
            'default' => $this->get_default_field( 'login_form_fields' )['input_login'],
            'title'   => __( 'Login', WP_ADMINIFY_TD ),
        );
        $login_form_fields[] = array(
            'title'   => __( 'Register', WP_ADMINIFY_TD ),
            'id'      => 'label_register',
            'type'    => 'text',
            'default' => $this->get_default_field( 'login_form_fields' )['label_register'],
        );
        $login_form_fields[] = array(
            'id'      => 'label_lost_password',
            'type'    => 'text',
            'title'   => __( 'Lost Password', WP_ADMINIFY_TD ),
            'default' => $this->get_default_field( 'login_form_fields' )['label_lost_password'],
        );
        $login_form_fields[] = array(
            'id'      => 'label_back_to_site',
            'type'    => 'text',
            'title'   => __( 'Back to site', WP_ADMINIFY_TD ),
            'default' => $this->get_default_field( 'login_form_fields' )['label_back_to_site'],
        );
    }
    
    /**
     * Login Form Fields: Placeholder
     *
     * @param [type] $login_form_placeholder
     *
     * @return void
     */
    public function login_form_field_placeholder_settings( &$login_form_placeholder )
    {
        $login_form_placeholder[] = array(
            'id'      => 'fields_user_placeholder',
            'type'    => 'text',
            'default' => $this->get_default_field( 'login_form_fields' )['fields_user_placeholder'],
            'title'   => __( 'Username', WP_ADMINIFY_TD ),
        );
        $login_form_placeholder[] = array(
            'id'      => 'fields_pass_placeholder',
            'type'    => 'text',
            'default' => $this->get_default_field( 'login_form_fields' )['fields_pass_placeholder'],
            'title'   => __( 'Password', WP_ADMINIFY_TD ),
        );
    }
    
    /**
     * Login Form Fields: Style
     *
     * @param [type] $login_form_style
     *
     * @return void
     */
    public function login_form_field_style_settings( &$login_form_style )
    {
        $login_form_style[] = array(
            'id'      => 'style_label_font_size',
            'type'    => 'slider',
            'title'   => __( 'Label Font Size', WP_ADMINIFY_TD ),
            'unit'    => 'px',
            'min'     => 8,
            'max'     => 100,
            'step'    => 1,
            'default' => $this->get_default_field( 'login_form_fields' )['style_label_font_size'],
        );
        $login_form_style[] = array(
            'id'      => 'style_fields_height',
            'type'    => 'slider',
            'title'   => __( 'Field Height', WP_ADMINIFY_TD ),
            'unit'    => 'px',
            'min'     => 8,
            'max'     => 100,
            'step'    => 1,
            'default' => $this->get_default_field( 'login_form_fields' )['style_fields_height'],
        );
        $login_form_style[] = array(
            'id'      => 'style_fields_font_size',
            'type'    => 'slider',
            'title'   => __( 'Field Font Size', WP_ADMINIFY_TD ),
            'unit'    => 'px',
            'min'     => 8,
            'max'     => 100,
            'step'    => 1,
            'default' => $this->get_default_field( 'login_form_fields' )['style_fields_font_size'],
        );
        $login_form_style[] = array(
            'type'    => 'notice',
            'title'   => __( 'Field Background', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_style[] = array(
            'id'      => 'style_label_color',
            'type'    => 'color',
            'title'   => __( 'Label Color', WP_ADMINIFY_TD ),
            'default' => $this->get_default_field( 'login_form_fields' )['style_label_color'],
        );
        $login_form_style[] = array(
            'id'      => 'style_fields_color',
            'type'    => 'link_color',
            'title'   => __( 'Input Color', WP_ADMINIFY_TD ),
            'color'   => true,
            'hover'   => false,
            'visited' => false,
            'active'  => false,
            'focus'   => true,
            'default' => $this->get_default_field( 'login_form_fields' )['style_fields_color'],
        );
        $login_form_style[] = array(
            'type'    => 'notice',
            'title'   => __( 'Border', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_style[] = array(
            'type'    => 'notice',
            'title'   => __( 'Border Radius', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
    }
    
    /**
     * Login Form Fields: Advanced
     *
     * @param [type] $login_form_advanced
     *
     * @return void
     */
    public function login_form_field_advanced_settings( &$login_form_advanced )
    {
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Margin', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Field Padding', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_advanced[] = array(
            'type'  => 'subheading',
            'title' => __( 'Box Shadow', WP_ADMINIFY_TD ),
        );
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Color', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Horizontal', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Vertical', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Blur', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Spread', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
        $login_form_advanced[] = array(
            'type'    => 'notice',
            'title'   => __( 'Position', WP_ADMINIFY_TD ),
            'style'   => 'warning',
            'content' => Utils::adminify_upgrade_pro(),
        );
    }
    
    public function login_form_fields_customizer()
    {
        if ( !class_exists( 'ADMINIFY' ) ) {
            return;
        }
        $login_form_fields = [];
        $login_form_placeholder = [];
        $login_form_style = [];
        $login_form_advanced = [];
        $this->login_form_field_label_settings( $login_form_fields );
        $this->login_form_field_placeholder_settings( $login_form_placeholder );
        $this->login_form_field_style_settings( $login_form_style );
        $this->login_form_field_advanced_settings( $login_form_advanced );
        /**
         * Section: Login Form Fields
         */
        \ADMINIFY::createSection( $this->prefix, array(
            'assign' => 'jltwp_adminify_customizer_login_form_fields_section',
            'fields' => array( array(
            'id'   => 'login_form_fields',
            'type' => 'tabbed',
            'tabs' => array(
            array(
            'title'  => __( 'Label', WP_ADMINIFY_TD ),
            'fields' => $login_form_fields,
        ),
            array(
            'title'  => __( 'Placeholder', WP_ADMINIFY_TD ),
            'fields' => $login_form_placeholder,
        ),
            array(
            'title'  => __( 'Style', WP_ADMINIFY_TD ),
            'fields' => $login_form_style,
        ),
            array(
            'title'  => __( 'Advance', WP_ADMINIFY_TD ),
            'fields' => $login_form_advanced,
        )
        ),
        ) ),
        ) );
    }

}