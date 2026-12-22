<?php

namespace Drupal\hall_layout;

/** Provides routes for pages composed exclusively of placed blocks. */
final class PageController {

  public function content(): array {
    return ['#cache' => ['contexts' => ['route']]];
  }

}
