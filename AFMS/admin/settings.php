<?php
/**
 * AFMS Admin — System Settings
 */
declare(strict_types=1);

$page_title = 'System Settings';
require_once __DIR__ . '/header.php';

$db = get_db();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $keys = ['institution_name', 'app_name', 'academic_year', 'current_semester', 'timezone'];
    foreach ($keys as $k) {
        if (isset($_POST[$k])) {
            save_setting($k, sanitize_input($_POST[$k]));
        }
    }
    log_audit('Updated System Settings', 'system_settings');
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Settings updated successfully.'];
    header('Location: settings.php');
    exit;
}

$tzList = timezone_identifiers_list();
$curTz  = get_setting('timezone', 'Asia/Kolkata');
?>

<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">System Settings</h2>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Configure global application preferences.</p>
    </div>

    <?php if ($flash): ?>
    <div class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl <?= $flash['type'] === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-red-50 border-red-200 text-red-700' ?> border text-sm" data-auto-dismiss="4000">
        <?= h($flash['message']) ?>
    </div>
    <?php endif; ?>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
        <form method="POST" class="p-6 space-y-6">
            <?= csrf_field() ?>

            <!-- Branding -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-700 pb-2">Institution & Branding</h3>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Institution Name</label>
                    <input type="text" name="institution_name" value="<?= h(get_setting('institution_name')) ?>" class="form-input w-full px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm dark:text-slate-200" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Application Name</label>
                    <input type="text" name="app_name" value="<?= h(get_setting('app_name')) ?>" class="form-input w-full px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm dark:text-slate-200" required>
                </div>
            </div>

            <!-- Academic Cycle -->
            <div class="space-y-4 pt-4">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-700 pb-2">Global Academic Cycle</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Default Academic Year</label>
                        <input type="text" name="academic_year" value="<?= h(get_setting('academic_year')) ?>" placeholder="e.g. 2025-2026" class="form-input w-full px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm dark:text-slate-200">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Default Semester</label>
                        <select name="current_semester" class="form-input w-full px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm dark:text-slate-200">
                            <option value="">—</option>
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                            <option value="<?= $i ?>" <?= get_setting('current_semester') == (string)$i ? 'selected' : '' ?>>Semester <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Localization -->
            <div class="space-y-4 pt-4">
                <h3 class="text-sm font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-slate-700 pb-2">Localization</h3>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Timezone</label>
                    <select name="timezone" class="form-input w-full px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm dark:text-slate-200">
                        <?php foreach ($tzList as $tz): ?>
                        <option value="<?= $tz ?>" <?= $tz === $curTz ? 'selected' : '' ?>><?= $tz ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="pt-6 flex justify-end">
                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-semibold px-6 py-2.5 rounded-xl transition-colors shadow-sm">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
