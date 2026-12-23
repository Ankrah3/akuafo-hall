<?php

use Drupal\block\Entity\Block;
use Drupal\views\Entity\View;

$data = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR);
$ids = [];
if (Drupal::moduleHandler()->moduleExists('layout_builder')) {
  throw new RuntimeException('Unexpected Layout Builder installation');
}
foreach ($data['pages'] as $path => $page) {
  if ($page['type'] === 'page') {
    $node = Drupal::service('entity.repository')->loadEntityByUuid('node', $page['uuid']);
    if (!$node || $node->bundle() !== 'page' || !$node->isPublished() || $node->body->isEmpty()
      || Drupal::service('path_alias.manager')->getPathByAlias($path) !== '/node/' . $node->id()) {
      throw new RuntimeException("Check Basic page at $path");
    }
  }
  if (isset($page['view'])) {
    [$view, $display] = explode('.', $page['view']);
    if (View::load($view)->get('display')[$display]['display_options']['path'] !== ltrim($path, '/')) {
      throw new RuntimeException("Missing page $path");
    }
  }
  foreach ($page['blocks'] as $spec) {
    $block = Block::load($spec['placement']);
    if (!empty($spec['disabled'])) {
      if ($block?->status()) {
        throw new RuntimeException("Unexpected active placement " . $spec['placement']);
      }
      continue;
    }
    $plugin = $spec['type'] === 'view' ? 'views_block:' . $spec['key'] : 'block_content:' . $spec['uuid'];
    if (!$block || !$block->status() || $block->getRegion() !== $spec['region']
      || $block->getPluginId() !== $plugin || !Drupal::service('plugin.manager.block')->hasDefinition($plugin)
      || !in_array($path, explode("\n", $block->getVisibility()['request_path']['pages']))) {
      throw new RuntimeException("Check placement " . $spec['placement']);
    }
    if (isset($spec['view_mode']) && $block->get('settings')['view_mode'] !== $spec['view_mode']) {
      throw new RuntimeException("Wrong view mode for " . $spec['placement']);
    }
    if (isset($spec['uuid'])) {
      $entity = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $spec['uuid']);
      if (!$entity || !$entity->isPublished() || $entity->bundle() !== $spec['type']) {
        throw new RuntimeException("Check block " . $spec['key']);
      }
      $ids[$spec['key']] = $entity->id();
    }
  }
}
if (Drupal::entityQuery('node')->accessCheck(FALSE)->condition('type', 'landing_page')->condition('status', 1)->count()->execute()) {
  throw new RuntimeException('Published landing pages remain');
}
print count($data['pages']) . ' routes checked, ' . count($ids) . ' unique page blocks. ID signature ' . hash('sha256', json_encode($ids)) . PHP_EOL;
