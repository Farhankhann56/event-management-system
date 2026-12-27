<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /event-management-system/login.php');
    exit;
}

if (isLoggedIn()) {
    $role = currentUser()['role'];
    header('Location: /event-management-system/' . ($role === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'));
    exit;
}

$email    = $_POST['email']    ?? '';
$password = $_POST['password'] ?? '';

// Sirf user login — admin yahan se login nahi kar sakta
$result = loginUser($pdo, $email, $password, 'user');

if (isset($result['error'])) {
    setFlash('error', $result['error']);
    header('Location: /event-management-system/login.php');
    exit;
}

header('Location: /event-management-system/user/dashboard.php');
exit;
?>
