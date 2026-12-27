<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$logged_in = isLoggedIn();
// Admin can view public site too

$total_events = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE status='active'")->fetchColumn();
$total_regs   = (int)$pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
$total_users  = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();

$categories = $pdo->query("
    SELECT c.name, c.emoji, c.color, COUNT(e.id) AS cnt
    FROM categories c
    LEFT JOIN events e ON e.category_id = c.id AND e.status='active'
    GROUP BY c.id ORDER BY cnt DESC
")->fetchAll();

$featured = $pdo->query("
    SELECT e.*, c.name AS cat_name, c.emoji, c.color
    FROM events e
    JOIN categories c ON e.category_id = c.id
    WHERE e.status='active' AND e.event_date >= CURDATE()
    ORDER BY e.event_date ASC LIMIT 3
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GDC Events Portal — Discover & Register Events</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <a href="index.php" class="nav-logo"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
  <ul class="nav-links">
    <li><a href="index.php" class="active">Home</a></li>
    <li><a href="events.php">Events</a></li>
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

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
  <div class="hero-content">
    <div class="hero-badge"><i class="fa-solid fa-bolt"></i> GDC Lal Qilla's Official Events Portal</div>
    <h1>Discover, Register &amp;<br><span class="accent">Experience Events</span></h1>
    <p>University seminars, workshops, competitions, sports — everything in one place. Register in seconds, get your ticket instantly.</p>
    <div class="hero-btns">
      <a href="events.php" class="btn-primary btn-lg">Browse Events</a>
      <a href="signup.php" class="btn-outline-lg">Create Account</a>
    </div>
    <div class="search-bar-wrap">
      <input type="text" id="heroSearch" placeholder="Search events — 'AI Workshop', 'Cricket Tournament'..."/>
      <button onclick="window.location.href='events.php?q='+document.getElementById('heroSearch').value"><i class="fa fa-search"></i> &nbsp;Search</button>
    </div>
    <div class="hero-stats">
      <div class="stat-item"><div class="stat-num"><?= $total_events ?>+</div><div class="stat-label">Active Events</div></div>
      <div class="stat-item"><div class="stat-num"><?= number_format($total_regs) ?>+</div><div class="stat-label">Registrations</div></div>
      <div class="stat-item"><div class="stat-num"><?= number_format($total_users) ?>+</div><div class="stat-label">Students</div></div>
      <div class="stat-item"><div class="stat-num">100%</div><div class="stat-label">Free to Join</div></div>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="categories-section" id="categories">
  <div class="categories-header reveal">
    <div class="section-label">Browse by Type</div>
    <h2 class="section-title">Event Categories</h2>
    <p class="section-sub">Find exactly what interests you — from tech seminars to sports tournaments.</p>
  </div>
  <div class="cat-grid reveal">
    <?php foreach($categories as $cat): ?>
    <a href="events.php?cat=<?= urlencode($cat['name']) ?>" class="cat-card" style="text-decoration:none;color:inherit;">
      <div class="cat-icon" style="background:<?= htmlspecialchars($cat['color']) ?>22;"><?= $cat['emoji'] ?></div>
      <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
      <div class="cat-count"><?= $cat['cnt'] ?> Events</div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- UPCOMING EVENTS -->
<section class="events-section">
  <div class="events-header">
    <div class="reveal">
      <div class="section-label">Don't Miss Out</div>
      <h2 class="section-title">Upcoming Events</h2>
      <p class="section-sub">Register early — seats fill up fast.</p>
    </div>
    <a href="events.php" class="btn-ghost reveal">View All Events <i class="fa fa-arrow-right" style="margin-left:6px;font-size:.8rem;"></i></a>
  </div>
  <div class="events-grid">
    <?php if(empty($featured)): ?>
    <div style="text-align:center;padding:60px 20px;color:#6B7A9E;grid-column:1/-1;">
      <i class="fa fa-calendar-xmark" style="font-size:3rem;margin-bottom:16px;display:block;"></i>
      <p>No upcoming events at the moment</p>
    </div>
    <?php else: foreach($featured as $ev):
      $seats_left = $ev['total_seats'] - $ev['booked_seats'];
      $is_full    = $seats_left <= 0;
    ?>
    <div class="event-card reveal">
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
  </div>
</section>

<!-- HOW IT WORKS -->
<section style="padding:90px 6%;background:var(--navy-mid);">
  <div style="text-align:center;margin-bottom:50px;" class="reveal">
    <div class="section-label">Simple Process</div>
    <h2 class="section-title">How It Works</h2>
    <p class="section-sub" style="margin:0 auto;">Register for your event in 3 simple steps</p>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:28px;max-width:900px;margin:0 auto;" class="reveal">
    <div style="text-align:center;padding:36px 24px;background:var(--navy-card);border:1px solid var(--glass-border);border-radius:var(--radius);">
      <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--cyan));display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;font-weight:800;margin:0 auto 20px;">1</div>
      <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;margin-bottom:10px;">Browse Events</h3>
      <p style="font-size:.88rem;color:var(--gray-500);line-height:1.6;">Discover events of your choice — category, date, ya location se filter karo</p>
    </div>
    <div style="text-align:center;padding:36px 24px;background:var(--navy-card);border:1px solid var(--glass-border);border-radius:var(--radius);">
      <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--cyan));display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;font-weight:800;margin:0 auto 20px;">2</div>
      <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;margin-bottom:10px;">Register Free</h3>
      <p style="font-size:.88rem;color:var(--gray-500);line-height:1.6;">Register in one click — koi payment nahi, no hassle</p>
    </div>
    <div style="text-align:center;padding:36px 24px;background:var(--navy-card);border:1px solid var(--glass-border);border-radius:var(--radius);">
      <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--cyan));display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#fff;font-weight:800;margin:0 auto 20px;">3</div>
      <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;margin-bottom:10px;">Get Your Ticket</h3>
      <p style="font-size:.88rem;color:var(--gray-500);line-height:1.6;">Get your digital ticket instantly — QR code ke saath event pe jaao</p>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="padding:80px 6%;background:var(--navy);">
  <div style="background:linear-gradient(135deg,rgba(30,94,255,.18),rgba(0,212,255,.08));border:1px solid rgba(30,94,255,.25);border-radius:20px;padding:60px 50px;text-align:center;" class="reveal">
    <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(1.6rem,3vw,2.2rem);font-weight:800;margin-bottom:14px;">Join Now — Completely Free!</h2>
    <p style="color:var(--gray-300);font-size:.95rem;max-width:480px;margin:0 auto 30px;line-height:1.7;">GDC Lal Qilla ke best events miss mat karo. Create an account and start today.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
      <a href="signup.php" style="padding:14px 32px;font-size:1rem;font-weight:700;border-radius:10px;background:var(--blue);color:#fff;text-decoration:none;display:inline-flex;align-items:center;gap:8px;"><i class="fa fa-rocket"></i> Get Started Free</a>
      <a href="events.php" style="padding:14px 32px;font-size:1rem;font-weight:700;border-radius:10px;border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.05);color:#fff;text-decoration:none;display:inline-flex;align-items:center;gap:8px;"><i class="fa fa-calendar"></i> Browse Events</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer style="background:var(--navy-mid);border-top:1px solid var(--glass-border);padding:60px 6% 30px;">
  <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:50px;">
    <div>
      <a href="index.php" class="nav-logo" style="font-size:1.4rem;"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
      <p style="color:var(--gray-500);font-size:.88rem;line-height:1.7;margin-top:14px;max-width:260px;">GDC Lal Qilla's official event management portal.</p>
      <div style="display:flex;gap:10px;margin-top:20px;">
        <a href="#" style="width:36px;height:36px;border-radius:8px;background:var(--glass-bg);border:1px solid var(--glass-border);display:flex;align-items:center;justify-content:center;color:var(--gray-300);text-decoration:none;"><i class="fab fa-facebook-f"></i></a>
        <a href="#" style="width:36px;height:36px;border-radius:8px;background:var(--glass-bg);border:1px solid var(--glass-border);display:flex;align-items:center;justify-content:center;color:var(--gray-300);text-decoration:none;"><i class="fab fa-instagram"></i></a>
        <a href="#" style="width:36px;height:36px;border-radius:8px;background:var(--glass-bg);border:1px solid var(--glass-border);display:flex;align-items:center;justify-content:center;color:var(--gray-300);text-decoration:none;"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
    <div>
      <h4 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;margin-bottom:18px;">Platform</h4>
      <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;">
        <li><a href="events.php" style="color:var(--gray-500);font-size:.87rem;text-decoration:none;">Events</a></li>
        <li><a href="user/dashboard.php" style="color:var(--gray-500);font-size:.87rem;text-decoration:none;">Dashboard</a></li>
        <li><a href="user/my-registrations.php" style="color:var(--gray-500);font-size:.87rem;text-decoration:none;">My Tickets</a></li>
      </ul>
    </div>
    <div>
      <h4 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;margin-bottom:18px;">Company</h4>
      <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;">
        <li><a href="about.php" style="color:var(--gray-500);font-size:.87rem;text-decoration:none;">About Us</a></li>
        <li><a href="contact.php" style="color:var(--gray-500);font-size:.87rem;text-decoration:none;">Contact</a></li>
      </ul>
    </div>
    <div>
      <h4 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;margin-bottom:18px;">Support</h4>
      <ul style="list-style:none;display:flex;flex-direction:column;gap:10px;">
        <li><a href="contact.php" style="color:var(--gray-500);font-size:.87rem;text-decoration:none;">Help Center</a></li>
        <li><a href="admin/login.php" style="color:var(--gray-500);font-size:.87rem;text-decoration:none;">Admin Login</a></li>
      </ul>
    </div>
  </div>
  <div style="border-top:1px solid var(--glass-border);padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <p style="color:var(--gray-500);font-size:.83rem;">© 2026 GDC Events Portal. All rights reserved.</p>
    <p style="color:var(--gray-500);font-size:.8rem;">Made with ❤️ for GDC Lal Qilla students</p>
  </div>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
