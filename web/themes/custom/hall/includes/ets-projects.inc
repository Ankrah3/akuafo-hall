<?php
/** Reuse existing title/summary/media Paragraph fields for independent projects. */
function school_preprocess_paragraph__ets_project(array &$variables) {
  school_preprocess_paragraph__ets_section($variables);
}
function school_preprocess_page__ets_projects(array &$variables) {
  $items = [];
  $cache = new \Drupal\Core\Cache\CacheableMetadata();
  $records = [];
  foreach (\Drupal::state()->get('ets.projects.section_blocks', []) as $item) {
    $placement = \Drupal\block\Entity\Block::load($item['placement']);
    $block = \Drupal\block_content\Entity\BlockContent::load($item['id']);
    if (!$placement || !$block) continue;
    $cache->addCacheableDependency($placement)->addCacheableDependency($block);
    $access = $block->access('view', NULL, TRUE);
    $cache->addCacheableDependency($access);
    if (!$placement->status() || !$block->isPublished() || !$access->isAllowed()) continue;
    $paragraph = isset(\Drupal::state()->get('ets.block_components', [])[$block->id()]) ? $block : $block->field_paragraphs->entity;
    if (!$paragraph) continue;
    $cache->addCacheableDependency($paragraph);
    if ($paragraph->field_link->isEmpty()) continue;
    $records[] = ['weight'=>$placement->getWeight(), 'link'=>[
      '#type'=>'link',
      '#title'=>$paragraph->field_link->title ?: $paragraph->field_title->value,
      '#url'=>$paragraph->field_link->first()->getUrl(),
    ]];
  }
  usort($records, fn($a,$b)=>$a['weight']<=>$b['weight']);
  foreach ($records as $record) $items[]=$record['link'];
  $variables['ets_project_links']=['#theme'=>'item_list','#items'=>$items,'#attributes'=>['class'=>['ets-project-jumps']]];
  $cache->applyTo($variables['ets_project_links']);
}
/** Native project nodes retain their entity contextual edit links and field cache tags. */
function school_preprocess_node(array &$variables) {
  $node = $variables['node'];
  if ($node->bundle() !== 'ets_project') return;
  $variables['ets_project_anchor'] = $node->field_ets_anchor->value ?: 'project-' . $node->id();
  $variables['ets_project_facts'] = [];
  foreach (['field_ets_partners','field_ets_audience','field_ets_open_to','field_ets_prizes','field_ets_judges','field_ets_format','field_ets_when','field_ets_planning','field_ets_honouring'] as $name) {
    if (!$node->get($name)->isEmpty() && $node->get($name)->access('view')) {
      $variables['ets_project_facts'][] = [
        'label' => $node->getFieldDefinition($name)->getLabel(),
        'value' => $node->get($name)->value,
      ];
    }
  }
}
/** Render the contact button from its editable native Link field. */
function school_preprocess_block__ets_cta(array &$variables) {
  $block = $variables['elements']['content']['#block_content'];
  $variables['ets_contact_button'] = [];
  if (!$block->field_link->isEmpty() && $block->field_link->access('view')) {
    $variables['ets_contact_button'] = [
      '#type'=>'link',
      '#title'=>$block->field_link->title,
      '#url'=>$block->field_link->first()->getUrl(),
      '#attributes'=>['class'=>['ets-button']],
    ];
  }
}