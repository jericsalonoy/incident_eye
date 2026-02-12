<!-- IncidentEye - Reports Page -->

<?php
require_once '../includes/config.php';

if (!is_logged_in()) {
    redirect('../login.php');
}

// Get statistics
$total_incidents = $conn->query("SELECT COUNT(*) as count FROM incidents")->fetch_assoc()['count'];
$open_incidents = $conn->query("SELECT COUNT(*) as count FROM incidents WHERE status_id = (SELECT status_id FROM case_status WHERE status_name = 'Open')")->fetch_assoc()['count'];
$resolved_incidents = $conn->query("SELECT COUNT(*) as count FROM incidents WHERE status_id = (SELECT status_id FROM case_status WHERE status_name = 'Resolved')")->fetch_assoc()['count'];
$total_evidence = $conn->query("SELECT COUNT(*) as count FROM evidence")->fetch_assoc()['count'];

// Get incidents by priority
$priority_data = $conn->query("SELECT pl.level_name, COUNT(*) as count FROM incidents i JOIN priority_levels pl ON i.priority_id = pl.priority_id GROUP BY pl.level_name ORDER BY pl.priority_order");

// Get incidents by type
$type_data = $conn->query("SELECT it.type_name, COUNT(*) as count FROM incidents i JOIN incident_types it ON i.incident_type_id = it.incident_type_id GROUP BY it.type_name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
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
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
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
            <a href="reports.php" class="active"><i class="fas fa-chart-bar"></i> Reports</a>
            <a href="activity-logs.php"><i class="fas fa-history"></i> Activity Logs</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            <h1 class="mb-4"><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $total_incidents; ?></div>
                        <div class="text-muted">Total Incidents</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-value" style="color: #ff6b6b;"><?php echo $open_incidents; ?></div>
                        <div class="text-muted">Open Cases</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-value" style="color: #51cf66;"><?php echo $resolved_incidents; ?></div>
                        <div class="text-muted">Resolved Cases</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-value" style="color: #4dabf7;"><?php echo $total_evidence; ?></div>
                        <div class="text-muted">Evidence Files</div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Incidents by Priority</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="priorityChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Incidents by Type</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="typeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Priority Chart
        const priorityCtx = document.getElementById('priorityChart').getContext('2d');
        const priorities = <?php echo json_encode($priority_data ? $priority_data->fetch_all(MYSQLI_ASSOC) : []); ?>;
        
        new Chart(priorityCtx, {
            type: 'doughnut',
            data: {
                labels: priorities.map(p => p.level_name),
                datasets: [{
                    data: priorities.map(p => p.count),
                    backgroundColor: ['#ff6b6b', '#ffa94d', '#4dabf7', '#51cf66']
                }]
            },
            options: { responsive: true }
        });

        // Type Chart
        const typeCtx = document.getElementById('typeChart').getContext('2d');
        const types = <?php echo json_encode($type_data ? $type_data->fetch_all(MYSQLI_ASSOC) : []); ?>;
        
        new Chart(typeCtx, {
            type: 'bar',
            data: {
                labels: types.map(t => t.type_name),
                datasets: [{
                    label: 'Count',
                    data: types.map(t => t.count),
                    backgroundColor: '#667eea'
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>
