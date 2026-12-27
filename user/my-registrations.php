<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin('/event-management-system/login.php');
if (isAdmin()) {
    header('Location: /event-management-system/admin/dashboard.php');
    exit;
}

$user    = currentUser();
$user_id = $user['id'];
$initials = strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1));

// Flash message
$flash   = getFlash();
$success = ($flash && $flash['type'] === 'success') ? $flash['message'] : '';
$error   = ($flash && $flash['type'] === 'error')   ? $flash['message'] : '';

// Unread notifications
$notif_count = unreadNotifCount($pdo, $user_id);

// All registrations with event + ticket info
$stmt = $pdo->prepare("
    SELECT
        r.id          AS reg_id,
        r.status      AS reg_status,
        r.registered_at,
        e.id          AS event_id,
        e.title,
        e.event_date,
        e.event_time,
        e.venue,
        c.emoji,
        c.color,
        t.ticket_no
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    JOIN categories c ON e.category_id = c.id
    LEFT JOIN tickets t ON t.registration_id = r.id
    WHERE r.user_id = :uid
    ORDER BY e.event_date DESC
");
$stmt->execute([':uid' => $user_id]);
$all_regs = $stmt->fetchAll();

// Counts for filter pills
$total     = count($all_regs);
$upcoming  = 0; $completed = 0; $cancelled = 0;
foreach ($all_regs as $r) {
    if ($r['reg_status'] === 'cancelled') { $cancelled++; continue; }
    if ($r['event_date'] >= date('Y-m-d')) $upcoming++;
    else $completed++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Registrations — GDC Events Portal</title>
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
    <div class="sidebar-avatar"><?= $initials ?></div>
    <div>
      <div class="sidebar-user-name"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
      <div class="sidebar-user-role"><i class="fa fa-circle"></i> Student Account</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link"><i class="fa fa-grid-2"></i> Dashboard</a>
    <a href="../events.php" class="sidebar-link"><i class="fa fa-calendar-days"></i> Browse Events</a>
    <a href="my-registrations.php" class="sidebar-link active"><i class="fa fa-ticket"></i> My Registrations <?php if($total > 0): ?><span class="sidebar-badge"><?= $total ?></span><?php endif; ?></a>
    <a href="ticket.php" class="sidebar-link"><i class="fa fa-receipt"></i> My Tickets</a>

    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> My Profile</a>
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
<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>My Registrations</h1>
      <p>Track and manage all your event registrations.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><span class="notif-dot"></span></a>
      <a href="../events.php" class="topbar-icon-btn"><i class="fa fa-search"></i></a>
      <div class="topbar-avatar" onclick="window.location.href='profile.php'"><?= $initials ?></div>
    </div>
  </div>

  <div class="content">

    <?php if($success): ?><div class="alert alert-success" style="margin-bottom:16px;padding:12px 16px;border-radius:10px;background:rgba(0,212,160,.1);border:1px solid rgba(0,212,160,.3);color:#00D4A0;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-check"></i><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-error" style="margin-bottom:16px;padding:12px 16px;border-radius:10px;background:rgba(255,92,92,.1);border:1px solid rgba(255,92,92,.3);color:#FF5C5C;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-exclamation"></i><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <!-- FILTER BAR -->
    <div class="filter-bar">
      <div class="filter-pills" id="filterPills">
        <div class="pill active" data-status="all">All <span class="count"><?= $total ?></span></div>
        <div class="pill" data-status="upcoming">Upcoming <span class="count"><?= $upcoming ?></span></div>
        <div class="pill" data-status="completed">Completed <span class="count"><?= $completed ?></span></div>
        <div class="pill" data-status="cancelled">Cancelled <span class="count"><?= $cancelled ?></span></div>
      </div>
      <div class="search-mini">
        <i class="fa fa-search"></i>
        <input type="text" id="searchInput" placeholder="Search registrations...">
      </div>
    </div>

    <!-- REGISTRATIONS LIST -->
    <div class="reg-grid" id="regGrid">

      <?php if (empty($all_regs)): ?>
      <!-- empty handled below -->
      <?php else: foreach ($all_regs as $reg):
        $is_cancelled = $reg['reg_status'] === 'cancelled';
        $is_upcoming  = !$is_cancelled && $reg['event_date'] >= date('Y-m-d');
        $status_class = $is_cancelled ? 'cancelled' : ($is_upcoming ? 'upcoming' : 'completed');
        $status_label = $is_cancelled ? 'Cancelled'  : ($is_upcoming ? 'Upcoming'  : 'Completed');
      ?>
      <div class="reg-card" data-status="<?= $status_class ?>" data-title="<?= htmlspecialchars(strtolower($reg['title'])) ?>">
        <div class="reg-icon" style="background:linear-gradient(135deg,<?= htmlspecialchars($reg['color']) ?>33,<?= htmlspecialchars($reg['color']) ?>66);"><?= $reg['emoji'] ?></div>
        <div class="reg-info">
          <div class="reg-title"><?= htmlspecialchars($reg['title']) ?></div>
          <div class="reg-meta">
            <span><i class="fa fa-calendar"></i> <?= formatDate($reg['event_date']) ?></span>
            <span><i class="fa fa-clock"></i> <?= formatTime($reg['event_time']) ?></span>
            <span><i class="fa fa-location-dot"></i> <?= htmlspecialchars($reg['venue']) ?></span>
          </div>
          <?php if ($reg['ticket_no']): ?>
          <div class="reg-ticket-no"><i class="fa fa-ticket"></i> <?= htmlspecialchars($reg['ticket_no']) ?></div>
          <?php endif; ?>
        </div>
        <div class="reg-side">
          <span class="status-pill status-<?= $status_class ?>"><?= $status_label ?></span>
          <div class="reg-actions">
            <?php if (!$is_cancelled && $reg['ticket_no']): ?>
            <a href="ticket.php?reg=<?= $reg['reg_id'] ?>" class="btn-sm btn-sm-primary"><i class="fa fa-eye"></i> View Ticket</a>
            <?php endif; ?>
            <a href="../event-detail.php?id=<?= $reg['event_id'] ?>" class="btn-sm btn-sm-ghost"><i class="fa fa-circle-info"></i> Details</a>
            <?php if ($is_upcoming): ?>
            <button class="btn-sm btn-sm-danger" onclick="cancelReg(this, <?= $reg['reg_id'] ?>)"><i class="fa fa-xmark"></i></button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; endif; ?>

    </div>

    <!-- EMPTY STATE -->
    <div class="empty-state" id="emptyState">
      <i class="fa fa-calendar-xmark"></i>
      <h3>No Registrations Found</h3>
      <p>You haven't registered for any events in this category yet.</p>
      <a href="../events.php" class="btn-sm btn-sm-primary" style="padding:12px 28px;font-size:.9rem;"><i class="fa fa-compass"></i> Browse Events</a>
    </div>

  </div>
</div>


<script src="../assets/js/global.js"></script>
<script src="../assets/js/user.js"></script>
<script>
function cancelReg(btn, regId) {
  if (!confirm('Are you sure you want to cancel this registration?')) return;
  fetch('/event-management-system/user/actions/cancel-reg.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'reg_id=' + regId
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      const card = btn.closest('.reg-card');
      card.style.opacity = '0';
      card.style.transition = 'opacity .3s';
      setTimeout(() => { card.remove(); location.reload(); }, 300);
    } else {
      alert(data.error || 'Error hua, dobara koshish karo');
    }
  });
}
</script>
</body>
</html>