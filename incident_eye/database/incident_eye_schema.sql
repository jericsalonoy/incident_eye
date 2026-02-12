-- IncidentEye Database Schema
-- Smart Incident & Evidence Management System

-- Create Database
CREATE DATABASE IF NOT EXISTS incident_eye;
USE incident_eye;

-- 1. ROLES TABLE
CREATE TABLE roles (
    role_id INT PRIMARY KEY AUTO_INCREMENT,
    role_name VARCHAR(50) UNIQUE NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. DEPARTMENTS TABLE
CREATE TABLE departments (
    department_id INT PRIMARY KEY AUTO_INCREMENT,
    department_name VARCHAR(100) UNIQUE NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. USERS TABLE
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    department_id INT NOT NULL,
    status VARCHAR(20) DEFAULT 'active',
    phone VARCHAR(20),
    profile_photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(role_id),
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
);

-- 4. INCIDENT TYPES TABLE
CREATE TABLE incident_types (
    incident_type_id INT PRIMARY KEY AUTO_INCREMENT,
    type_name VARCHAR(100) UNIQUE NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. PRIORITY LEVELS TABLE
CREATE TABLE priority_levels (
    priority_id INT PRIMARY KEY AUTO_INCREMENT,
    level_name VARCHAR(50) UNIQUE NOT NULL,
    priority_order INT UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. CASE STATUS TABLE
CREATE TABLE case_status (
    status_id INT PRIMARY KEY AUTO_INCREMENT,
    status_name VARCHAR(50) UNIQUE NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. INCIDENTS TABLE
CREATE TABLE incidents (
    incident_id INT PRIMARY KEY AUTO_INCREMENT,
    incident_title VARCHAR(255) NOT NULL,
    description LONGTEXT NOT NULL,
    incident_type_id INT NOT NULL,
    priority_id INT NOT NULL,
    status_id INT NOT NULL,
    reported_by INT NOT NULL,
    department_id INT NOT NULL,
    incident_date DATETIME NOT NULL,
    location VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (incident_type_id) REFERENCES incident_types(incident_type_id),
    FOREIGN KEY (priority_id) REFERENCES priority_levels(priority_id),
    FOREIGN KEY (status_id) REFERENCES case_status(status_id),
    FOREIGN KEY (reported_by) REFERENCES users(user_id),
    FOREIGN KEY (department_id) REFERENCES departments(department_id),
    INDEX idx_status (status_id),
    INDEX idx_priority (priority_id),
    INDEX idx_department (department_id)
);

-- 8. EVIDENCE TABLE
CREATE TABLE evidence (
    evidence_id INT PRIMARY KEY AUTO_INCREMENT,
    incident_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(50),
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT,
    description TEXT,
    uploaded_by INT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (incident_id) REFERENCES incidents(incident_id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(user_id),
    INDEX idx_incident (incident_id)
);

-- 9. ASSIGNMENTS TABLE
CREATE TABLE assignments (
    assignment_id INT PRIMARY KEY AUTO_INCREMENT,
    incident_id INT NOT NULL,
    assigned_to INT NOT NULL,
    assigned_by INT NOT NULL,
    assigned_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    assignment_status VARCHAR(50) DEFAULT 'active',
    notes TEXT,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (incident_id) REFERENCES incidents(incident_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(user_id),
    FOREIGN KEY (assigned_by) REFERENCES users(user_id),
    INDEX idx_incident (incident_id),
    INDEX idx_assigned_to (assigned_to)
);

-- 10. ACTIVITY LOGS TABLE
CREATE TABLE activity_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    action_type VARCHAR(50),
    reference_id INT,
    reference_table VARCHAR(50),
    action_details TEXT,
    ip_address VARCHAR(45),
    action_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    INDEX idx_user (user_id),
    INDEX idx_action_date (action_date),
    INDEX idx_reference (reference_table, reference_id)
);

-- INSERT DEFAULT DATA

-- Insert Roles
INSERT INTO roles (role_name, description) VALUES
('Admin', 'System administrator with full access'),
('Investigator', 'Can manage and investigate incidents'),
('Staff', 'Can report incidents and view assigned cases'),
('Viewer', 'Can only view incidents');

-- Insert Departments
INSERT INTO departments (department_name, description) VALUES
('Security', 'Security Department'),
('Administration', 'Administration Department'),
('IT', 'Information Technology'),
('Human Resources', 'Human Resources'),
('Operations', 'Operations Department');

-- Insert Priority Levels
INSERT INTO priority_levels (level_name, priority_order) VALUES
('Low', 4),
('Medium', 3),
('High', 2),
('Critical', 1);

-- Insert Case Status
INSERT INTO case_status (status_name, description) VALUES
('Open', 'Incident newly reported and needs review'),
('Ongoing', 'Investigation in progress'),
('Resolved', 'Investigation completed with resolution'),
('Closed', 'Case closed and archived'),
('Archived', 'Old cases archived for reference');

-- Insert Incident Types
INSERT INTO incident_types (type_name, description) VALUES
('Theft', 'Loss or theft of property'),
('Vandalism', 'Damage to property'),
('Harassment', 'Harassment or bullying incident'),
('System Breach', 'Security breach or unauthorized access'),
('Safety Concern', 'Health and safety incident'),
('Policy Violation', 'Violation of organizational policy'),
('Other', 'Other incidents not categorized');

-- Create default Admin user (password: admin123 - CHANGE THIS!)
-- Password hash: password_hash('admin123')
INSERT INTO users (full_name, email, password, role_id, department_id, status, phone) VALUES
('System Administrator', 'admin@incidenteye.local', '$2y$10$YIjlrDflS8jxRQTd.3qqKuaSTMLdSbC1MjqTVRVjLVoVT2pZDQn5i', 1, 1, 'active', '+1-555-0100');
