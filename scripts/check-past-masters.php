<?php

use Drupal\node\Entity\Node;
use Drupal\user\Entity\User;
use Drupal\views\Views;

[$shortcut, $group, $displays] = match (TRUE) {
  getenv('HALL_JCR') === '1' => [NULL, 'JCR Executives', ['block_1', 'jcr']],
  getenv('HALL_MANAGEMENT') === '1' => ['hall_management', 'Akuafo Hall Management', ['page_1', 'management']],
  getenv('HALL_COUNCIL') === '1' => ['hall_council', 'Hall Council Members', ['page_2', 'council']],
  default => ['past_hall_master', 'Past Hall Masters', ['page_3', 'past']],
};
$transaction = Drupal::database()->startTransaction();
$editor = User::create(['name' => 'check-master-' . uniqid(), 'status' => 1, 'roles' => ['content_editor']]);
$editor->save();
$switch = Drupal::service('account_switcher');
$switch->switchTo($editor);
try {
  if ($shortcut) {
    Drupal::request()->query->set($shortcut, '1');
  }
  $person = Node::create(['type' => 'person', 'title' => 'Directory test ' . uniqid(), 'status' => 0]);
  if (!$shortcut) {
    // Model adding an appointment on the standard Person form.
    $groups = Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadByProperties([
      'vid' => 'person_group', 'name' => $group,
    ]);
    $person->field_appointments->appendItem(['entity' => Drupal\paragraphs\Entity\Paragraph::create([
      'type' => 'appointment', 'field_group' => reset($groups)->id(),
    ])]);
  }
  $form = Drupal::service('entity.form_builder')->getForm($person);
  $appointment = $form['field_appointments']['widget'][0]['subform'] ?? [];
  if (!isset($appointment['field_role'], $appointment['field_start_year'], $appointment['field_end_year'])) {
    throw new RuntimeException('Appointment years are not expanded.');
  }
  $term = $person->field_appointments->entity;
  if ($shortcut !== 'past_hall_master' && $term) {
    $term->set('field_role', 'Directory test role');
  }
  if (!$person->access('create') || !$term || $term->field_group->entity->label() !== $group
    || ((bool) $term->field_profile_link->value !== in_array($shortcut, ['past_hall_master', 'hall_management'], TRUE)) || !$term->field_role->value || !$person->field_appointments->access('edit')) {
    throw new RuntimeException('Check editor access and appointment.');
  }
  if ($shortcut === 'past_hall_master') {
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
    foreach ($displays as $display) {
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
