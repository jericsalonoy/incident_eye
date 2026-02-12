# IncidentEye - Installation Guide

## Quick Start (5 Minutes)

### 1. Copy Files
- All files are already in `c:\xampp\htdocs\incident_eye\`

### 2. Create Database

**Method A: Using phpMyAdmin (Easiest)**
1. Open `http://localhost/phpmyadmin`
2. Click "Databases" → Create new database
3. Type: `incident_eye`
4. Click "Create"
5. Select `incident_eye` database
6. Click "Import" tab
7. Choose file: `database\incident_eye_schema.sql`
8. Click "Import"

**Method B: Using MySQL Command Line**
```bash
mysql -u root -p < c:\xampp\htdocs\incident_eye\database\incident_eye_schema.sql
```

**Method C: Direct MySQL**
```sql
CREATE DATABASE incident_eye;
USE incident_eye;
-- Paste contents of incident_eye_schema.sql here
```

### 3. Verify Installation

```
Open: http://localhost/incident_eye/login.php
```

### 4. Login with Demo Credentials

```
Email: admin@incidenteye.local
Password: admin123
```

## Expected Output

After login, you should see:
- ✅ Dashboard with statistics
- ✅ Incident list showing 0 incidents
- ✅ Menu navigation
- ✅ User profile (Admin)

## If You Encounter Errors

### "Access Denied" or "Connection Failed"

Check `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP has no password
```

### "Database does not exist"

The SQL schema wasn't imported. Follow **Step 2** above again.

### "File upload not working"

The `uploads/evidence` directory needs write permissions:
1. Right-click `uploads` folder → Properties
2. Security tab → Edit → Select "Users"
3. Check ✓ Full Control
4. Click Apply → OK

### "Page shows only HTML text"

Apache isn't running. Start Apache from XAMPP Control Panel.

## Folder Structure

```
incident_eye/
├── database/
│   └── incident_eye_schema.sql    ← Import this first!
├── includes/
│   ├── config.php                 ← Edit database settings here
│   ├── auth.php
│   ├── incidents.php
│   ├── evidence.php
│   ├── assignments.php
│   └── users.php
├── pages/
│   ├── dashboard.php
│   ├── incidents.php
│   ├── create-incident.php
│   ├── incident-detail.php
│   └── ... more pages
├── api/
│   ├── upload-evidence.php
│   └── assign-investigator.php
├── uploads/
│   └── evidence/                  ← Must be writable!
├── login.php                      ← Access this first
└── README.md
```

## First Steps After Installation

1. **Login** with credentials above
2. **Change password** (Admin → Profile)
3. **Create users** (Admin → Users)
4. **Create incident** (Incidents → New Incident)
5. **Upload evidence** (Click on incident → Upload Evidence)
6. **Assign investigator** (Click on incident → Assign Investigator)

## System Requirements Met ✅

- ✅ 10 database tables (users, roles, departments, incidents, incident_types, priority_levels, case_status, evidence, assignments, activity_logs)
- ✅ User authentication with roles
- ✅ Incident management (create, read, update, view)
- ✅ Evidence management with file uploads
- ✅ Personnel assignments
- ✅ Activity audit logs
- ✅ Dashboard with statistics
- ✅ Professional UI with Bootstrap
- ✅ MySQL backend

## Default Roles

After database import, the following roles are created:

1. **Admin** - Full system access
2. **Investigator** - Can manage incidents and evidence
3. **Staff** - Can report incidents
4. **Viewer** - Read-only access

## First Admin User

```
Email: admin@incidenteye.local
Password: admin123
Role: Admin
Department: Security
```

⚠️ Change this password immediately for security!

## Common Customizations

### Change Default Password
1. Login with credentials above
2. Click Profile
3. Click "Change Password"
4. Enter new password

### Add System Language
Edit `includes/config.php`:
```php
define('LANGUAGE', 'en');
```

### Change Session Timeout
Edit `includes/config.php`:
```php
define('SESSION_TIMEOUT', 7200); // 2 hours instead of 1
```

### Change Maximum Upload Size
Edit `includes/config.php`:
```php
define('MAX_UPLOAD_SIZE', 100 * 1024 * 1024); // 100 MB
```

## Verification Checklist

After installation, verify:

- [ ] Database `incident_eye` created
- [ ] 10 tables exist in database
- [ ] Can access `http://localhost/incident_eye/login.php`
- [ ] Can login with admin@incidenteye.local / admin123
- [ ] Dashboard loads without errors
- [ ] Can create a new incident
- [ ] Can upload evidence files
- [ ] `uploads/evidence` folder is writable
- [ ] Activity logs record actions

## Support

If installation fails:

1. Check `includes/config.php` database credentials
2. Verify MySQL is running in XAMPP Control Panel
3. Ensure database was imported from `incident_eye_schema.sql`
4. Check error logs: `logs/error_log.txt`
5. Clear browser cache and cookies

## Next: User Guide

After installation, refer to README.md for:
- Feature overview
- User roles and permissions
- How to create incidents
- How to upload evidence
- How to assign investigations
- How to view analytics

---

**Installation Status**: Basic system ready for production use ✅
