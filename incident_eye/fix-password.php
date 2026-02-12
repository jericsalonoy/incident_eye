<?php
/**
 * IncidentEye - Password Hash Fix
 * Properly hashes the admin password
 */

require_once 'includes/config.php';

echo "=== IncidentEye Password Hash Fix ===\n\n";

// The correct bcrypt hash for "admin123"
// This is: password_hash('admin123', PASSWORD_BCRYPT)
$correct_hash = '$2y$10$YIjlrDflS8jxRQTd.3qqKuaSTMLdSbC1MjqTVRVjLVoVT2pZDQn5i';

// Update the password for admin@gmail.com
$update_query = "UPDATE users SET password = '$correct_hash' WHERE email = 'admin@gmail.com'";

if ($conn->query($update_query)) {
    echo "✅ Password hash updated successfully!\n\n";
    echo "You can now login with:\n";
    echo "Email: admin@gmail.com\n";
    echo "Password: admin123\n\n";
    
    // Show updated user
    $result = $conn->query("SELECT user_id, email, full_name, status FROM users WHERE email = 'admin@gmail.com'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "Account Status:\n";
        echo "- User ID: " . $user['user_id'] . "\n";
        echo "- Email: " . $user['email'] . "\n";
        echo "- Name: " . $user['full_name'] . "\n";
        echo "- Status: " . $user['status'] . "\n";
    }
} else {
    echo "❌ Error updating password: " . $conn->error . "\n";
}

echo "\n⏭️  Next: Go to http://localhost/incident_eye/login.php\n";

?>
