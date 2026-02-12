# IncidentEye - Developer Documentation

## Project Architecture

```
IncidentEye/
├── Database Tier
│   └── MySQL 8.0+ (10 normalized tables)
├── Business Logic Tier
│   ├── PHP Classes (Auth, Incident, Evidence, Assignment, User)
│   └── API Endpoints (AJAX handlers)
└── Presentation Tier
    ├── Bootstrap 5.3 UI
    ├── jQuery AJAX
    └── Responsive Pages
```

## Code Organization

### Include Files (`includes/`)

#### config.php
- Database connection setup
- Application constants
- Session configuration
- Helper functions
- Error handling

**Key Functions:**
```php
sanitize($data)              // Escapes user input
is_logged_in()               // Checks session
check_permission($role)      // Enforces access control
log_activity(...)            // Records actions
redirect($url)               // Redirects user
```

#### auth.php
- Authentication class
- Login/logout handling
- Password verification
- Session management

**Class: Auth**
```php
Auth::register(...)          // Create new user
Auth::login(...)             // User login
Auth::logout()               // User logout
Auth::check_session()        // Validate session
```

#### incidents.php
- Incident management class
- CRUD operations
- Statistics generation
- Search and filter

**Class: Incident**
```php
Incident::create_incident(...)    // Create case
Incident::get_incidents(...)      // List with filters
Incident::get_incident(...)       // Get single
Incident::update_incident(...)    // Edit status/priority
Incident::get_statistics()        // Dashboard stats
```

#### evidence.php
- File upload handling
- Evidence storage
- File validation
- Download management

**Class: Evidence**
```php
Evidence::upload_evidence(...)    // Upload file
Evidence::get_incident_evidence() // List files
Evidence::delete_evidence(...)    // Remove file
```

#### assignments.php
- Personnel assignment
- Case assignment tracking
- Assignment completion

**Class: Assignment**
```php
Assignment::assign_incident(...)        // Assign investigator
Assignment::get_user_assignments(...)   // User's cases
Assignment::get_incident_assignments(...) // Case assignments
Assignment::complete_assignment(...)    // Mark done
```

#### users.php
- User management
- Profile updates
- Password changes
- Role queries

**Class: User**
```php
User::get_all_users(...)      // List users
User::get_user(...)           // Get single
User::update_profile(...)     // Edit profile
User::change_password(...)    // Change pwd
User::get_users_by_role(...)  // Filter by role
```

## Database Schema Details

### users
```sql
user_id (PK, AUTO_INCREMENT)
full_name (VARCHAR 100)
email (UNIQUE, VARCHAR 100)
password (VARCHAR 255, bcrypt hashed)
role_id (FK → roles)
department_id (FK → departments)
status (VARCHAR 20, default: 'active')
phone (VARCHAR 20)
profile_photo (VARCHAR 255)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)

Indexes:
- PRIMARY KEY (user_id)
- UNIQUE (email)
- FOREIGN KEY (role_id)
- FOREIGN KEY (department_id)
```

### incidents
```sql
incident_id (PK, AUTO_INCREMENT)
incident_title (VARCHAR 255)
description (LONGTEXT)
incident_type_id (FK → incident_types)
priority_id (FK → priority_levels)
status_id (FK → case_status)
reported_by (FK → users)
department_id (FK → departments)
incident_date (DATETIME)
location (VARCHAR 255)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)

Indexes:
- PRIMARY KEY (incident_id)
- INDEX (status_id)
- INDEX (priority_id)
- INDEX (department_id)
- FOREIGN KEYS (3x)
```

### evidence
```sql
evidence_id (PK, AUTO_INCREMENT)
incident_id (FK → incidents, CASCADE DELETE)
file_name (VARCHAR 255)
file_type (VARCHAR 50)
file_path (VARCHAR 500, unique filename)
file_size (BIGINT)
description (TEXT)
uploaded_by (FK → users)
uploaded_at (TIMESTAMP)

Indexes:
- PRIMARY KEY (evidence_id)
- INDEX (incident_id)
- FOREIGN KEYS (2x)
```

### assignments
```sql
assignment_id (PK, AUTO_INCREMENT)
incident_id (FK → incidents, CASCADE DELETE)
assigned_to (FK → users)
assigned_by (FK → users)
assigned_date (TIMESTAMP)
assignment_status (VARCHAR 50, 'active'/'completed')
notes (TEXT)
completed_at (TIMESTAMP)

Indexes:
- PRIMARY KEY (assignment_id)
- INDEX (incident_id)
- INDEX (assigned_to)
- FOREIGN KEYS (3x)
```

### activity_logs
```sql
log_id (PK, AUTO_INCREMENT)
user_id (FK → users)
action (VARCHAR 100, 'LOGIN', 'CREATE_INCIDENT', etc.)
action_type (VARCHAR 50, 'auth', 'incident', 'evidence')
reference_id (INT, ID of related record)
reference_table (VARCHAR 50, table name)
action_details (TEXT)
ip_address (VARCHAR 45, IPv6 support)
action_date (TIMESTAMP)

Indexes:
- PRIMARY KEY (log_id)
- INDEX (user_id)
- INDEX (action_date)
- INDEX (reference_table, reference_id)
```

## Frontend Architecture

### Page Structure

Each page follows this pattern:
```php
<?php
// 1. Include config
require_once '../includes/config.php';

// 2. Check authentication
if (!is_logged_in()) {
    redirect(APP_URL . '/login.php');
}

// 3. Include required classes
require_once '../includes/incidents.php';

// 4. Process form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle POST data
}

// 5. Fetch data
$data = $class->method(...);

// 6. Output HTML
?>
<!DOCTYPE html>
<!-- Bootstrap + jQuery -->
<!-- Display data -->
```

### Bootstrap Components Used

- **Navbar/Sidebar**: Navigation
- **Cards**: Content sections
- **Tables**: Data lists
- **Buttons**: Actions
- **Forms**: Input collection
- **Modals**: Dialogs
- **Alerts**: Messages
- **Badges**: Status indicators

### jQuery Usage

- AJAX form submissions
- Dynamic file uploads
- Modal dialogs
- Form validation ready

## API Endpoints

### `/api/upload-evidence.php`

**Method**: POST  
**Parameters**:
- `incident_id` (required) - Which incident
- `file` (required) - Multipart file
- `description` (optional) - File description

**Response**:
```json
{
    "success": true/false,
    "evidence_id": 123,
    "message": "File uploaded successfully"
}
```

**Process**:
1. Validate user is logged in
2. Validate incident exists
3. Check file size (< 50MB)
4. Validate file type
5. Generate unique filename
6. Move file to uploads/evidence/
7. Insert database record
8. Log activity

### `/api/assign-investigator.php`

**Method**: POST  
**Parameters**:
- `incident_id` (required)
- `assigned_to` (required) - User ID
- `notes` (optional)

**Response**:
```json
{
    "success": true/false,
    "assignment_id": 456,
    "message": "Incident assigned successfully"
}
```

**Process**:
1. Validate user is logged in
2. Check user role (Admin/Investigator only)
3. Validate incident exists
4. Validate user exists
5. Insert assignment record
6. Log activity
7. Return JSON response

## Security Implementation

### Password Hashing
```php
// Hash password
$hashed = password_hash($password, PASSWORD_BCRYPT);

// Verify password
password_verify($password, $hashed_from_db);
```

### Input Validation
```php
// Sanitize function
$safe = sanitize($user_input);  // Escapes for SQL

// Type casting
$id = (int)$_GET['id'];         // Ensure integer

// Whitelist checking
if (!in_array($value, $allowed)) {
    die('Invalid value');
}
```

### Session Management
```php
// Session start with security options
session_set_cookie_params([
    'lifetime' => 3600,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Session timeout check
if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
    $auth->logout();
}
```

### Access Control
```php
// Role checking
if ($_SESSION['role'] !== 'Admin' && 
    $_SESSION['role'] !== 'Investigator') {
    die("Access Denied");
}

// Check permission function
check_permission('Admin');  // Dies if not Admin
```

## File Upload Flow

```
User selects file
    ↓
JavaScript AJAX sends to upload-evidence.php
    ↓
Validate user logged in
    ↓
Validate incident exists
    ↓
Validate file size (< 50MB)
    ↓
Validate file type (whitelist)
    ↓
Generate unique filename (uniqid + timestamp + ext)
    ↓
Move uploaded file to uploads/evidence/
    ↓
Insert database record in evidence table
    ↓
Log activity in activity_logs
    ↓
Return JSON response
    ↓
JavaScript updates UI if success
    ↓
File available for download
```

## Database Query Patterns

### SELECT with JOINs
```php
$query = "SELECT i.*, it.type_name, u.full_name 
          FROM incidents i 
          JOIN incident_types it ON i.incident_type_id = it.incident_type_id
          JOIN users u ON i.reported_by = u.user_id
          WHERE i.status_id = 1";

$result = $conn->query($query);
$incidents = $result->fetch_all(MYSQLI_ASSOC);
```

### Filtering
```php
$query = "SELECT * FROM incidents WHERE 1=1";

if (!empty($filters['status'])) {
    $status = sanitize($filters['status']);
    $query .= " AND status_id = '$status'";
}

if (!empty($filters['search'])) {
    $search = sanitize($filters['search']);
    $query .= " AND title LIKE '%$search%'";
}
```

### Aggregation
```php
// GROUP BY for statistics
$query = "SELECT status_name, COUNT(*) as count
          FROM incidents i
          JOIN case_status cs ON i.status_id = cs.status_id
          GROUP BY i.status_id";
```

### Activity Logging
```php
log_activity(
    'CREATE_INCIDENT',           // action
    'incident',                  // action_type
    $incident_id,                // reference_id
    'incidents',                 // reference_table
    'Incident: ' . $title        // details
);
```

## Error Handling

### Database Errors
```php
if (!$result) {
    error_log("Query failed: " . $conn->error);
    return ['success' => false, 'message' => 'Database error'];
}
```

### File Upload Errors
```php
if ($file['size'] > MAX_UPLOAD_SIZE) {
    return ['success' => false, 'message' => 'File too large'];
}

if (!in_array($ext, ALLOWED_FILE_TYPES)) {
    return ['success' => false, 'message' => 'File type not allowed'];
}
```

### Access Control Errors
```php
if (!is_logged_in()) {
    redirect(APP_URL . '/login.php');
}

if ($_SESSION['role'] !== 'Admin') {
    header("HTTP/1.0 403 Forbidden");
    die("Access Denied");
}
```

## Development Best Practices Followed

1. **Separation of Concerns** - Classes separate business logic
2. **DRY Principle** - Reusable functions and classes
3. **Input Validation** - All user inputs sanitized
4. **SQL Injection Prevention** - Escaping implemented
5. **XSS Prevention** - htmlspecialchars() on output
6. **Error Logging** - Errors logged, not displayed
7. **Configuration Centralization** - config.php
8. **Consistent Naming** - Descriptive variable/function names
9. **Code Comments** - Functions documented
10. **Security First** - bcrypt, sessions, logging

## Extending the System

### Adding a New Feature

1. **Create database table/columns**
   - Add to incident_eye_schema.sql
   - Run migration

2. **Create class in includes/**
   - Follow existing pattern
   - Implement CRUD methods

3. **Create API endpoint**
   - File in api/ folder
   - Return JSON responses

4. **Create frontend page**
   - Add to pages/ folder
   - Include sidebar
   - Use Bootstrap components

5. **Add menu link**
   - Update sidebar in layout
   - Add role-based visibility

### Adding a New Page

```php
<?php
// 1. Setup
require_once '../includes/config.php';
if (!is_logged_in()) redirect(APP_URL . '/login.php');

// 2. Include classes
require_once '../includes/incidents.php';

// 3. Get data
$incident = new Incident($conn);
$data = $incident->get_incidents();

// 4. Return HTML
?>
<!DOCTYPE html>
<html>
<head>
    <title>Page Title - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Include sidebar -->
    <?php include 'sidebar.php'; ?>
    
    <!-- Page content here -->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

## Testing

### Manual Testing Checklist

- [ ] Login with admin credentials
- [ ] Create incident
- [ ] Upload evidence
- [ ] Assign investigator
- [ ] Change incident status
- [ ] View dashboard statistics
- [ ] Logout and login again
- [ ] Check activity logs
- [ ] Test different user roles
- [ ] Test file upload validation

### Database Testing

```sql
-- Check table structure
DESC incidents;

-- Count records
SELECT COUNT(*) FROM incidents;

-- Check relationships
SELECT * FROM incidents i
JOIN incident_types it ON i.incident_type_id = it.incident_type_id;

-- Check activity logs
SELECT * FROM activity_logs ORDER BY action_date DESC LIMIT 10;
```

## Performance Optimization Tips

1. **Database**: Queries use indexed columns
2. **Pages**: Limit results with LIMIT clause
3. **Assets**: CDN for Bootstrap, jQuery, Font Awesome
4. **Sessions**: Automatic timeout after 1 hour
5. **Caching**: Ready for implementation

## Troubleshooting Common Issues

### 404 Page Not Found
- Check file path spelling
- Verify file exists in pages/
- Check URL format in browser

### Blank White Page
- Check error_log.txt in logs/
- Verify PHP syntax
- Check database connection

### Database Connection Error
- Verify credentials in config.php
- Check MySQL is running
- Check database name exists

### File Upload Not Working
- Check uploads/evidence directory exists
- Verify directory is writable
- Check file size < 50MB
- Check file type in ALLOWED_FILE_TYPES

---

## Additional Resources

- `README.md` - User documentation
- `FEATURES.md` - Feature list
- `INSTALLATION.md` - Setup guide
- Code comments - Inline documentation
- `database/incident_eye_schema.sql` - Database schema

---

**Last Updated**: February 2026  
**Version**: 1.0.0
