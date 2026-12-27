<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — admin/dashboard.php
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin('/event-management-system/admin/login.php');

$user     = currentUser();
$initials = strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1));

// ── STAT CARDS ───────────────────────────────────
$total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$total_users  = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$total_regs   = $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$upcoming_events = $pdo->query("SELECT COUNT(*) FROM events WHERE event_date >= CURDATE() AND status='active'")->fetchColumn();
$pending_regs    = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status='pending'")->fetchColumn();
$week_events     = $pdo->query("SELECT COUNT(*) FROM events WHERE event_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)")->fetchColumn();

// ── MONTHLY REGISTRATIONS CHART ──────────────────
$monthly = $pdo->query("
    SELECT MONTH(registered_at) AS mon, COUNT(*) AS cnt
    FROM registrations
    WHERE YEAR(registered_at) = YEAR(CURDATE())
    GROUP BY MONTH(registered_at)
    ORDER BY mon
")->fetchAll();

$months_data = array_fill(1, 12, 0);
foreach ($monthly as $m) {
    $months_data[(int)$m['mon']] = (int)$m['cnt'];
}
$max_val = max($months_data) ?: 1;

// ── RECENT EVENTS (5) ────────────────────────────
$recent_events = $pdo->query("
    SELECT e.id, e.title, e.venue, e.event_date, e.total_seats, e.booked_seats, e.status,
           c.name AS cat_name, c.emoji, c.color
    FROM events e
    JOIN categories c ON e.category_id = c.id
    ORDER BY e.created_at DESC
    LIMIT 5
")->fetchAll();

// ── CATEGORY BREAKDOWN ───────────────────────────
$cat_breakdown = $pdo->query("
    SELECT c.name, c.color, COUNT(e.id) AS cnt
    FROM categories c
    LEFT JOIN events e ON e.category_id = c.id
    GROUP BY c.id
    ORDER BY cnt DESC
")->fetchAll();
$max_cat = max(array_column($cat_breakdown, 'cnt') ?: [1]);

// ── RECENT ACTIVITY (registrations + new users) ──
$activity = $pdo->query("
    (SELECT
        CONCAT(u.first_name,' ',u.last_name) AS actor,
        CONCAT('registered for an event') AS action,
        r.registered_at AS time,
        'reg' AS type
     FROM registrations r
     JOIN users u ON r.user_id = u.id
     JOIN events e ON r.event_id = e.id
     ORDER BY r.registered_at DESC LIMIT 3)
    UNION ALL
    (SELECT
        CONCAT(first_name,' ',last_name),
        'created a new account',
        created_at,
        'user'
     FROM users WHERE role='user'
     ORDER BY created_at DESC LIMIT 2)
    ORDER BY time DESC LIMIT 5
")->fetchAll();

// ── NOTIFICATION COUNT ───────────────────────────
$notif_count = $pdo->query("
    SELECT COUNT(*) FROM notifications WHERE is_read=0
")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ═══════════════ SIDEBAR ═══════════════ -->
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
    <a href="dashboard.php" class="sidebar-link active"><i class="fa fa-grid-2"></i> Dashboard</a>
    <a href="events.php" class="sidebar-link"><i class="fa fa-calendar-days"></i> Manage Events</a>
    <a href="categories.php" class="sidebar-link"><i class="fa fa-tags"></i> Categories</a>
    <a href="registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> Registrations <?php if($pending_regs > 0): ?><span class="sidebar-badge"><?= $pending_regs ?></span><?php endif; ?></a>
    <a href="users.php" class="sidebar-link"><i class="fa fa-users"></i> Manage Users</a>

    <div class="sidebar-section-label">Insights</div>
    <a href="reports.php" class="sidebar-link"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications <?php if($notif_count > 0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?></a>

    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> Admin Profile</a>
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="../index.php" class="sidebar-link"><i class="fa fa-globe"></i> View Site</a>
  </nav>

  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<!-- ═══════════════ MAIN ═══════════════ -->
<div class="main">

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="topbar-title">
      <h1>Admin Dashboard</h1>
      <p>Overview of your platform's performance and activity.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn">
        <i class="fa fa-bell"></i><?php if($notif_count > 0): ?><span class="notif-dot"></span><?php endif; ?>
      </a>
      <a href="events.php" class="topbar-icon-btn" title="Add New Event"><i class="fa fa-plus"></i></a>
      <div class="topbar-avatar" onclick="window.location.href='profile.php'"><?= $initials ?></div>
    </div>
  </div>

  <div class="content">

    <!-- WELCOME BANNER -->
    <div class="welcome-banner">
      <div class="welcome-text">
        <h2>Welcome back, <?= htmlspecialchars($user['first_name']) ?>! 👋</h2>
        <p>You have <span><?= $pending_regs ?> pending registration<?= $pending_regs != 1 ? 's' : '' ?></span> to review and <span><?= $week_events ?> event<?= $week_events != 1 ? 's' : '' ?></span> happening this week.</p>
      </div>
      <a href="events.php" class="btn-primary">
        <i class="fa fa-plus"></i> Create New Event
      </a>
    </div>

    <!-- STAT CARDS -->
    <div class="stats-grid">
      <a href="events.php" class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(30,94,255,.15);color:var(--blue-light);"><i class="fa fa-calendar-days"></i></div>
          <div class="stat-trend trend-up"><i class="fa fa-arrow-up"></i> 8%</div>
        </div>
        <div class="stat-num"><?= $total_events ?></div>
        <div class="stat-label">Total Events</div>
      </a>

      <a href="users.php" class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(0,212,255,.12);color:var(--cyan);"><i class="fa fa-users"></i></div>
          <div class="stat-trend trend-up"><i class="fa fa-arrow-up"></i> 12%</div>
        </div>
        <div class="stat-num"><?= number_format($total_users) ?></div>
        <div class="stat-label">Total Users</div>
      </a>

      <a href="registrations.php" class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(0,212,160,.1);color:var(--success);"><i class="fa fa-ticket"></i></div>
          <div class="stat-trend trend-up"><i class="fa fa-arrow-up"></i> 24%</div>
        </div>
        <div class="stat-num"><?= number_format($total_regs) ?></div>
        <div class="stat-label">Total Registrations</div>
      </a>

      <a href="events.php" class="stat-card">
        <div class="stat-card-top">
          <div class="stat-icon" style="background:rgba(245,158,11,.12);color:var(--warning);"><i class="fa fa-clock"></i></div>
          <div class="stat-trend trend-down"><i class="fa fa-arrow-down"></i> 3%</div>
        </div>
        <div class="stat-num"><?= $upcoming_events ?></div>
        <div class="stat-label">Upcoming Events</div>
      </a>
    </div>

    <!-- DASHBOARD GRID -->
    <div class="dashboard-grid">

      <!-- LEFT -->
      <div>

        <!-- BAR CHART -->
        <div class="card">
          <div class="card-header">
            <h3>Registrations Overview — 2026</h3>
            <a href="reports.php">Full Report</a>
          </div>
          <div class="chart-wrap">
            <?php
            $month_labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            $cur_month = (int)date('n');
            foreach ($months_data as $mon => $cnt):
              $pct = $max_val > 0 ? round(($cnt / $max_val) * 100) : 5;
              $pct = max($pct, 5);
              $is_current = ($mon === $cur_month);
            ?>
            <div class="chart-bar-col">
              <div class="chart-bar <?= $is_current ? 'highlight' : '' ?>" style="height:<?= $pct ?>%;">
                <span class="chart-bar-val"><?= $cnt > 0 ? number_format($cnt) : '' ?></span>
              </div>
              <div class="chart-bar-label"><?= $month_labels[$mon-1] ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- EVENTS TABLE -->
        <div class="card">
          <div class="card-header">
            <h3>Recent Events</h3>
            <a href="events.php">Manage All →</a>
          </div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Event</th>
                  <th>Category</th>
                  <th>Date</th>
                  <th>Seats</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($recent_events)): ?>
                <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--gray-500);">No events found</td></tr>
                <?php else: foreach ($recent_events as $ev):
                  $pill_class = match($ev['status']) {
                    'active'    => 'pill-active',
                    'pending'   => 'pill-pending',
                    'draft'     => 'pill-draft',
                    'cancelled' => 'pill-cancelled',
                    default     => 'pill-draft'
                  };
                  $is_full = $ev['booked_seats'] >= $ev['total_seats'];
                  if ($is_full) { $pill_class = 'pill-full'; $ev['status'] = 'Full'; }
                ?>
                <tr>
                  <td>
                    <div class="table-event-cell">
                      <div class="table-event-icon" style="background:linear-gradient(135deg,<?= htmlspecialchars($ev['color']) ?>33,<?= htmlspecialchars($ev['color']) ?>66);"><?= $ev['emoji'] ?></div>
                      <div>
                        <div class="table-event-title"><?= htmlspecialchars(substr($ev['title'], 0, 35)) . (strlen($ev['title']) > 35 ? '...' : '') ?></div>
                        <div class="table-event-sub"><?= htmlspecialchars($ev['venue']) ?></div>
                      </div>
                    </div>
                  </td>
                  <td><span class="pill pill-tech"><?= htmlspecialchars($ev['cat_name']) ?></span></td>
                  <td style="color:var(--gray-300);font-size:.83rem;"><?= date('M d, Y', strtotime($ev['event_date'])) ?></td>
                  <td style="color:var(--cyan);font-weight:700;font-size:.85rem;"><?= $ev['booked_seats'] ?>/<?= $ev['total_seats'] ?></td>
                  <td><span class="pill <?= $pill_class ?>"><?= ucfirst($ev['status']) ?></span></td>
                </tr>
                <?php endforeach; endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>

      <!-- RIGHT -->
      <div>

        <!-- QUICK ACTIONS -->
        <div class="card">
          <div class="card-header"><h3>Quick Actions</h3></div>
          <div class="quick-actions">
            <a href="events.php" class="quick-action">
              <i class="fa fa-plus-circle"></i><span>Add Event</span>
            </a>
            <a href="categories.php" class="quick-action">
              <i class="fa fa-tags"></i><span>Categories</span>
            </a>
            <a href="users.php" class="quick-action">
              <i class="fa fa-user-gear"></i><span>Manage Users</span>
            </a>
            <a href="reports.php" class="quick-action">
              <i class="fa fa-file-export"></i><span>Export Report</span>
            </a>
          </div>
        </div>

        <!-- CATEGORY BREAKDOWN -->
        <div class="card">
          <div class="card-header"><h3>Events by Category</h3></div>
          <div class="cat-breakdown">
            <?php if (empty($cat_breakdown)): ?>
            <p style="color:var(--gray-500);font-size:.85rem;text-align:center;padding:20px;">No categories found</p>
            <?php else: foreach ($cat_breakdown as $cat):
              $pct = $max_cat > 0 ? round(($cat['cnt'] / $max_cat) * 100) : 0;
            ?>
            <div class="cat-row">
              <div class="cat-row-label">
                <span class="cat-dot" style="background:<?= htmlspecialchars($cat['color']) ?>;"></span>
                <?= htmlspecialchars($cat['name']) ?>
              </div>
              <div class="cat-row-bar">
                <div class="cat-row-fill" style="width:<?= $pct ?>%;background:<?= htmlspecialchars($cat['color']) ?>;"></div>
              </div>
              <div class="cat-row-num"><?= $cat['cnt'] ?></div>
            </div>
            <?php endforeach; endif; ?>
          </div>
        </div>

        <!-- RECENT ACTIVITY -->
        <div class="card">
          <div class="card-header"><h3>Recent Activity</h3></div>
          <div class="timeline">
            <?php if (empty($activity)): ?>
            <p style="color:var(--gray-500);font-size:.85rem;text-align:center;padding:20px;">No recent activity</p>
            <?php else: foreach ($activity as $act):
              $diff = time() - strtotime($act['time']);
              if ($diff < 3600) $t = round($diff/60) . ' min ago';
              elseif ($diff < 86400) $t = round($diff/3600) . ' hours ago';
              else $t = round($diff/86400) . ' days ago';
              $icon  = $act['type'] === 'reg' ? 'fa-user-plus' : 'fa-user';
              $color = $act['type'] === 'reg' ? 'rgba(0,212,160,.1);color:var(--success)' : 'rgba(0,212,255,.12);color:var(--cyan)';
            ?>
            <div class="timeline-item">
              <div class="timeline-dot" style="background:<?= $color ?>;"><i class="fa <?= $icon ?>"></i></div>
              <div class="timeline-content">
                <div class="timeline-title"><strong><?= htmlspecialchars($act['actor']) ?></strong> <?= htmlspecialchars($act['action']) ?></div>
                <div class="timeline-time"><?= $t ?></div>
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
<script src="../assets/js/admin.js"></script>
</body>
</html>