<?php
/**
 * IncidentEye - API Delete User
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
    
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    
    if (!$user_id) {
        throw new Exception('User ID is required');
    }
    
    if ($user_id == $_SESSION['user_id']) {
        throw new Exception('Cannot delete your own account');
    }
    
    // Delete user
    $delete = "DELETE FROM users WHERE user_id = $user_id";
    
    if ($conn->query($delete)) {
        echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
    } else {
        error_log("User delete error: " . $conn->error);
        throw new Exception('Failed to delete user');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
