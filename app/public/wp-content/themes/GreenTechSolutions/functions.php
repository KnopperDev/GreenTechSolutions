<?php

/**
 * Theme functions and definitions
 */

/**
 * Theme setup - register menus and theme support
 */
if (! function_exists('greentech_setup')) {
  function greentech_setup()
  {
    // Register navigation menus
    register_nav_menus(array(
      'primary' => __('Primary Menu', 'greentech'),
      'mobile' => __('Mobile Menu', 'greentech'),
    ));

    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
  }
  add_action('after_setup_theme', 'greentech_setup');
}

/**
 * Enqueue styles and scripts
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

/**
 * Fallback menu for primary navigation
 */
if (! function_exists('greentech_fallback_menu')) {
  function greentech_fallback_menu()
  {
    echo '<ul class="menu-fallback">';
    echo '<li><em>' . __('Stel een menu in via Weergave > Menu in de WordPress admin.', 'greentech') . '</em></li>';
    echo '</ul>';
  }
}

/**
 * Try to auto-assign a menu named 'Mainmenu' to the 'primary' theme location.
 * - Runs on theme activation and on admin_init.
 * - Only assigns if the 'primary' location is currently empty to avoid overwriting user choices.
 */
if (! function_exists('greentech_assign_mainmenu_to_primary')) {
  function greentech_assign_mainmenu_to_primary()
  {
    $menu_name = 'Mainmenu'; // Name of the menu to look for (change if your menu has a different name)

    // Get current locations
    $locations = get_theme_mod('nav_menu_locations') ?: array();

    // If primary already assigned, do nothing
    if (! empty($locations['primary'])) {
      return;
    }

    // Find the menu by name
    $menu = wp_get_nav_menu_object($menu_name);
    if (! $menu || empty($menu->term_id)) {
      return; // no menu with that name found
    }

    // Assign the menu to the primary location and save
    $locations['primary'] = (int) $menu->term_id;
    set_theme_mod('nav_menu_locations', $locations);
  }

  add_action('after_switch_theme', 'greentech_assign_mainmenu_to_primary');
  add_action('admin_init', 'greentech_assign_mainmenu_to_primary');
}

/**
 * Fallback menu for mobile navigation (with descriptions)
 */
if (! function_exists('greentech_mobile_fallback_menu')) {
  function greentech_mobile_fallback_menu()
  {
    echo '<ul class="menu-fallback">';
    echo '<li><em>' . __('Stel een mobiel menu in via Weergave > Menu in de WordPress admin.', 'greentech') . '</em></li>';
    echo '</ul>';
  }
}

/**
 * Register sidebars/widget areas
 */
if (! function_exists('greentech_register_sidebars')) {
  function greentech_register_sidebars()
  {
    register_sidebar(array(
      'name'          => __('Primary Sidebar', 'greentech'),
      'id'            => 'sidebar-1',
      'description'   => __('The main sidebar that appears on blog and archive pages.', 'greentech'),
      'before_widget' => '<section id="%1$s" class="widget %2$s">',
      'after_widget'  => '</section>',
      'before_title'  => '<h3 class="widget-title">',
      'after_title'   => '</h3>',
    ));
  }
  add_action('widgets_init', 'greentech_register_sidebars');
}
