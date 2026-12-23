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
$management = getenv('HALL_MANAGEMENT') === '1';
if ($management) {
  $fields['field_profile_link'] = $source['fields']['field_profile_link'];
}
$heading = Block::load($management ? 'hall_management_management_03' : 'hall_management_hall_council_03');
$title = $heading?->status() ? Drupal::service('entity.repository')->loadEntityByUuid('block_content', $heading->getPlugin()->getDerivativeId())?->field_heading->value : NULL;
$targets = $management
  ? ['page_1' => 'Management page', 'management' => 'Management block']
  : ['page_2' => 'Hall Council Members page', 'council' => 'Hall Council Members block'];
foreach ($targets as $id => $label) {
  $displays[$id]['display_title'] = $label;
  $options = &$displays[$id]['display_options'];
  if (($options['row']['type'] ?? '') !== 'fields') {
    $options['title'] = $title ?: ($management ? 'Akuafo Hall Management' : 'Hall Council Members');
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
  ->setDescription('Choose Akuafo Hall Management or Hall Council Members and enter the role. For Past Hall Masters, also enter the years served. Enable Profile link for a public biography on Management or Past Hall Masters.')->save();
