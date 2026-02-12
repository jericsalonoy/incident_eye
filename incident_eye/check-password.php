<?php
/**
 * Check and Fix Admin Password
 */

require_once 'includes/config.php';

echo "Checking admin user...\n\n";

$result = $conn->query("SELECT user_id, email, password, status FROM users WHERE email = 'admin@gmail.com'");

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "Found user: " . $user['email'] . "\n";
    echo "Current password: " . $user['password'] . "\n";
    echo "Status: " . $user['status'] . "\n\n";
    
    if ($user['password'] === 'admin123') {
        echo "Password is plain text - fixing...\n\n";
        
        // Create proper bcrypt hash
        $hashed = password_hash('admin123', PASSWORD_BCRYPT);
        echo "New hash: " . $hashed . "\n\n";
        
        // Update
        $update = "UPDATE users SET password = '" . $conn->real_escape_string($hashed) . "' WHERE user_id = " . $user['user_id'];
        if ($conn->query($update)) {
            echo "✅ Password updated!\n";
            echo "\nTry login with:\n";
            echo "Email: admin@gmail.com\n";
            echo "Password: admin123\n";
        } else {
            echo "❌ Error: " . $conn->error . "\n";
        }
    } else {
        echo "Password appears to be hashed already.\n";
        echo "Testing if it matches 'admin123'...\n";
        if (password_verify('admin123', $user['password'])) {
            echo "✅ Password is correct! Try login again.\n";
        } else {
            echo "❌ Password hash doesn't match 'admin123'\n";
            echo "Resetting to known hash...\n";
            $hashed = password_hash('admin123', PASSWORD_BCRYPT);
            $update = "UPDATE users SET password = '" . $conn->real_escape_string($hashed) . "' WHERE user_id = " . $user['user_id'];
            if ($conn->query($update)) {
                echo "✅ Password reset! Try login again.\n";
            }
        }
    }
} else {
    echo "❌ User not found!\n";
    echo "Make sure you're using: admin@gmail.com\n";
}

?>
