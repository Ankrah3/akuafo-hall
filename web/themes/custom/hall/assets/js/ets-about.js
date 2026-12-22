/** Attach ETS header controls through Drupal, including after AJAX updates. */
(function (Drupal, once) {
  'use strict';

  Drupal.behaviors.etsHeader = {
    attach: function (context) {
      once('ets-header-toggle', 'button[data-ets-toggle="collapse"]', context).forEach(function (button) {
        button.addEventListener('click', function () {
          const selector = button.getAttribute('data-target');
          if (!selector) return;
          const expanded = button.getAttribute('aria-expanded') !== 'true';
          button.setAttribute('aria-expanded', String(expanded));
          button.classList.toggle('collapsed', !expanded);
          document.querySelectorAll(selector).forEach(function (target) {
            target.classList.toggle('show', expanded);
          });
        });
      });
    }
  };
})(Drupal, once);