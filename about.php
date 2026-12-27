<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$logged_in = isLoggedIn();

// Real stats from DB
$total_users  = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$total_events = (int)$pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$total_regs   = (int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='confirmed'")->fetchColumn();

// Satisfaction always 98% (static is fine for this)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us — GDC Lal Qilla Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/about.css">
</head>
<body>

<!-- ═══════════════ NAVBAR ═══════════════ -->
<nav>
  <a href="index.php" class="nav-logo"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="events.php">Events</a></li>
    <li><a href="about.php" class="active">About</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <?php if($logged_in): ?>
    <a href="user/dashboard.php" class="btn-ghost">Dashboard</a>
    <a href="actions/logout.php" class="btn-primary">Logout</a>
    <?php else: ?>
    <a href="login.php" class="btn-ghost">Login</a>
    <a href="signup.php" class="btn-primary">Sign Up</a>
    <?php endif; ?>
  </div>
</nav>

<!-- ═══════════════ PAGE HERO ═══════════════ -->
<section class="page-hero">
  <div class="page-hero-bg"></div>
  <div class="page-hero-content reveal">
    <div class="page-badge"><i class="fa fa-circle-info"></i> About Us</div>
    <h1>GDC Lal Qilla's <span class="accent">Official</span> Events Portal</h1>
    <p>GDC Events Portal provides students a platform to discover campus events, register easily, and enjoy unforgettable experiences.</p>
  </div>
</section>

<!-- ═══════════════ STATS ═══════════════ -->
<section class="about-stats-section">
  <div class="about-stats-grid">
    <div class="about-stat reveal">
      <div class="about-stat-num"><?= number_format($total_users) ?>+</div>
      <div class="about-stat-lbl">Registered Students</div>
    </div>
    <div class="about-stat reveal">
      <div class="about-stat-num"><?= number_format($total_events) ?>+</div>
      <div class="about-stat-lbl">Events Hosted</div>
    </div>
    <div class="about-stat reveal">
      <div class="about-stat-num"><?= number_format($total_regs) ?>+</div>
      <div class="about-stat-lbl">Total Registrations</div>
    </div>
    <div class="about-stat reveal">
      <div class="about-stat-num">98%</div>
      <div class="about-stat-lbl">Satisfaction Rate</div>
    </div>
  </div>
</section>

<!-- ═══════════════ MISSION ═══════════════ -->
<section class="mission-section">
  <div class="mission-grid">
    <!-- Text -->
    <div class="mission-text reveal">
      <div class="section-label">Our Mission</div>
      <h2 class="section-title">Making Campus Life <span style="background:linear-gradient(90deg,#4D87FF,#00D4FF);background-clip:text;-webkit-background-clip:text;color:transparent;-webkit-text-fill-color:transparent;">Exciting</span></h2>
      <p class="section-sub">We believe every student deserves a memorable campus experience. GDC Events Portal bridges the gap between students and amazing events.</p>
      <div class="mission-points" style="margin-top:28px;">
        <div class="mission-point">
          <div class="mission-point-icon" style="background:rgba(30,94,255,.15);color:#4D87FF;">
            <i class="fa fa-bolt"></i>
          </div>
          <div>
            <div class="mission-point-title">Easy Discovery</div>
            <div class="mission-point-desc">Find events at GDC Lal Qilla easily — filter by sports, tech, arts and more, all in one place.</div>
          </div>
        </div>
        <div class="mission-point">
          <div class="mission-point-icon" style="background:rgba(0,212,160,.12);color:#00D4A0;">
            <i class="fa fa-ticket"></i>
          </div>
          <div>
            <div class="mission-point-title">Instant Registration</div>
            <div class="mission-point-desc">Register in one click and get your digital ticket directly in your dashboard.</div>
          </div>
        </div>
        <div class="mission-point">
          <div class="mission-point-icon" style="background:rgba(245,158,11,.12);color:#F59E0B;">
            <i class="fa fa-shield-halved"></i>
          </div>
          <div>
            <div class="mission-point-title">Secure & Reliable</div>
            <div class="mission-point-desc">Your data and registration are completely secure — for both organizers and attendees.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Visual card -->
    <div class="mission-visual reveal">
      <div class="mission-card-stack">
        <div class="m-card">
          <div class="m-card-top">
            <div class="m-card-icon">🎯</div>
            <div>
              <h3>GDC Events Portal Stats</h3>
              <p>Live platform overview</p>
            </div>
          </div>
          <div class="m-card-stats">
            <div class="m-stat">
              <div class="m-stat-num"><?= $total_events ?></div>
              <div class="m-stat-lbl">Active Events</div>
            </div>
            <div class="m-stat">
              <div class="m-stat-num"><?= number_format($total_regs) ?></div>
              <div class="m-stat-lbl">Total Registrations</div>
            </div>
            <div class="m-stat">
              <div class="m-stat-num">5+</div>
              <div class="m-stat-lbl">Universities</div>
            </div>
            <div class="m-stat">
              <div class="m-stat-num">⭐ 4.9</div>
              <div class="m-stat-lbl">Avg Rating</div>
            </div>
          </div>
        </div>
        <div class="m-card-floating">
          <i class="fa fa-users"></i>
          <div>
            <div class="m-floating-num"><?= number_format($total_users) ?>+</div>
            <div class="m-floating-lbl">Happy Students</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════ TEAM ═══════════════ -->
<section class="team-section">
  <div class="team-header reveal">
    <div class="section-label">Our Team</div>
    <h2 class="section-title">The GDC Events Portal is developed by our team.</h2>
    <p class="section-sub">A dedicated team of developers, designers, and student success managers.</p>
  </div>
  <div class="team-grid">
    <div class="team-card reveal">
      <div class="team-avatar">MR</div>
      <div class="team-name">Muhammad Raza</div>
      <div class="team-role">Project Lead</div>
      <div class="team-bio">Final year CS student at GDC Lal Qilla. Built this portal to solve the campus events discovery problem.</div>
      <div class="team-socials">
        <a href="#" class="team-social"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="team-social"><i class="fab fa-twitter"></i></a>
        <a href="#" class="team-social"><i class="fab fa-github"></i></a>
      </div>
    </div>
    <div class="team-card reveal">
      <div class="team-avatar" style="background:linear-gradient(135deg,#7c3aed,#00D4FF);">SK</div>
      <div class="team-name">Sara Khan</div>
      <div class="team-role">UI/UX Designer</div>
      <div class="team-bio">Passionate about creating clean and professional user interfaces for campus applications.</div>
      <div class="team-socials">
        <a href="#" class="team-social"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="team-social"><i class="fab fa-dribbble"></i></a>
        <a href="#" class="team-social"><i class="fab fa-behance"></i></a>
      </div>
    </div>
    <div class="team-card reveal">
      <div class="team-avatar" style="background:linear-gradient(135deg,#00D4A0,#1E5EFF);">FK</div>
      <div class="team-name">Farhan Khan</div>
      <div class="team-role">Backend Developer</div>
      <div class="team-bio">PHP and MySQL developer focused on building secure and scalable web applications.</div>
      <div class="team-socials">
        <a href="#" class="team-social"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="team-social"><i class="fab fa-github"></i></a>
        <a href="#" class="team-social"><i class="fab fa-twitter"></i></a>
      </div>
    </div>
    <div class="team-card reveal">
      <div class="team-avatar" style="background:linear-gradient(135deg,#F59E0B,#FF5C5C);">SU</div>
      <div class="team-name">Sohaib Ullah</div>
      <div class="team-role">Student Success</div>
      <div class="team-bio">University partnerships aur student onboarding handle karti hain. Graduate with passion for education.</div>
      <div class="team-socials">
        <a href="#" class="team-social"><i class="fab fa-linkedin-in"></i></a>
        <a href="#" class="team-social"><i class="fab fa-instagram"></i></a>
        <a href="#" class="team-social"><i class="fab fa-twitter"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════ VALUES ═══════════════ -->
<section class="values-section">
  <div class="values-header reveal">
    <div class="section-label">Our Values</div>
    <h2 class="section-title">What Sets Us Apart</h2>
    <p class="section-sub">We are not just software — we are a community built for GDC Lal Qilla students.</p>
  </div>
  <div class="values-grid">
    <div class="value-card reveal">
      <div class="value-icon" style="background:rgba(30,94,255,.15);color:#4D87FF;"><i class="fa fa-heart"></i></div>
      <div class="value-title">Student First</div>
      <div class="value-desc">Every feature and design decision is made with student convenience in mind. Your experience is our priority.</div>
    </div>
    <div class="value-card reveal">
      <div class="value-icon" style="background:rgba(0,212,160,.12);color:#00D4A0;"><i class="fa fa-shield-halved"></i></div>
      <div class="value-title">Trust & Security</div>
      <div class="value-desc">Your personal data is always safe. We never share your information with third parties.</div>
    </div>
    <div class="value-card reveal">
      <div class="value-icon" style="background:rgba(245,158,11,.12);color:#F59E0B;"><i class="fa fa-bolt"></i></div>
      <div class="value-title">Speed & Simplicity</div>
      <div class="value-desc">Want to register? Less than a minute. We keep it simple and fast.</div>
    </div>
    <div class="value-card reveal">
      <div class="value-icon" style="background:rgba(139,92,246,.15);color:#c4b5fd;"><i class="fa fa-people-group"></i></div>
      <div class="value-title">Community</div>
      <div class="value-desc">Not just events — connections. GDC Events Portal pe aap apne passion share karne wale students se milte ho.</div>
    </div>
    <div class="value-card reveal">
      <div class="value-icon" style="background:rgba(0,212,255,.12);color:#00D4FF;"><i class="fa fa-chart-line"></i></div>
      <div class="value-title">Continuous Growth</div>
      <div class="value-desc">We constantly improve. Your feedback directly influences our next feature.</div>
    </div>
    <div class="value-card reveal">
      <div class="value-icon" style="background:rgba(255,92,92,.1);color:#FF5C5C;"><i class="fa fa-handshake"></i></div>
      <div class="value-title">Partnership</div>
      <div class="value-desc">We work with organizers to ensure you get the best events — every time.</div>
    </div>
  </div>
</section>

<!-- ═══════════════ CTA ═══════════════ -->
<section class="cta-section">
  <div class="cta-banner reveal">
    <div class="cta-banner-content">
      <h2>Ready to join GDC Events Portal?</h2>
      <p>Sign up now and never miss the best GDC Lal Qilla events. Free forever.</p>
      <div class="cta-btns">
        <a href="signup.php" class="btn-lg"><i class="fa fa-rocket"></i> Get Started Free</a>
        <a href="events.php" class="btn-outline-lg"><i class="fa fa-calendar"></i> Browse Events</a>
      </div>
    </div>
  </div>
</section>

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
        <li><a href="user/dashboard.php">My Tickets</a></li>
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
        <li><a href="contact.php">Help Center</a></li>
        <li><a href="admin/login.php">Admin Login</a></li>
        <li><a href="contact.php">Report Issue</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 GDC Events Portal. All rights reserved.</p>
    <p style="color:var(--gray-500);font-size:.8rem;">Made with ❤️ for GDC Lal Qilla students</p>
  </div>
</footer>

<script src="assets/js/about.js"></script>
</body>
</html>
