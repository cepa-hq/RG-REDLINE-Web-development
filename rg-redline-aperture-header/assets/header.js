(() => {
  'use strict';
  const header = document.getElementById('rgah-header');
  if (!header) return;
  const panels = [...header.querySelectorAll('.rgah-popover')];
  const close = (panel, focus = false) => {
    panel.open = false;
    if (focus) panel.querySelector('summary')?.focus();
  };
  panels.forEach(panel => {
    panel.addEventListener('toggle', () => {
      panel.querySelector('summary')?.setAttribute('aria-expanded', String(panel.open));
      if (panel.open) panels.filter(other => other !== panel).forEach(other => close(other));
    });
    panel.querySelector('summary')?.setAttribute('aria-expanded', String(panel.open));
  });
  document.addEventListener('click', event => {
    panels.filter(panel => panel.open && !panel.contains(event.target)).forEach(panel => close(panel));
  });
  header.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const panel = panels.find(item => item.open);
    if (panel) { event.preventDefault(); close(panel, true); }
  });
  document.addEventListener('focusin', event => {
    panels.filter(panel => panel.open && !panel.contains(event.target)).forEach(panel => close(panel));
  });
})();
