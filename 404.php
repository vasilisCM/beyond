<?php get_header(); ?>

<!-- 404: no Figma design — built from the site's hero/CTA patterns -->
<main>
  <section class="first-section error-404 relative">
    <div class="glow glow--left" aria-hidden="true"></div>
    <div class="glow glow-ring glow--right" aria-hidden="true"></div>
    <div class="boxed centered error-404__container text-center">
      <div class="error-404__code extrabold" aria-hidden="true">404</div>
      <div class="eyebrow accent bold uppercase button"><?php _e('Page not found', 'boilerplate'); ?></div>
      <h1 class="heading-ml regular error-404__title"><?php _e('This page went beyond our map.', 'boilerplate'); ?></h1>
      <p class="text-ml white-85 error-404__text"><?php _e('The link may be broken or the page may have moved. Let’s get you back on track.', 'boilerplate'); ?></p>
      <div class="btn-row">
        <a class="btn btn--accent" href="<?php echo esc_url(apply_filters('wpml_home_url', home_url('/'))); ?>"><?php _e('Back to home', 'boilerplate'); ?></a>
        <?php
        $programme = get_page_by_path('programme');
        if ($programme) {
        ?>
          <a class="btn btn--outline" href="<?php echo esc_url(get_permalink(apply_filters('wpml_object_id', $programme->ID, 'page', true))); ?>"><?php _e('See the programme', 'boilerplate'); ?></a>
        <?php } ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
