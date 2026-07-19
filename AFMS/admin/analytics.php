<?php
/**
 * AFMS Admin — Analytics Dashboard
 * Session-wide and cross-session statistical aggregations.
 */
declare(strict_types=1);

$page_title = 'Analytics';
require_once __DIR__ . '/header.php';

$db = get_db();

// ── Dropdowns ────────────────────────────────────────────────────────────────
$sessions = $db->query("SELECT session_id, session_title FROM feedback_sessions ORDER BY created_at DESC");
$forms    = $db->query("SELECT questionnaire_id, title FROM questionnaires ORDER BY created_at DESC");

// ── Filters ──────────────────────────────────────────────────────────────────
$sessId = (int)($_GET['session'] ?? 0);
$formId = (int)($_GET['questionnaire'] ?? 0);

$whereSub = "1=1";
$whereRes = "1=1";
$params   = [];
$types    = '';

if ($sessId > 0) {
    $whereSub .= " AND fsub.session_id = ?";
    $whereRes .= " AND fsub.session_id = ?";
    $params[] = $sessId; $types .= 'i';
}
if ($formId > 0) {
    $whereSub .= " AND fsub.questionnaire_id = ?";
    $whereRes .= " AND fsub.questionnaire_id = ?";
    $params[] = $formId; $types .= 'i';
}

// ── Base KPIs ────────────────────────────────────────────────────────────────
$kpiSql = "SELECT
             COUNT(DISTINCT fsub.submission_id) as total_responses,
             (SELECT COUNT(*) FROM submission_comments sc JOIN feedback_submissions fsub2 ON fsub2.submission_id = sc.submission_id WHERE sc.is_hidden=0 AND " . str_replace('fsub.', 'fsub2.', $whereSub) . ") as total_comments,
             ROUND(AVG(sr.rating_value), 2) as avg_rating
           FROM feedback_submissions fsub
           LEFT JOIN submission_responses sr ON sr.submission_id = fsub.submission_id
           WHERE {$whereSub}";

$kpiStmt = $db->prepare($kpiSql);
if ($params) $kpiStmt->bind_param($types, ...$params);
$kpiStmt->execute();
$kpi = $kpiStmt->get_result()->fetch_assoc();
$kpiStmt->close();

$totalResp = (int)($kpi['total_responses'] ?? 0);
$avgRating = $kpi['avg_rating'] !== null ? (float)$kpi['avg_rating'] : 0.0;

// ── Sentiment Distribution ──────────────────────────────────────────────────
$sentSql = "SELECT
                SUM(rating_value >= 4) AS pos,
                SUM(rating_value = 3)  AS neu,
                SUM(rating_value <= 2) AS neg
            FROM submission_responses sr
            JOIN feedback_submissions fsub ON fsub.submission_id = sr.submission_id
            WHERE {$whereRes}";
$sentStmt = $db->prepare($sentSql);
if ($params) $sentStmt->bind_param($types, ...$params);
$sentStmt->execute();
$sentiment = $sentStmt->get_result()->fetch_assoc();
$sentStmt->close();

$pos = (int)($sentiment['pos'] ?? 0);
$neu = (int)($sentiment['neu'] ?? 0);
$neg = (int)($sentiment['neg'] ?? 0);

// ── Category Averages ───────────────────────────────────────────────────────
$catSql = "SELECT qb.category, ROUND(AVG(sr.rating_value),2) as avg_score, COUNT(sr.response_id) as res_count
           FROM submission_responses sr
           JOIN feedback_submissions fsub ON fsub.submission_id = sr.submission_id
           JOIN question_bank qb ON qb.question_id = sr.question_id
           WHERE {$whereRes} AND sr.rating_value > 0
           GROUP BY qb.category
           ORDER BY avg_score DESC";
$catStmt = $db->prepare($catSql);
if ($params) $catStmt->bind_param($types, ...$params);
$catStmt->execute();
$catData = $catStmt->get_result();
$catStmt->close();

$catLabels = []; $catScores = [];
while ($c = $catData->fetch_assoc()) {
    $catLabels[] = $c['category'] ?: 'Uncategorized';
    $catScores[] = (float)$c['avg_score'];
}

// ── Top & Bottom Questions ──────────────────────────────────────────────────
$qSql = "SELECT qb.question_text, ROUND(AVG(sr.rating_value),2) as avg_score
         FROM submission_responses sr
         JOIN feedback_submissions fsub ON fsub.submission_id = sr.submission_id
         JOIN question_bank qb ON qb.question_id = sr.question_id
         WHERE {$whereRes} AND sr.rating_value > 0
         GROUP BY sr.question_id
         ORDER BY avg_score DESC";
$qStmt = $db->prepare($qSql);
if ($params) $qStmt->bind_param($types, ...$params);
$qStmt->execute();
$qResult = $qStmt->get_result();
$qStmt->close();

$allQ = [];
while ($q = $qResult->fetch_assoc()) $allQ[] = $q;
$topQ = array_slice($allQ, 0, 5);
$botQ = array_slice(array_reverse($allQ), 0, 5);
?>

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Analytics</h2>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">Deep dive into your feedback data and identify trends.</p>
    </div>
</div>

<!-- Filters -->
<form method="GET" class="bg-white dark:bg-slate-800 p-4 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-wrap items-end gap-4 mb-6">
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-semibold text-gray-600 dark:text-slate-400 mb-1.5">Session</label>
        <select name="session" class="form-input w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm dark:text-slate-200">
            <option value="">All Sessions</option>
            <?php while ($s = $sessions->fetch_assoc()): ?>
            <option value="<?= $s['session_id'] ?>" <?= $sessId === (int)$s['session_id'] ? 'selected' : '' ?>><?= h($s['session_title']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-semibold text-gray-600 dark:text-slate-400 mb-1.5">Questionnaire</label>
        <select name="questionnaire" class="form-input w-full px-3 py-2 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm dark:text-slate-200">
            <option value="">All Questionnaires</option>
            <?php while ($f = $forms->fetch_assoc()): ?>
            <option value="<?= $f['questionnaire_id'] ?>" <?= $formId === (int)$f['questionnaire_id'] ? 'selected' : '' ?>><?= h($f['title']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div>
        <button type="submit" class="bg-gray-800 dark:bg-slate-700 text-white text-sm font-medium px-6 py-2 rounded-xl hover:bg-gray-700 transition-colors h-[38px]">Analyze</button>
        <?php if ($sessId || $formId): ?>
        <a href="analytics.php" class="ml-2 text-sm text-red-500 hover:underline">Clear</a>
        <?php endif; ?>
    </div>
</form>

<?php if ($totalResp === 0): ?>
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-12 text-center">
        <svg class="w-12 h-12 text-gray-300 dark:text-slate-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <p class="text-gray-500 font-medium">No data available for the selected filters.</p>
    </div>
<?php else: ?>

<!-- Key Metrics Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-brand-600 to-brand-800 rounded-2xl p-6 text-white shadow-sm flex items-center justify-between">
        <div>
            <p class="text-brand-100 text-sm font-medium mb-1">Total Submissions</p>
            <p class="text-4xl font-bold"><?= number_format($totalResp) ?></p>
        </div>
        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-slate-700 flex items-center justify-between">
        <div>
            <p class="text-gray-500 dark:text-slate-400 text-sm font-medium mb-1">Average Score</p>
            <p class="text-4xl font-bold <?= sentiment_class($avgRating) ?>"><?= number_format($avgRating, 2) ?><span class="text-lg text-gray-400 font-normal">/5</span></p>
        </div>
        <div class="w-12 h-12 bg-gray-50 dark:bg-slate-700 rounded-full flex items-center justify-center text-yellow-400">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-slate-700 flex items-center justify-between">
        <div>
            <p class="text-gray-500 dark:text-slate-400 text-sm font-medium mb-1">Comments Received</p>
            <p class="text-4xl font-bold text-gray-900 dark:text-white"><?= number_format((int)$kpi['total_comments']) ?></p>
        </div>
        <div class="w-12 h-12 bg-gray-50 dark:bg-slate-700 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Category Radar -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
        <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-4">Performance by Category</h3>
        <div class="h-64">
            <canvas id="catChart"></canvas>
        </div>
    </div>

    <!-- Sentiment -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-5">
        <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-4">Sentiment Balance</h3>
        <div class="h-48 mb-4">
            <canvas id="sentChart"></canvas>
        </div>
        <div class="space-y-2 text-xs font-medium">
            <div class="flex justify-between items-center bg-gray-50 dark:bg-slate-900/50 p-2 rounded-lg">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Positive</span>
                <span><?= $pos ?></span>
            </div>
            <div class="flex justify-between items-center bg-gray-50 dark:bg-slate-900/50 p-2 rounded-lg">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span> Neutral</span>
                <span><?= $neu ?></span>
            </div>
            <div class="flex justify-between items-center bg-gray-50 dark:bg-slate-900/50 p-2 rounded-lg">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Negative</span>
                <span><?= $neg ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Top & Bottom Questions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-slate-700 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Top Rated Questions</h3>
        </div>
        <div class="divide-y divide-gray-50 dark:divide-slate-700/50">
            <?php foreach ($topQ as $q): ?>
            <div class="p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 font-bold flex items-center justify-center flex-shrink-0 text-sm">
                    <?= number_format((float)$q['avg_score'], 1) ?>
                </div>
                <p class="text-sm text-gray-800 dark:text-slate-200"><?= h($q['question_text']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-slate-700 flex items-center gap-2">
            <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">Lowest Rated Questions</h3>
        </div>
        <div class="divide-y divide-gray-50 dark:divide-slate-700/50">
            <?php foreach ($botQ as $q): ?>
            <div class="p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-50 dark:bg-red-900/20 text-red-600 font-bold flex items-center justify-center flex-shrink-0 text-sm">
                    <?= number_format((float)$q['avg_score'], 1) ?>
                </div>
                <p class="text-sm text-gray-800 dark:text-slate-200"><?= h($q['question_text']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
(function() {
    const isDark = document.documentElement.classList.contains('dark');
    const text = isDark ? '#cbd5e1' : '#64748b';
    const grid = isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)';

    // Category Radar Chart
    const catCtx = document.getElementById('catChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($catLabels) ?>,
                datasets: [{
                    label: 'Avg Score',
                    data: <?= json_encode($catScores) ?>,
                    backgroundColor: '#3b82f6',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: text }, grid: { display: false } },
                    y: { ticks: { color: text }, grid: { color: grid }, min: 0, max: 5 }
                }
            }
        });
    }

    // Sentiment Doughnut
    const sentCtx = document.getElementById('sentChart');
    if (sentCtx) {
        new Chart(sentCtx, {
            type: 'doughnut',
            data: {
                labels: ['Positive', 'Neutral', 'Negative'],
                datasets: [{
                    data: [<?= $pos ?>, <?= $neu ?>, <?= $neg ?>],
                    backgroundColor: ['#10b981', '#fbbf24', '#ef4444'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }
})();
</script>

<?php endif; ?>
<?php require_once __DIR__ . '/footer.php'; ?>
