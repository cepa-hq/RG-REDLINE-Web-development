(() => {
  'use strict';
  const menus = [...document.querySelectorAll('.rgf-menu')];
  if (!menus.length) return;
  document.addEventListener('click', event => {
    for (const menu of menus) {
      if (!menu.open) continue;
      if (!menu.contains(event.target) || event.target.closest('.rgf-menu-panel a')) menu.open = false;
    }
  });
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    for (const menu of menus) {
      if (!menu.open) continue;
      menu.open = false;
      menu.querySelector('summary')?.focus();
    }
  });
})();
