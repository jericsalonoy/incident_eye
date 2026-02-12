<?php
/**
 * IncidentEye - API Get Users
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
    
    // Get all users
    $users = $conn->query("SELECT u.user_id, u.full_name, u.email, u.status, r.role_name, d.department_name 
                           FROM users u 
                           JOIN roles r ON u.role_id = r.role_id 
                           JOIN departments d ON u.department_id = d.department_id 
                           ORDER BY u.user_id");
    
    if (!$users) {
        throw new Exception('Failed to retrieve users');
    }
    
    $html = '';
    $count = 0;
    
    if ($users->num_rows > 0) {
        $html .= '<table class="table table-hover">';
        $html .= '<thead style="background-color: #f8f9fa;">';
        $html .= '<tr>';
        $html .= '<th>Name</th>';
        $html .= '<th>Email</th>';
        $html .= '<th>Role</th>';
        $html .= '<th>Department</th>';
        $html .= '<th>Status</th>';
        $html .= '<th>Actions</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';
        
        while ($user = $users->fetch_assoc()) {
            $count++;
            $status_class = $user['status'] == 'active' ? 'success' : 'danger';
            $html .= '<tr class="animate-in">';
            $html .= '<td><strong>' . htmlspecialchars($user['full_name']) . '</strong></td>';
            $html .= '<td>' . htmlspecialchars($user['email']) . '</td>';
            $html .= '<td><span class="badge bg-primary">' . htmlspecialchars($user['role_name']) . '</span></td>';
            $html .= '<td>' . htmlspecialchars($user['department_name']) . '</td>';
            $html .= '<td><span class="badge bg-' . $status_class . '">' . ucfirst($user['status']) . '</span></td>';
            $html .= '<td>';
            
            if ($user['user_id'] != $_SESSION['user_id']) {
                $html .= '<a href="javascript:void(0)" onclick="deleteUser(' . $user['user_id'] . ')" class="btn btn-sm btn-danger">';
                $html .= '<i class="fas fa-trash"></i> Delete</a>';
            } else {
                $html .= '<span class="text-muted">(Current User)</span>';
            }
            
            $html .= '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody>';
        $html .= '</table>';
    } else {
        $html = '<div class="alert alert-info">No users found.</div>';
    }
    
    echo json_encode(['success' => true, 'html' => $html, 'count' => $count]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
