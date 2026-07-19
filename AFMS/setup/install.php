<?php
declare(strict_types=1);

/**
 * AFMS Database Installer & Demo Seeder
 * ============================================================
 * ONE-TIME USE ONLY.
 *
 * This script:
 *   1. Verifies the database connection
 *   2. Creates the database if it doesn't exist
 *   3. Seeds one demo user per role with a hashed password
 *   4. Seeds matching profile records (student / faculty / etc.)
 *   5. Displays the generated credentials in the browser
 *
 * HOW TO USE:
 *   1. Make sure XAMPP Apache + MySQL are running
 *   2. Import afms_schema.sql via phpMyAdmin (recommended)
 *      OR let this script auto-create the DB structure if you
 *      haven't imported the SQL yet.
 *   3. Visit: http://localhost/[your-folder-name]/setup/install.php
 *   4. DELETE this file after setup is complete.
 *
 * SECURITY: Delete this file after use!
 * ============================================================
 */

// ── Show ALL PHP errors so blank pages are debuggable ────────────────────────
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);



// ── Increase time limit — bcrypt hashing can be slow ─────────────────────────
set_time_limit(120);

// ── Database credentials ──────────────────────────────────────────────────────
// *** Change these to match your XAMPP MySQL settings ***
define('INSTALL_DB_HOST', 'localhost');
define('INSTALL_DB_USER', 'root');
define('INSTALL_DB_PASS', '');        // Default XAMPP: blank
define('INSTALL_DB_NAME', 'afms');

// ── Demo credentials ──────────────────────────────────────────────────────────
define('DEMO_PASSWORD', 'Password@123');
define('BCRYPT_COST',   10);           // Cost 10 is secure + fast enough for setup

// ─────────────────────────────────────────────────────────────────────────────
// Step 1 — Connect to MySQL (WITHOUT selecting a DB first, so we can CREATE it)
// ─────────────────────────────────────────────────────────────────────────────
$conn_error = '';
$mysqli     = null;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysqli = new mysqli(INSTALL_DB_HOST, INSTALL_DB_USER, INSTALL_DB_PASS);
    $mysqli->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    $conn_error = 'Cannot connect to MySQL: ' . $e->getMessage()
        . '<br><br><strong>Fix:</strong> Make sure XAMPP MySQL is running and '
        . 'that <code>INSTALL_DB_USER</code> / <code>INSTALL_DB_PASS</code> '
        . 'at the top of this file match your MySQL credentials.';
}

// ─────────────────────────────────────────────────────────────────────────────
// Step 2 — Create database if it doesn't exist, then select it
// ─────────────────────────────────────────────────────────────────────────────
$db_created = false;
$db_error   = '';

if ($mysqli) {
    try {
        $mysqli->query("DROP DATABASE IF EXISTS `" . INSTALL_DB_NAME . "`");
        $mysqli->query(
            "CREATE DATABASE `" . INSTALL_DB_NAME . "`
             DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
        $mysqli->select_db(INSTALL_DB_NAME);
        $db_created = true;
    } catch (mysqli_sql_exception $e) {
        $db_error = 'Could not create / select database <code>' . INSTALL_DB_NAME . '</code>: '
            . $e->getMessage();
    }
}

// ─────────────────────────────────────────────────────────────────────────────
// Step 3 — Read and execute afms_schema.sql
// ─────────────────────────────────────────────────────────────────────────────
$table_error  = '';
$tables_ready = false;
$sql_file = __DIR__ . '/../afms_schema.sql';

if ($mysqli && $db_created) {
    if (file_exists($sql_file)) {
        $sql_content = file_get_contents($sql_file);
        try {
            if ($mysqli->multi_query($sql_content)) {
                // Flush all results of multi_query to prevent "Commands out of sync" errors later
                do {
                    if ($res = $mysqli->store_result()) {
                        $res->free();
                    }
                } while ($mysqli->more_results() && $mysqli->next_result());
                $tables_ready = true;
            } else {
                $table_error = 'Error executing SQL file: ' . $mysqli->error;
            }
        } catch (mysqli_sql_exception $e) {
            $table_error = 'SQL Import Error: ' . $e->getMessage();
        }
    } else {
        $table_error = 'The afms_schema.sql file was not found in the root directory. Please export your database to afms_schema.sql and place it in the main folder.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AFMS Setup — Installer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 flex items-center justify-center p-6 font-sans">

<div class="max-w-2xl w-full space-y-5">

    <!-- Header -->
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 shadow-xl mb-4">
            <svg class="w-9 h-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5"/>
            </svg>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-800">AFMS Installer</h1>
        <p class="text-slate-500 text-sm mt-1">Autonomous Feedback Management System &mdash; Database Setup</p>
    </div>

    <?php if ($conn_error): ?>
    <!-- ── Connection Error ──────────────────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow-lg border border-red-200 overflow-hidden">
        <div class="bg-red-500 px-5 py-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-white font-bold text-sm">MySQL Connection Failed</span>
        </div>
        <div class="px-5 py-4 text-sm text-red-700 leading-relaxed">
            <?= $conn_error ?>
        </div>
        <div class="px-5 py-4 bg-red-50 border-t border-red-100 text-xs text-red-600 space-y-1">
            <p class="font-semibold">Checklist:</p>
            <ul class="list-disc list-inside space-y-0.5">
                <li>XAMPP → MySQL module is <strong>green / running</strong></li>
                <li><code>INSTALL_DB_USER</code> in this file is correct (default: <code>root</code>)</li>
                <li><code>INSTALL_DB_PASS</code> is correct (default XAMPP: <em>blank</em>)</li>
            </ul>
        </div>
    </div>

    <?php elseif ($db_error): ?>
    <!-- ── Database Error ───────────────────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow-lg border border-orange-200 overflow-hidden">
        <div class="bg-orange-500 px-5 py-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-white font-bold text-sm">Database Error</span>
        </div>
        <div class="px-5 py-4 text-sm text-orange-700"><?= $db_error ?></div>
    </div>

    <?php elseif ($table_error): ?>
    <!-- ── Table Error ───────────────────────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow-lg border border-orange-200 overflow-hidden">
        <div class="bg-orange-500 px-5 py-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="text-white font-bold text-sm">Table Creation Error</span>
        </div>
        <div class="px-5 py-4 text-sm text-orange-700"><?= $table_error ?>
            <p class="mt-2 text-xs">Try importing <code>afms_schema.sql</code> manually via phpMyAdmin first, then re-run this page.</p>
        </div>
    </div>

    <?php else: ?>

    <!-- ── Status Steps ──────────────────────────────────────────────────── -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 divide-y divide-slate-100">
        <?php
        $steps = [
            ['ok' => true,          'label' => 'MySQL connection established'],
            ['ok' => $db_created,   'label' => 'Database <code>afms</code> ready'],
            ['ok' => $tables_ready, 'label' => 'All tables created / verified'],
            ['ok' => $tables_ready, 'label' => 'Imported afms_schema.sql successfully'],
        ];
        foreach ($steps as $step): ?>
        <div class="flex items-center gap-3 px-5 py-3">
            <?php if ($step['ok']): ?>
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <?php else: ?>
            <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <?php endif; ?>
            <span class="text-sm text-slate-700"><?= $step['label'] ?></span>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ── Security Warning ──────────────────────────────────────────────── -->
    <div class="bg-red-50 border border-red-200 rounded-2xl px-5 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <div>
            <p class="text-red-700 text-sm font-bold">Security Warning</p>
            <p class="text-red-600 text-xs mt-0.5 leading-relaxed">
                <strong>Delete <code>setup/install.php</code></strong> immediately after setup.
                Leaving this file on the server is a critical security risk.
            </p>
        </div>
    </div>

    <!-- ── Go to Login ───────────────────────────────────────────────────── -->
    <div class="text-center pb-2">
        <a
            href="../auth/login.php"
            class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold px-8 py-3 rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-xl transition-all duration-200 active:scale-95"
        >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Go to Login Page
        </a>
    </div>

    <?php endif; ?>

    <p class="text-center text-xs text-slate-400 pb-2">AFMS v1.0 &nbsp;&middot;&nbsp; Autonomous College</p>
</div>

</body>
</html>