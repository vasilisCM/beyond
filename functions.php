<?php

// API Modules
include_once(get_template_directory() . '/api/load-more-posts.php');

// ACF Options page (Global)
if (function_exists('acf_add_options_page')) {
  acf_add_options_page(array(
    'page_title' => 'Global',
    'menu_title' => 'Global',
    'menu_slug'  => 'global',
    'capability' => 'edit_posts',
    'redirect'   => false,
  ));
}

// No Gutenberg: classic editor for posts/pages, classic widgets
add_filter('use_block_editor_for_post', '__return_false');

// Uploads wider/taller than 2560px are scaled down to 2560px (enough for 2K/4K screens, keeps pages light)
add_filter('big_image_size_threshold', function () {
  return 2560;
});
add_filter('use_widgets_block_editor', '__return_false');

// Theme strings (_e/__ with 'boilerplate') — Greek in languages/el.mo, used automatically on /el/ (WPML switches the locale)
add_action('after_setup_theme', function () {
  load_theme_textdomain('boilerplate', get_template_directory() . '/languages');
});

// Featured image box on pages/posts — inner-page heroes use the featured image as their background
add_theme_support('post-thumbnails');
// <title> is printed by WordPress / Rank Math (the theme has no hardcoded <title>)
add_theme_support('title-tag');
add_post_type_support('page', 'thumbnail');

// CTA link helper (cta_attrs)
require_once get_template_directory() . '/inc/cta.php';
require_once get_template_directory() . '/inc/branding.php';
require_once get_template_directory() . '/inc/wpml-sync.php';

// Menus
function theme_menus()
{
  $locations = array(
    'main' => "Main",
    'footer' => "Footer",
    'legal' => "Legal",
  );
  register_nav_menus($locations);
}
add_action('init', 'theme_menus');


// Custom Post Types: none on this project (the boilerplate's "Example" type was removed — BEYOND uses pages + ACF only)

// Body class for Pages
function custom_body_classes($classes)
{
  if (is_page()) {
    $template_file = get_page_template_slug();

    if ($template_file) {
      //  Template file name (without extension)
      $classes[] = basename($template_file, '.php');
    }
  }

  return $classes;
}
add_filter('body_class', 'custom_body_classes');



// CSS
function load_css()
{
  wp_enqueue_style('main', get_template_directory_uri() . '/src/css/main.css', array(), filemtime(get_template_directory() . '/src/css/main.css'));
  wp_enqueue_style('temp', get_template_directory_uri() . '/src/css/temp.css');
}
add_action('wp_enqueue_scripts', 'load_css');


// Javascript
function load_js()
{
  // Global JS
  wp_enqueue_script('main', get_template_directory_uri() . '/dist/global.bundle.js', array(), filemtime(get_template_directory() . '/dist/global.bundle.js'), true);

  // Localize the script with the WordPress AJAX object
  wp_localize_script('main', 'wordpressObject', array('ajaxUrl' => admin_url('admin-ajax.php')));

  // Home Page
  if (is_front_page()) {
    wp_enqueue_script('home', get_template_directory_uri() . '/dist/home.bundle.js', array(), filemtime(get_template_directory() . '/dist/home.bundle.js'), true);
  }

  // Posts Page
  elseif (is_home()) {
    wp_enqueue_script('posts', get_template_directory_uri() . '/dist/posts.bundle.js', array(), filemtime(get_template_directory() . '/dist/posts.bundle.js'), true);
  }

  // Single
  elseif (is_singular('post')) {
    wp_enqueue_script('single', get_template_directory_uri() . '/dist/single.bundle.js', array(), filemtime(get_template_directory() . '/dist/single.bundle.js'), true);
  }

  // About
  elseif (is_page_template('about.php')) {
    wp_enqueue_script('about', get_template_directory_uri() . '/dist/about.bundle.js', array(), filemtime(get_template_directory() . '/dist/about.bundle.js'), true);
  }

  // Contact
  elseif (is_page_template('contact.php')) {
    wp_enqueue_script('contact', get_template_directory_uri() . '/dist/contact.bundle.js', array(), filemtime(get_template_directory() . '/dist/contact.bundle.js'), true);
  }

  // Visit
  elseif (is_page_template('visit.php')) {
    wp_enqueue_script('visit', get_template_directory_uri() . '/dist/visit.bundle.js', array(), filemtime(get_template_directory() . '/dist/visit.bundle.js'), true);
  }
}
add_action('wp_enqueue_scripts', 'load_js');


// WOOCOMMERCE
// require_once get_template_directory() . '/woocommerce-functions.php';
