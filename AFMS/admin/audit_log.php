<?php
/**
 * AFMS Admin — Audit Log
 * Read-only view of administrative actions.
 */
declare(strict_types=1);

$page_title = 'Audit Log';
require_once __DIR__ . '/header.php';

$db = get_db();

// ── Filters ───────────────────────────────────────────────────────────────────
$search = sanitize_input($_GET['q'] ?? '');
$admin  = (int)($_GET['admin'] ?? 0);
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 30;

$where  = ['1=1'];
$params = [];
$types  = '';

if ($search !== '') {
    $where[] = '(al.action LIKE ? OR al.table_name LIKE ? OR al.details LIKE ?)';
    $s = "%{$search}%";
    $params[] = $s; $params[] = $s; $params[] = $s;
    $types .= 'sss';
}
if ($admin > 0) {
    $where[] = 'al.admin_id = ?';
    $params[] = $admin;
    $types .= 'i';
}

$whereStr = implode(' AND ', $where);

// Count
$cSql = "SELECT COUNT(*) FROM audit_logs al WHERE {$whereStr}";
if ($params) {
    $cStmt = $db->prepare($cSql);
    $cStmt->bind_param($types, ...$params);
    $cStmt->execute();
    $total = (int)$cStmt->get_result()->fetch_row()[0];
    $cStmt->close();
} else {
    $total = (int)$db->query($cSql)->fetch_row()[0];
}
$pg = paginate($total, $limit, $page);

// Fetch logs
$sql = "SELECT al.*, u.full_name as admin_name
        FROM audit_logs al
        JOIN users u ON u.user_id = al.admin_id
        WHERE {$whereStr}
        ORDER BY al.created_at DESC
        LIMIT ? OFFSET ?";
$fParams = $params;
$fParams[] = $limit;
$fParams[] = $pg['offset'];
$fTypes = $types . 'ii';

$stmt = $db->prepare($sql);
if ($fParams) $stmt->bind_param($fTypes, ...$fParams);
$stmt->execute();
$logs = $stmt->get_result();
$stmt->close();

$admins = $db->query("SELECT user_id, full_name FROM users WHERE user_type='Admin' ORDER BY full_name");
?>

<div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Audit Log</h2>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">System-wide record of administrative actions. Total: <?= $total ?></p>
    </div>
</div>

<form method="GET" class="flex flex-col sm:flex-row gap-3 mb-5">
    <div class="relative flex-1">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="q" value="<?= h($search) ?>" placeholder="Search actions, tables, or details…"
               class="form-input w-full pl-9 pr-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm dark:text-slate-200">
    </div>
    <select name="admin" class="form-input px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm dark:text-slate-200">
        <option value="">All Administrators</option>
        <?php while ($a = $admins->fetch_assoc()): ?>
        <option value="<?= $a['user_id'] ?>" <?= $admin === (int)$a['user_id'] ? 'selected' : '' ?>><?= h($a['full_name']) ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit" class="bg-gray-800 dark:bg-slate-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl hover:bg-gray-700 transition-colors">Filter</button>
    <?php if ($search || $admin): ?>
    <a href="audit_log.php" class="flex items-center gap-1 text-red-500 hover:text-red-600 text-sm px-2">Clear</a>
    <?php endif; ?>
</form>

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden mb-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50/50 dark:bg-slate-800/50 border-b border-gray-200 dark:border-slate-700 text-left text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">
                    <th class="px-5 py-3 w-48">Timestamp</th>
                    <th class="px-4 py-3 w-48">Administrator</th>
                    <th class="px-4 py-3">Action Taken</th>
                    <th class="px-4 py-3">Resource / Details</th>
                    <th class="px-5 py-3 w-32">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700/50">
                <?php
                $hasRows = false;
                while ($row = $logs->fetch_assoc()):
                    $hasRows = true;
                ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                    <td class="px-5 py-3.5 text-xs text-gray-600 dark:text-slate-400 whitespace-nowrap">
                        <?= date('M j, Y', strtotime($row['created_at'])) ?><br>
                        <span class="text-[10px] text-gray-400"><?= date('h:i:s A', strtotime($row['created_at'])) ?></span>
                    </td>
                    <td class="px-4 py-3.5 font-medium text-gray-800 dark:text-slate-200"><?= h($row['admin_name']) ?></td>
                    <td class="px-4 py-3.5 text-gray-800 dark:text-slate-200"><?= h($row['action']) ?></td>
                    <td class="px-4 py-3.5">
                        <?php if ($row['table_name']): ?>
                        <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-mono bg-gray-100 dark:bg-slate-900 text-gray-600 dark:text-slate-400 border border-gray-200 dark:border-slate-700 mb-1">
                            <?= h($row['table_name']) ?><?= $row['record_id'] ? ':' . $row['record_id'] : '' ?>
                        </span><br>
                        <?php endif; ?>
                        <span class="text-xs text-gray-500 dark:text-slate-400"><?= h($row['details'] ?: '—') ?></span>
                    </td>
                    <td class="px-5 py-3.5 text-xs font-mono text-gray-500 dark:text-slate-400"><?= h($row['ip_address'] ?: '—') ?></td>
                </tr>
                <?php endwhile; ?>
                <?php if (!$hasRows): ?>
                <tr><td colspan="5" class="px-5 py-12 text-center text-gray-500">No logs found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pg['total_pages'] > 1): ?>
<div class="flex justify-center">
    <?= render_pagination($pg, http_build_query(array_filter(['q' => $search, 'admin' => $admin]))) ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
