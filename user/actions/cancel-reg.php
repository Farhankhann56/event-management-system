<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — user/actions/cancel-reg.php
// Registration cancel karna
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/../../includes/middleware.php';
require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Login required']);
    exit;
}

$user_id = currentUser()['id'];
$reg_id  = intval($_POST['reg_id'] ?? 0);

if (!$reg_id) {
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

// Check registration belongs to this user and event is upcoming
$stmt = $pdo->prepare("
    SELECT r.id, r.status, e.event_date, e.id AS event_id
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.id = :reg_id AND r.user_id = :uid
");
$stmt->execute([':reg_id' => $reg_id, ':uid' => $user_id]);
$reg = $stmt->fetch();

if (!$reg) {
    echo json_encode(['error' => 'Registration not found']);
    exit;
}
if ($reg['status'] === 'cancelled') {
    echo json_encode(['error' => 'Already cancelled']);
    exit;
}
if ($reg['event_date'] < date('Y-m-d')) {
    echo json_encode(['error' => 'Cannot cancel completed events']);
    exit;
}

// Cancel registration
$stmt = $pdo->prepare("UPDATE registrations SET status = 'cancelled' WHERE id = :id");
$stmt->execute([':id' => $reg_id]);

// Booked seats kam karo
$stmt = $pdo->prepare("UPDATE events SET booked_seats = booked_seats - 1 WHERE id = :event_id AND booked_seats > 0");
$stmt->execute([':event_id' => $reg['event_id']]);

// Notification
createNotification(
    $pdo, $user_id, 'cancel',
    'Registration Cancelled',
    'Your registration has been cancelled.'
);

echo json_encode(['success' => true]);
?>
