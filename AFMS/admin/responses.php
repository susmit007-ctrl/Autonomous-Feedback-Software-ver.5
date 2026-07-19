<?php
/**
 * AFMS Admin — Responses List
 * Anonymized view of all feedback submissions.
 */
declare(strict_types=1);

$page_title = 'Responses';
require_once __DIR__ . '/header.php';

$db = get_db();

// ── Filters ───────────────────────────────────────────────────────────────────
$sessionFilter = (int)($_GET['session'] ?? 0);
$formFilter    = (int)($_GET['form'] ?? 0);
$page          = max(1, (int)($_GET['page'] ?? 1));
$limit         = 20;

$where  = ['1=1'];
$params = [];
$types  = '';

if ($sessionFilter > 0) {
    $where[] = 'fs.session_id = ?';
    $params[] = $sessionFilter;
    $types .= 'i';
}
if ($formFilter > 0) {
    $where[] = 'fsub.questionnaire_id = ?';
    $params[] = $formFilter;
    $types .= 'i';
}

$whereStr = implode(' AND ', $where);

// Total count
$cSql = "SELECT COUNT(*)
         FROM feedback_submissions fsub
         JOIN feedback_sessions fs ON fs.session_id = fsub.session_id
         WHERE {$whereStr}";
if ($params) {
    $stmt = $db->prepare($cSql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_row()[0];
    $stmt->close();
} else {
    $total = (int)$db->query($cSql)->fetch_row()[0];
}
$pg = paginate($total, $limit, $page);

// Fetch submissions
$sql = "SELECT fsub.submission_id, fsub.submission_hash, fsub.submitted_at,
               fs.session_title, fs.academic_year, fs.semester,
               q.title as form_title,
               (SELECT ROUND(AVG(rating_value),1) FROM submission_responses sr WHERE sr.submission_id = fsub.submission_id) as avg_rating,
               (SELECT COUNT(*) FROM submission_comments sc WHERE sc.submission_id = fsub.submission_id) as comment_count
        FROM feedback_submissions fsub
        JOIN feedback_sessions fs ON fs.session_id = fsub.session_id
        JOIN questionnaires q ON q.questionnaire_id = fsub.questionnaire_id
        WHERE {$whereStr}
        ORDER BY fsub.submitted_at DESC
        LIMIT ? OFFSET ?";

$fParams = $params;
$fParams[] = $limit;
$fParams[] = $pg['offset'];
$fTypes = $types . 'ii';

$stmt = $db->prepare($sql);
if ($fParams) {
    $stmt->bind_param($fTypes, ...$fParams);
}
$stmt->execute();
$submissions = $stmt->get_result();
$stmt->close();

// Fetch dropdown options for filters
$sessions = $db->query("SELECT session_id, session_title FROM feedback_sessions ORDER BY created_at DESC");
$forms    = $db->query("SELECT questionnaire_id, title FROM questionnaires ORDER BY created_at DESC");
?>

<div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Responses</h2>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">Showing anonymous feedback submissions. Total: <?= $total ?></p>
    </div>
</div>

<!-- Filters -->
<form method="GET" class="flex flex-col sm:flex-row gap-3 mb-5">
    <select name="session" class="form-input px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm dark:text-slate-200 min-w-[200px]">
        <option value="">All Sessions</option>
        <?php while ($s = $sessions->fetch_assoc()): ?>
        <option value="<?= $s['session_id'] ?>" <?= $sessionFilter === (int)$s['session_id'] ? 'selected' : '' ?>><?= h($s['session_title']) ?></option>
        <?php endwhile; ?>
    </select>
    <select name="form" class="form-input px-3 py-2.5 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-sm dark:text-slate-200 min-w-[200px]">
        <option value="">All Questionnaires</option>
        <?php while ($f = $forms->fetch_assoc()): ?>
        <option value="<?= $f['questionnaire_id'] ?>" <?= $formFilter === (int)$f['questionnaire_id'] ? 'selected' : '' ?>><?= h($f['title']) ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit" class="bg-gray-800 dark:bg-slate-700 text-white text-sm font-medium px-4 py-2.5 rounded-xl hover:bg-gray-700 transition-colors">Filter</button>
    <?php if ($sessionFilter || $formFilter): ?>
    <a href="responses.php" class="flex items-center gap-1 text-red-500 hover:text-red-600 text-sm px-2">Clear</a>
    <?php endif; ?>
</form>

<!-- Table -->
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden mb-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50/50 dark:bg-slate-800/50 border-b border-gray-200 dark:border-slate-700 text-left text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wide">
                    <th class="px-5 py-3">Submission ID</th>
                    <th class="px-4 py-3">Session & Form</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3 text-center">Avg Rating</th>
                    <th class="px-4 py-3 text-center">Comments</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-slate-700/50">
                <?php
                $hasRows = false;
                while ($row = $submissions->fetch_assoc()):
                    $hasRows = true;
                    $shortHash = substr($row['submission_hash'], 0, 8) . '...';
                ?>
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                    <td class="px-5 py-3.5">
                        <span class="font-mono text-xs text-gray-600 dark:text-slate-400 bg-gray-100 dark:bg-slate-900 px-1.5 py-0.5 rounded border border-gray-200 dark:border-slate-700">#<?= $row['submission_id'] ?></span>
                        <p class="text-[10px] text-gray-400 dark:text-slate-500 mt-1" title="<?= h($row['submission_hash']) ?>">Hash: <?= $shortHash ?></p>
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="font-medium text-gray-800 dark:text-slate-200 line-clamp-1"><?= h($row['session_title']) ?></p>
                        <p class="text-xs text-gray-500 dark:text-slate-400 line-clamp-1"><?= h($row['form_title']) ?></p>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-gray-600 dark:text-slate-400">
                        <?= date('M j, Y', strtotime($row['submitted_at'])) ?><br>
                        <span class="text-[10px] text-gray-400"><?= date('h:i A', strtotime($row['submitted_at'])) ?></span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <?php if ($row['avg_rating'] !== null): ?>
                        <span class="font-bold <?= sentiment_class((float)$row['avg_rating']) ?>"><?= number_format((float)$row['avg_rating'], 1) ?></span>
                        <?php else: ?>
                        <span class="text-gray-300">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <?php if ($row['comment_count'] > 0): ?>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 bg-brand-50 px-2 py-0.5 rounded-full">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            <?= $row['comment_count'] ?>
                        </span>
                        <?php else: ?>
                        <span class="text-gray-300">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="response_detail.php?id=<?= $row['submission_id'] ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-600 dark:text-brand-400 hover:text-brand-800 dark:hover:text-brand-300 transition-colors">
                            View Details <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>

                <?php if (!$hasRows): ?>
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-gray-500 font-medium">
                        No responses found.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pg['total_pages'] > 1): ?>
<div class="flex justify-center">
    <?= render_pagination($pg, http_build_query(array_filter(['session' => $sessionFilter, 'form' => $formFilter]))) ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
