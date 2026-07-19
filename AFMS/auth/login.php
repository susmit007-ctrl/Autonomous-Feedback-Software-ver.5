<?php
/**
 * Login Page — AFMS
 * ============================================================
 * Entry point for all user types.
 * Presents a four-tab login form (Student / Faculty / Admin / Others).
 * Authentication is handled by auth/authenticate.php via AJAX.
 * ============================================================
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

// ── Redirect already-authenticated users to their dashboard ──────────────────
if (is_logged_in() && !empty($_SESSION['role'])) {
    header('Location: ' . get_dashboard_url($_SESSION['role']));
    exit;
}

// ── Generate CSRF token for the form ─────────────────────────────────────────
$csrf_token = get_csrf_token();

// ── Map URL query params to user-visible messages ────────────────────────────
$url_error   = '';
$url_success = '';

$error_messages = [
    'session_expired' => 'Your session has expired. Please log in again.',
    'unauthorized'    => 'You do not have permission to access that page.',
];
$success_messages = [
    'logged_out' => 'You have been successfully logged out.',
];

if (!empty($_GET['error']) && isset($error_messages[$_GET['error']])) {
    $url_error = $error_messages[$_GET['error']];
}
if (!empty($_GET['msg']) && isset($success_messages[$_GET['msg']])) {
    $url_success = $success_messages[$_GET['msg']];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sign in to AFMS — Autonomous Feedback Management System for students, faculty, administrators, parents, and alumni.">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign In &mdash; AFMS | Autonomous Feedback Management System</title>
    <!-- Mark tab as valid for session to prevent immediate logout on redirect -->
    <script>sessionStorage.setItem('afms_tab_session', 'true');</script>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom Animations & Styles -->
    <link rel="stylesheet" href="../assets/css/custom.css">

    <!-- Tailwind custom config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        primary: {
                            50:  '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe',
                            300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6',
                            600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    },
                    boxShadow: {
                        'card': '0 20px 60px -10px rgba(30, 64, 175, 0.12), 0 4px 20px -4px rgba(0,0,0,0.08)',
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 flex items-center justify-center p-4 font-sans">

    <!-- ── Decorative floating blobs ──────────────────────────────────────── -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none select-none" aria-hidden="true">
        <div class="blob absolute -top-48 -right-48 w-[500px] h-[500px] rounded-full bg-blue-200 opacity-25 blur-3xl"></div>
        <div class="blob absolute -bottom-48 -left-48 w-[500px] h-[500px] rounded-full bg-indigo-200 opacity-25 blur-3xl"></div>
        <div class="blob absolute top-1/2 left-1/3 w-72 h-72 rounded-full bg-sky-200 opacity-20 blur-2xl"></div>
    </div>

    <!-- ── Login Card Wrapper ──────────────────────────────────────────────── -->
    <div class="relative w-full max-w-md z-10 login-card-wrapper" role="main">

        <!-- College Branding -->
        <div class="text-center mb-7">
            <div
                id="college-logo"
                class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-900 shadow-xl mb-4 cursor-default"
                aria-label="College Logo"
            >
                <!-- Academic cap icon (Heroicons) -->
                <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight leading-tight">
                Autonomous College
            </h1>
            <p class="text-sm text-slate-500 mt-1 font-medium tracking-wide uppercase">
                Feedback Management System
            </p>
        </div>

        <!-- ── Main Login Card ──────────────────────────────────────────────── -->
        <div class="login-card-inner bg-white rounded-3xl shadow-card overflow-hidden border border-slate-100/80">

            <!-- URL Error (session expired / unauthorized) -->
            <?php if ($url_error): ?>
            <div class="mx-6 mt-6 alert-animate flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm" role="alert">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <?= htmlspecialchars($url_error, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php endif; ?>

            <!-- URL Success (logout confirmation) -->
            <?php if ($url_success): ?>
            <div class="mx-6 mt-6 alert-animate flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm" role="alert">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <?= htmlspecialchars($url_success, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php endif; ?>

            <!-- ── Tab Navigation ──────────────────────────────────────────── -->
            <div class="px-6 pt-6">
                <div class="flex bg-slate-100 rounded-2xl p-1 gap-0.5" role="tablist" aria-label="Select login type">
                    <?php
                    $tabs = [
                        ['id' => 'student', 'label' => 'Student',
                         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
                        ['id' => 'faculty', 'label' => 'Faculty',
                         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'],
                        ['id' => 'admin',   'label' => 'Admin',
                         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>'],
                        ['id' => 'others',  'label' => 'Others',
                         'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'],
                    ];
                    foreach ($tabs as $tab): ?>
                    <button
                        id="tab-<?= $tab['id'] ?>"
                        role="tab"
                        aria-selected="false"
                        aria-controls="panel-<?= $tab['id'] ?>"
                        data-tab="<?= $tab['id'] ?>"
                        onclick="switchTab('<?= $tab['id'] ?>')"
                        type="button"
                        class="tab-btn flex-1 flex flex-col items-center gap-1 py-2.5 px-1 rounded-xl text-xs font-medium transition-all duration-200 text-slate-500 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><?= $tab['icon'] ?></svg>
                        <?= $tab['label'] ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ── Auth Error Banner (populated by JS) ─────────────────────── -->
            <div
                id="auth-error"
                class="hidden mx-6 mt-4 items-start gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm"
                role="alert"
                aria-live="assertive"
                aria-atomic="true"
            >
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span id="auth-error-text"></span>
            </div>

            <!-- ── Login Form ───────────────────────────────────────────────── -->
            <form id="login-form" class="px-6 pt-5 pb-6" novalidate autocomplete="on" aria-label="Login form">

                <!-- Security: CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                <!-- Tracks the active tab for the backend -->
                <input type="hidden" name="tab" id="active-tab" value="student">

                <!-- ════════════════════════════════════════════
                     PANEL: Student
                ════════════════════════════════════════════════ -->
                <div id="panel-student" class="tab-panel space-y-4" role="tabpanel" aria-labelledby="tab-student">
                    <div>
                        <label for="student_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Student ID</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="student_id"
                                name="student_id"
                                placeholder="e.g. STU2024001"
                                autocomplete="username"
                                spellcheck="false"
                                class="form-input w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                        </div>
                        <p class="field-error hidden text-xs text-red-500 mt-1.5 flex items-center gap-1" id="err-student_id" role="alert"></p>
                    </div>
                </div><!-- /panel-student -->

                <!-- ════════════════════════════════════════════
                     PANEL: Faculty
                ════════════════════════════════════════════════ -->
                <div id="panel-faculty" class="tab-panel hidden space-y-4" role="tabpanel" aria-labelledby="tab-faculty">
                    <!-- Faculty ID -->
                    <div>
                        <label for="faculty_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Faculty ID</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                </svg>
                            </span>
                            <input type="text" id="faculty_id" name="faculty_id" placeholder="e.g. FAC2024001" autocomplete="username" spellcheck="false"
                                class="form-input w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <p class="field-error hidden text-xs text-red-500 mt-1.5" id="err-faculty_id" role="alert"></p>
                    </div>
                    <!-- Email -->
                    <div>
                        <label for="faculty_email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input type="email" id="faculty_email" name="faculty_email" placeholder="faculty@college.edu" autocomplete="email"
                                class="form-input w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <p class="field-error hidden text-xs text-red-500 mt-1.5" id="err-faculty_email" role="alert"></p>
                    </div>
                </div><!-- /panel-faculty -->

                <!-- ════════════════════════════════════════════
                     PANEL: Admin
                ════════════════════════════════════════════════ -->
                <div id="panel-admin" class="tab-panel hidden space-y-4" role="tabpanel" aria-labelledby="tab-admin">
                    <!-- Admin ID -->
                    <div>
                        <label for="admin_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Admin ID</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </span>
                            <input type="text" id="admin_id" name="admin_id" placeholder="e.g. ADM001" autocomplete="username" spellcheck="false"
                                class="form-input w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <p class="field-error hidden text-xs text-red-500 mt-1.5" id="err-admin_id" role="alert"></p>
                    </div>
                    <!-- Email -->
                    <div>
                        <label for="admin_email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input type="email" id="admin_email" name="admin_email" placeholder="admin@college.edu" autocomplete="email"
                                class="form-input w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <p class="field-error hidden text-xs text-red-500 mt-1.5" id="err-admin_email" role="alert"></p>
                    </div>
                </div><!-- /panel-admin -->

                <!-- ════════════════════════════════════════════
                     PANEL: Others (Parent / Alumni)
                ════════════════════════════════════════════════ -->
                <div id="panel-others" class="tab-panel hidden space-y-4" role="tabpanel" aria-labelledby="tab-others">
                    <!-- User Type dropdown -->
                    <div>
                        <label for="user_type" class="block text-sm font-semibold text-slate-700 mb-1.5">User Type</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </span>
                            <select id="user_type" name="user_type"
                                class="form-input w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent cursor-pointer">
                                <option value="">&#8212; Select User Type &#8212;</option>
                                <option value="parent">Parent / Guardian</option>
                                <option value="alumni">Alumni</option>
                            </select>
                        </div>
                        <p class="field-error hidden text-xs text-red-500 mt-1.5" id="err-user_type" role="alert"></p>
                    </div>
                    <!-- Email -->
                    <div>
                        <label for="others_email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input type="email" id="others_email" name="others_email" placeholder="your@email.com" autocomplete="email"
                                class="form-input w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <p class="field-error hidden text-xs text-red-500 mt-1.5" id="err-others_email" role="alert"></p>
                    </div>
                </div><!-- /panel-others -->

                <!-- ════════════════════════════════════════════
                     SHARED: Password (all tabs)
                ════════════════════════════════════════════════ -->
                <div class="mt-4">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none" aria-hidden="true">
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Min. 8 characters"
                            autocomplete="current-password"
                            class="form-input w-full pl-10 pr-12 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >
                        <!-- Show / Hide toggle -->
                        <button
                            type="button"
                            id="toggle-password"
                            onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors focus:outline-none"
                            aria-label="Toggle password visibility"
                            title="Show / hide password"
                        >
                            <!-- Eye (visible = show password) -->
                            <svg id="eye-icon" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <!-- Eye-slash (visible = password hidden) -->
                            <svg id="eye-slash-icon" class="w-4.5 h-4.5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                    <p class="field-error hidden text-xs text-red-500 mt-1.5" id="err-password" role="alert"></p>
                </div>

                <!-- ── Remember Me + Forgot Password ──────────────────────── -->
                <div class="flex items-center justify-between mt-4">
                    <label class="flex items-center gap-2 cursor-pointer select-none group">
                        <input
                            type="checkbox"
                            id="remember_me"
                            name="remember_me"
                            value="1"
                            class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 transition-colors"
                        >
                        <span class="text-sm text-slate-600 group-hover:text-slate-800 transition-colors">Remember me</span>
                    </label>
                    <a
                        href="#"
                        id="forgot-password-link"
                        class="text-sm text-blue-600 hover:text-blue-800 font-semibold hover:underline underline-offset-2 transition-colors focus:outline-none focus:underline"
                    >
                        Forgot password?
                    </a>
                </div>

                <!-- ── Submit Button ──────────────────────────────────────── -->
                <button
                    type="submit"
                    id="login-btn"
                    class="mt-5 w-full flex items-center justify-center gap-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 active:from-blue-800 active:to-blue-900 text-white font-bold py-3 px-4 rounded-xl transition-all duration-200 shadow-lg shadow-blue-500/25 hover:shadow-xl hover:shadow-blue-500/35 active:scale-[0.98] disabled:opacity-60 disabled:cursor-not-allowed disabled:active:scale-100 focus:outline-none focus:ring-4 focus:ring-blue-300"
                >
                    <!-- Spinner -->
                    <svg id="login-spinner" class="hidden w-4 h-4 spinner" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span id="login-btn-text">Sign In</span>
                </button>

                <!-- Help text -->
                <p class="text-center text-xs text-slate-400 mt-5 leading-relaxed">
                    Having trouble signing in?&nbsp;
                    <a href="mailto:admin@college.edu" class="text-blue-600 hover:underline font-medium">Contact administrator</a>
                </p>

            </form><!-- /login-form -->
        </div><!-- /login-card-inner -->

        <!-- Copyright -->
        <p class="text-center text-xs text-slate-400 mt-5">
            &copy; <?= date('Y') ?> Autonomous College &nbsp;&middot;&nbsp; AFMS v1.0
            &nbsp;&middot;&nbsp;
            <a href="#" class="hover:text-slate-600 transition-colors">Privacy Policy</a>
        </p>

    </div><!-- /login-card-wrapper -->

    <!-- Login JS -->
    <script src="../assets/js/login.js"></script>

</body>
</html>
