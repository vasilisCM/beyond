<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400..800&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>

<?php
require_once get_template_directory() . '/inc/cta.php';
$event_date = get_field('event_date', 'option');
$countdown_text = get_field('countdown_text', 'option');
$event_text = get_field('event_text', 'option');
$social = get_field('social', 'option');
$social_icons = array('facebook' => 'ic-fb', 'instagram' => 'ic-ig', 'linkedin' => 'ic-ln', 'youtube' => 'ic-yt', 'x' => 'ic-x');
?>

<body <?php body_class('body'); ?>>
  <?php wp_body_open(); // GTM4WP <noscript> container, other plugins ?>
  <header class="header primary-bg">
    <div class="header__container">

      <!-- Countdown -->
      <div class="header__countdown hidden-mobile" data-countdown="<?php echo esc_attr($event_date); ?>">
        <div class="text-s medium"><?php echo $countdown_text; ?></div>
        <div class="header__countdown-units">
          <div class="header__countdown-unit">
            <span class="accent medium" data-countdown-unit="days">000</span>
            <span class="uppercase medium"><?php _e('Days', 'boilerplate'); ?></span>
          </div>
          <div class="header__countdown-unit">
            <span class="accent medium" data-countdown-unit="hours">00</span>
            <span class="uppercase medium"><?php _e('Hours', 'boilerplate'); ?></span>
          </div>
          <div class="header__countdown-unit">
            <span class="accent medium" data-countdown-unit="minutes">00</span>
            <span class="uppercase medium"><?php _e('Minutes', 'boilerplate'); ?></span>
          </div>
        </div>
      </div>

      <!-- Logo -->
      <div class="header__logo-container">
        <a href="<?php echo apply_filters('wpml_home_url', get_home_url()); ?>" aria-label="BEYOND">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg" alt="BEYOND">
        </a>
      </div>

      <!-- Socials + Language -->
      <div class="header__tools hidden-mobile text-s medium">
        <?php if ($social) { ?>
          <div class="header__social">
            <span class="header__label"><?php _e('Join us:', 'boilerplate'); ?></span>
            <?php foreach ($social as $item) { ?>
              <a class="<?php echo $social_icons[strtolower($item['label'])]; ?>" href="<?php echo $item['link']; ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($item['label']); ?>"></a>
            <?php } ?>
          </div>
        <?php } ?>
        <div class="header__language">
          <?php get_template_part('components/language-switcher'); ?>
        </div>
      </div>

      <!-- Hamburger  -->
      <div class="hamburger" pressed="false" aria-label="Menu">
        <div class="main-menu__mobile-button hamburger__button"></div>
      </div>
    </div>

  </header>

  <!-- Main Menu -->
  <nav class="main-menu main-menu--closed accent-bg">
    <?php
    wp_nav_menu(
      array(
        'menu' => "main",
        'container' => '',
        'theme_location' => "main",
        'items_wrap' => '<ul id="" class="main-menu__list" data-lenis-prevent>%3$s</ul>'
      )
    );
    ?>
    <!-- Mobile: language switcher under the links (desktop shows it in the header) -->
    <div class="main-menu__language hidden-desktop text-s medium">
      <?php get_template_part('components/language-switcher'); ?>
    </div>
    <div class="main-menu__event primary-bg accent text-center uppercase bold"><?php echo $event_text; ?></div>
  </nav>
