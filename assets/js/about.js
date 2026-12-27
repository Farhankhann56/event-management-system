/* GDC Events Portal — about.js */

// Scroll reveal
const revealEls = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
}, { threshold: 0.12 });
revealEls.forEach(el => observer.observe(el));

// Animated stat counter
function animateCounter(el, target, suffix = '') {
  let current = 0;
  const step = Math.ceil(target / 60);
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = current.toLocaleString() + suffix;
    if (current >= target) clearInterval(timer);
  }, 24);
}

const statObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      const nums = e.target.querySelectorAll('.about-stat-num');
      const raw  = ['10', '850', '40', '98'];
      const suf  = ['+', '+', '+', '%'];
      nums.forEach((el, i) => animateCounter(el, parseInt(raw[i]), suf[i]));
      statObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.3 });

const statsGrid = document.querySelector('.about-stats-grid');
if (statsGrid) statObserver.observe(statsGrid);
