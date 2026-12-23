<?php

use Drupal\node\Entity\Node;
use Drupal\user\Entity\User;
use Drupal\views\Views;

$transaction = Drupal::database()->startTransaction();
$editor = User::create(['name' => 'check-office-' . uniqid(), 'status' => 1, 'roles' => ['content_editor']]);
$editor->save();
$switch = Drupal::service('account_switcher');
$switch->switchTo($editor);
try {
  $office = Node::create([
    'type' => 'office',
    'title' => 'Office test ' . uniqid(),
    'field_summary' => 'Directory summary',
    'field_responsibilities' => ['value' => 'Office responsibilities', 'format' => 'basic_html'],
    'status' => 0,
  ]);
  $form = Drupal::service('entity.form_builder')->getForm($office);
  if (!$office->access('create') || !isset($form['field_summary'], $form['field_photo'], $form['field_responsibilities']) || count($office->validate())) {
    throw new RuntimeException('Check Office creation and required fields.');
  }
  $displays = ['page_1', 'all'];
  $office->save();
  foreach ([FALSE, TRUE] as $published) {
    if ($published) {
      $office->setPublished()->save();
    }
    foreach ($displays as $display) {
      $view = Views::getView('hall_offices');
      $view->setDisplay($display);
      $view->preExecute();
      $view->execute();
      $matches = array_filter($view->result, fn($row) => $row->_entity->id() == $office->id());
      if (count($matches) !== (int) $published || array_diff(['field_photo', 'title', 'field_summary', 'view_node'], array_keys($view->field))) {
        throw new RuntimeException("Check $display results for this editor.");
      }
      print "$display: " . count($matches) . " test rows, " . count($view->result) . " total\n";
    }
  }
}
finally {
  $transaction->rollBack();
  $switch->switchBack();
}
