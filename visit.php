<?php /* Template Name: Visit */ ?>
<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<main>
  <!-- Hero -->
  <section class="first-section page-hero hero-visit">
    <?php
    $hero = get_field('hero__visit');
    $heading = $hero['heading'];
    $text = $hero['text'];
    $button = $hero['button'];
    ?>
    <div class="page-hero__image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
    <div class="boxed centered page-hero__container hero-visit__container">
      <div class="eyebrow accent bold uppercase button"><?php the_title(); ?></div>
      <h1 class="heading-ml regular"><?php echo $heading; ?></h1>
      <div class="text-ml white-85 page-hero__text"><?php echo $text; ?></div>
      <?php if ($button['label']) { ?>
        <div class="btn-row btn-row--start">
          <a class="btn btn--accent" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- Visitor pass -->
  <section class="basic-section page-section pass-visit relative">
    <?php
    $pass = get_field('pass__visit');
    $text = $pass['text'];
    $heading = $pass['heading'];
    $text_2 = $pass['text_2'];
    $button = $pass['button'];
    ?>
    <div class="glow glow-ring glow--right" aria-hidden="true"></div>
    <div class="boxed centered pass-visit__container">
      <div class="gradient-bg pass-visit__card">
        <div class="pass-visit__content">
          <div class="eyebrow accent bold uppercase button"><?php echo $text; ?></div>
          <h2 class="heading extrabold"><?php echo $heading; ?></h2>
          <div class="text white-85"><?php echo $text_2; ?></div>
        </div>
        <?php if ($button['label']) { ?><a class="btn btn--accent" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>

  <!-- Practical info -->
  <section class="basic-section page-section practical-info-visit relative">
    <?php
    $practical_info = get_field('practical_info__visit');
    $list = $practical_info['list'];
    $card = $practical_info['card'];
    $card_heading = $card['heading'];
    $card_text = $card['text'];
    $card_text_2 = $card['text_2'];
    $icons = array('visit-clock.svg', 'visit-bus.svg', 'visit-pin.svg');
    ?>
    <div class="glow glow--right" aria-hidden="true"></div>
    <div class="boxed centered practical-info-visit__container">
      <div class="panel lavender-bg ink practical-info-visit__panel">
        <?php if ($list) { ?>
          <div class="practical-info-visit__list">
            <?php foreach ($list as $index => $item) { ?>
              <?php
              // Photo card (e.g. the access map): thumbnail that opens larger in a lightbox
              if (!empty($item['photo'])) {
                $photo_full = wp_get_attachment_image_url($item['photo'], 'full');
                $photo_alt = $item['item'] ? $item['item'] : get_post_meta($item['photo'], '_wp_attachment_image_alt', true);
              ?>
                <button type="button" class="white-bg practical-info-visit__item practical-info-visit__item--photo" data-lightbox-src="<?php echo esc_url($photo_full); ?>" data-lightbox-alt="<?php echo esc_attr($photo_alt); ?>" aria-label="<?php echo esc_attr(sprintf(__('Open larger: %s', 'boilerplate'), $photo_alt)); ?>">
                  <?php echo wp_get_attachment_image($item['photo'], 'large', false, array('class' => 'practical-info-visit__photo', 'alt' => $photo_alt, 'loading' => 'lazy')); ?>
                  <span class="practical-info-visit__zoom" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="8.5" cy="8.5" r="6" stroke="currentColor" stroke-width="2" /><path d="M13 13l5 5M8.5 5.5v6M5.5 8.5h6" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg></span>
                </button>
              <?php continue; } ?>
              <div class="white-bg practical-info-visit__item">
                <div class="practical-info-visit__icon">
                  <?php if ($item['image']) { ?>
                    <img src="<?php echo $item['image']; ?>" alt="">
                  <?php } else if (isset($icons[$index])) { ?>
                    <img src="<?php echo $img; ?>/<?php echo $icons[$index]; ?>" alt="">
                  <?php } ?>
                </div>
                <div class="practical-info-visit__body">
                  <div class="text-ml bold"><?php echo $item['item']; ?></div>
                  <div class="text"><?php echo $item['text']; ?></div>
                </div>
              </div>
            <?php } ?>
          </div>
        <?php } ?>

        <div class="white-bg practical-info-visit__map">
          <?php if ($card_text_2) { ?>
            <iframe class="practical-info-visit__iframe" src="<?php echo esc_url($card_text_2); ?>" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" title="<?php echo esc_attr($card_heading); ?>"></iframe>
          <?php } else { ?>
            <div class="practical-info-visit__placeholder text-center">
              <div class="practical-info-visit__map-icon"><img src="<?php echo $img; ?>/visit-map-pin.svg" alt=""></div>
              <div class="text-ml bold"><?php echo $card_heading; ?></div>
              <div class="text"><?php echo $card_text; ?></div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>

    <dialog class="photo-lightbox" aria-label="<?php esc_attr_e('Image', 'boilerplate'); ?>">
      <button type="button" class="photo-lightbox__close" aria-label="<?php esc_attr_e('Close', 'boilerplate'); ?>"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg></button>
      <img class="photo-lightbox__img" src="" alt="">
    </dialog>
  </section>

  <!-- Access: tabs on desktop (list left, active content right), accordion on mobile -->
  <?php
  $access = get_field('access__visit');
  $access_list = $access ? $access['list'] : array();
  $access_icons = array(
    'airport' => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
    'car' => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
    'metro' => '<path d="M8 3.1V7a4 4 0 0 0 8 0V3.1"/><path d="m9 15-1-1"/><path d="m15 15 1-1"/><path d="M9 19c-2.8 0-5-2.2-5-5v-4a8 8 0 0 1 16 0v4c0 2.8-2.2 5-5 5Z"/><path d="m8 19-2 3"/><path d="m16 22-2-3"/>',
    'railway' => '<rect x="4" y="3" width="16" height="16" rx="2"/><path d="M4 11h16"/><path d="M12 3v8"/><path d="m8 19-2 3"/><path d="m18 22-2-3"/><path d="M8 15h.01"/><path d="M16 15h.01"/>',
    'bus' => '<path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/>',
    'coach' => '<path d="M4 6 2 7"/><path d="M10 6h4"/><path d="m22 7-2-1"/><rect x="4" y="3" width="16" height="16" rx="2"/><path d="M4 11h16"/><path d="M8 15h.01"/><path d="M16 15h.01"/><path d="M6 19v2"/><path d="M18 21v-2"/>',
  );
  if ($access_list) { ?>
    <section class="basic-section page-section last-section access-visit relative">
      <div class="boxed centered access-visit__container">
        <div class="panel lavender-bg ink access-visit__panel">
          <?php if ($access['heading']) { ?><h2 class="heading extrabold access-visit__heading"><?php echo $access['heading']; ?></h2><?php } ?>
          <div class="access-visit__tabs" style="--access-rows: <?php echo count($access_list); ?>;" data-access>
            <?php foreach ($access_list as $index => $item) {
              $id = 'access-' . ($index + 1);
              $active = $index === 0;
              $icon = isset($access_icons[$item['icon']]) ? $access_icons[$item['icon']] : $access_icons['airport'];
            ?>
              <button type="button" class="access-visit__tab<?php echo $active ? ' is-active' : ''; ?>" id="<?php echo $id; ?>-tab" aria-controls="<?php echo $id; ?>" aria-expanded="<?php echo $active ? 'true' : 'false'; ?>">
                <svg class="access-visit__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icon; ?></svg>
                <span class="text-ml bold access-visit__label"><?php echo esc_html($item['item']); ?></span>
                <svg class="access-visit__arrow" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 7 10 10" /><path d="M17 7v10H7" /></svg>
              </button>
              <div class="access-visit__content<?php echo $active ? ' is-active' : ''; ?>" id="<?php echo $id; ?>" role="region" aria-labelledby="<?php echo $id; ?>-tab">
                <h3 class="heading-ms bold access-visit__title"><?php echo esc_html($item['item']); ?></h3>
                <div class="text-ml access-visit__text"><?php echo $item['text']; ?></div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </section>
  <?php } ?>
</main>

<?php get_footer(); ?>
