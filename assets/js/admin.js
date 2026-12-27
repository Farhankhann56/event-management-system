/* ═══════════════════════════════════════════════════
   GDC Events Portal — admin.js
   Clean version — no fake data, no preventDefault
   ═══════════════════════════════════════════════════ */

/* ────────────────────────────────────
   IMAGE PREVIEW
   ──────────────────────────────────── */
const imageInput = document.getElementById('imageInput');
if (imageInput) {
  imageInput.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      const prev = document.getElementById('imagePreview');
      const icon = document.getElementById('uploadIcon');
      if (prev) { prev.src = e.target.result; prev.style.display = 'block'; }
      if (icon) icon.style.display = 'none';
    };
    reader.readAsDataURL(file);
  });
}

/* ────────────────────────────────────
   EVENTS PAGE — modal open/close
   eventsData injected by PHP in events.php
   ──────────────────────────────────── */
function openAddModal() {
  document.getElementById('modalTitle').textContent = 'Add New Event';
  document.getElementById('eventId').value = '';
  document.getElementById('eventForm')?.reset();
  const prev = document.getElementById('imagePreview');
  const icon = document.getElementById('uploadIcon');
  if (prev) { prev.style.display = 'none'; }
  if (icon) { icon.style.display = 'block'; }
  document.getElementById('eventModal')?.classList.add('open');
}

function openEditModal(id) {
  // eventsData is injected by PHP in events.php as JSON
  if (typeof eventsData === 'undefined' || !eventsData[id]) return;
  const ev = eventsData[id];
  document.getElementById('modalTitle').textContent = 'Edit Event';
  document.getElementById('eventId').value    = id;
  document.getElementById('f_title').value    = ev.title || '';
  document.getElementById('f_category').value = ev.category_id || '';
  document.getElementById('f_status').value   = ev.status || 'active';
  document.getElementById('f_date').value     = ev.event_date || '';
  document.getElementById('f_time').value     = ev.event_time ? ev.event_time.substring(0,5) : '';
  document.getElementById('f_venue').value    = ev.venue || '';
  document.getElementById('f_seats').value    = ev.total_seats || '';
  document.getElementById('f_desc').value     = ev.description || '';
  const prev = document.getElementById('imagePreview');
  const icon = document.getElementById('uploadIcon');
  if (prev) prev.style.display = 'none';
  if (icon) icon.style.display = 'block';
  document.getElementById('eventModal')?.classList.add('open');
}

function closeModal() {
  document.getElementById('eventModal')?.classList.remove('open');
}

/* ────────────────────────────────────
   DELETE MODAL
   ──────────────────────────────────── */
function openDeleteModal(id, name) {
  const nameEl = document.getElementById('deleteEventName') ||
                 document.getElementById('deleteCatName')   ||
                 document.getElementById('deleteUserName');
  if (nameEl) nameEl.textContent = name;
  
  const idEl = document.getElementById('deleteEventId') ||
               document.getElementById('deleteCatId')   ||
               document.getElementById('deleteUserId');
  if (idEl) idEl.value = id;
  
  document.getElementById('deleteModal')?.classList.add('open');
}

function closeDeleteModal() {
  document.getElementById('deleteModal')?.classList.remove('open');
}

/* ────────────────────────────────────
   SEARCH + FILTER TABLE
   ──────────────────────────────────── */
function filterTable() {
  const search = (document.getElementById('searchInput')?.value || '').toLowerCase();
  const cat    = document.getElementById('catFilter')?.value    || 'all';
  const status = document.getElementById('statusFilter')?.value || 'all';
  const rows   = document.querySelectorAll('#tableBody tr');
  let visible  = 0;

  rows.forEach(row => {
    const text    = row.textContent.toLowerCase();
    const rowCat  = row.dataset.cat    || '';
    const rowStat = row.dataset.status || '';
    const show    = text.includes(search) &&
                    (cat    === 'all' || rowCat  === cat) &&
                    (status === 'all' || rowStat === status);
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });

  const empty = document.getElementById('emptyState');
  if (empty) empty.classList.toggle('show', visible === 0);
}

const searchInput = document.getElementById('searchInput');
if (searchInput) searchInput.addEventListener('input', filterTable);

const catFilter    = document.getElementById('catFilter');
const statusFilter = document.getElementById('statusFilter');
const roleFilter   = document.getElementById('roleFilter');
if (catFilter)    catFilter.addEventListener('change', filterTable);
if (statusFilter) statusFilter.addEventListener('change', filterTable);
if (roleFilter)   roleFilter.addEventListener('change', filterTable);

/* ────────────────────────────────────
   USERS PAGE
   usersData injected by PHP in users.php
   ──────────────────────────────────── */
function openUserEditModal(id) {
  if (typeof usersData === 'undefined' || !usersData[id]) return;
  const u = usersData[id];
  document.getElementById('editUserId').value = id;
  document.getElementById('f_fname').value    = u.first_name || '';
  document.getElementById('f_lname').value    = u.last_name  || '';
  document.getElementById('f_email').value    = u.email      || '';
  document.getElementById('f_role').value     = u.role       || 'user';
  document.getElementById('f_status').value   = u.status     || 'active';
  document.getElementById('editModal')?.classList.add('open');
}

function closeUserModal(modalId) {
  document.getElementById(modalId)?.classList.remove('open');
}

/* ────────────────────────────────────
   CATEGORIES PAGE
   ──────────────────────────────────── */
let selectedEmoji = '🎤';

function selectEmoji(btn) {
  document.querySelectorAll('.emoji-btn').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
  selectedEmoji = btn.dataset.emoji;
  const inp = document.getElementById('emojiInput');
  if (inp) inp.value = selectedEmoji;
}

function editCat(id, name, emoji, color) {
  document.getElementById('catId').value    = id;
  document.getElementById('catName').value  = name;
  document.getElementById('catColor').value = color;
  const inp = document.getElementById('emojiInput');
  if (inp) inp.value = emoji;
  selectedEmoji = emoji;
  
  const formTitle   = document.getElementById('formTitle');
  const submitLabel = document.getElementById('submitLabel');
  const resetBtn    = document.getElementById('resetBtn');
  if (formTitle)   formTitle.textContent   = 'Edit Category';
  if (submitLabel) submitLabel.textContent = 'Update Category';
  if (resetBtn)    resetBtn.style.display  = 'flex';
  
  document.querySelectorAll('.emoji-btn').forEach(b => {
    b.classList.toggle('selected', b.dataset.emoji === emoji);
  });
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function delCat(id, name) {
  const idEl   = document.getElementById('deleteCatId');
  const nameEl = document.getElementById('deleteCatName');
  if (idEl)   idEl.value          = id;
  if (nameEl) nameEl.textContent  = name;
  document.getElementById('deleteModal')?.classList.add('open');
}

function resetForm() {
  document.getElementById('catForm')?.reset();
  const catId = document.getElementById('catId');
  if (catId) catId.value = '';
  const inp = document.getElementById('emojiInput');
  if (inp) inp.value = '🎤';
  const formTitle   = document.getElementById('formTitle');
  const submitLabel = document.getElementById('submitLabel');
  const resetBtn    = document.getElementById('resetBtn');
  if (formTitle)   formTitle.textContent   = 'Add New Category';
  if (submitLabel) submitLabel.textContent = 'Add Category';
  if (resetBtn)    resetBtn.style.display  = 'none';
  document.querySelectorAll('.emoji-btn').forEach((b,i) => b.classList.toggle('selected', i===0));
  selectedEmoji = '🎤';
}

// Sync emoji click to hidden input
document.querySelectorAll('.emoji-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const inp = document.getElementById('emojiInput');
    if (inp) inp.value = btn.dataset.emoji;
  });
});

/* ────────────────────────────────────
   REGISTRATIONS — cancel via fetch
   ──────────────────────────────────── */
function cancelReg(id) {
  if (!confirm('Are you sure you want to cancel this registration?')) return;
  fetch('/event-management-system/admin/actions/reg-cancel.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'reg_id=' + id
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) location.reload();
    else alert(d.error || 'Error hua');
  });
}

/* ────────────────────────────────────
   EXPORT CSV
   ──────────────────────────────────── */
function exportCSV() {
  window.location.href = '/event-management-system/admin/actions/export-csv.php';
}
