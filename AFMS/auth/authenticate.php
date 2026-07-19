<?php
/**
 * AFMS Authentication Handler
 * =====================================================================
 * Validates login credentials and enforces Role-Based Access Control.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

function json_response(bool $success, string $message = '', ?string $redirect = null): never {
    header('Content-Type: application/json; charset=utf-8');
    $payload = ['success' => $success];
    if (!$success) {
        $payload['message'] = $message;
    }
    if ($success && $redirect !== null) {
        $payload['redirect'] = $redirect;
    }
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// CSRF validation is bypassed for the login endpoint to prevent UX issues with expired tokens and back-button usage.

$tab = sanitize_input($_POST['tab'] ?? '');
$password = $_POST['password'] ?? ''; // Raw password

$login_id = '';
$email = '';
$user_type = '';

if ($tab === 'admin') {
    $login_id = sanitize_input($_POST['admin_id'] ?? '');
    $email = sanitize_input($_POST['admin_email'] ?? '');
    $user_type = 'Admin';
} elseif ($tab === 'faculty') {
    $login_id = sanitize_input($_POST['faculty_id'] ?? '');
    $email = sanitize_input($_POST['faculty_email'] ?? '');
    $user_type = 'Faculty';
} elseif ($tab === 'student') {
    $login_id = sanitize_input($_POST['student_id'] ?? '');
    $user_type = 'Student';
} elseif ($tab === 'others') {
    $user_type = sanitize_input($_POST['user_type'] ?? '');
    $email = sanitize_input($_POST['others_email'] ?? '');
} else {
    json_response(false, 'Invalid login type selected.');
}

// Admin-specific requirement: Must provide ALL THREE credentials
if ($user_type === 'Admin') {
    if (empty($login_id) || empty($email) || empty($password)) {
        json_response(false, 'Invalid Administrator Credentials');
    }
} else {
    if (empty($password)) {
        json_response(false, 'Password is required.');
    }
}

$db = get_db();

// Prepared statement to fetch user
$stmt = null;
if ($user_type === 'Admin' || $user_type === 'Faculty') {
    $stmt = $db->prepare("SELECT user_id, login_id, full_name, email, password_hash, user_type, status FROM users WHERE login_id = ? AND email = ? AND user_type = ? LIMIT 1");
    $stmt->bind_param('sss', $login_id, $email, $user_type);
} elseif ($user_type === 'Student') {
    $stmt = $db->prepare("SELECT user_id, login_id, full_name, email, password_hash, user_type, status FROM users WHERE login_id = ? AND user_type = ? LIMIT 1");
    $stmt->bind_param('ss', $login_id, $user_type);
} elseif ($user_type === 'Parent' || $user_type === 'Alumni') {
    $stmt = $db->prepare("SELECT user_id, login_id, full_name, email, password_hash, user_type, status FROM users WHERE email = ? AND user_type = ? LIMIT 1");
    $stmt->bind_param('ss', $email, $user_type);
} else {
    json_response(false, 'Invalid user type.');
}

$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    if ($user_type === 'Admin') {
        json_response(false, 'Invalid Administrator Credentials');
    }
    json_response(false, 'Invalid credentials provided.');
}

if ($user['status'] !== 'Active') {
    json_response(false, 'Your account is ' . strtolower($user['status']) . '. Please contact support.');
}

if (!password_verify($password, $user['password_hash'])) {
    if ($user_type === 'Admin') {
        json_response(false, 'Invalid Administrator Credentials');
    }
    json_response(false, 'Incorrect password.');
}

// Authentication successful - setup session
session_regenerate_id(true);
unset($_SESSION['csrf_token']); // Rotate CSRF token

$_SESSION['user_id'] = (int) $user['user_id'];
$_SESSION['user_type'] = $user['user_type'];
$_SESSION['role'] = $user['user_type'];
$_SESSION['login_id'] = $user['login_id'];
$_SESSION['name'] = $user['full_name'];
$_SESSION['email'] = $user['email'];
$_SESSION['last_activity'] = time();

json_response(true, '', get_dashboard_url($user['user_type']));
?>
