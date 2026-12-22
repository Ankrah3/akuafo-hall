(() => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.getElementById('primary-navigation');
  if (!toggle || !nav) return;
  function open(state) {
    toggle.setAttribute('aria-expanded', String(state));
    nav.classList.toggle('is-open', state);
  }
  toggle.addEventListener('click', () => open(!nav.classList.contains('is-open')));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && nav.classList.contains('is-open')) {
      open(false);
      toggle.focus();
    }
  });
})();
