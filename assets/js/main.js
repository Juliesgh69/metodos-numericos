/* main.js — Métodos Numéricos */

// ── Hamburger menu ────────────────────────────
const hamburger = document.getElementById('hamburger');
const mobileNav = document.getElementById('mobileNav');

if (hamburger && mobileNav) {
  hamburger.addEventListener('click', () => {
    mobileNav.classList.toggle('open');
    const isOpen = mobileNav.classList.contains('open');
    hamburger.setAttribute('aria-expanded', isOpen);
  });
}

// ── Marcar nav-link activo según URL ─────────
(function markActiveNav() {
  const path = window.location.pathname;
  document.querySelectorAll('.nav-link').forEach(link => {
    if (path.includes(link.getAttribute('href'))) {
      link.style.color = link.style.getPropertyValue('--accent') || '#000';
      link.style.borderColor = link.style.getPropertyValue('--accent') || '#000';
    }
  });
})();

// ── Año en footer (fallback por si no hay PHP) ─
const yearEl = document.getElementById('year');
if (yearEl && !yearEl.textContent.trim()) {
  yearEl.textContent = new Date().getFullYear();
}
