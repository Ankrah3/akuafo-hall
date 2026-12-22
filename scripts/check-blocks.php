<?php

use Drupal\node\Entity\Node;
use Drupal\block_content\Entity\BlockContent;

$data = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR);
foreach (['layout_builder','layout_discovery'] as $module) {
  if (Drupal::moduleHandler()->moduleExists($module)) {
    throw new RuntimeException($module);
  }
}
$pages = $ids = [];
foreach ($data['items'] as $key => $record) {
  if (!isset($record['blocks'])) {
    continue;
  }
  $matches = Drupal::entityTypeManager()->getStorage('node')->loadByProperties(['field_source_key' => "hall:$key"]);
  $node = reset($matches);
  $blocks = $node->field_blocks->referencedEntities();
  if (count($blocks) !== count($record['blocks']) || ($node->hasField('field_sections') && !$node->field_sections->isEmpty())) {
    throw new RuntimeException("Wrong sections for $key");
  }
  foreach ($record['blocks'] as $i => $spec) {
    $block = $blocks[$i];
    $source = $spec['key'];
    if ($block->bundle() !== $spec['type'] || !$block->isReusable() || !$block->isPublished()
      || ($ids[$source] ?? $block->id()) != $block->id()
      || (isset($spec['uuid']) ? $block->uuid() !== $spec['uuid'] : $block->field_source_key->value !== $source)) {
      throw new RuntimeException("Check $source");
    }
    if ($block->bundle() === 'listing') {
      [$view,$mode] = explode('_', $block->field_display->value, 2);
      if (!Drupal::service('plugin.manager.block')->hasDefinition("views_block:hall_$view-$mode")) {
        throw new RuntimeException("Missing display $source");
      }
    }
    if ($block->bundle() === 'hero_slider') {
      foreach ($block->field_slides->referencedEntities() as $slide) {
        if ($slide->getParentEntity()?->uuid() !== $block->uuid()) {
          throw new RuntimeException("Check slide parent " . $slide->id());
        }
      }
    }
    $ids[$source] = $block->id();
  }
  $pages[$key] = count($blocks);
}
print count($pages) . " pages, " . array_sum($pages) . " placements, " . count($ids) . " reusable blocks. ID signature " . hash('sha256', json_encode($ids)) . PHP_EOL;
