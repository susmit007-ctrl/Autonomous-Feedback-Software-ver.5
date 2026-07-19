<?php
/**
 * Global Application Configuration — AFMS
 */
declare(strict_types=1);

define('APP_NAME', 'Autonomous Feedback Management System');
define('APP_VERSION', '2.0.0');
$docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
$appDir = str_replace('\\', '/', dirname(__DIR__));
$basePath = stripos($appDir, $docRoot) === 0 ? substr($appDir, strlen($docRoot)) : '/Autonomous/AFMS';
define('BASE_URL', $basePath);
define('DEFAULT_TIMEZONE', 'Asia/Kolkata');
define('SESSION_TIMEOUT', 1800); // 30 minutes
define('STORAGE_PATH', __DIR__ . '/../storage');
define('LOG_PATH', STORAGE_PATH . '/logs');
define('LOGIN_URL', BASE_URL . '/auth/login.php');

// Development Mode
define('APP_ENV', 'production'); // Set to 'development' to show errors
