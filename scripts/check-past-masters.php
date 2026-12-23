<?php

use Drupal\node\Entity\Node;
use Drupal\user\Entity\User;
use Drupal\views\Views;

$council = getenv('HALL_COUNCIL') === '1';
$transaction = Drupal::database()->startTransaction();
$editor = User::create(['name' => 'check-master-' . uniqid(), 'status' => 1, 'roles' => ['content_editor']]);
$editor->save();
$switch = Drupal::service('account_switcher');
$switch->switchTo($editor);
try {
  Drupal::request()->query->set($council ? 'hall_council' : 'past_hall_master', '1');
  $person = Node::create(['type' => 'person', 'title' => 'Directory test ' . uniqid(), 'status' => 0]);
  $form = Drupal::service('entity.form_builder')->getForm($person);
  $appointment = $form['field_appointments']['widget'][0]['subform'] ?? [];
  if (!isset($appointment['field_role'], $appointment['field_start_year'], $appointment['field_end_year'])) {
    throw new RuntimeException('Appointment years are not expanded.');
  }
  $term = $person->field_appointments->entity;
  if ($council && $term) {
    $term->set('field_role', 'Council test role');
  }
  if (!$person->access('create') || !$term || $term->field_group->entity->label() !== ($council ? 'Hall Council Members' : 'Past Hall Masters')
    || (!$council && !$term->field_profile_link->value) || !$term->field_role->value || !$person->field_appointments->access('edit')) {
    throw new RuntimeException('Check editor access and prefilled appointment.');
  }
  if (!$council) {
    $term->set('field_start_year', 2000)->set('field_end_year', 2001);
  }
  if (count($person->validate())) {
    throw new RuntimeException('Cannot save Person draft.');
  }
  $person->save();
  foreach ([FALSE, TRUE] as $published) {
    if ($published) {
      $person->setPublished()->save();
    }
    foreach (($council ? ['page_2', 'council'] : ['page_3', 'past']) as $display) {
      $view = Views::getView('hall_people');
      $view->setDisplay($display);
      $view->preExecute();
      $view->execute();
      $matches = array_filter($view->result, fn($row) => $row->_entity->id() == $person->id());
      if (count($matches) !== (int) $published || !$view->field) {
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
