<?php /* Template Name: Contact */ ?>
<?php get_header(); ?>

<main>
  <!-- Hero -->
  <section class="first-section page-hero page-hero--short hero-contact">
    <?php
    $hero = get_field('hero__contact');
    $heading = $hero['heading'];
    ?>
    <div class="page-hero__image" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>');"></div>
    <div class="boxed centered page-hero__container hero-contact__container">
      <div class="eyebrow accent bold uppercase button"><?php the_title(); ?></div>
      <h1 class="heading-ml regular"><?php echo $heading; ?></h1>
    </div>
  </section>

  <!-- Contact: intro + e-mails + location (left), Ninja Forms form (right) -->
  <section class="basic-section last-section page-section contact-contact">
    <?php
    $contact = get_field('contact__contact');
    $heading = $contact['heading'];
    $text = $contact['text'];
    $list = $contact['list'];
    $text_2 = $contact['text_2'];
    $text_3 = $contact['text_3'];
    $button = $contact['button'];
    $heading_2 = $contact['heading_2'];
    $form = $contact['form'];
    ?>
    <div class="glow glow--left" aria-hidden="true"></div>
    <div class="boxed centered contact-contact__container">
      <div class="contact-contact__panel">

        <div class="contact-contact__intro">
          <h2 class="heading extrabold ink"><?php echo $heading; ?></h2>
          <div class="text-ml ink"><?php echo $text; ?></div>
        </div>

        <div class="contact-contact__form">
          <?php if ($heading_2) { ?><div class="heading-ms bold ink contact-contact__form-heading"><?php echo $heading_2; ?></div><?php } ?>
          <?php if ($form) { echo do_shortcode('[ninja_form id="' . absint($form) . '"]'); } ?>
        </div>

        <div class="contact-contact__info">
          <?php if ($list) { ?>
            <div class="contact-contact__list">
              <?php foreach ($list as $item) { ?>
                <div class="contact-contact__item">
                  <div class="button regular ink"><?php echo $item['item']; ?></div>
                  <a class="text bold secondary" href="mailto:<?php echo antispambot($item['text']); ?>"><?php echo antispambot($item['text']); ?></a>
                </div>
              <?php } ?>
            </div>
          <?php } ?>

          <div class="contact-contact__location">
            <div class="eyebrow bold uppercase button secondary"><?php echo $text_2; ?></div>
            <div class="text ink"><?php echo $text_3; ?></div>
            <?php if ($button['label']) { ?><a class="text bold secondary contact-contact__directions" <?php cta_attrs($button['link']); ?>><?php echo $button['label']; ?></a><?php } ?>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
