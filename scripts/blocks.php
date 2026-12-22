<?php

use Drupal\block_content\Entity\BlockContent;
use Drupal\block_content\Entity\BlockContentType;

require_once __DIR__ . '/fields.php';
$footer = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/footer.json'), TRUE);
$specs = [
  'contact_info' => 'address:string_long email:email phone map:link needs_review:boolean',
  'brand_tagline' => 'description:string_long motto copyright',
  'enquiry' => 'heading instructions:string_long button contact:block_content/contact_info',
  'social_links' => 'heading',
];
foreach ($specs as $name => $spec) {
  if (!BlockContentType::load($name)) {
    BlockContentType::create(['id' => $name, 'label' => ucfirst(str_replace('_', ' ', $name)), 'revision' => TRUE])->save();
    hallFields('block_content', $name, $spec);
  }
  $uuid = 'ab372d61-dcae-44cc-bf00-8f935a70c10' . array_search($name, array_keys($specs));
  $block = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $uuid)
    ?: BlockContent::create(['type' => $name, 'uuid' => $uuid, 'info' => 'Hall ' . str_replace('_', ' ', $name)]);
  foreach (explode(' ', $spec) as $token) {
    $key = explode(':', $token)[0];
    if (isset($footer[$key])) {
      $block->set('field_' . $key, $footer[$key]);
    }
  }
  if ($name === 'contact_info') {
    $block->set('field_needs_review', 1);
  }
  if ($name === 'social_links') {
    $block->set('field_heading', $footer['connect_heading']);
  }
  $block->save();
  if ($name === 'contact_info') {
    $footer['contact'] = $block->id();
  }
}
