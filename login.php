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
  <title>Login — GDC Events Portal</title>
<link rel="stylesheet" href="assets/css/base.css">
<link rel="stylesheet" href="assets/css/login.css">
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

<!-- PAGE -->
<div class="page">

  <!-- LEFT PANEL -->
  <div class="left-panel">
    <div class="left-badge"><i class="fa-solid fa-shield-halved"></i> Secure Login</div>
    <h1>Welcome back to<br><span class="accent">GDC Events Portal</span></h1>
    <p>Login to access your registered events, download tickets, and manage your profile.</p>

    <div class="feature-list">
      <div class="feature-item">
        <div class="feature-icon" style="background:rgba(30,94,255,.15);">🎟️</div>
        <div class="feature-text">
          <strong>Instant Tickets</strong>
          <span>Download PDF tickets after registration</span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon" style="background:rgba(0,212,255,.12);">📅</div>
        <div class="feature-text">
          <strong>My Registrations</strong>
          <span>Track all your upcoming events in one place</span>
        </div>
      </div>
      <div class="feature-item">
        <div class="feature-icon" style="background:rgba(139,92,246,.15);">👤</div>
        <div class="feature-text">
          <strong>Personal Profile</strong>
          <span>Update info and profile picture anytime</span>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="right-panel">
    <div class="form-card">
      <h2>Sign In</h2>
      <p class="form-sub">Don't have an account? <a href="signup.php">Create one free</a></p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="actions/login.php" id="loginForm">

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
              placeholder="Enter your password" required class="has-toggle"/>
            <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">
              <i class="fa fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-row">
          <label class="checkbox-wrap">
            <input type="checkbox" name="remember" id="remember">
            <span class="checkbox-box"></span>
            <span class="checkbox-label">Remember me</span>
          </label>
          <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
        </div>

        <button type="submit" class="btn-submit">
          <i class="fa fa-right-to-bracket"></i> Sign In
        </button>
      </form>

      <div class="divider">or continue with</div>
      <div class="social-login">
        <a href="#" class="btn-social"><i class="fab fa-google"></i> Google</a>
        <a href="#" class="btn-social"><i class="fab fa-github"></i> GitHub</a>
      </div>

      <div style="margin-bottom:16px;padding:10px 14px;border-radius:8px;background:rgba(0,212,255,.08);border:1px solid rgba(0,212,255,.2);font-size:.8rem;color:var(--gray-300);text-align:center;">
          Admin? <a href="admin/login.php" style="color:var(--cyan);font-weight:600;">Admin panel se login karo</a>
        </div>
        <div class="form-bottom">
        New to GDC Events Portal? <a href="signup.php">Create a free account</a>
      </div>
    </div>
  </div>
</div>


<script src="assets/js/global.js"></script>
</body>
</html>