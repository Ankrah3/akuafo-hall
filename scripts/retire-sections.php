<?php

use Drupal\block_content\Entity\BlockContentType;
use Drupal\node\Entity\NodeType;
use Drupal\user\Entity\Role;

// Preserve pre-migration revisions, but retire the editing and rendering paths.
if (Drupal::entityQuery('node')->accessCheck(FALSE)->condition('type', 'landing_page')->condition('status', 1)->count()->execute()) {
  throw new RuntimeException('Published landing pages remain.');
}
$repo = Drupal::service('entity_display.repository');
$repo->getFormDisplay('node', 'landing_page')->removeComponent('field_sections')->removeComponent('field_blocks')->save();
foreach (['default','full','teaser','card'] as $mode) {
  $repo->getViewDisplay('node', 'landing_page', $mode)->removeComponent('field_sections')->removeComponent('field_blocks')->save();
}
NodeType::load('landing_page')->set('name', 'Legacy landing archive')->save();
$role = Role::load('content_editor');
foreach (['listing','hero_slider'] as $type) {
  BlockContentType::load($type)->set('label', 'Legacy ' . str_replace('_',' ', $type))->save();
  $role->revokePermission("create $type block content")->revokePermission("edit any $type block content");
  $storage = Drupal::entityTypeManager()->getStorage('block_content');
  foreach ($storage->loadByProperties(['type' => $type]) as $block) {
    if ($block->isPublished() && str_starts_with($block->field_source_key->value ?? '', '/')) {
      $block->setNewRevision(TRUE);
      $block->setUnpublished()->save();
    }
  }
}
$role->save();

