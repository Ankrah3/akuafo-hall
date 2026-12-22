<?php

use Drupal\node\Entity\NodeType;
use Drupal\user\Entity\Role;

require_once __DIR__ . '/fields.php';
if (!NodeType::load('homepage_slide')) {
  NodeType::create(['type' => 'homepage_slide', 'name' => 'Homepage slide', 'new_revision' => TRUE, 'display_submitted' => FALSE])->save();
}
hallFields('node', 'homepage_slide', 'photo:media/image! heading copy:text_long link:link weight:integer source_key needs_review:boolean');
$editor = Role::load('content_editor');
foreach (['create', 'edit own', 'edit any'] as $operation) {
  $editor->grantPermission("$operation homepage_slide content");
}
$editor->save();
