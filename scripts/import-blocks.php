<?php

use Drupal\block_content\Entity\BlockContent;
use Drupal\pathauto\PathautoState;

/** Assemble an ordered list of real library blocks. */
function hallPageBlocks($node, array $record, array $refs, bool $migrate = FALSE) {
  $old = $node->hasField('field_sections') ? $node->field_sections->referencedEntities() : [];
  $path = $record['path'];
  $ids = [];
  foreach ($record['blocks'] as $index => $spec) {
    $type = $spec['type'];
    $fields = $spec['fields'];
    $key = $spec['key'];
    if (isset($spec['uuid'])) {
      $block = Drupal::service('entity.repository')->loadEntityByUuid('block_content', $spec['uuid']);
      if (!$block || $block->bundle() !== $type) {
        throw new RuntimeException("Missing shared block $key");
      }
      $ids[] = $block->id();
      continue;
    }
    $block = matchHallRecord('block_content', ['field_source_key' => $key]);
    $source = $old[$index] ?? NULL;
    if ($old && (!$source || $source->bundle() !== ($type === 'listing' ? 'view_embed' : $type))) {
      throw new RuntimeException("Check changed section $path $index");
    }
    if (!$block || (!$migrate && empty($spec['reuse']))) {
      $label = ($fields['heading'] ?? '') ?: ($fields['display'] ?? str_replace('_', ' ', $type));
      $block = $block ?: BlockContent::create(['type' => $type, 'field_source_key' => $key, 'reusable' => TRUE]);
      if ($block->bundle() !== $type) {
        throw new RuntimeException("Block type changed at $key");
      }
      $block->setInfo($label . ' — ' . $key);
      if ($source) {
        foreach ($source->getFields() as $field => $value) {
          if (str_starts_with($field, 'field_')) {
            $block->set($field, $value->getValue());
          }
        }
      }
      else {
        applyHallFields($block, $fields, $refs);
      }
      $block->set('field_needs_review', $record['fields']['needs_review']);
      $block->setPublished()->save();
    }
    $ids[] = $block->id();
  }
  if (count($old) > count($ids)) {
    throw new RuntimeException("Extra sections at $path");
  }
  $node->set('field_blocks', $ids);
  if ($old) {
    $node->setNewRevision(TRUE);
    $node->set('field_sections', []);
  }
}

if ($selected = getenv('HALL_PAGE')) {
  $record = $data['items'][$selected];
  $node = matchHallRecord('node', ['field_source_key' => "hall:$selected"]);
  if (!$node || $node->bundle() !== 'landing_page') {
    throw new RuntimeException($selected);
  }
  if ($node->field_blocks->isEmpty()) {
    $transaction = Drupal::database()->startTransaction();
    try {
      hallPageBlocks($node, $record, [], TRUE);
      $node->path->pathauto = PathautoState::SKIP;
      $node->save();
      if ($selected === '/contact') {
        foreach (['hall_address', 'hall_enquiry'] as $id) {
          Drupal\block\Entity\Block::load($id)?->delete();
        }
      }
    }
    catch (Throwable $e) {
      $transaction->rollBack();
      throw $e;
    }
    unset($transaction);
  }
  print "$selected " . count($node->field_blocks) . " blocks\n";
}
