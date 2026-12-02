<?php
// WPML language switcher (Figma: "Select language: UK ▾"). Languages come from WPML → Languages.
// Shows the current language; the others open in a small dropdown. A language with no translation of this page is listed but not clickable (becomes a link once the translation exists).
$languages = apply_filters('wpml_active_languages', null, 'skip_missing=0&orderby=custom');
$language_labels = array('en' => 'EN', 'el' => 'GR'); // labels shown in the switcher; any other language shows its code
$current_language = null;
$other_languages = array();

if ($languages) {
  foreach ($languages as $language) {
    $code = strtolower(strtok($language['language_code'], '-')); // "en-us" → "en"
    $language['label'] = strtoupper($code);
    if (isset($language_labels[$code])) {
      $language['label'] = $language_labels[$code];
    }
    if ($language['active']) {
      $current_language = $language;
    } else {
      $other_languages[] = $language;
    }
  }
}
?>
<?php if ($current_language) { ?>
  <div class="lang-switcher" data-lang-switcher>
    <span class="lang-switcher__label"><?php _e('Select language:', 'boilerplate'); ?></span>
    <button class="lang-switcher__current" type="button" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo esc_attr($current_language['native_name']); ?>">
      <?php echo $current_language['label']; ?>
    </button>
    <?php if ($other_languages) { ?>
      <ul class="lang-switcher__list">
        <?php foreach ($other_languages as $language) { ?>
          <li>
            <?php if (empty($language['missing'])) { ?>
              <a class="lang-switcher__link" href="<?php echo esc_url($language['url']); ?>" hreflang="<?php echo esc_attr($language['default_locale']); ?>" lang="<?php echo esc_attr($language['language_code']); ?>" title="<?php echo esc_attr($language['native_name']); ?>"><?php echo $language['label']; ?></a>
            <?php } else { ?>
              <span class="lang-switcher__link lang-switcher__link--disabled" aria-disabled="true" title="<?php echo esc_attr($language['native_name']); ?>"><?php echo $language['label']; ?></span>
            <?php } ?>
          </li>
        <?php } ?>
      </ul>
    <?php } ?>
  </div>
<?php } ?>
