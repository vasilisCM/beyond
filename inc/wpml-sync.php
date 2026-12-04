<?php
// WPML: the featured image follows the default language (EN).
// When a page's featured image is set, changed or removed in English, every translation (e.g. GR)
// gets the same image automatically, so it never has to be changed by hand in both languages.
// A translation can still get its own image afterwards (it is overwritten only on the next EN change).

if (!function_exists('beyond_sync_thumbnail_to_translations')) {
  function beyond_sync_thumbnail_to_translations($meta_id, $post_id, $meta_key, $meta_value = '')
  {
    static $running = false;
    if ($running || $meta_key !== '_thumbnail_id' || !defined('ICL_SITEPRESS_VERSION')) {
      return;
    }

    $post_type = get_post_type($post_id);
    if (!$post_type || $post_type === 'revision') {
      return;
    }

    $default_lang = apply_filters('wpml_default_language', null);
    $details = apply_filters('wpml_post_language_details', null, $post_id);
    if (!$default_lang || !is_array($details) || $details['language_code'] !== $default_lang) {
      return;
    }

    $element_type = apply_filters('wpml_element_type', $post_type);
    $trid = apply_filters('wpml_element_trid', null, $post_id, $element_type);
    if (!$trid) {
      return;
    }
    $translations = apply_filters('wpml_get_element_translations', null, $trid, $element_type);
    if (!is_array($translations)) {
      return;
    }

    $thumbnail_id = get_post_meta($post_id, '_thumbnail_id', true);

    $running = true;
    foreach ($translations as $translation) {
      $translated_id = (int) $translation->element_id;
      if (!$translated_id || $translated_id === (int) $post_id) {
        continue;
      }
      if ($thumbnail_id) {
        update_post_meta($translated_id, '_thumbnail_id', $thumbnail_id);
      } else {
        delete_post_meta($translated_id, '_thumbnail_id');
      }
    }
    $running = false;
  }
}
add_action('added_post_meta', 'beyond_sync_thumbnail_to_translations', 10, 4);
add_action('updated_post_meta', 'beyond_sync_thumbnail_to_translations', 10, 4);
add_action('deleted_post_meta', function ($meta_ids, $post_id, $meta_key) {
  beyond_sync_thumbnail_to_translations(0, $post_id, $meta_key);
}, 10, 3);
