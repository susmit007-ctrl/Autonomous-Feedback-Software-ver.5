<?php
/**
 * Session Management & Security Helpers — AFMS
 * ============================================================
 * Centralizes all session-related logic:
 *   - Secure session startup
 *   - Session timeout enforcement (30-minute idle)
 *   - Role-based access protection
 *   - CSRF token generation & verification
 *   - Secure logout
 * ============================================================
 */

declare(strict_types=1);

define('SESSION_TIMEOUT', 1800);
define('LOGIN_URL', '/Autonomous/AFMS/auth/login.php');
define('BASE_URL', '/Autonomous/AFMS');

function start_secure_session(): void {
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => false, // set to true in production
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    session_name('AFMS_SESSION');
    session_start();
}

function is_logged_in(): bool {
    if (empty($_SESSION['user_id'])) {
        return false;
    }

    if (isset($_SESSION['last_activity'])) {
        $idle = time() - (int) $_SESSION['last_activity'];
        if ($idle > SESSION_TIMEOUT) {
            destroy_session();
            return false;
        }
    }

    $_SESSION['last_activity'] = time();
    return true;
}

function require_role(string $required_role): void {
    start_secure_session();

    if (!is_logged_in()) {
        header('Location: ' . LOGIN_URL);
        exit;
    }

    // Strict role check. $required_role might be 'Admin'
    if (($_SESSION['user_type'] ?? '') !== $required_role) {
        // Enforce RBAC: If a user tries to access /admin/dashboard.php but is a Student, redirect to login
        header('Location: ' . LOGIN_URL);
        exit;
    }
}

function get_dashboard_url(string $role): string {
    $map = [
        'Admin'   => BASE_URL . '/admin/dashboard.php',
        'Faculty' => BASE_URL . '/dashboard/faculty/',
        'Student' => BASE_URL . '/dashboard/student/',
        'Parent'  => BASE_URL . '/dashboard/parent/',
        'Alumni'  => BASE_URL . '/dashboard/alumni/',
    ];
    return $map[$role] ?? LOGIN_URL;
}

function destroy_session(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function get_csrf_token(): string {
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(string $submitted_token): bool {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $submitted_token);
}

function sanitize_input(string $value): string {
    return trim(htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}
?>
