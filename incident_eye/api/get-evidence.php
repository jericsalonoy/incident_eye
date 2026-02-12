<?php
/**
 * IncidentEye - API Get Evidence (Optimized)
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

    require_once '../includes/evidence.php';
    $evidence_handler = new Evidence($conn);
    $evidence_list = $evidence_handler->get_incident_evidence($incident_id);

    $html = '';
    if (!empty($evidence_list)) {
        $html .= '<table class="table table-sm evidence-table">';
        $html .= '<thead><tr>';
        $html .= '<th><i class="fas fa-file-alt"></i> File Name</th>';
        $html .= '<th><i class="fas fa-layer-group"></i> Type</th>';
        $html .= '<th><i class="fas fa-user"></i> Uploaded By</th>';
        $html .= '<th><i class="fas fa-calendar"></i> Date</th>';
        $html .= '<th>Action</th>';
        $html .= '</tr></thead><tbody>';
        
        foreach ($evidence_list as $file) {
            $html .= '<tr class="animate-in">';
            $html .= '<td>' . htmlspecialchars($file['file_name']) . '</td>';
            $html .= '<td><span class="badge bg-info">' . htmlspecialchars($file['file_type']) . '</span></td>';
            $html .= '<td>' . htmlspecialchars($file['uploaded_by_name']) . '</td>';
            $html .= '<td>' . date('M d, Y H:i', strtotime($file['uploaded_at'])) . '</td>';
            $html .= '<td><a href="' . APP_URL . '/uploads/evidence/' . htmlspecialchars($file['file_path']) . '" class="btn btn-sm btn-outline-primary" download><i class="fas fa-download"></i> Download</a></td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody></table>';
    } else {
        $html .= '<p class="text-muted text-center py-4"><i class="fas fa-inbox"></i> No evidence uploaded yet</p>';
    }

    echo json_encode(['success' => true, 'html' => $html, 'count' => count($evidence_list)]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
