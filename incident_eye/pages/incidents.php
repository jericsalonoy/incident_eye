<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incidents - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f7fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: white; padding: 20px 0; position: fixed; width: 250px; left: 0; top: 0; }
        .sidebar-brand { padding: 0 20px 20px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.2); margin-bottom: 20px; }
        .sidebar-brand h5 { margin: 0; font-weight: 700; }
        .sidebar-menu a { color: rgba(255, 255, 255, 0.8); text-decoration: none; padding: 12px 20px; display: block; transition: 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255, 255, 255, 0.2); color: white; }
        .main-content { margin-left: 250px; padding: 30px; }
        .topbar { background: white; padding: 15px 30px; margin: -30px -30px 30px -30px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; }
        .table-container { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .badge { padding: 5px 10px; border-radius: 3px; }
    </style>
</head>
<body>
    <?php
    require_once '../includes/config.php';

    if (!is_logged_in()) {
        redirect(APP_URL . '/login.php');
    }

    require_once '../includes/incidents.php';
    $incident_handler = new Incident($conn);

    $filters = [];
    if (!empty($_GET['status'])) $filters['status_id'] = $_GET['status'];
    if (!empty($_GET['priority'])) $filters['priority_id'] = $_GET['priority'];
    if (!empty($_GET['search'])) $filters['search'] = sanitize($_GET['search']);

    $incidents = $incident_handler->get_incidents($filters);
    ?>

    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-eye"></i> IncidentEye</h5>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
            <a href="incidents.php" class="active"><i class="fas fa-exclamation-circle"></i> Incidents</a>
            <a href="my-assignments.php"><i class="fas fa-tasks"></i> My Assignments</a>
            <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h2>Incidents</h2>
            <a href="create-incident.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Incident</a>
        </div>

        <div class="table-container">
            <div class="row mb-3">
                <div class="col-md-8">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" placeholder="Search incidents..." value="<?php echo $_GET['search'] ?? ''; ?>">
                        <button type="submit" class="btn btn-outline-primary">Search</button>
                    </form>
                </div>
                <div class="col-md-4 text-end">
                    <a href="incidents.php" class="btn btn-sm btn-outline-secondary">Clear Filters</a>
                </div>
            </div>

            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Reported By</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($incidents)): ?>
                        <?php foreach ($incidents as $row): ?>
                        <tr>
                            <td>#<?php echo $row['incident_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['incident_title']); ?></td>
                            <td><?php echo $row['type_name']; ?></td>
                            <td>
                                <?php
                                $priority_colors = [
                                    'Low' => 'success',
                                    'Medium' => 'warning',
                                    'High' => 'danger',
                                    'Critical' => 'dark'
                                ];
                                $color = $priority_colors[$row['level_name']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?php echo $color; ?>"><?php echo $row['level_name']; ?></span>
                            </td>
                            <td>
                                <?php
                                $status_colors = [
                                    'Open' => 'primary',
                                    'Ongoing' => 'info',
                                    'Resolved' => 'success',
                                    'Closed' => 'secondary',
                                    'Archived' => 'dark'
                                ];
                                $color = $status_colors[$row['status_name']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?php echo $color; ?>"><?php echo $row['status_name']; ?></span>
                            </td>
                            <td><?php echo $row['reporter_name']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['incident_date'])); ?></td>
                            <td>
                                <a href="incident-detail.php?id=<?php echo $row['incident_id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">No incidents found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
