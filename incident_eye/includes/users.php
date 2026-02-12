<?php
/**
 * IncidentEye - Users Handler
 */

class User {
    private $conn;
    
    public function __construct($database_connection) {
        $this->conn = $database_connection;
    }
    
    /**
     * Get all users
     */
    public function get_all_users($filters = []) {
        $query = "SELECT u.*, r.role_name, d.department_name 
                  FROM users u 
                  JOIN roles r ON u.role_id = r.role_id 
                  JOIN departments d ON u.department_id = d.department_id 
                  WHERE 1=1";
        
        if (!empty($filters['role_id'])) {
            $query .= " AND u.role_id = " . $filters['role_id'];
        }
        if (!empty($filters['department_id'])) {
            $query .= " AND u.department_id = " . $filters['department_id'];
        }
        if (!empty($filters['status'])) {
            $query .= " AND u.status = '" . $filters['status'] . "'";
        }
        
        $query .= " ORDER BY u.full_name";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    /**
     * Get user by ID
     */
    public function get_user($user_id) {
        $query = "SELECT u.*, r.role_name, d.department_name 
                  FROM users u 
                  JOIN roles r ON u.role_id = r.role_id 
                  JOIN departments d ON u.department_id = d.department_id 
                  WHERE u.user_id = '$user_id'";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Update user profile
     */
    public function update_profile($user_id, $full_name, $phone = '', $department_id = null) {
        $query = "UPDATE users SET full_name = '$full_name'";
        
        if ($phone) {
            $query .= ", phone = '$phone'";
        }
        if ($department_id) {
            $query .= ", department_id = '$department_id'";
        }
        
        $query .= " WHERE user_id = '$user_id'";
        
        if ($this->conn->query($query)) {
            log_activity('UPDATE_PROFILE', 'users', $user_id, 'users', 'User profile updated');
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to update profile'];
        }
    }
    
    /**
     * Change password
     */
    public function change_password($user_id, $old_password, $new_password) {
        // Get current password
        $result = $this->conn->query("SELECT password FROM users WHERE user_id = '$user_id'");
        $user = $result->fetch_assoc();
        
        // Verify old password
        if (!password_verify($old_password, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }
        
        // Update password
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        if ($this->conn->query("UPDATE users SET password = '$hashed_password' WHERE user_id = '$user_id'")) {
            log_activity('CHANGE_PASSWORD', 'users', $user_id, 'users', 'User changed password');
            return ['success' => true, 'message' => 'Password changed successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to change password'];
        }
    }
    
    /**
     * Get users by role
     */
    public function get_users_by_role($role_name) {
        $query = "SELECT u.user_id, u.full_name, u.email, d.department_name 
                  FROM users u 
                  JOIN departments d ON u.department_id = d.department_id 
                  JOIN roles r ON u.role_id = r.role_id 
                  WHERE r.role_name = '$role_name' AND u.status = 'active'";
        
        $result = $this->conn->query($query);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}

?>
