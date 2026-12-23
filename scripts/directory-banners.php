<?php

// Populate only empty image fields on an existing site. Fresh installs use the manifest.
$data = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR);
$banner = static function ($path) use ($data) {
  $spec = $data['pages'][$path]['blocks'][0];
  $block = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $spec['uuid']);
  if ($block?->bundle() !== 'page_hero') {
    throw new RuntimeException("Missing Page hero at $path");
  }
  return $block;
};
$photo = $banner('/management')->field_image->entity;
if (!$photo || !$photo->isPublished()) {
  throw new RuntimeException('Check the Leadership banner photo.');
}
foreach (['/jcr', '/events', '/news', '/newsletters'] as $path) {
  $block = $banner($path);
  if ($block->field_image->isEmpty()) {
    $block->setNewRevision(TRUE);
    $block->set('field_image', $photo)->save();
    print "Updated $path banner\n";
  }
}
