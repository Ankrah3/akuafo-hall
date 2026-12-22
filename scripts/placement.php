<?php

use Drupal\block\Entity\Block;

function placeHallRegion($id, $region, $plugin, $weight, $paths, $label = '', $mode = 'full') {
  if (!Drupal::service('plugin.manager.block')->hasDefinition($plugin)) {
    throw new RuntimeException("Unknown $plugin");
  }
  $block = Block::load($id) ?: Block::create(['id' => $id, 'theme' => 'hall', 'plugin' => $plugin]);
  if ($block->get('plugin') !== $plugin) {
    throw new RuntimeException("Conflicting placement $id");
  }
  $settings = $block->getPlugin()->getConfiguration();
  if (str_starts_with($plugin, 'views_block:') && $label) {
    $settings['views_label'] = $label;
    $settings['label_display'] = 'visible';
  }
  else {
    $settings['label_display'] = '0';
  }
  if (str_starts_with($plugin, 'block_content:')) {
    $settings['view_mode'] = $mode;
  }
  $settings['label'] = $label ?: $id;
  $block->set('settings', $settings)->setRegion($region)->setWeight($weight);
  $block->setVisibilityConfig('request_path', ['id' => 'request_path', 'pages' => implode("\n", $paths), 'negate' => FALSE]);
  $block->enable()->save();
}

