<?php

use Drupal\views\Entity\View;

function handler($table, $field, $plugin, $extra = []) {
  return $extra + ['id' => $field, 'table' => $table, 'field' => $field, 'plugin_id' => $plugin, 'relationship' => 'none'];
}
function fieldHandler($key, $plugin, $options, $suffix = 'value', $person = FALSE) {
  return handler(($person ? 'paragraph' : 'node') . '__field_' . $key, "field_{$key}_$suffix", $plugin,
    $options + ['relationship' => $person ? 'field_appointments' : 'none']);
}
$lists = [
  'slides' => ['homepage_slide','weight','block_1'],
  'news' => ['news','published','latest all related combined'],
  'events' => ['event','start','upcoming past all related combined'],
  'announcements' => ['announcement','published','home all related combined'],
  'newsletters' => ['newsletter','issue','latest all related'],
  'facilities' => ['facility','weight','home all related'],
  'offices' => ['office','weight','all'],
  'people' => ['person','weight','management past council jcr staff'],
  'faqs' => ['faq','weight','all'],
  'downloads' => ['download','weight','all'],
];
foreach ($lists as $id => [$bundle, $order, $modes]) {
  if (getenv('HALL_SLIDES_ONLY') && $id !== 'slides') {
    continue;
  }
  $people = $bundle === 'person';
  $base = [
    'access' => ['type' => 'perm', 'options' => ['perm' => 'access content']],
    'cache' => ['type' => 'none'],
    'style' => ['type' => 'default'],
    'row' => ['type' => 'entity:node', 'options' => ['view_mode' => 'card']],
    'query' => ['type' => 'views_query'],
    'pager' => ['type' => 'none'],
    'filters' => [
      'status' => handler('node_field_data', 'status', 'boolean', ['value' => '1', 'group' => 1]),
      'type' => handler('node_field_data', 'type', 'bundle', ['value' => [$bundle => $bundle], 'group' => 1]),
    ],
  ];
  if ($people) {
    $base['relationships']['field_appointments'] = handler('node__field_appointments', 'field_appointments', 'standard', ['required' => TRUE]);
    $base['arguments']['field_group_target_id'] = fieldHandler('group', 'numeric', ['default_action' => 'not found'], 'target_id', TRUE);
  }
  if (in_array($id, ['faqs','downloads','news'])) {
    $base['arguments']['field_category_target_id'] = fieldHandler('category','numeric',['default_action' => 'ignore'],'target_id');
  }
  $view = View::load('hall_' . $id) ?: View::create([
    'id' => 'hall_' . $id, 'label' => 'Hall ' . $id, 'base_table' => 'node_field_data',
    'base_field' => 'nid', 'module' => 'node', 'tag' => 'Hall',
  ]);
  $displays = [];
  foreach (explode(' ', $modes) as $i => $mode) {
    $options = $base;
    $sort = ($people && $mode === 'past') ? 'start_year' : $order;
    $asc = in_array($sort, ['weight','start_year']) || $mode === 'upcoming';
    $limit = match ($mode) {
      'latest' => $id === 'news' ? 3 : 1,
      'related', 'upcoming' => 3,
      'home' => $id === 'facilities' ? 4 : 0,
      default => 0,
    };
    if ($limit || ($mode === 'all' && $id === 'news')) {
      $options['pager'] = ['type' => $limit ? 'some' : 'full', 'options' => ['items_per_page' => $limit ?: 12]];
    }
    if ($mode === 'related') {
      $options['arguments'] = ['nid' => handler('node_field_data','nid','node_nid',['not' => TRUE, 'default_action' => 'not found'])];
    }
    if ($mode === 'staff') {
      $options['arguments']['field_office_target_id'] = fieldHandler('office','numeric',['default_action' => 'not found'],'target_id',TRUE);
    }
    if ($mode === 'jcr') {
      $options['filters']['field_welcome_value'] = fieldHandler('welcome','string',['operator' => 'empty','group' => 1],'value',TRUE);
    }
    if ($mode === 'latest' && $id === 'news') {
      $options['sorts']['field_featured_value'] = fieldHandler('featured','standard',['order' => 'DESC']);
    }
    if ($id === 'events' && in_array($mode, ['upcoming','past'])) {
      $options['filters']['field_start_value'] = fieldHandler('start','datetime',[
        'operator' => $mode === 'upcoming' ? '>=' : '<', 'group' => 1,
        'value' => ['type' => 'offset','value' => 'today'],
      ]);
    }
    if ($mode === 'home' && $id === 'announcements') {
      $options['filters']['field_pin_value'] = fieldHandler('pin','boolean',['value' => 1,'group' => 1]);
      $options['filter_groups'] = ['operator' => 'AND','groups' => [1 => 'AND',2 => 'OR',3 => 'OR']];
      foreach (['expiry' => 2,'display_start' => 3] as $key => $group) {
        foreach (['empty', $group === 2 ? '>=' : '<='] as $index => $operator) {
          $field = "field_{$key}_value_$index";
          $options['filters'][$field] = fieldHandler($key,'datetime',[
            'id' => $field, 'operator' => $operator, 'group' => $group,
            'value' => ['type' => 'offset','value' => 'now'],
          ]);
        }
      }
      $options['sorts']['field_weight_value'] = fieldHandler('weight','standard',['order' => 'ASC']);
    }
    if (in_array($id, ['faqs','downloads'])) {
      $options['sorts']['field_category_target_id'] = fieldHandler('category','standard',['order' => 'ASC'],'target_id');
    }
    $options['sorts']["field_{$sort}_value"] = fieldHandler($sort,'standard',['order' => $asc ? 'ASC' : 'DESC'],'value',$people);
    $options['sorts']['nid'] = handler('node_field_data','nid','standard',['order' => 'ASC']);
    if (!$i) {
      $displays['default'] = ['id' => 'default','display_title' => 'Default','display_plugin' => 'default','position' => 0,'display_options' => $base];
    }
    $options['defaults'] = array_fill_keys(['sorts','arguments','filters','filter_groups','pager'], FALSE);
    $displays[$mode] = ['id' => $mode,'display_title' => ucfirst($mode),'display_plugin' => 'block','position' => $i + 1,'display_options' => $options];
  }
  $view->set('display', $displays)->save();
}
