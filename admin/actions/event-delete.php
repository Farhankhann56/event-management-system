<?php
require_once __DIR__ . '/../../includes/admin_common.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /event-management-system/admin/events.php'); exit; }
$id = intval($_POST['event_id'] ?? 0);
if (!$id) { setFlash('error', 'Invalid request'); header('Location: /event-management-system/admin/events.php'); exit; }
$pdo->prepare("DELETE FROM events WHERE id=:id")->execute([':id'=>$id]);
setFlash('success', 'Event deleted successfully!');
header('Location: /event-management-system/admin/events.php'); exit;
?>
