<?php get_header(); ?>

<!-- Default page (text pages such as Cookie Policy): title + rich text from the editor -->
<main>
  <section class="first-section text-page relative">
    <div class="glow glow--right" aria-hidden="true"></div>
    <div class="glow glow-ring glow--left" aria-hidden="true"></div>
    <div class="boxed centered text-page__container">
      <div class="eyebrow accent bold uppercase button">BEYOND</div>
      <h1 class="heading-ml regular text-page__title"><?php the_title(); ?></h1>
      <div class="text-page__content white-85">
        <?php
        while (have_posts()) {
          the_post();
          the_content();
        }
        ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
