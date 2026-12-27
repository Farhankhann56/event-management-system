<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — includes/admin_common.php
// Shared logic for ALL admin pages
// ═══════════════════════════════════════════════════
require_once __DIR__ . '/middleware.php';
require_once __DIR__ . '/db.php';

requireAdmin('/event-management-system/admin/login.php');

$user     = currentUser();
$initials = strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1));

// Sidebar badges
$pending_regs = (int)$pdo->query("SELECT COUNT(*) FROM registrations WHERE status='pending'")->fetchColumn();
$notif_count  = (int)$pdo->query("SELECT COUNT(*) FROM notifications WHERE is_read=0")->fetchColumn();

// Flash messages
$flash   = getFlash();
$success = ($flash && $flash['type'] === 'success') ? $flash['message'] : '';
$error   = ($flash && $flash['type'] === 'error')   ? $flash['message'] : '';
?>
