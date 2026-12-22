<?php

use Drupal\block\Entity\Block;

$settings = Drupal::configFactory()->getEditable('hall.settings');
foreach (array_keys($settings->getRawData()) as $key) {
  if (str_starts_with($key,'school_')) {
    $settings->clear($key);
  }
}
$settings->set('logo', ['use_default' => FALSE,'path' => 'themes/custom/hall/images/akuafo-hall-logo.png'])
  ->set('favicon',['use_default' => FALSE,'path' => 'themes/custom/hall/images/akuafo-hall-logo.png','mimetype' => 'image/png'])->save();
$custom = 'block_content:ab372d61-dcae-44cc-bf00-8f935a70c10';
$placements = [
  'main' => ['content','system_main_block'],
  'messages' => ['highlighted','system_messages_block'],
  'tabs' => ['highlighted','local_tasks_block'],
  'university' => ['university','system_menu_block:university'],
  'networks' => ['networks',$custom . '3'],
  'navigation' => ['header','system_menu_block:main'],
  'cta' => ['action','system_menu_block:header-cta'],
  'about' => ['section_nav','system_menu_block:about','',"/about\n/about/*\n/facilities"],
  'leadership' => ['section_nav','system_menu_block:leadership','',"/management\n/management/organogram\n/management/management\n/management/hall-council\n/management/offices"],
  'explore' => ['explore','system_menu_block:footer-explore','Explore'],
  'resources' => ['resources','system_menu_block:footer-student-resources','Student Resources'],
  'connect' => ['connect',$custom . '3'],
  'identity' => ['footer',$custom . '1'],
  'contact' => ['footer',$custom . '0'],
  'motto' => ['closing',$custom . '1'],
  'copyright' => ['copyright',$custom . '1'],
];
foreach ($placements as $name => $def) {
  [$region, $plugin] = $def;
  $id = 'hall_' . $name;
  $block = Block::load($id) ?: Block::create(['id' => $id,'theme' => 'hall','plugin' => $plugin]);
  if ($block->get('plugin') !== $plugin) {
    $block = Block::create(['id' => $id, 'uuid' => $block->uuid(), 'theme' => 'hall', 'plugin' => $plugin]);
    $block->enforceIsNew(FALSE)->setOriginalId($id);
  }
  $block->setRegion($region)->setWeight(array_search($name, array_keys($placements)));
  $settings = $block->getPlugin()->getConfiguration();
  $settings['label'] = $def[2] ?? $name;
  $settings['label_display'] = !empty($def[2]) ? 'visible' : '0';
  $block->set('settings',$settings);
  if (isset($def[3])) {
    $block->setVisibilityConfig('request_path',['id' => 'request_path','pages' => $def[3],'negate' => FALSE]);
  }
  $block->enable()->save();
}
