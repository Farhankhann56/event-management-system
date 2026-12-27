<?php
require_once __DIR__ . '/../includes/middleware.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin('/event-management-system/login.php');
if (isAdmin()) {
    header('Location: /event-management-system/admin/dashboard.php');
    exit;
}

$user_id  = currentUser()['id'];
$user     = currentUser();
$initials = strtoupper(substr($user['first_name'],0,1) . substr($user['last_name'],0,1));
$notif_count = unreadNotifCount($pdo, $user_id);

// Get reg_id from URL
$reg_id = intval($_GET['reg'] ?? 0);

// All confirmed tickets of this user
$stmt = $pdo->prepare("
    SELECT
        r.id AS reg_id,
        r.registered_at,
        e.title,
        e.event_date,
        e.event_time,
        e.venue,
        c.name AS category_name,
        c.emoji,
        t.ticket_no,
        t.issued_at,
        u.first_name, u.last_name,
        u.university
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    JOIN categories c ON e.category_id = c.id
    JOIN tickets t ON t.registration_id = r.id
    JOIN users u ON r.user_id = u.id
    WHERE r.user_id = :uid AND r.status = 'confirmed'
    ORDER BY e.event_date ASC
");
$stmt->execute([':uid' => $user_id]);
$tickets = $stmt->fetchAll();

// Active ticket
$active = null;
if ($reg_id) {
    foreach ($tickets as $t) {
        if ($t['reg_id'] == $reg_id) { $active = $t; break; }
    }
}
if (!$active && !empty($tickets)) $active = $tickets[0];

// Total regs for sidebar badge
$stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE user_id=:uid");
$stmt->execute([':uid' => $user_id]);
$total_regs = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Ticket — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/user.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  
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
    <a href="my-registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> My Registrations <?php if($total_regs > 0): ?><span class="sidebar-badge"><?= $total_regs ?></span><?php endif; ?></a>
    <a href="ticket.php" class="sidebar-link active"><i class="fa fa-receipt"></i> My Tickets</a>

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
      <h1>My Tickets</h1>
      <p>View, print, or download your event tickets.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><span class="notif-dot"></span></a>
      <a href="../events.php" class="topbar-icon-btn"><i class="fa fa-search"></i></a>
      <div class="topbar-avatar" onclick="window.location.href='profile.php'"><?= $initials ?></div>
    </div>
  </div>

  <div class="content">

    <!-- TICKET SELECTOR -->
    <?php if (empty($tickets)): ?>
    <div style="text-align:center;padding:60px 20px;color:var(--gray-500);">
      <i class="fa fa-ticket-slash" style="font-size:3rem;margin-bottom:16px;display:block;"></i>
      <h3 style="font-family:'Plus Jakarta Sans',sans-serif;margin-bottom:8px;color:var(--white);">No tickets found</h3>
      <p>Please register for an event first</p>
      <a href="../events.php" style="display:inline-block;margin-top:16px;padding:10px 24px;background:var(--blue);color:#fff;border-radius:8px;text-decoration:none;font-weight:600;">Browse Events</a>
    </div>
    <?php else: ?>
    <div class="ticket-tabs" id="ticketTabs">
      <?php foreach ($tickets as $i => $t): ?>
      <a href="ticket.php?reg=<?= $t['reg_id'] ?>" class="ticket-tab <?= ($active && $active['reg_id'] == $t['reg_id']) ? 'active' : '' ?>">
        <i class="fa fa-ticket"></i> <?= htmlspecialchars($t['ticket_no']) ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- ACTIONS -->
    <div class="action-bar">
      <button class="btn-secondary" onclick="window.print()"><i class="fa fa-print"></i> Print Ticket</button>
      <button class="btn-primary" onclick="downloadPDF()"><i class="fa fa-download"></i> Download PDF</button>
    </div>

    <?php if ($active): ?>
    <!-- ═══ TICKET ═══ -->
    <div class="ticket-wrap" id="ticketContainer">
      <div class="ticket" id="ticket-1">

        <div class="ticket-header">
          <div class="ticket-header-top">
            <div class="ticket-logo">GDC <span>Events</span></div>
            <div class="ticket-status"><i class="fa fa-circle-check"></i> Confirmed</div>
          </div>
          <span class="ticket-category"><?= htmlspecialchars($active['category_name']) ?></span>
          <div class="ticket-event-title"><?= htmlspecialchars($active['title']) ?></div>
        </div>

        <div class="ticket-body">
          <div class="ticket-info-grid">
            <div class="ticket-info-item">
              <div class="info-label"><i class="fa fa-user"></i> Attendee Name</div>
              <div class="info-value"><?= htmlspecialchars($active['first_name'] . ' ' . $active['last_name']) ?></div>
            </div>
            <div class="ticket-info-item">
              <div class="info-label"><i class="fa fa-graduation-cap"></i> University</div>
              <div class="info-value"><?= htmlspecialchars($active['university'] ?? 'N/A') ?></div>
            </div>
            <div class="ticket-info-item">
              <div class="info-label"><i class="fa fa-calendar-days"></i> Date</div>
              <div class="info-value"><?= formatDate($active['event_date']) ?></div>
            </div>
            <div class="ticket-info-item">
              <div class="info-label"><i class="fa fa-clock"></i> Time</div>
              <div class="info-value"><?= formatTime($active['event_time']) ?></div>
            </div>
            <div class="ticket-info-item full">
              <div class="info-label"><i class="fa fa-location-dot"></i> Venue</div>
              <div class="info-value"><?= htmlspecialchars($active['venue']) ?></div>
            </div>
          </div>
        </div>

        <div class="ticket-divider"></div>

        <div class="ticket-qr-section">
          <div class="qr-box">
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
              <rect width="100" height="100" fill="#fff"/>
              <g fill="#0A1628">
                <rect x="0" y="0" width="30" height="30"/>
                <rect x="8" y="8" width="14" height="14" fill="#fff"/>
                <rect x="70" y="0" width="30" height="30"/>
                <rect x="78" y="8" width="14" height="14" fill="#fff"/>
                <rect x="0" y="70" width="30" height="30"/>
                <rect x="8" y="78" width="14" height="14" fill="#fff"/>
                <rect x="40" y="0" width="6" height="6"/><rect x="50" y="0" width="6" height="6"/>
                <rect x="40" y="10" width="6" height="6"/><rect x="60" y="10" width="6" height="6"/>
                <rect x="40" y="40" width="20" height="20"/>
                <rect x="70" y="40" width="6" height="6"/><rect x="80" y="40" width="6" height="6"/>
                <rect x="40" y="70" width="6" height="6"/><rect x="50" y="80" width="6" height="6"/>
                <rect x="80" y="70" width="6" height="6"/><rect x="90" y="80" width="6" height="6"/>
                <rect x="20" y="40" width="6" height="6"/><rect x="10" y="50" width="6" height="6"/>
              </g>
            </svg>
          </div>
          <div class="ticket-id-info">
            <div class="ticket-id-label">Ticket Number</div>
            <div class="ticket-id-value"><?= htmlspecialchars($active['ticket_no']) ?></div>
            <p><i class="fa fa-circle-info"></i> Show this QR code at the entrance for quick check-in.</p>
          </div>
        </div>

        <div class="ticket-footer">
          <div class="ticket-footer-text">
            <strong>Issued:</strong> <?= formatDate($active['issued_at']) ?> &middot;
            <strong>Registration ID:</strong> #REG-<?= $active['reg_id'] ?>
          </div>
          <div class="barcode" id="barcode"></div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- INSTRUCTIONS -->
    <div class="info-card">
      <h3><i class="fa fa-circle-info"></i> Important Instructions</h3>
      <ul>
        <li><i class="fa fa-circle-check"></i> Carry a printed or digital copy of this ticket along with your university ID card.</li>
        <li><i class="fa fa-circle-check"></i> Arrive at least 30 minutes before the event start time.</li>
        <li><i class="fa fa-circle-check"></i> This ticket is non-transferable and valid for one person only.</li>
        <li><i class="fa fa-circle-check"></i> Show the QR code at the registration desk for entry.</li>
      </ul>
    </div>

  </div>
</div>


<script src="../assets/js/global.js"></script>
<script src="../assets/js/user.js"></script>
</body>
</html>