<?php
require_once __DIR__ . '/../includes/admin_common.php';

$monthly = $pdo->query("
    SELECT MONTH(registered_at) AS mon, COUNT(*) AS cnt
    FROM registrations WHERE YEAR(registered_at)=YEAR(CURDATE())
    GROUP BY MONTH(registered_at) ORDER BY mon
")->fetchAll();
$months_data = array_fill(1,12,0);
foreach($monthly as $m) $months_data[(int)$m['mon']] = (int)$m['cnt'];
$max_val = max($months_data) ?: 1;

$total_regs   = $pdo->query("SELECT COUNT(*) FROM registrations WHERE status='confirmed'")->fetchColumn();
$total_events = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$total_users  = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();

// Avg fill rate
$fill = $pdo->query("SELECT AVG(booked_seats/total_seats)*100 FROM events WHERE total_seats>0")->fetchColumn();
$avg_fill = round($fill ?? 0);

// Top 5 events
$top_events = $pdo->query("
    SELECT e.title, e.event_date, c.emoji, c.color, c.name AS cat_name,
           COUNT(r.id) AS reg_count
    FROM events e
    LEFT JOIN registrations r ON r.event_id = e.id AND r.status='confirmed'
    JOIN categories c ON e.category_id = c.id
    GROUP BY e.id ORDER BY reg_count DESC LIMIT 5
")->fetchAll();

// Category breakdown
$cat_stats = $pdo->query("
    SELECT c.name, c.color, c.emoji,
           COUNT(DISTINCT e.id) AS event_count,
           COUNT(r.id) AS reg_count
    FROM categories c
    LEFT JOIN events e ON e.category_id = c.id
    LEFT JOIN registrations r ON r.event_id = e.id AND r.status='confirmed'
    GROUP BY c.id ORDER BY reg_count DESC
")->fetchAll();
$max_regs = max(array_column($cat_stats, 'reg_count') ?: [1]);

// New users this month
$new_users_month = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role='user' AND MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())
")->fetchColumn();
$new_users_last = $pdo->query("
    SELECT COUNT(*) FROM users
    WHERE role='user' AND MONTH(created_at)=MONTH(DATE_SUB(CURDATE(),INTERVAL 1 MONTH))
    AND YEAR(created_at)=YEAR(DATE_SUB(CURDATE(),INTERVAL 1 MONTH))
")->fetchColumn();
$user_growth = $new_users_last > 0 ? round(($new_users_month - $new_users_last) / $new_users_last * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Reports — GDC Events Portal Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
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
    <a href="reports.php" class="sidebar-link active"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications</a>
    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> Admin Profile</a>
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="../index.php" class="sidebar-link"><i class="fa fa-globe"></i> View Site</a>
  </nav>
  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Reports & Analytics</h1>
      <p>Platform-wide statistics and event performance data.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar"><?= $initials ?></div>
    </div>
  </div>

  <div class="content">

    <!-- DATE FILTER + EXPORT -->
    <div class="action-bar">
      <div class="date-filter">
        <label>From:</label>
        <input type="date" id="dateFrom" value="2026-01-01">
        <label>To:</label>
        <input type="date" id="dateTo" value="2026-06-18">
        <button class="btn-secondary" id="applyDate" style="padding:9px 20px;">
          <i class="fa fa-filter"></i> Apply Filter
        </button>
      </div>
      <div class="export-btns">
        <button class="btn-export" data-export="csv"><i class="fa fa-file-csv"></i> CSV</button>
        <button class="btn-export" data-export="excel"><i class="fa fa-file-excel"></i> Excel</button>
        <button class="btn-export" data-export="pdf"><i class="fa fa-file-pdf"></i> PDF</button>
      </div>
    </div>

    <!-- SUMMARY STATS -->
    <div class="report-stats">
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(30,94,255,.15);color:var(--blue-light);"><i class="fa fa-ticket"></i></div>
        <div><div class="stat-mini-num"><?= number_format($total_regs) ?></div><div class="stat-mini-lbl">Confirmed Registrations</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(0,212,160,.1);color:var(--success);"><i class="fa fa-calendar-check"></i></div>
        <div><div class="stat-mini-num"><?= $total_events ?></div><div class="stat-mini-lbl">Total Events</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(0,212,255,.12);color:var(--cyan);"><i class="fa fa-users"></i></div>
        <div><div class="stat-mini-num"><?= number_format($total_users) ?></div><div class="stat-mini-lbl">Registered Users</div></div>
      </div>
      <div class="stat-mini">
        <div class="stat-mini-icon" style="background:rgba(245,158,11,.12);color:var(--warning);"><i class="fa fa-percent"></i></div>
        <div><div class="stat-mini-num"><?= $avg_fill ?>%</div><div class="stat-mini-lbl">Avg. Fill Rate</div></div>
      </div>
    </div>

    <!-- MAIN REPORT GRID -->
    <div class="report-grid">

      <!-- LEFT COLUMN -->
      <div>

        <!-- Registrations Bar Chart -->
        <div class="card">
          <div class="card-header">
            <h3>Monthly Registrations — 2026</h3>
            <span style="font-size:.82rem;color:var(--gray-500);">Jan – Jun</span>
          </div>
          <div class="chart-wrap">
            <?php
            $mlabels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            $cur = (int)date('n');
            foreach($months_data as $mon => $cnt):
              $pct = max(round($cnt/$max_val*100), 5);
            ?>
            <div class="chart-bar-col">
              <div class="chart-bar <?= $mon===$cur?'highlight':'' ?>" style="height:<?= $pct ?>%;">
                <span class="chart-bar-val"><?= $cnt>0?number_format($cnt):'' ?></span>
              </div>
              <div class="chart-bar-label"><?= $mlabels[$mon-1] ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Top Events by Registrations -->
        <div class="card">
          <div class="card-header">
            <h3>Top Events by Registrations</h3>
            <a href="events.php">View All</a>
          </div>
          <?php if(empty($top_events)): ?>
          <div style="text-align:center;padding:30px;color:var(--gray-500);">No event data available</div>
          <?php else:
          $rank_classes = ['gold','silver','bronze','',''];
          foreach($top_events as $i => $ev): ?>
          <div class="top-event-row">
            <div class="top-event-rank <?= $rank_classes[$i] ?? '' ?>"><?= $i+1 ?></div>
            <div class="top-event-icon" style="background:<?= htmlspecialchars($ev['color']) ?>33;"><?= $ev['emoji'] ?></div>
            <div class="top-event-info">
              <div class="top-event-name"><?= htmlspecialchars(mb_substr($ev['title'],0,30)) ?><?= mb_strlen($ev['title'])>30?'...':'' ?></div>
              <div class="top-event-cat"><?= htmlspecialchars($ev['cat_name']) ?></div>
            </div>
            <div class="top-event-regs"><div class="num"><?= $ev['reg_count'] ?></div><div class="lbl">registrations</div></div>
          </div>
          <?php endforeach; endif; ?>
        </div>

      </div>

      <!-- RIGHT COLUMN -->
      <div>

        <!-- Donut Chart — Events by Category (REAL DB) -->
        <div class="card">
          <div class="card-header"><h3>Events by Category</h3></div>
          <div class="donut-wrap">
            <?php
            // Build donut from real cat_stats
            $circumference = 2 * M_PI * 54; // ~339.3
            $total_cat_events = array_sum(array_column($cat_stats, 'event_count'));
            if (!$total_cat_events) $total_cat_events = 1;
            $offset = 0;
            ?>
            <svg class="donut-svg" width="140" height="140" viewBox="0 0 140 140">
              <?php foreach($cat_stats as $cs):
                $pct   = $cs['event_count'] / $total_cat_events;
                $dash  = round($pct * $circumference, 1);
                $gap   = round($circumference - $dash, 1);
                $neg   = -round($offset, 1);
              ?>
              <circle cx="70" cy="70" r="54" fill="none"
                stroke="<?= htmlspecialchars($cs['color']) ?>" stroke-width="22"
                stroke-dasharray="<?= $dash ?> <?= $gap ?>"
                stroke-dashoffset="<?= $neg ?>"/>
              <?php
                $offset += $dash;
              endforeach; ?>
              <circle cx="70" cy="70" r="42" fill="#112250"/>
              <text x="70" y="66" text-anchor="middle" fill="#fff"
                font-family="Plus Jakarta Sans" font-size="16" font-weight="800"><?= $total_cat_events ?></text>
              <text x="70" y="82" text-anchor="middle" fill="#6B7A9E"
                font-family="Inter" font-size="9">Events</text>
            </svg>
            <div class="donut-legend">
              <?php foreach($cat_stats as $cs): ?>
              <div class="legend-item">
                <span class="legend-dot" style="background:<?= htmlspecialchars($cs['color']) ?>;"></span>
                <span class="legend-label"><?= htmlspecialchars($cs['name']) ?></span>
                <span class="legend-val"><?= $cs['event_count'] ?></span>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Category Registration Breakdown -->
        <div class="card">
          <div class="card-header"><h3>Registrations by Category</h3></div>
          <div class="cat-breakdown">
            <?php foreach($cat_stats as $cs):
              $pct = $max_regs > 0 ? round($cs['reg_count']/$max_regs*100) : 0;
            ?>
            <div class="cat-row">
              <div class="cat-row-label"><span class="cat-dot" style="background:<?= htmlspecialchars($cs['color']) ?>;"></span><?= htmlspecialchars($cs['name']) ?></div>
              <div class="cat-row-bar"><div class="cat-row-fill" style="width:<?= $pct ?>%;background:<?= htmlspecialchars($cs['color']) ?>;"></div></div>
              <div class="cat-row-num"><?= number_format($cs['reg_count']) ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- User Growth -->
        <div class="card">
          <div class="card-header"><h3>New Users — This Month</h3></div>
          <div style="text-align:center;padding:10px 0 20px;">
            <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:3rem;font-weight:800;background:linear-gradient(90deg,var(--white),var(--cyan));-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= $new_users_month ?></div>
            <div style="font-size:.85rem;color:var(--gray-500);margin-top:4px;">New users in <?= date('F Y') ?></div>
            <div style="margin-top:16px;display:inline-flex;align-items:center;gap:6px;background:<?= $user_growth>=0?'rgba(0,212,160,.1)':'rgba(255,92,92,.1)' ?>;color:<?= $user_growth>=0?'var(--success)':'var(--danger)' ?>;border:1px solid <?= $user_growth>=0?'rgba(0,212,160,.25)':'rgba(255,92,92,.25)' ?>;padding:6px 16px;border-radius:50px;font-size:.82rem;font-weight:700;">
              <i class="fa fa-arrow-<?= $user_growth>=0?'up':'down' ?>"></i> <?= $user_growth>=0?'+':'' ?><?= $user_growth ?>% from last month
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
</body>
</html>