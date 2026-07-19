<?php
/**
 * AFMS - Seed Default Administrator
 * =====================================================================
 * Run this script once to create the default administrator account.
 * It uses password_hash() to securely hash the password.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

// Default Admin Details
$admin_name = "System Administrator";
$admin_id = "ADMIN001";
$admin_email = "admin@afms.edu";
$plain_password = "Admin@123";

// Hash the password securely
// Example: $password = password_hash("Admin@123", PASSWORD_DEFAULT);
$password_hash = password_hash($plain_password, PASSWORD_DEFAULT);

$db = get_db();

// Check if admin already exists
$stmt = $db->prepare("SELECT user_id FROM users WHERE login_id = ? OR email = ?");
$stmt->bind_param('ss', $admin_id, $admin_email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Admin account already exists.<br>";
} else {
    // Insert into USERS table
    $insert = $db->prepare("
        INSERT INTO users (login_id, full_name, email, mobile_number, user_type, password_hash, status)
        VALUES (?, ?, ?, '0000000000', 'Admin', ?, 'Active')
    ");
    $insert->bind_param('ssss', $admin_id, $admin_name, $admin_email, $password_hash);
    
    if ($insert->execute()) {
        $user_id = $insert->insert_id;
        
        // Insert into admins table (from existing schema)
        $insert_admin = $db->prepare("INSERT INTO admins (user_id, access_level) VALUES (?, 'SuperAdmin')");
        $insert_admin->bind_param('i', $user_id);
        
        if ($insert_admin->execute()) {
            echo "Default Admin account created successfully.<br>";
            echo "Admin ID: " . htmlspecialchars($admin_id) . "<br>";
            echo "Email: " . htmlspecialchars($admin_email) . "<br>";
        } else {
            echo "Failed to insert into admins table: " . $db->error;
        }
    } else {
        echo "Failed to create admin user: " . $db->error;
    }
}
$stmt->close();
?>
