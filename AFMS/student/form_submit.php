<?php
/**
 * Student Form Submission — AFMS
 */
declare(strict_types=1);

$page_title = 'Submit Feedback';
require_once __DIR__ . '/header.php';

$db = get_db();
$user_id = (int) $_SESSION['user_id'];
$questionnaire_id = (int) ($_GET['id'] ?? 0);

if (!$questionnaire_id) {
    echo "<div class='max-w-4xl mx-auto p-4'><div class='bg-red-50 text-red-700 p-4 rounded-xl'>Invalid form ID.</div></div>";
    require_once __DIR__ . '/footer.php';
    exit;
}

// 1. Fetch Questionnaire and Session Info
$stmt = $db->prepare("
    SELECT q.title, q.description, q.session_id, q.status, 
           fs.session_title, fs.status as session_status, fs.end_date, fs.instructions
    FROM questionnaires q
    JOIN feedback_sessions fs ON q.session_id = fs.session_id
    WHERE q.questionnaire_id = ?
");
$stmt->bind_param('i', $questionnaire_id);
$stmt->execute();
$res = $stmt->get_result();
$form = $res->fetch_assoc();
$stmt->close();

if (!$form) {
    echo "<div class='max-w-4xl mx-auto p-4'><div class='bg-red-50 text-red-700 p-4 rounded-xl'>Form not found.</div></div>";
    require_once __DIR__ . '/footer.php';
    exit;
}

if ($form['session_status'] !== 'Active') {
    echo "<div class='max-w-4xl mx-auto p-4'><div class='bg-red-50 text-red-700 p-4 rounded-xl'>This feedback session is not active.</div></div>";
    require_once __DIR__ . '/footer.php';
    exit;
}

// 2. Check if student already submitted
$session_id = (int) $form['session_id'];
$stmt = $db->prepare("SELECT token_id FROM submission_tokens WHERE user_id = ? AND session_id = ?");
$stmt->bind_param('ii', $user_id, $session_id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo "<div class='max-w-4xl mx-auto p-4'><div class='bg-emerald-50 text-emerald-700 p-4 rounded-xl font-medium'>You have already submitted this feedback form. Thank you!</div><a href='feedback.php' class='text-brand-600 font-semibold mt-4 inline-block hover:underline'>&larr; Back to Forms</a></div>";
    require_once __DIR__ . '/footer.php';
    exit;
}
$stmt->close();

// 3. Check Target Role (must be Student or All)
$stmt = $db->prepare("SELECT target_role FROM session_target_roles WHERE session_id = ? AND target_role IN ('Student', 'All')");
$stmt->bind_param('i', $session_id);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    echo "<div class='max-w-4xl mx-auto p-4'><div class='bg-red-50 text-red-700 p-4 rounded-xl'>You do not have permission to view this form.</div></div>";
    require_once __DIR__ . '/footer.php';
    exit;
}
$stmt->close();

// Fetch Questions
$questions = [];
$stmt = $db->prepare("
    SELECT qb.question_id, qb.question_text, qb.category, qq.is_required
    FROM questionnaire_questions qq
    JOIN question_bank qb ON qq.question_id = qb.question_id
    WHERE qq.questionnaire_id = ?
    ORDER BY qq.display_order ASC
");
$stmt->bind_param('i', $questionnaire_id);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $questions[] = $row;
}
$stmt->close();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    
    $responses = $_POST['responses'] ?? [];
    $comments  = trim($_POST['comments'] ?? '');
    
    // Validate required questions
    $missing = false;
    foreach ($questions as $q) {
        if ($q['is_required']) {
            if (!isset($responses[$q['question_id']]) || !in_array((int)$responses[$q['question_id']], [1,2,3,4,5], true)) {
                $missing = true;
                break;
            }
        }
    }
    
    if ($missing) {
        $error = 'Please provide a valid rating (1-5) for all required questions.';
    } else {
        $db->begin_transaction();
        try {
            // Generate anonymous hash
            $hash = hash('sha256', random_bytes(32) . time());
            
            // Insert anonymous submission
            $stmt = $db->prepare("INSERT INTO feedback_submissions (questionnaire_id, session_id, submission_hash) VALUES (?, ?, ?)");
            $stmt->bind_param('iis', $questionnaire_id, $session_id, $hash);
            $stmt->execute();
            $sub_id = $stmt->insert_id;
            $stmt->close();
            
            // Insert responses
            if (!empty($responses)) {
                $stmt = $db->prepare("INSERT INTO submission_responses (submission_id, question_id, rating_value) VALUES (?, ?, ?)");
                foreach ($responses as $q_id => $rating) {
                    $r_val = (int) $rating;
                    if ($r_val >= 1 && $r_val <= 5) {
                        $q_int = (int) $q_id;
                        $stmt->bind_param('iii', $sub_id, $q_int, $r_val);
                        $stmt->execute();
                    }
                }
                $stmt->close();
            }
            
            // Insert comments
            if ($comments !== '') {
                $stmt = $db->prepare("INSERT INTO submission_comments (submission_id, comment_text) VALUES (?, ?)");
                $stmt->bind_param('is', $sub_id, $comments);
                $stmt->execute();
                $stmt->close();
            }
            
            // Mark user as having completed it
            $stmt = $db->prepare("INSERT INTO submission_tokens (user_id, session_id) VALUES (?, ?)");
            $stmt->bind_param('ii', $user_id, $session_id);
            $stmt->execute();
            $stmt->close();
            
            $db->commit();
            
            // Redirect with success
            header("Location: dashboard.php?msg=feedback_submitted");
            exit;
        } catch (Throwable $e) {
            $db->rollback();
            $error = 'An error occurred while saving your feedback. Please try again.';
        }
    }
}
?>

<div class="max-w-4xl mx-auto pb-10">
    <div class="mb-6">
        <a href="feedback.php" class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition-colors inline-flex items-center gap-1 mb-3">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Available Forms
        </a>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white"><?= h($form['title']) ?></h2>
        <?php if (!empty($form['description'])): ?>
            <p class="text-sm sm:text-base text-gray-500 dark:text-slate-400 mt-2"><?= nl2br(h($form['description'])) ?></p>
        <?php endif; ?>
    </div>

    <?php if ($error): ?>
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-3 text-sm font-medium">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <?= h($error) ?>
    </div>
    <?php endif; ?>

    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-2xl p-5 mb-8 border border-blue-100 dark:border-blue-900/50 flex gap-4">
        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-800 text-blue-600 dark:text-blue-200 rounded-full flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <h4 class="font-bold text-blue-900 dark:text-blue-100 mb-1">Privacy Guarantee</h4>
            <p class="text-sm text-blue-800 dark:text-blue-300">
                Your responses are completely anonymous. We only track that you completed the form to prevent duplicates.
            </p>
        </div>
    </div>

    <?php if (empty($questions)): ?>
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-10 text-center border border-gray-100 dark:border-slate-700 shadow-sm">
            <p class="text-gray-500 font-medium">No questions have been added to this questionnaire.</p>
        </div>
    <?php else: ?>
        <form method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <?php 
            $current_cat = null;
            foreach ($questions as $index => $q): 
                if ($q['category'] !== $current_cat):
                    $current_cat = $q['category'];
            ?>
                <div class="pt-6 pb-2">
                    <h3 class="text-lg font-bold text-brand-600 dark:text-brand-400 uppercase tracking-wide border-b border-gray-200 dark:border-slate-700 pb-2">
                        <?= h($current_cat ?: 'General') ?>
                    </h3>
                </div>
            <?php endif; ?>
            
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 sm:p-6 border border-gray-100 dark:border-slate-700 shadow-sm">
                <p class="font-semibold text-gray-900 dark:text-white text-base sm:text-lg mb-4 leading-snug">
                    <span class="text-gray-400 mr-2"><?= $index + 1 ?>.</span><?= h($q['question_text']) ?>
                    <?php if ($q['is_required']): ?>
                        <span class="text-red-500 ml-1" title="Required">*</span>
                    <?php endif; ?>
                </p>
                
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 pt-2">
                    <?php 
                    $labels = [1 => 'Poor', 2 => 'Fair', 3 => 'Good', 4 => 'Very Good', 5 => 'Excellent'];
                    $colors = [
                        1 => 'hover:border-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-700',
                        2 => 'hover:border-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 peer-checked:border-orange-500 peer-checked:bg-orange-50 peer-checked:text-orange-700',
                        3 => 'hover:border-yellow-500 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 peer-checked:border-yellow-500 peer-checked:bg-yellow-50 peer-checked:text-yellow-700',
                        4 => 'hover:border-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 peer-checked:border-emerald-400 peer-checked:bg-emerald-50 peer-checked:text-emerald-700',
                        5 => 'hover:border-green-500 hover:bg-green-50 dark:hover:bg-green-900/20 peer-checked:border-green-500 peer-checked:bg-green-50 peer-checked:text-green-700',
                    ];
                    for ($val = 1; $val <= 5; $val++): 
                    ?>
                        <label class="relative flex-1 cursor-pointer group">
                            <input type="radio" name="responses[<?= $q['question_id'] ?>]" value="<?= $val ?>" <?= $q['is_required'] ? 'required' : '' ?> class="peer sr-only">
                            <div class="border-2 border-gray-200 dark:border-slate-700 rounded-xl p-3 text-center transition-all <?= $colors[$val] ?> text-gray-500 dark:text-slate-400 peer-focus-visible:ring-2 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-brand-500 dark:peer-focus-visible:ring-offset-slate-900">
                                <span class="block text-xl font-bold mb-1"><?= $val ?></span>
                                <span class="block text-xs font-semibold uppercase tracking-wider opacity-75"><?= $labels[$val] ?></span>
                            </div>
                        </label>
                    <?php endfor; ?>
                </div>
            </div>
            
            <?php endforeach; ?>
            
            <!-- Additional Comments -->
            <div class="pt-6">
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 sm:p-6 border border-gray-100 dark:border-slate-700 shadow-sm">
                    <label for="comments" class="block font-semibold text-gray-900 dark:text-white text-base sm:text-lg mb-2">
                        Additional Comments <span class="text-sm font-normal text-gray-500">(Optional)</span>
                    </label>
                    <p class="text-sm text-gray-500 dark:text-slate-400 mb-4">Any extra feedback you'd like to share regarding this session?</p>
                    <textarea name="comments" id="comments" rows="4" class="form-input w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-sm text-gray-900 dark:text-slate-200 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-shadow resize-y" placeholder="Type your anonymous comments here..."></textarea>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end pt-4 gap-4">
                <a href="feedback.php" class="px-6 py-3 rounded-xl font-semibold text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">Cancel</a>
                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-bold px-8 py-3 rounded-xl shadow-md transition-all hover:-translate-y-0.5 inline-flex items-center gap-2">
                    Submit Feedback
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </div>
        </form>
    <?php endif; ?>
</div>

<!-- Success Message Toast Trigger if returning -->
<script>
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg') === 'feedback_submitted') {
        window.addEventListener('DOMContentLoaded', () => {
            if (typeof window.showToast === 'function') {
                window.showToast('Feedback submitted successfully. Thank you!', 'success', 5000);
            }
        });
    }
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
