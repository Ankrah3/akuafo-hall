<?php

use Drupal\field\Entity\FieldConfig;
use Drupal\node\Entity\NodeType;
use Drupal\views\Entity\View;

// Keep all other Person rosters on their existing display settings.
$view = View::load('hall_people');
$displays = $view->get('display');
$fields = [];
foreach (['field_photo', 'field_image', 'title', 'field_display_name', 'field_tenure', 'field_start_year', 'field_end_year', 'field_profile_link'] as $name) {
  $person = in_array($name, ['field_photo', 'title'], TRUE);
  $entity = $person ? 'node' : 'paragraph';
  [$formatter, $settings] = match ($name) {
    'field_photo', 'field_image' => ['media_thumbnail', ['image_style' => 'hall_portrait', 'image_link' => '', 'image_loading' => ['attribute' => 'lazy']]],
    'field_start_year', 'field_end_year' => ['number_integer', ['thousand_separator' => '', 'prefix_suffix' => FALSE]],
    'field_profile_link' => ['boolean', ['format' => 'custom', 'format_custom_true' => '1', 'format_custom_false' => '']],
    default => ['string', ['link_to_entity' => FALSE]],
  };
  $fields[$name] = [
    'id' => $name,
    'table' => $name === 'title' ? 'node_field_data' : $entity . '__' . $name,
    'field' => $name, 'entity_type' => $entity, 'entity_field' => $name,
    'relationship' => $person ? 'none' : 'field_appointments',
    'plugin_id' => 'field', 'label' => '', 'type' => $formatter,
    'settings' => $settings, 'hide_empty' => TRUE,
  ];
}
foreach (['page_3' => 'Past Hall Masters page', 'past' => 'Past Hall Masters block'] as $id => $label) {
  $displays[$id]['display_title'] = $label;
  $options = &$displays[$id]['display_options'];
  foreach (['fields', 'style', 'row'] as $key) {
    $options['defaults'][$key] = FALSE;
  }
  $options['row'] = ['type' => 'fields', 'options' => ['default_field_elements' => FALSE, 'hide_empty' => TRUE]];
  $options['fields'] = $fields;
  unset($options);
}
$view->set('display', $displays)->save();
NodeType::load('person')->set('description', 'Add a Past Hall Master, manager, council member, JCR executive or staff member. Use appointments to list a person in multiple groups.')->save();
FieldConfig::loadByName('node', 'person', 'field_appointments')
  ->setDescription('For a past Hall Master, choose Past Hall Masters, enter the role and years served, and enable Profile link for a public biography.')->save();
FieldConfig::loadByName('paragraph', 'appointment', 'field_tenure')
  ->setDescription('Optional printed date range. Leave blank to use the start and end years for a past Hall Master.')->save();

// Show the dates immediately for a single appointment. Keep long rosters compact.
$form = Drupal::service('entity_display.repository')->getFormDisplay('node', 'person');
$widget = $form->getComponent('field_appointments');
$widget['settings']['closed_mode_threshold'] = 2;
$widget['settings']['title'] = 'Appointment';
$widget['settings']['title_plural'] = 'Appointments';
$form->setComponent('field_appointments', $widget)->save();
