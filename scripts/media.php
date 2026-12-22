<?php

use Drupal\image\Entity\ImageStyle;
use Drupal\responsive_image\Entity\ResponsiveImageStyle;

foreach (['hero' => 1920, 'tablet' => 1200, 'mobile' => 768, 'portrait' => 600, 'card' => 800, 'thumbnail' => 240, 'gallery' => 1440] as $name => $width) {
  $id = 'hall_' . $name;
  if (!ImageStyle::load($id)) {
    $style = ImageStyle::create(['name' => $id, 'label' => 'Hall ' . $name]);
    $style->addImageEffect(['id' => 'image_scale', 'data' => ['width' => $width, 'height' => NULL, 'upscale' => FALSE]]);
    $style->save();
  }
}
if (!ResponsiveImageStyle::load('hall_hero')) {
  $style = ResponsiveImageStyle::create([
    'id' => 'hall_hero', 'label' => 'Hall hero',
    'breakpoint_group' => 'responsive_image', 'fallback_image_style' => 'hall_tablet',
  ]);
  $style->addImageStyleMapping('responsive_image.viewport_sizing', '1x', [
    'image_mapping_type' => 'sizes',
    'image_mapping' => ['sizes' => '100vw', 'sizes_image_styles' => ['hall_mobile', 'hall_tablet', 'hall_hero']],
  ]);
  $style->save();
}
foreach (['image', 'document'] as $bundle) {
  if (!Drupal\media\Entity\MediaType::load($bundle)) {
    throw new RuntimeException("Missing media type $bundle");
  }
}

