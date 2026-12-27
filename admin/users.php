<?php
require_once __DIR__ . '/../includes/admin_common.php';

$users = $pdo->query("
    SELECT u.*, COUNT(r.id) AS reg_count
    FROM users u
    LEFT JOIN registrations r ON r.user_id = u.id
    GROUP BY u.id ORDER BY u.created_at DESC
")->fetchAll();

$total_users  = count($users);
$active_users = count(array_filter($users, fn($u) => $u['status'] === 'active'));
$banned_users = count(array_filter($users, fn($u) => $u['status'] === 'banned'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Users — GDC Events Portal Admin</title>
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
    <a href="registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> Registrations <?php if($pending_regs>0): ?><span class="sidebar-badge"><?= $pending_regs ?></span><?php endif; ?></a>
    <a href="users.php" class="sidebar-link active"><i class="fa fa-users"></i> Manage Users</a>
    <div class="sidebar-section-label">Insights</div>
    <a href="reports.php" class="sidebar-link"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications <?php if($notif_count>0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?></a>
    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> Admin Profile</a>
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="/event-management-system/index.php" class="sidebar-link"><i class="fa fa-globe"></i> View Site</a>
  </nav>
  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Manage Users</h1>
      <p>View, edit, and manage all registered users.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar">SA</div>
    </div>
  </div>

  <div class="content">

    <?php
      $new_this_month = count(array_filter($users, fn($u) => date('Y-m', strtotime($u['created_at'])) === date('Y-m')));
    ?>
    <div class="stats-row">
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(30,94,255,.15);color:var(--blue-light);"><i class="fa fa-users"></i></div>
        <div><div class="stat-mini-num"><?= $total_users ?></div><div class="stat-mini-lbl">Total Users</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(0,212,160,.1);color:var(--success);"><i class="fa fa-user-check"></i></div>
        <div><div class="stat-mini-num"><?= $active_users ?></div><div class="stat-mini-lbl">Active</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(0,212,255,.12);color:var(--cyan);"><i class="fa fa-user-plus"></i></div>
        <div><div class="stat-mini-num"><?= $new_this_month ?></div><div class="stat-mini-lbl">New This Month</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(255,92,92,.1);color:var(--danger);"><i class="fa fa-user-xmark"></i></div>
        <div><div class="stat-mini-num"><?= $banned_users ?></div><div class="stat-mini-lbl">Banned</div></div>
      </div>
    </div>

    <div class="action-bar">
      <div class="action-bar-left">
        <div class="search-mini">
          <i class="fa fa-search"></i>
          <input type="text" id="searchInput" placeholder="Search by name or email...">
        </div>
        <select class="filter-select" id="roleFilter" onchange="filterTable()">
          <option value="all">All Roles</option>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
        <select class="filter-select" id="statusFilter" onchange="filterTable()">
          <option value="all">All Status</option>
          <option value="active">Active</option>
          <option value="banned">Banned</option>
        </select>
      </div>
    </div>

    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>User</th>
              <th>Role</th>
              <th>Registered</th>
              <th>Registrations</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <?php if(empty($users)): ?>
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--gray-500);">No users found</td></tr>
            <?php else: foreach($users as $u):
              $init = strtoupper(substr($u['first_name'],0,1).substr($u['last_name'],0,1));
            ?>
            <tr data-role="<?= $u['role'] ?>" data-status="<?= $u['status'] ?>">
              <td>
                <div style="display:flex;align-items:center;gap:10px;">
                  <div class="user-avatar"><?= $init ?></div>
                  <div>
                    <div class="user-name"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></div>
                    <div class="user-email"><?= htmlspecialchars($u['email']) ?></div>
                  </div>
                </div>
              </td>
              <td><span class="pill pill-<?= $u['role']==='admin'?'admin':'user' ?>"><?= ucfirst($u['role']) ?></span></td>
              <td style="color:var(--gray-300);font-size:.83rem;"><?= htmlspecialchars($u['university'] ?? 'N/A') ?></td>
              <td style="color:var(--cyan);font-weight:700;"><?= $u['reg_count'] ?></td>
              <td><span class="pill pill-<?= $u['status']==='active'?'active':'banned' ?>"><?= ucfirst($u['status']) ?></span></td>
              <td>
                <div class="action-btns">
                  <button class="btn-edit" onclick="openUserEditModal(<?= $u['id'] ?>)"><i class="fa fa-pen"></i> Edit</button>
                  <?php if($u['id'] !== (int)$user['id']): ?>
                  <button class="btn-danger" onclick="openDeleteModal(<?= $u['id'] ?>,'<?= htmlspecialchars(addslashes($u['first_name'].' '.$u['last_name'])) ?>')"><i class="fa fa-trash"></i></button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
      </div>
      <div class="empty-state" id="emptyState">
        <i class="fa fa-users-slash"></i>
        <h3>No Users Found</h3>
        <p>Try adjusting your search or filter.</p>
      </div>
    </div>

  </div>
</div>

<!-- EDIT MODAL -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-header">
      <h2>Edit User</h2>
      <button class="modal-close" onclick="closeUserModal('editModal')"><i class="fa fa-xmark"></i></button>
    </div>
    <form onsubmit="handleEdit(event)">
      <div class="form-row-2">
        <div class="form-group">
          <label>First Name</label>
          <div class="input-wrap"><i class="fa fa-user input-icon"></i><input type="text" id="f_fname" required></div>
        </div>
        <div class="form-group">
          <label>Last Name</label>
          <div class="input-wrap"><i class="fa fa-user input-icon"></i><input type="text" id="f_lname" required></div>
        </div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <div class="input-wrap"><i class="fa fa-envelope input-icon"></i><input type="email" id="f_email" required></div>
      </div>
      <div class="form-row-2">
        <div class="form-group">
          <label>Role</label>
          <div class="input-wrap"><i class="fa fa-shield input-icon"></i>
            <select id="f_role"><option value="user">User</option><option value="admin">Admin</option></select>
          </div>
        </div>
        <div class="form-group">
          <label>Status</label>
          <div class="input-wrap"><i class="fa fa-circle-dot input-icon"></i>
            <select id="f_status"><option value="active">Active</option><option value="banned">Banned</option></select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="closeUserModal('editModal')">Cancel</button>
        <button type="submit" class="btn-primary"><i class="fa fa-floppy-disk"></i> Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal-overlay" id="deleteModal">
  <div class="delete-modal">
    <div class="delete-icon"><i class="fa fa-user-xmark"></i></div>
    <h3>Ban / Delete User?</h3>
    <p>Are you sure you want to take action on <strong id="deleteUserName"></strong>? This cannot be undone.</p>
    <div class="delete-modal-btns">
      <button class="btn-cancel" onclick="closeUserModal('deleteModal')">Cancel</button>
      <button class="btn-confirm-delete" onclick="confirmAction()"><i class="fa fa-ban"></i> Confirm</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"><i class="fa fa-circle-check"></i> <span id="toastMsg"></span></div>


<script>
const usersData = <?= json_encode(array_column($users, null, 'id')) ?>;

// called from HTML: onclick="openUserEditModal(id)"
function openUserEditModal(id) {
  const u = usersData[id]; if (!u) return;
  document.getElementById('f_fname').value   = u.first_name;
  document.getElementById('f_lname').value   = u.last_name;
  document.getElementById('f_email').value   = u.email;
  document.getElementById('f_role').value    = u.role;
  document.getElementById('f_status').value  = u.status;
  // store id for submit
  document.getElementById('editModal').dataset.userId = id;
  document.getElementById('editModal').classList.add('open');
}
function closeUserModal(id) { document.getElementById(id).classList.remove('open'); }

function openDeleteModal(id, name) {
  document.getElementById('deleteModal').dataset.userId   = id;
  document.getElementById('deleteUserName').textContent   = name;
  document.getElementById('deleteModal').classList.add('open');
}

function handleEdit(e) {
  e.preventDefault();
  const id     = document.getElementById('editModal').dataset.userId;
  const fname  = document.getElementById('f_fname').value;
  const lname  = document.getElementById('f_lname').value;
  const email  = document.getElementById('f_email').value;
  const role   = document.getElementById('f_role').value;
  const status = document.getElementById('f_status').value;

  fetch('/event-management-system/admin/actions/user-update.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `user_id=${id}&first_name=${encodeURIComponent(fname)}&last_name=${encodeURIComponent(lname)}&email=${encodeURIComponent(email)}&role=${role}&status=${status}`
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) { location.reload(); }
    else { alert(d.error || 'Update failed'); }
  });
}

function confirmAction() {
  const id = document.getElementById('deleteModal').dataset.userId;
  fetch('/event-management-system/admin/actions/user-delete.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `user_id=${id}`
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) { location.reload(); }
    else { alert(d.error || 'Action failed'); }
  });
}

// close on overlay click
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); });
});
</script>
<script src="../assets/js/global.js"></script>
<script src="../assets/js/admin.js"></script>
</body>
</html>