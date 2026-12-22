document.querySelectorAll('[data-slider]').forEach(root => {
  const slides = [...root.querySelectorAll('[data-slide]')];
  const dots = [...root.querySelectorAll('[data-dot]')];
  if (slides.length < 2 || dots.length !== slides.length) return;
  const labels = dots.map(dot => dot.getAttribute('aria-label'));
  let current = 0;
  let paused = matchMedia('(prefers-reduced-motion: reduce)').matches;
  function show(index) {
    current = index;
    slides.forEach((slide, i) => {
      slide.inert = current !== i;
      slide.classList.toggle('is-active', current === i);
      slide.setAttribute('aria-hidden', String(current !== i));
      dots[i].classList.toggle('is-active', current === i);
      const dot = dots[i];
      const label = current === i ? (paused ? dot.dataset.play : dot.dataset.stop) : labels[i];
      dot.setAttribute('aria-label', label);
      dot.title = label;
      dot.setAttribute('aria-current', String(current === i));
    });
  }
  dots.forEach((dot, index) => dot.addEventListener('click', () => {
    if (current === index) paused = !paused;
    show(index);
  }));
  show(0);
  root.classList.add('ready');
  setInterval(() => {
    if (!paused && !document.hidden && !root.matches(':hover, :focus-within')) {
      show((current + 1) % slides.length);
    }
  }, Math.max(3000, Number(root.dataset.slider) || 7000));
});
