<?php
require_once __DIR__ . '/../../includes/admin_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/admin/categories.php'); exit; }

$cat_id = intval($_POST['cat_id'] ?? 0);
$name   = clean($_POST['name']    ?? '');
$emoji  = clean($_POST['emoji']   ?? '🎤');
$color  = clean($_POST['color']   ?? '#1E5EFF');

if (!$name) { setFlash('error', 'Category naam zaroori hai'); header('Location: /event-management-system/admin/categories.php'); exit; }

if ($cat_id) {
    $pdo->prepare("UPDATE categories SET name=:n,emoji=:e,color=:c WHERE id=:id")->execute([':n'=>$name,':e'=>$emoji,':c'=>$color,':id'=>$cat_id]);
    setFlash('success', 'Category updated successfully!');
} else {
    $exists = $pdo->prepare("SELECT id FROM categories WHERE name=:n"); $exists->execute([':n'=>$name]);
    if ($exists->fetch()) { setFlash('error', 'This category already exists'); header('Location: /event-management-system/admin/categories.php'); exit; }
    $pdo->prepare("INSERT INTO categories (name,emoji,color) VALUES (:n,:e,:c)")->execute([':n'=>$name,':e'=>$emoji,':c'=>$color]);
    setFlash('success', 'New category added successfully!');
}
header('Location: /event-management-system/admin/categories.php'); exit;
?>
