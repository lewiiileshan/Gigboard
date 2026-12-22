(function () {
  const root = document.documentElement;
  const storageKey = 'gigboard-theme';
  const savedTheme = window.localStorage.getItem(storageKey);

  function updateTheme(theme) {
    const isDark = theme === 'dark';
    root.dataset.theme = isDark ? 'dark' : 'light';
    window.localStorage.setItem(storageKey, root.dataset.theme);

    const themeColor = document.querySelector('meta[name="theme-color"]');
    if (themeColor) themeColor.content = isDark ? '#0b1220' : '#ffffff';

    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
      button.setAttribute('aria-label', 'Switch to ' + (isDark ? 'light' : 'dark') + ' mode');
      button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      const label = button.querySelector('[data-theme-label]');
      if (label) label.textContent = isDark ? 'Light mode' : 'Dark mode';
    });
  }

  updateTheme(savedTheme === 'dark' ? 'dark' : 'light');

  document.addEventListener('DOMContentLoaded', function () {
    updateTheme(root.dataset.theme);
  });

  document.addEventListener('click', function (event) {
    if (!(event.target instanceof Element)) return;
    const button = event.target.closest('[data-theme-toggle]');
    if (!button) return;
    updateTheme(root.dataset.theme === 'dark' ? 'light' : 'dark');
  });
})();
