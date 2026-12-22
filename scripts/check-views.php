<?php

use Drupal\views\Views;

$groups = ['management' => 'Akuafo Hall Management','past' => 'Past Hall Masters','jcr' => 'JCR Executives','council' => 'Hall Council Members','staff' => 'Officers'];
foreach (Drupal\views\Entity\View::loadMultiple() as $id => $view) {
  if (!str_starts_with($id,'hall_')) {
    continue;
  }
  foreach ($view->get('display') as $display => $config) {
    if ($display === 'default') {
      continue;
    }
    $mode = hall_layout_mode($view, $display);
    $args = [];
    if ($id === 'hall_people') {
      $terms = Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties(['vid' => 'person_group','name' => $groups[$mode]]);
      $args[] = reset($terms)->id();
      if ($display === 'staff') {
        $args[] = current(Drupal::entityQuery('node')->accessCheck(FALSE)->condition('field_source_key', 'hall:91')->execute());
      }
    }
    if ($display === 'related') {
      $args[] = ['hall_news' => 45,'hall_events' => 49,'hall_newsletters' => 78,'hall_announcements' => 79,'hall_facilities' => 34][$id];
    }
    $v = Views::getView($id);
    $v->setDisplay($display);
    $v->setArguments($args);
    $v->execute();
    echo "$id.$display " . count($v->result) . ' ' . implode(',',array_column($v->result,'nid')) . PHP_EOL;
  }
}
