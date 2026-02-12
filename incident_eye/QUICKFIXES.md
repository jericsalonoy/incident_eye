# ⚡ QUICK FIXES & VERIFICATION GUIDE

## 🚀 5-Minute Quick Fix Checklist

If auto-refresh is NOT working properly, follow these steps:

### Step 1: Clear Everything & Refresh
```
1. Press: Ctrl+Shift+Delete (Clear cache)
2. Select: "Cached images and files"
3. Click: "Clear data"
4. Go to: http://localhost/incident_eye/pages/incidents.php
5. Click any incident
6. Press: Ctrl+F5 (Hard refresh)
```

### Step 2: Check Browser Console
```
1. Press: F12 (Open Developer Tools)
2. Go to: "Console" tab
3. Look for red error messages
4. Try uploading evidence
5. Watch console for messages
6. Copy any error messages
```

### Step 3: Verify jQuery is Loaded
In browser console, type:
```javascript
jQuery
```
Should show: `function jQuery(selector, context) {`  
If error: jQuery didn't load - refresh page

### Step 4: Check API Endpoints Manually
In browser console, type:
```javascript
$.ajax({
    url: '../api/get-evidence.php',
    data: {incident_id: 1},
    success: function(r) { console.log('Success:', r); },
    error: function(e) { console.log('Error:', e); }
});
```

### Step 5: Check Database Connection
Check if file exists: `/logs/error_log.txt`
- If errors appear there, database has issues
- Share errors for debugging

---

## ✅ Verification Tests

### Test 1: Evidence Upload
```
Expected result: Updates in < 1 second
1. Click "Choose File"
2. Select a small image (JPG, PNG)
3. Click "Upload Evidence"
4. ✅ GREEN notification appears saying "Evidence uploaded"
5. ✅ Table updates INSTANTLY
6. ✅ No "Loading..." spinner for more than 1 second
```

**If this fails:**
- Check file is < 50MB
- Check file type is allowed
- Look at console (F12) for errors
- Check `/logs/error_log.txt`

### Test 2: Investigator Assignment
```
Expected result: Updates in < 1 second
1. Click "Assign Investigator"
2. Select an investigator from dropdown
3. Click "Assign"
4. ✅ GREEN notification appears saying "Assigned to: [Name]"
5. ✅ List updates INSTANTLY
6. ✅ Modal closes automatically
7. ✅ No "Loading..." spinner for more than 1 second
```

**If this fails:**
- Check dropdown has investigators (if empty, add them first)
- Look at console (F12) for errors
- Try refreshing page
- Check session is active (log out and in if needed)

### Test 3: Multiple Operations
```
Expected result: No conflicts or errors
1. Upload 3 files in quick succession
2. Assign 2 investigators at same time
3. ✅ All complete without errors
4. ✅ All show up correctly in their sections
5. ✅ No duplicate entries
```

### Test 4: Error Handling
```
Expected result: Clear error messages
1. Try uploading > 50MB file → Should show "File size exceeds 50MB"
2. Try invalid file type → Should show "File type not allowed"  
3. Upload same file twice → Should work both times
```

---

## 🔧 Exact Settings to Check

### File 1: `/includes/config.php`
Look for these lines - must be EXACTLY like this:
```php
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024); // 50 MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'docx', 'xlsx', 'txt', 'gif', 'mp4', 'mov']);
define('UPLOAD_DIR', __DIR__ . '/../uploads/evidence/');
```

### File 2: `/uploads/evidence/` Folder
Must exist and be writable:
1. Check folder exists: `/xampp/htdocs/incident_eye/uploads/evidence/`
2. If not, create it
3. Right-click → Properties → Security
4. Give read/write permissions to "SYSTEM"

### File 3: `/api/get-evidence.php`
Should have this at top:
```php
header('Content-Type: application/json');
error_reporting(E_ALL);
```

### File 4: `/api/get-assignments.php`
Should have this at top:
```php
header('Content-Type: application/json');
error_reporting(E_ALL);
```

---

## 🚨 Red Flags & Quick Fixes

| Problem | Red Flag | Quick Fix |
|---------|----------|----------|
| Nothing uploads | No green notification | Check file < 50MB |
| Very slow update | Spinner spins > 5 seconds | Hard refresh (Ctrl+F5) |
| "Unauthorized" error | Red notification after login | Log out, close browser, log in again |
| Modal won't close | Modal stays open on assign | Press Escape key or refresh |
| No dropdown options | "Choose..." is only option | Add investigators first |
| Old data shows | Data doesn't update after upload | Close browser tab, reopen |
| 404 errors in console | XHR shows 404 status | Check file paths are correct |
| Parse errors | Error in JSON parsing | Check API files aren't corrupted |

---

## 📊 Performance Expectations

### Good Performance
✅ Evidence upload → Green notification in < 1 second  
✅ Table updates → Instantly without fade  
✅ Assignment → Modal closes in < 1 second  
✅ No console errors (except normal logs)  
✅ Can do multiple operations without waiting  

### Bad Performance
❌ Upload takes > 3 seconds  
❌ "Loading..." spinner visible for > 2 seconds  
❌ Red error messages in notification  
❌ Table shows old data after upload  
❌ Console has red error messages  

---

## 🎯 Yes/No Quick Test

**Does evidence update automatically after upload?**
- [ ] YES - Everything working! ✅
- [ ] NO - Follow Test 1 above

**Does assignment update automatically?**
- [ ] YES - Everything working! ✅
- [ ] NO - Follow Test 2 above

**Do updates happen in < 1 second?**
- [ ] YES - Everything working! ✅
- [ ] NO - Go to PERFORMANCE_GUIDE.md

**Are notifications showing success messages?**
- [ ] YES - Everything working! ✅
- [ ] NO - Check console (F12)

**Can you do multiple uploads without errors?**
- [ ] YES - Everything working! ✅
- [ ] NO - Refresh page and try again

---

## 📱 Browser Compatibility

Tested and working on:
- ✅ Chrome (recommended)
- ✅ Firefox
- ✅ Safari
- ✅ Edge
- ✅ Mobile browsers

**If not working in one browser, try another.**

---

## 🔍 Step-by-Step Debug Session

If nothing is working:

```
1. Open browser console: F12
2. Clear errors: Click scroll/trash icon
3. Navigate to incident detail page
4. Check console shows: "IncidentEye Auto-Refresh Ready"
   ❌ If NOT showing: Page didn't load JavaScript
   - Solution: Refresh page, check no 404 errors
   
5. Try uploading small file
6. Check console for any messages
   ✅ If shows "Evidence updated: X items": SUCCESS!
   ❌ If shows error: Read error message carefully
   
7. Check Network tab: F12 → Network
8. Click "XHR" filter
9. Try uploading again
10. Watch for POST request to: ../api/upload-evidence.php
    ✅ If 200 response: Good
    ❌ If 404/500 response: API file issue
    
11. Click the XHR request
12. Go to "Response" tab
13. Should see JSON like: {"success": true, ...}
    ✅ If yes: Working
    ❌ If error message: API has issue
```

---

## 💬 What To Do If Still Not Working

1. **Check all Red Flags above** - Did any apply to you?
2. **Run Debug Session above** - What did you find?
3. **Check error_log.txt** - `/logs/error_log.txt`
4. **Verify database tables exist**:
   ```sql
   SHOW TABLES LIKE 'evidence';
   SHOW TABLES LIKE 'assignments';
   SHOW TABLES LIKE 'users';
   ```
   All three must exist!

5. **Verify incident has evidence**:
   ```sql
   SELECT * FROM evidence WHERE incident_id = 1;
   ```
   If empty, no evidence to show

6. **Verify investigators exist**:
   ```sql
   SELECT * FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Investigator');
   ```
   If empty, no one to assign!

---

## 🎉 SUCCESS LOOKS LIKE THIS:

### Evidence Upload
```
User: Clicks upload button
System: "⌛ Uploading..." spinner shows
Server: Saves file to disk
Database: Records file info
System: "✓ Evidence uploaded: photo.jpg" GREEN notification
Table: Updates INSTANTLY with new photo
Result: User sees new file in table within 1 second
```

### Investigator Assignment
```
User: Clicks "Assign Investigator"
Modal: Opens with dropdown
User: Selects "John Detective"
User: Clicks "Assign"
System: "⌛ Assigning..." spinner shows
Server: Creates assignment record
Database: Assignment saved
System: "✓ Assigned to: John Detective..." GREEN notification
List: Updates INSTANTLY with John's info
Modal: Closes automatically
Result: User sees new assignment within 1 second
```

---

**Everything should be FAST and ERROR-FREE!** ⚡

If not, follow the checklist steps above to find and fix the issue!

