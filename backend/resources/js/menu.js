// Script do menu responsivo
const menuToggle = document.getElementById("menu-toggle");
const menu = document.getElementById("menu");

menuToggle.addEventListener("click", () => {
  menu.classList.toggle("show");
});


document.addEventListener('DOMContentLoaded', () => {
  const section = document.getElementById('como-funciona');

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target); // Para rodar só uma vez
      }
    });
  });

  if (section) {
    observer.observe(section);
  }
});

document.addEventListener('DOMContentLoaded', () => {
  const section = document.getElementById('dashboard_demo');

  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target); // Para rodar só uma vez
      }
    });
  });

  if (section) {
    observer.observe(section);
  }
});