# IncidentEye - Quick Start Guide (5 Minutes)

## 🚀 Get Running in 5 Minutes

### Step 1: Start XAMPP (1 minute)

1. Open **XAMPP Control Panel**
2. Click **Start** next to Apache
3. Click **Start** next to MySQL
4. Wait for green indicators

### Step 2: Create Database (2 minutes)

1. Open browser: `http://localhost/phpmyadmin`
2. Left panel → Click **New**
3. Type database name: `incident_eye`
4. Click **Create**
5. Select `incident_eye` from left panel
6. Click **Import** tab
7. Choose file: `incident_eye\database\incident_eye_schema.sql`
8. Click **Import** → Wait for "Import completed" message

### Step 3: Access Application (1 minute)

```
URL: http://localhost/incident_eye
```

### Step 4: Login (1 minute)

```
Email: admin@incidenteye.local
Password: admin123
```

✅ **Done!** You should see the dashboard.

---

## 📋 What You Can Do Now

### 1. Create an Incident (1 min)
```
Dashboard → Incidents → New Incident
├─ Fill title, description
├─ Select type, priority, date
├─ Click Create Incident
```

### 2. Upload Evidence (1 min)
```
Dashboard → Incidents → Click incident
├─ Scroll to Evidence section
├─ Upload file (JPG, PDF, etc.)
├─ Download anytime
```

### 3. Assign Investigator (1 min)
```
Dashboard → Incidents → Click incident
├─ Click "Assign Investigator"
├─ Select person from list
├─ Add notes (optional)
├─ Click Assign
```

### 4. Track Progress
```
Dashboard → See statistics
├─ Total incidents
├─ Open cases
├─ Incidents by priority
├─ Incidents by type
```

---

## 🔑 Default Login

- **Email**: admin@incidenteye.local
- **Password**: admin123

⚠️ Change this password after first login!

---

## 📁 Important Files

| File | Purpose |
|------|---------|
| `database/incident_eye_schema.sql` | Database schema - Import first! |
| `includes/config.php` | Database settings - Edit if needed |
| `login.php` | Login page |
| `pages/dashboard.php` | Main dashboard |
| `README.md` | Full documentation |

---

## ❌ If Something Goes Wrong

### Error: "Connection Failed"
→ Make sure MySQL is started in XAMPP Control Panel

### Error: "Database Does Not Exist"  
→ Re-import `incident_eye_schema.sql` in phpMyAdmin

### Error: "File Upload Failed"  
→ Right-click `uploads` folder → Properties → Security → Full Control

### Error: Only HTML Shows (No Styling)
→ Stop Apache, then start Apache again in XAMPP Control Panel

### Can't Login
→ Make sure phpMyAdmin shows tables in `incident_eye` database

---

## 🎯 Next Steps

After initial setup:

1. **Change Admin Password**
   - Click Profile (top-right)
   - Click "Change Password"
   - Enter new password

2. **Create More Users**
   - Admin → Users
   - Add department staff, investigators
   - Assign appropriate roles

3. **Start Using**
   - Create incidents
   - Upload evidence  
   - Assign investigators
   - Track cases

---

## 📊 Default Data Loaded

After importing database, you get:

### Roles (4)
- Admin
- Investigator  
- Staff
- Viewer

### Departments (5)
- Security
- Administration
- IT
- Human Resources
- Operations

### Incident Types (7)
- Theft
- Vandalism
- Harassment
- System Breach
- Safety Concern
- Policy Violation
- Other

### Priority Levels (4)
- Low
- Medium
- High
- Critical

### Case Status (5)
- Open
- Ongoing
- Resolved
- Closed
- Archived

---

## ✨ Features Overview

✅ User authentication with passwords  
✅ 4 different user roles  
✅ Create and report incidents  
✅ Upload evidence files  
✅ Assign investigators  
✅ Track case status  
✅ Activity logging  
✅ Dashboard statistics  
✅ Responsive design  
✅ Professional interface

---

## 🔐 Security

- Passwords are hashed and secure
- Sessions expire after 1 hour
- All actions are logged
- File uploads are validated
- Role-based access control

---

## 🆘 Need Full Documentation?

See these files:
- `README.md` - Complete feature documentation
- `INSTALLATION.md` - Detailed setup guide
- `FEATURES.md` - All features explained
- Code comments in `includes/*.php`

---

## 🎓 Common Tasks

### Create a New Incident
```
1. Click Incidents menu
2. Click New Incident button
3. Fill form details
4. Click Create Incident
```

### Upload Evidence
```
1. Open incident details
2. Scroll to Evidence section
3. Click Choose File
4. Select JPG, PDF, etc.
5. Click Upload Evidence
```

### Assign an Investigator
```
1. Open incident details
2. Click Assign Investigator button
3. Pick person from dropdown
4. Add notes if needed
5. Click Assign
```

### View Dashboard Stats
```
1. Click Dashboard menu
2. See:
   - Total incidents
   - Open cases
   - Ongoing cases
   - Resolved cases
   - By type/priority
```

---

## 📱 System Requirements

✅ Windows, Mac, or Linux
✅ XAMPP installed
✅ Modern web browser
✅ Internet connection (for CDN libraries)

---

## 💡 Pro Tips

1. **Fast Search**: Use search box to find incidents
2. **Filter Cases**: Filter by status, priority, or department
3. **Download Evidence**: Click Download button on evidence files
4. **Check Activity**: View who did what in Activity Logs
5. **Monitor Dashboard**: Keep stats updated and visible

---

**Status**: ✅ Ready to use

Enjoy using IncidentEye! 🎉
