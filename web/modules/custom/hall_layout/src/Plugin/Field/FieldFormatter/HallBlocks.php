<?php

namespace Drupal\hall_layout\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\Attribute\FieldFormatter;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\Plugin\Field\FieldFormatter\EntityReferenceFormatterBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\hall_layout\ReferencedBlockBuilder;

#[FieldFormatter(
  id: 'hall_blocks',
  label: new TranslatableMarkup('Reusable blocks in page order'),
  field_types: ['entity_reference'],
)]
final class HallBlocks extends EntityReferenceFormatterBase {

  public static function isApplicable(FieldDefinitionInterface $field_definition) {
    return $field_definition->getSetting('target_type') === 'block_content';
  }

  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];
    foreach ($this->getEntitiesToView($items, $langcode) as $delta => $block) {
      $elements[$delta] = ReferencedBlockBuilder::buildPlugin('block_content:' . $block->uuid());
    }
    return $elements;
  }

}
