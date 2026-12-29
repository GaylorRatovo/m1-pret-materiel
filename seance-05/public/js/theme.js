const bouton = document.getElementById('theme-toggle');
const html = document.documentElement;

function appliquerTheme(theme) {
  html.setAttribute('data-bs-theme', theme);
  bouton.textContent = theme === 'dark' ? 'Thème clair' : 'Thème sombre';
  localStorage.setItem('theme', theme);
}

appliquerTheme(localStorage.getItem('theme') || 'light');

bouton.addEventListener('click', () => {
  appliquerTheme(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
});
