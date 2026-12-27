<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — user/actions/change-password.php
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/../../includes/middleware.php';
require_once __DIR__ . '/../../includes/db.php';
requireLogin('/event-management-system/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /event-management-system/user/profile.php');
    exit;
}

$user_id         = currentUser()['id'];
$current_password = $_POST['current_password'] ?? '';
$new_password     = $_POST['new_password']      ?? '';
$confirm_password = $_POST['confirm_password']  ?? '';

if (!$current_password || !$new_password || !$confirm_password) {
    setFlash('error', 'All fields are required');
    header('Location: /event-management-system/user/profile.php#security');
    exit;
}

if ($new_password !== $confirm_password) {
    setFlash('error', 'Naye passwords match nahi kar rahe');
    header('Location: /event-management-system/user/profile.php#security');
    exit;
}

if (strlen($new_password) < 8) {
    setFlash('error', 'Password must be at least 8 characters');
    header('Location: /event-management-system/user/profile.php#security');
    exit;
}

// Get current password hash
$stmt = $pdo->prepare("SELECT password FROM users WHERE id = :uid");
$stmt->execute([':uid' => $user_id]);
$user = $stmt->fetch();

if (!verifyPassword($current_password, $user['password'])) {
    setFlash('error', 'Current password is incorrect');
    header('Location: /event-management-system/user/profile.php#security');
    exit;
}

// Update password
$stmt = $pdo->prepare("UPDATE users SET password = :pw WHERE id = :uid");
$stmt->execute([':pw' => hashPassword($new_password), ':uid' => $user_id]);

setFlash('success', 'Password changed successfully!');
header('Location: /event-management-system/user/profile.php#security');
exit;
?>
