<?php

require __DIR__ . '/placement.php';
$links = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/archive-links.json'), TRUE, flags: JSON_THROW_ON_ERROR);
foreach ($links as $name => $link) {
  if (in_array($name, ['news', 'events'], TRUE)) {
    foreach (["hall_more_$name", "hall_return_$name"] as $id) {
      $block = Drupal\block\Entity\Block::load($id);
      if ($block?->status()) {
        $block->disable()->save();
      }
    }
    continue;
  }
  $paths = ["/$name/*"];
  placeHallRegion("hall_more_$name", 'related', "views_block:hall_$name-related", 0, $paths, $link['fields']['heading']);
  if ($name === 'newsletters') {
    $return = Drupal\block\Entity\Block::load('hall_return_newsletters');
    if ($return?->status()) {
      $return->disable()->save();
    }
  }
  else {
    placeHallRegion("hall_return_$name", 'related', 'block_content:' . $link['uuid'], 1, $paths, '', $link['view_mode']);
  }
}
placeHallRegion('hall_officers', 'related', 'views_block:hall_people-staff', 0, ['/management/offices/*'], 'Officers');

foreach (array_keys($links) as $name) {
  $view = Drupal\views\Entity\View::load('hall_' . $name);
  $displays = $view->get('display');
  $displays['related']['display_options']['block_hide_empty'] = TRUE;
  $view->set('display', $displays)->save();
}
