<?php /* Template Name: About */ ?>
<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<main>
  <!-- Hero: featured image + intro text -->
  <section class="first-section page-hero hero-about">
    <?php
    $hero = get_field('hero__about');
    $heading = $hero['heading'];
    $text = $hero['text'];
    $button = $hero['button'];
    $button_2 = $hero['button_2'];
    ?>
    <div class="page-hero__image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
    <div class="boxed centered page-hero__container hero-about__container">
      <div class="eyebrow accent bold uppercase button"><?php the_title(); ?></div>
      <h1 class="heading-ml regular"><?php echo $heading; ?></h1>
      <div class="text-ml white-85 page-hero__text"><?php echo $text; ?></div>
      <div class="btn-row btn-row--start">
        <?php if ($button['label']) { ?><a class="btn btn--accent" href="<?php echo $button['link']; ?>"><?php echo $button['label']; ?></a><?php } ?>
        <?php if ($button_2['label']) { ?><a class="btn btn--outline" href="<?php echo $button_2['link']; ?>"><?php echo $button_2['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>

  <!-- Intro: heading left, text right -->
  <section class="basic-section page-section intro-about relative">
    <?php
    $intro = get_field('intro__about');
    $heading = $intro['heading'];
    $text = $intro['text'];
    ?>
    <div class="glow glow--right" aria-hidden="true"></div>
    <div class="glow glow-ring glow--right" aria-hidden="true"></div>
    <div class="boxed centered intro-about__container">
      <h2 class="heading extrabold accent intro-about__heading"><?php echo $heading; ?></h2>
      <div class="text-ml white-85 intro-about__text"><?php echo $text; ?></div>
    </div>
  </section>

  <!-- Participants: heading + 3 cards -->
  <section class="basic-section page-section participants-about relative">
    <?php
    $participants = get_field('participants__about');
    $heading = $participants['heading'];
    $list = $participants['list'];
    ?>
    <div class="boxed centered participants-about__container">
      <h2 class="heading extrabold accent section-heading participants-about__heading"><?php echo $heading; ?></h2>
      <?php if ($list) { ?>
        <div class="cards cards--3">
          <?php foreach ($list as $item) { ?>
            <div class="card">
              <div class="card__icon"><img src="<?php echo $img; ?>/card-icon.svg" alt=""></div>
              <div class="heading-ms bold"><?php echo $item['item']; ?></div>
              <div class="text"><?php echo $item['text']; ?></div>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- Why now: lavender band, 2 columns (eyebrow + statement) -->
  <section class="basic-section page-section why-now-about">
    <?php
    $why_now = get_field('why_now__about');
    $list = $why_now['list'];
    ?>
    <div class="boxed centered why-now-about__container">
      <div class="panel lavender-bg ink why-now-about__panel">
        <?php if ($list) { ?>
          <?php foreach ($list as $item) { ?>
            <div class="why-now-about__item">
              <div class="eyebrow secondary bold uppercase button"><?php echo $item['item']; ?></div>
              <div class="heading-ms bold"><?php echo $item['text']; ?></div>
            </div>
          <?php } ?>
        <?php } ?>
      </div>
    </div>
  </section>

  <!-- Organisers: centered eyebrow, heading, buttons -->
  <section class="last-section page-section organisers-about">
    <?php
    $organisers = get_field('organisers__about');
    $text = $organisers['text'];
    $heading = $organisers['heading'];
    $button = $organisers['button'];
    $button_2 = $organisers['button_2'];
    ?>
    <div class="boxed centered organisers-about__container text-center">
      <div class="eyebrow accent bold uppercase button"><?php echo $text; ?></div>
      <h2 class="heading-ms bold organisers-about__heading"><?php echo $heading; ?></h2>
      <div class="btn-row">
        <?php if ($button['label']) { ?><a class="btn btn--accent" href="<?php echo $button['link']; ?>"><?php echo $button['label']; ?></a><?php } ?>
        <?php if ($button_2['label']) { ?><a class="btn btn--outline" href="<?php echo $button_2['link']; ?>"><?php echo $button_2['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
