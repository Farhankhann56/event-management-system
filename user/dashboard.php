<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — user/dashboard.php
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';

// Login required — admin ko user dashboard access nahi
requireLogin('/event-management-system/login.php');
if (isAdmin()) {
    header('Location: /event-management-system/admin/dashboard.php');
    exit;
}

$user = currentUser();
$user_id = $user['id'];

// ── STATS ────────────────────────────────────────
$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'confirmed') AS confirmed,
        SUM(status = 'cancelled') AS cancelled
    FROM registrations
    WHERE user_id = :uid
");
$stmt->execute([':uid' => $user_id]);
$stats = $stmt->fetch();

// Upcoming events (confirmed registrations, future date)
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = :uid
    AND r.status = 'confirmed'
    AND e.event_date >= CURDATE()
");
$stmt->execute([':uid' => $user_id]);
$upcoming_count = $stmt->fetchColumn();

// Completed events (past date)
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = :uid
    AND r.status = 'confirmed'
    AND e.event_date < CURDATE()
");
$stmt->execute([':uid' => $user_id]);
$completed_count = $stmt->fetchColumn();

// This week upcoming
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = :uid
    AND r.status = 'confirmed'
    AND e.event_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
");
$stmt->execute([':uid' => $user_id]);
$week_count = $stmt->fetchColumn();

// Total tickets
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM tickets t
    JOIN registrations r ON t.registration_id = r.id
    WHERE r.user_id = :uid
");
$stmt->execute([':uid' => $user_id]);
$ticket_count = $stmt->fetchColumn();

// ── UPCOMING REGISTRATIONS (latest 4) ────────────
$stmt = $pdo->prepare("
    SELECT
        r.id AS reg_id,
        r.status AS reg_status,
        e.title,
        e.event_date,
        e.event_time,
        e.venue,
        c.emoji,
        c.color
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    JOIN categories c ON e.category_id = c.id
    WHERE r.user_id = :uid
    AND e.event_date >= CURDATE()
    ORDER BY e.event_date ASC
    LIMIT 4
");
$stmt->execute([':uid' => $user_id]);
$upcoming_regs = $stmt->fetchAll();

// ── RECENT ACTIVITY (latest 4) ───────────────────
$stmt = $pdo->prepare("
    SELECT
        r.registered_at,
        e.title,
        r.status
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.user_id = :uid
    ORDER BY r.registered_at DESC
    LIMIT 4
");
$stmt->execute([':uid' => $user_id]);
$activities = $stmt->fetchAll();

// ── PROFILE STRENGTH ─────────────────────────────
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :uid");
$stmt->execute([':uid' => $user_id]);
$profile = $stmt->fetch();

$strength = 0;
$checks = [
    'email'      => !empty($profile['email']),
    'name'       => !empty($profile['first_name']),
    'university' => !empty($profile['university']),
    'avatar'     => !empty($profile['avatar']),
    'phone'      => !empty($profile['phone']),
];
foreach ($checks as $v) { if ($v) $strength += 20; }

// Unread notifications
$notif_count = unreadNotifCount($pdo, $user_id);

// Initials for avatar
$initials = strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Dashboard — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/user.css">
  
</head>
<body>

<!-- ═══════════════ MOBILE TOGGLE ═══════════════ -->
<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ═══════════════ SIDEBAR ═══════════════ -->
<aside class="sidebar" id="sidebar">
  <a href="../index.php" class="sidebar-logo">
    <div class="sidebar-logo-icon">🎟️</div>
    <div class="sidebar-logo-text"><span class="logo-gdc" style="-webkit-text-fill-color:inherit;background:none;color:#fff;">GDC</span> <span style="color:var(--cyan);">Events</span></div>
  </a>

  <div class="sidebar-user">
    <div class="sidebar-avatar"><?= $initials ?></div>
    <div>
      <div class="sidebar-user-name"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
      <div class="sidebar-user-role"><i class="fa fa-circle"></i> Student Account</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link active">
      <i class="fa fa-grid-2"></i> Dashboard
    </a>
    <a href="../events.php" class="sidebar-link">
      <i class="fa fa-calendar-days"></i> Browse Events
    </a>
    <a href="my-registrations.php" class="sidebar-link">
      <i class="fa fa-ticket"></i> My Registrations
      <?php if($stats['total'] > 0): ?><span class="sidebar-badge"><?= $stats['total'] ?></span><?php endif; ?>
    </a>
    <a href="ticket.php" class="sidebar-link">
      <i class="fa fa-receipt"></i> My Tickets
    </a>

    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link">
      <i class="fa fa-user"></i> My Profile
    </a>
    <a href="settings.php" class="sidebar-link">
      <i class="fa fa-gear"></i> Settings
    </a>
    <a href="notifications.php" class="sidebar-link">
      <i class="fa fa-bell"></i> Notifications
      <?php if($notif_count > 0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?>
    </a>

    <div class="sidebar-section-label">Support</div>
    <a href="../about.php" class="sidebar-link">
      <i class="fa fa-circle-info"></i> About
    </a>
    <a href="../contact.php" class="sidebar-link">
      <i class="fa fa-headset"></i> Help &amp; Support
    </a>
  </nav>

  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout">
      <i class="fa fa-right-from-bracket"></i> Logout
    </a>
  </div>
</aside>

<!-- ═══════════════ MAIN ═══════════════ -->
<div class="main">

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="topbar-title">
      <h1>Dashboard</h1>
      <p>Welcome back! Here's what's happening with your events.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn">
        <i class="fa fa-bell"></i>
        <span class="notif-dot"></span>
      </a>
      <a href="../events.php" class="topbar-icon-btn">
        <i class="fa fa-search"></i>
      </a>
      <div class="topbar-profile" onclick="window.location.href='profile.php'">
        <div class="topbar-avatar"><?= $initials ?></div>
      </div>
    </div>
  </div>

  <div class="content">

    <!-- WELCOME BANNER -->
    <div class="welcome-banner">
      <div class="welcome-text">
        <h2>Welcome back, <?= htmlspecialchars($user['first_name']) ?>! 👋</h2>
        <p>You have <span><?= $week_count ?> upcoming event<?= $week_count != 1 ? 's' : '' ?></span> this week. Don't forget to download your ticket.</p>
      </div>
      <a href="../events.php" class="btn-primary" style="padding:11px 26px;border-radius:8px;background:var(--blue);color:#fff;text-decoration:none;font-weight:700;font-size:.9rem;display:flex;align-items:center;gap:8px;">
        <i class="fa fa-compass"></i> Explore Events
      </a>
    </div>

    <!-- STAT CARDS -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(30,94,255,.15);color:var(--blue-light);"><i class="fa fa-calendar-check"></i></div>
          <div class="stat-trend trend-up"><i class="fa fa-arrow-up"></i> 2 new</div>
        </div>
        <div class="stat-num"><?= $stats['total'] ?? 0 ?></div>
        <div class="stat-label">Registered Events</div>
      </div>

      <div class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(0,212,255,.12);color:var(--cyan);"><i class="fa fa-ticket"></i></div>
        </div>
        <div class="stat-num"><?= $ticket_count ?></div>
        <div class="stat-label">Tickets Generated</div>
      </div>

      <div class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(0,212,160,.1);color:var(--success);"><i class="fa fa-circle-check"></i></div>
        </div>
        <div class="stat-num"><?= $completed_count ?></div>
        <div class="stat-label">Events Completed</div>
      </div>

      <div class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(245,158,11,.12);color:var(--warning);"><i class="fa fa-clock"></i></div>
        </div>
        <div class="stat-num"><?= $week_count ?></div>
        <div class="stat-label">Upcoming This Week</div>
      </div>
    </div>

    <!-- TWO COLUMN GRID -->
    <div class="dashboard-grid">

      <!-- LEFT COLUMN -->
      <div>
        <!-- Upcoming Events -->
        <div class="card">
          <div class="card-header">
            <h3>Upcoming Registrations</h3>
            <a href="my-registrations.php">View All</a>
          </div>

          <?php if (empty($upcoming_regs)): ?>
          <div style="text-align:center;padding:40px 20px;color:var(--gray-500);">
            <i class="fa fa-calendar-xmark" style="font-size:2rem;margin-bottom:12px;display:block;"></i>
            <p>No upcoming registrations found</p>
            <a href="../events.php" style="color:var(--cyan);font-size:.85rem;">Browse Events &rarr;</a>
          </div>
          <?php else: foreach ($upcoming_regs as $reg): ?>
          <div class="event-row">
            <div class="event-row-icon" style="background:linear-gradient(135deg,<?= htmlspecialchars($reg['color']) ?>22,<?= htmlspecialchars($reg['color']) ?>44);"><?= $reg['emoji'] ?></div>
            <div class="event-row-info">
              <div class="event-row-title"><?= htmlspecialchars($reg['title']) ?></div>
              <div class="event-row-meta">
                <span><i class="fa fa-calendar"></i> <?= formatDate($reg['event_date']) ?></span>
                <span><i class="fa fa-location-dot"></i> <?= htmlspecialchars($reg['venue']) ?></span>
              </div>
            </div>
            <div class="event-row-action">
              <span class="status-pill status-<?= $reg['reg_status'] ?>"><?= ucfirst($reg['reg_status']) ?></span>
            </div>
          </div>
          <?php endforeach; endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="card">
          <div class="card-header">
            <h3>Quick Actions</h3>
          </div>
          <div class="quick-actions">
            <a href="../events.php" class="quick-action">
              <i class="fa fa-magnifying-glass"></i>
              <span>Find Events</span>
            </a>
            <a href="my-registrations.php" class="quick-action">
              <i class="fa fa-list-check"></i>
              <span>My Registrations</span>
            </a>
            <a href="ticket.php" class="quick-action">
              <i class="fa fa-download"></i>
              <span>Download Ticket</span>
            </a>
            <a href="profile.php" class="quick-action">
              <i class="fa fa-user-pen"></i>
              <span>Edit Profile</span>
            </a>
            <a href="settings.php" class="quick-action">
              <i class="fa fa-lock"></i>
              <span>Change Password</span>
            </a>
            <a href="../contact.php" class="quick-action">
              <i class="fa fa-headset"></i>
              <span>Get Help</span>
            </a>
          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN -->
      <div>
        <!-- Profile Completeness -->
        <div class="card">
          <div class="card-header">
            <h3>Profile Strength</h3>
          </div>
          <div class="progress-ring-wrap">
            <div class="progress-ring">
              <svg width="130" height="130" viewBox="0 0 130 130">
                <circle cx="65" cy="65" r="56" fill="none" stroke="rgba(255,255,255,.08)" stroke-width="10"/>
                <circle cx="65" cy="65" r="56" fill="none" stroke="url(#grad)" stroke-width="10"
                  stroke-linecap="round"
                  stroke-dasharray="351.86"
                  stroke-dashoffset="<?= round(351.86 * (1 - $strength/100)) ?>"/>
                <defs>
                  <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#1E5EFF"/>
                    <stop offset="100%" stop-color="#00D4FF"/>
                  </linearGradient>
                </defs>
              </svg>
              <div class="progress-ring-text">
                <div class="progress-ring-num"><?= $strength ?>%</div>
                <div class="progress-ring-lbl">Complete</div>
              </div>
            </div>

            <div class="progress-checklist">
              <div class="checklist-item done"><i class="fa fa-circle-check"></i> <span>Email verified</span></div>
              <div class="checklist-item done"><i class="fa fa-circle-check"></i> <span>Basic info added</span></div>
              <div class="checklist-item done"><i class="fa fa-circle-check"></i> <span>University added</span></div>
              <div class="checklist-item todo"><i class="fa fa-circle"></i> <span>Upload profile picture</span></div>
            </div>
          </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
          <div class="card-header">
            <h3>Recent Activity</h3>
          </div>
          <div class="timeline">
            <?php if (empty($activities)): ?>
            <div style="text-align:center;padding:30px;color:var(--gray-500);font-size:.88rem;">
              No recent activity
            </div>
            <?php else: foreach ($activities as $act):
              $time_diff = time() - strtotime($act['registered_at']);
              if ($time_diff < 3600) $time_str = round($time_diff/60) . ' minutes ago';
              elseif ($time_diff < 86400) $time_str = round($time_diff/3600) . ' hours ago';
              else $time_str = round($time_diff/86400) . ' days ago';
            ?>
            <div class="timeline-item">
              <div class="timeline-dot" style="background:rgba(0,212,160,.1);color:var(--success);"><i class="fa fa-ticket"></i></div>
              <div class="timeline-content">
                <div class="timeline-title">Registered for <?= htmlspecialchars($act['title']) ?></div>
                <div class="timeline-time"><?= $time_str ?></div>
              </div>
            </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


<script src="../assets/js/global.js"></script>
<script src="../assets/js/user.js"></script>
</body>
</html>