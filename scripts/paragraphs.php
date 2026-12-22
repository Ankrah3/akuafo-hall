<?php

use Drupal\paragraphs\Entity\ParagraphsType;

require __DIR__ . '/fields.php';
$types = [
  'appointment' => 'group:taxonomy_term/person_group! role:string! office:node/office weight:integer display_name image:media/image start_year:integer end_year:integer tenure welcome:text_long profile_link:boolean source_key',
  'hero_slide' => 'image:media/image! heading copy:text_long link:link',
  'hero_slider' => 'slides:paragraph/hero_slide*! interval:integer',
  'page_hero' => 'heading intro:string_long image:media/image link:link',
  'cta_banner' => 'heading:string! copy:text_long link:link',
  'feature_split' => 'heading copy:text_long image:media/image image_left:boolean badge link:link',
  'callout' => 'heading badge copy:text_long',
  'section_heading' => 'heading:string! intro:string_long link:link',
  'rich_text' => 'heading subheading:boolean copy:text_long!',
  'figure' => 'image:media/image! caption:string_long copy:text_long',
  'message_spotlight' => 'heading person:node/person! group:taxonomy_term/person_group! link:link',
  'view_embed' => 'display:list_string! heading intro:string_long link:link category:taxonomy_term/news_category,faq_category,download_category interval:integer',
];
foreach ($types as $id => $spec) {
  if (!ParagraphsType::load($id)) {
    ParagraphsType::create(['id' => $id, 'label' => ucfirst(str_replace('_', ' ', $id))])->save();
  }
  hallFields('paragraph', $id, $spec);
}
$allowed = implode(',', array_slice(array_keys($types), 2));
hallFields('node', 'landing_page', "summary:string_long sections:paragraph/$allowed* needs_review:boolean");
hallFields('node', 'person', 'image:media/image summary:string_long bio:text_long appointments:paragraph/appointment* needs_review:boolean');
