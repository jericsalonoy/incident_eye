<?php
/**
 * IncidentEye - Update Incident Status API
 */

require_once '../includes/config.php';

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Check if user is admin or investigator
if ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Investigator') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Forbidden']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$incident_id = isset($_POST['incident_id']) ? sanitize($_POST['incident_id']) : null;
$status_id = isset($_POST['status_id']) ? sanitize($_POST['status_id']) : null;
$notes = isset($_POST['notes']) ? sanitize($_POST['notes']) : '';

if (!$incident_id || !$status_id) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

require_once '../includes/incidents.php';

$incident_handler = new Incident($conn);
$result = $incident_handler->update_incident($incident_id, null, $status_id, null);

if ($result['success']) {
    // Log the activity
    log_activity('UPDATE_STATUS', 'incident', $incident_id, 'incidents', 'Status updated. Notes: ' . $notes);
    
    echo json_encode([
        'success' => true,
        'message' => 'Status updated successfully',
        'incident_id' => $incident_id,
        'status_id' => $status_id
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $result['message'] ?? 'Failed to update status'
    ]);
}
?>
