<?php
/**
 * Student Dashboard — AFMS
 */
declare(strict_types=1);

$page_title = 'Dashboard';
require_once __DIR__ . '/header.php';

$db = get_db();
$user_id = (int) $_SESSION['user_id'];

// Get pending feedback count
$pendingCount = 0;
try {
    $now_date = date('Y-m-d');
    $now_time = date('H:i:s');
    $stmt = $db->prepare("
        SELECT COUNT(DISTINCT fs.session_id) 
        FROM feedback_sessions fs
        JOIN session_target_roles str ON fs.session_id = str.session_id
        WHERE fs.status = 'Active' 
          AND str.target_role IN ('Student', 'All')
          AND fs.session_id NOT IN (
              SELECT session_id FROM submission_tokens WHERE user_id = ?
          )
    ");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $pendingCount = (int) $stmt->get_result()->fetch_row()[0];
    $stmt->close();
} catch (Throwable) {}

// Get completed feedback count
$completedCount = 0;
try {
    $stmt = $db->prepare("SELECT COUNT(*) FROM submission_tokens WHERE user_id = ?");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $completedCount = (int) $stmt->get_result()->fetch_row()[0];
    $stmt->close();
} catch (Throwable) {}

// Get active announcements count
$announceCount = 0;
try {
    $now_date = date('Y-m-d');
    $stmt = $db->prepare("
        SELECT COUNT(DISTINCT a.announcement_id) 
        FROM announcements a
        JOIN announcement_audience aa ON a.announcement_id = aa.announcement_id
        WHERE a.status = 'Published' 
          AND (a.start_date IS NULL OR a.start_date <= ?)
          AND (a.end_date IS NULL OR a.end_date >= ?)
          AND aa.target_role IN ('Student', 'All')
    ");
    $stmt->bind_param('ss', $now_date, $now_date);
    $stmt->execute();
    $announceCount = (int) $stmt->get_result()->fetch_row()[0];
    $stmt->close();
} catch (Throwable) {}

?>

<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-3xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
        <!-- Decorative shapes -->
        <div class="absolute top-0 right-0 -mt-8 -mr-8 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
        <div class="absolute bottom-0 right-20 -mb-8 w-32 h-32 bg-cyan-300 opacity-20 rounded-full blur-xl"></div>
        
        <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center flex-shrink-0 border border-white/30 shadow-inner">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <p class="text-cyan-100 text-sm font-semibold uppercase tracking-wider mb-1">Student Dashboard</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-2">Welcome back, <?= $_student_name ?>!</h2>
                <p class="text-cyan-50 font-medium">Ready to share your feedback? You have <?= $pendingCount ?> pending forms.</p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <!-- Pending -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-500 flex-shrink-0">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-500 dark:text-slate-400">Pending Feedback</p>
                <p class="text-3xl font-extrabold text-gray-900 dark:text-white"><?= $pendingCount ?></p>
            </div>
        </div>
        <!-- Completed -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-500 flex-shrink-0">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-500 dark:text-slate-400">Forms Submitted</p>
                <p class="text-3xl font-extrabold text-gray-900 dark:text-white"><?= $completedCount ?></p>
            </div>
        </div>
        <!-- Announcements -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm flex items-center gap-4 hover:-translate-y-1 transition-transform duration-300">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-500 flex-shrink-0">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-500 dark:text-slate-400">Announcements</p>
                <p class="text-3xl font-extrabold text-gray-900 dark:text-white"><?= $announceCount ?></p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="feedback.php" class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl p-5 hover:border-brand-500 hover:shadow-md transition-all group block">
            <div class="w-10 h-10 rounded-full bg-brand-50 dark:bg-brand-900/40 text-brand-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <h3 class="font-bold text-gray-900 dark:text-white mb-1 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">Submit Feedback</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400">Fill pending questionnaires</p>
        </a>
        <a href="feedback_history.php" class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl p-5 hover:border-brand-500 hover:shadow-md transition-all group block">
            <div class="w-10 h-10 rounded-full bg-emerald-50 dark:bg-emerald-900/40 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <h3 class="font-bold text-gray-900 dark:text-white mb-1 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Submission History</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400">View your past submissions</p>
        </a>
        <a href="announcements.php" class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl p-5 hover:border-brand-500 hover:shadow-md transition-all group block">
            <div class="w-10 h-10 rounded-full bg-purple-50 dark:bg-purple-900/40 text-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
            <h3 class="font-bold text-gray-900 dark:text-white mb-1 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">Announcements</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400">Check latest college news</p>
        </a>
        <a href="<?= BASE_URL ?>/shared/under_construction.php?feature=My%20Profile" class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-2xl p-5 hover:border-brand-500 hover:shadow-md transition-all group block">
            <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h3 class="font-bold text-gray-900 dark:text-white mb-1 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">My Profile</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400">View personal details</p>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
