<?php
// TEMPORARY (remove after use): imports the PDFs in assets/import/ into the Media Library.
// Bypasses the PHP upload size limit because the files are copied on the server (sideload), not uploaded.
// Admin only: /wp-admin/?beyond_import_docs=1 → JSON { filename: url | error }.
add_action('admin_init', function () {
  if (empty($_GET['beyond_import_docs']) || !current_user_can('manage_options')) {
    return;
  }
  require_once ABSPATH . 'wp-admin/includes/file.php';
  require_once ABSPATH . 'wp-admin/includes/media.php';
  require_once ABSPATH . 'wp-admin/includes/image.php';
  $result = array();
  foreach (glob(get_template_directory() . '/assets/import/*.pdf') as $file) {
    $name = basename($file);
    $existing = get_posts(array('post_type' => 'attachment', 'name' => sanitize_title(pathinfo($name, PATHINFO_FILENAME)), 'posts_per_page' => 1));
    if ($existing) {
      $result[$name] = wp_get_attachment_url($existing[0]->ID) . ' (already there)';
      continue;
    }
    $tmp = wp_tempnam($name);
    copy($file, $tmp);
    $id = media_handle_sideload(array('name' => $name, 'tmp_name' => $tmp), 0);
    if (is_wp_error($id)) {
      $result[$name] = 'ERROR: ' . $id->get_error_message();
    } else {
      $result[$name] = wp_get_attachment_url($id);
    }
  }
  wp_send_json($result);
});
