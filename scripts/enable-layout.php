<?php

use Drupal\Core\Entity\Entity\EntityViewDisplay;
use Drupal\user\Entity\Role;

foreach (['landing_page','news','event','person','facility','newsletter','announcement','office'] as $bundle) {
  $display = EntityViewDisplay::load("node.$bundle.full");
  if (!$display->isLayoutBuilderEnabled()) {
    $display->enableLayoutBuilder()->setOverridable($bundle === 'landing_page')->save();
  }
}
Role::load('content_editor')->grantPermission('configure editable landing_page node layout overrides')->save();
