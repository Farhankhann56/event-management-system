<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

// Event ID URL se
$event_id = intval($_GET['id'] ?? 0);
if (!$event_id) { header('Location: /event-management-system/events.php'); exit; }

// Event detail
$stmt = $pdo->prepare("
    SELECT e.*, c.name AS cat_name, c.emoji, c.color
    FROM events e
    JOIN categories c ON e.category_id = c.id
    WHERE e.id = :id AND e.status = 'active'
");
$stmt->execute([':id' => $event_id]);
$event = $stmt->fetch();

if (!$event) { header('Location: /event-management-system/events.php'); exit; }

$logged_in  = isLoggedIn();
$user       = $logged_in ? currentUser() : null;
$seats_left = $event['total_seats'] - $event['booked_seats'];
$is_full    = $seats_left <= 0;
$pct        = $event['total_seats'] > 0 ? round($event['booked_seats']/$event['total_seats']*100) : 0;

// Already registered?
$already_registered = false;
if ($logged_in) {
    $check = $pdo->prepare("
        SELECT COUNT(*) FROM registrations
        WHERE user_id = :uid AND event_id = :eid AND status = 'confirmed'
    ");
    $check->execute([':uid' => $user['id'], ':eid' => $event_id]);
    $already_registered = (int)$check->fetchColumn() > 0;
}

// Flash message
$flash   = getFlash();
$success = ($flash && $flash['type']==='success') ? $flash['message'] : '';
$error   = ($flash && $flash['type']==='error')   ? $flash['message'] : '';

// Related events (same category, different event)
$related = $pdo->prepare("
    SELECT e.id, e.title, e.event_date, e.event_time, c.emoji, c.color
    FROM events e
    JOIN categories c ON e.category_id = c.id
    WHERE e.category_id = :cat AND e.id != :id
    AND e.status='active' AND e.event_date >= CURDATE()
    ORDER BY e.event_date ASC LIMIT 3
");
$related->execute([':cat'=>$event['category_id'], ':id'=>$event_id]);
$related = $related->fetchAll();

// Profile for form prefill
$profile = null;
if ($logged_in) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=:id");
    $stmt->execute([':id'=>$user['id']]);
    $profile = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($event['title']) ?> — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/events-details.css">
  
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

<!-- ═══════════════ EVENT HERO ═══════════════ -->
<div class="event-hero">
  <div class="breadcrumb">
    <a href="index.php">Home</a> <i class="fa fa-chevron-right"></i>
    <a href="events.php">Events</a> <i class="fa fa-chevron-right"></i>
    <span class="current"><?= htmlspecialchars($event['title']) ?></span>
  </div>

  <div class="event-hero-content">
    <div class="event-hero-left">
      <span class="event-badge badge-tech"><?= htmlspecialchars($event['cat_name']) ?></span>
      <h1><?= htmlspecialchars($event['title']) ?></h1>
      <div class="event-hero-meta">
        <div class="event-hero-meta-item"><i class="fa fa-calendar"></i> <?= formatDate($event['event_date']) ?></div>
        <div class="event-hero-meta-item"><i class="fa fa-clock"></i> <?= formatTime($event['event_time']) ?></div>
        <div class="event-hero-meta-item"><i class="fa fa-location-dot"></i> <?= htmlspecialchars($event['venue']) ?></div>
        <div class="event-hero-meta-item"><i class="fa fa-users"></i> <?= $seats_left ?> seats left of <?= $event['total_seats'] ?></div>
      </div>
    </div>

    <div class="countdown-big" id="cdBig"></div>
  </div>
</div>

<!-- ═══════════════ EVENT IMAGE BANNER ═══════════════ -->
<div class="event-image-banner">
  <?php if (!empty($event['image'])): ?>
  <div class="event-image-placeholder" style="padding:0;height:280px;overflow:hidden;">
    <img src="/event-management-system/<?= htmlspecialchars($event['image']) ?>" alt="Event" style="width:100%;height:100%;object-fit:cover;">
  </div>
  <?php else: ?>
  <div class="event-image-placeholder" style="background:linear-gradient(135deg,<?= htmlspecialchars($event['color']) ?>66,<?= htmlspecialchars($event['color']) ?>99);font-size:5rem;"><?= $event['emoji'] ?></div>
  <?php endif; ?>
</div>

<!-- ═══════════════ MAIN CONTENT ═══════════════ -->
<div class="content-wrap">

  <!-- LEFT COLUMN -->
  <div class="details-left">

    <!-- About -->
    <div class="details-card">
      <div class="section-label">About This Event</div>
      <h2>Event Description</h2>
      <p><?= !empty($event['description']) ? nl2br(htmlspecialchars($event['description'])) : 'Event description coming soon.' ?></p>

      <div class="info-grid">
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-calendar-days"></i></div>
          <div>
            <div class="info-label">Date</div>
            <div class="info-value"><?= formatDate($event['event_date']) ?></div>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-clock"></i></div>
          <div>
            <div class="info-label">Time</div>
            <div class="info-value"><?= formatTime($event['event_time']) ?></div>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-location-dot"></i></div>
          <div>
            <div class="info-label">Venue</div>
            <div class="info-value"><?= htmlspecialchars($event['venue']) ?></div>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fa fa-tag"></i></div>
          <div>
            <div class="info-label">Category</div>
            <div class="info-value"><?= htmlspecialchars($event['cat_name']) ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- What to expect -->
    <div class="details-card">
      <div class="section-label">Highlights</div>
      <h2>What to Expect</h2>
      <ul>
        <li><i class="fa fa-circle-check"></i> Keynote sessions from 5+ AI industry leaders</li>
        <li><i class="fa fa-circle-check"></i> Live Q&amp;A with panelists</li>
        <li><i class="fa fa-circle-check"></i> Networking session with refreshments</li>
        <li><i class="fa fa-circle-check"></i> Certificate of participation for all attendees</li>
        <li><i class="fa fa-circle-check"></i> Career guidance booth for students</li>
      </ul>
    </div>

    <!-- Gallery -->
    <div class="details-card">
      <div class="section-label">Event Gallery</div>
      <h2>Photos from Previous Events</h2>
      <div class="gallery-grid">
        <div class="gallery-item" style="background:linear-gradient(135deg,#1a2a6c,#1E5EFF);">📸</div>
        <div class="gallery-item" style="background:linear-gradient(135deg,#0f4c75,#1b9aaa);">🎤</div>
        <div class="gallery-item" style="background:linear-gradient(135deg,#3a1c71,#6a3093);">👥</div>
        <div class="gallery-item" style="background:linear-gradient(135deg,#4a1942,#8b2c5e);">🏛️</div>
        <div class="gallery-item" style="background:linear-gradient(135deg,#1a472a,#2d6a4f);">🎓</div>
        <div class="gallery-item" style="background:linear-gradient(135deg,#834d9b,#d04ed6);">💡</div>
      </div>
    </div>

    <!-- Organizer -->
    <div class="details-card">
      <div class="section-label">Hosted By</div>
      <div class="organizer-row">
        <div class="organizer-avatar">CS</div>
        <div>
          <div class="organizer-name">Govt Degree College Lal Qilla AI Society</div>
          <div class="organizer-role">Official Student Tech Chapter — Islamabad Campus</div>
        </div>
      </div>
    </div>

  </div>

  <!-- RIGHT SIDEBAR -->
  <div class="register-sidebar">
    <div class="register-card">

      <div class="price-row">
        <div>
          <div class="price-label">Registration Fee</div>
          <div class="price-value">FREE</div>
        </div>
        <div style="text-align:right;">
          <div class="price-label">Ticket No.</div>
          <div class="price-value" style="font-size:1rem;">EMS-2026-021</div>
        </div>
      </div>

      <div class="seats-info">
        <div class="seats-bar-label">
          <span>Seats Filled</span>
          <span><?= $event['booked_seats'] ?> / <?= $event['total_seats'] ?></span>
        </div>
        <div class="seats-bar"><div class="seats-bar-fill" style="width:<?= $pct ?>%;"></div></div>
      </div>

      <?php if($success): ?>
      <div style="margin-bottom:16px;padding:12px 16px;border-radius:10px;background:rgba(0,212,160,.1);border:1px solid rgba(0,212,160,.3);color:#00D4A0;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if($error): ?>
      <div style="margin-bottom:16px;padding:12px 16px;border-radius:10px;background:rgba(255,92,92,.1);border:1px solid rgba(255,92,92,.3);color:#FF5C5C;display:flex;align-items:center;gap:10px;"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <!-- Register section -->
      <form class="register-form" action="actions/register-event.php" method="POST">
        <input type="hidden" name="event_id" value="<?= $event_id ?>">

        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="full_name" value="<?= htmlspecialchars(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? '')) ?>" readonly>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($profile['email'] ?? '') ?>" readonly>
        </div>
        <div class="form-group">
          <label>University / Organization</label>
          <input type="text" name="university" placeholder="e.g. Govt Degree College Lal Qilla" required>
        </div>

        <button type="submit" class="btn-submit-register">
          <i class="fa fa-ticket"></i> Register Now — It's Free
        </button>
      </form>

      <!-- If user NOT logged in, show this instead -->
      <!--
      <div class="alert-success" style="display:none;">
        <i class="fa fa-circle-info"></i> You're already registered for this event!
      </div>
      <button class="btn-submit-register disabled" disabled>
        <i class="fa fa-lock"></i> Login to Register
      </button>
      <div class="login-notice">
        Please <a href="login.php">login</a> or <a href="signup.php">create an account</a> to register for this event.
      </div>
      -->

      <div class="share-row">
        <span>Share:</span>
        <a href="#" class="share-btn"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="share-btn"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="share-btn"><i class="fab fa-twitter"></i></a>
        <a href="#" class="share-btn"><i class="fa fa-link"></i></a>
      </div>
    </div>
  </div>

</div>

<!-- ═══════════════ RELATED EVENTS ═══════════════ -->
<div class="related-section">
  <h2 class="section-title">You Might Also Like</h2>
  <div class="related-grid">
    <?php if(empty($related)): ?>
    <p style="color:#6B7A9E;text-align:center;padding:20px;grid-column:1/-1;">No related events found</p>
    <?php else: foreach($related as $rel): ?>
    <a href="event-detail.php?id=<?= $rel['id'] ?>" class="related-card" style="text-decoration:none;color:inherit;">
      <div class="related-img" style="background:linear-gradient(135deg,<?= htmlspecialchars($rel['color']) ?>66,<?= htmlspecialchars($rel['color']) ?>99);"><?= $rel['emoji'] ?></div>
      <div class="related-body">
        <div class="related-title"><?= htmlspecialchars($rel['title']) ?></div>
        <div class="related-meta"><i class="fa fa-calendar"></i> <?= formatDate($rel['event_date']) ?></div>
      </div>
    </a>
    <?php endforeach; endif; ?>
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
<script src="assets/js/events-details.js"></script>
</body>
</html>