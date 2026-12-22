<?php

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContentType;
use Drupal\Core\Entity\Entity\EntityViewMode;
use Drupal\field\Entity\FieldConfig;
use Drupal\node\Entity\NodeType;

// One-time upgrade for the populated site, before importing the reduced config.
// A clean installation uses the exported config directly.
$map = [
  'cta_banner' => ['rich_text', 'Call to action'],
  'section_heading' => ['rich_text', 'Section heading'],
  'callout' => ['feature_split', 'Callout'],
  'figure' => ['feature_split', 'Figure'],
];
$manager = Drupal::entityTypeManager();
$storage = $manager->getStorage('block_content');
$repo = Drupal::service('entity_display.repository');
$db = Drupal::database();
$empty = ['node' => ['article', 'page'], 'block_content' => ['basic']];
foreach ($empty as $entity => $bundles) {
  foreach ($bundles as $bundle) {
    if (Drupal::entityQuery($entity)->accessCheck(FALSE)->condition('type', $bundle)->count()->execute()) {
      throw new RuntimeException("Unexpected content in $entity.$bundle");
    }
  }
}

// All source fields use the same field storage as their destinations.
foreach ($map as $from => [$to, $label]) {
  if (!BlockContentType::load($from)) {
    continue;
  }
  $form = $repo->getFormDisplay('block_content', $to);
  $original = $repo->getFormDisplay('block_content', $from);
  foreach ($manager->getStorage('field_config')->loadByProperties(['entity_type' => 'block_content', 'bundle' => $from]) as $field) {
    $name = $field->getName();
    if (!FieldConfig::loadByName('block_content', $to, $name)) {
      $values = $field->toArray();
      unset($values['id'], $values['uuid'], $values['dependencies']);
      $values['bundle'] = $to;
      $values['required'] = FALSE;
      FieldConfig::create($values)->save();
      $component = $original->getComponent($name);
      if ($component) {
        $component['weight'] = $name === 'field_intro' ? 3 : 7;
        $form->setComponent($name, $component);
      }
    }
  }
  $form->save();
  $mode = 'block_content.' . $from;
  if (!EntityViewMode::load($mode)) {
    EntityViewMode::create(['id' => $mode, 'targetEntityType' => 'block_content', 'label' => $label])->save();
  }
  $display = $repo->getViewDisplay('block_content', $to, $from);
  foreach ($repo->getViewDisplay('block_content', $from)->getComponents() as $name => $component) {
    $display->setComponent($name, $component);
  }
  $display->enable()->save();
}
FieldConfig::loadByName('block_content', 'rich_text', 'field_copy')->setLabel('Text')->setRequired(FALSE)->save();
BlockContentType::load('rich_text')->set('label', 'Text and links')->save();
BlockContentType::load('feature_split')->set('label', 'Feature and image')->save();
Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();

// Core entity saves cannot change an existing bundle. Reassign only the bundle
// discriminator in shared storage. Keep entity IDs, UUIDs and every revision.
// Compare a snapshot of all stored columns except the discriminator before commit.
$tables = [
  'block_content' => ['id','type'],
  'block_content_field_data' => ['id','type'],
  'block_content_revision' => ['id',NULL],
  'block_content_field_revision' => ['id',NULL],
];
foreach ($storage->getTableMapping()->getTableNames() as $table) {
  if (str_contains($table, '__') && $db->schema()->tableExists($table)) {
    $tables[$table] = ['entity_id', 'bundle'];
  }
}
$snapshot = static function ($ids) use ($tables, $db) {
  $rows = [];
  foreach ($tables as $table => [$key, $column]) {
    foreach ($db->select($table, 'b')->fields('b')->condition($key, $ids, 'IN')->execute() as $row) {
      if ($column) {
        unset($row->{$column});
      }
      $rows[] = $table . serialize($row);
    }
  }
  sort($rows);
  return hash('sha256', serialize($rows));
};
$placements = Block::loadMultiple();
$transaction = $db->startTransaction();
try {
  foreach ($map as $from => [$to]) {
    $records = $storage->loadByProperties(['type' => $from]);
    if (!$records) {
      continue;
    }
    $ids = array_keys($records);
    $before = $snapshot($ids);
    foreach ($tables as $table => [$key, $column]) {
      if ($column) {
        $db->update($table)->fields([$column => $to])->condition($column, $from)->condition($key, $ids, 'IN')->execute();
      }
    }
    $storage->resetCache($ids);
    if ($snapshot($ids) !== $before) {
      throw new RuntimeException("Data changed for $from");
    }
    foreach ($records as $id => $old) {
      $current = $storage->load($id);
      if ($current->bundle() !== $to || $current->uuid() !== $old->uuid()) {
        throw new RuntimeException("Failed to transfer block $id");
      }
      foreach ($old->getFields() as $name => $field) {
        if (str_starts_with($name, 'field_') && $field->getValue() != $current->get($name)->getValue()) {
          throw new RuntimeException("Field mismatch $id.$name");
        }
      }
    }
    print "$from → $to: " . count($ids) . " records verified\n";
  }
}
catch (Throwable $e) {
  $transaction->rollBack();
  throw $e;
}
unset($transaction);
Drupal::service('plugin.manager.block')->clearCachedDefinitions();
foreach ($placements as $placement) {
  foreach ($placement->getDependencies()['content'] ?? [] as $dependency) {
    [, $bundle] = array_pad(explode(':', $dependency), 2, '');
    if (isset($map[$bundle]) && str_starts_with($dependency, 'block_content:')) {
      $settings = $placement->get('settings');
      $settings['view_mode'] = $bundle;
      $placement->set('settings', $settings)->save();
    }
  }
}
if (!getenv('HALL_RETIRE_EMPTY')) {
  return;
}
// Only retire configuration after the move and rendering checks have passed.
foreach (array_keys($map) as $bundle) {
  foreach ($tables as $table => [, $column]) {
    if ($column && $db->select($table, 'b')->condition($column, $bundle)->countQuery()->execute()->fetchField()) {
      throw new RuntimeException("Data remains in $table for $bundle");
    }
  }
  foreach (Block::loadMultiple() as $placement) {
    foreach ($placement->getDependencies()['content'] ?? [] as $dependency) {
      if (str_starts_with($dependency, "block_content:$bundle:")) {
        throw new RuntimeException("Placement still depends on $bundle");
      }
    }
  }
  BlockContentType::load($bundle)?->delete();
}
BlockContentType::load('basic')?->delete();
foreach ($empty['node'] as $bundle) {
  NodeType::load($bundle)?->delete();
}
