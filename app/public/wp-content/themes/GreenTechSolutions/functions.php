<?php

function test()
{
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
}

function loadCss()
{
  wp_enqueue_style('theme_style', get_stylesheet_uri());
}
