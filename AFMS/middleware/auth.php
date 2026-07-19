<?php
/**
 * Authentication Middleware — AFMS
 */
declare(strict_types=1);

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: ' . LOGIN_URL . '?error=session_expired');
        exit;
    }
}
