<?php
require_once __DIR__ . '/../includes/admin_common.php';

$notifs = $pdo->query("
    SELECT n.*, CONCAT(u.first_name,' ',u.last_name) AS user_name
    FROM notifications n
    JOIN users u ON n.user_id = u.id
    ORDER BY n.created_at DESC LIMIT 50
")->fetchAll();

$total_n  = count($notifs);
$unread_n = count(array_filter($notifs, fn($n) => !$n['is_read']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Notifications — GDC Events Portal Admin</title>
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
    <a href="notifications.php" class="sidebar-link active"><i class="fa fa-bell"></i> Notifications <?php if($notif_count>0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?></a>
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
      <h1>Notifications</h1>
      <p>Platform activity and admin alerts.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar">SA</div>
    </div>
  </div>
  <div class="content">

    <div class="notif-filter-bar">
      <div class="filter-pills" style="display:flex;gap:10px;flex-wrap:wrap;">
        <div class="filter-pill notif-filter-pill active" data-filter="all">All <span class="count"><?= $total_n ?></span></div>
        <div class="filter-pill notif-filter-pill" data-filter="unread">Unread <span class="count"><?= $unread_n ?></span></div>
        <div class="filter-pill notif-filter-pill" data-filter="user">Users</div>
        <div class="filter-pill notif-filter-pill" data-filter="event">Events</div>
      </div>
      <button class="mark-all-btn" onclick="markAllRead()"><i class="fa fa-check-double"></i> Mark all as read</button>
    </div>

    <div class="notif-list">

      <?php if(empty($notifs)): ?>
      <!-- shown by empty state -->
      <?php else: foreach($notifs as $n):
        $icons = ['event'=>'fa-calendar-days','ticket'=>'fa-ticket','cancel'=>'fa-ban','general'=>'fa-bell'];
        $icon  = $icons[$n['type']] ?? 'fa-bell';
        $diff  = time() - strtotime($n['created_at']);
        $t = $diff < 3600 ? round($diff/60).' min ago' : ($diff < 86400 ? round($diff/3600).' hours ago' : round($diff/86400).' days ago');
      ?>
      <div class="notif-item <?= $n['is_read']?'':'unread' ?>" data-type="<?= $n['type'] ?>">
        <div class="notif-icon" style="background:rgba(30,94,255,.12);color:var(--blue-light);"><i class="fa <?= $icon ?>"></i></div>
        <div class="notif-body">
          <div class="notif-title"><?= htmlspecialchars($n['title']) ?> <span style="font-size:.75rem;color:var(--gray-500);">— <?= htmlspecialchars($n['user_name']) ?></span></div>
          <div class="notif-text"><?= htmlspecialchars($n['message']) ?></div>
          <div class="notif-time"><?= $t ?></div>
        </div>
        <?php if(!$n['is_read']): ?><div class="notif-unread-dot"></div><?php endif; ?>
      </div>
      <?php endforeach; endif; ?>
      >