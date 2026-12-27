<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin('/event-management-system/login.php');
if (isAdmin()) { header('Location: /event-management-system/admin/dashboard.php'); exit; }

$user_id  = currentUser()['id'];
$user     = currentUser();
$initials = strtoupper(substr($user['first_name'],0,1).substr($user['last_name'],0,1));

// Mark all as read when page opens
$pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=:uid")
    ->execute([':uid' => $user_id]);

// Get all notifications
$notifs = $pdo->prepare("
    SELECT * FROM notifications
    WHERE user_id=:uid
    ORDER BY created_at DESC
");
$notifs->execute([':uid' => $user_id]);
$notifs = $notifs->fetchAll();

$total_n  = count($notifs);

// Sidebar badges
$stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE user_id=:uid");
$stmt->execute([':uid'=>$user_id]);
$total_regs = $stmt->fetchColumn();
$notif_count = 0; // just marked all as read
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Notifications — GDC Events Portal</title>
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
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="notifications.php" class="sidebar-link active"><i class="fa fa-bell"></i> Notifications <span class="sidebar-badge">2</span></a>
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
      <h1>Notifications</h1>
      <p>Stay updated with your event activity.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><span class="notif-dot"></span></a>
      <div class="topbar-avatar" onclick="window.location.href='profile.php'">AK</div>
    </div>
  </div>
  <div class="content">

    <div class="notif-filter-bar">
      <div class="filter-pills">
        <div class="filter-pill notif-filter-pill active" data-filter="all">All <span class="count">5</span></div>
        <div class="filter-pill notif-filter-pill" data-filter="unread">Unread <span class="count">2</span></div>
        <div class="filter-pill notif-filter-pill" data-filter="event">Events</div>
        <div class="filter-pill notif-filter-pill" data-filter="ticket">Tickets</div>
      </div>
      <button class="mark-all-btn" onclick="markAllRead()"><i class="fa fa-check-double"></i> Mark all as read</button>
    </div>

    <div class="notif-list">

      <div class="notif-item unread" data-type="ticket">
        <div class="notif-icon" style="background:rgba(0,212,160,.12);color:var(--success);"><i class="fa fa-ticket"></i></div>
        <div class="notif-content">
          <div class="notif-title">Ticket Confirmed — AI Industry Panel 2026</div>
          <div class="notif-desc">Your registration is confirmed. Ticket No: <strong>EMS-2026-021</strong>. Download your ticket from the My Tickets page.</div>
          <div class="notif-time"><i class="fa fa-clock"></i> 2 hours ago</div>
        </div>
      </div>

      <div class="notif-item unread" data-type="event">
        <div class="notif-icon" style="background:rgba(245,158,11,.12);color:var(--warning);"><i class="fa fa-bell"></i></div>
        <div class="notif-content">
          <div class="notif-title">Reminder — Hackathon 2026 is in 3 days!</div>
          <div class="notif-desc">Don't forget — National Hackathon 2026 starts July 10 at 8:00 AM. Venue: GDC Lal Qilla Main Hall.</div>
          <div class="notif-time"><i class="fa fa-clock"></i> 5 hours ago</div>
        </div>
      </div>

      <div class="notif-item" data-type="event">
        <div class="notif-icon" style="background:rgba(30,94,255,.15);color:var(--blue-light);"><i class="fa fa-calendar-plus"></i></div>
        <div class="notif-content">
          <div class="notif-title">New Event Added — UI/UX Fundamentals Workshop</div>
          <div class="notif-desc">A new workshop has been added. Register now — only 80 seats available!</div>
          <div class="notif-time"><i class="fa fa-clock"></i> 1 day ago</div>
        </div>
      </div>

      <div class="notif-item" data-type="ticket">
        <div class="notif-icon" style="background:rgba(0,212,255,.12);color:var(--cyan);"><i class="fa fa-download"></i></div>
        <div class="notif-content">
          <div class="notif-title">Ticket Downloaded — Web Dev Bootcamp</div>
          <div class="notif-desc">You downloaded ticket <strong>EMS-2026-018</strong> on June 10, 2026.</div>
          <div class="notif-time"><i class="fa fa-clock"></i> 3 days ago</div>
        </div>
      </div>

      <div class="notif-item" data-type="event">
        <div class="notif-icon" style="background:rgba(139,92,246,.15);color:#c4b5fd;"><i class="fa fa-circle-check"></i></div>
        <div class="notif-content">
          <div class="notif-title">Account Verified Successfully</div>
          <div class="notif-desc">Your GDC Events Portal account has been verified. You can now register for all events.</div>
          <div class="notif-time"><i class="fa fa-clock"></i> June 1, 2026</div>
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