<?php

use Drupal\views\Views;

// Preview the real archive event with a historical cutoff on an unsaved
// executable. Never change the event, published content or stored filters.
$theme = Drupal::service('theme.initialization')->initTheme('hall');
Drupal::theme()->setActiveTheme($theme);
foreach (['hall_news', 'hall_events', 'preview'] as $test) {
  $view = Views::getView($test === 'preview' ? 'hall_events' : $test);
  $view->setDisplay('block_1');
  $handler = $view->display_handler;
  if ($handler->getOption('row')['type'] !== 'fields' || $handler->getOption('pager')['options']['items_per_page'] != 3) {
    throw new RuntimeException("Unexpected row or pager for $test");
  }
  if ($test === 'preview') {
    $filters = $handler->getOption('filters');
    $filters['field_start_value']['value'] = ['type' => 'date', 'value' => '2026-12-09 00:00:00'];
    $handler->setOption('filters', $filters);
  }
  $view->execute();
  $count = count($view->result);
  if ($count > 3 || ($test === 'preview' && !$count)) {
    throw new RuntimeException("Unexpected result count for $test");
  }
  foreach ($view->result as $result) {
    if ($test === 'hall_events' && $result->_entity->field_start->value < gmdate('Y-m-d')) {
      throw new RuntimeException('Expired event on homepage');
    }
  }
  $build = $view->render();
  $html = (string) Drupal::service('renderer')->renderRoot($build);
  print "$test $count records, " . substr_count($html, '<article') . " rendered cards\n";
  if (substr_count($html, '<article') !== $count || substr_count($html, '<h3>') !== $count || ($test === 'preview' && !str_contains($html, 'hall-feed-card__venue'))) {
    throw new RuntimeException("Card rendering failed for $test");
  }
}
