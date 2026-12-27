<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — includes/middleware.php
// Page protection — unauthorized access rokna
// ═══════════════════════════════════════════════════

require_once __DIR__ . '/functions.php';

// ── USER LOGIN REQUIRED ──────────────────────────
// user/ pages pe lagao
function requireLogin($redirect = '../login.php') {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login first');
        redirect($redirect);
    }
}

// ── ADMIN LOGIN REQUIRED ─────────────────────────
// admin/ pages pe lagao
function requireAdmin($redirect = '../admin/login.php') {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login first');
        redirect($redirect);
    }
    if (!isAdmin()) {
        setFlash('error', 'Access denied — admin only area');
        redirect('../index.php');
    }
}

// ── ALREADY LOGGED IN ────────────────────────────
// login.php aur signup.php pe lagao
// agar already logged in hai to dashboard pe bhejo
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        if (isAdmin()) {
            redirect('admin/dashboard.php');
        } else {
            redirect('user/dashboard.php');
        }
    }
}
?>
