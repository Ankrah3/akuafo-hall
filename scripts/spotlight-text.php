<?php

use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;

$bundle = 'message_spotlight';
$repo = Drupal::service('entity_display.repository');
$form = $repo->getFormDisplay('block_content', $bundle);
$view = $repo->getViewDisplay('block_content', $bundle);
foreach (['field_person_name' => 'Person', 'field_leadership_role' => 'Leadership role', 'field_image' => 'Portrait'] as $name => $label) {
  $image = $name === 'field_image';
  if (!$image && !FieldStorageConfig::loadByName('block_content', $name)) {
    FieldStorageConfig::create(['entity_type' => 'block_content', 'field_name' => $name, 'type' => 'string'])->save();
  }
  if (!FieldConfig::loadByName('block_content', $bundle, $name)) {
    FieldConfig::create([
      'entity_type' => 'block_content', 'bundle' => $bundle,
      'field_name' => $name, 'label' => $label, 'required' => FALSE,
      'settings' => $image ? ['handler' => 'default:media', 'handler_settings' => ['target_bundles' => ['image' => 'image']]] : [],
    ])->save();
  }
  $weight = match ($name) {
    'field_person_name' => 3,
    'field_leadership_role' => 4,
    default => 5,
  };
  $form->setComponent($name, ['type' => $image ? 'media_library_widget' : 'string_textfield', 'weight' => $weight]);
  $view->setComponent($name, [
    'type' => $image ? 'media_thumbnail' : 'string', 'label' => 'hidden', 'weight' => $weight,
    'settings' => $image ? ['image_style' => 'hall_portrait', 'image_link' => ''] : [],
  ]);
}
// Retain reference data for earlier revisions without requiring a directory entry.
foreach (['field_person' => 'Previous person reference', 'field_group' => 'Previous group reference'] as $name => $label) {
  FieldConfig::loadByName('block_content', $bundle, $name)->setLabel($label)->setRequired(FALSE)->save();
  $form->removeComponent($name);
  $view->removeComponent($name);
}
foreach (['field_message' => 6, 'field_link' => 7, 'field_needs_review' => 8] as $name => $weight) {
  $component = $form->getComponent($name);
  $component['weight'] = $weight;
  $form->setComponent($name, $component);
}
$form->save();
$view->save();
Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();
$storage = Drupal::entityTypeManager()->getStorage('block_content');
foreach ($storage->loadByProperties(['type' => $bundle]) as $block) {
  if ($block->field_person->isEmpty() || !$block->field_person_name->isEmpty() || !$block->field_leadership_role->isEmpty()) {
    continue;
  }
  $person = $block->field_person->entity;
  foreach ($person?->field_appointments->referencedEntities() ?? [] as $appointment) {
    if ($appointment->field_group->target_id == $block->field_group->target_id) {
      $block->set('field_person_name', $appointment->field_display_name->value ?: $person->label());
      $block->set('field_leadership_role', $appointment->field_role->value);
      $block->set('field_image', $appointment->field_image->target_id ?: $person->field_photo->target_id);
      $block->setNewRevision(TRUE);
      $block->save();
      print "Migrated spotlight " . $block->id() . PHP_EOL;
      continue 2;
    }
  }
  throw new RuntimeException('No matching appointment for block ' . $block->id());
}
