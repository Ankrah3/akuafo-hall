<?php

use Drupal\pathauto\Entity\PathautoPattern;

foreach (['news' => 'news', 'event' => 'events', 'announcement' => 'announcements',
  'newsletter' => 'newsletters', 'facility' => 'facilities', 'office' => 'management/offices',
  'person' => 'management', 'landing_page' => ''] as $bundle => $prefix) {
  $id = 'hall_' . $bundle;
  if (!PathautoPattern::load($id)) {
    $pattern = PathautoPattern::create([
      'id' => $id, 'label' => 'Hall ' . $bundle, 'type' => 'canonical_entities:node',
      'pattern' => trim($prefix . '/[node:title]', '/'), 'weight' => 0, 'selection_logic' => 'and',
    ]);
    $pattern->addSelectionCondition([
      'id' => 'entity_bundle:node', 'bundles' => [$bundle => $bundle],
      'negate' => FALSE, 'context_mapping' => ['node' => 'node'],
    ]);
    $pattern->save();
  }
}

// Resolve plugin defaults against the completed set of field definitions.
foreach (['entity_form_display', 'entity_view_display'] as $type) {
  foreach (Drupal::entityTypeManager()->getStorage($type)->loadMultiple() as $display) {
    if (!preg_match('/^(paragraph\.|node\.(landing_page|news|announcement|newsletter|event|person|office|facility|faq|download)\.|block_content\.(brand_tagline|contact_info|enquiry)\.|media\.(image|document)\.default)/', $display->id())) {
      continue;
    }
    foreach ($display->getComponents() as $name => $component) {
      if (str_starts_with($name, 'field_')) {
        $display->setComponent($name, $component);
      }
    }
    $display->save();
  }
}
print 'Existing node IDs: ' . implode(',', Drupal::entityQuery('node')->accessCheck(FALSE)->execute()) . PHP_EOL;
