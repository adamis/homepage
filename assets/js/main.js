/**
 * adamis.com.br - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
  // Menu mobile toggle
  const menuToggle = document.querySelector('.menu-toggle');
  const mainNav = document.querySelector('.main-nav');

  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', () => {
      mainNav.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', mainNav.classList.contains('open'));
    });

    // Close menu when clicking a link (mobile)
    mainNav.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => mainNav.classList.remove('open'));
    });
  }
});
