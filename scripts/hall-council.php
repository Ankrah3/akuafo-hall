<?php

use Drupal\block\Entity\Block;
use Drupal\field\Entity\FieldConfig;
use Drupal\views\Entity\View;

$view = View::load('hall_people');
$displays = $view->get('display');
$source = $displays['page_3']['display_options'];
$fields = array_intersect_key($source['fields'], array_flip(['field_photo', 'field_image', 'title', 'field_display_name']));
$fields['field_role'] = array_replace($fields['field_display_name'], [
  'id' => 'field_role', 'field' => 'field_role', 'entity_field' => 'field_role',
  'table' => 'paragraph__field_role',
]);
$heading = Block::load('hall_management_hall_council_03');
$title = $heading?->status() ? Drupal::service('entity.repository')->loadEntityByUuid('block_content', $heading->getPlugin()->getDerivativeId())?->field_heading->value : NULL;
foreach (['page_2' => 'Hall Council Members page', 'council' => 'Hall Council Members block'] as $id => $label) {
  $displays[$id]['display_title'] = $label;
  $options = &$displays[$id]['display_options'];
  if (($options['row']['type'] ?? '') !== 'fields') {
    $options['title'] = $title ?: 'Hall Council Members';
    $options['row'] = $source['row'];
    $options['fields'] = $fields;
    foreach (['row', 'style', 'fields', 'title'] as $option) {
      $options['defaults'][$option] = FALSE;
    }
  }
  unset($options);
}
$view->set('display', $displays)->save();
if ($heading?->status()) {
  $heading->disable()->save();
}
FieldConfig::loadByName('node', 'person', 'field_appointments')
  ->setDescription('For Hall Council, choose Hall Council Members and enter the role. For a past Hall Master, choose Past Hall Masters, enter the role and years served, and enable Profile link for a public biography.')->save();
