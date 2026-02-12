<!-- IncidentEye - My Assignments Page -->

<?php
require_once '../includes/config.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user assignments
$result = $conn->query("SELECT a.*, i.incident_title, i.incident_id, it.type_name, pl.level_name, cs.status_name
                       FROM assignments a
                       JOIN incidents i ON a.incident_id = i.incident_id
                       JOIN incident_types it ON i.incident_type_id = it.incident_type_id
                       JOIN priority_levels pl ON i.priority_id = pl.priority_id
                       JOIN case_status cs ON i.status_id = cs.status_id
                       WHERE a.assigned_to = $user_id
                       ORDER BY a.assigned_date DESC");
$my_assignments = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Assignments - IncidentEye</title>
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
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-eye"></i> IncidentEye</h5>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="incidents.php"><i class="fas fa-list"></i> Incidents</a>
            <a href="my-assignments.php" class="active"><i class="fas fa-tasks"></i> My Assignments</a>
            <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <a href="activity-logs.php"><i class="fas fa-history"></i> Activity Logs</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-md-8">
                    <h1><i class="fas fa-tasks"></i> My Assignments</h1>
                    <p class="text-muted">Cases assigned to you for investigation</p>
                </div>
                <div class="col-md-4 text-end">
                    <span class="badge bg-primary" style="font-size: 16px;">
                        <i class="fas fa-briefcase"></i> <?php echo count($my_assignments); ?> Cases
                    </span>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <?php if (count($my_assignments) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th>Incident</th>
                                        <th>Type</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Assigned</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($my_assignments as $a): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($a['incident_title']); ?></strong>
                                                <br><small class="text-muted">ID: #<?php echo $a['incident_id']; ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($a['type_name']); ?></td>
                                            <td>
                                                <?php 
                                                $priority = $a['level_name'];
                                                $badge_class = match($priority) {
                                                    'Critical' => 'danger',
                                                    'High' => 'warning',
                                                    'Medium' => 'info',
                                                    'Low' => 'secondary',
                                                    default => 'secondary'
                                                };
                                                ?>
                                                <span class="badge bg-<?php echo $badge_class; ?>"><?php echo $priority; ?></span>
                                            </td>
                                            <td><span class="badge bg-info"><?php echo $a['status_name']; ?></span></td>
                                            <td><?php echo date("M d, Y", strtotime($a['assigned_date'])); ?></td>
                                            <td>
                                                <a href="incident-detail.php?id=<?php echo $a['incident_id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No assignments yet. Check back soon!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
