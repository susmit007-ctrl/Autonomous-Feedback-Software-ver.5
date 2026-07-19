<?php
/**
 * Session Guard Middleware — AFMS
 */
declare(strict_types=1);

function start_secure_session(): void {
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    session_name('AFMS_SESSION');
    session_start();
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

// Automatically start secure session
start_secure_session();

// Check timeout if logged in
if (!empty($_SESSION['user_id'])) {
    if (isset($_SESSION['last_activity'])) {
        $idle = time() - (int) $_SESSION['last_activity'];
        if ($idle > SESSION_TIMEOUT) {
            destroy_session();
            // We do not redirect here, auth.php will handle the redirect.
        } else {
            $_SESSION['last_activity'] = time();
        }
    } else {
        $_SESSION['last_activity'] = time();
    }
}
