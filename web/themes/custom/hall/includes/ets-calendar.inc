<?php
function school_preprocess_paragraph__ets_calendar_section(array &$variables) {
  school_preprocess_paragraph__ets_section($variables);
  $owner = $variables['paragraph']->getParentEntity();
  while ($owner && $owner->getEntityTypeId() === 'paragraph') $owner = $owner->getParentEntity();
  foreach (\Drupal::state()->get('ets.calendar.section_blocks', []) as $kind => $item) {
    if ($owner && $owner->getEntityTypeId() === 'block_content' && (int)$owner->id() === (int)$item['id']) {
      $variables['ets_calendar_kind'] = $kind;
      break;
    }
  }
}

/** Group the native View's already sorted event rows by calendar month. */
function school_preprocess_views_view_unformatted(array &$variables) {
  if ($variables['view']->id() !== 'ets_calendar') return;
  $variables['ets_months'] = [];
  foreach ($variables['rows'] as $index => $row) {
    $node = $variables['view']->result[$index]->_entity;
    $key = substr($node->field_date->value, 0, 7);
    if (!isset($variables['ets_months'][$key])) {
      $date = new \DateTimeImmutable($node->field_date->value);
      $variables['ets_months'][$key] = ['title'=>$date->format('F Y'),'anchor'=>strtolower($date->format('F-Y')),'features'=>[],'compact'=>[]];
    }
    $kind = $node->field_ets_event_featured->value ? 'features' : 'compact';
    $variables['ets_months'][$key][$kind][] = $row['content'];
  }
}
/** The Calendar Paragraph displays the native Events View. */
function school_preprocess_paragraph__ets_events_calendar(array &$variables) {
  $paragraph = $variables['paragraph'];
  $owner = $paragraph->getParentEntity();
  if ($owner && $owner->getEntityTypeId() === 'block_content' && $owner->bundle() === 'ets_events_calendar') {
    $ids = array_column($paragraph->field_ets_calendar_events->getValue(), 'target_id');
    $variables['ets_calendar_view'] = $ids ? [
      '#type'=>'view', '#name'=>'ets_calendar', '#display_id'=>'selected_events',
      '#arguments'=>[implode('+', $ids)], '#embed'=>FALSE,
    ] : [];
    return;
  }
  $variables['ets_calendar_view'] = [
    '#type'=>'view',
    '#name'=>'ets_calendar',
    '#display_id'=>'month',
    '#arguments'=>[str_replace('-', '', substr($variables['paragraph']->field_ets_month->value ?? '', 0, 7))],
    '#embed'=>FALSE,
  ];
}
/** Preserve each table section's existing anchor while using native block fields. */
function school_preprocess_block__ets_calendar_table(array &$variables) {
  $block = $variables['elements']['content']['#block_content'];
  $variables['ets_table_anchor'] = \Drupal::state()->get('ets.calendar.simple_tables', [])[$block->id()]['anchor'] ?? ('ets-events-table-' . $block->id());
}

/** Keep calendar presentation while all visible values use configured View fields. */
function school_preprocess_views_view_fields(array &$variables) {
  if ($variables['view']->id() !== 'ets_calendar') return;
  $node = $variables['row']->_entity;
  $variables['ets_featured'] = (bool) $node->field_ets_event_featured->value;
  $variables['ets_event_controls'] = [
    '#type' => 'contextual_links_placeholder',
    '#id' => \Drupal::service(\Drupal\contextual\ContextualLinksSerializer::class)->linksToId([
      'node' => ['route_parameters'=>['node'=>$node->id()], 'metadata'=>['changed'=>$node->getChangedTime(),'langcode'=>$node->language()->getId()]],
    ]),
    '#access' => \Drupal::currentUser()->hasPermission('access contextual links'),
    '#attached' => ['library'=>['contextual/drupal.contextual-links']],
    '#cache' => ['contexts'=>['user.permissions'], 'tags'=>$node->getCacheTags()],
  ];
}
