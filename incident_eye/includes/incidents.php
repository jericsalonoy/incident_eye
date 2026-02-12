<?php
/**
 * IncidentEye - Incidents Handler
 */

class Incident {
    private $conn;
    
    public function __construct($database_connection) {
        $this->conn = $database_connection;
    }
    
    /**
     * Create a new incident report
     */
    public function create_incident($incident_title, $description, $incident_type_id, $priority_id, $reported_by, $department_id, $incident_date, $location) {
        $status_id = 1; // Default: Open
        
        $query = "INSERT INTO incidents (incident_title, description, incident_type_id, priority_id, status_id, reported_by, department_id, incident_date, location, created_at) 
                  VALUES ('$incident_title', '$description', '$incident_type_id', '$priority_id', '$status_id', '$reported_by', '$department_id', '$incident_date', '$location', NOW())";
        
        if ($this->conn->query($query)) {
            $incident_id = $this->conn->insert_id;
            log_activity('CREATE_INCIDENT', 'incident', $incident_id, 'incidents', 'Incident created: ' . $incident_title);
            return ['success' => true, 'incident_id' => $incident_id, 'message' => 'Incident created successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to create incident: ' . $this->conn->error];
        }
    }
    
    /**
     * Get all incidents with filters
     */
    public function get_incidents($filters = []) {
        $query = "SELECT i.*, it.type_name, pl.level_name, cs.status_name, u.full_name as reporter_name, d.department_name 
                  FROM incidents i 
                  JOIN incident_types it ON i.incident_type_id = it.incident_type_id 
                  JOIN priority_levels pl ON i.priority_id = pl.priority_id 
                  JOIN case_status cs ON i.status_id = cs.status_id 
                  JOIN users u ON i.reported_by = u.user_id 
                  JOIN departments d ON i.department_id = d.department_id 
                  WHERE 1=1";
        
        // Apply filters
        if (!empty($filters['status_id'])) {
            $query .= " AND i.status_id = " . $filters['status_id'];
        }
        if (!empty($filters['priority_id'])) {
            $query .= " AND i.priority_id = " . $filters['priority_id'];
        }
        if (!empty($filters['department_id'])) {
            $query .= " AND i.department_id = " . $filters['department_id'];
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query .= " AND (i.incident_title LIKE '%$search%' OR i.description LIKE '%$search%')";
        }
        
        $query .= " ORDER BY i.created_at DESC LIMIT " . (isset($filters['limit']) ? $filters['limit'] : 100);
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Get incident by ID
     */
    public function get_incident($incident_id) {
        $query = "SELECT i.*, it.type_name, pl.level_name, cs.status_name, u.full_name as reporter_name, d.department_name 
                  FROM incidents i 
                  JOIN incident_types it ON i.incident_type_id = it.incident_type_id 
                  JOIN priority_levels pl ON i.priority_id = pl.priority_id 
                  JOIN case_status cs ON i.status_id = cs.status_id 
                  JOIN users u ON i.reported_by = u.user_id 
                  JOIN departments d ON i.department_id = d.department_id 
                  WHERE i.incident_id = '$incident_id'";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Update incident
     */
    public function update_incident($incident_id, $priority_id, $status_id, $description = null) {
        $query = "UPDATE incidents SET ";
        $updates = [];
        
        if ($priority_id) {
            $updates[] = "priority_id = '$priority_id'";
        }
        if ($status_id) {
            $updates[] = "status_id = '$status_id'";
        }
        if ($description) {
            $updates[] = "description = '$description'";
        }
        
        $updates[] = "updated_at = NOW()";
        $query .= implode(", ", $updates) . " WHERE incident_id = '$incident_id'";
        
        if ($this->conn->query($query)) {
            log_activity('UPDATE_INCIDENT', 'incident', $incident_id, 'incidents', 'Incident updated');
            return ['success' => true, 'message' => 'Incident updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to update incident'];
        }
    }
    
    /**
     * Get incident statistics
     */
    public function get_statistics() {
        $stats = [];
        
        // Total incidents
        $result = $this->conn->query("SELECT COUNT(*) as total FROM incidents");
        $stats['total_incidents'] = $result->fetch_assoc()['total'];
        
        // Incidents by status
        $result = $this->conn->query("SELECT cs.status_name, COUNT(*) as count FROM incidents i JOIN case_status cs ON i.status_id = cs.status_id GROUP BY i.status_id");
        while ($row = $result->fetch_assoc()) {
            $stats['by_status'][$row['status_name']] = $row['count'];
        }
        
        // Incidents by priority
        $result = $this->conn->query("SELECT pl.level_name, COUNT(*) as count FROM incidents i JOIN priority_levels pl ON i.priority_id = pl.priority_id GROUP BY i.priority_id ORDER BY pl.priority_order");
        while ($row = $result->fetch_assoc()) {
            $stats['by_priority'][$row['level_name']] = $row['count'];
        }
        
        // Incidents by type
        $result = $this->conn->query("SELECT it.type_name, COUNT(*) as count FROM incidents i JOIN incident_types it ON i.incident_type_id = it.incident_type_id GROUP BY i.incident_type_id");
        while ($row = $result->fetch_assoc()) {
            $stats['by_type'][$row['type_name']] = $row['count'];
        }
        
        return $stats;
    }
}

?>
