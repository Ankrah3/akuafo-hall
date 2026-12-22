<?php

use Drupal\views\Entity\View;

// Override only the two displays placed in the homepage regions.
function hallCardField(string $name, string $formatter, array $settings = []): array {
  return [
    'id' => $name,
    'table' => $name === 'title' ? 'node_field_data' : 'node__' . $name,
    'field' => $name,
    'relationship' => 'none',
    'entity_type' => 'node',
    'entity_field' => $name,
    'plugin_id' => 'field',
    'label' => '',
    'type' => $formatter,
    'settings' => $settings,
    'hide_empty' => TRUE,
  ];
}

foreach (['hall_news', 'hall_events'] as $id) {
  $view = View::load($id);
  $displays = $view->get('display');
  $options = &$displays['block_1']['display_options'];
  $options['defaults']['row'] = FALSE;
  $options['defaults']['fields'] = FALSE;
  $options['defaults']['style'] = FALSE;
  $options['row'] = ['type' => 'fields', 'options' => ['default_field_elements' => FALSE, 'hide_empty' => TRUE]];
  $options['pager'] = ['type' => 'some', 'options' => ['items_per_page' => 3, 'offset' => 0]];
  $options['block_hide_empty'] = TRUE;
  $fields = ['field_photo' => hallCardField('field_photo', 'media_thumbnail', [
    'image_style' => 'hall_card', 'image_link' => '', 'image_loading' => ['attribute' => 'lazy'],
  ])];
  $date = $id === 'hall_news' ? 'field_published' : 'field_start';
  $fields[$date] = hallCardField($date, 'datetime_custom', [
    'date_format' => $id === 'hall_news' ? 'j F Y' : 'j F Y · g:i a',
    'timezone_override' => 'Africa/Accra',
  ]);
  if ($id === 'hall_events') {
    $fields['field_venue'] = hallCardField('field_venue', 'string');
  }
  $fields['title'] = hallCardField('title', 'string', ['link_to_entity' => TRUE]);
  foreach (['field_summary' => 'basic_string', 'field_copy' => 'text_default'] as $name => $formatter) {
    $fields[$name] = hallCardField($name, $formatter);
    $fields[$name]['alter'] = [
      'strip_tags' => TRUE, 'trim' => TRUE, 'max_length' => 155,
      'word_boundary' => TRUE, 'ellipsis' => TRUE, 'html' => FALSE,
    ];
  }
  $options['fields'] = $fields;
  unset($options);
  $view->set('display', $displays)->save();
}
