<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
            padding: 20px 0;
            position: fixed;
            width: 250px;
            left: 0;
            top: 0;
        }
        .sidebar-brand {
            padding: 0 20px 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }
        .sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
        }
        .sidebar-menu a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        .topbar {
            background: white;
            padding: 15px 30px;
            margin: -30px -30px 30px -30px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <?php
    require_once '../includes/config.php';

    // Check if user is logged in
    if (!is_logged_in()) {
        redirect(APP_URL . '/login.php');
    }

    require_once '../includes/incidents.php';
    $incident = new Incident($conn);
    $stats = $incident->get_statistics();
    ?>

    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-eye"></i> IncidentEye</h5>
            <small>Incident Management</small>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php" class="active"><i class="fas fa-dashboard"></i> Dashboard</a>
            <a href="incidents.php"><i class="fas fa-exclamation-circle"></i> Incidents</a>
            <a href="my-assignments.php"><i class="fas fa-tasks"></i> My Assignments</a>
            <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <a href="activity-logs.php"><i class="fas fa-history"></i> Activity Logs</a>

            <?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Investigator'): ?>
            <hr style="opacity: 0.2;">
            <a href="admin-users.php"><i class="fas fa-users"></i> Users</a>
            <a href="admin-categories.php"><i class="fas fa-list"></i> Categories</a>
            <?php endif; ?>

            <hr style="opacity: 0.2;">
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h2>Dashboard</h2>
            <div>
                Welcome, <strong><?php echo $_SESSION['full_name']; ?></strong>
                (<span class="badge bg-info"><?php echo $_SESSION['role']; ?></span>)
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-value"><i class="fas fa-exclamation-circle text-danger"></i> <?php echo $stats['total_incidents']; ?></div>
                    <div class="stat-label">Total Incidents</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-value"><i class="fas fa-hourglass-start text-warning"></i> <?php echo $stats['by_status']['Open'] ?? 0; ?></div>
                    <div class="stat-label">Open Cases</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-value"><i class="fas fa-spinner text-info"></i> <?php echo $stats['by_status']['Ongoing'] ?? 0; ?></div>
                    <div class="stat-label">Ongoing</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-value"><i class="fas fa-check-circle text-success"></i> <?php echo $stats['by_status']['Resolved'] ?? 0; ?></div>
                    <div class="stat-label">Resolved</div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6">
                <div class="stat-card">
                    <h5>By Priority</h5>
                    <table class="table table-sm">
                        <?php foreach ($stats['by_priority'] as $priority => $count): ?>
                        <tr>
                            <td><?php echo $priority; ?></td>
                            <td><strong><?php echo $count; ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <h5>By Type</h5>
                    <table class="table table-sm">
                        <?php foreach ($stats['by_type'] as $type => $count): ?>
                        <tr>
                            <td><?php echo $type; ?></td>
                            <td><strong><?php echo $count; ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
