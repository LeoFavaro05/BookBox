(function () {
  var savedTheme = localStorage.getItem('bookbox-theme') || 'dark';
  document.documentElement.setAttribute('data-theme', savedTheme);

  document.addEventListener('DOMContentLoaded', function () {
    var button = document.getElementById('themeToggle');
    if (!button) return;

    function updateButton() {
      var isLight = document.documentElement.getAttribute('data-theme') === 'light';
      button.textContent = isLight ? '☾' : '☀';
      button.setAttribute('aria-label', isLight ? 'Ativar modo escuro' : 'Ativar modo claro');
      button.setAttribute('title', isLight ? 'Ativar modo escuro' : 'Ativar modo claro');
    }

    updateButton();
    button.addEventListener('click', function () {
      var nextTheme = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', nextTheme);
      localStorage.setItem('bookbox-theme', nextTheme);
      updateButton();
    });
  });
})();
