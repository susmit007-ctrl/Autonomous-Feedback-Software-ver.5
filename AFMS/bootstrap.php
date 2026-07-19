<?php
/**
 * Application Bootstrap — AFMS
 * ============================================================
 * Centralized initialization file.
 * Automatically loads configuration, starts session, sets up
 * security headers, and provides middleware.
 * ============================================================
 */
declare(strict_types=1);

// 1. Load Configurations
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/db.php';

// 2. Load Helpers
require_once __DIR__ . '/helpers/functions.php';

// 3. Load Middleware
require_once __DIR__ . '/middleware/security_headers.php';
require_once __DIR__ . '/middleware/session_guard.php';
require_once __DIR__ . '/middleware/csrf.php';
require_once __DIR__ . '/middleware/auth.php';
require_once __DIR__ . '/middleware/role_guard.php';

// If in development mode, enable errors
if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(0);
}
