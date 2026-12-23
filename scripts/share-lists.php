<?php

use Drupal\block\Entity\Block;
use Drupal\views\Entity\View;

$data = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/content.json'), TRUE, flags: JSON_THROW_ON_ERROR);
$sections = [];
$leadership = [];
foreach ($data['pages'] as $path => $page) {
  foreach ($page['blocks'] as $i => $spec) {
    if ($spec['key'] === 'shared/leadership') {
      $leadership[$path] = $spec['placement'];
    }
    if (!empty($spec['disabled']) && isset($page['blocks'][$i + 1])) {
      $list = $page['blocks'][$i + 1];
      if ($list['type'] === 'view') {
        [$name, $display] = explode('-', $list['key']);
        $sections[$name][$display] = $spec;
      }
    }
  }
}

// Use each View's default fields on all its card displays. Preserve independent
// filters, sort order, pagination and the dedicated newsletter PDF display.
foreach ($sections as $name => $headings) {
  $view = View::load($name);
  $displays = $view->get('display');
  if (in_array($name, ['hall_news','hall_events','hall_facilities','hall_announcements'], TRUE)) {
    $source = $name === 'hall_announcements' ? View::load('hall_news')->get('display') : $displays;
    $card = $source['block_1']['display_options'];
    $displays['default']['display_options']['fields'] ??= $card['fields'] ?? $source['default']['display_options']['fields'];
    foreach (['block_1','page_1','combined'] as $id) {
      if (!isset($displays[$id]) || ($name === 'hall_announcements' && $id === 'block_1')) {
        continue;
      }
      $options = &$displays[$id]['display_options'];
      $options['defaults']['row'] = FALSE;
      $options['defaults']['style'] = FALSE;
      $options['row'] = $card['row'];
      unset($options['fields'], $options['defaults']['fields'], $options);
    }
  }
  foreach ($headings as $id => $spec) {
    $old = Block::load($spec['placement']);
    $record = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $spec['uuid']);
    $title = $record?->field_heading->value ?? $spec['fields']['heading'];
    $label = $record?->field_link->title ?? $spec['fields']['link']['title'] ?? NULL;
    $settings = ['title' => $title];
    if ($label) {
      // The optional news category argument would otherwise generate /news/all,
      // which misses the /news banner and archive placement visibility.
      $settings += [
        'use_more' => TRUE, 'use_more_always' => TRUE, 'use_more_text' => $label,
        'link_display' => $name === 'hall_news' ? 'custom_url' : 'page_1',
        'link_url' => $name === 'hall_news' ? '/news' : '',
      ];
    }
    foreach ($settings as $key => $value) {
      $displays[$id]['display_options']['defaults'][$key] = FALSE;
      $displays[$id]['display_options'][$key] ??= $value;
    }
    if ($old?->status()) {
      $old->disable()->save();
    }
  }
  $view->set('display', $displays)->save();
}
$banner = Block::load(reset($leadership));
$banner->setVisibilityConfig('request_path', ['id' => 'request_path', 'negate' => FALSE, 'pages' => implode("\n", array_keys($leadership))])->save();
foreach (Block::loadMultiple() as $other) {
  if ($other->id() !== $banner->id() && $other->getTheme() === 'hall' && $other->getRegion() === 'banner' && $other->getPluginId() === $banner->getPluginId() && $other->status()) {
    $other->disable()->save();
  }
}
