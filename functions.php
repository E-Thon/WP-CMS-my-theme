<?php
add_theme_support("custom-logo", ["height" => 100, "width" => 400, "flex-height" => true, "flex-width" => true]);
add_theme_support("post-thumbnails");
add_theme_support("comments");
add_post_type_support("page", "excerpt");


// shortcodes 
function adder($atts = ["a" => 0, "b" => 0])
{
    return $atts["a"] + $atts["b"];
}
add_shortcode("slider", "slider");
add_shortcode("add", "adder");

function get_phone_number($atts = ["link" => ""])
{
    $number = get_theme_mod('mytheme_phone_number', 'Default value');
    if ($atts["link"] == "") {
        return $number;
    } else {
        return "<a href='tel:" . $number . "'>" . $number . "</a>";
    }
}
add_shortcode('tlf', 'get_phone_number');

// actions
function slider_post_type()
{
    register_post_type(
        "my-slider-image",
        [
            "public" => true,
            "label" => "slider-images",
            "labels" => [
                "name" => "Slider Images",
                "singular_name" => "Slider Image"
            ],
            "exclude_from_search" => true,
            "supports" => [
                "title",
                "thumbnail"
            ]
        ]
    );

}
add_action("init", "slider_post_type");

// WP QUERY
function slider()
{
    $the_query = new WP_QUERY(
        [
            "post_type" => "my-slider-image",
            "order" => "ASC"
        ]
    );
    if ($the_query->have_posts()) {
        echo "<section class='slider-wrapper'>";
        echo "<button class='slide-arrow' id='slide-arrow-prev'>&#8249;</button>";
        echo "<button class='slide-arrow' id='slide-arrow-next'>&#8250;</button>";
        echo "<ul class='slides-container' id='slides-container'>";
        //loop
        while ($the_query->have_posts()) {
            $the_query->the_post();
            echo "<li class='slide'><span class='slide-title'>";
            the_title();
            echo "</span>";
            echo "<img src='" . the_post_thumbnail('slider') . "' alt=''>";
            echo "</li>";
        }
        echo "</ul>";
        echo "</section>";
    }
    wp_reset_postdata();
}

// Media
add_image_size("slider", 1200, 300, true);

// Widgets
function et_footer_widgets()
{
    register_sidebar(
        [
            "name" => "Footer Widget 1",
            "id" => "Footer_widget_1",
            "description" => "In this field you can add widgets to the footer first section",
            "before_widget" => "<section class='footer-widget'>",
            "after_widget" => "</section>",
            "before_title" => "<h3 class='widget-title'>",
            "after_title" => "</h3>"
        ]
    );
    register_sidebar(
        [
            "name" => "Footer Widget 2",
            "id" => "Footer_widget_2",
            "description" => "In this field you can add widgets to the footer first section",
            "before_widget" => "<section class='footer-widget'>",
            "after_widget" => "</section>",
            "before_title" => "<h3 class='widget-title'>",
            "after_title" => "</h3>"
        ]
    );
    register_sidebar(
        [
            "name" => "Footer Widget 3",
            "id" => "Footer_widget_3",
            "description" => "In this field you can add widgets to the footer first section",
            "before_widget" => "<section class='footer-widget'>",
            "after_widget" => "</section>",
            "before_title" => "<h3 class='widget-title'>",
            "after_title" => "</h3>"
        ]
    );
}
add_action("widgets_init", "et_footer_widgets");

// Customizer settings
function your_theme_new_customizer_settings($wp_customize)
{
    // add a setting for the site logo
    $wp_customize->add_setting('your_theme_logo');

    // Add a control to upload the logo
    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            "your_theme_logo",
            array(
                "label" => "Upload Logo",
                "section" => "title_tagline",
                "settings" => "your_theme_logo",
            )
        )
    );

    // Add a setting for the comment avatar
    $wp_customize->add_section('mytheme_avatar_settings', array(
        'title' => __('Default Avatar', 'mytheme'),
        'priority' => 30,
    ));

    // Setting to store the uploaded image
    $wp_customize->add_setting('mytheme_default_avatar', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    // Image upload control
    $wp_customize->add_control(new WP_Customize_Image_Control(
        $wp_customize,
        'mytheme_default_avatar_control',
        array(
            'label' => __('Upload Default Avatar for Comments', 'mytheme'),
            'section' => 'mytheme_avatar_settings',
            'settings' => 'mytheme_default_avatar',
        )
    ));
}
add_action("customize_register", "your_theme_new_customizer_settings");

// CUSTOMIZER - ekstra felter
// For at hente værdien fra et felt i vores templates skal vi bruge feltets id (f.eks. "mytheme_phone_number"):
// echo get_theme_mod('mytheme_phone_number', 'Default value'); 
function mytheme_customize_register($wp_customize)
{
    // Step 1: Add a section
    $wp_customize->add_section(
        'mytheme_extra_settings',
        [
            "title" => "Tema indstillinger",
            "priority" => 30
        ]
    );
    // Step 2a: Add a setting (PHONE NUMBER)
    $wp_customize->add_setting(
        "mytheme_phone_number",
        [
            "default" => "",
            "sanitize_callback" => "sanitize_text_field"
        ]
    );
    // Step 2b: Add a control
    $wp_customize->add_control(
        "mytheme_text_field",
        [
            "label" => "Firma Telefonnummer",
            "section" => "mytheme_extra_settings",
            "settings" => "mytheme_phone_number",
            "type" => "text"
        ]
    );
    // Gentag Step 2 (2a & 2b) for flere felter/settings
    // Step 2a: Add a setting (SLIDER ON/OFF)
    $wp_customize->add_setting(
        "mytheme_enable_slider",
        [
            "default" => "",
            "sanitize_callback" => "sanitize_text_field"
        ]
    );
    // Step 2b: Add a control
    $wp_customize->add_control(
        "mytheme_checkbox",
        [
            "label" => "Slideshow on/off",
            "section" => "mytheme_extra_settings",
            "settings" => "mytheme_enable_slider",
            "type" => "checkbox"
        ]
    );

    // Step 2a: Add a setting
    $wp_customize->add_setting(
        "mytheme_footer_color",
        [
            "default" => "",
            "sanitize_callback" => "sanitize_text_field"
        ]
    );
    // Step 2b: Add a control
    $wp_customize->add_control(
        "mytheme_color_picker",
        [
            "label" => "Mørk farve til footer on/off",
            "section" => "mytheme_extra_settings",
            "settings" => "mytheme_footer_color",
            "type" => "checkbox"
        ]
    );
}
add_action("customize_register", "mytheme_customize_register");

// Custom avatar 
add_filter( 'avatar_defaults', 'mytheme_add_uploaded_default_avatar');
function mytheme_add_uploaded_default_avatar( $avatar_defaults ) {

    $custom_avatar = get_theme_mod( 'mytheme_default_avatar' );

    if ( $custom_avatar ) {
        $avatar_defaults[ $custom_avatar ] = __( 'Custom Uploaded Avatar', 'mytheme' );
    }
    return $avatar_defaults;
}
add_filter('get_avatar', 'mytheme_custom_avatar_display', 10, 5);
function mytheme_custom_avatar_display($avatar, $id_or_email, $size, $default, $alt) {
    $custom_avatar_url = get_theme_mod('mytheme_default_avatar');
    // Tjek om den valgte avatar er din custom
    if ($default === $custom_avatar_url && !empty($custom_avatar_url)) {
        $avatar = "<img alt='" . esc_attr($alt) . "' src='" . esc_url($custom_avatar_url) . "' class='avatar avatar-{$size} photo' height='{$size}' width='{$size}' />";
    }
    return $avatar;
}

// Scripts & Styles 
function my_theme_scripts()
{
    wp_enqueue_script(
        "slider-script",
        get_template_directory_uri() . "/parts/slider/slider.js",
        [],
        false,
        [
            "strategy" => "defer",
            "in_footer" => false
        ]
    );
    wp_enqueue_script(
        "menu-script",
        get_template_directory_uri() . "/parts/header/menu.js",
        [],
        false,
        [
            "strategy" => "defer",
            "in_footer" => true
        ]
    );
    wp_enqueue_style(
        "slider-style",
        get_template_directory_uri() . "/parts/slider/slider.css"
    );
    wp_enqueue_style(
        "header-style",
        get_template_directory_uri() . "/parts/header/header.css"
    );
    wp_enqueue_style(
        "nav-menu-style",
        get_template_directory_uri() . "/parts/header/nav-menu.css"
    );
    wp_enqueue_style(
        "search-style",
        get_template_directory_uri() . "/parts/header/search.css"
    );
    wp_enqueue_style(
        "main-style",
        get_template_directory_uri() . "/parts/main/main.css"
    );
    wp_enqueue_style(
        "post-style",
        get_template_directory_uri() . "/parts/main/posts.css"
    );
    wp_enqueue_style(
        "comments-style",
        get_template_directory_uri() . "/parts/comments/comments.css"
    );
    wp_enqueue_style(
        "footer-style",
        get_template_directory_uri() . "/parts/footer/footer.css"
    );
    wp_enqueue_style(
        "main_stylesheet",
        get_stylesheet_uri()
    );
}
add_action("wp_enqueue_scripts", "my_theme_scripts");
