<?php
/**
 * IncidentEye - Evidence Handler
 */

class Evidence {
    private $conn;
    
    public function __construct($database_connection) {
        $this->conn = $database_connection;
    }
    
    /**
     * Upload evidence file
     */
    public function upload_evidence($incident_id, $file, $description = '') {
        try {
            // Type cast and validate
            $incident_id = (int)$incident_id;
            
            // Validate file
            if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
                return ['success' => false, 'message' => 'No file provided'];
            }
            
            // Check file size
            if ($file['size'] > MAX_UPLOAD_SIZE) {
                return ['success' => false, 'message' => 'File size exceeds limit (max ' . (MAX_UPLOAD_SIZE / 1024 / 1024) . ' MB)'];
            }
            
            // Get file extension
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            // Validate file type
            if (!in_array($file_ext, ALLOWED_FILE_TYPES)) {
                return ['success' => false, 'message' => 'File type not allowed'];
            }
            
            // Generate unique filename
            $unique_filename = uniqid('evidence_') . '_' . time() . '.' . $file_ext;
            $file_path = UPLOAD_DIR . $unique_filename;
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                // Escape strings for SQL
                $file_name = $this->conn->real_escape_string($file['name']);
                $file_type = $this->conn->real_escape_string($file['type']);
                $description = $this->conn->real_escape_string($description);
                $uploaded_by = (int)$_SESSION['user_id'];
                $file_size = (int)$file['size'];
                
                $query = "INSERT INTO evidence (incident_id, file_name, file_type, file_path, file_size, description, uploaded_by) 
                          VALUES ($incident_id, '$file_name', '$file_type', '$unique_filename', $file_size, '$description', $uploaded_by)";
                
                if ($this->conn->query($query)) {
                    log_activity('UPLOAD_EVIDENCE', 'evidence', $this->conn->insert_id, 'evidence', 'Evidence uploaded for incident ' . $incident_id);
                    return ['success' => true, 'evidence_id' => $this->conn->insert_id, 'message' => 'File uploaded successfully'];
                } else {
                    unlink($file_path); // Delete file if DB insert fails
                    error_log("Evidence upload DB error: " . $this->conn->error);
                    return ['success' => false, 'message' => 'Failed to save file information'];
                }
            } else {
                return ['success' => false, 'message' => 'Failed to move uploaded file'];
            }
        } catch (Exception $e) {
            error_log("Evidence upload exception: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error uploading file'];
        }
    }
    
    /**
     * Get evidence for an incident
     */
    public function get_incident_evidence($incident_id) {
        // Use prepared statement for security and performance
        $incident_id = (int)$incident_id; // Ensure it's an integer
        
        $query = "SELECT e.evidence_id, e.file_name, e.file_type, e.file_path, e.uploaded_at, u.full_name as uploaded_by_name 
                  FROM evidence e 
                  LEFT JOIN users u ON e.uploaded_by = u.user_id 
                  WHERE e.incident_id = $incident_id 
                  ORDER BY e.uploaded_at DESC 
                  LIMIT 100";
        
        $result = $this->conn->query($query);
        
        if (!$result) {
            error_log("Database error in get_incident_evidence: " . $this->conn->error);
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC) ?: [];
    }
    
    /**
     * Delete evidence file
     */
    public function delete_evidence($evidence_id) {
        // Get evidence details
        $result = $this->conn->query("SELECT file_path FROM evidence WHERE evidence_id = '$evidence_id'");
        if ($result->num_rows == 0) {
            return ['success' => false, 'message' => 'Evidence not found'];
        }
        
        $evidence = $result->fetch_assoc();
        $file_path = UPLOAD_DIR . $evidence['file_path'];
        
        // Delete file from disk
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Delete from database
        if ($this->conn->query("DELETE FROM evidence WHERE evidence_id = '$evidence_id'")) {
            log_activity('DELETE_EVIDENCE', 'evidence', $evidence_id, 'evidence', 'Evidence deleted');
            return ['success' => true, 'message' => 'Evidence deleted successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to delete evidence'];
        }
    }
}

?>
