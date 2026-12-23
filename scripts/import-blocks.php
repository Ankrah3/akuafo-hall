<?php

use Drupal\block_content\Entity\BlockContent;

/** Match the UUID referenced by exported Block layout configuration. */
function importHallBlocks(array $pages, array $refs, bool $missingOnly = FALSE): void {
  $seen = [];
  foreach ($pages as $path => $page) {
    foreach ($page['blocks'] as $spec) {
      $type = $spec['type'];
      if (in_array($type, ['view', 'contact_info', 'enquiry']) || isset($seen[$spec['uuid']])) {
        continue;
      }
      $seen[$spec['uuid']] = TRUE;
      $block = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $spec['uuid']);
      if ($block && ($block->bundle() !== $type || $block->field_source_key->value !== $spec['key'])) {
        throw new RuntimeException("Unexpected block on $path");
      }
      if ($block && ($missingOnly || in_array($type, ['homepage_announcements', 'message_spotlight'], TRUE))) {
        continue;
      }
      $block ??= BlockContent::create(['type' => $type, 'uuid' => $spec['uuid'], 'field_source_key' => $spec['key'], 'reusable' => TRUE]);
      $fields = $spec['fields'];
      $label = ($fields['heading'] ?? '') ?: str_replace('_', ' ', $type);
      $block->setInfo(match ($type) {
        'homepage_banner' => 'Homepage banner',
        'homepage_announcements' => 'Homepage announcements',
        default => $label . ' — ' . $spec['key'],
      });
      applyHallFields($block, $fields, $refs);
      $block->set('field_needs_review', $page['fields']['needs_review']);
      $block->setPublished()->save();
    }
  }
}
