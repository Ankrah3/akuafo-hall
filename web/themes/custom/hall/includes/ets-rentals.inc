<?php
/** Determine the owning Rentals section without duplicating its content. */
function school_ets_rental_kind($paragraph): string {
  $owner = $paragraph->getParentEntity();
  while ($owner && $owner->getEntityTypeId() === 'paragraph') $owner = $owner->getParentEntity();
  foreach (\Drupal::state()->get('ets.rentals.section_blocks', []) as $kind => $item) {
    if ($owner && $owner->getEntityTypeId() === 'block_content' && (int)$owner->id() === (int)$item['id']) return $kind;
  }
  return '';
}
function school_preprocess_paragraph__ets_rental_section(array &$variables) {
  school_preprocess_paragraph__ets_section($variables);
  $variables['ets_rental_kind'] = school_ets_rental_kind($variables['paragraph']);
}
function school_preprocess_paragraph__ets_rental_item(array &$variables) {
  school_preprocess_paragraph__ets_rental_section($variables);
}