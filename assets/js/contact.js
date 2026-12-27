/* GDC Events Portal — contact.js */

// Scroll reveal
const revealEls = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
revealEls.forEach(el => observer.observe(el));

// Checkbox toggle
let agreed = false;
function toggleCheck() {
  agreed = !agreed;
  const box = document.getElementById('checkBox');
  if (box) {
    box.style.background     = agreed ? 'var(--blue)' : '';
    box.style.borderColor    = agreed ? 'var(--blue)' : '';
    box.innerHTML            = agreed ? '<i class="fa fa-check" style="color:#fff;font-size:.65rem;"></i>' : '';
  }
}

// Form submit
function submitForm() {
  const fname   = document.getElementById('fname')?.value.trim();
  const email   = document.getElementById('email')?.value.trim();
  const subject = document.getElementById('subject')?.value;
  const message = document.getElementById('message')?.value.trim();

  if (!fname || !email || !subject || !message) {
    alert('Please fill all required fields please!');
    return;
  }
  if (!agreed) {
    alert('Please agree to the Privacy Policy first.');
    return;
  }

  // Hide form, show success
  document.getElementById('formWrap').style.display = 'none';
  document.getElementById('successMsg').classList.add('show');
  window.scrollTo({ top: document.querySelector('.contact-form-card').offsetTop - 100, behavior: 'smooth' });
}

// Reset form
function resetForm() {
  document.getElementById('formWrap').style.display = 'block';
  document.getElementById('successMsg').classList.remove('show');
  document.getElementById('fname').value    = '';
  document.getElementById('lname').value    = '';
  document.getElementById('email').value    = '';
  document.getElementById('phone').value    = '';
  document.getElementById('subject').value  = '';
  document.getElementById('message').value  = '';
  agreed = false;
  const box = document.getElementById('checkBox');
  if (box) { box.style.background = ''; box.style.borderColor = ''; box.innerHTML = ''; }
}

// FAQ accordion
function toggleFaq(btn) {
  const item = btn.closest('.faq-item');
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
  if (!isOpen) item.classList.add('open');
}
