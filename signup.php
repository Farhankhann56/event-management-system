<?php
require_once __DIR__ . '/includes/middleware.php';
redirectIfLoggedIn();
$flash = getFlash();
$error   = ($flash && $flash['type'] === 'error')   ? $flash['message'] : '';
$success = ($flash && $flash['type'] === 'success') ? $flash['message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up — GDC Events Portal</title>
   <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/signup.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  
</head>
<body>

<div class="bg-wrap"></div>
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<!-- NAVBAR -->
<nav>
  <a href="index.php" class="nav-logo"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
  <div class="nav-actions">
    <a href="login.php" class="btn-ghost">Login</a>
    <a href="signup.php" class="btn-primary">Sign Up</a>
  </div>
</nav>

<div class="page">

  <!-- LEFT — FORM -->
  <div class="left-panel">
    <div class="form-card">
      <h2>Create Account</h2>
      <p class="form-sub">Already have an account? <a href="login.php">Sign in here</a></p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="actions/signup.php" id="signupForm">

        <div class="form-row-2">
          <div class="form-group">
            <label for="first_name">First Name</label>
            <div class="input-wrap">
              <i class="fa fa-user input-icon"></i>
              <input type="text" id="first_name" name="first_name"
                placeholder="Ahmed" required
                value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>"/>
            </div>
          </div>
          <div class="form-group">
            <label for="last_name">Last Name</label>
            <div class="input-wrap">
              <i class="fa fa-user input-icon"></i>
              <input type="text" id="last_name" name="last_name"
                placeholder="Khan" required
                value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>"/>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <div class="input-wrap">
            <i class="fa fa-envelope input-icon"></i>
            <input type="email" id="email" name="email"
              placeholder="yourname@email.com" required
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"/>
          </div>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrap">
            <i class="fa fa-lock input-icon"></i>
            <input type="password" id="password" name="password"
              placeholder="Min. 8 characters" required class="has-toggle"
              oninput="checkStrength(this.value)"/>
            <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">
              <i class="fa fa-eye"></i>
            </button>
          </div>
          <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
          <div class="strength-label" id="strength-label">Enter a password</div>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password</label>
          <div class="input-wrap">
            <i class="fa fa-lock input-icon"></i>
            <input type="password" id="confirm_password" name="confirm_password"
              placeholder="Re-enter your password" required class="has-toggle"/>
            <button type="button" class="toggle-pass" onclick="togglePassword('confirm_password', this)">
              <i class="fa fa-eye"></i>
            </button>
          </div>
        </div>

        <label class="terms-wrap" onclick="toggleTerms()">
          <input type="checkbox" name="terms" id="terms" required>
          <span class="checkbox-box"></span>
          <span class="terms-text">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
        </label>

        <button type="submit" class="btn-submit" id="submitBtn">
          <i class="fa fa-user-plus"></i> Create My Account
        </button>
      </form>

      <div class="divider">or sign up with</div>
      <div class="social-login">
        <a href="#" class="btn-social"><i class="fab fa-google"></i> Google</a>
        <a href="#" class="btn-social"><i class="fab fa-github"></i> GitHub</a>
      </div>

      <div class="form-bottom">
        Already a member? <a href="login.php">Sign in to your account</a>
      </div>
    </div>
  </div>

  <!-- RIGHT — INFO -->
  <div class="right-panel">
    <div class="right-badge"><i class="fa-solid fa-bolt"></i> Join Free Today</div>
    <h2>Join <span class="accent">5,400+</span><br>Students Already<br>on GDC Events Portal</h2>
    <p>Register for university events, get instant tickets, and never miss out on what's happening on campus.</p>

    <div class="signup-stats">
      <div class="stat-card">
        <div class="stat-num">120+</div>
        <div class="stat-lbl">Events Available</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">Free</div>
        <div class="stat-lbl">Always Free to Join</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">PDF</div>
        <div class="stat-lbl">Instant Tickets</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">38+</div>
        <div class="stat-lbl">Universities</div>
      </div>
    </div>

    <div class="mini-testi">
      <div class="mini-testi-stars">★★★★★</div>
      <p class="mini-testi-text">"Sign up liya aur 2 minute mein Hackathon ka ticket haath mein tha. Kamaal ka platform hai!"</p>
      <div class="mini-testi-author">
        <div class="mini-avatar">ZA</div>
        <div>
          <div class="mini-name">Zainab Ali</div>
          <div class="mini-role">Software Engineering, NUST</div>
        </div>
      </div>
    </div>
  </div>
</div>


<script src="assets/js/global.js"></script>
</body>
</html>