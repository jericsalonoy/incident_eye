# IncidentEye Configuration Reference

## Database Configuration

```php
// Default Configuration (localhost)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'incident_eye');
```

## Application Settings

```php
// Application Information
define('APP_NAME', 'IncidentEye');
define('APP_TITLE', 'Smart Incident & Evidence Management System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/incident_eye');
```

## Security Settings

```php
// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// File Upload Restrictions
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024); // 50 MB
define('ALLOWED_FILE_TYPES', [
    'jpg', 'jpeg', 'png', 'pdf', 'docx', 
    'xlsx', 'txt', 'gif', 'mp4', 'mov'
]);
```

## Directory Settings

```php
// Upload Directory
define('UPLOAD_DIR', __DIR__ . '/../uploads/evidence/');

// Log Directory
define('LOG_DIR', __DIR__ . '/../logs/');
```

## Environment-Specific Configuration

### Development
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_URL', 'http://localhost/incident_eye');
ini_set('display_errors', 0);
```

### Production
```php
define('DB_HOST', 'prod-db-server');
define('DB_USER', 'incident_eye_user');
define('DB_PASS', 'strong_password_here');
define('APP_URL', 'https://incidenteye.yourorganization.com');
ini_set('display_errors', 0);
ini_set('log_errors', 1);
```

## Optional Customizations

### Change Session Timeout
```php
// Increase to 2 hours
define('SESSION_TIMEOUT', 7200);

// Increase to 30 minutes
define('SESSION_TIMEOUT', 1800);
```

### Change Maximum Upload Size
```php
// Allow 100 MB
define('MAX_UPLOAD_SIZE', 100 * 1024 * 1024);

// Allow 200 MB
define('MAX_UPLOAD_SIZE', 200 * 1024 * 1024);
```

### Add More File Types
```php
define('ALLOWED_FILE_TYPES', [
    'jpg', 'jpeg', 'png', 'pdf', 'docx', 
    'xlsx', 'txt', 'gif', 'mp4', 'mov',
    'zip', 'rar', 'doc', 'xls'  // Additional types
]);
```

### Disable Error Display (Important for Production)
```php
error_reporting(E_ALL);
ini_set('display_errors', 0);  // Don't show errors to users
ini_set('log_errors', 1);       // Log errors to file
ini_set('error_log', LOG_DIR . 'error_log.txt');
```

## MySQL Connection Settings

### Local XAMPP
```
Host: localhost
Port: 3306 (default)
User: root
Password: (empty)
Database: incident_eye
```

### Remote Server
```
Host: your-remote-host
Port: 3306 (or custom)
User: incident_eye_user
Password: your_secure_password
Database: incident_eye
```

## File Paths

```
Database Schema: database/incident_eye_schema.sql
Config File: includes/config.php
Upload Directory: uploads/evidence/
Log Directory: logs/
```

## Default Admin Account

```
Email: admin@incidenteye.local
Password: admin123
Role: Admin
Department: Security

⚠️ IMPORTANT: Change this password immediately after first login
```

## Recommended Production Checklist

- [ ] Change database password
- [ ] Change admin password
- [ ] Set APP_URL to production URL
- [ ] Enable HTTPS (set secure in cookie params)
- [ ] Configure backup schedule
- [ ] Set up log rotation
- [ ] Configure firewall rules
- [ ] Set up database backups
- [ ] Test file upload limits
- [ ] Review and update file type restrictions
- [ ] Test session timeout functionality
- [ ] Configure error logging
- [ ] Set up database replication (if applicable)
- [ ] Test disaster recovery procedures

## Performance Tuning

### MySQL Configuration
```
# For better performance with large datasets
max_connections = 100
innodb_buffer_pool_size = 512M
innodb_log_file_size = 256M
query_cache_size = 32M
```

### PHP Configuration
```php
// Increase max upload size in php.ini
upload_max_filesize = 100M
post_max_size = 100M
max_execution_time = 300
memory_limit = 256M
```

### Apache Configuration
```apache
# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml
    AddOutputFilterByType DEFLATE text/css text/javascript
</IfModule>

# Enable caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresDefault "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
</IfModule>
```

## Backup Configuration

### Daily Database Backup
```bash
#!/bin/bash
DATE=$(date +%Y%m%d)
mysqldump -u root -p incident_eye > /backup/incident_eye_$DATE.sql
```

### Setup Automated Backups
```bash
# Add to crontab
0 2 * * * /path/to/backup_script.sh
```

---

**Refer to this file for configuration reference.**

For installation instructions, see **INSTALLATION.md**  
For quick start, see **QUICK_START.md**  
For complete documentation, see **README.md**
