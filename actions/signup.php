<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /event-management-system/signup.php');
    exit;
}

if (isLoggedIn()) {
    header('Location: /event-management-system/user/dashboard.php');
    exit;
}

$result = signupUser($pdo, $_POST);

if (isset($result['error'])) {
    setFlash('error', $result['error']);
    header('Location: /event-management-system/signup.php');
    exit;
}

setFlash('success', 'Account created successfully! Please login.');
header('Location: /event-management-system/login.php');
exit;
?>
