<?php

use Drupal\field\Entity\FieldConfig;

require __DIR__ . '/fields.php';
foreach (['person','facility','office','news','announcement','event','newsletter'] as $id) {
  $field = FieldConfig::loadByName('node', $id, 'field_image');
  if ($field && $field->getType() === 'image') {
    if (Drupal::entityQuery('node')->accessCheck(FALSE)->condition('type', $id)->exists('field_image')->count()->execute()) {
      throw new RuntimeException("Cannot replace populated field in $id");
    }
    $field->delete();
  }
  hallFields('node', $id, 'photo:media/image');
}
