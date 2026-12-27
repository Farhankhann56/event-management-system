<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — includes/functions.php
// Reusable helper functions — har jagah use hongi
// ═══════════════════════════════════════════════════

// ── SESSION START (ek baar) ──────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── SANITIZE INPUT ───────────────────────────────
// User se aane wala data clean karo
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// ── REDIRECT ─────────────────────────────────────
function redirect($url) {
    // Agar absolute path nahi hai to base add karo
    if (strpos($url, 'http') !== 0 && strpos($url, '/') !== 0) {
        $url = '/event-management-system/' . ltrim($url, '/');
    }
    header("Location: $url");
    exit;
}

// ── FLASH MESSAGES ───────────────────────────────
// Set karo ek page pe, show karo doosre pe
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ── PASSWORD ─────────────────────────────────────
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// ── SESSION HELPERS ──────────────────────────────
function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

function isAdmin() {
    return !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function currentUser() {
    return [
        'id'         => $_SESSION['user_id']         ?? null,
        'first_name' => $_SESSION['user_first_name'] ?? '',
        'last_name'  => $_SESSION['user_last_name']  ?? '',
        'email'      => $_SESSION['user_email']      ?? '',
        'role'       => $_SESSION['user_role']        ?? '',
        'avatar'     => $_SESSION['user_avatar']      ?? null,
    ];
}

function setUserSession($user) {
    $_SESSION['user_id']         = $user['id'];
    $_SESSION['user_first_name'] = $user['first_name'];
    $_SESSION['user_last_name']  = $user['last_name'];
    $_SESSION['user_email']      = $user['email'];
    $_SESSION['user_role']       = $user['role'];
    $_SESSION['user_avatar']     = $user['avatar'];
}

// ── TICKET NUMBER GENERATOR ──────────────────────
// Format: EVT-2026-00001
function generateTicketNo($pdo) {
    $year = date('Y');
    $stmt = $pdo->query("SELECT COUNT(*) FROM tickets");
    $count = $stmt->fetchColumn() + 1;
    return 'EVT-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
}

// ── DATE FORMAT ──────────────────────────────────
// 2026-06-20 → June 20, 2026
function formatDate($date) {
    return date('F j, Y', strtotime($date));
}

// 14:00:00 → 2:00 PM
function formatTime($time) {
    return date('g:i A', strtotime($time));
}

// ── SEATS AVAILABLE ──────────────────────────────
function seatsLeft($total, $booked) {
    return max(0, $total - $booked);
}

function isFull($total, $booked) {
    return $booked >= $total;
}

// ── IMAGE UPLOAD ─────────────────────────────────
function uploadImage($file, $folder = 'assets/uploads/') {
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return ['error' => 'Only JPG, PNG, WEBP files are allowed'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['error' => 'Image must be smaller than 2MB'];
    }

    $filename = uniqid('img_', true) . '.' . $ext;
    $path     = $folder . $filename;

    if (!is_dir($folder)) mkdir($folder, 0755, true);

    if (move_uploaded_file($file['tmp_name'], $path)) {
        return ['success' => true, 'path' => $path];
    }
    return ['error' => 'Upload failed'];
}

// ── NOTIFICATION CREATE ──────────────────────────
function createNotification($pdo, $user_id, $type, $title, $message) {
    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, type, title, message)
        VALUES (:user_id, :type, :title, :message)
    ");
    $stmt->execute([
        ':user_id' => $user_id,
        ':type'    => $type,
        ':title'   => $title,
        ':message' => $message,
    ]);
}

// ── UNREAD NOTIFICATIONS COUNT ───────────────────
function unreadNotifCount($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM notifications
        WHERE user_id = :user_id AND is_read = 0
    ");
    $stmt->execute([':user_id' => $user_id]);
    return (int) $stmt->fetchColumn();
}
?>
