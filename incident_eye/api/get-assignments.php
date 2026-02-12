<?php
/**
 * IncidentEye - API Get Assignments (Optimized)
 */
header('Content-Type: application/json');
error_reporting(E_ALL);

require_once '../includes/config.php';

try {
    if (!is_logged_in()) {
        throw new Exception('Unauthorized');
    }

    $incident_id = isset($_GET['incident_id']) ? (int)$_GET['incident_id'] : 0;
    if (!$incident_id) {
        throw new Exception('Incident ID required');
    }

    require_once '../includes/assignments.php';
    $assignment_handler = new Assignment($conn);
    $assignments = $assignment_handler->get_incident_assignments($incident_id);

    $html = '';
    if (!empty($assignments)) {
        $html .= '<ul class="list-unstyled assignments-list">';
        foreach ($assignments as $assign) {
            $html .= '<li class="mb-3 p-2 border-left animate-in" style="border-left: 3px solid #667eea;">';
            $html .= '<strong><i class="fas fa-user-circle"></i> ' . htmlspecialchars($assign['full_name']) . '</strong><br>';
            $html .= '<small class="text-muted"><i class="fas fa-building"></i> ' . htmlspecialchars($assign['department_name']) . '</small><br>';
            $html .= '<small><i class="fas fa-envelope"></i> ' . htmlspecialchars($assign['email']) . '</small>';
            $html .= '</li>';
        }
        $html .= '</ul>';
    } else {
        $html .= '<p class="text-muted text-center py-4"><i class="fas fa-user-slash"></i> Not assigned yet</p>';
    }

    echo json_encode(['success' => true, 'html' => $html, 'count' => count($assignments)]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
