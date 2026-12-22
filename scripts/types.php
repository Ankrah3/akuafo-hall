<?php

use Drupal\node\Entity\NodeType;
use Drupal\Core\Entity\Entity\EntityViewMode;
use Drupal\user\Entity\Role;

require __DIR__ . '/fields.php';
if (!EntityViewMode::load('node.card')) {
  EntityViewMode::create(['id' => 'node.card', 'targetEntityType' => 'node', 'label' => 'Card'])->save();
}
$types = [
  'landing_page' => 'summary:string_long',
  'office' => 'image:media/image banner:media/image summary:string_long responsibilities:text_long! weight:integer',
  'person' => 'image:media/image summary:string_long bio:text_long',
  'facility' => 'image:media/image summary:string_long copy:text_long facility_type:taxonomy_term/facility_type weight:integer',
  'news' => 'published:datetime! summary:string_long copy:text_long! image:media/image gallery:media/image* category:taxonomy_term/news_category featured:boolean',
  'event' => 'start:datetime! end:datetime venue summary:string_long copy:text_long image:media/image gallery:media/image* event_type:taxonomy_term/event_type registration:link',
  'announcement' => 'published:datetime! summary:string_long copy:text_long image:media/image display_start:datetime expiry:datetime pin:boolean weight:integer',
  'newsletter' => 'issue:datetime! series summary:string_long copy:text_long image:media/image pdf:media/document!',
  'faq' => 'answer:text_long! category:taxonomy_term/faq_category weight:integer',
  'download' => 'document:media/document! summary:string_long category:taxonomy_term/download_category updated:datetime weight:integer',
];
$role = Role::load('content_editor');
foreach ($types as $id => $fields) {
  if (!NodeType::load($id)) {
    NodeType::create(['type' => $id, 'name' => $id === 'faq' ? 'FAQ' : ucfirst(str_replace('_', ' ', $id)), 'new_revision' => TRUE, 'display_submitted' => FALSE])->save();
  }
  hallFields('node', $id, "$fields source_key needs_review:boolean");
  foreach (['create', 'edit own', 'edit any'] as $operation) {
    $role->grantPermission("$operation $id content");
  }
}
foreach (['image','document'] as $id) {
  hallFields('media', $id, 'source_key needs_review:boolean');
  $role->grantPermission("create $id media")->grantPermission("edit any $id media");
}
$role->revokePermission('administer url aliases')->grantPermission('access media overview')->grantPermission('view media')->grantPermission('use text format basic_html')->save();
