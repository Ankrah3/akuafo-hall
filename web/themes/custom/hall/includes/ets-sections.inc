<?php
/** Render ETS-owned uses of existing Paragraph types. */
function school_theme_suggestions_paragraph_alter(array &$suggestions, array $variables) {
  $paragraph = $variables['elements']['#paragraph'];
  if ($paragraph->bundle() === 'ets_events_calendar') return;
  $root = $paragraph->getParentEntity();
  while ($root && $root->getEntityTypeId() === 'paragraph') $root = $root->getParentEntity();
  $component = $root && $root->getEntityTypeId() === 'block_content' ? (\Drupal::state()->get('ets.block_components', [])[$root->id()] ?? NULL) : NULL;
  if ($component) {
    $suggestions[] = match ($component['page']) {
      'projects' => 'paragraph__ets_project_fact',
      'rentals' => 'paragraph__ets_rental_item',
      'support' => 'paragraph__ets_support_tier',
      default => 'paragraph__ets_section',
    };
    return;
  }
  foreach (\Drupal::state()->get('ets.calendar.section_blocks', []) as $item) {
    if ($root && $root->getEntityTypeId() === 'block_content' && (int)$root->id() === (int)$item['id']) {
      $suggestions[] = 'paragraph__ets_calendar_section';
      return;
    }
  }
  foreach (\Drupal::state()->get('ets.support.section_blocks', []) as $item) {
    if ($root && $root->getEntityTypeId() === 'block_content' && (int)$root->id() === (int)$item['id']) {
      $suggestions[] = $paragraph->getParentEntity()->getEntityTypeId() === 'block_content' ? 'paragraph__ets_support_section' : 'paragraph__ets_support_tier';
      return;
    }
  }
  foreach (\Drupal::state()->get('ets.rentals.section_blocks', []) as $item) {
    if ($root && $root->getEntityTypeId() === 'block_content' && (int)$root->id() === (int)$item['id']) {
      $suggestions[] = $paragraph->getParentEntity()->getEntityTypeId() === 'block_content' ? 'paragraph__ets_rental_section' : 'paragraph__ets_rental_item';
      return;
    }
  }
  foreach (\Drupal::state()->get('ets.projects.section_blocks', []) as $item) {
    if ($root && $root->getEntityTypeId() === 'block_content' && (int)$root->id() === (int)$item['id']) {
      $suggestions[] = $paragraph->getParentEntity()->getEntityTypeId() === 'block_content' ? 'paragraph__ets_project' : 'paragraph__ets_project_fact';
      return;
    }
  }
  $p = $variables['elements']['#paragraph'];
  $owner = $p->getParentEntity();
  while ($owner && $owner->getEntityTypeId() === 'paragraph') $owner = $owner->getParentEntity();
  if ($owner && function_exists('ets_editor_is_section_block') && ets_editor_is_section_block($owner)) $suggestions[] = 'paragraph__ets_section';
}
function school_preprocess_paragraph__ets_section(array &$variables) {
  $p = $variables['paragraph'];
  $person = $p->bundle() === 'leadership';
  $variables['ets_layout'] = $person ? 'person' : ($p->bundle() === 'history' ? 'history' : ($p->field_ets_layout->value ?: 'text'));
  $variables['ets_title'] = $person ? $p->field_name->value : $p->field_title->value;
  $variables['ets_summary'] = $person ? $p->field_position->value : ($p->field_summary->value ?? '');
  $variables['ets_label'] = $person ? '' : $p->field_ets_label->value;
  $variables['ets_anchor'] = $person ? '' : $p->field_ets_anchor->value;
  $variables['ets_caption'] = $person || !$p->hasField('field_ets_caption') ? '' : $p->field_ets_caption->value;
  $link = static function ($field) use (&$variables) {
    if ($field->isEmpty()) return [];
    $url = $field->first()->getUrl()->toString(TRUE);
    $build = []; $url->applyTo($build); $variables['ets_link_cache'][] = $build;
    return ['url'=>$url->getGeneratedUrl(),'title'=>$field->title];
  };
  $variables['ets_link'] = $link($person ? $p->field_ets_bio_link : $p->field_link);
  $variables['ets_link2'] = $person || !$p->hasField('field_ets_link_secondary') ? [] : $link($p->field_ets_link_secondary);
  $image = $person ? $p->field_image : $p->field_ets_media;
  $variables['ets_image'] = $image->isEmpty() ? [] : $image->view(['type'=>'entity_reference_entity_view','label'=>'hidden','settings'=>['view_mode'=>'default','link'=>FALSE]]);
  $variables['ets_number'] = 1;
  $parent = $p->getParentEntity();
  if ($parent && $parent->getEntityTypeId() === 'block_content' && $parent->hasField('field_paragraphs')) {
    foreach ($parent->field_paragraphs as $delta => $item) if ((int)$item->target_id === (int)$p->id()) $variables['ets_number'] = $delta + 1;
  }
  if ($parent && $parent->hasField('field_ets_items')) {
    foreach ($parent->field_ets_items as $delta=>$item) if ((int)$item->target_id === (int)$p->id()) $variables['ets_number']=$delta+1;
  }
  if ($variables['ets_layout'] === 'events') {
    // Reuse the homepage display: Views owns selection, access, caching and links.
    $variables['ets_events_view'] = [
      '#type' => 'view',
      '#name' => 'events',
      '#display_id' => 'block_1',
      '#embed' => FALSE,
    ];
  }
}
function school_preprocess_node__ets_event(array &$variables) {
  $n = $variables['node'];
  $variables['ets_event_image'] = $n->hasField('field_image') ? $n->field_image->view(['label'=>'hidden','type'=>'entity_reference_entity_view','settings'=>['view_mode'=>'default','link'=>FALSE]]) : [];
}