<?php

use Drupal\block_content\Entity\BlockContentType;
use Drupal\user\Entity\Role;

require_once __DIR__ . '/fields.php';
$editor = Role::load('content_editor');
$specs = [
  'hero_slider' => 'slides:paragraph/hero_slide*! interval:integer',
  'page_hero' => 'heading intro:string_long image:media/image link:link',
  'cta_banner' => 'heading:string! copy:text_long link:link',
  'feature_split' => 'heading copy:text_long image:media/image image_left:boolean badge link:link',
  'callout' => 'heading badge copy:text_long',
  'section_heading' => 'heading:string! intro:string_long link:link',
  'rich_text' => 'heading subheading:boolean copy:text_long!',
  'figure' => 'image:media/image! caption:string_long copy:text_long',
  'message_spotlight' => 'heading person:node/person! group:taxonomy_term/person_group! message:text_long link:link',
  'listing' => 'display:list_string! heading intro:string_long link:link category:taxonomy_term/news_category,faq_category,download_category interval:integer',
  'social_links' => 'heading',
];
foreach ($specs as $id => $spec) {
  if (!BlockContentType::load($id)) {
    BlockContentType::create(['id' => $id, 'label' => ucfirst(str_replace('_', ' ', $id)), 'revision' => TRUE])->save();
  }
  hallFields('block_content', $id, "$spec source_key needs_review:boolean");
  $editor->grantPermission("create $id block content")->grantPermission("edit any $id block content");
}
$editor->save();
$allowed = implode(',', array_keys($specs)) . ',contact_info,enquiry';
hallFields('node', 'landing_page', "summary:string_long blocks:block_content/$allowed* needs_review:boolean");
$repo = Drupal::service('entity_display.repository');
foreach (['default', 'full', 'teaser', 'card'] as $mode) {
  $display = $repo->getViewDisplay('node', 'landing_page', $mode);
  if (in_array($mode, ['default', 'full'])) {
    $display->setComponent('field_blocks', ['type' => 'hall_blocks', 'label' => 'hidden', 'settings' => [], 'weight' => 1]);
    $display->removeComponent('field_summary');
  }
  else {
    $display->removeComponent('field_blocks');
  }
  $display->save();
}
