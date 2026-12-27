<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us — GDC Lal Qilla Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/contact.css">
</head>
<body>

<!-- ═══════════════ NAVBAR ═══════════════ -->
<nav>
  <a href="index.php" class="nav-logo"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="events.php">Events</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="contact.php" class="active">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <?php
    require_once __DIR__ . '/includes/functions.php';
    if(isLoggedIn()):
    ?>
    <a href="user/dashboard.php" class="btn-ghost"><i class="fa fa-grid-2"></i> Dashboard</a>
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
    <div class="page-badge"><i class="fa fa-envelope"></i> Contact Us</div>
    <h1>Get <span class="accent">In Touch</span></h1>
    <p>Any questions, issues, or partnership inquiries — we are here. Response guaranteed within 24 hours.</p>
  </div>
</section>

<!-- ═══════════════ CONTACT SECTION ═══════════════ -->
<section class="contact-section">
  <div class="contact-grid">

    <!-- LEFT: Info Cards -->
    <div class="contact-info reveal">
      <div class="contact-info-card">
        <div class="contact-info-icon" style="background:rgba(30,94,255,.15);color:#4D87FF;">
          <i class="fa fa-envelope"></i>
        </div>
        <div>
          <div class="contact-info-title">Email Us</div>
          <div class="contact-info-text">
            General: <a href="mailto:hello@gdc_events_portal.pk">hello@gdc_events_portal.pk</a><br>
            Support: <a href="mailto:support@gdc_events_portal.pk">support@gdc_events_portal.pk</a><br>
            Partners: <a href="mailto:admin@gdclalqilla.edu.pk">admin@gdclalqilla.edu.pk</a>
          </div>
        </div>
      </div>

      <div class="contact-info-card">
        <div class="contact-info-icon" style="background:rgba(0,212,160,.12);color:#00D4A0;">
          <i class="fa fa-phone"></i>
        </div>
        <div>
          <div class="contact-info-title">Call / WhatsApp</div>
          <div class="contact-info-text">
            <a href="tel:+923001234567">+92 XXX XXXXXXX</a><br>
            Monday – Friday, 9am – 5pm PKT<br>
            WhatsApp also available
          </div>
        </div>
      </div>

      <div class="contact-info-card">
        <div class="contact-info-icon" style="background:rgba(245,158,11,.12);color:#F59E0B;">
          <i class="fa fa-location-dot"></i>
        </div>
        <div>
          <div class="contact-info-title">Our Office</div>
          <div class="contact-info-text">
            Govt Degree College Lal Qilla<br>
            Lower Dir, KPK<br>
            Pakistan
          </div>
        </div>
      </div>

      <div class="contact-info-card">
        <div class="contact-info-icon" style="background:rgba(139,92,246,.15);color:#c4b5fd;">
          <i class="fa fa-clock"></i>
        </div>
        <div>
          <div class="contact-info-title">Office Hours</div>
          <div class="contact-info-text">
            Mon – Fri: 9:00 AM – 5:00 PM<br>
            Saturday: 10:00 AM – 1:00 PM<br>
            Sunday: Closed
          </div>
        </div>
      </div>

      <!-- Social row -->
      <div class="contact-socials-card">
        <h4>Follow Us on Social Media</h4>
        <div class="contact-social-row">
          <a href="#" class="contact-social-btn fb"><i class="fab fa-facebook-f"></i> Facebook</a>
          <a href="#" class="contact-social-btn ig"><i class="fab fa-instagram"></i> Instagram</a>
          <a href="#" class="contact-social-btn li"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
          <a href="#" class="contact-social-btn tw"><i class="fab fa-twitter"></i> Twitter</a>
        </div>
      </div>
    </div>

    <!-- RIGHT: Form -->
    <div class="contact-form-card reveal">
      <!-- Form -->
      <div id="formWrap">
        <h3>Send Message</h3>
        <p>Write Your Message Here and we will Connect.</p>

        <div class="form-row-2">
          <div class="form-group">
            <label>First Name</label>
            <div class="input-wrap">
              <i class="fa fa-user input-icon"></i>
              <input type="text" id="fname" placeholder="Ahmed" required>
            </div>
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <div class="input-wrap">
              <i class="fa fa-user input-icon"></i>
              <input type="text" id="lname" placeholder="Khan" required>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <div class="input-wrap">
            <i class="fa fa-envelope input-icon"></i>
            <input type="email" id="email" placeholder="ahmed@example.com" required>
          </div>
        </div>

        <div class="form-group">
          <label>Phone (Optional)</label>
          <div class="input-wrap">
            <i class="fa fa-phone input-icon"></i>
            <input type="tel" id="phone" placeholder="+92 300 0000000">
          </div>
        </div>

        <div class="form-group">
          <label>Subject</label>
          <div class="input-wrap">
            <i class="fa fa-tag input-icon"></i>
            <select id="subject">
              <option value="" disabled selected>Select a category</option>
              <option value="general">General Inquiry</option>
              <option value="support">Technical Support</option>
              <option value="partnership">University Partnership</option>
              <option value="event">Event Related Issue</option>
              <option value="billing">Billing / Payment</option>
              <option value="other">Other</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label>Your Message</label>
          <div class="input-wrap textarea-wrap">
            <i class="fa fa-comment input-icon"></i>
            <textarea id="message" placeholder="Write your question or message here..." required></textarea>
          </div>
        </div>

        <label class="form-checkbox" onclick="toggleCheck()">
          <input type="checkbox" id="agreeCheck">
          <span><div class="checkbox-box" id="checkBox"></div></span>
          <span>I agree to the <a href="#">Privacy Policy</a> and <a href="#">Terms of Service</a>.</span>
        </label>

        <button class="btn-submit-full" onclick="submitForm()">
          <i class="fa fa-paper-plane"></i> Send Message
        </button>
      </div>

      <!-- Success message (hidden by default) -->
      <div class="success-msg" id="successMsg">
        <div class="success-icon"><i class="fa fa-circle-check"></i></div>
        <h3>Message Sent!</h3>
        <p>Thank you for reaching out. We will reply to your email within 24 hours.</p>
        <button class="btn-submit-full" style="margin-top:24px;" onclick="resetForm()">
          <i class="fa fa-rotate-left"></i> Send Another Message
        </button>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════ FAQ ═══════════════ -->
<section class="faq-section">
  <div class="faq-header reveal">
    <div class="section-label">FAQ</div>
    <h2 class="section-title">Frequently Asked Questions</h2>
    <p class="section-sub">Here are answers to common questions. Didn't find what you need? Contact us directly.</p>
  </div>
  <div class="faq-grid">
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        Is GDC Events Portal free or paid?
        <i class="fa fa-chevron-down"></i>
      </div>
      <div class="faq-a">GDC Events Portal is completely free for students — signup, event discovery, and registration. Premium features are available for event organizers.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        Where do I get my ticket after registration?
        <i class="fa fa-chevron-down"></i>
      </div>
      <div class="faq-a">After registering, your digital ticket will be available in your user dashboard. You can download it as PDF or show the QR code.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        What happens if an event is cancelled?
        <i class="fa fa-chevron-down"></i>
      </div>
      <div class="faq-a">If an event is cancelled, you will receive an email and dashboard notification. Your registration will be automatically cancelled.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        How do I connect my institution to GDC Events Portal?
        <i class="fa fa-chevron-down"></i>
      </div>
      <div class="faq-a">Contact our team at <strong>admin@gdclalqilla.edu.pk</strong> for partnership inquiries. We will set up your institution for free.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        I forgot my password, what should I do?
        <i class="fa fa-chevron-down"></i>
      </div>
      <div class="faq-a">On the login page, use the "Forgot Password" option. Enter your email and a reset link will be sent to you.</div>
    </div>
    <div class="faq-item">
      <div class="faq-q" onclick="toggleFaq(this)">
        How do I add my event to GDC Events Portal?
        <i class="fa fa-chevron-down"></i>
      </div>
      <div class="faq-a">Request an organizer account from admin or email us. After approval, you can add events directly to the platform.</div>
    </div>
  </div>
</section>

<!-- ═══════════════ MAP ═══════════════ -->
<section class="map-section">
  <div class="map-wrap">
    <div class="map-placeholder">
      <i class="fa fa-map-location-dot"></i>
      <h3>Govt Degree College Lal Qilla</h3>
      <p>Lower Dir, KPK, Pakistan</p>
    </div>
  </div>
</section>

<!-- ═══════════════ FOOTER ═══════════════ -->
<footer>
  <div class="footer-top">
    <div class="footer-brand">
      <a href="index.php" class="nav-logo" style="font-size:1.4rem;"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
      <p>GDC Lal Qilla's official event management portal. Discover and register for campus events.</p>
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

<script src="assets/js/contact.js"></script>
</body>
</html>
