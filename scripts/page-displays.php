<?php

use Drupal\views\Entity\View;

// Clone the curated sorting, filters, row modes and pager settings.
foreach (hall_layout_displays() as $name => $map) {
  $view = View::load('hall_' . $name);
  $displays = $view->get('display');
  foreach ($map as $id => [$source, $path]) {
    $display = $displays[$source];
    $display['id'] = $id;
    $display['position'] = $displays[$id]['position'] ?? count($displays);
    $display['display_plugin'] = $path ? 'page' : 'block';
    $display['display_title'] = $path ? 'Page ' . $path : ucfirst($source);
    if ($path) {
      $display['display_options']['path'] = ltrim($path, '/');
      $display['display_options']['defaults']['title'] = FALSE;
      $display['display_options']['title'] = ucfirst(str_replace('-', ' ', basename($path)));
      unset($display['display_options']['block_description']);
    }
    $displays[$id] = $display;
  }
  $view->set('display', $displays)->save();
}
Drupal::service('router.builder')->rebuild();


// Restore display-specific field formatters after cloning list variants.
require __DIR__ . '/homepage-cards.php';
require __DIR__ . '/homepage-events.php';
