<?php

use Drupal\views\Views;

$theme = Drupal::service('theme.initialization')->initTheme('hall');
Drupal::theme()->setActiveTheme($theme);
foreach (['hall_news', 'hall_events', 'hall_newsletters'] as $test) {
  $view = Views::getView($test);
  $view->setDisplay('block_1');
  $handler = $view->display_handler;
  if ($handler->getOption('row')['type'] !== 'fields' || $handler->getOption('pager')['options']['items_per_page'] != 3) {
    throw new RuntimeException("Unexpected row or pager for $test");
  }
  $view->execute();
  $count = count($view->result);
  if ($count > 3) {
    throw new RuntimeException("Unexpected result count for $test");
  }
  if ($test !== 'hall_news') {
    $listing = Views::getView($test);
    $listing->setDisplay('page_1');
    $listing->execute();
    if (array_column($view->result, 'nid') !== array_slice(array_column($listing->result, 'nid'), 0, 3)) {
      throw new RuntimeException("Homepage $test cards differ from the listing");
    }
  }
  $build = $view->render();
  $html = (string) Drupal::service('renderer')->renderRoot($build);
  print "$test $count records, " . substr_count($html, '<article') . " rendered cards\n";
  if (substr_count($html, '<article') !== $count || substr_count($html, '<h3>') !== $count) {
    throw new RuntimeException("Card rendering failed for $test");
  }
}
