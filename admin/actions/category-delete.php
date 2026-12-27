<?php
require_once __DIR__ . '/../../includes/admin_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/admin/categories.php'); exit; }
$id = intval($_POST['cat_id'] ?? 0);
$cnt = $pdo->prepare("SELECT COUNT(*) FROM events WHERE category_id=:id"); $cnt->execute([':id'=>$id]);
if ($cnt->fetchColumn() > 0) { setFlash('error', 'Please delete events in this category first'); header('Location: /event-management-system/admin/categories.php'); exit; }
$pdo->prepare("DELETE FROM categories WHERE id=:id")->execute([':id'=>$id]);
setFlash('success', 'Category deleted successfully!');
header('Location: /event-management-system/admin/categories.php'); exit;
?>
