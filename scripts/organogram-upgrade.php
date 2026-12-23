<?php

use Drupal\block\Entity\Block;
use Drupal\user\Entity\Role;

require __DIR__ . '/organogram.php';
$path = '/management/organogram';
$alias = Drupal::service('path_alias.manager');
$alias->cacheClear();
$node = Drupal::service('entity.repository')->loadEntityByUuid('node', '9cf5e258-b45f-490c-9ee7-b8937ced8236');
if ($alias->getPathByAlias($path) !== '/node/' . $node->id() || !str_contains($node->body->value, 'data-entity-uuid')) {
  throw new RuntimeException('Check the page alias and diagram before retiring placements.');
}
$repo = Drupal::service('entity.repository');
for ($i = 2; $i <= 11; $i++) {
  $placement = Block::load(sprintf('hall_management_organogram_%02d', $i));
  if (!$placement) {
    continue;
  }
  $block = $repo->loadEntityByUuid('block_content', $placement->getPlugin()->getDerivativeId());
  if (!$block || !str_starts_with($block->field_source_key->value, $path . '/') || $placement->getVisibility()['request_path']['pages'] !== $path) {
    throw new RuntimeException('Unexpected block on ' . $placement->id());
  }
  if ($block->isPublished()) {
    $block->setNewRevision(TRUE);
    $block->setUnpublished()->save();
  }
  $placement->delete();
}
Role::load('content_editor')->grantPermission('edit hall organogram')->save();
// Resolve the existing menu item against the node alias after retiring the route.
foreach (Drupal::entityTypeManager()->getStorage('menu_link_content')->loadByProperties(['menu_name' => 'leadership']) as $item) {
  if ($item->link->uri === 'internal:' . $path) {
    $item->save();
  }
}
Drupal::service('plugin.manager.menu.link')->rebuild();
