<?php
/**
 * IncidentEye - API Upload Evidence
 */

error_reporting(0); // Suppress warnings that would break JSON
header('Content-Type: application/json');
ob_clean(); // Clear any output buffer

try {
    require_once '../includes/config.php';
    
    if (!is_logged_in()) {
        throw new Exception('Unauthorized');
    }
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }
    
    // Get and validate inputs
    $incident_id = isset($_POST['incident_id']) ? (int)$_POST['incident_id'] : 0;
    if (!$incident_id) {
        throw new Exception('Incident ID is required');
    }
    
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('No file uploaded or upload error occurred');
    }
    
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    require_once '../includes/evidence.php';
    $evidence = new Evidence($conn);
    $result = $evidence->upload_evidence($incident_id, $_FILES['file'], $description);
    
    if (!is_array($result)) {
        throw new Exception('Invalid response from evidence handler');
    }
    
    echo json_encode($result);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
