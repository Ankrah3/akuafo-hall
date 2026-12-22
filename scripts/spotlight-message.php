<?php

use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;

$bundle = 'message_spotlight';
if (!FieldStorageConfig::loadByName('block_content', 'field_message')) {
  FieldStorageConfig::create([
    'entity_type' => 'block_content',
    'field_name' => 'field_message',
    'type' => 'text_long',
  ])->save();
}
if (!FieldConfig::loadByName('block_content', $bundle, 'field_message')) {
  FieldConfig::create([
    'entity_type' => 'block_content',
    'bundle' => $bundle,
    'field_name' => 'field_message',
    'label' => 'Message',
    'description' => 'This message appears everywhere this welcome block is placed.',
  ])->save();
}
Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();
$repo = Drupal::service('entity_display.repository');
$repo->getFormDisplay('block_content', $bundle)
  ->setComponent('field_message', ['type' => 'text_textarea', 'weight' => 5, 'settings' => ['rows' => 10]])
  ->setComponent('field_link', ['type' => 'link_default', 'weight' => 6])
  ->save();
$repo->getViewDisplay('block_content', $bundle)
  ->setComponent('field_message', ['type' => 'text_default', 'label' => 'hidden', 'weight' => 4])
  ->save();

// Copy the live formatted value once. Preserve subsequent edits, including clears.
$state = Drupal::state();
foreach (Drupal::entityTypeManager()->getStorage('block_content')->loadByProperties(['type' => $bundle]) as $block) {
  $key = 'hall_layout.message_migrated.' . $block->uuid();
  if ($state->get($key) || !$block->field_message->isEmpty()) {
    continue;
  }
  $person = $block->field_person->entity;
  foreach ($person?->field_appointments->referencedEntities() ?? [] as $appointment) {
    if ($appointment->field_group->target_id == $block->field_group->target_id && !$appointment->field_welcome->isEmpty()) {
      $block->setNewRevision(TRUE);
      $block->set('field_message', $appointment->field_welcome->getValue())->save();
      $state->set($key, TRUE);
      print $block->label() . ' migrated' . PHP_EOL;
      break;
    }
  }
}
