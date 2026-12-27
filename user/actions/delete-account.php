<?php
require_once __DIR__ . '/../../includes/middleware.php';
require_once __DIR__ . '/../../includes/db.php';
requireLogin('/event-management-system/login.php');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/user/settings.php'); exit; }
$user_id  = currentUser()['id'];
$password = $_POST['confirm_password'] ?? '';
$stmt = $pdo->prepare("SELECT password FROM users WHERE id=:id");
$stmt->execute([':id'=>$user_id]);
$row = $stmt->fetch();
if (!verifyPassword($password, $row['password'])) {
    setFlash('error', 'Incorrect password');
    header('Location: /event-management-system/user/settings.php'); exit;
}
$pdo->prepare("DELETE FROM users WHERE id=:id")->execute([':id'=>$user_id]);
session_destroy();
header('Location: /event-management-system/index.php'); exit;
?>
