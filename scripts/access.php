<?php

use Drupal\user\Entity\Role;

foreach (['toolbar', 'contextual', 'admin_toolbar'] as $extension) {
  if (!Drupal::moduleHandler()->moduleExists($extension)) {
    throw new RuntimeException("Enable $extension first.");
  }
}
$editor = Role::load('content_editor');
foreach (['access toolbar', 'access contextual links', 'access block library'] as $permission) {
  $editor->grantPermission($permission);
}
foreach (['brand_tagline', 'contact_info', 'enquiry'] as $bundle) {
  $editor->grantPermission("edit any $bundle block content");
}
$editor->save();
foreach ([$editor, Role::load('administrator')] as $role) {
  foreach (['access toolbar', 'access contextual links'] as $permission) {
    if (!$role->hasPermission($permission)) {
      throw new RuntimeException("Missing $permission for " . $role->label());
    }
    print $role->label() . " has $permission\n";
  }
}
