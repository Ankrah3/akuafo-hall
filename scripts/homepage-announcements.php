<?php

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContent;
use Drupal\block_content\Entity\BlockContentType;
use Drupal\field\Entity\FieldConfig;
use Drupal\user\Entity\Role;

require_once __DIR__ . '/fields.php';

$type = 'homepage_announcements';
if (!BlockContentType::load($type)) {
  BlockContentType::create(['id' => $type, 'label' => 'Homepage announcements', 'revision' => TRUE])->save();
}
hallFields('block_content', $type, 'announcements:node/announcement* interval:integer source_key needs_review:boolean');
Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();
FieldConfig::loadByName('block_content', $type, 'field_announcements')
  ->setDescription('Drag notices into homepage order. Published notices appear during their display window. Removing a notice here keeps it in the archive.')->save();
FieldConfig::loadByName('node', 'announcement', 'field_pin')
  ->setDescription('Used only by the pinned announcements View. Select homepage notices in the Homepage announcements block.')->save();
$repo = Drupal::service('entity_display.repository');
$repo->getFormDisplay('block_content', $type)
  ->setComponent('field_announcements', [
    'type' => 'inline_entity_form_complex', 'weight' => 2,
    'settings' => [
      'allow_new' => TRUE, 'allow_existing' => TRUE, 'removed_reference' => 'keep',
      'override_labels' => TRUE, 'label_singular' => 'announcement', 'label_plural' => 'announcements',
    ],
  ])->save();
$repo->getViewDisplay('block_content', $type)
  ->setComponent('field_announcements', [
    'type' => 'entity_reference_entity_view', 'label' => 'hidden', 'settings' => ['view_mode' => 'card'],
  ])->removeComponent('field_interval')->save();
Role::load('content_editor')->grantPermission("edit any $type block content")->grantPermission("create $type block content")->save();

$data = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR);
$spec = array_column($data['pages']['/home']['blocks'], NULL, 'type')[$type];
$block = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $spec['uuid']);
if (!$block) {
  $ids = Drupal::entityQuery('node')->accessCheck(FALSE)->condition('type', 'announcement')
    ->condition('field_pin', 1)->sort('field_weight')->sort('field_published', 'DESC')->sort('nid')->execute();
  $block = BlockContent::create([
    'type' => $type, 'uuid' => $spec['uuid'], 'reusable' => TRUE,
    'info' => 'Homepage announcements', 'field_source_key' => $spec['key'],
    'field_interval' => $spec['fields']['interval'], 'field_announcements' => array_values($ids),
  ]);
  $block->setPublished()->save();
}
$old = Block::load($spec['placement']);
$plugin = 'block_content:' . $block->uuid();
if ($old->getPluginId() === 'views_block:hall_announcements-block_1') {
  $values = $old->toArray();
  $values['plugin'] = $plugin;
  $values['settings'] = ['id' => $plugin, 'label' => 'Homepage announcements', 'label_display' => '0', 'view_mode' => 'full'];
  Block::create($values)->enforceIsNew(FALSE)->setOriginalId($old->id())->save();
}
elseif ($old->getPluginId() !== $plugin) {
  throw new RuntimeException('Unexpected homepage announcements placement.');
}
print $block->id() . ' block with ' . count($block->field_announcements) . " announcements\n";
