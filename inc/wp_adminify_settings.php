<?php

if ( !class_exists('WP_Adminify_Settings' ) ){
class WP_Adminify_Settings {

    private $settings_api;

    function __construct() {
        $this->settings_api = new WP_Adminify_Settings_API;

        add_action( 'admin_init', array($this, 'admin_init') );
        add_action( 'admin_menu', array($this, 'admin_menu') );
    }

    function admin_init() {

        //set the settings
        $this->settings_api->set_sections( $this->get_settings_sections() );
        $this->settings_api->set_fields( $this->get_settings_fields() );

        //initialize settings
        $this->settings_api->admin_init();
    }

    function admin_menu() {
        add_submenu_page( 
            'themes.php', 
            esc_html__( 'WP Adminify', 'wp-adminify'), 
            esc_html__( 'WP Adminify', 'wp-adminify'), 
            'manage_options', 
            'wp_adminify', 
            array($this, 'plugin_page') 
        );
    }

    function get_settings_sections() {
        $sections = array(
            array(
                'id'    => 'wp_adminify_colors',
                'title' => __( 'Colors', 'wp-adminify' )
            )
        );
        return $sections;
    }

    /**
     * Returns all the settings fields
     *
     * @return array settings fields
     */
    function get_settings_fields() {
        $settings_fields = array(
            'wp_adminify_colors' => array(
                array(
                    'name'    => 'wp_adminify_primary_color',
                    'label'   => __( 'Primary Color', 'wp-adminify' ),
                    'desc'    => __( 'Primary Color', 'wp-adminify' ),
                    'type'    => 'color',
                    'default' => '#8641c0'
                ),                
                array(
                    'name'    => 'wp_adminify_secondary_color',
                    'label'   => __( 'Secondary Color', 'wp-adminify' ),
                    'desc'    => __( 'Secondary Color', 'wp-adminify' ),
                    'type'    => 'color',
                    'default' => '#2581bf'
                ),

                array(
                    'name'    => 'wp_adminify_menu_bg_color',
                    'label'   => __( 'Menu Background', 'wp-adminify' ),
                    'desc'    => __( 'Menu Background Color', 'wp-adminify' ),
                    'type'    => 'color',
                    'default' => '#292b35'
                ),                                
                    
                array(
                    'name'    => 'wp_adminify_menu_text_color',
                    'label'   => __( 'Menu Text Color', 'wp-adminify' ),
                    'desc'    => __( 'Menu Text Color', 'wp-adminify' ),
                    'type'    => 'color',
                    'default' => '#666'
                ),          


            ),
            'wp_adminify_login' => array(

            
                array(
                    'name'    => 'multicheck',
                    'label'   => __( 'Multile checkbox', 'wp-adminify' ),
                    'desc'    => __( 'Multi checkbox description', 'wp-adminify' ),
                    'type'    => 'multicheck',
                    'default' => array('one' => 'one', 'four' => 'four'),
                    'options' => array(
                        'one'   => 'One',
                        'two'   => 'Two',
                        'three' => 'Three',
                        'four'  => 'Four'
                    )
                ),
            )
        );

        return $settings_fields;
    }

    function plugin_page() {
        echo '<div class="wrap">';

        $this->settings_api->show_navigation();
        $this->settings_api->show_forms();

        echo '</div>';
    }

    /**
     * Get all the pages
     *
     * @return array page names with key value pairs
     */
    function get_pages() {
        $pages = get_pages();
        $pages_options = array();
        if ( $pages ) {
            foreach ($pages as $page) {
                $pages_options[$page->ID] = $page->post_title;
            }
        }

        return $pages_options;
    }

}
new WP_Adminify_Settings();
}
