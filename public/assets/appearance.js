(() => {
  const options = document.querySelector('.theme-options');
  if (!options) return;
  const preview = () => {
    const selected = options.querySelector('input[name="theme"]:checked');
    if (selected) document.documentElement.dataset.theme = selected.value;
  };
  options.addEventListener('change', preview);
  window.addEventListener('pageshow', preview);
  preview();
})();
