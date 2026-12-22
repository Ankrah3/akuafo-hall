<?php

use Drupal\taxonomy\Entity\Vocabulary;
use Drupal\taxonomy\Entity\Term;

foreach ([
  'person_group' => ['Akuafo Hall Management', 'Hall Council Members', 'Past Hall Masters', 'Officers', 'JCR Executives'],
  'faq_category' => ['Common questions'],
  'news_category' => [],
  'event_type' => [],
  'facility_type' => [],
  'download_category' => [],
] as $vid => $terms) {
  if (!Vocabulary::load($vid)) {
    Vocabulary::create(['vid' => $vid, 'name' => ucfirst(str_replace('_', ' ', $vid))])->save();
  }
  foreach ($terms as $weight => $name) {
    $values = compact('vid', 'name');
    if (!Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties($values)) {
      Term::create($values + ['weight' => $weight])->save();
    }
  }
}
