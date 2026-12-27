<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — actions/register-event.php
// Event registration + ticket generate karna
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

// Login required
if (!isLoggedIn()) {
    header('Location: /event-management-system/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /event-management-system/events.php');
    exit;
}

$user_id    = currentUser()['id'];
$event_id   = intval($_POST['event_id'] ?? 0);
$university = clean($_POST['university'] ?? '');

if (!$event_id) {
    setFlash('error', 'Invalid event');
    header('Location: /event-management-system/events.php');
    exit;
}

// ── 1. Event check karo ──────────────────────────
$stmt = $pdo->prepare("
    SELECT * FROM events WHERE id=:id AND status='active'
");
$stmt->execute([':id' => $event_id]);
$event = $stmt->fetch();

if (!$event) {
    setFlash('error', 'Event not found or not active');
    header('Location: /event-management-system/events.php');
    exit;
}

// ── 2. Seats check ───────────────────────────────
if ($event['booked_seats'] >= $event['total_seats']) {
    setFlash('error', 'All seats are full!');
    header('Location: /event-management-system/event-detail.php?id=' . $event_id);
    exit;
}

// ── 3. Already registered? ───────────────────────
$stmt = $pdo->prepare("
    SELECT id FROM registrations
    WHERE user_id=:uid AND event_id=:eid AND status != 'cancelled'
");
$stmt->execute([':uid' => $user_id, ':eid' => $event_id]);
if ($stmt->fetch()) {
    setFlash('error', 'You are already registered for this event!');
    header('Location: /event-management-system/event-detail.php?id=' . $event_id);
    exit;
}

// ── 4. University update karo (agar di hai) ──────
if ($university) {
    $pdo->prepare("UPDATE users SET university=:uni WHERE id=:id")
        ->execute([':uni' => $university, ':id' => $user_id]);
    $_SESSION['user_university'] = $university;
}

// ── 5. Registration insert ────────────────────────
$pdo->beginTransaction();
try {
    // Registration
    $stmt = $pdo->prepare("
        INSERT INTO registrations (user_id, event_id, status, registered_at)
        VALUES (:uid, :eid, 'confirmed', NOW())
    ");
    $stmt->execute([':uid' => $user_id, ':eid' => $event_id]);
    $reg_id = $pdo->lastInsertId();

    // Booked seats +1
    $pdo->prepare("UPDATE events SET booked_seats=booked_seats+1 WHERE id=:id")
        ->execute([':id' => $event_id]);

    // ── 6. Ticket generate karo ──────────────────
    $ticket_no = generateTicketNo($pdo);
    $pdo->prepare("
        INSERT INTO tickets (registration_id, ticket_no, issued_at)
        VALUES (:rid, :tno, NOW())
    ")->execute([':rid' => $reg_id, ':tno' => $ticket_no]);

    // ── 7. Notification ──────────────────────────
    createNotification(
        $pdo, $user_id, 'ticket',
        'Registration Confirmed! 🎉',
        'You have successfully registered for "' . $event['title'] . '" successfully. Ticket No: ' . $ticket_no
    );

    $pdo->commit();

    setFlash('success', 'Registration successful! Ticket No: ' . $ticket_no);
    header('Location: /event-management-system/user/ticket.php');
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    setFlash('error', 'Registration failed. Please try again.');
    header('Location: /event-management-system/event-detail.php?id=' . $event_id);
    exit;
}
?>
