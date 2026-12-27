<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin('/event-management-system/login.php');
if (isAdmin()) {
    header('Location: /event-management-system/admin/dashboard.php');
    exit;
}

$user_id  = currentUser()['id'];
$flash    = getFlash();
$success  = ($flash && $flash['type'] === 'success') ? $flash['message'] : '';
$error    = ($flash && $flash['type'] === 'error')   ? $flash['message'] : '';

// Real profile from DB
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :uid");
$stmt->execute([':uid' => $user_id]);
$profile  = $stmt->fetch();

// Stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE user_id = :uid");
$stmt->execute([':uid' => $user_id]);
$total_regs = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = :uid AND r.status = 'confirmed' AND e.event_date < CURDATE()
");
$stmt->execute([':uid' => $user_id]);
$completed = $stmt->fetchColumn();

// Profile strength
$checks = [
    !empty($profile['email']),
    !empty($profile['first_name']),
    !empty($profile['university']),
    !empty($profile['avatar']),
    !empty($profile['phone']),
];
$strength = count(array_filter($checks)) * 20;

$initials = strtoupper(substr($profile['first_name'],0,1) . substr($profile['last_name'],0,1));
$notif_count = unreadNotifCount($pdo, $user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Profile — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/user.css">
  
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ═══════════════ SIDEBAR ═══════════════ -->
<aside class="sidebar" id="sidebar">
  <a href="../index.php" class="sidebar-logo">
    <div class="sidebar-logo-icon">🎟️</div>
    <div class="sidebar-logo-text"><span class="logo-gdc" style="-webkit-text-fill-color:inherit;background:none;color:#fff;">GDC</span> <span style="color:var(--cyan);">Events</span></div>
  </a>

  <div class="sidebar-user">
    <div class="sidebar-avatar" id="sidebarAvatar"><?= $initials ?></div>
    <div>
      <div class="sidebar-user-name"><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?></div>
      <div class="sidebar-user-role"><i class="fa fa-circle"></i> Student Account</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link"><i class="fa fa-grid-2"></i> Dashboard</a>
    <a href="../events.php" class="sidebar-link"><i class="fa fa-calendar-days"></i> Browse Events</a>
    <a href="my-registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> My Registrations <?php if($total_regs > 0): ?><span class="sidebar-badge"><?= $total_regs ?></span><?php endif; ?></a>
    <a href="ticket.php" class="sidebar-link"><i class="fa fa-receipt"></i> My Tickets</a>

    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link active"><i class="fa fa-user"></i> My Profile</a>
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications <?php if($notif_count > 0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?></a>

    <div class="sidebar-section-label">Support</div>
    <a href="../about.php" class="sidebar-link"><i class="fa fa-circle-info"></i> About</a>
    <a href="../contact.php" class="sidebar-link"><i class="fa fa-headset"></i> Help &amp; Support</a>
  </nav>

  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<!-- ═══════════════ MAIN ═══════════════ -->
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
      <h1>My Profile</h1>
      <p>Manage your personal information and account settings.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><span class="notif-dot"></span></a>
      <a href="../events.php" class="topbar-icon-btn"><i class="fa fa-search"></i></a>
      <div class="topbar-avatar" id="topbarAvatar"><?= $initials ?></div>
    </div>
  </div>

  <div class="content">

    <?php if($success): ?><div style="margin-bottom:16px;padding:12px 16px;border-radius:10px;background:rgba(0,212,160,.1);border:1px solid rgba(0,212,160,.3);color:#00D4A0;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-check"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if($error): ?><div style="margin-bottom:16px;padding:12px 16px;border-radius:10px;background:rgba(255,92,92,.1);border:1px solid rgba(255,92,92,.3);color:#FF5C5C;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-exclamation"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <!-- PROFILE HEADER -->
    <div class="profile-header-card">
      <div class="avatar-upload-wrap">
        <div class="avatar-upload" id="avatarPreview"><?php if($profile['avatar']): ?><img src="/event-management-system/<?= htmlspecialchars($profile['avatar']) ?>" alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;"><?php else: ?><?= $initials ?><?php endif; ?></div>
        <label class="avatar-edit-btn" for="avatarInput"><i class="fa fa-camera"></i></label>
        <input type="file" id="avatarInput" name="avatar" accept="image/*" form="profileForm">
      </div>
      <div class="profile-header-info">
        <h2><?= htmlspecialchars($profile['first_name'] . ' ' . $profile['last_name']) ?></h2>
        <p><i class="fa fa-envelope"></i> <?= htmlspecialchars($profile['email']) ?></p>
        <p><i class="fa fa-graduation-cap"></i> <?= htmlspecialchars($profile['university'] ?? 'University not added') ?></p>
        <div class="verified-badge"><i class="fa fa-circle-check"></i> Verified Account</div>
      </div>
      <div class="profile-header-stats">
        <div class="ph-stat"><div class="ph-stat-num"><?= $total_regs ?></div><div class="ph-stat-lbl">Registrations</div></div>
        <div class="ph-stat"><div class="ph-stat-num"><?= $completed ?></div><div class="ph-stat-lbl">Completed</div></div>
        <div class="ph-stat"><div class="ph-stat-num"><?= $strength ?>%</div><div class="ph-stat-lbl">Profile</div></div>
      </div>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <button class="tab-btn active" data-tab="general"><i class="fa fa-user"></i> General Info</button>
      <button class="tab-btn" data-tab="security"><i class="fa fa-lock"></i> Security</button>
      <button class="tab-btn" data-tab="danger"><i class="fa fa-triangle-exclamation"></i> Danger Zone</button>
    </div>

    <!-- ══ TAB: GENERAL INFO ══ -->
    <div class="tab-content active" id="tab-general">
      <div class="alert alert-success" id="generalSuccess" style="display:none;">
        <i class="fa fa-circle-check"></i> Profile updated successfully!
      </div>

      <div class="card">
        <div class="card-title">Personal Information</div>
        <form id="profileForm" method="POST" action="actions/update-profile.php" enctype="multipart/form-data">
          <div class="form-row-2">
            <div class="form-group">
              <label>First Name</label>
              <div class="input-wrap">
                <i class="fa fa-user input-icon"></i>
                <input type="text" name="first_name" value="<?= htmlspecialchars($profile['first_name']) ?>" required>
              </div>
            </div>
            <div class="form-group">
              <label>Last Name</label>
              <div class="input-wrap">
                <i class="fa fa-user input-icon"></i>
                <input type="text" name="last_name" value="<?= htmlspecialchars($profile['last_name']) ?>" required>
              </div>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label>Email Address</label>
              <div class="input-wrap">
                <i class="fa fa-envelope input-icon"></i>
                <input type="email" name="email" value="<?= htmlspecialchars($profile['email']) ?>" readonly>
              </div>
              <div class="field-hint">Email cannot be changed. Contact support if needed.</div>
            </div>
            <div class="form-group">
              <label>Phone Number</label>
              <div class="input-wrap">
                <i class="fa fa-phone input-icon"></i>
                <input type="tel" name="phone" placeholder="03XX-XXXXXXX" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>">
              </div>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label>University / Organization</label>
              <div class="input-wrap">
                <i class="fa fa-graduation-cap input-icon"></i>
                <input type="text" name="university" value="<?= htmlspecialchars($profile['university'] ?? '') ?>">
              </div>
            </div>
            <div class="form-group">
              <label>Department</label>
              <div class="input-wrap">
                <i class="fa fa-building-columns input-icon"></i>
                <input type="text" name="department" value="<?= htmlspecialchars($profile['department'] ?? '') ?>">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Bio (optional)</label>
            <div class="input-wrap">
              <textarea name="bio" placeholder="Tell us a bit about yourself..."><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-primary"><i class="fa fa-floppy-disk"></i> Save Changes</button>
            <button type="reset" class="btn-secondary"><i class="fa fa-rotate-left"></i> Reset</button>
          </div>
        </form>
      </div>
    </div>

    <!-- ══ TAB: SECURITY ══ -->
    <div class="tab-content" id="tab-security">
      <div class="alert alert-success" id="securitySuccess" style="display:none;">
        <i class="fa fa-circle-check"></i> Password changed successfully!
      </div>

      <div class="card">
        <div class="card-title">Change Password</div>
        <form id="passwordForm" method="POST" action="actions/change-password.php">
          <div class="form-group">
            <label>Current Password</label>
            <div class="input-wrap">
              <i class="fa fa-lock input-icon"></i>
              <input type="password" name="current_password" placeholder="Enter current password" required>
            </div>
          </div>

          <div class="form-row-2">
            <div class="form-group">
              <label>New Password</label>
              <div class="input-wrap">
                <i class="fa fa-lock input-icon"></i>
                <input type="password" name="new_password" id="newPassword" placeholder="Min. 8 characters" required oninput="checkStrength(this.value)">
              </div>
              <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
              <div class="strength-label" id="strength-label">Enter a password</div>
            </div>
            <div class="form-group">
              <label>Confirm New Password</label>
              <div class="input-wrap">
                <i class="fa fa-lock input-icon"></i>
                <input type="password" name="confirm_password" placeholder="Re-enter new password" required>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-primary"><i class="fa fa-key"></i> Update Password</button>
          </div>
        </form>
      </div>

      <div class="card">
        <div class="card-title">Login Sessions</div>
        <div class="danger-row">
          <div class="danger-row-text">
            <strong><i class="fa fa-desktop" style="color:var(--cyan);margin-right:8px;"></i> Windows — Chrome</strong>
            <span>Islamabad, Pakistan · Active now</span>
          </div>
          <span class="verified-badge"><i class="fa fa-circle"></i> Current</span>
        </div>
        <div class="danger-row">
          <div class="danger-row-text">
            <strong><i class="fa fa-mobile-screen" style="color:var(--gray-500);margin-right:8px;"></i> Android — Chrome Mobile</strong>
            <span>Lahore, Pakistan · 2 days ago</span>
          </div>
          <button class="btn-secondary" style="padding:8px 18px;font-size:.82rem;"><i class="fa fa-right-from-bracket"></i> Sign Out</button>
        </div>
      </div>
    </div>

    <!-- ══ TAB: DANGER ZONE ══ -->
    <div class="tab-content" id="tab-danger">
      <div class="card danger-zone">
        <div class="card-title"><i class="fa fa-triangle-exclamation"></i> Danger Zone</div>

        <div class="danger-row">
          <div class="danger-row-text">
            <strong>Deactivate Account</strong>
            <span>Temporarily disable your account. You can reactivate anytime by logging in.</span>
          </div>
          <button class="btn-secondary"><i class="fa fa-pause"></i> Deactivate</button>
        </div>

        <div class="danger-row">
          <div class="danger-row-text">
            <strong>Delete Account Permanently</strong>
            <span>This will permanently delete your account, registrations, and tickets. This cannot be undone.</span>
          </div>
          <button class="btn-danger" onclick="confirmDelete()"><i class="fa fa-trash"></i> Delete Account</button>
        </div>
      </div>
    </div>

  </div>
</div>


<script src="../assets/js/global.js"></script>
<script src="../assets/js/user.js"></script>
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
</script>
</body>
</html>