<?php
/**
 * IncidentEye - Assignments Handler
 */

class Assignment {
    private $conn;
    
    public function __construct($database_connection) {
        $this->conn = $database_connection;
    }
    
    /**
     * Assign incident to a user
     */
    public function assign_incident($incident_id, $assigned_to, $assigned_by = null, $notes = '') {
        try {
            // Type cast inputs for security
            $incident_id = (int)$incident_id;
            $assigned_to = (int)$assigned_to;
            
            if ($assigned_by === null) {
                $assigned_by = $_SESSION['user_id'];
            } else {
                $assigned_by = (int)$assigned_by;
            }
            
            // Escape notes for SQL
            $notes = $this->conn->real_escape_string($notes);
            
            $query = "INSERT INTO assignments (incident_id, assigned_to, assigned_by, assigned_date, assignment_status, notes) 
                      VALUES ($incident_id, $assigned_to, $assigned_by, NOW(), 'active', '$notes')";
            
            if ($this->conn->query($query)) {
                $assignment_id = $this->conn->insert_id;
                
                // Log activity
                log_activity('ASSIGN_INCIDENT', 'assignment', $assignment_id, 'assignments', 'Incident #' . $incident_id . ' assigned to user #' . $assigned_to);
                
                return ['success' => true, 'assignment_id' => $assignment_id, 'message' => 'Incident assigned successfully'];
            } else {
                error_log("Assignment error: " . $this->conn->error);
                return ['success' => false, 'message' => 'Failed to assign incident'];
            }
        } catch (Exception $e) {
            error_log("Assignment exception: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error assigning incident'];
        }
    }
    
    /**
     * Get assignments for a user
     */
    public function get_user_assignments($user_id) {
        $query = "SELECT a.*, i.incident_title, i.incident_id, cs.status_name, pl.level_name 
                  FROM assignments a 
                  JOIN incidents i ON a.incident_id = i.incident_id 
                  JOIN case_status cs ON i.status_id = cs.status_id 
                  JOIN priority_levels pl ON i.priority_id = pl.priority_id 
                  WHERE a.assigned_to = '$user_id' AND a.assignment_status = 'active' 
                  ORDER BY pl.priority_order, a.assigned_date DESC";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Get all assignments for an incident
     */
    public function get_incident_assignments($incident_id) {
        $incident_id = (int)$incident_id; // Ensure it's an integer
        
        $query = "SELECT a.assignment_id, u.full_name, u.email, d.department_name 
                  FROM assignments a 
                  LEFT JOIN users u ON a.assigned_to = u.user_id 
                  LEFT JOIN departments d ON u.department_id = d.department_id 
                  WHERE a.incident_id = $incident_id AND a.assignment_status = 'active'
                  ORDER BY a.assigned_date DESC
                  LIMIT 50";
        
        $result = $this->conn->query($query);
        
        if (!$result) {
            error_log("Database error in get_incident_assignments: " . $this->conn->error);
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC) ?: [];
    }
    
    /**
     * Mark assignment as completed
     */
    public function complete_assignment($assignment_id) {
        $query = "UPDATE assignments SET assignment_status = 'completed', completed_at = NOW() WHERE assignment_id = '$assignment_id'";
        
        if ($this->conn->query($query)) {
            log_activity('COMPLETE_ASSIGNMENT', 'assignment', $assignment_id, 'assignments', 'Assignment completed');
            return ['success' => true, 'message' => 'Assignment marked as completed'];
        } else {
            return ['success' => false, 'message' => 'Failed to update assignment'];
        }
    }
}

?>
