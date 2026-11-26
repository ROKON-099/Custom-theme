document.addEventListener('DOMContentLoaded', function () {
  // Smooth anchor scrolling for same-page links.
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      const target = document.querySelector(link.getAttribute('href'));
      if (target) {
        event.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
  // Demo newsletter form feedback. Replace with a newsletter integration.
  const newsletter = document.querySelector('.newsletter-form');
  if (newsletter) {
    newsletter.addEventListener('submit', function (event) {
      event.preventDefault();
      const input = newsletter.querySelector('input[type="email"]');
      if (input && input.value.trim()) {
        alert('Thanks for subscribing! Connect a newsletter plugin to store subscriptions.');
        input.value = '';
      }
    });
  }
});
