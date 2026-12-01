<?php /* Template Name: Hosted Buyers */ ?>
<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<main>
  <!-- Hero: featured image -->
  <section class="first-section page-hero hero-hosted-buyers">
    <?php
    $hero = get_field('hero__hosted_buyers');
    $heading = $hero['heading'];
    $text = $hero['text'];
    $button = $hero['button'];
    ?>
    <div class="page-hero__image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
    <div class="boxed centered page-hero__container hero-hosted-buyers__container">
      <div class="eyebrow accent bold uppercase button"><?php the_title(); ?></div>
      <h1 class="heading-ml regular"><?php echo $heading; ?></h1>
      <div class="text-ml white-85 page-hero__text"><?php echo $text; ?></div>
      <?php if ($button['label']) { ?>
        <div class="btn-row btn-row--start">
          <a class="btn btn--accent" href="<?php echo $button['link']; ?>"><?php echo $button['label']; ?></a>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- Who can apply -->
  <section class="basic-section page-section who-can-apply-hosted-buyers">
    <?php
    $who_can_apply = get_field('who_can_apply__hosted_buyers');
    $heading = $who_can_apply['heading'];
    $text = $who_can_apply['text'];
    ?>
    <div class="boxed centered who-can-apply-hosted-buyers__container">
      <h2 class="heading extrabold accent section-heading"><?php echo $heading; ?></h2>
      <div class="heading-ms bold who-can-apply-hosted-buyers__text"><?php echo $text; ?></div>
    </div>
  </section>

  <!-- What we offer -->
  <section class="basic-section page-section what-we-offer-hosted-buyers">
    <?php
    $what_we_offer = get_field('what_we_offer__hosted_buyers');
    $heading = $what_we_offer['heading'];
    $list = $what_we_offer['list'];
    ?>
    <div class="glow glow-ring glow--left" aria-hidden="true"></div>
    <div class="boxed centered what-we-offer-hosted-buyers__container">
      <h2 class="heading extrabold accent section-heading what-we-offer-hosted-buyers__heading"><?php echo $heading; ?></h2>
      <?php if ($list) { ?>
        <div class="cards what-we-offer-hosted-buyers__cards">
          <?php foreach ($list as $index => $item) { ?>
            <div class="card what-we-offer-hosted-buyers__card">
              <div class="what-we-offer-hosted-buyers__head">
                <div class="card__icon"><img src="<?php echo $img; ?>/card-icon.svg" alt=""></div>
                <div class="heading-ms bold accent"><?php echo str_pad($index + 1, 2, '0', STR_PAD_LEFT); ?></div>
              </div>
              <div class="text"><?php echo $item['item']; ?></div>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- What we ask (gradient band) -->
  <section class="basic-section last-section page-section what-we-ask-hosted-buyers">
    <?php
    $what_we_ask = get_field('what_we_ask__hosted_buyers');
    $heading = $what_we_ask['heading'];
    $text = $what_we_ask['text'];
    $button = $what_we_ask['button'];
    ?>
    <div class="glow glow--right" aria-hidden="true"></div>
    <div class="boxed centered what-we-ask-hosted-buyers__container">
      <div class="panel gradient-bg what-we-ask-hosted-buyers__panel">
        <h2 class="heading extrabold accent section-heading"><?php echo $heading; ?></h2>
        <div class="text-ml what-we-ask-hosted-buyers__text"><?php echo $text; ?></div>
        <?php if ($button['label']) { ?><a class="btn btn--accent" href="<?php echo $button['link']; ?>"><?php echo $button['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
