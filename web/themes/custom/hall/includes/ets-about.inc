<?php
/** Build presentation data from the existing, editable Basic page body. */
function school_preprocess_node__ets_about(array &$variables) {
  $node = $variables['node'];
  if (\Drupal::state()->get('ets.about.section_blocks')) return;
  if ($node->hasField('field_ets_sections') && !$node->field_ets_sections->isEmpty()) return;
  $variables['ets_detail_ids'] = \Drupal::state()->get('ets.about.detail_nodes', []);
  $dom = new \DOMDocument();
  $previous = libxml_use_internal_errors(TRUE);
  $dom->loadHTML('<?xml encoding="utf-8" ?>' . $node->body->value);
  libxml_clear_errors();
  libxml_use_internal_errors($previous);
  $xpath = new \DOMXPath($dom);
  $render = static fn($html) => ['#type' => 'processed_text', '#text' => $html, '#format' => $node->body->format];
  $sections = [];
  foreach ($xpath->query('//section[@id]') as $section) {
    $html = '';
    foreach ($section->childNodes as $child) {
      if ($child->nodeName !== 'h2') $html .= $dom->saveHTML($child);
    }
    $sections[$section->getAttribute('id')] = $render($html);
  }
  $variables['ets_sections'] = $sections;
  // Reuse managed Image Media; edits retain native media access and cache metadata.
  $variables['ets_preview_images'] = [];
  foreach (\Drupal::state()->get('ets.about.preview_media', []) as $key => $mid) {
    $media = \Drupal\media\Entity\Media::load($mid);
    if (!$media) continue;
    $access = $media->access('view', NULL, TRUE);
    $build = ['#access' => $access];
    if ($access->isAllowed()) {
      $build = \Drupal::entityTypeManager()->getViewBuilder('media')->view($media);
    }
    \Drupal\Core\Cache\CacheableMetadata::createFromObject($access)->addCacheableDependency($media)->applyTo($build);
    $variables['ets_preview_images'][$key] = $build;
  }
  $variables['ets_staff'] = [];
  foreach ($xpath->query('//section[@id="our-staff"]/h3') as $heading) {
    $label = explode(',', $heading->textContent, 2);
    $bio = '';
    for ($next = $heading->nextSibling; $next && $next->nodeName !== 'h3'; $next = $next->nextSibling) {
      // The final paragraph introduces two additional members of the team.
      if (str_starts_with(trim($next->textContent), 'Rev. Fr. Dr. Aaron')) continue;
      $bio .= $dom->saveHTML($next);
    }
    $variables['ets_staff'][] = ['name'=>trim($label[0]), 'role'=>trim($label[1] ?? ''), 'bio'=>$render($bio)];
  }
  $variables['ets_staff'][] = ['name'=>'Rev. Fr. Dr. Aaron Yeboah Annan', 'role'=>'Technical Director', 'bio'=>$render('<p>Rev. Fr. Dr. Aaron Yeboah Annan serves as a technical director by virtue of his teaching roles in technical theatre.</p>')];
  $variables['ets_staff'][] = ['name'=>'Christian Sunny Agbetsiafa', 'role'=>'Lighting', 'bio'=>$render('<p>Christian Sunny Agbetsiafa, a lighting person for Abibigromma, actively assists with lighting in the Studio.</p>')];
  // Keep the people in the same order as the supplied design.
  $order = array_flip(['Dr. Francis Gbormittah','Samuel Opong Annan','Isaac Adamptey Duah','Rev. Fr. Dr. Aaron Yeboah Annan','Christian Sunny Agbetsiafa','Dominic Kugblenu','Nelson Morti','Maud Korsah','Benedicta Oppong','Gifty Tonyigah','Benson Osei Achampong']);
  usort($variables['ets_staff'], static fn($a,$b) => ($order[$a['name']] ?? 99) <=> ($order[$b['name']] ?? 99));
  $intro = $xpath->query('//section[@id="our-staff"]/p')->item(0);
  foreach ($variables['ets_staff'] as &$person) {
    $key = 'staff-' . substr(hash('sha256', $person['name']), 0, 12);
    $person['detail_id'] = $variables['ets_detail_ids'][$key] ?? NULL;
  }
  unset($person);
  $variables['ets_staff_intro'] = $render($intro ? $dom->saveHTML($intro) : '');
  $variables['ets_volunteers'] = [];
  foreach ($xpath->query('//section[@id="volunteering"]/h3') as $heading) {
    $paragraph = $heading->nextSibling;
    $variables['ets_volunteers'][] = ['title'=>$heading->textContent, 'body'=>$render($paragraph ? $dom->saveHTML($paragraph) : '')];
  }
  $variables['ets_events'] = [];
  $ids = \Drupal::entityQuery('node')->condition('type','event')->condition('status',1)->accessCheck(TRUE)->sort('created','DESC')->range(0,2)->execute();
  $variables['elements']['#cache']['tags'] = \Drupal\Core\Cache\Cache::mergeTags($variables['elements']['#cache']['tags'] ?? [], ['node_list:event']);
  foreach (\Drupal::entityTypeManager()->getStorage('node')->loadMultiple($ids) as $event) {
    $item = ['title'=>$event->label(), 'url'=>$event->toUrl()->toString()];
    if ($event->hasField('field_image') && $media = $event->field_image->entity) {
      if ($media->hasField('field_media_image') && $file = $media->field_media_image->entity) {
        $item['image'] = \Drupal::service('file_url_generator')->generateString($file->getFileUri());
        $item['alt'] = $media->field_media_image->alt ?: $event->label();
      }
      $variables['elements']['#cache']['tags'] = \Drupal\Core\Cache\Cache::mergeTags($variables['elements']['#cache']['tags'], $media->getCacheTags());
    }
    $variables['ets_events'][] = $item;
    $variables['elements']['#cache']['tags'] = \Drupal\Core\Cache\Cache::mergeTags($variables['elements']['#cache']['tags'], $event->getCacheTags());
  }
  $variables['ets_cache'] = ['#cache' => ['tags' => $variables['elements']['#cache']['tags'], 'contexts' => ['user.permissions', 'user.node_grants:view']]];
}
/** Supply the parent destination for full-content pages. */
function school_preprocess_node__ets_detail(array &$variables) {
  $variables['ets_about_parent'] = \Drupal::state()->get('ets.about.node');
  $variables['ets_staff_profile'] = FALSE;
  $variables['ets_profile_portrait'] = [];
  $node_id = (int) $variables['node']->id();
  foreach (\Drupal::state()->get('ets.about.detail_nodes', []) as $key => $id) {
    if (str_starts_with($key, 'staff-') && (int) $id === $node_id) {
      $variables['ets_staff_profile'] = TRUE;
      break;
    }
  }
  if (!$variables['ets_staff_profile']) return;

  // Reuse the staff entry's managed portrait without copying its content.
  $registry = \Drupal::state()->get('ets.about.section_blocks', []);
  $block = \Drupal\block_content\Entity\BlockContent::load($registry['staff']['id'] ?? 0);
  $cache = new \Drupal\Core\Cache\CacheableMetadata();
  if ($block) {
    $cache->addCacheableDependency($block);
    $access = $block->access('view', NULL, TRUE);
    $cache->addCacheableDependency($access);
    if ($block->isPublished() && $access->isAllowed()) {
      foreach ($block->field_paragraphs->referencedEntities() as $section) {
        $cache->addCacheableDependency($section);
        $people = $section->bundle() === 'leadership' ? [$section] : ($section->hasField('field_ets_items') ? $section->field_ets_items->referencedEntities() : []);
        foreach ($people as $person) {
          $cache->addCacheableDependency($person);
          if ($person->bundle() !== 'leadership' || $person->field_ets_bio_link->uri !== 'entity:node/' . $node_id) continue;
          $field = $person->field_image;
          $access = $field->access('view', NULL, TRUE);
          $cache->addCacheableDependency($access);
          if (!$field->isEmpty() && $access->isAllowed() && ($media = $field->entity)) {
            $access = $media->access('view', NULL, TRUE);
            $cache->addCacheableDependency($media)->addCacheableDependency($access);
            if ($access->isAllowed()) {
              $variables['ets_profile_portrait'] = $field->view([
                'type' => 'entity_reference_entity_view', 'label' => 'hidden',
                'settings' => ['view_mode' => 'default', 'link' => FALSE],
              ]);
            }
          }
          break 2;
        }
      }
    }
  }
  $variables['ets_profile_cache'] = [];
  $cache->applyTo($variables['ets_profile_cache']);
}