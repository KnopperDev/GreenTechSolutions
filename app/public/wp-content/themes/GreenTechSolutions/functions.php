<?php

/**
 * Theme functions and definitions
 */

if (! function_exists('greentech_enqueue_assets')) {
  function greentech_enqueue_assets()
  {
    // Main stylesheet (style.css in theme root)
    wp_enqueue_style('greentech-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));

    // FontAwesome (local copy shipped with the theme)
    wp_enqueue_style('greentech-fontawesome', get_template_directory_uri() . '/assets/css/fontawesome-all.min.css', array(), '1.0');

    // Scripts (load in footer)
    wp_enqueue_script('greentech-breakpoints', get_template_directory_uri() . '/assets/js/breakpoints.min.js', array(), '1.0', true);
    wp_enqueue_script('greentech-browser', get_template_directory_uri() . '/assets/js/browser.min.js', array(), '1.0', true);
    wp_enqueue_script('greentech-util', get_template_directory_uri() . '/assets/js/util.js', array(), '1.0', true);
    wp_enqueue_script('greentech-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0', true);
  }
  add_action('wp_enqueue_scripts', 'greentech_enqueue_assets');
}
