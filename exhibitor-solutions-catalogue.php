<?php /* Template Name: Exhibitor Solutions Catalogue */ ?>
<?php get_header(); ?>

<?php $img = get_template_directory_uri() . '/assets/img'; ?>

<main>
  <!-- Hero -->
  <section class="first-section page-hero hero-exhibitor-solutions-catalogue">
    <?php
    $hero = get_field('hero__exhibitor_solutions_catalogue');
    $heading = $hero['heading'];
    $text = $hero['text'];
    $button = $hero['button'];
    $button_2 = $hero['button_2'];
    ?>
    <div class="page-hero__image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
    <div class="boxed centered page-hero__container hero-exhibitor-solutions-catalogue__container">
      <div class="eyebrow accent bold uppercase button"><?php the_title(); ?></div>
      <h1 class="heading-ml regular"><?php echo $heading; ?></h1>
      <div class="text-ml white-85 page-hero__text"><?php echo $text; ?></div>
      <div class="btn-row btn-row--start">
        <?php if ($button['label']) { ?><a class="btn btn--accent" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
        <?php if ($button_2['label']) { ?><a class="btn btn--outline" <?php cta_attrs($button_2['link']); ?>><?php echo $button_2['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>

  <!-- Audiences -->
  <section class="basic-section page-section audiences-exhibitor-solutions-catalogue relative">
    <?php
    $audiences = get_field('audiences__exhibitor_solutions_catalogue');
    $list = $audiences['list'];
    ?>
    <div class="glow glow--right" aria-hidden="true"></div>
    <div class="glow glow-ring glow--right" aria-hidden="true"></div>
    <div class="boxed centered audiences-exhibitor-solutions-catalogue__container">
      <?php if ($list) { ?>
        <div class="cards audiences-exhibitor-solutions-catalogue__cards">
          <?php foreach ($list as $item) { ?>
            <div class="card">
              <div class="card__icon"><img src="<?php echo $img; ?>/card-icon.svg" alt=""></div>
              <div class="heading-ms bold"><?php echo $item['item']; ?></div>
              <div><?php echo $item['text']; ?></div>
              <?php if ($item['button']['label']) { ?>
                <a class="bold white audiences-exhibitor-solutions-catalogue__link" <?php cta_attrs($item['button']['link']); ?>><span><?php echo esc_html(trim(rtrim(trim($item['button']['label']), '→'))); ?> <span class="audiences-exhibitor-solutions-catalogue__arrow" aria-hidden="true">→</span></span></a>
              <?php } ?>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- CTA -->
  <section class="basic-section last-section page-section cta-exhibitor-solutions-catalogue">
    <?php
    $cta = get_field('cta__exhibitor_solutions_catalogue');
    $button = $cta['button'];
    $button_2 = $cta['button_2'];
    ?>
    <div class="boxed centered cta-exhibitor-solutions-catalogue__container">
      <div class="btn-row">
        <?php if ($button['label']) { ?><a class="btn btn--accent" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
        <?php if ($button_2['label']) { ?><a class="btn btn--outline" <?php cta_attrs($button_2['link']); ?>><?php echo $button_2['label']; ?></a><?php } ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
