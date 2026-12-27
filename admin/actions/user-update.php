<?php
require_once __DIR__ . '/../../includes/admin_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/admin/users.php'); exit; }

$uid    = intval($_POST['user_id'] ?? 0);
$fname  = clean($_POST['f_fname']  ?? '');
$lname  = clean($_POST['f_lname']  ?? '');
$email  = clean($_POST['f_email']  ?? '');
$role   = clean($_POST['f_role']   ?? 'user');
$status = clean($_POST['f_status'] ?? 'active');

if (!$uid || !$fname || !$lname || !$email) { setFlash('error', 'Please fill all fields'); header('Location: /event-management-system/admin/users.php'); exit; }
if ($uid === (int)$user['id'] && $status === 'banned') { setFlash('error', 'You cannot ban your own account'); header('Location: /event-management-system/admin/users.php'); exit; }

$pdo->prepare("UPDATE users SET first_name=:fn,last_name=:ln,email=:e,role=:r,status=:s WHERE id=:id")
    ->execute([':fn'=>$fname,':ln'=>$lname,':e'=>$email,':r'=>$role,':s'=>$status,':id'=>$uid]);
setFlash('success', 'User updated successfully!');
header('Location: /event-management-system/admin/users.php'); exit;
?>
