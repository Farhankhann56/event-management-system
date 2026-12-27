/* ═══════════════════════════════════════════════════
   GDC Events Portal — user.js
   JavaScript for user dashboard pages
   ═══════════════════════════════════════════════════ */

/* ────────────────────────────────────
   MY REGISTRATIONS PAGE
   ──────────────────────────────────── */

// Filter pills
const filterPills = document.querySelectorAll('.filter-pill, .pill[data-status]');
filterPills.forEach(pill => {
  pill.addEventListener('click', () => {
    filterPills.forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    filterRegistrations();
  });
});

// Search input
const searchInputUser = document.getElementById('searchInput');
if (searchInputUser) {
  searchInputUser.addEventListener('input', filterRegistrations);
}

function filterRegistrations() {
  const activePill = document.querySelector('.filter-pill.active, .pill.active[data-status]');
  const activeStatus = activePill ? activePill.dataset.status : 'all';
  const searchVal = document.getElementById('searchInput')?.value.toLowerCase().trim() || '';
  const cards = document.querySelectorAll('.reg-card');
  const regGrid = document.getElementById('regGrid');
  let visibleCount = 0;

  cards.forEach(card => {
    const matchesStatus = activeStatus === 'all' || card.dataset.status === activeStatus;
    const matchesSearch = (card.dataset.title || card.textContent.toLowerCase()).includes(searchVal);
    const show = matchesStatus && matchesSearch;
    card.style.display = show ? '' : 'none';
    if (show) visibleCount++;
  });

  const emptyState = document.getElementById('emptyState');
  if (emptyState) emptyState.classList.toggle('show', visibleCount === 0);
  if (regGrid) regGrid.style.display = visibleCount === 0 ? 'none' : 'flex';
}

// Cancel registration
function cancelReg(btn) {
  if (confirm('Are you sure you want to cancel this registration?')) {
    const card = btn.closest('.reg-card');
    if (!card) return;
    card.style.transition = 'opacity .3s, transform .3s';
    card.style.opacity = '0';
    card.style.transform = 'translateX(-20px)';
    setTimeout(() => card.remove(), 300);
  }
}

/* ────────────────────────────────────
   PROFILE PAGE — TABS
   ──────────────────────────────────── */

const tabBtns = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');

tabBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    tabBtns.forEach(b => b.classList.remove('active'));
    tabContents.forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    const target = document.getElementById(btn.dataset.tab);
    if (target) target.classList.add('active');
  });
});

// Avatar upload preview
const avatarInput = document.getElementById('avatarInput');
if (avatarInput) {
  avatarInput.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      const avatarImg = document.querySelector('.avatar-upload img');
      const avatarInitials = document.querySelector('.avatar-upload');
      if (avatarImg) {
        avatarImg.src = e.target.result;
      } else if (avatarInitials) {
        const img = document.createElement('img');
        img.src = e.target.result;
        avatarInitials.innerHTML = '';
        avatarInitials.appendChild(img);
      }
    };
    reader.readAsDataURL(file);
  });
}

// Profile form save
// profileForm submits normally to PHP — no preventDefault

// Password form save
// passwordForm submits normally to PHP — no preventDefault

/* ────────────────────────────────────
   TICKET PAGE
   ──────────────────────────────────── */

// Barcode generate
const barcode = document.getElementById('barcode');
if (barcode) {
  for (let i = 0; i < 40; i++) {
    const bar = document.createElement('div');
    bar.style.height = (Math.random() * 20 + 12) + 'px';
    barcode.appendChild(bar);
  }
}

// Ticket tabs
document.querySelectorAll('.ticket-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.ticket-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
  });
});

// Download PDF
function downloadPDF() {
  const ticket = document.getElementById('ticket-1');
  html2canvas(ticket, { backgroundColor: '#0A1628', scale: 2 }).then(canvas => {
    const imgData = canvas.toDataURL('image/png');
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p', 'mm', 'a4');
    const pageWidth = pdf.internal.pageSize.getWidth();
    const imgWidth = pageWidth - 20;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;
    pdf.setFillColor(10, 22, 40);
    pdf.rect(0, 0, pageWidth, pdf.internal.pageSize.getHeight(), 'F');
    pdf.addImage(imgData, 'PNG', 10, 15, imgWidth, imgHeight);
    pdf.save('GDC Events Portal-Ticket-EMS-2026-021.pdf');
  });
}

/* ══════════════════════════
   NOTIFICATIONS PAGE
   ══════════════════════════ */
function markAllRead() {
  document.querySelectorAll('.notif-item.unread').forEach(item => {
    item.classList.remove('unread');
    const dot = item.querySelector('::before');
  });
  showToast('All notifications marked as read!');
}

// Notification filter pills
const notifPills = document.querySelectorAll('.notif-filter-pill');
notifPills.forEach(pill => {
  pill.addEventListener('click', () => {
    notifPills.forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    const filter = pill.dataset.filter;
    document.querySelectorAll('.notif-item').forEach(item => {
      if (filter === 'all') { item.style.display = ''; return; }
      if (filter === 'unread') item.style.display = item.classList.contains('unread') ? '' : 'none';
      else item.style.display = item.dataset.type === filter ? '' : 'none';
    });
  });
});

/* ══════════════════════════
   SETTINGS PAGE
   ══════════════════════════ */
const settingsNavItems = document.querySelectorAll('.settings-nav-item');
const settingsSections = document.querySelectorAll('.settings-section');
settingsNavItems.forEach(item => {
  item.addEventListener('click', () => {
    settingsNavItems.forEach(i => i.classList.remove('active'));
    settingsSections.forEach(s => s.classList.remove('active'));
    item.classList.add('active');
    const target = document.getElementById('section-' + item.dataset.section);
    if (target) target.classList.add('active');
  });
});