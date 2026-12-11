<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<main>
  <!-- Hero: fullscreen video (Vimeo or YouTube). Autoplays muted; our own play/pause + sound buttons -->
  <?php
  $hero = get_field('hero__home');
  $video_type = 'vimeo';
  $video_id = '';
  $poster = get_the_post_thumbnail_url(get_the_ID(), 'full');
  if ($hero) {
    if ($hero['video_type']) {
      $video_type = $hero['video_type'];
    }
    if ($video_type === 'file') {
      $video_id = $hero['video_file']; // MP4 URL from the Media Library
    } elseif ($video_type === 'youtube') {
      $video_id = trim($hero['youtube']);
      // Accept a full YouTube link or just the ID
      if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_id, $matches)) {
        $video_id = $matches[1];
      }
    } else {
      // Accept "123456789", "123456789/hash" or a full vimeo.com link
      $video_id = preg_replace('#^https?://(www\.)?(player\.)?vimeo\.com/(video/)?#', '', trim($hero['vimeo']));
      $video_id = trim(preg_replace('#[?\#].*$#', '', $video_id), '/'); // drop ?share=copy etc.
    }
    if ($hero['video_fallback_image']) {
      $poster = $hero['video_fallback_image'];
    }
  }
  ?>
  <section class="first-section hero-home<?php if ($video_id) { ?> hero-home--video<?php } ?>" data-hero-video="<?php echo esc_attr($video_type); ?>" data-video-id="<?php echo esc_attr($video_id); ?>">
    <h1 class="screen-reader-text">BEYOND — Convert Intelligence into Business</h1>
    <div class="hero-home__poster" style="background-image: url('<?php echo esc_url($poster); ?>');" aria-hidden="true"></div>
    <?php if ($video_id) { ?>
      <div class="hero-home__video" aria-hidden="true">
        <?php if ($video_type === 'file') { ?>
          <video class="hero-home__player" data-hero-player src="<?php echo esc_url($video_id); ?>" muted autoplay loop playsinline preload="auto" poster="<?php echo esc_url($poster); ?>"></video>
        <?php } else { ?>
          <div class="hero-home__player" data-hero-player></div>
        <?php } ?>
      </div>
      <div class="hero-home__controls">
        <button class="hero-home__control hero-home__control--play" type="button" data-hero-play aria-label="<?php esc_attr_e('Pause video', 'boilerplate'); ?>" data-label-play="<?php esc_attr_e('Play video', 'boilerplate'); ?>" data-label-pause="<?php esc_attr_e('Pause video', 'boilerplate'); ?>">
          <svg class="hero-home__icon hero-home__icon--pause" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="6" y="5" width="4" height="14" rx="1" />
            <rect x="14" y="5" width="4" height="14" rx="1" />
          </svg>
          <svg class="hero-home__icon hero-home__icon--play" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z" />
          </svg>
        </button>
        <button class="hero-home__control hero-home__control--sound" type="button" data-hero-sound aria-label="<?php esc_attr_e('Turn sound on', 'boilerplate'); ?>" data-label-on="<?php esc_attr_e('Turn sound on', 'boilerplate'); ?>" data-label-off="<?php esc_attr_e('Mute', 'boilerplate'); ?>">
          <svg class="hero-home__icon hero-home__icon--muted" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 9.5h3.5L12 5.5v13l-4.5-4H4z" />
            <path d="M16 9.5l5 5m0-5l-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg>
          <svg class="hero-home__icon hero-home__icon--sound" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 9.5h3.5L12 5.5v13l-4.5-4H4z" />
            <path d="M15.5 8.5a5 5 0 0 1 0 7M18 6a8.5 8.5 0 0 1 0 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
          </svg>
          <span class="hero-home__sound-label button bold uppercase"><?php _e('Sound on', 'boilerplate'); ?></span>
        </button>
      </div>
    <?php } ?>
  </section>

  <!-- Intro -->
  <section class="basic-section page-section intro-home relative">
    <?php
    $intro = get_field('intro__home');
    $text = $intro['text'];
    $heading = $intro['heading'];
    $text_2 = $intro['text_2'];
    $text_3 = $intro['text_3'];
    $button = $intro['button'];
    $button_2 = $intro['button_2'];
    $event_date = get_field('event_date', 'option');
    ?>
    <div class="glow glow--right" aria-hidden="true"></div>
    <div class="boxed centered intro-home__container text-center">
      <div class="accent bold uppercase button eyebrow"><?php echo $text; ?></div>
      <h2 class="heading-ml regular intro-home__heading"><?php echo $heading; ?></h2>

      <div class="panel gradient-bg intro-home__panel" data-countdown="<?php echo esc_attr($event_date); ?>">
        <div class="bold uppercase button eyebrow white-85"><?php echo $text_2; ?></div>
        <div class="intro-home__units">
          <div class="intro-home__unit primary-bg"><span class="heading extrabold" data-countdown-unit="days">000</span><span class="button white-75"><?php _e('Days', 'boilerplate'); ?></span></div>
          <div class="intro-home__unit primary-bg"><span class="heading extrabold" data-countdown-unit="hours">00</span><span class="button white-75"><?php _e('Hours', 'boilerplate'); ?></span></div>
          <div class="intro-home__unit primary-bg"><span class="heading extrabold" data-countdown-unit="minutes">00</span><span class="button white-75"><?php _e('Minutes', 'boilerplate'); ?></span></div>
          <div class="intro-home__unit primary-bg"><span class="heading extrabold" data-countdown-unit="seconds">00</span><span class="button white-75"><?php _e('Seconds', 'boilerplate'); ?></span></div>
        </div>
        <div class="text-ml white-85 intro-home__text"><?php echo $text_3; ?></div>
        <div class="btn-row">
          <?php if ($button['label']) { ?><a class="btn btn--accent" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
          <?php if ($button_2['label']) { ?><a class="btn btn--outline" <?php cta_attrs($button_2['link']); ?>><?php echo $button_2['label']; ?></a><?php } ?>
        </div>
      </div>
    </div>
  </section>

  <!-- About -->
  <section class="basic-section page-section about-home relative">
    <?php
    $about = get_field('about__home');
    $heading = $about['heading'];
    $text = $about['text'];
    $list = $about['list'];
    ?>
    <div class="glow glow-ring glow--left" aria-hidden="true"></div>
    <div class="boxed centered about-home__container">
      <div class="section-intro">
        <h2 class="heading extrabold accent"><?php echo $heading; ?></h2>
        <div class="heading-ms bold"><?php echo $text; ?></div>
      </div>
      <?php if ($list) { ?>
        <div class="cards cards--3">
          <?php foreach ($list as $item) { ?>
            <div class="card">
              <div class="card__icon"><img src="<?php echo $img; ?>/card-icon.svg" alt=""></div>
              <div class="heading-ms bold"><?php echo $item['item']; ?></div>
              <div class="white-85"><?php echo $item['text']; ?></div>
              <?php if ($item['button']['label']) { ?>
                <a class="arrow-link bold" <?php cta_attrs($item['button']['link']); ?>><?php echo $item['button']['label']; ?></a>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- Objectives -->
  <section class="basic-section page-section objectives-home relative">
    <?php
    $objectives = get_field('objectives__home');
    $heading = $objectives['heading'];
    $text = $objectives['text'];
    $list = $objectives['list'];
    $text_2 = $objectives['text_2'];
    $list_2 = $objectives['list_2'];
    ?>
    <div class="glow glow-ring glow--right" aria-hidden="true"></div>
    <div class="boxed centered objectives-home__container">
      <h2 class="heading extrabold accent section-heading"><?php echo $heading; ?></h2>
      <div class="heading-ms bold"><?php echo $text; ?></div>
      <?php if ($list) { ?>
        <div class="objectives-home__tiles">
          <?php foreach ($list as $item) { ?>
            <div class="tile heading-ms bold"><?php echo $item['item']; ?></div>
          <?php } ?>
        </div>
      <?php } ?>
      <div class="heading-ms bold"><?php echo $text_2; ?></div>
      <?php if ($list_2) { ?>
        <div class="objectives-home__industries">
          <?php foreach ($list_2 as $item) { ?>
            <div class="tile tile--center text-ml bold"><?php echo $item['item']; ?></div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- Numbers -->
  <section class="numbers-home">
    <?php
    $numbers = get_field('numbers__home');
    $heading = $numbers['heading'];
    $list = $numbers['list'];
    ?>
    <div class="boxed centered numbers-home__container">
      <div class="panel lavender-bg ink">
        <h2 class="heading extrabold"><?php echo $heading; ?></h2>
        <?php if ($list) { ?>
          <div class="numbers-home__list">
            <?php foreach ($list as $item) { ?>
              <div class="numbers-home__item">
                <div class="heading-l extrabold secondary numbers-home__value" data-counter><?php echo $item['item']; ?></div>
                <div class="semibold numbers-home__label"><?php echo $item['text']; ?></div>
              </div>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-home">
    <?php
    $cta = get_field('cta__home');
    $heading = $cta['heading'];
    $button = $cta['button'];
    ?>
    <div class="boxed centered cta-home__container">
      <div class="panel accent-bg ink cta-home__panel">
        <h2 class="heading extrabold"><?php echo $heading; ?></h2>
        <?php if ($button['label']) { ?><a class="btn btn--ink" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>

  <!-- Registration -->
  <section class="last-section registration-home hidden">
    <?php
    $registration = get_field('registration__home');
    $card = $registration['card'];
    $card_heading = $card['heading'];
    $card_text = $card['text'];
    $card_button = $card['button'];
    $card_2 = $registration['card_2'];
    $card_2_heading = $card_2['heading'];
    $card_2_text = $card_2['text'];
    $card_2_text_2 = $card_2['text_2'];
    $card_2_text_3 = $card_2['text_3'];
    $card_2_image = $card_2['image'];
    $card_2_image_2 = $card_2['image_2'];
    ?>
    <div class="boxed centered registration-home__container">
      <div class="panel gradient-bg registration-home__panel">
        <div class="registration-home__col">
          <div class="heading extrabold accent"><?php echo $card_heading; ?></div>
          <div class="text-ml"><?php echo $card_text; ?></div>
          <?php if ($card_button['label']) { ?><a class="btn btn--accent" <?php cta_attrs($card_button['link']); ?>><?php echo $card_button['label']; ?></a><?php } ?>
        </div>
        <div class="registration-home__col hidden">
          <div class="heading extrabold accent"><?php echo $card_2_heading; ?></div>
          <div class="text-ml"><?php echo $card_2_text; ?></div>
          <!-- Each store: QR on top, its store badge right under it (QR hidden on mobile, badge stays) -->
          <div class="registration-home__apps">
            <?php
            $apps = array(
              array('url' => $card_2_text_2, 'qr' => $card_2_image, 'qr_default' => 'qr-app-store.svg', 'badge' => 'app-store.svg', 'name' => 'App Store'),
              array('url' => $card_2_text_3, 'qr' => $card_2_image_2, 'qr_default' => 'qr-google-play.svg', 'badge' => 'google-play.svg', 'name' => 'Google Play'),
            );
            foreach ($apps as $app) {
              $qr = $app['qr'];
              if (!$qr) {
                $qr = $img . '/' . $app['qr_default'];
              }
            ?>
              <a class="registration-home__app" href="<?php echo esc_url($app['url']); ?>" target="_blank" rel="noopener">
                <span class="registration-home__qr hidden-mobile"><img src="<?php echo esc_url($qr); ?>" alt="<?php echo esc_attr(sprintf(__('QR code: BEYOND app on %s', 'boilerplate'), $app['name'])); ?>"></span>
                <img class="registration-home__badge" src="<?php echo $img . '/' . $app['badge']; ?>" alt="<?php echo esc_attr($app['name']); ?>">
              </a>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>