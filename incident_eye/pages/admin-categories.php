<!-- IncidentEye - Admin Categories Page -->

<?php
require_once '../includes/config.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

// Check if user is admin
if ($_SESSION['role'] !== 'Admin') {
    redirect('dashboard.php');
}

// Get incident types
$types = $conn->query("SELECT * FROM incident_types ORDER BY incident_type_id");

// Handle add new type
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_type') {
    $type_name = sanitize($_POST['type_name']);
    $description = sanitize($_POST['description']);
    
    if (!empty($type_name)) {
        $insert = "INSERT INTO incident_types (type_name, description) VALUES ('$type_name', '$description')";
        if ($conn->query($insert)) {
            $message = '<div class="alert alert-success"><i class="fas fa-check"></i> Category added successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger"><i class="fas fa-times"></i> Error: ' . $conn->error . '</div>';
        }
    }
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete = "DELETE FROM incident_types WHERE incident_type_id = $id";
    if ($conn->query($delete)) {
        $message = '<div class="alert alert-success"><i class="fas fa-check"></i> Category deleted!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Categories - IncidentEye</title>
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
            <a href="admin-users.php"><i class="fas fa-users"></i> Users</a>
            <a href="admin-categories.php" class="active"><i class="fas fa-tags"></i> Categories</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1><i class="fas fa-tags"></i> Incident Categories</h1>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="fas fa-plus"></i> Add Category
                    </button>
                </div>
            </div>

            <?php echo $message; ?>

            <div class="card">
                <div class="card-body">
                    <?php if ($types && $types->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th>Category Name</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($type = $types->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($type['type_name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($type['description'] ?? '-'); ?></td>
                                            <td>
                                                <a href="?delete=<?php echo $type['incident_type_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?');">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">No categories found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_type">
                        <div class="mb-3">
                            <label for="type_name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="type_name" name="type_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
