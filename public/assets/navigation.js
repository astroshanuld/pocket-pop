(() => {
  const drawer = document.getElementById('mobile-menu');
  if (!drawer) return;
  const trigger = document.getElementById('drawer-open');
  const compact = window.matchMedia('(max-width: 980px)');
  const close = () => {
    if (drawer.open) drawer.close();
    trigger.setAttribute('aria-expanded', 'false');
  };
  trigger.addEventListener('click', () => {
    drawer.showModal();
    trigger.setAttribute('aria-expanded', 'true');
  });
  document.getElementById('drawer-close').addEventListener('click', close);
  drawer.addEventListener('close', () => trigger.setAttribute('aria-expanded', 'false'));
  drawer.addEventListener('click', event => {
    if (event.target.closest('a') || (event.target === drawer && event.clientX < drawer.getBoundingClientRect().left)) close();
  });
  compact.addEventListener('change', () => {
    close();
    document.querySelector('.account').open = false;
  });
  window.addEventListener('pagehide', close);
})();
