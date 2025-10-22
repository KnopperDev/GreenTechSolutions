<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <!-- Wrapper -->
  <div id="wrapper">

    <!-- Header -->
    <header id="header">
      <a href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.svg'); ?>" alt="<?php bloginfo('name'); ?>" class="logo" />
      </a>
      <nav class="links">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'primary',
          'menu_class'     => '',
          'container'      => false,
          'fallback_cb'    => 'greentech_fallback_menu',
        ));
        ?>
      </nav>
      <nav class="main">
        <ul>
          <li class="search">
            <a class="fa-search" href="#search">Search</a>
            <form id="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
              <input type="text" name="s" placeholder="Search" />
            </form>
          </li>
          <li class="menu">
            <a class="fa-bars" href="#menu">Menu</a>
          </li>
        </ul>
      </nav>
    </header>

    <!-- Menu -->
    <section id="menu">

      <!-- Search -->
      <section>
        <form class="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
          <input type="text" name="s" placeholder="Search" />
        </form>
      </section>

      <!-- Links -->
      <section>
        <?php
        wp_nav_menu(array(
          'theme_location' => 'mobile',
          'menu_class'     => 'links',
          'container'      => false,
          'fallback_cb'    => 'greentech_mobile_fallback_menu',
        ));
        ?>
      </section>

      <!-- Actions -->
      <section>
        <ul class="actions stacked">
          <li><a href="<?php echo esc_url(wp_login_url()); ?>" class="button large fit">Log In</a></li>
        </ul>
      </section>

    </section>