<?php
require_once __DIR__ . '/../includes/admin_common.php';

$events = $pdo->query("
    SELECT e.*, c.name AS cat_name, c.emoji, c.color
    FROM events e
    JOIN categories c ON e.category_id = c.id
    ORDER BY e.created_at DESC
")->fetchAll();

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$total_events   = count($events);
$active_events  = count(array_filter($events, fn($e) => $e['status'] === 'active'));
$pending_events = count(array_filter($events, fn($e) => $e['status'] === 'pending'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Events — GDC Events Portal Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ═══════════════ SIDEBAR ═══════════════ -->
<aside class="sidebar" id="sidebar">
  <a href="dashboard.php" class="sidebar-logo">
    <div class="sidebar-logo-icon">🎟️</div>
    <div class="sidebar-logo-text"><span class="logo-gdc" style="-webkit-text-fill-color:inherit;background:none;color:#fff;">GDC</span> <span style="color:var(--cyan);">Events</span></div>
    <div class="sidebar-logo-badge">Portal</div>
  </a>
  <div class="sidebar-user">
    <div class="sidebar-avatar"><?= $initials ?></div>
    <div>
      <div class="sidebar-user-name"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
      <div class="sidebar-user-role"><i class="fa fa-circle"></i> Super Admin</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link"><i class="fa fa-grid-2"></i> Dashboard</a>
    <a href="events.php" class="sidebar-link active"><i class="fa fa-calendar-days"></i> Manage Events</a>
    <a href="categories.php" class="sidebar-link"><i class="fa fa-tags"></i> Categories</a>
    <a href="registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> Registrations <?php if($pending_regs>0): ?><span class="sidebar-badge"><?= $pending_regs ?></span><?php endif; ?></a>
    <a href="users.php" class="sidebar-link"><i class="fa fa-users"></i> Manage Users</a>
    <div class="sidebar-section-label">Insights</div>
    <a href="reports.php" class="sidebar-link"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications <?php if($notif_count>0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?></a>
    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> Admin Profile</a>
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="../index.php" class="sidebar-link"><i class="fa fa-globe"></i> View Site</a>
  </nav>
  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<!-- ═══════════════ MAIN ═══════════════ -->
<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Manage Events</h1>
      <p>Add, edit, or delete events from the platform.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar" onclick="window.location.href='profile.php'"><?= $initials ?></div>
    </div>
  </div>

  <div class="content">

    <!-- STATS ROW -->
    <?php
      $full_events    = count(array_filter($events, fn($e) => $e['booked_seats'] >= $e['total_seats']));
      $upcoming_ev    = count(array_filter($events, fn($e) => strtotime($e['event_date']) >= strtotime('today') && $e['status']==='active'));
    ?>
    <div class="stats-row">
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(30,94,255,.15);color:var(--blue-light);"><i class="fa fa-calendar-days"></i></div>
        <div><div class="stat-mini-num"><?= $total_events ?></div><div class="stat-mini-lbl">Total Events</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(0,212,160,.1);color:var(--success);"><i class="fa fa-circle-check"></i></div>
        <div><div class="stat-mini-num"><?= $active_events ?></div><div class="stat-mini-lbl">Active</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(245,158,11,.12);color:var(--warning);"><i class="fa fa-clock"></i></div>
        <div><div class="stat-mini-num"><?= $upcoming_ev ?></div><div class="stat-mini-lbl">Upcoming</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(255,92,92,.1);color:var(--danger);"><i class="fa fa-ban"></i></div>
        <div><div class="stat-mini-num"><?= $full_events ?></div><div class="stat-mini-lbl">Full / Closed</div></div>
      </div>
    </div>

    <?php if($success): ?>
    <div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(0,212,160,.1);border:1px solid rgba(0,212,160,.3);color:#00D4A0;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(255,92,92,.1);border:1px solid rgba(255,92,92,.3);color:#FF5C5C;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <!-- ACTION BAR -->
    <div class="action-bar">
      <div class="action-bar-left">
        <div class="search-mini">
          <i class="fa fa-search"></i>
          <input type="text" id="searchInput" placeholder="Search events...">
        </div>
        <select class="filter-select" id="catFilter" onchange="filterTable()">
          <option value="all">All Categories</option>
          <option value="tech">Tech Talk</option>
          <option value="workshop">Workshop</option>
          <option value="seminar">Seminar</option>
          <option value="sports">Sports</option>
          <option value="competition">Competition</option>
        </select>
        <select class="filter-select" id="statusFilter" onchange="filterTable()">
          <option value="all">All Status</option>
          <option value="active">Active</option>
          <option value="pending">Pending</option>
          <option value="full">Full</option>
          <option value="draft">Draft</option>
        </select>
      </div>
      <button class="btn-primary" onclick="openAddModal()">
        <i class="fa fa-plus"></i> Add New Event
      </button>
    </div>

    <!-- EVENTS TABLE -->
    <div class="card">
      <div class="table-wrap">
        <table id="eventsTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Event</th>
              <th>Category</th>
              <th>Date & Time</th>
              <th>Seats</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <?php if(empty($events)): ?>
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--gray-500);">No events found. Add your first event!</td></tr>
            <?php else: foreach($events as $ev):
              $is_full = $ev['booked_seats'] >= $ev['total_seats'];
              $status  = $is_full ? 'full' : $ev['status'];
              $pill    = match($status) {
                'active'    => 'pill-active',
                'pending'   => 'pill-pending',
                'full'      => 'pill-full',
                'draft'     => 'pill-draft',
                'cancelled' => 'pill-cancelled',
                default     => 'pill-draft'
              };
              $pct = $ev['total_seats'] > 0 ? round($ev['booked_seats']/$ev['total_seats']*100) : 0;
            ?>
            <tr data-cat="<?= htmlspecialchars(strtolower(str_replace(' ','-',$ev['cat_name']))) ?>" data-status="<?= $status ?>">
              <td>
                <div class="event-cell">
                  <div class="event-thumb" style="background:linear-gradient(135deg,<?= htmlspecialchars($ev['color']) ?>33,<?= htmlspecialchars($ev['color']) ?>66);"><?= $ev['emoji'] ?></div>
                  <div>
                    <div class="event-title"><?= htmlspecialchars(mb_substr($ev['title'],0,40)) ?><?= mb_strlen($ev['title'])>40?'...':'' ?></div>
                    <div class="event-sub"><i class="fa fa-location-dot"></i> <?= htmlspecialchars($ev['venue']) ?></div>
                  </div>
                </div>
              </td>
              <td><span class="pill pill-tech"><?= htmlspecialchars($ev['cat_name']) ?></span></td>
              <td style="color:var(--gray-300);font-size:.83rem;"><?= date('M d, Y', strtotime($ev['event_date'])) ?></td>
              <td>
                <div class="seats-wrap">
                  <div class="seats-text"><span><?= $ev['booked_seats'] ?>/<?= $ev['total_seats'] ?></span></div>
                  <div class="seats-bar"><div class="seats-fill" style="width:<?= $pct ?>%;"></div></div>
                </div>
              </td>
              <td><span class="pill <?= $pill ?>"><?= ucfirst($status) ?></span></td>
              <td>
                <div class="action-btns">
                  <button class="btn-edit" onclick="openEditModal(<?= $ev['id'] ?>)"><i class="fa fa-pen"></i> Edit</button>
                  <button class="btn-danger" onclick="openDeleteModal(<?= $ev['id'] ?>, '<?= htmlspecialchars(addslashes($ev['title'])) ?>')"><i class="fa fa-trash"></i></button>
                </div>
              </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
      </div>

      <!-- empty state -->
      <div class="empty-state" id="emptyState">
        <i class="fa fa-calendar-xmark"></i>
        <h3>No Events Found</h3>
        <p>Try changing your search or filter.</p>
      </div>
    </div>

  </div>
</div>

<!-- ═══════════════ ADD / EDIT MODAL ═══════════════ -->
<div class="modal-overlay" id="eventModal">
  <div class="modal">
    <div class="modal-header">
      <h2 id="modalTitle">Add New Event</h2>
      <button class="modal-close" onclick="closeModal()"><i class="fa fa-xmark"></i></button>
    </div>

    <form id="eventForm" action="actions/event-save.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="event_id" id="eventId" value="">

      <!-- Image Upload -->
      <div class="form-group">
        <label>Event Image</label>
        <div class="image-upload-box" onclick="document.getElementById('imageInput').click()">
          <img id="imagePreview" src="" alt="Preview">
          <i class="fa fa-cloud-arrow-up" id="uploadIcon"></i>
          <p><span>Click to upload</span> or drag & drop<br>PNG, JPG up to 5MB</p>
        </div>
        <input type="file" id="imageInput" name="event_image" accept="image/*">
      </div>

      <!-- Title -->
      <div class="form-group">
        <label>Event Title</label>
        <div class="input-wrap">
          <i class="fa fa-heading input-icon"></i>
          <input type="text" name="title" id="f_title" placeholder="e.g. AI Workshop 2026" required>
        </div>
      </div>

      <!-- Category + Status -->
      <div class="form-row-2">
        <div class="form-group">
          <label>Category</label>
          <div class="input-wrap">
            <i class="fa fa-tags input-icon"></i>
            <select name="category_id" id="f_category">
              <option value="">-- Category Select Karo --</option>
              <?php foreach($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= $cat['emoji'] ?> <?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Status</label>
          <div class="input-wrap">
            <i class="fa fa-circle-dot input-icon"></i>
            <select name="status" id="f_status">
              <option value="active">Active</option>
              <option value="pending">Pending</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Date + Time -->
      <div class="form-row-2">
        <div class="form-group">
          <label>Event Date</label>
          <div class="input-wrap">
            <i class="fa fa-calendar input-icon"></i>
            <input type="date" name="event_date" id="f_date" required>
          </div>
        </div>
        <div class="form-group">
          <label>Event Time</label>
          <div class="input-wrap">
            <i class="fa fa-clock input-icon"></i>
            <input type="time" name="event_time" id="f_time" required>
          </div>
        </div>
      </div>

      <!-- Venue + Seats -->
      <div class="form-row-2">
        <div class="form-group">
          <label>Venue</label>
          <div class="input-wrap">
            <i class="fa fa-location-dot input-icon"></i>
            <input type="text" name="venue" id="f_venue" placeholder="e.g. GDC Lal Qilla Auditorium">
          </div>
        </div>
        <div class="form-group">
          <label>Total Seats</label>
          <div class="input-wrap">
            <i class="fa fa-users input-icon"></i>
            <input type="number" name="total_seats" id="f_seats" placeholder="e.g. 150" min="1">
          </div>
        </div>
      </div>

      <!-- Description -->
      <div class="form-group">
        <label>Description</label>
        <div class="input-wrap">
          <textarea name="description" id="f_desc" placeholder="Write event details, agenda, highlights..."></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn-primary"><i class="fa fa-floppy-disk"></i> Save Event</button>
      </div>
    </form>
  </div>
</div>

<!-- ═══════════════ DELETE CONFIRM MODAL ═══════════════ -->
<div class="modal-overlay" id="deleteModal">
  <div class="delete-modal">
    <div class="delete-icon"><i class="fa fa-trash"></i></div>
    <h3>Delete Event?</h3>
    <p>Are you sure you want to delete <strong id="deleteEventName">"Event Name"</strong>? This will also remove all registrations and tickets associated with this event. This action cannot be undone.</p>
    <div class="delete-modal-btns">
      <button class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
      <input type="hidden" id="deleteEventId" name="event_id"><button type="submit" class="btn-confirm-delete"><i class="fa fa-trash"></i> Yes, Delete</button>
    </div>
  </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"><i class="fa fa-circle-check"></i> <span id="toastMsg"></span></div>


<script>
const eventsData   = <?= json_encode(array_column($events, null, 'id')) ?>;
const catsData     = <?= json_encode($categories) ?>;

// Populate category dropdown in modal
window.addEventListener('DOMContentLoaded', () => {
  const sel = document.getElementById('f_category');
  if (sel && sel.options.length <= 1) {
    catsData.forEach(c => {
      const o = new Option(c.emoji + ' ' + c.name, c.id);
      sel.appendChild(o);
    });
  }
});

function openAddModal() {
  document.getElementById('modalTitle').textContent = 'Add New Event';
  document.getElementById('eventId').value = '';
  document.getElementById('eventForm').reset();
  document.getElementById('eventModal').classList.add('open');
}
function openEditModal(id) {
  const ev = eventsData[id]; if (!ev) return;
  document.getElementById('modalTitle').textContent = 'Edit Event';
  document.getElementById('eventId').value    = id;
  document.getElementById('f_title').value    = ev.title;
  document.getElementById('f_category').value = ev.category_id;
  document.getElementById('f_status').value   = ev.status;
  document.getElementById('f_date').value     = ev.event_date;
  document.getElementById('f_time').value     = ev.event_time ? ev.event_time.substring(0,5) : '';
  document.getElementById('f_venue').value    = ev.venue;
  document.getElementById('f_seats').value    = ev.total_seats;
  document.getElementById('f_desc').value     = ev.description || '';
  document.getElementById('eventModal').classList.add('open');
}
function closeModal()       { document.getElementById('eventModal').classList.remove('open'); }
function closeDeleteModal() { document.getElementById('deleteModal').classList.remove('open'); }
function openDeleteModal(id, name) {
  document.getElementById('deleteEventId').value         = id;
  document.getElementById('deleteEventName').textContent = name;
  document.getElementById('deleteModal').classList.add('open');
}
</script>
<script src="../assets/js/global.js"></script>
<script src="../assets/js/admin.js"></script>
</body>
</html>