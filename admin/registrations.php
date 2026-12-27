<?php
require_once __DIR__ . '/../includes/admin_common.php';

$regs = $pdo->query("
    SELECT r.id, r.status AS reg_status, r.registered_at,
           u.first_name, u.last_name, u.email,
           e.title AS event_title, e.event_date,
           c.emoji, c.color,
           t.ticket_no
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    JOIN events e ON r.event_id = e.id
    JOIN categories c ON e.category_id = c.id
    LEFT JOIN tickets t ON t.registration_id = r.id
    ORDER BY r.registered_at DESC
")->fetchAll();

$total_regs = count($regs);
$confirmed  = count(array_filter($regs, fn($r) => $r['reg_status']==='confirmed'));
$pending_r  = count(array_filter($regs, fn($r) => $r['reg_status']==='pending'));
$cancelled  = count(array_filter($regs, fn($r) => $r['reg_status']==='cancelled'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Registrations — GDC Events Portal Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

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
    <a href="events.php" class="sidebar-link"><i class="fa fa-calendar-days"></i> Manage Events</a>
    <a href="categories.php" class="sidebar-link"><i class="fa fa-tags"></i> Categories</a>
    <a href="registrations.php" class="sidebar-link active"><i class="fa fa-ticket"></i> Registrations <?php if($pending_regs>0): ?><span class="sidebar-badge"><?= $pending_regs ?></span><?php endif; ?></a>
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

<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Manage Registrations</h1>
      <p>View and manage all event registrations across the platform.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar">SA</div>
    </div>
  </div>

  <div class="content">

    <div class="stats-row">
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(30,94,255,.15);color:var(--blue-light);"><i class="fa fa-ticket"></i></div>
        <div><div class="stat-mini-num"><?= $total_regs ?></div><div class="stat-mini-lbl">Total Registrations</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(0,212,160,.1);color:var(--success);"><i class="fa fa-circle-check"></i></div>
        <div><div class="stat-mini-num"><?= $confirmed ?></div><div class="stat-mini-lbl">Confirmed</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(245,158,11,.12);color:var(--warning);"><i class="fa fa-clock"></i></div>
        <div><div class="stat-mini-num"><?= $pending_r ?></div><div class="stat-mini-lbl">Pending</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(255,92,92,.1);color:var(--danger);"><i class="fa fa-xmark-circle"></i></div>
        <div><div class="stat-mini-num"><?= $cancelled ?></div><div class="stat-mini-lbl">Cancelled</div></div>
      </div>
    </div>

    <div class="action-bar">
      <div class="action-bar-left">
        <div class="search-mini">
          <i class="fa fa-search"></i>
          <input type="text" id="searchInput" placeholder="Search by user, event or ticket no...">
        </div>
        <select class="filter-select" id="statusFilter" onchange="filterTable()">
          <option value="all">All Status</option>
          <option value="confirmed">Confirmed</option>
          <option value="pending">Pending</option>
          <option value="cancelled">Cancelled</option>
        </select>
        <select class="filter-select" id="eventFilter" onchange="filterTable()">
          <option value="all">All Events</option>
          <option value="ai">AI Industry Panel</option>
          <option value="web">Web Dev Bootcamp</option>
          <option value="cricket">Cricket Championship</option>
          <option value="hackathon">Hackathon 2026</option>
        </select>
      </div>
      <button class="btn-primary" onclick="exportCSV()"><i class="fa fa-file-export"></i> Export CSV</button>
    </div>

    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Ticket No.</th>
              <th>User</th>
              <th>Event</th>
              <th>Reg. Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <?php if(empty($regs)): ?>
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--gray-500);">No registrations found</td></tr>
            <?php else: foreach($regs as $r):
              $init = strtoupper(substr($r['first_name'],0,1).substr($r['last_name'],0,1));
              $pill = match($r['reg_status']) {
                'confirmed'=>'pill-confirmed','pending'=>'pill-pending','cancelled'=>'pill-cancelled',default=>'pill-draft'
              };
            ?>
            <tr data-status="<?= $r['reg_status'] ?>">
              <td>
                <div style="display:flex;align-items:center;gap:10px;">
                  <div class="user-avatar-sm"><?= $init ?></div>
                  <div>
                    <div class="user-name-sm"><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></div>
                    <div class="user-email-sm"><?= htmlspecialchars($r['email']) ?></div>
                  </div>
                </div>
              </td>
              <td>
                <div class="event-cell-sm">
                  <div class="event-icon-sm" style="background:<?= htmlspecialchars($r['color']) ?>22;"><?= $r['emoji'] ?></div>
                  <div>
                    <div class="event-title-sm"><?= htmlspecialchars(mb_substr($r['event_title'],0,30)) ?><?= mb_strlen($r['event_title'])>30?'...':'' ?></div>
                    <div class="event-date-sm"><?= date('M d, Y', strtotime($r['event_date'])) ?></div>
                  </div>
                </div>
              </td>
              <td><?php if($r['ticket_no']): ?><span class="ticket-no"><?= htmlspecialchars($r['ticket_no']) ?></span><?php else: ?><span style="color:var(--gray-500);">—</span><?php endif; ?></td>
              <td style="color:var(--gray-300);font-size:.82rem;"><?= date('M d, Y', strtotime($r['registered_at'])) ?></td>
              <td><span class="pill <?= $pill ?>"><?= ucfirst($r['reg_status']) ?></span></td>
              <td>
                <?php if($r['reg_status'] !== 'cancelled'): ?>
                <button class="btn-danger" onclick="cancelReg(<?= $r['id'] ?>)"><i class="fa fa-ban"></i> Cancel</button>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
      </div>
      <div class="empty-state" id="emptyState">
        <i class="fa fa-ticket-slash"></i>
        <h3>No Registrations Found</h3>
        <p>Try adjusting your search or filter.</p>
      </div>
    </div>

  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal-overlay" id="deleteModal">
  <div class="delete-modal">
    <div class="delete-icon"><i class="fa fa-xmark-circle"></i></div>
    <h3>Cancel Registration?</h3>
    <p>Are you sure you want to cancel ticket <strong id="deleteTicketNo"></strong>? This will notify the user and free up the seat.</p>
    <div class="delete-modal-btns">
      <button class="btn-cancel" onclick="closeDeleteModal()">Go Back</button>
      <button class="btn-confirm-delete" onclick="confirmCancel()"><i class="fa fa-xmark"></i> Cancel Registration</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"><i class="fa fa-circle-check"></i> <span id="toastMsg"></span></div>


<script>
function cancelReg(id) {
  if (!confirm('Are you sure you want to cancel this registration?')) return;
  fetch('/event-management-system/admin/actions/reg-cancel.php', {
    method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'reg_id='+id
  }).then(r=>r.json()).then(d=>{ if(d.success) location.reload(); else alert(d.error||'Error'); });
}
</script>
<script src="../assets/js/global.js"></script>
<script src="../assets/js/admin.js"></script>
</body>
</html>