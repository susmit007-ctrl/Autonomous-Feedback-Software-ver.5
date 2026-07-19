<?php
/**
 * Database Configuration & Connection — AFMS
 * ============================================================
 * Provides a single MySQLi connection instance via get_db().
 * Import this file wherever a database connection is needed.
 * NEVER create raw mysqli connections in other files.
 * ============================================================
 *
 * HOW TO CONFIGURE:
 *   1. Set DB_USER and DB_PASS to match your MySQL credentials.
 *   2. If using a non-default port, add DB_PORT below.
 */

declare(strict_types=1);

// ─── Database Credentials ────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // ← Change for production
define('DB_PASS', '');             // ← Change for production
define('DB_NAME', 'afms');
define('DB_CHARSET', 'utf8mb4');

// ─── Enable strict MySQLi error reporting ────────────────────────────────────
// Throws mysqli_sql_exception on any query/connection error instead of silent failure.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * Returns a singleton MySQLi database connection.
 *
 * Using a static variable ensures only one connection is created
 * per request lifecycle — no duplicate connections across includes.
 *
 * @return mysqli  Active database connection
 * @throws RuntimeException  If the connection cannot be established
 */
function get_db(): mysqli
{
    static $connection = null;

    if ($connection === null) {
        try {
            $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $connection->set_charset(DB_CHARSET);
        } catch (mysqli_sql_exception $e) {
            // Log error securely — never expose raw messages to the browser
            error_log('[AFMS] Database connection failed: ' . $e->getMessage());
            http_response_code(503);
            die('<h1>Service Unavailable</h1><p>Could not connect to the database. Please contact the administrator.</p>');
        }
    }

    return $connection;
}
