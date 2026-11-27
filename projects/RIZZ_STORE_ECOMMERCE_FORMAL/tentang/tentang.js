document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.back-button').forEach(btn => btn.addEventListener('click', () => { location.href = '../index.html'; }));
  document.querySelectorAll('[data-page=\"home\"]').forEach(el => el.addEventListener('click', () => location.href = '../index.html'));
});
