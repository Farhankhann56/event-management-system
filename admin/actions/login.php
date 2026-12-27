<?php
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /event-management-system/admin/login.php');
    exit;
}

if (isLoggedIn() && isAdmin()) {
    header('Location: /event-management-system/admin/dashboard.php');
    exit;
}

$email    = $_POST['email']    ?? '';
$password = $_POST['password'] ?? '';

$result = loginUser($pdo, $email, $password, 'admin');

if (isset($result['error'])) {
    setFlash('error', $result['error']);
    header('Location: /event-management-system/admin/login.php');
    exit;
}

header('Location: /event-management-system/admin/dashboard.php');
exit;
?>
