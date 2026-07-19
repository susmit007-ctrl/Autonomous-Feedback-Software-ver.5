<?php
/**
 * AFMS Logout Handler
 * =====================================================================
 * Securely destroys the session and redirects to login.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
destroy_session();

header('Location: login.php?msg=logged_out');
exit;
?>
