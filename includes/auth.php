<?php
// ═══════════════════════════════════════════════════
// GDC Events Portal — includes/auth.php
// Signup, Login, Logout functions
// ═══════════════════════════════════════════════════

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// ════════════════════════════════════════════════════
// SIGNUP
// ════════════════════════════════════════════════════
function signupUser($pdo, $data) {

    // ── 1. Validate ──────────────────────────────
    $first_name      = clean($data['first_name']      ?? '');
    $last_name       = clean($data['last_name']       ?? '');
    $email           = clean($data['email']           ?? '');
    $password        = $data['password']               ?? '';
    $confirm_password = $data['confirm_password']      ?? '';

    if (!$first_name || !$last_name || !$email || !$password) {
        return ['error' => 'All fields are required'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['error' => 'Invalid email format'];
    }

    if (strlen($password) < 8) {
        return ['error' => 'Password must be at least 8 characters'];
    }

    if ($password !== $confirm_password) {
        return ['error' => 'Passwords do not match'];
    }

    // ── 2. Email already exist? ───────────────────
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        return ['error' => 'This email is already registered'];
    }

    // ── 3. Insert user ────────────────────────────
    $stmt = $pdo->prepare("
        INSERT INTO users (first_name, last_name, email, password, role, status)
        VALUES (:first_name, :last_name, :email, :password, 'user', 'active')
    ");
    $stmt->execute([
        ':first_name' => $first_name,
        ':last_name'  => $last_name,
        ':email'      => $email,
        ':password'   => hashPassword($password),
    ]);

    $userId = $pdo->lastInsertId();

    // ── 4. Welcome notification ───────────────────
    createNotification(
        $pdo, $userId, 'general',
        'GDC Events Portal mein khush aamdeed! 🎉',
        'Your account has been created. Explore and register for events!'
    );

    return ['success' => true, 'user_id' => $userId];
}

// ════════════════════════════════════════════════════
// LOGIN (user + admin dono yahan se)
// ════════════════════════════════════════════════════
function loginUser($pdo, $email, $password, $expected_role = null) {

    // ── 1. Validate ──────────────────────────────
    $email = clean($email);

    if (!$email || !$password) {
        return ['error' => 'Email aur password dono bharo'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['error' => 'Invalid email format'];
    }

    // ── 2. User dhundo ────────────────────────────
    $stmt = $pdo->prepare("
        SELECT id, first_name, last_name, email, password, role, status, avatar
        FROM users
        WHERE email = :email
    ");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        return ['error' => 'Invalid email or password'];
    }

    // ── 3. Password check ─────────────────────────
    if (!verifyPassword($password, $user['password'])) {
        return ['error' => 'Invalid email or password'];
    }

    // ── 4. Status check ───────────────────────────
    if ($user['status'] === 'banned') {
        return ['error' => 'Your account has been banned. Please contact support.'];
    }

    // ── 5. Role check (admin login ke liye) ───────
    if ($expected_role && $user['role'] !== $expected_role) {
        return ['error' => 'Access denied — insufficient permissions'];
    }

    // ── 6. Session set karo ───────────────────────
    setUserSession($user);

    return ['success' => true, 'role' => $user['role']];
}

// ════════════════════════════════════════════════════
// LOGOUT
// ════════════════════════════════════════════════════
function logoutUser() {
    session_destroy();
    redirect('../login.php');
}
?>
