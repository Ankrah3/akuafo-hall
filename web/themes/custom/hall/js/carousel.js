document.querySelectorAll('[data-slider]').forEach(root => {
  const slides = [...root.querySelectorAll('[data-slide]')];
  const dots = [...root.querySelectorAll('[data-dot]')];
  const pause = root.querySelector('[data-pause]');
  if (!slides.length || !pause) return;
  let current = 0;
  let paused = matchMedia('(prefers-reduced-motion: reduce)').matches;
  function show(index) {
    current = index;
    slides.forEach((slide, i) => {
      slide.inert = current !== i;
      slide.classList.toggle('is-active', current === i);
      slide.setAttribute('aria-hidden', String(current !== i));
      dots[i].classList.toggle('is-active', current === i);
      dots[i].setAttribute('aria-pressed', String(current === i));
    });
  }
  function update() {
    pause.textContent = paused ? '▶' : 'Ⅱ';
    pause.setAttribute('aria-label', paused ? pause.dataset.play : pause.dataset.stop);
  }
  dots.forEach((dot, index) => dot.addEventListener('click', () => show(index)));
  pause.addEventListener('click', () => {
    paused = !paused;
    update();
  });
  show(0);
  update();
  root.classList.add('ready');
  setInterval(() => {
    if (!paused && !document.hidden && !root.matches(':hover, :focus-within')) {
      show((current + 1) % slides.length);
    }
  }, Math.max(3000, Number(root.dataset.slider) || 7000));
});
