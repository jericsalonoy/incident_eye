<?php
/**
 * IncidentEye - API Add User
 */

error_reporting(0);
header('Content-Type: application/json');
ob_clean();

try {
    require_once '../includes/config.php';
    
    if (!is_logged_in()) {
        throw new Exception('Unauthorized');
    }
    
    if ($_SESSION['role'] !== 'Admin') {
        throw new Exception('Permission denied');
    }
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }
    
    // Get and validate inputs
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $role_id = isset($_POST['role_id']) ? (int)$_POST['role_id'] : 0;
    $department_id = isset($_POST['department_id']) ? (int)$_POST['department_id'] : 0;
    
    if (!$full_name || !$email || !$password || !$role_id || !$department_id) {
        throw new Exception('All fields are required');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }
    
    // Check if email already exists
    $check = $conn->query("SELECT user_id FROM users WHERE email = '" . $conn->real_escape_string($email) . "'");
    if ($check && $check->num_rows > 0) {
        throw new Exception('Email already exists');
    }
    
    // Hash password
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    
    // Escape strings
    $full_name = $conn->real_escape_string($full_name);
    $email = $conn->real_escape_string($email);
    
    // Insert user
    $insert = "INSERT INTO users (full_name, email, password, role_id, department_id, status, created_at) 
               VALUES ('$full_name', '$email', '$hashed', $role_id, $department_id, 'active', NOW())";
    
    if ($conn->query($insert)) {
        $user_id = $conn->insert_id;
        echo json_encode(['success' => true, 'user_id' => $user_id, 'message' => 'User added successfully']);
    } else {
        error_log("User add error: " . $conn->error);
        throw new Exception('Failed to add user');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
