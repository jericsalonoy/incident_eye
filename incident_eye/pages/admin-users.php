<!-- IncidentEye - Admin Users Page -->

<?php
require_once '../includes/config.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

// Check if user is admin
if ($_SESSION['role'] !== 'Admin') {
    redirect('dashboard.php');
}

// Get all users
$users = $conn->query("SELECT u.*, r.role_name, d.department_name 
                       FROM users u 
                       JOIN roles r ON u.role_id = r.role_id 
                       JOIN departments d ON u.department_id = d.department_id 
                       ORDER BY u.user_id");

// Get roles and departments for dropdown
$roles = $conn->query("SELECT * FROM roles");
$departments = $conn->query("SELECT * FROM departments");

$message = '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Users - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            top: 0;
            left: 0;
        }
        .sidebar-brand {
            padding: 0 20px 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }
        .sidebar-menu a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }
        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            border-left: 3px solid white;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        #notificationContainer {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .custom-alert {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in {
            animation: slideIn 0.3s ease-out;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-eye"></i> IncidentEye</h5>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="incidents.php"><i class="fas fa-list"></i> Incidents</a>
            <a href="admin-users.php" class="active"><i class="fas fa-users"></i> Users</a>
            <a href="admin-categories.php"><i class="fas fa-tags"></i> Categories</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1><i class="fas fa-users"></i> User Management</h1>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="fas fa-plus"></i> Add User
                    </button>
                </div>
            </div>

            <div id="userTableContainer" class="card">
                <div class="card-body">
                    <div id="usersTableBody">
                        <?php if ($users && $users->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead style="background-color: #f8f9fa;">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($user = $users->fetch_assoc()): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($user['role_name']); ?></span></td>
                                                <td><?php echo htmlspecialchars($user['department_name']); ?></td>
                                                <td>
                                                    <?php 
                                                    $status_class = $user['status'] == 'active' ? 'success' : 'danger';
                                                    ?>
                                                    <span class="badge bg-<?php echo $status_class; ?>"><?php echo ucfirst($user['status']); ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                                        <a href="javascript:void(0)" onclick="deleteUser(<?php echo $user['user_id']; ?>)" class="btn btn-sm btn-danger">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted">(Current User)</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">No users found.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addUserForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="role_id" class="form-label">Role</label>
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="">Select Role</option>
                                <?php $roles->data_seek(0); while ($role = $roles->fetch_assoc()): ?>
                                    <option value="<?php echo $role['role_id']; ?>"><?php echo htmlspecialchars($role['role_name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="department_id" class="form-label">Department</label>
                            <select class="form-select" id="department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                <?php $departments->data_seek(0); while ($dept = $departments->fetch_assoc()): ?>
                                    <option value="<?php echo $dept['department_id']; ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="addUserBtn">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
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

        function updateUsersList() {
            if (isUpdating) return;
            isUpdating = true;

            $.ajax({
                url: '../api/get-users.php',
                type: 'GET',
                dataType: 'json',
                timeout: 5000,
                success: function(response) {
                    if (response && response.success) {
                        $('#usersTableBody').html(response.html);
                        console.log('✓ Users updated: ' + (response.count || 0) + ' users');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Users update failed:', status, error);
                },
                complete: function() {
                    isUpdating = false;
                }
            });
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                $.ajax({
                    url: '../api/delete-user.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { user_id: userId },
                    timeout: 5000,
                    success: function(response) {
                        if (response && response.success) {
                            showNotification('✓ User deleted successfully', 'success');
                            setTimeout(updateUsersList, 500);
                        } else {
                            showNotification('✗ ' + (response.message || 'Failed to delete user'), 'danger');
                        }
                    },
                    error: function(xhr, status, error) {
                        showNotification('✗ Delete failed: ' + status, 'danger');
                    }
                });
            }
        }

        $('#addUserForm').on('submit', function(e) {
            e.preventDefault();
            
            const $btn = $('#addUserBtn');
            const formData = $(this).serialize();
            
            $btn.prop('disabled', true);
            const originalHTML = $btn.html();
            $btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Adding...');
            
            $.ajax({
                url: '../api/add-user.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                timeout: 10000,
                success: function(result) {
                    if (result && result.success) {
                        showNotification('✓ User added successfully', 'success');
                        $('#addUserForm')[0].reset();
                        $('#addUserModal').modal('hide');
                        setTimeout(updateUsersList, 500);
                    } else {
                        showNotification('✗ Error: ' + (result.message || 'Failed to add user'), 'danger');
                    }
                },
                error: function(xhr, status, error) {
                    const msg = status === 'timeout' ? 'Request timeout' : status;
                    showNotification('✗ Failed to add user: ' + msg, 'danger');
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $btn.html(originalHTML);
                }
            });
        });

        $('#addUserModal').on('hidden.bs.modal', function() {
            $('#addUserForm')[0].reset();
        });

        console.log('User Management Ready');
    </script>
</body>
</html>
