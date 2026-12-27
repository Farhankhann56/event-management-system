<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — admin/actions/event-save.php
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/../../includes/admin_common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /event-management-system/admin/events.php'); exit;
}

// Read fields — support both naming conventions
$event_id = intval($_POST['event_id']    ?? 0);
$title    = clean($_POST['title']        ?? $_POST['f_title']    ?? '');
$cat_id   = intval($_POST['category_id'] ?? $_POST['f_category'] ?? 0);
$status   = clean($_POST['status']       ?? $_POST['f_status']   ?? 'active');
$date     = clean($_POST['event_date']   ?? $_POST['f_date']     ?? '');
$time     = clean($_POST['event_time']   ?? $_POST['f_time']     ?? '00:00');
$venue    = clean($_POST['venue']        ?? $_POST['f_venue']    ?? '');
$seats    = intval($_POST['total_seats'] ?? $_POST['f_seats']    ?? 100);
$desc     = clean($_POST['description']  ?? $_POST['f_desc']     ?? '');

if (!$title || !$cat_id || !$date || !$venue) {
    setFlash('error', 'Please fill all required fields — title, category, date, venue zaroori hain');
    header('Location: /event-management-system/admin/events.php'); exit;
}

// Image upload
$image = null;
if (!empty($_FILES['event_image']['name']) && $_FILES['event_image']['error'] === 0) {
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/event-management-system/assets/uploads/events/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $result = uploadImage($_FILES['event_image'], $upload_dir);
    if (isset($result['error'])) {
        setFlash('error', $result['error']);
        header('Location: /event-management-system/admin/events.php'); exit;
    }
    $image = 'assets/uploads/events/' . basename($result['path']);
}

if ($event_id) {
    if ($image) {
        $pdo->prepare("UPDATE events SET title=:t,category_id=:c,status=:s,event_date=:d,event_time=:ti,venue=:v,total_seats=:se,description=:de,image=:im WHERE id=:id")
            ->execute([':t'=>$title,':c'=>$cat_id,':s'=>$status,':d'=>$date,':ti'=>$time,':v'=>$venue,':se'=>$seats,':de'=>$desc,':im'=>$image,':id'=>$event_id]);
    } else {
        $pdo->prepare("UPDATE events SET title=:t,category_id=:c,status=:s,event_date=:d,event_time=:ti,venue=:v,total_seats=:se,description=:de WHERE id=:id")
            ->execute([':t'=>$title,':c'=>$cat_id,':s'=>$status,':d'=>$date,':ti'=>$time,':v'=>$venue,':se'=>$seats,':de'=>$desc,':id'=>$event_id]);
    }
    setFlash('success', 'Event updated successfully!');
} else {
    $pdo->prepare("INSERT INTO events (title,category_id,status,event_date,event_time,venue,total_seats,description,image,created_by,booked_seats) VALUES (:t,:c,:s,:d,:ti,:v,:se,:de,:im,:by,0)")
        ->execute([':t'=>$title,':c'=>$cat_id,':s'=>$status,':d'=>$date,':ti'=>$time,':v'=>$venue,':se'=>$seats,':de'=>$desc,':im'=>$image,':by'=>$user['id']]);
    setFlash('success', 'New event added successfully!');
}

header('Location: /event-management-system/admin/events.php'); exit;
?>
