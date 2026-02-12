<?php
/**
 * IncidentEye - Admin Setup Helper
 * Run this once to initialize/reset the admin user account
 */

require_once 'includes/config.php';

echo "=== IncidentEye Admin Setup ===\n\n";

// Hash the password using the same method as the Auth class
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

echo "Setting up admin account...\n";
echo "Email: admin@incidenteye.local\n";
echo "Password: admin123\n";
echo "Password Hash: " . $hashed_password . "\n\n";

// Check if user already exists
$check_query = "SELECT user_id FROM users WHERE email = 'admin@incidenteye.local'";
$check_result = $conn->query($check_query);

if ($check_result->num_rows > 0) {
    // Update existing user
    $user = $check_result->fetch_assoc();
    $update_query = "UPDATE users SET password = '$hashed_password', status = 'active' WHERE user_id = " . $user['user_id'];
    
    if ($conn->query($update_query)) {
        echo "✅ Admin account updated successfully!\n";
        echo "You can now login with:\n";
        echo "Email: admin@incidenteye.local\n";
        echo "Password: admin123\n";
    } else {
        echo "❌ Error updating admin account: " . $conn->error . "\n";
    }
} else {
    // Check if roles and departments exist
    $roles_check = $conn->query("SELECT role_id FROM roles WHERE role_name = 'Admin'");
    $dept_check = $conn->query("SELECT department_id FROM departments WHERE department_name = 'Security'");
    
    if ($roles_check->num_rows == 0 || $dept_check->num_rows == 0) {
        echo "❌ Error: Database not properly initialized.\n";
        echo "Please import database/incident_eye_schema.sql first!\n";
        echo "\nSteps:\n";
        echo "1. Open phpMyAdmin: http://localhost/phpmyadmin\n";
        echo "2. Create database 'incident_eye'\n";
        echo "3. Click Import → Select database/incident_eye_schema.sql\n";
        echo "4. Click Import\n";
        echo "5. Refresh this page\n";
        exit(1);
    }
    
    // Get role and department IDs
    $role = $roles_check->fetch_assoc();
    $dept = $dept_check->fetch_assoc();
    
    // Create new admin user
    $insert_query = "INSERT INTO users (full_name, email, password, role_id, department_id, status, phone) 
                     VALUES ('System Administrator', 'admin@incidenteye.local', '$hashed_password', " . 
                     $role['role_id'] . ", " . $dept['department_id'] . ", 'active', '+1-555-0100')";
    
    if ($conn->query($insert_query)) {
        echo "✅ Admin account created successfully!\n";
        echo "You can now login with:\n";
        echo "Email: admin@incidenteye.local\n";
        echo "Password: admin123\n";
    } else {
        echo "❌ Error creating admin account: " . $conn->error . "\n";
    }
}

echo "\n⏭️  Next: Go to http://localhost/incident_eye/login.php\n";

?>
