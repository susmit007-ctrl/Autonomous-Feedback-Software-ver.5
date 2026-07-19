<?php
/**
 * Role Guard Middleware — AFMS
 */
declare(strict_types=1);

function require_role(string|array $roles): void {
    if (empty($_SESSION['role'])) {
        header('Location: ' . LOGIN_URL . '?error=unauthorized');
        exit;
    }

    $current_role = strtolower($_SESSION['role']);
    $allowed_roles = (array) $roles;
    $allowed_roles = array_map('strtolower', $allowed_roles);

    if (!in_array($current_role, $allowed_roles, true)) {
        // Log unauthorized access attempt if possible
        if (function_exists('log_audit')) {
            log_audit('Unauthorized access attempt to role-restricted area.', 'security');
        }
        
        // Redirect to their actual dashboard or login
        $dash_url = get_dashboard_url($current_role);
        if ($dash_url) {
            header('Location: ' . $dash_url . '?error=unauthorized');
        } else {
            header('Location: ' . LOGIN_URL . '?error=unauthorized');
        }
        exit;
    }
}

function get_dashboard_url(string $role): string {
    $role = strtolower($role);
    $map = [
        'admin'   => BASE_URL . '/admin/dashboard.php',
        'faculty' => BASE_URL . '/shared/under_construction.php?feature=Faculty%20Portal',
        'student' => BASE_URL . '/student/dashboard.php',
        'parent'  => BASE_URL . '/shared/under_construction.php?feature=Parent%20Portal',
        'alumni'  => BASE_URL . '/shared/under_construction.php?feature=Alumni%20Portal',
    ];
    return $map[$role] ?? BASE_URL . '/auth/login.php';
}
