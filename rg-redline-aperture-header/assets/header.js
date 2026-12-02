(() => {
  'use strict';
  // Independent state machine: one cancellable delay, no animation clocks or clones.
  function createSticky({paint, setTimer = setTimeout, clearTimer = clearTimeout, delay = 260}) {
    let active = false, visible = false, timer = null;
    const cancel = () => { if (timer !== null) clearTimer(timer); timer = null; };
    const emit = () => paint({active, visible, waiting: timer !== null});
    return {
      update(y, height, locked = false) {
        y = Math.max(0, y);
        if (y <= 2) { cancel(); active = visible = false; emit(); return; }
        if (!active && y > height + 8) {
          active = true;
          if (!locked) timer = setTimer(() => { timer = null; if (active) { visible = true; emit(); } }, delay);
        }
        // Once returned, stay pinned through every later scroll direction.
        // Keyboard/menu auto-scroll bypasses the decorative entrance delay.
        if (active && (locked || y < height + 8)) { cancel(); visible = true; }
        emit();
      },
      destroy() { cancel(); },
    };
  }
  if (typeof module !== 'undefined' && module.exports) { module.exports = {createSticky}; return; }
  const header = document.getElementById('rgah-header');
  if (!header) return;
  const shell = header.querySelector('.rgah-float-shell');
  if (!shell) return;
  const panels = [...header.querySelectorAll('.rgah-popover')];
  let pending = false, currentY = 0, height = 130;
  const engine = createSticky({paint(state) {
    header.classList.toggle('rgah-docked', state.active);
    header.classList.toggle('rgah-visible', state.visible);
    const label = !state.active ? 'natural' : state.visible ? 'visible' : state.waiting ? 'waiting' : 'hidden';
    if (header.dataset.rgahState !== label) header.dataset.rgahState = label;
    shell.inert = state.active && !state.visible;
  }});
  const update = () => {
    pending = false;
    const style = getComputedStyle(header);
    height = header.offsetHeight;
    const inset = parseFloat(style.getPropertyValue('--rgah-inset')) || 24;
    const pinned = parseFloat(style.getPropertyValue('--rgah-pinned')) || 10;
    currentY = Math.max(0, window.scrollY);
    const naturalTop = Math.max(pinned, header.getBoundingClientRect().top + inset);
    const viewportHeight = window.visualViewport?.height || window.innerHeight;
    const locked = panels.some(panel => panel.open) || header.contains(document.activeElement);
    header.style.setProperty('--rgah-natural-top', `${naturalTop}px`);
    header.style.setProperty('--rgah-view', `${viewportHeight}px`);
    header.classList.toggle('rgah-top-follow', currentY < height + 8);
    header.classList.toggle('rgah-focus-lock', locked);
    engine.update(currentY, height, locked);
  };
  const schedule = () => { if (!pending) { pending = true; requestAnimationFrame(update); } };
  const close = (panel, focus = false) => { panel.open = false; if (focus) panel.querySelector('summary')?.focus(); };
  panels.forEach(panel => {
    const summary = panel.querySelector('summary');
    summary?.setAttribute('aria-expanded', String(panel.open));
    panel.addEventListener('toggle', () => {
      summary?.setAttribute('aria-expanded', String(panel.open));
      if (panel.open) panels.filter(other => other !== panel).forEach(other => close(other));
      schedule();
    });
  });
  document.addEventListener('click', event => { panels.filter(panel => panel.open && !panel.contains(event.target)).forEach(panel => close(panel)); });
  header.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const panel = panels.find(item => item.open);
    if (panel) { event.preventDefault(); close(panel, true); }
  });
  document.addEventListener('focusin', event => { panels.filter(panel => panel.open && !panel.contains(event.target)).forEach(panel => close(panel)); schedule(); });
  window.addEventListener('scroll', schedule, {passive:true});
  window.addEventListener('resize', schedule, {passive:true});
  window.addEventListener('pageshow', schedule);
  window.visualViewport?.addEventListener('resize', schedule, {passive:true});
  update();
})();
