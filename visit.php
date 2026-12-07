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
  <section class="basic-section page-section last-section practical-info-visit relative">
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
</main>

<?php get_footer(); ?>
