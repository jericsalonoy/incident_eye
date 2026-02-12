<?php
/**
 * IncidentEye - Authentication Handler
 */

require_once __DIR__ . '/config.php';

class Auth {
    private $conn;
    
    public function __construct($database_connection) {
        $this->conn = $database_connection;
    }
    
    /**
     * Register a new user
     */
    public function register($full_name, $email, $password, $role_id, $department_id, $phone = '') {
        // Check if email already exists
        $check = $this->conn->query("SELECT user_id FROM users WHERE email = '$email'");
        if ($check->num_rows > 0) {
            return ['success' => false, 'message' => 'Email already registered'];
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Insert user
        $query = "INSERT INTO users (full_name, email, password, role_id, department_id, status, phone) 
                  VALUES ('$full_name', '$email', '$hashed_password', '$role_id', '$department_id', 'active', '$phone')";
        
        if ($this->conn->query($query)) {
            return ['success' => true, 'message' => 'User registered successfully', 'user_id' => $this->conn->insert_id];
        } else {
            return ['success' => false, 'message' => 'Registration failed: ' . $this->conn->error];
        }
    }
    
    /**
     * Login user
     */
    public function login($email, $password) {
        $query = "SELECT u.user_id, u.full_name, u.email, u.password, u.status, 
                         r.role_name, d.department_name 
                  FROM users u 
                  JOIN roles r ON u.role_id = r.role_id 
                  JOIN departments d ON u.department_id = d.department_id 
                  WHERE u.email = '$email' AND u.status = 'active'";
        
        $result = $this->conn->query($query);
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role_name'];
                $_SESSION['department'] = $user['department_name'];
                $_SESSION['login_time'] = time();
                
                // Log activity
                log_activity('LOGIN', 'auth', $user['user_id'], 'users', 'User logged in');
                
                return ['success' => true, 'message' => 'Login successful'];
            } else {
                return ['success' => false, 'message' => 'Invalid password'];
            }
        } else {
            return ['success' => false, 'message' => 'User not found or inactive'];
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        log_activity('LOGOUT', 'auth', $_SESSION['user_id'], 'users', 'User logged out');
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    /**
     * Check if session is still valid
     */
    public function check_session() {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }
        
        // Check session timeout
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > SESSION_TIMEOUT)) {
            $this->logout();
            return false;
        }
        
        // Update last activity time
        $_SESSION['login_time'] = time();
        return true;
    }
}

?>
