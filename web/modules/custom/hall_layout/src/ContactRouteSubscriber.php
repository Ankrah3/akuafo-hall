<?php

namespace Drupal\hall_layout;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/** Give /contact one controller while keeping core's named form routes. */
final class ContactRouteSubscriber extends RouteSubscriberBase {

  protected function alterRoutes(RouteCollection $collection) {
    $page = $collection->get('hall_layout.contact');
    $core = $collection->get('contact.site_page');
    if ($page && $core && $page->getPath() === $core->getPath()) {
      // Keep existing links to contact.site_page and the /contact/{form} route.
      $collection->add('contact.site_page', $page);
      $collection->remove('hall_layout.contact');
    }
  }

}
