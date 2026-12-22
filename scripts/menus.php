<?php

use Drupal\system\Entity\Menu;
use Drupal\menu_link_content\Entity\MenuLinkContent;

$menus = json_decode(file_get_contents(__DIR__ . '/../docs/import-data/menus.json'), TRUE);
foreach ($menus as $name => $items) {
  if (!Menu::load($name)) {
    Menu::create(['id' => $name, 'label' => ucfirst(str_replace('-', ' ', $name))])->save();
  }
  foreach ($items as $weight => [$title, $url]) {
    $uuid = 'f2eef86e-d5a3-4541-864d-9848d3a7c0' . array_search($name, array_keys($menus)) . $weight;
    $item = Drupal::service('entity.repository')->loadEntityByUuid('menu_link_content', $uuid)
      ?: MenuLinkContent::create(['uuid' => $uuid, 'menu_name' => $name]);
    $uri = str_starts_with($url, '/') ? 'internal:' . $url : $url;
    $item->set('link', ['uri' => $uri])->set('title', $title)->set('weight', $weight)->set('enabled', TRUE)->save();
  }
}
Drupal::service('plugin.manager.menu.link')->rebuild();
if (Drupal::moduleHandler()->moduleExists('standard')) {
  Drupal::service('plugin.manager.menu.link')->updateDefinition('standard.front_page', ['enabled' => FALSE]);
}
