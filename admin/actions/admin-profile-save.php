<?php
require_once __DIR__ . '/../../includes/admin_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/admin/profile.php'); exit; }
$fname = clean($_POST['first_name'] ?? '');
$lname = clean($_POST['last_name']  ?? '');
if (!$fname || !$lname) { setFlash('error', 'Name is required'); header('Location: /event-management-system/admin/profile.php'); exit; }
$avatar_sql = '';
$params = [':fn'=>$fname,':ln'=>$lname,':id'=>$user['id']];
if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === 0) {
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/event-management-system/assets/uploads/avatars/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
    $filename = uniqid('avatar_') . '.' . $ext;
    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_dir . $filename)) {
        $avatar_path = 'assets/uploads/avatars/' . $filename;
        $avatar_sql = ',avatar=:av';
        $params[':av'] = $avatar_path;
        $_SESSION['user_avatar'] = $avatar_path;
    }
}
$pdo->prepare("UPDATE users SET first_name=:fn,last_name=:ln{$avatar_sql} WHERE id=:id")->execute($params);
$_SESSION['user_first_name'] = $fname;
$_SESSION['user_last_name']  = $lname;
setFlash('success', 'Profile updated successfully!');
header('Location: /event-management-system/admin/profile.php'); exit;
?>
