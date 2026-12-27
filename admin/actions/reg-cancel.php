<?php
require_once __DIR__ . '/../../includes/admin_common.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>'Invalid']); exit; }
$id = intval($_POST['reg_id'] ?? 0);
if (!$id) { echo json_encode(['error'=>'Invalid ID']); exit; }
$stmt = $pdo->prepare("SELECT event_id FROM registrations WHERE id=:id"); $stmt->execute([':id'=>$id]);
$reg = $stmt->fetch();
if (!$reg) { echo json_encode(['error'=>'Registration not found']); exit; }
$pdo->prepare("UPDATE registrations SET status='cancelled' WHERE id=:id")->execute([':id'=>$id]);
$pdo->prepare("UPDATE events SET booked_seats=GREATEST(booked_seats-1,0) WHERE id=:eid")->execute([':eid'=>$reg['event_id']]);
echo json_encode(['success'=>true]);
?>
