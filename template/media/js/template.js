/**
 * Ruhepol: mobiles Menü auf- und zuklappen
 */
(() => {
  'use strict';

  const init = () => {
    const header = document.querySelector('.rp-header');
    const burger = header ? header.querySelector('.rp-burger') : null;

    if (!burger) {
      return;
    }

    const setOpen = (open) => {
      header.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    burger.addEventListener('click', () => setOpen(!header.classList.contains('is-open')));

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && header.classList.contains('is-open')) {
        setOpen(false);
        burger.focus();
      }
    });

    window.matchMedia('(min-width: 835px)').addEventListener('change', (event) => {
      if (event.matches) {
        setOpen(false);
      }
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
