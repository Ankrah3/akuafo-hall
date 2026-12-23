<?php

use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field\Entity\FieldConfig;
use Drupal\Core\Entity\Entity\EntityViewMode;

function hallFields(string $entity, string $bundle, string $spec): void {
  $repo = Drupal::service('entity_display.repository');
  $form = $repo->getFormDisplay($entity, $bundle);
  $displays = [];
  foreach ($entity === 'node' ? ['default','teaser','card','full'] : ['default'] as $mode) {
    $displays[] = $repo->getViewDisplay($entity, $bundle, $mode);
  }
  $group = [];
  foreach (explode(' ', trim($spec)) as $i => $part) {
    [$key, $def] = array_pad(explode(':', $part), 2, 'string');
    $multiple = str_contains($def, '*');
    $required = str_contains($def, '!');
    $def = trim($def, '*!');
    $name = 'field_' . $key;
    $storage = $settings = [];
    $widget = NULL;
    $type = $def;
    if (str_contains($def, '/')) {
      [$target, $allowed] = explode('/', $def);
      $storage = ['target_type' => $target];
      $type = $target === 'paragraph' ? 'entity_reference_revisions' : 'entity_reference';
      $bundles = explode(',', $allowed);
      $settings = ['handler' => 'default:' . $target, 'handler_settings' => ['target_bundles' => array_combine($bundles, $bundles)]];
      $widget = match ($target) {
        'paragraph' => 'paragraphs',
        'media' => 'media_library_widget',
        'taxonomy_term' => 'options_select',
        default => 'entity_reference_autocomplete',
      };
    }
    if ($type === 'list_string') {
      $widget = 'options_select';
      foreach (['news:latest,all,combined','events:upcoming,all,past,combined','announcements:home,all,combined','newsletters:latest,all','facilities:home,all','people:management,council,past,jcr','offices:all','faqs:all','downloads:all'] as $list) {
        [$view, $modes] = explode(':', $list);
        foreach (explode(',', $modes) as $mode) {
          $storage['allowed_values'][$view . '_' . $mode] = ucfirst($view) . ' — ' . $mode;
        }
      }
    }
    if ($type === 'link') {
      $settings = ['link_type' => 17, 'title' => 1];
    }
    if ($type === 'datetime') {
      $storage = ['datetime_type' => in_array($key, ['published','issue','updated']) ? 'date' : 'datetime'];
    }
    if ($type === 'string_long') {
      $widget = 'string_textarea';
    }
    if (!FieldStorageConfig::loadByName($entity, $name)) {
      FieldStorageConfig::create([
        'field_name' => $name, 'entity_type' => $entity, 'type' => $type,
        'settings' => $storage, 'cardinality' => $multiple ? -1 : 1,
      ])->save();
    }
    if (!FieldConfig::loadByName($entity, $bundle, $name)) {
      $help = [
        'summary' => 'Short introduction for cards and listings.',
        'weight' => 'Lower numbers appear first.',
        'needs_review' => 'Flag incomplete, provisional or conflicting source material.',
        'sections' => 'Add sections in reading order. Use a View for live lists.',
        'office' => 'Choose the office for an Officers appointment.',
        'role' => 'Use the role exactly as it should appear on this roster.',
        'interval' => 'Time between slides in milliseconds.',
        'source_key' => 'Managed by the mirror importer.',
        'pin' => 'Show in the homepage carousel during the display period.',
        'display' => 'Choose a live list. Empty lists are hidden.',
        'profile_link' => 'Enable only for a published public biography or historical profile.',
      ];
      FieldConfig::create([
        'field_name' => $name, 'entity_type' => $entity, 'bundle' => $bundle,
        'label' => $key === 'copy' ? 'Text' : ucfirst(str_replace('_', ' ', $key)),
        'description' => $help[$key] ?? '',
        'required' => $required, 'settings' => $settings,
      ])->save();
    }
    if ($key === 'source_key') {
      $form->removeComponent($name);
    }
    else {
      $options = ['weight' => $i + 2];
      if ($widget) {
        $options['type'] = $widget;
      }
      if ($widget === 'paragraphs') {
        $options['settings'] = ['edit_mode' => 'closed', 'add_mode' => 'dropdown'];
      }
      $form->setComponent($name, $options);
      if (in_array($key, ['weight','featured','pin','needs_review','category','expiry','display_start'])) {
        $group[] = $name;
      }
    }
    foreach ($displays as $display) {
      if (in_array($key, ['source_key','needs_review','weight','pin','featured'])) {
        $display->removeComponent($name);
      }
      else {
        $display->setComponent($name, ['label' => 'hidden', 'weight' => $i]);
      }
    }
  }
  if ($entity === 'node' && $group) {
    $form->setThirdPartySetting('field_group', 'group_listing', [
      'children' => $group, 'label' => 'Listing and review', 'region' => 'content',
      'parent_name' => '', 'weight' => 30, 'format_type' => 'details',
      'format_settings' => ['open' => FALSE, 'id' => '', 'classes' => '', 'required_fields' => TRUE],
    ]);
  }
  $form->enable()->save();
  foreach ($displays as $display) {
    $display->enable()->save();
  }
}
