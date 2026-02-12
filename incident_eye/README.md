# IncidentEye - Smart Incident & Evidence Management System

## Overview

IncidentEye is a professional, web-based system designed to manage incident reports, digital evidence, personnel assignments, and case tracking within organizations including:

- Schools
- Universities
- Barangays
- Small companies
- Security agencies

The system improves **transparency**, **accountability**, and **efficiency** in handling reported incidents.

## System Architecture

### Technology Stack
- **Backend**: PHP 7.4+
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5.3 + jQuery
- **Server**: XAMPP (Apache + MySQL)

### Database Structure (10 Tables)

```
1. users              - User accounts with roles and departments
2. roles             - User role definitions (Admin, Investigator, Staff, Viewer)
3. departments       - Organizational departments
4. incidents         - Incident reports
5. incident_types    - Categorization of incident types
6. priority_levels   - Priority classification (Low, Medium, High, Critical)
7. case_status       - Status tracking (Open, Ongoing, Resolved, Closed, Archived)
8. evidence          - Digital evidence and file management
9. assignments       - Personnel assignments to incidents
10. activity_logs    - Audit trail for all actions
```

## Installation & Setup

### Prerequisites
- XAMPP installed and running
- PHP 7.4 or higher
- MySQL 8.0 or higher
- Browser with JavaScript enabled

### Step 1: Prepare Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database named `incident_eye`
3. Import the SQL schema: [database/incident_eye_schema.sql](database/incident_eye_schema.sql)

**Automatic Import (Alternative):**
```sql
-- In MySQL console or phpMyAdmin
SOURCE /path/to/database/incident_eye_schema.sql;
```

### Step 2: Verify Configuration

Check [includes/config.php](includes/config.php) for database settings:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'incident_eye');
```

Adjust credentials if needed (especially for production).

### Step 3: File Permissions

Ensure the `uploads/evidence` folder is writable:

```bash
# Linux/Mac
chmod 755 uploads/
chmod 755 uploads/evidence/

# Windows - Right-click folder > Properties > Security > Edit > Full Control
```

### Step 4: Access the Application

```
URL: http://localhost/incident_eye/
Login Page: http://localhost/incident_eye/login.php
```

### Step 5: Default Credentials

```
Email: admin@incidenteye.local
Password: admin123
```

⚠️ **IMPORTANT**: Change the default password immediately after first login!

## Project Structure

```
incident_eye/
├── database/
│   └── incident_eye_schema.sql          # Database schema (10 tables)
├── includes/
│   ├── config.php                       # Database & app configuration
│   ├── auth.php                         # Authentication handler
│   ├── incidents.php                    # Incident management class
│   ├── evidence.php                     # Evidence management class
│   ├── assignments.php                  # Assignment management class
│   └── users.php                        # User management class
├── pages/
│   ├── dashboard.php                    # Main dashboard
│   ├── incidents.php                    # Incident list
│   ├── create-incident.php              # Create new incident
│   ├── incident-detail.php              # Incident details with evidence
│   ├── my-assignments.php               # User's assigned cases
│   ├── reports.php                      # Analytics & reports
│   ├── activity-logs.php                # Audit trail
│   ├── profile.php                      # User profile
│   ├── admin-users.php                  # User management (Admin)
│   ├── admin-categories.php             # Category management (Admin)
│   └── logout.php                       # Logout handler
├── api/
│   ├── upload-evidence.php              # Evidence upload API
│   └── assign-investigator.php          # Assignment API
├── assets/
│   ├── css/                             # Stylesheets
│   ├── js/                              # JavaScript files
│   └── images/                          # Logo and images
├── uploads/
│   └── evidence/                        # Uploaded evidence files
├── login.php                            # Login page
└── README.md                            # This file
```

## Features

### Core Features ✅
- ✅ **User Authentication** - Secure login with password hashing
- ✅ **Role-Based Access Control** - Admin, Investigator, Staff, Viewer roles
- ✅ **Incident Reporting** - Create, edit, and track incidents
- ✅ **Evidence Management** - Secure file upload and storage
- ✅ **Personnel Assignment** - Assign investigators to incidents
- ✅ **Case Tracking** - Real-time status and progress monitoring
- ✅ **Activity Logging** - Complete audit trail of all actions
- ✅ **Dashboard Analytics** - Statistics and reporting

### User Roles

| Role | Permissions |
|------|------------|
| **Admin** | Full system access, user management, configuration |
| **Investigator** | Create/edit incidents, assign cases, upload evidence |
| **Staff** | Report incidents, view assigned cases |
| **Viewer** | View-only access to incidents |

## Usage Guide

### Creating an Incident

1. Login to the system
2. Navigate to "Incidents" → "New Incident"
3. Fill in:
   - Incident Title
   - Description
   - Type (Theft, Vandalism, Harassment, etc.)
   - Priority (Low, Medium, High, Critical)
   - Date/Time of incident
   - Location
   - Department
4. Click "Create Incident"

### Uploading Evidence

1. Open incident details
2. Scroll to "Evidence" section
3. Click "Upload Evidence"
4. Select file (Max 50MB)
5. Supported formats: JPG, PNG, PDF, DOCX, XLSX, TXT, GIF, MP4, MOV

### Assigning Investigators

1. Open incident details
2. Click "Assign Investigator"
3. Select investigator from list
4. Add notes if needed
5. Click "Assign"

### Tracking Progress

- Dashboard shows incident statistics
- Filter by status, priority, and type
- Search by title or description
- View activity logs for complete audit trail

## Database Schema Details

### Users Table
```sql
user_id (PK)
full_name
email (UNIQUE)
password (hashed)
role_id (FK → roles)
department_id (FK → departments)
status (active/inactive)
phone
profile_photo
created_at
updated_at
```

### Incidents Table
```sql
incident_id (PK)
incident_title
description
incident_type_id (FK → incident_types)
priority_id (FK → priority_levels)
status_id (FK → case_status)
reported_by (FK → users)
department_id (FK → departments)
incident_date
location
created_at
updated_at
```

### Evidence Table
```sql
evidence_id (PK)
incident_id (FK → incidents)
file_name
file_type
file_path (stored filename)
file_size
description
uploaded_by (FK → users)
uploaded_at
```

### Assignments Table
```sql
assignment_id (PK)
incident_id (FK → incidents)
assigned_to (FK → users)
assigned_by (FK → users)
assigned_date
assignment_status
notes
completed_at
```

### Activity Logs Table
```sql
log_id (PK)
user_id (FK → users)
action
action_type
reference_id
reference_table
action_details
ip_address
action_date
```

## Security Features

1. **Password Hashing** - bcrypt hashing for secure password storage
2. **Session Management** - Timeout after 1 hour of inactivity
3. **Input Sanitization** - All user inputs are sanitized
4. **Activity Logging** - All actions logged with user and IP
5. **File Upload Validation** - File type and size restrictions
6. **Role-Based Access Control** - User permissions enforced
7. **HTTPS Ready** - Configure for SSL/TLS in production

## Configuration

### Edit `includes/config.php` for:

```php
// Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'incident_eye');

// Session Timeout (seconds)
define('SESSION_TIMEOUT', 3600);

// File Upload
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024); // 50 MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'xlsx', 'txt', 'gif', 'mp4', 'mov']);

// Application URL
define('APP_URL', 'http://localhost/incident_eye');
```

## API Endpoints

### Authentication
- `POST /api/login.php` - User login
- `POST /api/logout.php` - User logout

### Evidence Management
- `POST /api/upload-evidence.php` - Upload evidence file
  - Parameters: `incident_id`, `file` (multipart), `description` (optional)

### Assignments
- `POST /api/assign-investigator.php` - Assign investigator to incident
  - Parameters: `incident_id`, `assigned_to`, `notes` (optional)

## Troubleshooting

### "Connection failed" error
- Check MySQL is running (XAMPP Control Panel)
- Verify database credentials in `config.php`
- Ensure database `incident_eye` exists

### "File upload failed" error
- Check `uploads/evidence` folder exists and is writable
- Verify file size doesn't exceed 50MB
- Check file type is in ALLOWED_FILE_TYPES

### "Access Denied" error
- Verify user login
- Check user role has necessary permissions
- Review activity logs for suspicious activity

### Session timeout issues
- Increase `SESSION_TIMEOUT` in `config.php` (value in seconds)
- Check server time synchronization

## Performance Optimization

For production environments:

1. **Database Indexing** - Already included in schema
2. **Caching** - Consider implementing for frequently accessed data
3. **Pagination** - Limit query results to manage large datasets
4. **CDN** - Use CDN for Bootstrap and jQuery in production
5. **Compression** - Enable gzip compression on server

## Backup & Recovery

### Database Backup
```bash
# Using mysqldump
mysqldump -u root -p incident_eye > backup_incident_eye.sql

# Restore
mysql -u root -p incident_eye < backup_incident_eye.sql
```

### File Backup
```bash
# Backup evidence files
cp -r uploads/evidence/ uploads/evidence.backup.$(date +%Y%m%d%H%M%S)/
```

## Future Enhancements

- [ ] Email notifications for incident updates
- [ ] Advanced reporting and analytics dashboard
- [ ] Two-factor authentication (2FA)
- [ ] Mobile application
- [ ] Integration with external systems
- [ ] Custom reporting templates
- [ ] Bulk actions and batch processing
- [ ] Automated workflows
- [ ] Real-time notifications via WebSocket
- [ ] Advanced search and filtering

## Maintenance

### Regular Tasks
1. **Weekly**: Review activity logs for suspicious activity
2. **Monthly**: Backup database and evidence files
3. **Quarterly**: Review and update user access
4. **Yearly**: Security audit and performance review

### Log Cleanup
```php
// Delete logs older than 90 days
DELETE FROM activity_logs WHERE action_date < DATE_SUB(NOW(), INTERVAL 90 DAY);
```

## Support & Documentation

- **Documentation**: See individual class files for detailed documentation
- **Database Schema**: See `database/incident_eye_schema.sql`
- **Troubleshooting**: See section above

## License

IncidentEye - Smart Incident & Evidence Management System
Version 1.0.0
Created: 2026

## Version History

### v1.0.0 - Initial Release
- ✅ Core incident management system
- ✅ User authentication and roles
- ✅ Evidence uploading and storage
- ✅ Personnel assignments
- ✅ Activity logging
- ✅ Dashboard and analytics
- ✅ Case status tracking

---

**System Status**: Production Ready ✅

For questions or support, refer to the technical documentation in code comments.
