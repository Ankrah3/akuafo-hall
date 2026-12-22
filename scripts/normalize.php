<?php

// Persist defaults that Drupal otherwise applies on the first config import.
foreach ([
  'entity_form_display' => ['node.article.default', 'node.page.default', 'user.user.default'],
  'entity_view_display' => ['media.audio.media_library','media.remote_video.media_library','media.video.media_library','user.user.compact','user.user.default'],
  'view' => ['redirect'],
] as $type => $ids) {
  $storage = Drupal::entityTypeManager()->getStorage($type);
  foreach ($storage->loadMultiple($ids) as $item) {
    $item->save();
  }
}
if (!Drupal::moduleHandler()->moduleExists('standard')) {
  Drupal::configFactory()->getEditable('core.menu.static_menu_link_overrides')->clear('definitions.standard__front_page')->save();
}

