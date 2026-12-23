<?php

use Drupal\block_content\Entity\BlockContent;
use Drupal\field\Entity\FieldConfig;

$spec = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR)['pages']['/management/hall-council']['blocks'][1];
$old_id = '0140acd8-98ce-4aea-9754-415e44c24209';
$repo = Drupal::service('entity.repository');
$old = $repo->loadEntityByUuid('block_content', $old_id);
$spotlight = $repo->loadEntityByUuid('block_content', $spec['uuid']);
$config = Drupal::configFactory()->getEditable('block.block.' . $spec['placement']);
$plugin = 'block_content:' . $spec['uuid'];
if (!in_array($config->get('plugin'), ['block_content:' . $old_id, $plugin], TRUE)) {
  throw new RuntimeException('Unexpected Council intro placement.');
}
foreach (['field_person_name', 'field_leadership_role'] as $field) {
  $definition = FieldConfig::loadByName('block_content', 'message_spotlight', $field);
  if ($definition->isRequired()) {
    $definition->setRequired(FALSE)->save();
  }
}
Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();
if (!$spotlight) {
  if (!$old || !$old->field_intro->isEmpty() || !$old->field_link->isEmpty()) {
    throw new RuntimeException('Review the existing Council introduction before migration.');
  }
  $spotlight = BlockContent::create([
    'type' => 'message_spotlight', 'uuid' => $spec['uuid'], 'reusable' => TRUE,
    'info' => $old->field_heading->value . ' — ' . $spec['key'],
    'field_heading' => $old->field_heading->getValue(),
    'field_message' => $old->field_copy->getValue(),
    'field_needs_review' => $old->field_needs_review->getValue(),
    'field_source_key' => $spec['key'],
  ]);
  $spotlight->setPublished()->save();
  Drupal::service('plugin.manager.block')->clearCachedDefinitions();
}
if ($spotlight->bundle() !== 'message_spotlight' || !$spotlight->isPublished()) {
  throw new RuntimeException('Verify the new Council spotlight before switching the placement.');
}
if ($config->get('plugin') !== $plugin) {
  $config->set('plugin', $plugin)->set('settings.id', $plugin)
    ->set('dependencies.content', ['block_content:message_spotlight:' . $spec['uuid']])->save();
}
if ($old?->isPublished()) {
  $old->setNewRevision(TRUE);
  $old->setUnpublished()->save();
}
print "Hall Council spotlight " . $spotlight->id() . PHP_EOL;
