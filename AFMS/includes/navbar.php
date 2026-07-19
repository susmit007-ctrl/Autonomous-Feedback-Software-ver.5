<?php
/**
 * Shared Navigation Bar — AFMS
 * ============================================================
 * Include this file inside any protected page AFTER calling
 * require_role() so session variables are guaranteed to exist.
 *
 * Expects (from $_SESSION):
 *   name     — Full display name
 *   role     — One of: admin | faculty | student | parent | alumni
 *   login_id — e.g. ADM001 / STU2024001
 * ============================================================
 */

// Safely escape session values for HTML output
$_nav_name     = htmlspecialchars($_SESSION['name']     ?? 'User', ENT_QUOTES, 'UTF-8');
$_nav_role     = htmlspecialchars($_SESSION['role']     ?? '',      ENT_QUOTES, 'UTF-8');
$_nav_login_id = htmlspecialchars($_SESSION['login_id'] ?? '',      ENT_QUOTES, 'UTF-8');
$_nav_email    = htmlspecialchars($_SESSION['email']    ?? '',      ENT_QUOTES, 'UTF-8');

// Role badge colours
$_role_badge = [
    'admin'   => 'bg-purple-100 text-purple-700 ring-purple-200',
    'faculty' => 'bg-indigo-100 text-indigo-700 ring-indigo-200',
    'student' => 'bg-blue-100   text-blue-700   ring-blue-200',
    'parent'  => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
    'alumni'  => 'bg-amber-100  text-amber-700  ring-amber-200',
][$_SESSION['role'] ?? ''] ?? 'bg-slate-100 text-slate-700 ring-slate-200';

// Role avatar background gradient
$_role_grad = [
    'admin'   => 'from-purple-500 to-indigo-600',
    'faculty' => 'from-indigo-500 to-blue-600',
    'student' => 'from-blue-500   to-cyan-600',
    'parent'  => 'from-emerald-500 to-teal-600',
    'alumni'  => 'from-amber-500  to-orange-600',
][$_SESSION['role'] ?? ''] ?? 'from-slate-400 to-slate-600';
?>
<nav class="bg-white/90 backdrop-blur-sm border-b border-slate-200 shadow-sm sticky top-0 z-50" role="navigation" aria-label="Main navigation">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">

            <!-- ── Brand ──────────────────────────────────── -->
            <a href="<?= BASE_URL ?>/index.php" class="flex items-center gap-3 flex-shrink-0 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-blue-800 flex items-center justify-center shadow transition-transform group-hover:scale-105">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm font-bold text-slate-800">Autonomous College</span>
                    <span class="block text-xs text-slate-400 font-medium">Feedback Management System</span>
                </div>
            </a>

            <!-- ── Right: User + Logout ────────────────────── -->
            <div class="flex items-center gap-3">

                <!-- Role Badge -->
                <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wide ring-1 <?= $_role_badge ?>" aria-label="User role: <?= $_nav_role ?>">
                    <?= ucfirst($_nav_role) ?>
                </span>

                <!-- User Avatar + Name -->
                <div class="flex items-center gap-2">
                    <!-- Avatar initials -->
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br <?= $_role_grad ?> flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-sm" aria-hidden="true">
                        <?= mb_strtoupper(mb_substr($_SESSION['name'] ?? 'U', 0, 1)) ?>
                    </div>
                    <!-- Name + ID (hidden on mobile) -->
                    <div class="hidden md:block text-right leading-tight">
                        <p class="text-sm font-semibold text-slate-800"><?= $_nav_name ?></p>
                        <p class="text-xs text-slate-400"><?= $_nav_login_id ?></p>
                    </div>
                </div>

                <!-- Logout Button -->
                <a
                    href="<?= BASE_URL ?>/auth/logout.php"
                    id="logout-btn"
                    class="inline-flex items-center gap-1.5 bg-red-50 hover:bg-red-100 active:bg-red-200 text-red-600 hover:text-red-700 text-sm font-medium px-3 py-1.5 rounded-lg transition-colors"
                    title="Sign Out (<?= $_nav_name ?>)"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden sm:inline">Logout</span>
                </a>
            </div>

        </div>
    </div>
</nav>
