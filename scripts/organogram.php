<?php

use Drupal\Component\Utility\Html;
use Drupal\node\Entity\Node;
use Drupal\pathauto\PathautoState;

// Seed a single editor-owned Basic page. Preserve later edits on every import.
(function () {
  $path = '/management/organogram';
  $page = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR)['pages'][$path];
  $node = Drupal::service('entity.repository')->loadEntityByUuid('node', $page['uuid']);
  if (!$node) {
    $manager = Drupal::entityTypeManager();
    if ($manager->getStorage('path_alias')->loadByProperties(['alias' => $path])) {
      throw new RuntimeException("Existing alias at $path");
    }
    $media = $manager->getStorage('media')->loadByProperties(['field_source_key' => substr($page['fields']['image'], 6)]);
    if (count($media) !== 1 || !($file = reset($media)->field_media_image->entity)) {
      throw new RuntimeException('Missing or ambiguous Organogram diagram.');
    }
    $image = sprintf('<img src="%s" data-entity-type="file" data-entity-uuid="%s" alt="Akuafo Hall leadership and reporting structure, described below.">',
      Html::escape($file->createFileUrl()), $file->uuid());
    $body = str_replace('{{ diagram }}', $image, $page['fields']['body']);
    $node = Node::create([
      'type' => 'page', 'uuid' => $page['uuid'], 'title' => $page['title'],
      'status' => 1, 'promote' => 0, 'langcode' => 'en',
      'body' => ['value' => $body, 'format' => 'basic_html'],
      'path' => ['alias' => $path, 'pathauto' => PathautoState::SKIP],
    ]);
    $node->save();
  }
  if ($node->bundle() !== 'page' || $node->body->isEmpty()) {
    throw new RuntimeException('Check existing Organogram page.');
  }
  print 'Organogram Basic page ' . $node->id() . PHP_EOL;
})();
