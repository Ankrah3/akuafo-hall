<?php

use Drupal\node\Entity\Node;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\user\Entity\User;

// Use a temporary, non-administrative account. Roll back all test writes.
$account = User::create(['name' => 'hall-check', 'status' => 1, 'roles' => ['content_editor']]);
$transaction = Drupal::database()->startTransaction();
$account->save();
$switch = Drupal::service('account_switcher');
$switch->switchTo($account);
try {
  if ($account->hasPermission('administer nodes') || $account->hasPermission('administer site configuration')) {
    throw new RuntimeException('Over-privileged editor');
  }
  foreach (['news','event','newsletter','faq','person','landing_page'] as $bundle) {
    if (!Drupal::entityTypeManager()->getAccessControlHandler('node')->createAccess($bundle, $account)) {
      throw new RuntimeException("Cannot create $bundle");
    }
    $ids = Drupal::entityQuery('node')->accessCheck(TRUE)->condition('type', $bundle)->condition('status', 1)->range(0,1)->execute();
    $original = Node::load(reset($ids));
    $node = Node::create(['type' => $bundle,'title' => $original->label(),'status' => 0]);
    foreach ($original->getFields() as $key => $field) {
      if (str_starts_with($key,'field_') && $key !== 'field_source_key' && !$field->isEmpty()) {
        if (!$node->get($key)->access('edit', $account)) {
          throw new RuntimeException("Cannot edit $bundle.$key");
        }
        if ($field->getFieldDefinition()->getType() === 'entity_reference_revisions') {
          $node->set($key, $bundle === 'landing_page' ? [
            Paragraph::create(['type' => 'page_hero','field_heading' => $node->label()]),
            Paragraph::create(['type' => 'view_embed','field_display' => 'news_latest']),
          ] : [Paragraph::create(['type' => 'appointment','field_role' => $field->entity->field_role->value,'field_group' => $field->entity->field_group->target_id])]);
        }
        else {
          $node->set($key, $field->getValue());
        }
      }
    }
    $violations = $node->validate();
    if (count($violations)) {
      foreach ($violations as $violation) {
        print $bundle . ' ' . $violation->getPropertyPath() . ' ' . $violation->getMessage() . PHP_EOL;
      }
      throw new RuntimeException("Invalid draft $bundle");
    }
    $node->save();
    print "Validated and saved unpublished $bundle inside transaction\n";
  }
}
finally {
  $transaction->rollBack();
  $switch->switchBack();
}
