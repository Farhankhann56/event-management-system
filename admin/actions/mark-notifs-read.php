<?php
require_once __DIR__ . '/../../includes/admin_common.php';
header('Content-Type: application/json');
$pdo->query("UPDATE notifications SET is_read=1");
echo json_encode(['success' => true]);
?>