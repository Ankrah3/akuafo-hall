<?php
/** Native block fields own ETS section headings and prose. */
function school_preprocess_block__ets_component(array &$variables) {
  $block = $variables['elements']['content']['#block_content'];
  $meta = \Drupal::state()->get('ets.block_components', [])[$block->id()];
  $variables['ets_component_page'] = $meta['page'];
  $variables['ets_component_kind'] = $meta['kind'];
  $variables['ets_layout'] = $meta['layout'];
  $variables['ets_title'] = $block->field_title->value;
  $variables['ets_summary'] = $block->body->value ?? '';
  $variables['ets_label'] = $block->field_ets_label->value;
  $variables['ets_caption'] = $block->field_ets_caption->value;
  $variables['ets_anchor'] = $block->field_ets_anchor->value;
  $variables['ets_rental_kind'] = $meta['kind'];
  $variables['ets_support_kind'] = $meta['kind'];
  $variables['ets_calendar_kind'] = $meta['kind'];
  $variables['ets_number'] = 1;
  if ($meta['page'] === 'projects' && $meta['kind'] === 'mentorship') {
    $variables['ets_partners'] = $block->hasField('field_ets_partners') ? $block->field_ets_partners->value : '';
    $variables['ets_audience'] = $block->hasField('field_ets_audience') ? $block->field_ets_audience->value : '';
  }
  $link = static function ($field) use (&$variables) {
    if ($field->isEmpty()) return [];
    $url = $field->first()->getUrl()->toString(TRUE);
    $build=[]; $url->applyTo($build); $variables['ets_link_cache'][]=$build;
    return ['url'=>$url->getGeneratedUrl(),'title'=>$field->title];
  };
  $variables['ets_link'] = $link($block->field_link);
  $variables['ets_link2'] = $link($block->field_ets_link_secondary);
  $variables['ets_image'] = $block->field_ets_media->isEmpty() ? [] : $block->field_ets_media->view(['type'=>'entity_reference_entity_view','label'=>'hidden','settings'=>['view_mode'=>'default','link'=>FALSE]]);
  $variables['content']['field_ets_items'] = $variables['content']['field_paragraphs'] ?? [];
  $variables['ets_section_attributes'] = new \Drupal\Core\Template\Attribute();
  if ($meta['layout'] === 'events') {
    $variables['ets_events_view'] = ['#type'=>'view','#name'=>'events','#display_id'=>'block_1','#embed'=>FALSE];
  }
}
/** Preserve item wrappers used by the existing card layouts. */
function school_theme_suggestions_field_alter(array &$suggestions, array $variables) {
  $element=$variables['element'];
  $entity=$element['#object'] ?? NULL;
  if (($element['#field_name'] ?? '') === 'field_paragraphs' && $entity && $entity->getEntityTypeId()==='block_content' && isset(\Drupal::state()->get('ets.block_components', [])[$entity->id()])) {
    $suggestions[]='field__ets_component_items';
  }
}