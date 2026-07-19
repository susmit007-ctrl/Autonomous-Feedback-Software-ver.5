<?php
/**
 * AFMS Admin — Session AJAX Actions
 * Handles: activate, publish, close, archive, delete
 */
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

require_role('Admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_res(false, 'Method not allowed.');
}

require_csrf();

$db     = get_db();
$id     = (int)($_POST['id'] ?? 0);
$action = sanitize_input($_POST['action'] ?? '');

if ($id <= 0) json_res(false, 'Invalid session ID.');

// Verify session exists
$sess = $db->query("SELECT session_id, session_title, status FROM feedback_sessions WHERE session_id = {$id}")->fetch_assoc();
if (!$sess) json_res(false, 'Session not found.');

$allowedTransitions = [
    'activate' => ['Draft','Published'],
    'publish'  => ['Draft'],
    'close'    => ['Active'],
    'archive'  => ['Closed'],
    'delete'   => ['Draft','Published','Closed','Archived'],
];

if (!array_key_exists($action, $allowedTransitions)) {
    json_res(false, 'Invalid action.');
}

if (!in_array($sess['status'], $allowedTransitions[$action])) {
    json_res(false, "Cannot {$action} a session with status: {$sess['status']}.");
}

switch ($action) {
    case 'publish':
        $db->query("UPDATE feedback_sessions SET status='Published', is_active=0 WHERE session_id={$id}");
        log_audit('Published Feedback Session', 'feedback_sessions', $id, $sess['session_title']);
        json_res(true, 'Session published successfully.');

    case 'activate':
        $db->query("UPDATE feedback_sessions SET status='Active', is_active=1 WHERE session_id={$id}");
        log_audit('Activated Feedback Session', 'feedback_sessions', $id, $sess['session_title']);
        json_res(true, 'Session is now Active.');

    case 'close':
        $db->query("UPDATE feedback_sessions SET status='Closed', is_active=0 WHERE session_id={$id}");
        log_audit('Closed Feedback Session', 'feedback_sessions', $id, $sess['session_title']);
        json_res(true, 'Session closed successfully.');

    case 'archive':
        $userId = (int)$_SESSION['user_id'];
        $db->query("UPDATE feedback_sessions SET status='Archived', is_active=0, archived_at=NOW(), archived_by={$userId} WHERE session_id={$id}");
        log_audit('Archived Feedback Session', 'feedback_sessions', $id, $sess['session_title']);
        json_res(true, 'Session archived.');

    case 'delete':
        $db->query("DELETE FROM feedback_sessions WHERE session_id={$id}");
        log_audit('Deleted Feedback Session', 'feedback_sessions', $id, $sess['session_title']);
        json_res(true, 'Session deleted.');
}
