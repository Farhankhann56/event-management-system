<?php
require_once __DIR__ . '/../../includes/admin_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/admin/profile.php'); exit; }
$cur = $_POST['current_password'] ?? '';
$new = $_POST['new_password']     ?? '';
$con = $_POST['confirm_password'] ?? '';
if (!$cur || !$new || !$con) { setFlash('error','Please fill all fields'); header('Location: /event-management-system/admin/profile.php'); exit; }
if ($new !== $con) { setFlash('error','Passwords do not match'); header('Location: /event-management-system/admin/profile.php'); exit; }
if (strlen($new) < 8) { setFlash('error','Password must be at least 8 characters'); header('Location: /event-management-system/admin/profile.php'); exit; }
$stmt = $pdo->prepare("SELECT password FROM users WHERE id=:id"); $stmt->execute([':id'=>$user['id']]);
$row = $stmt->fetch();
if (!verifyPassword($cur, $row['password'])) { setFlash('error','Current password is incorrect'); header('Location: /event-management-system/admin/profile.php'); exit; }
$pdo->prepare("UPDATE users SET password=:pw WHERE id=:id")->execute([':pw'=>hashPassword($new),':id'=>$user['id']]);
setFlash('success','Password changed successfully!');
header('Location: /event-management-system/admin/profile.php'); exit;
?>
