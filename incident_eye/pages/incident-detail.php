<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Details - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: white; padding: 20px 0; position: fixed; width: 250px; left: 0; top: 0; }
        .sidebar-brand { padding: 0 20px 20px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.2); margin-bottom: 20px; }
        .sidebar-brand h5 { margin: 0; font-weight: 700; }
        .sidebar-menu a { color: rgba(255, 255, 255, 0.8); text-decoration: none; padding: 12px 20px; display: block; transition: 0.3s; }
        .sidebar-menu a:hover { background: rgba(255, 255, 255, 0.2); color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .topbar { background: white; padding: 15px 30px; margin: -30px -30px 30px -30px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; }
        .detail-card { background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); transition: box-shadow 0.3s ease; }
        .detail-card:hover { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); }
        .detail-section { margin-bottom: 20px; }
        .detail-label { font-weight: 600; color: #667eea; font-size: 14px; text-transform: uppercase; }
        .badge { padding: 5px 10px; border-radius: 3px; }
        .upload-area { background: #f8f9fa; border: 2px dashed #667eea; border-radius: 8px; padding: 15px; transition: all 0.3s ease; }
        .upload-area:hover { background: #e8eaf6; border-color: #764ba2; }
        .upload-area.loading { opacity: 0.6; pointer-events: none; }
        .spinner-border-sm { width: 1rem; height: 1rem; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-in { animation: slideIn 0.3s ease-out; }
        .evidence-table tbody tr { transition: background-color 0.2s ease; }
        .evidence-table tbody tr:hover { background-color: #f8f9fa; }
        .assignments-list li { transition: padding 0.2s ease; }
        .assignments-list li:hover { padding-left: 10px; }
        #notificationContainer { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .custom-alert { border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); animation: slideIn 0.3s ease-out; }
    </style>
</head>
<body>
    <?php
    require_once '../includes/config.php';

    if (!is_logged_in()) {
        redirect(APP_URL . '/login.php');
    }

    $incident_id = isset($_GET['id']) ? sanitize($_GET['id']) : null;
    if (!$incident_id) {
        redirect('incidents.php');
    }

    require_once '../includes/incidents.php';
    require_once '../includes/evidence.php';
    require_once '../includes/assignments.php';

    $incident_handler = new Incident($conn);
    $evidence_handler = new Evidence($conn);
    $assignment_handler = new Assignment($conn);

    $incident = $incident_handler->get_incident($incident_id);
    if (!$incident) {
        redirect('incidents.php');
    }

    $evidence_list = $evidence_handler->get_incident_evidence($incident_id);
    $assignments = $assignment_handler->get_incident_assignments($incident_id);
    ?>

    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-eye"></i> IncidentEye</h5>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
            <a href="incidents.php" class="active"><i class="fas fa-exclamation-circle"></i> Incidents</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h2>Incident #<?php echo $incident['incident_id']; ?></h2>
            <div>
                <?php
                $status_colors = ['Open' => 'primary', 'Ongoing' => 'info', 'Resolved' => 'success', 'Closed' => 'secondary'];
                $color = $status_colors[$incident['status_name']] ?? 'secondary';
                ?>
                <span class="badge bg-<?php echo $color; ?>"><?php echo $incident['status_name']; ?></span>
                <?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Investigator'): ?>
                <button class="btn btn-sm btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#statusModal">
                    <i class="fas fa-edit"></i> Change Status
                </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="detail-card">
                    <h4><?php echo htmlspecialchars($incident['incident_title']); ?></h4>
                    <hr>

                    <div class="detail-section">
                        <div class="detail-label">Description</div>
                        <p><?php echo nl2br(htmlspecialchars($incident['description'])); ?></p>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Type</div>
                            <p><?php echo $incident['type_name']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Location</div>
                            <p><?php echo $incident['location'] ?? 'N/A'; ?></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-label">Incident Date</div>
                            <p><?php echo date('M d, Y H:i', strtotime($incident['incident_date'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-label">Reported By</div>
                            <p><?php echo $incident['reporter_name']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Evidence Section -->
                <div class="detail-card">
                    <h5><i class="fas fa-file"></i> Evidence</h5>
                    <hr>

                    <?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Investigator'): ?>
                    <div class="mb-3">
                        <form id="uploadForm" enctype="multipart/form-data">
                            <input type="hidden" name="incident_id" value="<?php echo $incident_id; ?>">
                            <div class="upload-area">
                                <div class="input-group">
                                    <input type="file" class="form-control" id="evidenceFile" name="file" accept=".jpg,.jpeg,.png,.pdf,.docx,.xlsx,.txt,.gif,.mp4,.mov" required>
                                    <button class="btn btn-primary" type="submit" id="uploadBtn">
                                        <i class="fas fa-upload"></i> Upload Evidence
                                    </button>
                                </div>
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="fas fa-info-circle"></i> Allowed: jpg, jpeg, png, pdf, docx, xlsx, txt, gif, mp4, mov (Max: 50MB)
                                </small>
                            </div>
                        </form>
                    </div>
                    <hr>
                    <?php endif; ?>

                    <div id="evidenceTableContainer">
                    <?php if (!empty($evidence_list)): ?>
                    <table class="table table-sm evidence-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-file-alt"></i> File Name</th>
                                <th><i class="fas fa-layer-group"></i> Type</th>
                                <th><i class="fas fa-user"></i> Uploaded By</th>
                                <th><i class="fas fa-calendar"></i> Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($evidence_list as $file): ?>
                            <tr class="animate-in">
                                <td><?php echo htmlspecialchars($file['file_name']); ?></td>
                                <td><span class="badge bg-info"><?php echo $file['file_type']; ?></span></td>
                                <td><?php echo $file['uploaded_by_name']; ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($file['uploaded_at'])); ?></td>
                                <td>
                                    <a href="<?php echo APP_URL; ?>/uploads/evidence/<?php echo $file['file_path']; ?>" class="btn btn-sm btn-outline-primary" download>
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <p class="text-muted text-center py-4">
                        <i class="fas fa-inbox"></i> No evidence uploaded yet
                    </p>
                    <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Info Card -->
                <div class="detail-card">
                    <h5>Incident Information</h5>
                    <hr>

                    <div class="detail-section">
                        <div class="detail-label">Priority</div>
                        <?php
                        $priority_colors = ['Low' => 'success', 'Medium' => 'warning', 'High' => 'danger', 'Critical' => 'dark'];
                        $color = $priority_colors[$incident['level_name']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?php echo $color; ?>"><?php echo $incident['level_name']; ?></span>
                    </div>

                    <div class="detail-section">
                        <div class="detail-label">Department</div>
                        <p><?php echo $incident['department_name']; ?></p>
                    </div>

                    <div class="detail-section">
                        <div class="detail-label">Created</div>
                        <p><?php echo date('M d, Y H:i', strtotime($incident['created_at'])); ?></p>
                    </div>

                    <div class="detail-section">
                        <div class="detail-label">Updated</div>
                        <p><?php echo date('M d, Y H:i', strtotime($incident['updated_at'])); ?></p>
                    </div>
                </div>

                <!-- Assignments Card -->
                <div class="detail-card">
                    <h5><i class="fas fa-user-check"></i> Assigned To</h5>
                    <hr>

                    <div id="assignmentsContainer">
                    <?php if (!empty($assignments)): ?>
                    <ul class="list-unstyled assignments-list">
                        <?php foreach ($assignments as $assign): ?>
                        <li class="mb-3 p-2 border-left animate-in" style="border-left: 3px solid #667eea;">
                            <strong><i class="fas fa-user-circle"></i> <?php echo $assign['full_name']; ?></strong>
                            <br>
                            <small class="text-muted"><i class="fas fa-building"></i> <?php echo $assign['department_name']; ?></small>
                            <br>
                            <small><i class="fas fa-envelope"></i> <?php echo $assign['email']; ?></small>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <p class="text-muted text-center py-4">
                        <i class="fas fa-user-slash"></i> Not assigned yet
                    </p>
                    <?php endif; ?>
                    </div>

                    <?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Investigator'): ?>
                    <button class="btn btn-sm btn-outline-primary w-100 mt-2" data-bs-toggle="modal" data-bs-target="#assignModal">
                        <i class="fas fa-user-plus"></i> Assign Investigator
                    </button>
                    <?php endif; ?>
                </div>

                <div class="mt-3">
                    <a href="incidents.php" class="btn btn-outline-secondary w-100"><i class="fas fa-arrow-left"></i> Back to List</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Assign Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Investigator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="assignForm">
                    <div class="modal-body">
                        <input type="hidden" name="incident_id" value="<?php echo $incident_id; ?>">
                        <div class="mb-3">
                            <label for="assigned_to" class="form-label">Select Investigator</label>
                            <select class="form-control" id="assigned_to" name="assigned_to" required>
                                <option value="">Choose...</option>
                                <?php
                                $investigators = $conn->query("SELECT user_id, full_name, email FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Investigator') AND status = 'active' ORDER BY full_name")->fetch_all(MYSQLI_ASSOC);
                                foreach ($investigators as $inv): ?>
                                <option value="<?php echo $inv['user_id']; ?>"><?php echo $inv['full_name']; ?> (<?php echo $inv['email']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Assign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Status Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Case Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="statusForm">
                    <div class="modal-body">
                        <input type="hidden" name="incident_id" value="<?php echo $incident_id; ?>">
                        <div class="mb-3">
                            <label for="new_status" class="form-label">New Status</label>
                            <select class="form-control" id="new_status" name="status_id" required>
                                <option value="">Select Status</option>
                                <option value="1">Open</option>
                                <option value="2">Ongoing</option>
                                <option value="3">Resolved</option>
                                <option value="4">Closed</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status_notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="status_notes" name="notes" rows="3" placeholder="Add notes about this status change..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const incidentId = <?php echo $incident_id; ?>;
        let isUpdating = false;

        function showNotification(message, type = 'success') {
            const icon = type === 'success' ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-exclamation-circle"></i>';
            const bgClass = type === 'success' ? 'alert-success' : 'alert-danger';
            
            if ($('#notificationContainer').length === 0) {
                $('body').append('<div id="notificationContainer"></div>');
            }
            
            const toastHTML = `
                <div class="alert ${bgClass} alert-dismissible fade show custom-alert" role="alert" style="margin-bottom: 10px;">
                    ${icon} ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            $('#notificationContainer').append(toastHTML);
            setTimeout(() => {
                $('#notificationContainer .alert:first').fadeOut(200, function() { 
                    $(this).remove(); 
                });
            }, 3000);
        }

        function updateEvidenceList() {
            if (isUpdating) return;
            isUpdating = true;
            $.ajax({
                url: '../api/get-evidence.php',
                type: 'GET',
                data: { incident_id: incidentId },
                dataType: 'json',
                timeout: 5000,
                success: function(response) {
                    if (response && response.success) {
                        $('#evidenceTableContainer').html(response.html);
                        console.log('✓ Evidence updated: ' + (response.count || 0) + ' items');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Evidence update failed:', status, error);
                },
                complete: function() {
                    isUpdating = false;
                }
            });
        }

        function updateAssignmentsList() {
            if (isUpdating) return;
            isUpdating = true;
            $.ajax({
                url: '../api/get-assignments.php',
                type: 'GET',
                data: { incident_id: incidentId },
                dataType: 'json',
                timeout: 5000,
                success: function(response) {
                    if (response && response.success) {
                        $('#assignmentsContainer').html(response.html);
                        console.log('✓ Assignments updated: ' + (response.count || 0) + ' items');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Assignment update failed:', status, error);
                },
                complete: function() {
                    isUpdating = false;
                }
            });
        }

        $('#uploadForm').on('submit', function(e) {
            e.preventDefault();
            const $btn = $('#uploadBtn');
            const $file = $('#evidenceFile');
            
            if (!$file[0].files || !$file[0].files[0]) {
                showNotification('Please select a file', 'danger');
                return;
            }

            const fileName = $file[0].files[0].name;
            const fileSize = $file[0].files[0].size / (1024 * 1024);
            
            if (fileSize > 50) {
                showNotification('File size exceeds 50MB limit', 'danger');
                return;
            }
            
            const formData = new FormData(this);
            $btn.prop('disabled', true);
            const originalHTML = $btn.html();
            $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Uploading...');
            
            $.ajax({
                url: '../api/upload-evidence.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                timeout: 30000,
                success: function(result) {
                    if (result && result.success) {
                        showNotification('✓ Evidence uploaded successfully', 'success');
                        $('#uploadForm')[0].reset();
                        setTimeout(updateEvidenceList, 500);
                    } else {
                        showNotification('✗ Upload failed: ' + (result.message || 'Unknown error'), 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    const msg = status === 'timeout' ? 'Request timeout - file too large?' : status;
                    showNotification('✗ Upload failed: ' + msg, 'danger');
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $btn.html(originalHTML);
                }
            });
        });

        $('#assignForm').on('submit', function(e) {
            e.preventDefault();
            const $btn = $(this).find('button[type="submit"]');
            const $selected = $('#assigned_to');
            
            if (!$selected.val()) {
                showNotification('Please select an investigator', 'danger');
                return;
            }
            
            const investigatorName = $selected.find('option:selected').text();
            const formData = $(this).serialize();
            
            $btn.prop('disabled', true);
            const originalHTML = $btn.html();
            $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Assigning...');
            
            $.ajax({
                url: '../api/assign-investigator.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                timeout: 10000,
                success: function(result) {
                    if (result && result.success) {
                        showNotification('✓ Assigned to ' + investigatorName, 'success');
                        $('#assignForm')[0].reset();
                        $('#assignModal').modal('hide');
                        setTimeout(updateAssignmentsList, 500);
                    } else {
                        showNotification('✗ Assignment failed: ' + (result.message || 'Unknown error'), 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    const msg = status === 'timeout' ? 'Request timeout' : status;
                    showNotification('✗ Assignment failed: ' + msg, 'danger');
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $btn.html(originalHTML);
                }
            });
        });

        $('#assignModal').on('hidden.bs.modal', function() {
            $('#assignForm')[0].reset();
        });

        $('#statusForm').on('submit', function(e) {
            e.preventDefault();
            const $btn = $(this).find('button[type="submit"]');
            const $statusSelect = $('#new_status');
            
            if (!$statusSelect.val()) {
                showNotification('Please select a status', 'danger');
                return;
            }
            
            const statusName = $statusSelect.find('option:selected').text();
            const formData = $(this).serialize();
            
            $btn.prop('disabled', true);
            const originalHTML = $btn.html();
            $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Updating...');
            
            $.ajax({
                url: '../api/update-incident-status.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                timeout: 10000,
                success: function(result) {
                    if (result && result.success) {
                        showNotification('✓ Status updated to ' + statusName, 'success');
                        $('#statusForm')[0].reset();
                        $('#statusModal').modal('hide');
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        showNotification('✗ Status update failed: ' + (result.message || 'Unknown error'), 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    const msg = status === 'timeout' ? 'Request timeout' : status;
                    showNotification('✗ Status update failed: ' + msg, 'danger');
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $btn.html(originalHTML);
                }
            });
        });

        $('#statusModal').on('hidden.bs.modal', function() {
            $('#statusForm')[0].reset();
        });

        console.log('IncidentEye Ready - Incident ID: ' + incidentId);
    </script>
</body>
</html>
