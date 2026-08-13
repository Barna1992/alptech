<?php
// Tema statico: gli asset sono referenziati direttamente nei template.
// Favicon del sito
add_action('wp_head', function () {
  echo '<link rel="icon" type="image/png" href="' . esc_url(get_template_directory_uri() . '/assets/img/favicon-48.png') . '">' . "\n";
});
