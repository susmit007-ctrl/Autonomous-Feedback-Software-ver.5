<?php
/**
 * Student Profile — AFMS
 */
declare(strict_types=1);

$page_title = 'My Profile';
require_once __DIR__ . '/header.php';

$db = get_db();
$user_id = (int) $_SESSION['user_id'];

// Fetch user data
$user = null;
$stmt = $db->prepare("SELECT login_id, name, email, role, is_active, created_at FROM users WHERE user_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $row = $result->fetch_assoc()) {
    $user = $row;
}
$stmt->close();

if (!$user) {
    echo "<div class='text-red-500'>Profile not found.</div>";
    require_once __DIR__ . '/footer.php';
    exit;
}
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">My Profile</h2>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Your registered details and academic information.</p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden">
        
        <div class="h-32 bg-gradient-to-r from-blue-500 to-cyan-500"></div>
        
        <div class="px-6 sm:px-10 pb-10 relative">
            <!-- Avatar -->
            <div class="-mt-16 mb-6">
                <div class="w-32 h-32 rounded-2xl bg-white dark:bg-slate-800 p-1.5 shadow-lg border border-gray-100 dark:border-slate-700">
                    <div class="w-full h-full rounded-xl bg-gradient-to-br from-blue-100 to-cyan-100 dark:from-blue-900/40 dark:to-cyan-900/40 flex items-center justify-center text-4xl font-bold text-blue-600 dark:text-blue-400">
                        <?= $_initial ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Personal Info -->
                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-700 pb-2">Personal Information</h3>
                    
                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-1">Full Name</p>
                        <p class="text-base font-medium text-gray-900 dark:text-white"><?= h($user['name']) ?></p>
                    </div>
                    
                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-1">Email Address</p>
                        <p class="text-base font-medium text-gray-900 dark:text-white"><?= h($user['email']) ?></p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-1">Account Status</p>
                        <?php if ($user['is_active']): ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Active</span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Inactive</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Academic Info -->
                <div class="space-y-4">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-700 pb-2">Academic Information</h3>
                    
                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-1">Student Roll / ID</p>
                        <p class="text-base font-medium text-gray-900 dark:text-white font-mono"><?= h($user['login_id']) ?></p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-1">Current Academic Year</p>
                        <p class="text-base font-medium text-gray-900 dark:text-white"><?= h(get_setting('academic_year', 'N/A')) ?></p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-1">Current Semester</p>
                        <p class="text-base font-medium text-gray-900 dark:text-white"><?= h(get_setting('current_semester', 'N/A')) ?></p>
                    </div>
                </div>
            </div>
            
            <div class="mt-10 pt-6 border-t border-gray-100 dark:border-slate-700">
                <p class="text-xs text-gray-500 dark:text-slate-400 text-center">
                    Registered on <?= date('d M Y, h:i A', strtotime($user['created_at'])) ?>
                </p>
            </div>
            
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
