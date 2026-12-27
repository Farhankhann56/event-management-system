/* ═══════════════════════════════════════════════════
   GDC Events Portal — global.js
   Shared JavaScript across ALL dashboard pages
   ═══════════════════════════════════════════════════ */

// ── SIDEBAR TOGGLE (mobile) ──
(function () {
  const toggle  = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');

  if (toggle && sidebar && overlay) {
    toggle.addEventListener('click', () => {
      sidebar.classList.toggle('open');
      overlay.classList.toggle('show');
    });
    overlay.addEventListener('click', () => {
      sidebar.classList.remove('open');
      overlay.classList.remove('show');
    });
  }
})();

// ── TOAST NOTIFICATION ──
function showToast(msg, type = 'success') {
  const toast   = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  if (!toast || !toastMsg) return;

  toastMsg.textContent = msg;
  toast.className = 'toast toast-' + type + ' show';
  toast.querySelector('i').className =
    type === 'success' ? 'fa fa-circle-check' : 'fa fa-circle-xmark';

  setTimeout(() => toast.classList.remove('show'), 3500);
}

// ── CLOSE MODAL ON OVERLAY CLICK ──
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => {
    if (e.target === m) m.classList.remove('open');
  });
});

// ── PASSWORD TOGGLE (auth pages) ──
function togglePassword(fieldId, btn) {
  const input = document.getElementById(fieldId);
  const icon  = btn.querySelector('i');
  if (!input) return;
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'fa fa-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'fa fa-eye';
  }
}

// ── CHECKBOX WRAP CLICK (auth pages) ──
document.querySelectorAll('.checkbox-wrap').forEach(wrap => {
  wrap.addEventListener('click', () => {
    const cb = wrap.querySelector('input[type="checkbox"]');
    if (cb) cb.checked = !cb.checked;
  });
});
