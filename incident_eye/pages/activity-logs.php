<!-- IncidentEye - Activity Logs Page -->

<?php
require_once '../includes/config.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

$limit = 100;
$logs = $conn->query("SELECT al.*, u.full_name 
                      FROM activity_logs al 
                      LEFT JOIN users u ON al.user_id = u.user_id 
                      ORDER BY al.action_date DESC 
                      LIMIT $limit");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - IncidentEye</title>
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
            <a href="my-assignments.php"><i class="fas fa-tasks"></i> My Assignments</a>
            <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <a href="activity-logs.php" class="active"><i class="fas fa-history"></i> Activity Logs</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            <h1 class="mb-4"><i class="fas fa-history"></i> Activity Logs</h1>

            <div class="card">
                <div class="card-body">
                    <?php if ($logs && $logs->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th>User</th>
                                        <th>Action</th>
                                        <th>Type</th>
                                        <th>Reference</th>
                                        <th>Date & Time</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($log = $logs->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($log['full_name'] ?? 'System'); ?></strong></td>
                                            <td>
                                                <?php 
                                                $action = $log['action'];
                                                $icon = match($action) {
                                                    'LOGIN' => 'fa-sign-in-alt',
                                                    'LOGOUT' => 'fa-sign-out-alt',
                                                    'CREATE' => 'fa-plus-circle',
                                                    'UPDATE' => 'fa-edit',
                                                    'DELETE' => 'fa-trash',
                                                    default => 'fa-cog'
                                                };
                                                ?>
                                                <i class="fas <?php echo $icon; ?>"></i> <?php echo $action; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($log['action_type'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($log['reference_table'] ?? '-'); ?> #<?php echo $log['reference_id'] ?? '-'; ?></td>
                                            <td><?php echo date("M d, Y H:i", strtotime($log['action_date'])); ?></td>
                                            <td><?php echo htmlspecialchars(substr($log['action_details'] ?? '-', 0, 50)); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> No activity logs found.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
