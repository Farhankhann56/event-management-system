<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin('/event-management-system/login.php');
if (isAdmin()) { header('Location: /event-management-system/admin/dashboard.php'); exit; }

$user_id  = currentUser()['id'];
$user     = currentUser();
$initials = strtoupper(substr($user['first_name'],0,1).substr($user['last_name'],0,1));

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=:uid");
$stmt->execute([':uid'=>$user_id]);
$profile = $stmt->fetch();

$stmt2 = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE user_id=:uid");
$stmt2->execute([':uid'=>$user_id]);
$total_regs = $stmt2->fetchColumn();

$notif_count = unreadNotifCount($pdo, $user_id);

$flash   = getFlash();
$success = ($flash && $flash['type']==='success') ? $flash['message'] : '';
$error   = ($flash && $flash['type']==='error')   ? $flash['message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Settings — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/user.css">
</head>
<body>
<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<aside class="sidebar" id="sidebar">
  <a href="../index.php" class="sidebar-logo">
    <div class="sidebar-logo-icon">🎟️</div>
    <div class="sidebar-logo-text"><span class="logo-gdc" style="-webkit-text-fill-color:inherit;background:none;color:#fff;">GDC</span> <span style="color:var(--cyan);">Events</span></div>
  </a>
  <div class="sidebar-user">
    <div class="sidebar-avatar"><?= $initials ?></div>
    <div>
      <div class="sidebar-user-name"><?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?></div>
      <div class="sidebar-user-role"><i class="fa fa-circle"></i> Student Account</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link"><i class="fa fa-grid-2"></i> Dashboard</a>
    <a href="../events.php" class="sidebar-link"><i class="fa fa-calendar-days"></i> Browse Events</a>
    <a href="my-registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> My Registrations <?php if($total_regs>0): ?><span class="sidebar-badge"><?= $total_regs ?></span><?php endif; ?></a>
    <a href="ticket.php" class="sidebar-link"><i class="fa fa-receipt"></i> My Tickets</a>
    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> My Profile</a>
    <a href="settings.php" class="sidebar-link active"><i class="fa fa-gear"></i> Settings</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications <?php if($notif_count>0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?></a>
    <div class="sidebar-section-label">Support</div>
    <a href="../about.php" class="sidebar-link"><i class="fa fa-circle-info"></i> About</a>
    <a href="../contact.php" class="sidebar-link"><i class="fa fa-headset"></i> Help &amp; Support</a>
  </nav>
  <div class="sidebar-bottom">
    <a href="logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>
<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Settings</h1>
      <p>Manage your account preferences and privacy.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><span class="notif-dot"></span></a>
      <div class="topbar-avatar" onclick="window.location.href='profile.php'">AK</div>
    </div>
  </div>
  <div class="content">
    <?php if($success): ?><div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(0,212,160,.1);border:1px solid rgba(0,212,160,.3);color:#00D4A0;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if($error): ?><div style="margin-bottom:16px;padding:13px 18px;border-radius:10px;background:rgba(255,92,92,.1);border:1px solid rgba(255,92,92,.3);color:#FF5C5C;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <div class="settings-grid">

      <!-- Settings Nav -->
      <div class="settings-nav">
        <div class="settings-nav-item active" data-section="notifications"><i class="fa fa-bell"></i> Notifications</div>
        <div class="settings-nav-item" data-section="privacy"><i class="fa fa-shield"></i> Privacy</div>
        <div class="settings-nav-item" data-section="appearance"><i class="fa fa-palette"></i> Appearance</div>
        <div class="settings-nav-item" data-section="account"><i class="fa fa-user-gear"></i> Account</div>
      </div>

      <!-- Settings Content -->
      <div>

        <!-- Notifications Section -->
        <div class="settings-section active" id="section-notifications">
          <div class="settings-card">
            <h3>Email Notifications</h3>
            <p class="settings-desc">Choose which emails you want to receive.</p>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Registration Confirmed</strong>
                <span>Get email when your registration is confirmed</span>
              </div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Event Reminders</strong>
                <span>Get reminded 24 hours before an event</span>
              </div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>New Events</strong>
                <span>Get notified when new events are added</span>
              </div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Newsletter</strong>
                <span>Monthly platform updates and highlights</span>
              </div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
          </div>
        </div>

        <!-- Privacy Section -->
        <div class="settings-section" id="section-privacy">
          <div class="settings-card">
            <h3>Privacy Settings</h3>
            <p class="settings-desc">Control your data and visibility.</p>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Public Profile</strong>
                <span>Allow others to see your profile</span>
              </div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Show Registrations</strong>
                <span>Show which events you've attended</span>
              </div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Data Analytics</strong>
                <span>Help us improve by sharing usage data</span>
              </div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
          </div>
        </div>

        <!-- Appearance Section -->
        <div class="settings-section" id="section-appearance">
          <div class="settings-card">
            <h3>Appearance</h3>
            <p class="settings-desc">Customize your interface.</p>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Dark Mode</strong>
                <span>Currently using dark theme</span>
              </div>
              <label class="toggle-switch"><input type="checkbox" checked><span class="toggle-slider"></span></label>
            </div>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Compact View</strong>
                <span>Show more content with less spacing</span>
              </div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
          </div>
        </div>

        <!-- Account Section -->
        <div class="settings-section" id="section-account">
          <div class="settings-card">
            <h3>Account Settings</h3>
            <p class="settings-desc">Manage your account.</p>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Two-Factor Authentication</strong>
                <span>Add extra security to your account</span>
              </div>
              <label class="toggle-switch"><input type="checkbox"><span class="toggle-slider"></span></label>
            </div>
          </div>
          <div class="danger-zone-card">
            <h3><i class="fa fa-triangle-exclamation"></i> Danger Zone</h3>
            <div class="settings-row">
              <div class="settings-row-text">
                <strong>Delete Account</strong>
                <span>Permanently delete your account and all data</span>
              </div>
              <button class="btn-danger"><i class="fa fa-trash"></i> Delete</button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<div class="toast" id="toast"><i class="fa fa-circle-check"></i> <span id="toastMsg"></span></div>
<script src="../assets/js/global.js"></script>
<script src="../assets/js/user.js"></script>
</body>
</html>