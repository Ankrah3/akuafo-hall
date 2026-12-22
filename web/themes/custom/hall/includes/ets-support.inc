<?php
function school_preprocess_paragraph__ets_support_section(array &$variables) {
  school_preprocess_paragraph__ets_section($variables);
  $owner = $variables['paragraph']->getParentEntity();
  while ($owner && $owner->getEntityTypeId() === 'paragraph') $owner = $owner->getParentEntity();
  foreach (\Drupal::state()->get('ets.support.section_blocks', []) as $kind => $item) {
    if ($owner && $owner->getEntityTypeId() === 'block_content' && (int)$owner->id() === (int)$item['id']) {
      $variables['ets_support_kind'] = $kind;
      break;
    }
  }
}
function school_preprocess_paragraph__ets_support_tier(array &$variables) {
  school_preprocess_paragraph__ets_section($variables);
}