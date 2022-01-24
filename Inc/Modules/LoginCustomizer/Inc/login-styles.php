<?php

defined( 'ABSPATH' ) || die( "Can't access directly" );
/**
 * Login styles.
 *
 * @package WP Adminify
 *
 * @subpackage Login_Customizer
 */
$form_bg_color = ( isset( $this->options['login_form_bg_color']['background-color'] ) ? $this->options['login_form_bg_color']['background-color'] : '' );
$form_width = ( isset( $this->options['login_form_height_width'] ) ? $this->options['login_form_height_width'] : '' );
$fields_height = ( isset( $this->options['fields_height'] ) ? $this->options['fields_height'] : '50px' );
$fields_horizontal_padding = ( isset( $this->options['fields_horizontal_padding'] ) ? $this->options['fields_horizontal_padding'] : '10px' );
$fields_border_width = ( isset( $this->options['fields_border_width'] ) ? $this->options['fields_border_width'] : '2px' );
$fields_border_radius = ( isset( $this->options['fields_border_radius'] ) ? $this->options['fields_border_radius'] : '4px' );
$fields_text_color = ( isset( $this->options['fields_text_color'] ) ? $this->options['fields_text_color'] : '' );
$fields_text_color_focus = ( isset( $this->options['login_form_fields']['style_fields_color']['focus'] ) ? $this->options['login_form_fields']['style_fields_color']['focus'] : '' );
$fields_border_color = ( isset( $this->options['fields_border_color'] ) ? $this->options['fields_border_color'] : '#dddddd' );
$fields_border_color_focus = ( isset( $this->options['fields_border_color_focus'] ) ? $this->options['fields_border_color_focus'] : '' );
$labels_color = ( isset( $this->options['labels_color'] ) ? $this->options['labels_color'] : '' );
$fields_height_unit = preg_replace( '/\\d+/', '', $fields_height );
$fields_height_number = str_ireplace( $fields_height_unit, '', $fields_height );
$hide_pw_top = $fields_height_number / 2 - 20;
$hide_pw_top = $hide_pw_top . $fields_height_unit;
$footer_link_color = ( isset( $this->options['footer_link_color'] ) ? $this->options['footer_link_color'] : '' );
$footer_link_color_hover = ( isset( $this->options['footer_link_color_hover'] ) ? $this->options['footer_link_color_hover'] : '' );
?>

<?php 
$adminify_bg_options = $this->options['jltwp_adminify_login_bg_color_opt'];
// Background Color Options
$adminify_bg_color = ( isset( $this->options['jltwp_adminify_login_bg_color']['background-color'] ) ? $this->options['jltwp_adminify_login_bg_color']['background-color'] : '#f1f1f1' );
$adminify_bg_attachment = ( isset( $this->options['jltwp_adminify_login_bg_color']['background-attachment'] ) ? $this->options['jltwp_adminify_login_bg_color']['background-attachment'] : '' );
$adminify_bg_image = ( isset( $this->options['jltwp_adminify_login_bg_color']['background-image'] ) ? $this->options['jltwp_adminify_login_bg_color']['background-image'] : '' );
$adminify_bg_pos = ( isset( $this->options['jltwp_adminify_login_bg_color']['background-position'] ) ? $this->options['jltwp_adminify_login_bg_color']['background-position'] : '' );
$adminify_bg_repeat = ( isset( $this->options['jltwp_adminify_login_bg_color']['background-repeat'] ) ? $this->options['jltwp_adminify_login_bg_color']['background-repeat'] : '' );
$adminify_bg_size = ( isset( $this->options['jltwp_adminify_login_bg_color']['background-size'] ) ? $this->options['jltwp_adminify_login_bg_color']['background-size'] : '' );
?>

<?php 

if ( $adminify_bg_options == 'color' ) {
    ?>
    <?php 
    
    if ( $adminify_bg_color ) {
        ?>
        background-color: <?php 
        echo  esc_attr( $adminify_bg_color ) ;
        ?>;
    <?php 
    }
    
    ?>

    <?php 
    
    if ( $adminify_bg_attachment ) {
        ?>
        background-attachment: <?php 
        echo  esc_attr( $adminify_bg_attachment ) ;
        ?>;
    <?php 
    }
    
    ?>

    <?php 
    
    if ( $adminify_bg_image ) {
        ?>
        background-image: url(<?php 
        echo  esc_attr( $adminify_bg_image['url'] ) ;
        ?>);
    <?php 
    }
    
    ?>

    <?php 
    
    if ( $adminify_bg_pos ) {
        ?>
        background-position: <?php 
        echo  esc_attr( $adminify_bg_pos ) ;
        ?>;
    <?php 
    }
    
    ?>

    <?php 
    
    if ( $adminify_bg_repeat ) {
        ?>
        background-repeat: <?php 
        echo  esc_attr( $adminify_bg_repeat ) ;
        ?>;
    <?php 
    }
    
    ?>

    <?php 
    
    if ( $adminify_bg_size ) {
        ?>
        background-size: <?php 
        echo  esc_attr( $adminify_bg_size ) ;
        ?>;
    <?php 
    }

}

?>

}



<?php 
$alignment_login_width = ( isset( $this->options['alignment_login_width'] ) ? $this->options['alignment_login_width'] : '' );
$alignment_login_column = ( isset( $this->options['alignment_login_column'] ) ? $this->options['alignment_login_column'] : '' );
$alignment_login_horizontal = ( isset( $this->options['alignment_login_horizontal'] ) ? $this->options['alignment_login_horizontal'] : '' );
$alignment_login_vertical = ( isset( $this->options['alignment_login_vertical'] ) ? $this->options['alignment_login_vertical'] : '' );
?>


<?php 
// Logo Styles
$logo_image = ( isset( $this->options['logo_image'] ) ? $this->options['logo_image'] : '' );
$logo_image_url = ( isset( $this->options['logo_image']['url'] ) ? $this->options['logo_image']['url'] : '' );
$logo_settings = ( isset( $this->options['logo_settings'] ) ? $this->options['logo_settings'] : 'image-only' );
$logo_image = apply_filters( 'wp_adminify_login_logo', $logo_image );
$logo_height_width = ( isset( $this->options['login_title_style']['logo_heigh_width'] ) ? $this->options['login_title_style']['logo_heigh_width'] : '100%' );
$logo_height_width_unit = ( isset( $logo_height_width['unit'] ) ? $logo_height_width['unit'] : '' );
$logo_height = ( isset( $logo_height_width['height'] ) ? $logo_height_width['height'] . $logo_height_width_unit : '' );
$logo_width = ( isset( $logo_height_width['width'] ) ? $logo_height_width['width'] . $logo_height_width_unit : '' );
?>

.login h1 {
<?php 

if ( $logo_height ) {
    ?>
    height: <?php 
    echo  esc_attr( $logo_height ) ;
    ?>;
<?php 
}


if ( $logo_width ) {
    ?>
    width: <?php 
    echo  esc_attr( $logo_width ) ;
    ?>;
    <?php 
}

?>
}



<?php 
?>



<?php 
if ( $logo_settings == "text-only" ) {
    ?>
    .wp-adminify-text-logo:not(.wp-adminify-both-logo) h1 a {
    background-image: none !important;
    text-indent : unset;
    width : auto !important;
    height : auto !important;
    }
<?php 
}
?>

<?php 

if ( $logo_settings == "image-only" ) {
    ?>
    .login h1 a {
    width : <?php 
    echo  esc_attr( $logo_height ) ;
    ?>;
    height : <?php 
    echo  esc_attr( $logo_height ) ;
    ?>;
    background-repeat : no-repeat;
    background-position: center bottom;
    background-size : auto <?php 
    echo  esc_attr( $logo_height ) ;
    ?>;
    }
<?php 
}

?>

<?php 

if ( $logo_settings == "both" ) {
    ?>
    .wp-adminify-both-logo #login h1 a {
    width : 100%;
    height : 90px;
    background-repeat : no-repeat;
    background-position: top;
    background-size : auto <?php 
    echo  esc_attr( $logo_height ) ;
    ?>;
    text-indent : unset;
    display : flex;
    flex-wrap : wrap;
    align-items : flex-end;
    justify-content : center;
    overflow : visible;
    margin-bottom : 45px;
    }
    .wp-adminify-both-logo h1 a #logo-text {
    bottom : -30px;
    position: relative;
    }
<?php 
}

?>

<?php 
if ( $logo_settings == "none" ) {
    ?>
    #login h1 a{
    display: none;
    }
<?php 
}
?>

<?php 

if ( $logo_image_url ) {
    ?>
    .login h1 a {
    background-image: url(<?php 
    echo  esc_url( $logo_image_url ) ;
    ?>) ;
    }
<?php 
}

?>

<?php 

if ( $labels_color ) {
    ?>
    #loginform label {
    color: <?php 
    echo  esc_attr( $labels_color ) ;
    ?>;
    }
<?php 
}

?>

<?php 

if ( $form_width ) {
    ?>
    #login {
    width : <?php 
    echo  esc_attr( $form_width['width'] ) ;
    ?>;
    height: <?php 
    echo  esc_attr( $form_width['height'] ) ;
    ?>;
    }
<?php 
}

?>



<?php 
$login_form_border = ( isset( $this->options['login_form_border'] ) ? $this->options['login_form_border'] : '' );
$login_form_border_top = ( isset( $login_form_border['top'] ) ? $login_form_border['top'] : '' );
$login_form_border_right = ( isset( $login_form_border['right'] ) ? $login_form_border['right'] : '' );
$login_form_border_bottom = ( isset( $login_form_border['bottom'] ) ? $login_form_border['bottom'] : '' );
$login_form_border_left = ( isset( $login_form_border['left'] ) ? $login_form_border['left'] : '' );
$login_form_border_style = ( isset( $login_form_border['style'] ) ? $login_form_border['style'] : '' );
$login_form_border_color = ( isset( $login_form_border['color'] ) ? $login_form_border['color'] : '' );
?>

<?php 
?>

<?php 

if ( $login_form_border_style ) {
    ?>
    border-style: <?php 
    echo  esc_attr( $login_form_border_style ) ;
    ?>;
<?php 
}

?>

<?php 

if ( $login_form_border_color ) {
    ?>
    border-color: <?php 
    echo  esc_attr( $login_form_border_color ) ;
    ?>;
<?php 
}

?>

<?php 
?>

<?php 

if ( isset( $this->options['login_form_bg_type'] ) && $this->options['login_form_bg_type'] == "color" ) {
    ?>
    background-color: <?php 
    echo  esc_attr( $form_bg_color ) ;
    ?>;
    <?php 
} elseif ( isset( $this->options['login_form_bg_type'] ) && $this->options['login_form_bg_type'] == "gradient" ) {
}

?>

<?php 
?>
}

<?php 
if ( !empty($this->options['login_form_button_remember_me']) && $this->options['login_form_button_remember_me'] ) {
    ?>
    p.forgetmenot{
    display: none !important;
    }
<?php 
}
?>

<?php 
if ( !empty($this->options['login_form_disable_lost_pass']) && $this->options['login_form_disable_lost_pass'] ) {
    ?>
    p#nav{
    display: none !important;
    }
<?php 
}
?>

<?php 
if ( !empty($this->options['login_form_disable_back_to_site']) && $this->options['login_form_disable_back_to_site'] ) {
    ?>
    p#backtoblog{
    display: none !important;
    }
<?php 
}
?>


<?php 
// Button Styles
$button_margin = ( isset( $this->options['login_form_button_settings']['button_margin'] ) ? $this->options['login_form_button_settings']['button_margin'] : '' );
$button_padding = ( isset( $this->options['login_form_button_settings']['button_padding'] ) ? $this->options['login_form_button_settings']['button_padding'] : '15px' );
$button_text_color = ( isset( $this->options['login_form_button_settings']['button_text_color'] ) ? $this->options['login_form_button_settings']['button_text_color'] : '' );
$button_bg_color = ( isset( $this->options['login_form_button_settings']['button_bg'] ) ? $this->options['login_form_button_settings']['button_bg'] : '' );
// $button_border        = isset($this->options['login_form_button_settings']['button_border_color']) ? $this->options['login_form_button_settings']['button_border_color'] : '';
$button_border = ( isset( $this->options['login_form_button_settings']['button_border'] ) ? $this->options['login_form_button_settings']['button_border'] : '' );
// Hover
$button_bg_color_hover = ( isset( $this->options['login_form_button_settings']['button_bg_hover'] ) ? $this->options['login_form_button_settings']['button_bg_hover'] : '' );
$button_text_color_hover = ( isset( $this->options['login_form_button_settings']['button_text_hover'] ) ? $this->options['login_form_button_settings']['button_text_hover'] : '' );
// $button_border_hover        = isset($this->options['login_form_button_settings']['button_border_color_hover']) ? $this->options['login_form_button_settings']['button_border_color_hover'] : '';
// $button_border_radius_hover = isset($this->options['login_form_button_settings']['button_border_radius_hover']) ? $this->options['login_form_button_settings']['button_border_radius_hover'] : '';
$login_btn_font_size = ( isset( $this->options['button_font_size'] ) ? $this->options['button_font_size'] . 'px' : '' );
?>

#loginform input#wp-submit{

<?php 
?>

<?php 

if ( $login_btn_font_size ) {
    ?>
    font-size: <?php 
    echo  esc_attr( $login_btn_font_size ) ;
    ?>;
<?php 
}


if ( $button_bg_color ) {
    ?>
    background-color: <?php 
    echo  esc_attr( $button_bg_color ) ;
    ?>;
<?php 
}


if ( $button_text_color ) {
    ?>
    color: <?php 
    echo  esc_attr( $button_text_color ) ;
    ?>;
<?php 
}


if ( $button_border ) {
    ?>
    border-color: <?php 
    echo  esc_attr( $button_border['color'] ) ;
    ?>;
    border-style: <?php 
    echo  esc_attr( $button_border['style'] ) ;
    ?>;
    border-width: <?php 
    echo  esc_attr( $button_border['top'] ) . 'px ' . esc_attr( $button_border['right'] ) . 'px ' . esc_attr( $button_border['bottom'] ) . 'px ' . esc_attr( $button_border['left'] ) . 'px' ;
    ?>;
<?php 
}

?>

<?php 
?>

<?php 
?>

<?php 
?>


<?php 

if ( $button_margin ) {
    $btn_margin_top = ( isset( $button_margin['top'] ) ? $button_margin['top'] . $button_margin['unit'] : '' );
    $btn_margin_right = ( isset( $button_margin['right'] ) ? $button_margin['right'] . $button_margin['unit'] : '' );
    $btn_margin_bottom = ( isset( $button_margin['bottom'] ) ? $button_margin['bottom'] . $button_margin['unit'] : '' );
    $btn_margin_left = ( isset( $button_margin['unit'] ) ? $button_margin['unit'] . $button_margin['unit'] : '' );
    ?>
    margin: <?php 
    echo  esc_attr( $btn_margin_top ) . ' ' . esc_attr( $btn_margin_right ) . ' ' . esc_attr( $btn_margin_bottom ) . ' ' . esc_attr( $btn_margin_left ) ;
    ?>;
<?php 
}

?>

<?php 

if ( $button_padding ) {
    $btn_padding_top = ( isset( $button_padding['top'] ) ? $button_padding['top'] . $button_padding['unit'] : '' );
    $btn_padding_right = ( isset( $button_padding['right'] ) ? $button_padding['right'] . $button_padding['unit'] : '' );
    $btn_padding_bottom = ( isset( $button_padding['bottom'] ) ? $button_padding['bottom'] . $button_padding['unit'] : '' );
    $btn_padding_left = ( isset( $button_padding['left'] ) ? $button_padding['left'] . $button_padding['unit'] : '' );
    ?>
    padding: <?php 
    echo  esc_attr( $btn_padding_top ) . ' ' . esc_attr( $btn_padding_right ) . ' ' . esc_attr( $btn_padding_bottom ) . ' ' . esc_attr( $btn_padding_left ) ;
    ?>;
<?php 
}

?>


}



#loginform input#wp-submit:hover,#loginform input#wp-submit:focus {
<?php 

if ( $button_bg_color_hover ) {
    ?>
    background-color : <?php 
    echo  esc_attr( $button_bg_color_hover ) ;
    ?>;
<?php 
}


if ( $button_text_color_hover ) {
    ?>
    color : <?php 
    echo  esc_attr( $button_text_color_hover ) ;
    ?>;
<?php 
}

?>

<?php 
//Turned off for future use
// if ($button_border_hover) {
?>
<!-- border-color: <?php 
//echo esc_attr($button_border_hover['color']);
?>;
border-style: <?php 
//echo esc_attr($button_border_hover['style']);
?>;
border-width: <?php 
//echo esc_attr($button_border_hover['top']) . 'px ' . esc_attr($button_border_hover['right']) . 'px ' . esc_attr($button_border_hover['bottom']) . 'px ' . esc_attr($button_border_hover['left']) . 'px';
?>; -->
<?php 
//}
?>

<?php 
// Turned off for future use
// if ($button_border_radius_hover) {
//     $btn_border_radius_top_hover    = $button_border_radius_hover['top'] . $button_border_radius_hover['unit'];
//     $btn_border_radius_right_hover  = $button_border_radius_hover['right'] . $button_border_radius_hover['unit'];
//     $btn_border_radius_bottom_hover = $button_border_radius_hover['bottom'] . $button_border_radius_hover['unit'];
//     $btn_border_radius_left_hover   = $button_border_radius_hover['left'] . $button_border_radius_hover['unit'];
?>
<!-- border-radius: <?php 
//echo esc_attr($btn_border_radius_top_hover) . ' ' . esc_attr($btn_border_radius_right_hover) . ' ' . esc_attr($btn_border_radius_bottom_hover) . ' ' . esc_attr($btn_border_radius_left_hover);
?>; -->
<?php 
//}
?>


<?php 
$button_box_shadow_hover = ( isset( $this->options['login_form_button_settings']['button_box_shadow_hover'] ) ? $this->options['login_form_button_settings']['button_box_shadow_hover'] : '' );

if ( $button_box_shadow_hover ) {
    $btn_bs_color_hover = $button_box_shadow_hover['bs_color'];
    $btn_bs_hz_hover = $button_box_shadow_hover['bs_hz'];
    $btn_bs_ver_hover = $button_box_shadow_hover['bs_ver'];
    $btn_bs_blur_hover = $button_box_shadow_hover['bs_blur'];
    $btn_bs_spread_hover = $button_box_shadow_hover['bs_spread'];
    $btn_spread_pos_hover = $button_box_shadow_hover['bs_spread_pos'];
    ?>
    box-shadow: <?php 
    echo  esc_attr( $btn_bs_hz_hover ) . 'px ' . esc_attr( $btn_bs_ver_hover ) . 'px ' . esc_attr( $btn_bs_blur_hover ) . 'px ' . esc_attr( $btn_bs_spread_hover ) . 'px ' . esc_attr( $btn_bs_color_hover ) . ' ' . esc_attr( $btn_spread_pos_hover ) ;
    ?>;
<?php 
}

?>

<?php 
?>

}



.login input[type=text],
.login input[type=password] {
box-shadow : none;
outline : none;
transition : all 0.30s ease-in-out;
border-color : <?php 
echo  esc_attr( $fields_border_color ) ;
?>;
border-radius : <?php 
echo  esc_attr( $fields_border_radius ) ;
?>;
border-width : <?php 
echo  esc_attr( $fields_border_width ) ;
?>;
padding : 0 <?php 
echo  esc_attr( $fields_horizontal_padding ) ;
?>;
height : <?php 
echo  esc_attr( $fields_height ) ;
?>;
<?php 

if ( $fields_text_color ) {
    ?>
    color : <?php 
    echo  esc_attr( $fields_text_color ) ;
    ?>;
<?php 
}

?>

<?php 
?>

}

#loginform input[type=text] : focus,
#loginform input[type=email] : focus,
#loginform textarea : focus,
#loginform input[type=password]: focus {
<?php 

if ( $fields_text_color_focus ) {
    ?>
    color : <?php 
    echo  esc_attr( $fields_text_color_focus ) ;
    ?>;
<?php 
}

?>

<?php 
?>

<?php 

if ( $fields_border_color_focus ) {
    ?>
    border-color : <?php 
    echo  esc_attr( $fields_border_color_focus ) ;
    ?>;
<?php 
}

?>

}

.login .button.wp-hide-pw {
margin-top: <?php 
echo  esc_attr( $hide_pw_top ) ;
?>;
}

.login #backtoblog,
.login #nav {
text-align: center;
}

<?php 

if ( $footer_link_color ) {
    ?>
    .login #nav a,
    .login #backtoblog a {
    color: <?php 
    echo  esc_attr( $footer_link_color ) ;
    ?>;
    }
<?php 
}

?>

<?php 

if ( $footer_link_color_hover ) {
    ?>
    .login #nav a : hover,
    .login #nav a : focus,
    .login #backtoblog a : hover,
    .login #backtoblog a : focus {
    color: <?php 
    echo  esc_attr( $footer_link_color_hover ) ;
    ?>;
    }
<?php 
}

?>



<?php 
$jltwp_adminify_login_bg_type = $this->options['jltwp_adminify_login_bg_type'];
if ( $jltwp_adminify_login_bg_type === 'video' ) {
    ?>
    .wp-adminify-background-wrapper {
    overflow: hidden;
    }
    .login-background,
    .login-overlay,
    .wp-adminify-background-wrapper {
    position: absolute;
    top : 0;
    right : 0;
    bottom : 0;
    left : 0;
    z-index : -1;
    }
<?php 
}
?>



<?php 
?>


#wp-adminify-username, #wp-adminify-password, #wp-adminify-remember-me, #wp-adminify-lost-password, #backtoblog a{
<?php 

if ( !empty($this->options['login_form_fields']['style_label_font_size']) ) {
    ?>
    font-size: <?php 
    echo  esc_attr( $this->options['login_form_fields']['style_label_font_size'] ) ;
    ?>px;
<?php 
}

?>
}

#loginform input[type=text], #loginform input[type=password], #loginform input[type=email], #loginform textarea{
<?php 

if ( !empty($this->options['login_form_fields']['style_fields_height']) ) {
    ?>
    height: <?php 
    echo  esc_attr( $this->options['login_form_fields']['style_fields_height'] ) ;
    ?>px;
<?php 
}

?>

<?php 

if ( !empty($this->options['login_form_fields']['style_fields_font_size']) ) {
    ?>
    font-size: <?php 
    echo  esc_attr( $this->options['login_form_fields']['style_fields_font_size'] ) ;
    ?>px;
<?php 
}

?>

}

#loginform label, #wp-adminify-lost-password, #backtoblog a{
<?php 

if ( !empty($this->options['login_form_fields']['style_label_color']) ) {
    ?>
    color: <?php 
    echo  esc_attr( $this->options['login_form_fields']['style_label_color'] ) ;
    ?>;
<?php 
}

?>
}
