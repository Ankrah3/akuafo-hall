<?php

use Drupal\views\Entity\View;
use Drupal\block\Entity\Block;

// Match the listing while retaining the homepage card fields and three-item pager.
$view = View::load('hall_events');
$displays = $view->get('display');
foreach (['filters', 'sorts'] as $option) {
  $displays['block_1']['display_options'][$option] = $displays['page_1']['display_options'][$option];
}
$displays['block_1']['display_title'] = 'Latest events';
$view->set('display', $displays)->save();

// Only migrate the original heading, preserving subsequent editorial changes.
$placement = Block::load('hall_home_07');
if (!$placement) {
  return;
}
$settings = $placement->get('settings');
$uuid = explode(':', $placement->getPluginId(), 2)[1];
$heading = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $uuid);
if ($heading && $heading->field_heading->value === 'Upcoming Events') {
  $heading->set('field_heading', 'Events')->save();
}
if ($settings['label'] === 'Upcoming Events') {
  $settings['label'] = 'Events';
  $placement->set('settings', $settings)->save();
}
