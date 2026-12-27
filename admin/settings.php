<?php
require_once __DIR__ . '/../includes/admin_common.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Settings — GDC Events Portal Admin</title>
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
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> Admin Profile</a>
    <a href="settings.php" class="sidebar-link active"><i class="fa fa-gear"></i> Settings</a>
    <a href="../index.php" class="sidebar-link"><i class="fa fa-globe"></i> View Site</a>
  </nav>
  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>
<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Settings</h1>
      <p>Platform and admin account configuration.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar">SA</div>
    </div>
  </div>
  <div class="content">
    <?php if($success): ?>
    <div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(0,212,160,.1);border:1px solid rgba(0,212,160,.3);color:#00D4A0;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(255,92,92,.1);border:1px solid rgba(255,92,92,.3);color:#FF5C5C;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="settings-grid">

      <div class="settings-nav">
        <div class="settings-nav-item active" data-section="general"><i class="fa fa-sliders"></i> General</div>
        <div class="settings-nav-item" data-section="notifications"><i class="fa fa-bell"></i> Notifications</div>
        <div class="settings-nav-item" data-section="security"><i class="fa fa-shield"></i> Security</div>
        <div class="settings-nav-item" data-section="platform"><i class="fa fa-globe"></i> Platform</div>
      </div>

      <div>

        <!-- General -->
        <div class="settings-section active" id="section-general">
          <div class="settings-card">
            <h3>Platform Settings</h3>
            <p class="settings-desc">General configuration for GDC Events Portal.</p>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Maintenance Mode</strong><span>Temporarily disable the platform for users</span></div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text"><strong>User Registration</strong><span>Allow new users to sign up</span></div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Event Registration</strong><span>Allow users to register for events</span></div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
          </div>
        </div>

        <!-- Notifications -->
        <div class="settings-section" id="section-notifications">
          <div class="settings-card">
            <h3>Admin Notifications</h3>
            <p class="settings-desc">Choose what alerts you receive.</p>
            <div class="settings-row">
              <div class="settings-row-text"><strong>New User Alert</strong><span>Notify when new user registers</span></div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Event Full Alert</strong><span>Notify when event seats fill up</span></div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Daily Report</strong><span>Receive daily summary email</span></div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
          </div>
        </div>

        <!-- Security -->
        <div class="settings-section" id="section-security">
          <div class="settings-card">
            <h3>Security Settings</h3>
            <p class="settings-desc">Admin account security.</p>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Two-Factor Authentication</strong><span>Require 2FA for admin login</span></div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Login Activity Log</strong><span>Log all admin login attempts</span></div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
          </div>
        </div>

        <!-- Platform -->
        <div class="settings-section" id="section-platform">
          <div class="settings-card">
            <h3>Platform Info</h3>
            <p class="settings-desc">System information.</p>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Platform Version</strong><span>GDC Events Portal v1.0.0</span></div>
            </div>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Database</strong><span>MySQL — Connected</span></div>
              <span style="color:var(--success);font-size:.82rem;font-weight:700;"><i class="fa fa-circle" style="font-size:.6rem;"></i> Online</span>
            </div>
          </div>
          <div class="danger-zone-card">
            <h3><i class="fa fa-triangle-exclamation"></i> Danger Zone</h3>
            <div class="settings-row">
              <div class="settings-row-text"><strong>Clear All Cache</strong><span>Remove all cached data</span></div>
              <button class="btn-danger"><i class="fa fa-broom"></i> Clear Cache</button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<div class="toast" id="toast"><i class="fa fa-circle-check"></i> <span id="toastMsg"></span></div>
<script src="../assets/js/global.js"></script>
<script src="../assets/js/admin.js"></script>
<style>
/* Settings nav */
.settings-layout { display: grid; grid-template-columns: 220px 1fr; gap: 24px; align-items: start; }
.settings-nav { background: var(--navy-card); border: 1px solid var(--glass-border); border-radius: var(--radius); padding: 12px; display: flex; flex-direction: column; gap: 4px; position: sticky; top: 90px; }
.settings-nav-item { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-radius: 10px; font-size: .9rem; font-weight: 500; color: var(--gray-300); cursor: pointer; transition: all .2s; }
.settings-nav-item:hover { background: var(--glass-bg); color: var(--white); }
.settings-nav-item.active { background: linear-gradient(135deg, rgba(30,94,255,.18), rgba(0,212,255,.06)); color: var(--white); font-weight: 600; border: 1px solid rgba(30,94,255,.25); }
.settings-nav-item i { width: 16px; text-align: center; color: var(--cyan); }
.settings-section { display: none; }
.settings-section.active { display: block; }
.settings-card { background: var(--navy-card); border: 1px solid var(--glass-border); border-radius: var(--radius); padding: 28px; margin-bottom: 20px; }
.settings-card h3 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.05rem; font-weight: 800; margin-bottom: 6px; }
.settings-desc { font-size: .85rem; color: var(--gray-500); margin-bottom: 24px; }
.settings-row { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid var(--glass-border); gap: 20px; }
.settings-row:last-child { border-bottom: none; padding-bottom: 0; }
.settings-row-text strong { display: block; font-size: .9rem; font-weight: 600; margin-bottom: 3px; }
.settings-row-text span { font-size: .82rem; color: var(--gray-500); }
/* Toggle switch */
.toggle-wrap { position: relative; width: 46px; height: 24px; flex-shrink: 0; }
.toggle-wrap input { opacity: 0; width: 0; height: 0; }
.toggle-slider { position: absolute; inset: 0; background: var(--glass-border); border-radius: 50px; cursor: pointer; transition: .3s; }
.toggle-slider::before { content: ''; position: absolute; width: 18px; height: 18px; left: 3px; top: 3px; background: var(--white); border-radius: 50%; transition: .3s; }
.toggle-wrap input:checked + .toggle-slider { background: var(--blue); }
.toggle-wrap input:checked + .toggle-slider::before { transform: translateX(22px); }
@media (max-width: 768px) { .settings-layout { grid-template-columns: 1fr; } .settings-nav { flex-direction: row; overflow-x: auto; position: static; } }
</style>
<script>
document.querySelectorAll('.settings-nav-item').forEach(item => {
  item.addEventListener('click', () => {
    document.querySelectorAll('.settings-nav-item').forEach(i => i.classList.remove('active'));
    document.querySelectorAll('.settings-section').forEach(s => s.classList.remove('active'));
    item.classList.add('active');
    const sec = document.getElementById('section-' + item.dataset.section);
    if (sec) sec.classList.add('active');
  });
});
</script>
</body>
</html>