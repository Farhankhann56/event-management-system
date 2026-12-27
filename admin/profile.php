<?php
require_once __DIR__ . '/../includes/admin_common.php';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=:id");
$stmt->execute([':id'=>$user['id']]);
$profile = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Profile — GDC Events Portal</title>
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
    <a href="registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> Registrations</a>
    <a href="users.php" class="sidebar-link"><i class="fa fa-users"></i> Manage Users</a>
    <div class="sidebar-section-label">Insights</div>
    <a href="reports.php" class="sidebar-link"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications</a>
    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link active"><i class="fa fa-user"></i> Admin Profile</a>
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="/event-management-system/index.php" class="sidebar-link"><i class="fa fa-globe"></i> View Site</a>
  </nav>
  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>
<style>
.tabs { display: flex; gap: 8px; margin-bottom: 22px; border-bottom: 1px solid var(--glass-border); }
.tab-btn { padding: 12px 22px; border-radius: 10px 10px 0 0; font-size: .9rem; font-weight: 600; background: transparent; border: none; color: var(--gray-500); cursor: pointer; transition: all .2s; display: flex; align-items: center; gap: 8px; position: relative; font-family: 'Inter', sans-serif; }
.tab-btn:hover { color: var(--gray-300); }
.tab-btn.active { color: var(--white); }
.tab-btn.active::after { content: ''; position: absolute; bottom: -1px; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, var(--blue), var(--cyan)); border-radius: 2px; }
.tab-content { display: none; }
.tab-content.active { display: block; }
</style>
<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Admin Profile</h1>
      <p>Manage your administrator account.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar"><?= $initials ?></div>
    </div>
  </div>
  <div class="content">
    <?php if($success): ?>
    <div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(0,212,160,.1);border:1px solid rgba(0,212,160,.3);color:#00D4A0;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(255,92,92,.1);border:1px solid rgba(255,92,92,.3);color:#FF5C5C;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Profile Header + Form (avatar inside form) -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="tab-general"><i class="fa fa-user"></i> General Info</button>
      <button class="tab-btn" data-tab="tab-security"><i class="fa fa-lock"></i> Security</button>
    </div>

    <!-- General Info Tab -->
    <div class="tab-content active" id="tab-general">
      <div class="card">
        <form id="adminProfileForm" method="POST" action="actions/admin-profile-save.php" enctype="multipart/form-data">

          <!-- Avatar inside form -->
          <div class="admin-profile-header" style="margin-bottom:24px;">
            <div class="admin-avatar-wrap">
              <div class="admin-avatar-big" id="adminAvatarPreview">
                <?php if(!empty($profile['avatar'])): ?>
                <img src="/event-management-system/<?= htmlspecialchars($profile['avatar']) ?>"
                     alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                <?php else: ?><?= $initials ?><?php endif; ?>
              </div>
              <label class="admin-avatar-edit" for="adminAvatarInput"><i class="fa fa-camera"></i></label>
              <input type="file" id="adminAvatarInput" name="avatar" accept="image/*" style="display:none;">
            </div>
            <div class="admin-profile-info">
              <h2><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?></h2>
              <p><i class="fa fa-envelope"></i> <?= htmlspecialchars($profile['email']) ?></p>
              <p><i class="fa fa-shield-halved"></i> Super Administrator</p>
              <div class="admin-badge-role"><i class="fa fa-circle" style="font-size:.5rem;"></i> Admin</div>
            </div>
          </div>

          <div class="card-title" style="margin-bottom:18px;">Personal Information</div>
          <div class="form-row-2">
            <div class="form-group">
              <label>First Name</label>
              <div class="input-wrap"><i class="fa fa-user input-icon"></i><input type="text" name="first_name" value="<?= htmlspecialchars($profile['first_name']) ?>" required></div>
            </div>
            <div class="form-group">
              <label>Last Name</label>
              <div class="input-wrap"><i class="fa fa-user input-icon"></i><input type="text" name="last_name" value="<?= htmlspecialchars($profile['last_name']) ?>" required></div>
            </div>
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <div class="input-wrap"><i class="fa fa-envelope input-icon"></i><input type="email" value="<?= htmlspecialchars($profile['email']) ?>" readonly style="opacity:.6;cursor:not-allowed;"></div>
          </div>
          <div class="form-group">
            <label>Phone</label>
            <div class="input-wrap"><i class="fa fa-phone input-icon"></i><input type="tel" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" placeholder="Phone number"></div>
          </div>
          <div style="margin-top:8px;">
            <button type="submit" class="btn-primary"><i class="fa fa-floppy-disk"></i> Save Changes</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Security Tab -->
    <div class="tab-content" id="tab-security">
      <div class="card">
        <div class="card-title">Change Password</div>
        <form method="POST" action="actions/admin-password-save.php">
          <div class="form-group">
            <label>Current Password</label>
            <div class="input-wrap"><i class="fa fa-lock input-icon"></i><input type="password" name="current_password" placeholder="Enter current password" required></div>
          </div>
          <div class="form-row-2">
            <div class="form-group">
              <label>New Password</label>
              <div class="input-wrap"><i class="fa fa-lock input-icon"></i><input type="password" name="new_password" placeholder="Min. 8 characters" required></div>
            </div>
            <div class="form-group">
              <label>Confirm Password</label>
              <div class="input-wrap"><i class="fa fa-lock input-icon"></i><input type="password" name="confirm_password" placeholder="Re-enter password" required></div>
            </div>
          </div>
          <button type="submit" class="btn-primary"><i class="fa fa-key"></i> Update Password</button>
        </form>
      </div>
    </div>

  </div>
</div>
<div class="toast" id="toast"><i class="fa fa-circle-check"></i> <span id="toastMsg"></span></div>
<script src="../assets/js/global.js"></script>
<script src="../assets/js/admin.js"></script>
<script>
// Tab switching
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    const target = document.getElementById(btn.dataset.tab);
    if (target) target.classList.add('active');
  });
});

// Avatar preview
const adminAvatarInput = document.getElementById('adminAvatarInput');
if (adminAvatarInput) {
  adminAvatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
      // Show preview in avatar div
      const previewDiv = document.getElementById('adminAvatarPreview');
      if (previewDiv) {
        previewDiv.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">';
      }
    };
    reader.readAsDataURL(file);
  });
}
</script>
</body>
</html>