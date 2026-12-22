<?php

use Drupal\block\Entity\Block;
use Drupal\block_content\Entity\BlockContent;
use Drupal\block_content\Entity\BlockContentType;
use Drupal\user\Entity\Role;

require_once __DIR__ . '/fields.php';

$type = 'homepage_banner';
if (!BlockContentType::load($type)) {
  BlockContentType::create(['id' => $type, 'label' => 'Homepage banner', 'revision' => TRUE])->save();
  hallFields('block_content', $type, 'banner_slides:node/homepage_slide*! interval:integer source_key needs_review:boolean');
  Drupal::service('entity_field.manager')->clearCachedFieldDefinitions();
}
$repo = Drupal::service('entity_display.repository');
$repo->getFormDisplay('block_content', $type)
  ->setComponent('field_banner_slides', [
    'type' => 'inline_entity_form_complex',
    'weight' => 2,
    'settings' => [
      'allow_new' => TRUE,
      'allow_existing' => TRUE,
      'removed_reference' => 'keep',
      'override_labels' => TRUE,
      'label_singular' => 'slide',
      'label_plural' => 'slides',
    ],
  ])
  ->setComponent('field_interval', ['type' => 'number', 'weight' => 3])
  ->setComponent('field_needs_review', ['type' => 'boolean_checkbox', 'weight' => 5])
  ->save();
$repo->getViewDisplay('block_content', $type)
  ->setComponent('field_banner_slides', ['type' => 'entity_reference_entity_view', 'weight' => 3, 'label' => 'hidden', 'settings' => ['view_mode' => 'card']])
  ->removeComponent('field_interval')->save();
Role::load('content_editor')->grantPermission("edit any $type block content")->grantPermission("create $type block content")->save();

$data = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR);
$spec = $data['pages']['/home']['blocks'][0];
$banner = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $spec['uuid']);
if (!$banner) {
  $ids = Drupal::entityQuery('node')->accessCheck(FALSE)->condition('type', 'homepage_slide')
    ->condition('status', 1)->sort('field_weight')->sort('nid')->execute();
  if (!$ids) {
    throw new RuntimeException('No published slides to migrate.');
  }
  $banner = BlockContent::create([
    'type' => $type, 'uuid' => $spec['uuid'], 'reusable' => TRUE,
    'info' => 'Homepage banner', 'field_source_key' => $spec['key'],
    'field_interval' => $spec['fields']['interval'], 'field_banner_slides' => array_values($ids),
  ]);
  $banner->setPublished()->save();
}
$old = Block::load($spec['placement']);
$plugin = 'block_content:' . $banner->uuid();
if ($old->getPluginId() === 'views_block:hall_slides-block_1') {
  $values = $old->toArray();
  $values['plugin'] = $plugin;
  $values['settings'] = ['id' => $plugin, 'label' => 'Homepage banner', 'label_display' => '0', 'view_mode' => 'full'];
  $replacement = Block::create($values);
  $replacement->enforceIsNew(FALSE)->setOriginalId($old->id())->save();
}
elseif ($old->getPluginId() !== $plugin) {
  throw new RuntimeException('Unexpected homepage hero placement.');
}
print $banner->id() . ' banner with ' . count($banner->field_banner_slides) . " slides\n";
