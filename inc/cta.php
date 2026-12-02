<?php
// CTA buttons: ACF "Link" field (internal page or external URL) → href (+ target when "Open in a new tab" is ticked)
// Loaded from functions.php and header.php (guarded), so templates never call an undefined function.
if (!function_exists('cta_attrs')) {
  function cta_attrs($link)
  {
    if (!is_array($link) || empty($link['url'])) {
      echo 'href="#"';
      return;
    }
    echo 'href="' . esc_url($link['url']) . '"';
    // PDFs (e.g. the exhibitor kit from the Media Library) download instead of opening
    if (preg_match('/\.pdf$/i', (string) parse_url($link['url'], PHP_URL_PATH))) {
      echo ' download';
      return;
    }
    if (!empty($link['target'])) {
      echo ' target="' . esc_attr($link['target']) . '" rel="noopener"';
    }
  }
}
