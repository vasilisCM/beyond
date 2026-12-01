<?php /* Template Name: Solution Providers */ ?>
<?php get_header(); ?>

<main>
  <!-- Hero: featured image + heading + 2 buttons -->
  <section class="first-section page-hero hero-solution-providers">
    <?php
    $hero = get_field('hero__solution_providers');
    $heading = $hero['heading'];
    $text = $hero['text'];
    $button = $hero['button'];
    $button_2 = $hero['button_2'];
    ?>
    <div class="page-hero__image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
    <div class="boxed centered page-hero__container hero-solution-providers__container">
      <div class="eyebrow accent bold uppercase button"><?php the_title(); ?></div>
      <h1 class="heading-ml regular"><?php echo $heading; ?></h1>
      <div class="text-ml white-85 page-hero__text"><?php echo $text; ?></div>
      <div class="btn-row btn-row--start">
        <?php if ($button['label']) { ?><a class="btn btn--accent" href="<?php echo $button['link']; ?>"><?php echo $button['label']; ?></a><?php } ?>
        <?php if ($button_2['label']) { ?><a class="btn btn--outline" href="<?php echo $button_2['link']; ?>"><?php echo $button_2['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>

  <!-- Benefits: heading + numbered list -->
  <section class="basic-section page-section benefits-solution-providers relative">
    <?php
    $benefits = get_field('benefits__solution_providers');
    $heading = $benefits['heading'];
    $list = $benefits['list'];
    ?>
    <div class="glow glow--left" aria-hidden="true"></div>
    <div class="glow glow-ring glow--right" aria-hidden="true"></div>
    <div class="boxed centered benefits-solution-providers__container">
      <h2 class="heading extrabold accent section-heading"><?php echo $heading; ?></h2>
      <?php if ($list) { ?>
        <div class="benefits-solution-providers__list">
          <?php foreach ($list as $index => $item) { ?>
            <div class="benefits-solution-providers__item">
              <div class="heading-ms bold accent benefits-solution-providers__number"><?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></div>
              <div class="text-ml benefits-solution-providers__text"><?php echo $item['item']; ?></div>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- CTA: yellow band with 2 buttons -->
  <section class="cta-solution-providers">
    <?php
    $cta = get_field('cta__solution_providers');
    $button = $cta['button'];
    $button_2 = $cta['button_2'];
    ?>
    <div class="boxed centered cta-solution-providers__container">
      <div class="panel accent-bg ink cta-solution-providers__panel">
        <div class="btn-row cta-solution-providers__buttons">
          <?php if ($button['label']) { ?><a class="btn btn--ink" href="<?php echo $button['link']; ?>"><?php echo $button['label']; ?></a><?php } ?>
          <?php if ($button_2['label']) { ?><a class="btn cta-solution-providers__btn-outline" href="<?php echo $button_2['link']; ?>"><?php echo $button_2['label']; ?></a><?php } ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Documents: lavender band with download cards -->
  <section class="last-section documents-solution-providers">
    <?php
    $documents = get_field('documents__solution_providers');
    $list = $documents['list'];
    ?>
    <div class="boxed centered documents-solution-providers__container">
      <div class="panel lavender-bg ink documents-solution-providers__panel">
        <?php if ($list) { ?>
          <div class="documents-solution-providers__list">
            <?php foreach ($list as $item) { ?>
              <a class="documents-solution-providers__card white-bg"<?php if ($item['text']) { ?> href="<?php echo $item['text']; ?>" target="_blank" rel="noopener"<?php } ?>>
                <span class="text-ml bold ink documents-solution-providers__title"><?php echo $item['item']; ?></span>
                <span class="button bold uppercase secondary eyebrow documents-solution-providers__label">PDF ↓</span>
              </a>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
