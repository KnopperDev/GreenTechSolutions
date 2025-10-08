<?php
function greentech_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'greentech'),
    ));
}
add_action('after_setup_theme', 'greentech_setup');

function greentech_scripts() {
    wp_enqueue_style('greentech-style', get_stylesheet_uri());
    // enqueue extracted example main.css if exists
    wp_enqueue_style('greentech-assets', get_template_directory_uri() . '/assets/sass/main.css', array(), null);
    wp_enqueue_script('jquery');
    // enqueue any example scripts if present
    if (file_exists(get_template_directory() . '/assets/js/main.js')) {
        wp_enqueue_script('greentech-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
    }
}
add_action('wp_enqueue_scripts', 'greentech_scripts');

function greentech_widgets_init() {
    register_sidebar(array(
        'name' => __('Primary Sidebar', 'greentech'),
        'id' => 'sidebar-1',
        'description' => __('Widgets in this area will be shown on all posts and pages.', 'greentech'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'greentech_widgets_init');
?>