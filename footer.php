<?php
$newsletter_text = get_field('newsletter_text', 'option');
$contacts = get_field('contacts', 'option');
$sponsor = get_field('sponsor', 'option');
$img = get_template_directory_uri() . '/assets/img';
?>
<footer class="footer">
  <div class="boxed centered footer__container">

    <!-- Newsletter -->
    <div class="footer__newsletter text-center">
      <div class="heading-ms regular accent"><?php echo $newsletter_text; ?></div>
      <!-- TODO: connect to the newsletter service (not decided yet) -->
      <form class="footer__newsletter-form" action="#" method="post">
        <button type="submit" class="footer__newsletter-button white extrabold uppercase"><?php _e('Subscribe here', 'boilerplate'); ?></button>
        <label class="footer__newsletter-field">
          <input type="email" name="email" class="footer__newsletter-input text" placeholder="<?php esc_attr_e('Write your e-mail here', 'boilerplate'); ?>" required>
          <span class="footer__newsletter-arrow secondary" aria-hidden="true">›</span>
        </label>
      </form>
    </div>

    <!-- Contacts -->
    <?php if ($contacts) { ?>
      <div class="footer__contacts text-center">
        <div class="heading-ms regular accent"><?php echo $contacts['heading']; ?></div>
        <?php if ($contacts['list']) { ?>
          <div class="footer__contacts-list">
            <?php foreach ($contacts['list'] as $item) { ?>
              <div>
                <span><?php echo $item['item']; ?></span>
                <a class="white bold" href="mailto:<?php echo antispambot($item['text']); ?>"><?php echo antispambot($item['text']); ?></a>
              </div>
            <?php } ?>
          </div>
        <?php } ?>
      </div>
    <?php } ?>

    <!-- Platinum sponsor -->
    <?php if ($sponsor && $sponsor['image']) { ?>
      <div class="footer__sponsor text-center">
        <div class="button extrabold uppercase"><?php echo $sponsor['text']; ?></div>
        <?php if ($sponsor['link']) { ?>
          <a href="<?php echo esc_url($sponsor['link']); ?>" target="_blank" rel="noopener">
            <img src="<?php echo esc_url($sponsor['image']); ?>" alt="">
          </a>
        <?php } else { ?>
          <img src="<?php echo esc_url($sponsor['image']); ?>" alt="">
        <?php } ?>
      </div>
    <?php } ?>
  </div>

  <!-- Location / Organisers -->
  <div class="footer__partners">
    <div class="boxed centered footer__partners-container">
      <div class="footer__partner">
        <span class="button extrabold"><?php _e('Location', 'boilerplate'); ?></span>
        <img src="<?php echo $img; ?>/metropolitan.svg" alt="Metropolitan Expo">
      </div>
      <div class="footer__partner">
        <span class="button extrabold"><?php _e('Organised by', 'boilerplate'); ?></span>
        <img src="<?php echo $img; ?>/organisers.png" alt="BE BEST, HELEXPO, Industry Disruptors">
      </div>
    </div>
  </div>

  <!-- Co-organisers -->
  <div class="footer__co-organisers white-bg">
    <div class="boxed centered footer__co-organisers-container text-center">
      <div class="button extrabold uppercase black"><?php _e('Co-organised by / Under the auspices of', 'boilerplate'); ?></div>
      <div>
        <img src="<?php echo $img; ?>/co-organisers.png" alt="">
      </div>
    </div>
  </div>

  <!-- Footer bottom: copyright + legal links (Global → Footer bottom) -->
  <?php $footer_bottom = get_field('footer_bottom', 'option'); ?>
  <?php if ($footer_bottom) { ?>
    <div class="footer-bottom primary-bg">
      <div class="boxed centered footer-bottom__container">
        <p class="footer-bottom__copyright">
          <?php echo esc_html(preg_replace('/©\s*\d{4}/u', '©' . date('Y'), $footer_bottom['copyright'])); // year always current ?>
          <?php if (!empty($footer_bottom['credit']['url'])) { ?><a class="footer-bottom__credit" <?php cta_attrs($footer_bottom['credit']); ?>><?php echo esc_html($footer_bottom['credit']['title']); ?></a><?php } ?>
        </p>
        <?php if ($footer_bottom['links']) { ?>
          <nav class="footer-bottom__links" aria-label="<?php esc_attr_e('Legal', 'boilerplate'); ?>">
            <?php foreach ($footer_bottom['links'] as $item) { ?>
              <?php if (!empty($item['link']['url'])) { ?><a <?php cta_attrs($item['link']); ?>><?php echo esc_html($item['link']['title']); ?></a><?php } ?>
            <?php } ?>
          </nav>
        <?php } ?>
      </div>
    </div>
  <?php } ?>

  <!-- Loader  -->
  <?php include 'components/loader.php'; ?>

  <!-- Back to Top  -->
  <?php include 'components/back-to-top.php'; ?>

</footer>
<?php wp_footer(); ?>
</body>

</html>
