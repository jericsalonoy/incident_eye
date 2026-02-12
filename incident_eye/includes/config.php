<?php
/**
 * IncidentEye - Database Configuration
 * Smart Incident & Evidence Management System
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'incident_eye');

// Application Configuration
define('APP_NAME', 'IncidentEye');
define('APP_TITLE', 'Smart Incident & Evidence Management System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/incident_eye');

// Security Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024); // 50 MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'xlsx', 'txt', 'gif', 'mp4', 'mov']);

// File Paths
define('UPLOAD_DIR', __DIR__ . '/../uploads/evidence/');
define('LOG_DIR', __DIR__ . '/../logs/');

// Create upload directory if it doesn't exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Create log directory if it doesn't exist
if (!is_dir(LOG_DIR)) {
    mkdir(LOG_DIR, 0755, true);
}

// Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}

// Session Configuration - MUST be before session_start()
session_set_cookie_params([
    'lifetime' => SESSION_TIMEOUT,
    'path' => '/',
    'secure' => false, // Set to true if using HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to users
ini_set('log_errors', 1);
ini_set('error_log', LOG_DIR . 'error_log.txt');

// Helper Functions
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function check_permission($required_role) {
    if (!is_logged_in()) {
        redirect(APP_URL . '/login.php');
    }
    
    if ($_SESSION['role'] !== $required_role && $_SESSION['role'] !== 'Admin') {
        header("HTTP/1.0 403 Forbidden");
        die("Access Denied");
    }
}

function log_activity($action, $action_type, $reference_id = null, $reference_table = null, $details = null) {
    global $conn;
    
    if (!is_logged_in()) {
        return false;
    }
    
    $user_id = $_SESSION['user_id'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $timestamp = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO activity_logs (user_id, action, action_type, reference_id, reference_table, action_details, ip_address, action_date) 
              VALUES ('$user_id', '$action', '$action_type', '$reference_id', '$reference_table', '$details', '$ip_address', '$timestamp')";
    
    return $conn->query($query);
}

?>
