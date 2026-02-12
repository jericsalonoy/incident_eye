<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Incident - IncidentEye</title>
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
        .form-container { background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body>
    <?php
    require_once '../includes/config.php';

    if (!is_logged_in()) {
        redirect(APP_URL . '/login.php');
    }

    $incident_types = $conn->query("SELECT * FROM incident_types")->fetch_all(MYSQLI_ASSOC);
    $priorities = $conn->query("SELECT * FROM priority_levels ORDER BY priority_order")->fetch_all(MYSQLI_ASSOC);
    $departments = $conn->query("SELECT * FROM departments")->fetch_all(MYSQLI_ASSOC);

    $success = false;
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once '../includes/incidents.php';

        $incident_title = sanitize($_POST['incident_title']);
        $description = sanitize($_POST['description']);
        $incident_type_id = sanitize($_POST['incident_type_id']);
        $priority_id = sanitize($_POST['priority_id']);
        $department_id = sanitize($_POST['department_id']);
        $incident_date = sanitize($_POST['incident_date']);
        $location = sanitize($_POST['location']);
        $reported_by = $_SESSION['user_id'];

        $incident = new Incident($conn);
        $result = $incident->create_incident($incident_title, $description, $incident_type_id, $priority_id, $reported_by, $department_id, $incident_date, $location);

        if ($result['success']) {
            $success = true;
            $message = 'Incident created successfully! Redirecting...';
            ?>
            <script>
                setTimeout(function() {
                    window.location.href = 'incident-detail.php?id=<?php echo $result['incident_id']; ?>';
                }, 2000);
            </script>
            <?php
        } else {
            $message = $result['message'];
        }
    }
    ?>

    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-eye"></i> IncidentEye</h5>
        </div>
        <div class="sidebar-menu">
            <a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
            <a href="incidents.php"><i class="fas fa-exclamation-circle"></i> Incidents</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h2>Report New Incident</h2>
        </div>

        <div class="form-container">
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="incident_title" class="form-label">Incident Title *</label>
                        <input type="text" class="form-control" id="incident_title" name="incident_title" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="incident_type_id" class="form-label">Incident Type *</label>
                        <select class="form-control" id="incident_type_id" name="incident_type_id" required>
                            <option value="">Select Type...</option>
                            <?php foreach ($incident_types as $type): ?>
                            <option value="<?php echo $type['incident_type_id']; ?>"><?php echo $type['type_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description *</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="priority_id" class="form-label">Priority *</label>
                        <select class="form-control" id="priority_id" name="priority_id" required>
                            <option value="">Select Priority...</option>
                            <?php foreach ($priorities as $priority): ?>
                            <option value="<?php echo $priority['priority_id']; ?>"><?php echo $priority['level_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="incident_date" class="form-label">Incident Date/Time *</label>
                        <input type="datetime-local" class="form-control" id="incident_date" name="incident_date" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="department_id" class="form-label">Department *</label>
                        <select class="form-control" id="department_id" name="department_id" required>
                            <option value="">Select Department...</option>
                            <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['department_id']; ?>"><?php echo $dept['department_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Create Incident</button>
                    <a href="incidents.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
