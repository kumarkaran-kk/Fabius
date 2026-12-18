/* Isolated seasonal enhancement. No cookies, external assets, or global handlers. */
(() => {
  'use strict';
  const root = document.querySelector('.fabius-christmas');
  if (!root) return;
  const ornament = root.querySelector('.christmas-ornament');
  const note = root.querySelector('.christmas-note');
  const close = root.querySelector('.christmas-close');
  const toggle = root.querySelector('.christmas-snow-toggle');
  const canvas = root.querySelector('canvas');
  const context = canvas.getContext('2d');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let paused = motion.matches;
  let frame = 0;
  let lastTime = 0;
  let width = 0;
  let height = 0;
  let flakes = [];
  let breeze = 0;
  let openingTimer = 0;

  const setOpen = (open, focus = true) => {
    window.clearTimeout(openingTimer);
    note.hidden = !open;
    ornament.setAttribute('aria-expanded', String(open));
    ornament.setAttribute('aria-label', open ? 'Close Christmas wishes from Fabius' : 'Open Christmas wishes from Fabius');
    if (open && focus) close.focus({ preventScroll: true });
  };
  ornament.addEventListener('click', () => setOpen(note.hidden));
  close.addEventListener('click', () => { setOpen(false); ornament.focus({ preventScroll: true }); });
  note.querySelector('a').addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !note.hidden) {
      setOpen(false);
      ornament.focus({ preventScroll: true });
    }
  });
  document.addEventListener('pointerdown', event => {
    if (!root.contains(event.target) && !note.hidden) setOpen(false);
  });

  const updateToggle = () => {
    toggle.textContent = paused ? 'Let it snow' : 'Pause snowfall';
    toggle.setAttribute('aria-pressed', String(paused));
  };
  const resize = () => {
    width = window.innerWidth;
    height = window.innerHeight;
    const ratio = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(width * ratio);
    canvas.height = Math.round(height * ratio);
    context?.setTransform(ratio, 0, 0, ratio, 0, 0);
    flakes = Array.from({ length: width < 600 ? 30 : 64 }, () => {
      const depth = Math.random();
      return {
        x: Math.random() * width, y: Math.random() * height,
        radius: 2 + depth * 4.5, speed: 16 + depth * 27,
        opacity: .25 + depth * .45,
        phase: Math.random() * Math.PI * 2,
        rotation: Math.random() * Math.PI,
        spin: (Math.random() - .5) * .45
      };
    });
  };
  const draw = time => {
    frame = 0;
    if (!context || paused || document.hidden) return;
    const delta = Math.min((time - (lastTime || time)) / 1000, .05);
    lastTime = time;
    context.clearRect(0, 0, width, height);
    flakes.forEach(flake => {
      flake.y += flake.speed * delta;
      flake.x += (Math.sin(time / 2100 + flake.phase) * 15 + breeze * 18) * delta;
      flake.rotation += flake.spin * delta;
      if (flake.y > height + 10) { flake.y = -10; flake.x = Math.random() * width; }
      if (flake.x > width + 10) flake.x = -10;
      if (flake.x < -10) flake.x = width + 10;
      context.save();
      context.translate(flake.x, flake.y);
      context.rotate(flake.rotation);
      context.strokeStyle = `rgba(248,251,255,${flake.opacity})`;
      context.lineWidth = flake.radius > 4 ? 1 : .7;
      context.lineCap = 'round';
      context.beginPath();
      // Six crystalline arms with paired branches, rather than confetti dots.
      for (let arm = 0; arm < 6; arm++) {
        const angle = arm * Math.PI / 3;
        const cos = Math.cos(angle);
        const sin = Math.sin(angle);
        const branch = flake.radius * .55;
        context.moveTo(0, 0);
        context.lineTo(cos * flake.radius, sin * flake.radius);
        for (const side of [-1, 1]) {
          const tipAngle = angle + side * Math.PI / 3;
          context.moveTo(cos * branch, sin * branch);
          context.lineTo(
            cos * branch - Math.cos(tipAngle) * flake.radius * .32,
            sin * branch - Math.sin(tipAngle) * flake.radius * .32
          );
        }
      }
      context.stroke();
      context.restore();
    });
    frame = requestAnimationFrame(draw);
  };
  const syncMotion = () => {
    cancelAnimationFrame(frame);
    lastTime = 0;
    context?.clearRect(0, 0, width, height);
    updateToggle();
    if (!paused && !document.hidden && context) frame = requestAnimationFrame(draw);
  };
  toggle.addEventListener('click', () => { paused = !paused; syncMotion(); });
  motion.addEventListener('change', event => { paused = event.matches; syncMotion(); });
  document.addEventListener('visibilitychange', syncMotion);
  window.addEventListener('resize', resize, { passive: true });
  window.addEventListener('pointermove', event => {
    breeze = (event.clientX / Math.max(width, 1) - .5) * 2;
  }, { passive: true });
  resize();
  syncMotion();
  // Greet visitors on every load; do not steal focus when opened automatically.
  openingTimer = window.setTimeout(() => setOpen(true, false), 700);
})();
