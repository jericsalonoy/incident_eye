<?php
/**
 * IncidentEye - API Assign Investigator
 */

error_reporting(0); // Suppress warnings that would break JSON
header('Content-Type: application/json');
ob_clean(); // Clear any output buffer

try {
    require_once '../includes/config.php';
    
    if (!is_logged_in()) {
        throw new Exception('Unauthorized');
    }
    
    // Check permission
    if ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Investigator') {
        throw new Exception('Permission denied');
    }
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }
    
    // Get and validate inputs
    $incident_id = isset($_POST['incident_id']) ? (int)$_POST['incident_id'] : 0;
    $assigned_to = isset($_POST['assigned_to']) ? (int)$_POST['assigned_to'] : 0;
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
    
    if (!$incident_id || !$assigned_to) {
        throw new Exception('Missing required fields');
    }
    
    require_once '../includes/assignments.php';
    $assignment = new Assignment($conn);
    $result = $assignment->assign_incident($incident_id, $assigned_to, null, $notes);
    
    if (!is_array($result)) {
        throw new Exception('Invalid response from assignment handler');
    }
    
    echo json_encode($result);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
