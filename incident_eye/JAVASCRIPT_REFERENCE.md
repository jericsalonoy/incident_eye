# 📖 JavaScript Functions Reference - Auto-Refresh Feature

## Overview

This document explains all the JavaScript functions added to `pages/incident-detail.php` for the professional auto-refresh feature.

---

## Core Functions

### 1. `showNotification(message, type, duration)`

**Purpose:** Display professional toast notifications

**Parameters:**
- `message` (string) - Notification text to display
- `type` (string) - 'success' (green) or 'danger' (red), default: 'success'
- `duration` (number) - Time in milliseconds before auto-dismiss, default: 4000

**Example:**
```javascript
showNotification('Evidence uploaded successfully!', 'success');
showNotification('Upload failed. Please try again.', 'danger');
```

**What it does:**
1. Creates notification container if doesn't exist
2. Chooses icon based on type (✓ or ✗)
3. Chooses background color (green or red)
4. Appends notification to page
5. Auto-dismisses after specified time
6. Removes notification from DOM

**HTML Generated:**
```html
<div id="notificationContainer">
  <div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle"></i> Message text here
    <button class="btn-close" data-bs-dismiss="alert"></button>
  </div>
</div>
```

**Styling:** Custom `custom-alert` class with smooth slide-in animation

---

### 2. `updateEvidenceList()`

**Purpose:** Fetch and update the evidence table without page reload

**Parameters:** None (uses global `incidentId`)

**Example:**
```javascript
updateEvidenceList(); // Refreshes evidence table
```

**What it does:**
1. Makes AJAX GET request to `/api/get-evidence.php`
2. Passes `incident_id` as query parameter
3. Fades out current evidence table (200ms)
4. Inserts new HTML from server
5. Fades in updated table (300ms)
6. Adds animation class to new rows
7. Handles errors gracefully

**AJAX Details:**
```javascript
$.ajax({
    url: '../api/get-evidence.php',
    type: 'GET',
    data: { incident_id: incidentId },
    success: function(response) {
        // Parse JSON and update #evidenceTableContainer
    },
    error: function() {
        // Show error notification
    }
});
```

**Animation:**
- Fade out: 200ms (opacity 1 → 0)
- Fade in: 300ms (opacity 0 → 1)
- Slide-in: CSS animation on new rows

---

### 3. `updateAssignmentsList()`

**Purpose:** Fetch and update the assignments section without page reload

**Parameters:** None (uses global `incidentId`)

**Example:**
```javascript
updateAssignmentsList(); // Refreshes assignments list
```

**What it does:**
1. Makes AJAX GET request to `/api/get-assignments.php`
2. Passes `incident_id` as query parameter
3. Fades out current assignments (200ms)
4. Inserts new HTML from server
5. Fades in updated list (300ms)
6. Adds animation class to new items
7. Handles errors gracefully

**Very similar to updateEvidenceList()** but targets different endpoint and container

---

## Form Handlers

### 4. Upload Evidence Form Handler

**Trigger:** `$('#uploadForm').on('submit', function(e) { ... })`

**What it does:**

```javascript
// Step 1: Prevent default form submission (no page reload)
e.preventDefault();

// Step 2: Get button reference for loading state
const $btn = $('#uploadBtn');
const fileName = file.val().split('\\').pop(); // Get filename

// Step 3: Validate file size
const fileSize = $file[0].files[0].size / (1024 * 1024);
if (fileSize > 50) {
    showNotification('File size exceeds 50MB limit', 'danger');
    return;
}

// Step 4: Create FormData
let formData = new FormData(this);

// Step 5: Show loading state on button
$btn.prop('disabled', true);
$btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Uploading...');

// Step 6: Upload via AJAX
$.ajax({
    url: '../api/upload-evidence.php',
    type: 'POST',
    data: formData,
    processData: false,      // Don't process FormData
    contentType: false,      // Let browser set content-type
    success: function(response) {
        let result = JSON.parse(response);
        if (result.success) {
            showNotification('✓ Evidence uploaded: ' + fileName, 'success');
            $('#uploadForm')[0].reset();        // Reset form
            updateEvidenceList();                // Refresh table
        } else {
            showNotification('✗ Error: ' + result.message, 'danger');
        }
    },
    complete: function() {
        // Step 7: Restore button state
        $btn.prop('disabled', false);
        $btn.html(originalHTML);
    }
});
```

**Key Features:**
- ✅ File size validation (max 50MB)
- ✅ Loading state on button
- ✅ FormData for file upload
- ✅ Automatic evidence list refresh
- ✅ Form reset after success
- ✅ Professional error handling

---

### 5. Assign Investigator Form Handler

**Trigger:** `$('#assignForm').on('submit', function(e) { ... })`

**What it does:**

```javascript
e.preventDefault();

// Get investigator name for notification
const investigatorName = $('#assigned_to option:selected').text();

// Serialize form data (not file upload, so no FormData needed)
let formData = $(this).serialize();

// Show loading state
$btn.prop('disabled', true);
$btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Assigning...');

// Send assignment
$.ajax({
    url: '../api/assign-investigator.php',
    type: 'POST',
    data: formData,
    success: function(response) {
        let result = JSON.parse(response);
        if (result.success) {
            showNotification('✓ Assigned to: ' + investigatorName, 'success');
            $('#assignForm')[0].reset();    // Reset form
            $('#assignModal').modal('hide'); // Close modal
            updateAssignmentsList();         // Refresh assignments
        } else {
            showNotification('✗ Error: ' + result.message, 'danger');
        }
    },
    complete: function() {
        // Restore button state
        $btn.prop('disabled', false);
        $btn.html(originalHTML);
    }
});
```

**Key Features:**
- ✅ Automatic modal close on success
- ✅ Form reset after success
- ✅ Loading state during assignment
- ✅ Automatic assignments list refresh
- ✅ Beautiful success notification with investigator name

---

## Modal Event Handlers

### 6. Modal Close Handler

**Trigger:** `$('#assignModal').on('hidden.bs.modal', function() { ... })`

**What it does:**
```javascript
// Reset form when modal is closed
// This clears any open selections
$('#assignForm')[0].reset();
```

**Why:** Ensures form is clean next time modal opens

---

## Form Input Feedback

### 7. File Input Change Handler

**Trigger:** `$('#evidenceFile').on('change', function() { ... })`

**What it does:**
```javascript
const fileName = $(this).val().split('\\').pop() || $(this).val().split('/').pop();
if (fileName) {
    // Show feedback (future enhancement possible)
    console.log('Selected file: ' + fileName);
}
```

**Why:** Can be enhanced for visual feedback like showing selected filename

---

## Global Variables

```javascript
const incidentId = <?php echo $incident_id; ?>;
```

- Captured from PHP at page load
- Used in all AJAX calls
- Ensures correct incident data is fetched

---

## jQuery Methods Used

| Method | Purpose |
|--------|---------|
| `$.ajax()` | Make asynchronous HTTP requests |
| `.on('submit', ...)` | Listen to form submission |
| `.on('change', ...)` | Listen to input changes |
| `.on('hidden.bs.modal', ...)` | Listen to modal close |
| `.fadeOut()` | Fade element out |
| `.fadeIn()` | Fade element in |
| `.html()` | Get/set inner HTML |
| `.prop()` | Get/set element properties |
| `.reset()` | Reset form (clear all fields) |
| `.serialize()` | Convert form to URL-encoded data |
| `.addClass()` | Add CSS class to element |

---

## CSS Classes Used

| Class | Purpose |
|-------|---------|
| `.animate-in` | Slide-in animation for new items |
| `.alert` | Base alert styling |
| `.alert-success` | Green background |
| `.alert-danger` | Red background |
| `.spinner-border` | Loading spinner |
| `.spinner-border-sm` | Small spinner |
| `.btn-close` | Close button in alert |
| `.fade` | Bootstrap fade animation |
| `.show` | Show element |

---

## Animation Details

### Fade Out/In Sequence
```javascript
$('#evidenceTableContainer').fadeOut(200, function() {
    // This callback runs after fade-out completes
    $(this).html(result.html)  // Update content
           .fadeIn(300, function() {
               // This runs after fade-in completes
               $(this).find('tbody tr').addClass('animate-in');
           });
});
```

### CSS @keyframes Animation
```css
@keyframes slideIn {
    from { 
        opacity: 0; 
        transform: translateY(-10px);  /* Slide down from above */
    }
    to { 
        opacity: 1; 
        transform: translateY(0);      /* Normal position */
    }
}
```

---

## Error Handling

Each AJAX call includes:

1. **Success Handler** - Processes valid response
2. **Error Handler** - Shows error notification on AJAX failure
3. **Complete Handler** - Cleans up (restores button state, etc.)

---

## Best Practices Used

✅ **Separation of Concerns**
- API endpoints handle data
- JavaScript handles UI updates
- CSS handles styling

✅ **DRY (Don't Repeat Yourself)**
- `updateEvidenceList()` reused in both upload and manual refresh
- `updateAssignmentsList()` reused for assignments

✅ **User Feedback**
- Loading states prevent double-click
- Success/error notifications inform user
- Auto-reset prevents accidental resubmit

✅ **Security**
- Server-side validation still happens
- XSS prevention with HTML escaping
- CSRF protection via session

✅ **Performance**
- Smooth 200-300ms animations don't feel sluggish
- AJAX calls only update what changed
- No full page reloads

---

## Common Modifications

### Change notification timeout:
```javascript
showNotification('Message', 'success', 6000); // 6 seconds
```

### Change animation speed:
```javascript
$('#evidenceTableContainer').fadeOut(500) // 500ms instead of 200ms
```

### Add additional validation:
```javascript
if (!fileName) {
    showNotification('Please select a file', 'danger');
    return;
}
```

### Disable auto-close modal:
```javascript
// Don't call: $('#assignModal').modal('hide');
// Let user close it manually
```

---

## Debugging Tips

### Enable debug logging:
```javascript
// Add this in main code:
console.log('Updating evidence list...');
console.log('Response:', response);
console.log('Updated container:', $('#evidenceTableContainer').html());
```

### Check AJAX requests:
1. Open DevTools (F12)
2. Go to Network tab
3. Look for XHR requests
4. Check Response tab for returned HTML

### Monitor animations:
1. Open DevTools
2. Go to Console
3. Run: `$('#evidenceTableContainer').css('transition')`
4. Should show: "opacity 0.2s ease, ..."

---

**These functions work together to create the professional auto-refresh experience!** 🎉

