<?php
require_once __DIR__ . '/../includes/middleware.php';
if (isLoggedIn() && isAdmin()) { redirect('dashboard.php'); }
$flash = getFlash();
$error   = ($flash && $flash['type'] === 'error')   ? $flash['message'] : '';
$success = ($flash && $flash['type'] === 'success') ? $flash['message'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login — GDC Events Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/base.css">
  <link rel="stylesheet" href="../assets/css/auth.css">
  <link rel="stylesheet" href="../assets/css/base.css">
  <link rel="stylesheet" href="../assets/css/auth.css">
  
</head>
<body>

<div class="bg-wrap"></div>
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<!-- NAVBAR -->
<nav>
  <a href="../index.php" class="nav-logo"><span class="logo-gdc">GDC</span><span class="logo-divider">|</span><span class="logo-events">Events</span></a>
  <div class="nav-actions">
    <a href="../index.php" class="btn-ghost"><i class="fa fa-arrow-left" style="margin-right:8px;"></i> Back to Site</a>
  </div>
</nav>

<!-- PAGE -->
<div class="page">
  <div class="admin-form-wrap">
    <div class="form-card admin-card">

      <div class="admin-icon-circle">
        <i class="fa fa-shield-halved"></i>
      </div>

      <div class="admin-badge"><i class="fa fa-lock"></i> Restricted Access</div>

      <h2>Admin Portal</h2>
      <p class="form-sub">Sign in with your administrator credentials to manage GDC Events Portal.</p>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error"><i class="fa fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="actions/login.php" id="adminLoginForm">

        <div class="form-group">
          <label for="email">Admin Email</label>
          <div class="input-wrap">
            <i class="fa fa-envelope input-icon"></i>
            <input type="email" id="email" name="email"
              placeholder="admin@gdc_events_portal.com" required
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
            <span class="checkbox-label">Keep me signed in</span>
          </label>
        </div>

        <button type="submit" class="btn-submit">
          <i class="fa fa-right-to-bracket"></i> Sign In to Admin Panel
        </button>
      </form>

      <div class="security-note">
        <i class="fa fa-circle-info"></i>
        <span>This area is restricted to authorized administrators only. All login attempts are monitored and logged for security purposes.</span>
      </div>
    </div>

    <div class="back-to-site">
      <a href="../login.php"><i class="fa fa-user"></i> Not an admin? Go to user login</a>
    </div>
  </div>
</div>


<script src="../assets/js/global.js"></script>
</body>
</html>