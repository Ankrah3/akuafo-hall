<?php

use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\File\FileExists;
use Drupal\media\Entity\Media;
use Drupal\node\Entity\Node;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\path_alias\Entity\PathAlias;
use Drupal\pathauto\PathautoState;


$data = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR);
$refs = [];

function matchHallRecord($type, $properties) {
  $matches = Drupal::entityTypeManager()->getStorage($type)->loadByProperties($properties);
  if (count($matches) > 1) {
    throw new RuntimeException("Ambiguous $type match: " . json_encode($properties));
  }
  return reset($matches);
}

function applyHallFields($entity, array $fields, array $refs) {
  foreach ($fields as $key => $value) {
    $name = 'field_' . $key;
    $field = $entity->get($name);
    $type = $field->getFieldDefinition()->getType();
    if ($type === 'entity_reference_revisions') {
      $previous = $field->referencedEntities();
      $rows = [];
      foreach ($value as $index => $spec) {
        $p = $previous[$index] ?? NULL;
        if (!$p || $p->bundle() !== $spec['type']) {
          $p = Paragraph::create(['type' => $spec['type']]);
        }
        applyHallFields($p, $spec['fields'], $refs);
        $p->setNeedsSave(TRUE);
        $rows[] = ['entity' => $p];
      }
      $value = $rows;
    }
    elseif ($type === 'entity_reference' && $value !== NULL) {
      $value = array_map(static function ($ref) use ($refs) {
        if (str_starts_with($ref, 'term:')) {
          $term = matchHallRecord('taxonomy_term', ['name' => substr($ref, 5), 'vid' => $ref === 'term:Common questions' ? 'faq_category' : 'person_group']);
          return $term->id();
        }
        return $refs[$ref] ?? throw new RuntimeException("Unknown reference $ref");
      }, (array) $value);
    }
    elseif ($type === 'text_long' && $value) {
      $value = ['value' => $value, 'format' => 'basic_html'];
    }
    $entity->set($name, $value);
  }
}

require __DIR__ . '/import-blocks.php';
$links = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/archive-links.json'), TRUE, flags: JSON_THROW_ON_ERROR);
$pages = $data['pages'] + ['return' => ['blocks' => $links, 'fields' => ['needs_review' => 0]]];
if (getenv('HALL_HEADINGS')) {
  importHallBlocks($pages, [], TRUE);
  return;
}
require __DIR__ . '/terms.php';
require __DIR__ . '/blocks.php';
foreach ($data['items'] as $key => $record) {
  if (isset($record['nid']) && ($existing = Node::load($record['nid'])) && $existing->field_source_key->value !== "hall:$key") {
    throw new RuntimeException("Occupied legacy node ID $key");
  }
}
$dir = 'public://hall';
Drupal::service('file_system')->prepareDirectory($dir, FileSystemInterface::CREATE_DIRECTORY);
foreach ($data['media'] as $hash => $asset) {
  $folder = ($asset['source'] ?? '') === 'assets-raw' ? 'assets-raw' : 'reference-site/akuafo-hall.vercel.app';
  $source = __DIR__ . '/../docs/' . $folder . $asset['path'];
  if (hash_file('sha256', $source) !== $hash) {
    throw new RuntimeException("Changed source $source");
  }
  $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));
  $uri = $dir . '/' . $hash . '.' . $ext;
  $file = matchHallRecord('file', ['uri' => $uri]);
  if (!$file || !file_exists($uri)) {
    $file = Drupal::service('file.repository')->writeData(file_get_contents($source), $uri, FileExists::Replace);
  }
  $type = $ext === 'pdf' ? 'document' : 'image';
  $media = matchHallRecord('media', ['field_source_key' => $hash]) ?: Media::create(['bundle' => $type]);
  $media->set('field_source_key', $hash)->set('field_needs_review', $asset['review']);
  $media->setName($asset['alt'] ?: basename($source));
  $media->set('field_media_' . $type, ['target_id' => $file->id()] + ($type === 'image' ? ['alt' => $asset['alt']] : []));
  $media->setPublished()->save();
  $refs["media:$hash"] = $media->id();
}
print count($refs) . " Media records\n";

$paths = [];
foreach ($data['items'] as $key => $record) {
  $node = matchHallRecord('node', ['field_source_key' => "hall:$key"]);
  if (!$node) {
    $node = Node::create(['type' => $record['type'], 'field_source_key' => "hall:$key", 'promote' => 0]);
    if (isset($record['nid'])) {
      $node->set('nid', $record['nid'])->enforceIsNew();
    }
  }
  $node->setTitle($record['title'])->setPublished();
  if (isset($record['created'])) {
    $node->setCreatedTime($record['created']);
  }
  applyHallFields($node, $record['fields'], $refs);
  $node->path->pathauto = PathautoState::SKIP;
  $node->save();
  $refs["node:$key"] = $node->id();
  if ($record['path']) {
    $paths[$record['path']] = '/node/' . $node->id();
  }
}
require __DIR__ . '/organogram.php';
importHallBlocks($pages, $refs);
foreach ($data['aliases'] as $alias => $primary) {
  $paths[$alias] = $primary;
}
foreach (array_reverse($paths, TRUE) as $alias => $path) {
  $old = matchHallRecord('path_alias', ['alias' => $alias]);
  if ($old && $old->getPath() !== $path) {
    throw new RuntimeException("Alias conflict at $alias");
  }
  if (!$old) {
    PathAlias::create(compact('path', 'alias') + ['langcode' => 'en'])->save();
  }
}
Drupal::service('path_alias.manager')->cacheClear();
Drupal::configFactory()->getEditable('system.site')->set('page.front','/home')->set('page.404','/page-not-found')->save();

require __DIR__ . '/menus.php';
foreach (['node','media','file','paragraph','taxonomy_term','block_content','menu_link_content','path_alias'] as $type) {
  print "$type " . Drupal::entityQuery($type)->accessCheck(FALSE)->count()->execute() . PHP_EOL;
}
