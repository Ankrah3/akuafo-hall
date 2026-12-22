<?php

use Drupal\Core\Form\FormStateInterface;
use Drupal\file\Entity\File;

/**
 * Implements hook_form_system_theme_settings_alter().
 */
function hall_form_system_theme_settings_alter(&$form, FormStateInterface &$form_state) {
  $form['school_settings'] = [
    '#type' => 'fieldset',
    '#title' => t('School Settings'),
  ];
  $form['school_settings']['school_logo'] = [
    '#type' => 'managed_file',
    '#title' => t('School Logo'),
    '#default_value' => theme_get_setting('school_logo'),
    '#upload_location' => 'public://school',
    '#upload_validators' => [
      'FileExtension' => ['extensions' => 'png gif jpg jpeg svg webp'],
    ],
    '#description' => t('Upload a logo image (PNG, GIF, JPG, SVG, or WebP).'),
  ];
  $form['school_settings']['school_address'] = [
    '#type' => 'textfield',
    '#title' => t('School Address'),
    '#default_value' => theme_get_setting('school_address'),
  ];
  $form['school_settings']['school_phone'] = [
    '#type' => 'textfield',
    '#title' => t('School Phone'),
    '#default_value' => theme_get_setting('school_phone'),
  ];
  $form['school_settings']['school_email'] = [
    '#type' => 'textfield',
    '#title' => t('School Email'),
    '#default_value' => \Drupal::service('Drupal\Core\Extension\ThemeSettingsProvider')->getSetting('school_email'),
  ];
  $form['#submit'][] = 'school_form_system_theme_settings_submit';
}

/**
 * Makes the uploaded school logo a permanent file.
 */
function hall_form_system_theme_settings_submit(&$form, FormStateInterface $form_state) {
  if ($fid = $form_state->getValue(['school_logo', '0'])) {
    $file = File::load($fid);
    if ($file) {
      $file->setPermanent();
      $file->save();
    }
  }
}