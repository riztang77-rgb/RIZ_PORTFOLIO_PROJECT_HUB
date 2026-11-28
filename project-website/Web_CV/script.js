// ---------- Typed.js role rotation ----------
new Typed('#typedRole', {
  strings: ['Full-Stack Developer', 'UI/UX Enthusiast', 'Problem Solver', 'Lifelong Learner'],
  typeSpeed: 55,
  backSpeed: 30,
  backDelay: 1600,
  smartBackspace: true,
  loop: true,
  cursorChar: '|'
});

// ---------- Nav toggle ----------
const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');
navToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navLinks.classList.remove('open')));

// ---------- Cursor light ----------
const cursorLight = document.getElementById('cursorLight');
window.addEventListener('mousemove', e => {
  document.documentElement.style.setProperty('--mx', e.clientX + 'px');
  document.documentElement.style.setProperty('--my', e.clientY + 'px');
});

// ---------- Scroll reveal ----------
const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
const io = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      const siblings = Array.from(entry.target.parentElement.children).filter(el =>
        el.classList.contains('reveal') || el.classList.contains('reveal-left') || el.classList.contains('reveal-right')
      );
      const idx = siblings.indexOf(entry.target);
      setTimeout(() => entry.target.classList.add('in'), idx * 130);
      io.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });
revealEls.forEach(el => io.observe(el));

// ---------- Skill bars ----------
const skillRows = document.querySelectorAll('.skill-row');
const skillIO = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const fill = entry.target.querySelector('.bar-fill');
      const pct = entry.target.dataset.percent;
      requestAnimationFrame(() => { fill.style.width = pct + '%'; });
      skillIO.unobserve(entry.target);
    }
  });
}, { threshold: 0.4 });
skillRows.forEach(el => skillIO.observe(el));

// ---------- 3D tilt on cards ----------
const tiltCards = document.querySelectorAll('.tilt-card');
tiltCards.forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const cx = rect.width / 2;
    const cy = rect.height / 2;
    const ry = ((x - cx) / cx) * 6;
    const rx = -((y - cy) / cy) * 6;
    card.style.setProperty('--rx', rx + 'deg');
    card.style.setProperty('--ry', ry + 'deg');
    card.style.setProperty('--gx', (x / rect.width) * 100 + '%');
    card.style.setProperty('--gy', (y / rect.height) * 100 + '%');
  });
  card.addEventListener('mouseleave', () => {
    card.style.setProperty('--rx', '0deg');
    card.style.setProperty('--ry', '0deg');
  });
});

// ---------- Active nav link on scroll ----------
const sections = document.querySelectorAll('section[id]');
const navA = document.querySelectorAll('.nav-links a');
window.addEventListener('scroll', () => {
  let current = '';
  sections.forEach(sec => {
    if (window.scrollY >= sec.offsetTop - 140) current = sec.id;
  });
  navA.forEach(a => {
    a.style.color = a.getAttribute('href') === '#' + current ? 'var(--text)' : '';
  });
});
