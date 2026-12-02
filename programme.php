<?php /* Template Name: Programme */ ?>
<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<main>
  <!-- Hero: featured image + intro -->
  <section class="first-section page-hero hero-programme">
    <?php
    $hero = get_field('hero__programme');
    $heading = $hero['heading'];
    $text = $hero['text'];
    $button = $hero['button'];
    $button_2 = $hero['button_2'];
    ?>
    <div class="page-hero__image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
    <div class="boxed centered page-hero__container hero-programme__container">
      <div class="eyebrow accent bold uppercase button"><?php the_title(); ?></div>
      <h1 class="heading-ml regular"><?php echo $heading; ?></h1>
      <div class="text-ml white-85 page-hero__text"><?php echo $text; ?></div>
      <div class="btn-row btn-row--start">
        <?php if ($button['label']) { ?><a class="btn btn--accent" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
        <?php if ($button_2['label']) { ?><a class="btn btn--outline" <?php cta_attrs($button_2['link']); ?>><?php echo $button_2['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>

  <!-- Formats: 2 cards side by side + 1 full-width card -->
  <section class="basic-section page-section formats-programme relative">
    <?php
    $formats = get_field('formats__programme');
    $list = $formats['list'];
    ?>
    <div class="glow glow--left" aria-hidden="true"></div>
    <div class="boxed centered formats-programme__container">
      <!-- Blurred BEYOND mark behind the right-hand cards (Figma "Group 14") -->
      <div class="glow-ring formats-programme__ring hidden-mobile" aria-hidden="true"></div>
      <?php if ($list) { ?>
        <div class="cards formats-programme__list">
          <?php foreach ($list as $item) { ?>
            <div class="card formats-programme__card">
              <div class="formats-programme__top">
                <div class="card__icon"><img src="<?php echo $img; ?>/card-icon.svg" alt=""></div>
                <?php if ($item['text']) { ?>
                  <div class="formats-programme__badge eyebrow accent bold uppercase button"><?php echo $item['text']; ?></div>
                <?php } ?>
              </div>
              <h3 class="heading-ms bold formats-programme__title"><?php echo $item['item']; ?></h3>
              <div class="formats-programme__text"><?php echo $item['text_2']; ?></div>
              <div class="formats-programme__meta bold"><?php echo $item['text_3']; ?></div>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- Announcement: yellow band with heading + 2 buttons -->
  <section class="last-section announcement-programme">
    <?php
    $announcement = get_field('announcement__programme');
    $heading = $announcement['heading'];
    $button = $announcement['button'];
    $button_2 = $announcement['button_2'];
    ?>
    <div class="boxed centered announcement-programme__container">
      <div class="panel accent-bg ink announcement-programme__panel">
        <h2 class="heading extrabold"><?php echo $heading; ?></h2>
        <div class="btn-row announcement-programme__buttons">
          <?php if ($button['label']) { ?><a class="btn btn--ink" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
          <?php if ($button_2['label']) { ?><a class="btn btn--outline" <?php cta_attrs($button_2['link']); ?>><?php echo $button_2['label']; ?></a><?php } ?>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
