<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$logged_in = isLoggedIn();

// Category filter from URL
$cat_filter = clean($_GET['cat'] ?? '');
$search     = clean($_GET['q']   ?? '');

// Get all active events
$where = "WHERE e.status='active' AND e.event_date >= CURDATE()";
$params = [];

if ($cat_filter) {
    $where .= " AND c.name = :cat";
    $params[':cat'] = $cat_filter;
}

$events = $pdo->prepare("
    SELECT e.*, c.name AS cat_name, c.emoji, c.color
    FROM events e
    JOIN categories c ON e.category_id = c.id
    $where
    ORDER BY e.event_date ASC
");
$events->execute($params);
$events = $events->fetchAll();

// Categories for filter pills
$categories = $pdo->query("SELECT name, emoji FROM categories ORDER BY name")->fetchAll();

$total = count($events);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>All Events — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/events.css">
  
</head>
<body>

<!-- ═══════════════ NAVBAR ═══════════════ -->
<nav>
  <a href="index.php" class="nav-logo"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="events.php" class="active">Events</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <?php if($logged_in): ?>
    <a href="user/dashboard.php" class="btn-ghost"><i class="fa fa-grid-2"></i> Dashboard</a>
    <a href="actions/logout.php" class="btn-primary">Logout</a>
    <?php else: ?>
    <a href="login.php" class="btn-ghost">Login</a>
    <a href="signup.php" class="btn-primary">Sign Up</a>
    <?php endif; ?>
  </div>
</nav>

<!-- ═══════════════ PAGE HEADER ═══════════════ -->
<div class="page-header">
  <div class="page-header-content">
    <div class="section-label">Explore All</div>
    <h1>Discover <span class="accent">Events</span><br>Happening Near You</h1>
    <p>Browse seminars, workshops, competitions, and sports events from universities across Pakistan.</p>
  </div>
  <div class="search-bar-wrap">
    <input type="text" id="searchInput" placeholder="Search by event title — 'AI', 'Cricket', 'Hackathon'..."/>
    <button onclick="filterEvents()"><i class="fa fa-search"></i>&nbsp; Search</button>
  </div>
</div>

<!-- ═══════════════ FILTERS + GRID ═══════════════ -->
<div class="filters-section">
  <div class="filters-bar reveal">
    <div class="filter-pills" id="filterPills">
      <div class="pill <?= !$cat_filter?'active':'' ?>" data-cat="all"><i class="fa fa-border-all"></i> All Events</div>
      <?php foreach($categories as $cat):
        $key = strtolower(str_replace(' ','-',$cat['name']));
      ?>
      <div class="pill <?= $cat_filter===$cat['name']?'active':'' ?>" data-cat="<?= $key ?>"><?= $cat['emoji'] ?> <?= htmlspecialchars($cat['name']) ?></div>
      <?php endforeach; ?>
    </div>
    <div class="sort-wrap">
      <label>Sort by:</label>
      <select id="sortSelect" onchange="filterEvents()">
        <option value="date-asc">Date: Nearest First</option>
        <option value="date-desc">Date: Latest First</option>
        <option value="seats">Seats Available</option>
      </select>
    </div>
  </div>

  <div class="results-count" id="resultsCount">Showing <span id="visibleCount"><?= $total ?></span> of <span><?= $total ?></span> events</div>

  <div class="events-grid" id="eventsGrid">

    <?php if(empty($events)): ?>
    <!-- No results shown below -->
    <?php else: foreach($events as $ev):
      $seats_left = $ev['total_seats'] - $ev['booked_seats'];
      $is_full    = $seats_left <= 0;
      $cat_key    = strtolower(str_replace(' ','-',$ev['cat_name']));
    ?>
    <div class="event-card" data-cat="<?= $cat_key ?>" data-title="<?= htmlspecialchars(strtolower($ev['title'])) ?>" data-date="<?= $ev['event_date'] ?>">
      <div class="event-img-placeholder" style="background:linear-gradient(135deg,<?= htmlspecialchars($ev['color']) ?>66,<?= htmlspecialchars($ev['color']) ?>99);"><?= $ev['emoji'] ?></div>
      <span class="event-badge badge-tech" style="position:absolute;top:14px;left:14px;"><?= htmlspecialchars($ev['cat_name']) ?></span>
      <div class="event-date-chip">
        <div class="date-day"><?= date('d', strtotime($ev['event_date'])) ?></div>
        <div class="date-month"><?= date('M', strtotime($ev['event_date'])) ?></div>
      </div>
      <div class="event-body">
        <div class="event-title"><?= htmlspecialchars($ev['title']) ?></div>
        <div class="event-meta">
          <div class="event-meta-item"><i class="fa fa-clock"></i> <?= date('g:i A', strtotime($ev['event_time'])) ?></div>
          <div class="event-meta-item"><i class="fa fa-location-dot"></i> <?= htmlspecialchars($ev['venue']) ?></div>
        </div>
        <div class="event-footer">
          <?php if($is_full): ?>
          <div class="event-seats">Seats: <span class="full">Full</span></div>
          <a href="event-detail.php?id=<?= $ev['id'] ?>" class="btn-register disabled">Sold Out</a>
          <?php else: ?>
          <div class="event-seats">Seats: <span><?= $seats_left ?> left</span></div>
          <a href="event-detail.php?id=<?= $ev['id'] ?>" class="btn-register">Register</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; endif; ?>

    <!-- No results state -->
  <div class="no-results" id="noResults">
    <i class="fa fa-calendar-xmark"></i>
    <h3>No Events Found</h3>
    <p>Try adjusting your search or filter to find what you're looking for.</p>
  </div>

  <!-- Pagination -->
  <div class="pagination">
    <a href="#" class="page-btn"><i class="fa fa-chevron-left"></i></a>
    <a href="#" class="page-btn active">1</a>
    <a href="#" class="page-btn">2</a>
    <a href="#" class="page-btn">3</a>
    <a href="#" class="page-btn"><i class="fa fa-chevron-right"></i></a>
  </div>
</div>

<!-- ═══════════════ FOOTER ═══════════════ -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <a href="index.php" class="nav-logo" style="font-size:1.4rem;"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
      <p>GDC Lal Qilla's official event management portal. Discover, register, aur enjoy karo.</p>
      <div class="footer-socials">
        <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
        <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
      </div>
    </div>
    <div class="footer-col">
      <h4>Platform</h4>
      <ul>
        <li><a href="events.php">Events</a></li>
        <li><a href="index.php#categories">Categories</a></li>
        <li><a href="user/my-registrations.php">My Tickets</a></li>
        <li><a href="user/dashboard.php">Dashboard</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Support</h4>
      <ul>
        <li><a href="#">Help Center</a></li>
        <li><a href="admin/login.php">Admin Login</a></li>
        <li><a href="#">Report Issue</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 GDC Events Portal. All rights reserved.</p>
    <p style="color:var(--gray-500);font-size:.8rem;">Made with ❤️ for GDC Lal Qilla students</p>
  </div>
</footer>


<script src="assets/js/script.js"></script>
<script src="assets/js/events.js"></script>
</body>
</html>