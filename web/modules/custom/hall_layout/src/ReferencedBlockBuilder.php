<?php

namespace Drupal\hall_layout;

use Drupal\block\BlockViewBuilder;
use Drupal\block\Entity\Block;
use Drupal\Core\Cache\CacheableMetadata;

/** Use core block rendering without creating a site-wide placement per node. */
final class ReferencedBlockBuilder extends BlockViewBuilder {

  public static function buildPlugin(string $plugin_id): array {
    $placement = Block::create([
      'plugin' => $plugin_id,
      'theme' => 'hall',
      'settings' => ['label_display' => '0'],
    ]);
    $plugin = $placement->getPlugin();
    $access = $plugin->access(\Drupal::currentUser(), TRUE);
    $build = [];
    if ($access->isAllowed()) {
      $build = static::buildPreRenderableBlock($placement, \Drupal::moduleHandler());
      // Only actual placements have a configuration form.
      unset($build['#contextual_links']['block'], $build['#id']);
    }
    CacheableMetadata::createFromObject($plugin)->addCacheableDependency($access)
      ->addCacheContexts(['route'])->applyTo($build);
    return $build;
  }

}
