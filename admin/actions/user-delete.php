<?php
require_once __DIR__ . '/../../includes/admin_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/admin/users.php'); exit; }
$uid = intval($_POST['user_id'] ?? 0);
if (!$uid || $uid === (int)$user['id']) { setFlash('error', 'Invalid request'); header('Location: /event-management-system/admin/users.php'); exit; }
$pdo->prepare("DELETE FROM users WHERE id=:id")->execute([':id'=>$uid]);
setFlash('success', 'User deleted successfully!');
header('Location: /event-management-system/admin/users.php'); exit;
?>
