<?php

use Drupal\views\Entity\View;

// Override only the displays placed in the homepage regions.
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

foreach (['hall_news', 'hall_events', 'hall_newsletters', 'hall_facilities'] as $id) {
  $facilities = $id === 'hall_facilities';
  $view = View::load($id);
  $displays = $view->get('display');
  $options = &$displays['block_1']['display_options'];
  $options['defaults']['row'] = FALSE;
  $options['defaults']['fields'] = FALSE;
  $options['defaults']['style'] = FALSE;
  $options['row'] = ['type' => 'fields', 'options' => ['default_field_elements' => FALSE, 'hide_empty' => TRUE]];
  $options['pager'] = ['type' => 'some', 'options' => ['items_per_page' => $facilities ? 4 : 3, 'offset' => 0]];
  $options['block_hide_empty'] = TRUE;
  $fields = ['field_photo' => hallCardField('field_photo', 'media_thumbnail', [
    'image_style' => 'hall_card', 'image_link' => '', 'image_loading' => ['attribute' => 'lazy'],
  ])];
  if ($id === 'hall_newsletters') {
    $fields['field_series'] = hallCardField('field_series', 'string');
  }
  if ($facilities || $id === 'hall_newsletters') {
    $heading = [
      'title' => $facilities ? 'Explore Our Facilities' : 'Latest Newsletters',
      'use_more' => TRUE,
      'use_more_always' => TRUE,
      'use_more_text' => $facilities ? 'All facilities' : 'View all newsletters',
      'link_display' => 'page_1',
      'link_url' => '',
    ];
    foreach ($heading as $option => $value) {
      $options['defaults'][$option] = FALSE;
      $options[$option] ??= $value;
    }
    $old = Drupal\block\Entity\Block::load($facilities ? 'hall_home_11' : 'hall_home_09');
    if ($old?->status()) {
      $old->disable()->save();
    }
  }
  if (!$facilities) {
    $date = match ($id) {
      'hall_news' => 'field_published',
      'hall_events' => 'field_start',
      'hall_newsletters' => 'field_issue',
    };
    $fields[$date] = hallCardField($date, 'datetime_custom', [
      'date_format' => $id === 'hall_events' ? 'j F Y · g:i a' : 'j F Y',
      'timezone_override' => 'Africa/Accra',
    ]);
    if ($id === 'hall_events') {
      $fields['field_venue'] = hallCardField('field_venue', 'string');
    }
  }
  $fields['title'] = hallCardField('title', 'string', ['link_to_entity' => !$facilities]);
  foreach (['field_summary' => 'basic_string', 'field_copy' => 'text_default'] as $name => $formatter) {
    if ($facilities && $name === 'field_summary') {
      continue;
    }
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
