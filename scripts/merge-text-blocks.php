<?php

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContentType;
use Drupal\field\Entity\FieldConfig;
use Drupal\user\Entity\Role;

// Populated sites only. Keep every ID, revision, translation and placement.
$old = 'rich_text';
$new = 'message_spotlight';
$type = BlockContentType::load($old);
if (!$type) {
  return;
}
$storage = Drupal::entityTypeManager()->getStorage('block_content');
$db = Drupal::database();
$repo = Drupal::service('entity_display.repository');
$columns = ['block_content' => 'type', 'block_content_field_data' => 'type'];
foreach ($storage->getTableMapping()->getTableNames() as $table) {
  if (str_contains($table, '__') && $db->schema()->tableExists($table)) {
    $columns[$table] = 'bundle';
  }
}
if (getenv('HALL_RETIRE_EMPTY') === '1') {
  foreach ($columns as $table => $column) {
    if ($db->select($table, 'b')->condition($column, $old)->countQuery()->execute()->fetchField()) {
      throw new RuntimeException("Old block data remains in $table");
    }
  }
  foreach (Block::loadMultiple() as $block) {
    foreach ($block->getDependencies()['content'] ?? [] as $dep) {
      if (str_starts_with($dep, "block_content:$old:")) {
        throw new RuntimeException('Old placement dependency on ' . $block->id());
      }
    }
  }
  $type->delete();
  print "Retired empty Text and links type.\n";
  return;
}

$form = $repo->getFormDisplay('block_content', $new);
foreach (['field_intro', 'field_subheading'] as $name) {
  if (!FieldConfig::loadByName('block_content', $new, $name)) {
    $values = FieldConfig::loadByName('block_content', $old, $name)->toArray();
    unset($values['id'], $values['uuid'], $values['dependencies']);
    $values['bundle'] = $new;
    FieldConfig::create($values)->save();
  }
  // Keep the old subheading flag for archived Organogram revisions.
  if ($name === 'field_intro') {
    $widget = $repo->getFormDisplay('block_content', $old)->getComponent($name);
    $form->setComponent($name, ['weight' => 5] + $widget);
  }
  else {
    $form->removeComponent($name);
  }
}
$form->save();
FieldConfig::loadByName('block_content', $new, 'field_message')
  ->setDescription('Formatted text for this block. Leave empty for a standalone heading.')->save();
Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();
foreach (['cta_banner', 'section_heading'] as $mode) {
  $display = $repo->getViewDisplay('block_content', $new, $mode);
  foreach ($repo->getViewDisplay('block_content', $old, $mode)->getComponents() as $name => $component) {
    $display->setComponent($name === 'field_copy' ? 'field_message' : $name, $component);
  }
  $display->enable()->save();
}
$records = $storage->loadByProperties(['type' => $old]);
if ($records) {
  $ids = array_keys($records);
  $transaction = $db->startTransaction();
  try {
    // Drupal does not support changing a saved entity's bundle via save().
    // Compare all columns after applying the expected field and bundle renames.
    foreach ($columns as $table => $column) {
      $key = $column === 'type' ? 'id' : 'entity_id';
      $read = static fn($t, $bundle) => $db->select($t, 'b')->fields('b')
        ->condition($key, $ids, 'IN')->condition($column, $bundle)->execute()->fetchAll(PDO::FETCH_ASSOC);
      $rows = $read($table, $old);
      if (!$rows) {
        continue;
      }
      $target = str_replace('__field_copy', '__field_message', $table);
      $expected = [];
      foreach ($rows as $row) {
        $row[$column] = $new;
        if ($target !== $table) {
          $row = array_combine(str_replace('field_copy_', 'field_message_', array_keys($row)), $row);
          $db->insert($target)->fields($row)->execute();
        }
        $expected[] = $row;
      }
      $query = $target === $table ? $db->update($table)->fields([$column => $new]) : $db->delete($table);
      $query->condition($key, $ids, 'IN')->condition($column, $old)->execute();
      $actual = $read($target, $new);
      sort($actual);
      sort($expected);
      if ($actual !== $expected) {
        throw new RuntimeException("Data mismatch in $target");
      }
      print "$target: " . count($actual) . " rows verified\n";
    }
    $storage->resetCache($ids);
    foreach ($records as $id => $original) {
      $current = $storage->load($id);
      if ($current->bundle() !== $new || $current->uuid() !== $original->uuid()) {
        throw new RuntimeException("Block mismatch $id");
      }
      foreach ($original->getFields() as $name => $field) {
        if (str_starts_with($name, 'field_') && $field->getValue() != $current->get($name === 'field_copy' ? 'field_message' : $name)->getValue()) {
          throw new RuntimeException("Field mismatch $id.$name");
        }
      }
    }
  }
  catch (Throwable $e) {
    $transaction->rollBack();
    throw $e;
  }
  unset($transaction);
}
Drupal::service('plugin.manager.block')->clearCachedDefinitions();
foreach (Block::loadMultiple() as $block) {
  foreach ($block->getDependencies()['content'] ?? [] as $dep) {
    if (str_starts_with($dep, "block_content:$old:")) {
      $block->save();
    }
  }
}
$field = FieldConfig::loadByName('node', 'landing_page', 'field_blocks');
if ($field) {
  $settings = $field->getSetting('handler_settings');
  unset($settings['target_bundles'][$old]);
  $field->setSetting('handler_settings', $settings)->save();
}
Role::load('content_editor')->revokePermission('create rich_text block content')
  ->revokePermission('edit any rich_text block content')->save();
