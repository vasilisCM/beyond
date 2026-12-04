<?php
// Favicon (the "O" mark of the BEYOND logo) on the site, wp-admin and the login page,
// plus the BEYOND logo on the WordPress login screen.
// If a Site Icon is set in Settings → General, WordPress prints that one instead.

if (!function_exists('beyond_favicon_tags')) {
  function beyond_favicon_tags()
  {
    if (has_site_icon()) {
      return;
    }
    $img = get_template_directory_uri() . '/assets/img';
    echo '<link rel="icon" href="' . esc_url($img . '/favicon.svg') . '" type="image/svg+xml">' . "\n";
    echo '<link rel="icon" href="' . esc_url($img . '/favicon-32.png') . '" sizes="32x32" type="image/png">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($img . '/apple-touch-icon.png') . '">' . "\n";
  }
}
add_action('wp_head', 'beyond_favicon_tags');
add_action('admin_head', 'beyond_favicon_tags');
add_action('login_head', 'beyond_favicon_tags');

// Login screen: BEYOND logo on the site's dark blue
add_action('login_enqueue_scripts', function () {
  $logo = get_template_directory_uri() . '/assets/img/logo.svg';
?>
  <style>
    body.login {
      background-color: #010061;
    }

    #login h1 a,
    .login h1 a {
      width: 220px;
      height: 52px;
      margin-bottom: 32px;
      background-image: url("<?php echo esc_url($logo); ?>");
      background-size: contain;
      background-position: center;
    }

    .login #nav a,
    .login #backtoblog a,
    .login .privacy-policy-link,
    .login #nav,
    .login .language-switcher label {
      color: rgba(255, 255, 255, 0.85) !important;
    }

    .login #nav a:hover,
    .login #backtoblog a:hover,
    .login .privacy-policy-link:hover {
      color: #f8f800 !important;
    }

    .login.wp-core-ui .button-primary {
      border-color: #7545e7;
      background-color: #7545e7;
    }

    .login.wp-core-ui .button-primary:hover,
    .login.wp-core-ui .button-primary:focus {
      border-color: #0f0d3a;
      background-color: #0f0d3a;
    }
  </style>
<?php
});

add_filter('login_headerurl', function () {
  return home_url('/');
});

add_filter('login_headertext', function () {
  return get_bloginfo('name');
});
