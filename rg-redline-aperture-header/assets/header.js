(() => {
  'use strict';
  // Independent state machine: one cancellable delay, no animation clocks or clones.
  function createSticky({paint, setTimer = setTimeout, clearTimer = clearTimeout, delay = 260}) {
    let active = false, visible = false, timer = null, previous = '';
    const cancel = () => { if (timer !== null) clearTimer(timer); timer = null; };
    const emit = () => {
      const state = {active, visible, waiting: timer !== null};
      const key = `${active}:${visible}:${state.waiting}`;
      if (key !== previous) { previous = key; paint(state); }
      return state;
    };
    return {
      update(y, height, locked = false) {
        y = Math.max(0, y);
        if (y <= 2) { cancel(); active = visible = false; return emit(); }
        if (!active && y > height + 8) {
          active = true;
          if (!locked) timer = setTimer(() => { timer = null; if (active) { visible = true; emit(); } }, delay);
        }
        // Once returned, stay pinned through every later scroll direction.
        // Keyboard/menu auto-scroll bypasses the decorative entrance delay.
        if (active && (locked || y < height + 8)) { cancel(); visible = true; }
        return emit();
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
  // The first departure is ordinary document scrolling, with no JS movement writes.
  // Fix the capsule only after it has fully left view; page overflow cannot trap it.
  let pending = false, geometryDirty = true, currentY = 0;
  let height = 130, origin = 0, inset = 24, pinned = 10, lastView = 0, wasVisible = false, lastRest = null;
  const alignTop = state => {
    if (state.active && state.visible) {
      // Only the last8px/14px before the top need alignment with the natural slot.
      const rest = Math.max(0, origin + inset - pinned - currentY);
      if (rest !== lastRest) { lastRest = rest; shell.style.setProperty('--rgah-rest', `${rest}px`); }
    } else if (lastRest !== null) { lastRest = null; shell.style.removeProperty('--rgah-rest'); }
  };
  const engine = createSticky({paint(state) {
    if (state.visible && !wasVisible) header.classList.add('rgah-entering');
    wasVisible = state.visible;
    header.classList.toggle('rgah-docked', state.active);
    header.classList.toggle('rgah-visible', state.visible);
    const label = !state.active ? 'natural' : state.visible ? 'visible' : state.waiting ? 'waiting' : 'hidden';
    if (header.dataset.rgahState !== label) header.dataset.rgahState = label;
    shell.inert = state.active && !state.visible;
    alignTop(state);
  }});
  const update = () => {
    pending = false;
    currentY = Math.max(0, window.scrollY);
    let viewportHeight = lastView;
    if (geometryDirty) {
      geometryDirty = false;
      const style = getComputedStyle(header);
      height = header.offsetHeight;
      inset = parseFloat(style.getPropertyValue('--rgah-inset')) || 24;
      pinned = parseFloat(style.getPropertyValue('--rgah-pinned')) || 10;
      origin = header.getBoundingClientRect().top + currentY;
      viewportHeight = Math.round(window.visualViewport?.height || window.innerHeight);
    }
    const locked = panels.some(panel => panel.open) || header.contains(document.activeElement);
    if (viewportHeight !== lastView) { lastView = viewportHeight; header.style.setProperty('--rgah-view', `${lastView}px`); }
    alignTop(engine.update(currentY - origin, height, locked));
  };
  const schedule = () => { if (!pending) { pending = true; requestAnimationFrame(update); } };
  const measure = () => { geometryDirty = true; schedule(); };
  shell.addEventListener('transitionend', event => {
    if (event.target === shell && event.propertyName === 'transform') header.classList.remove('rgah-entering');
  });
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
  window.addEventListener('resize', measure, {passive:true});
  window.addEventListener('pageshow', measure);
  window.visualViewport?.addEventListener('resize', measure, {passive:true});
  if ('ResizeObserver' in window) new ResizeObserver(measure).observe(header);
  update();
})();
