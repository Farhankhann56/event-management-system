<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — user/actions/update-profile.php
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/../../includes/middleware.php';
require_once __DIR__ . '/../../includes/db.php';
requireLogin('/event-management-system/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /event-management-system/user/profile.php');
    exit;
}

$user_id    = currentUser()['id'];
$first_name = clean($_POST['first_name'] ?? '');
$last_name  = clean($_POST['last_name']  ?? '');
$phone      = clean($_POST['phone']      ?? '');
$university = clean($_POST['university'] ?? '');
$department = clean($_POST['department'] ?? '');
$bio        = clean($_POST['bio']        ?? '');

if (!$first_name || !$last_name) {
    setFlash('error', 'Name is required');
    header('Location: /event-management-system/user/profile.php');
    exit;
}

// Avatar upload
$avatar = null;
if (!empty($_FILES['avatar']['name'])) {
    // Use absolute path for upload, store relative path in DB
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/event-management-system/assets/uploads/avatars/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    
    $allowed_ext = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
    
    if (!in_array($ext, $allowed_ext)) {
        setFlash('error', 'Only JPG, PNG, WEBP allowed');
        header('Location: /event-management-system/user/profile.php'); exit;
    }
    if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
        setFlash('error', 'Image must be under 2MB');
        header('Location: /event-management-system/user/profile.php'); exit;
    }
    
    $filename = uniqid('avatar_') . '.' . $ext;
    $dest = $upload_dir . $filename;
    
    if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $dest)) {
        setFlash('error', 'Upload failed - check folder permissions');
        header('Location: /event-management-system/user/profile.php'); exit;
    }
    // Store ONLY relative path in DB
    $avatar = 'assets/uploads/avatars/' . $filename; // relative path only
}

// Build update query
if ($avatar) {
    $stmt = $pdo->prepare("
        UPDATE users SET first_name=:fn, last_name=:ln, phone=:ph,
        university=:uni, department=:dep, bio=:bio, avatar=:av
        WHERE id=:uid
    ");
    $stmt->execute([
        ':fn' => $first_name, ':ln' => $last_name,
        ':ph' => $phone, ':uni' => $university,
        ':dep' => $department, ':bio' => $bio,
        ':av' => $avatar, ':uid' => $user_id
    ]);
} else {
    $stmt = $pdo->prepare("
        UPDATE users SET first_name=:fn, last_name=:ln, phone=:ph,
        university=:uni, department=:dep, bio=:bio
        WHERE id=:uid
    ");
    $stmt->execute([
        ':fn' => $first_name, ':ln' => $last_name,
        ':ph' => $phone, ':uni' => $university,
        ':dep' => $department, ':bio' => $bio,
        ':uid' => $user_id
    ]);
}

// Update session
$_SESSION['user_first_name'] = $first_name;
$_SESSION['user_last_name']  = $last_name;
if ($avatar) $_SESSION['user_avatar'] = $avatar;

setFlash('success', 'Profile updated successfully!');
header('Location: /event-management-system/user/profile.php');
exit;
?>
