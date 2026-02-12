<?php
/**
 * IncidentEye - Add More Sample Data
 * Run this from your browser: http://localhost/incident_eye/add-more-data.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'Admin') {
    die('❌ Access denied. Admin login required.');
}

$admin_id = $_SESSION['user_id'];
$added = 0;

// Get Status IDs
$open_status = $conn->query("SELECT status_id FROM case_status WHERE status_name = 'Open'")->fetch_assoc()['status_id'];
$ongoing_status = $conn->query("SELECT status_id FROM case_status WHERE status_name = 'Ongoing'")->fetch_assoc()['status_id'];
$resolved_status = $conn->query("SELECT status_id FROM case_status WHERE status_name = 'Resolved'")->fetch_assoc()['status_id'];

// Get Priority IDs
$priorities = [];
$result = $conn->query("SELECT priority_id, level_name FROM priority_levels");
while ($row = $result->fetch_assoc()) {
    $priorities[$row['level_name']] = $row['priority_id'];
}

// Get Type IDs
$types = [];
$result = $conn->query("SELECT incident_type_id, type_name FROM incident_types");
while ($row = $result->fetch_assoc()) {
    $types[$row['type_name']] = $row['incident_type_id'];
}

// Get Department IDs
$departments = [];
$result = $conn->query("SELECT department_id, department_name FROM departments");
while ($row = $result->fetch_assoc()) {
    $departments[$row['department_name']] = $row['department_id'];
}

// Get Investigators
$investigators = [];
$result = $conn->query("SELECT user_id FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Investigator') AND status = 'active'");
while ($row = $result->fetch_assoc()) {
    $investigators[] = $row['user_id'];
}

if (empty($investigators)) {
    die('❌ No active investigators found. Create investigators first.');
}

// More Sample Incidents
$incidents = [
    // OPEN STATUS (need attention)
    [
        'title' => 'Suspicious USB Found in Cafeteria',
        'description' => 'An unknown USB drive was found on a table in the employee cafeteria. Device was immediately confiscated and quarantined per security protocol. Contains unknown files. Requires virus scanning and forensic analysis.',
        'type' => 'System Breach',
        'priority' => 'High',
        'status' => $open_status,
        'location' => 'Main Cafeteria, Table 5',
        'department' => 'Security',
        'date' => date('Y-m-d H:i:s', strtotime('-1 day'))
    ],
    [
        'title' => 'Unusual Network Activity Detected',
        'description' => 'Network monitoring tools detected unusual data transmission patterns from accounting department workstation. Large file transfers to external IP at 2 AM. Workstation isolated from network pending investigation.',
        'type' => 'System Breach',
        'priority' => 'Critical',
        'status' => $open_status,
        'location' => 'Accounting Dept, Building A Room 301',
        'department' => 'IT',
        'date' => date('Y-m-d H:i:s', strtotime('-12 hours'))
    ],
    [
        'title' => 'Employee Badge Not Deactivated After Termination',
        'description' => 'Former employee discovered gaining access to building after termination. Badge access logs show 3 unauthorized entries. Employee claimed to retrieve personal items. Security gap identified in off-boarding process.',
        'type' => 'Policy Violation',
        'priority' => 'Medium',
        'status' => $open_status,
        'location' => 'Main Building Entrance',
        'department' => 'Security',
        'date' => date('Y-m-d H:i:s', strtotime('-18 hours'))
    ],
    
    // ONGOING STATUS (in progress)
    [
        'title' => 'Laptop Theft from Conference Room',
        'description' => 'Apple MacBook Pro stolen from locked conference room during lunch hours. Device contained client presentations and contracts. Tracking software activated. Estimated value $2,400. Investigation ongoing with building security.',
        'type' => 'Theft',
        'priority' => 'High',
        'status' => $ongoing_status,
        'location' => 'Conference Room B, Floor 2',
        'department' => 'Operations',
        'date' => date('Y-m-d H:i:s', strtotime('-4 days'))
    ],
    [
        'title' => 'Harassment in Workplace - Ongoing Investigation',
        'description' => 'Multiple complaints filed against a department manager regarding unprofessional behavior, intimidation, and verbal abuse. HR has documented 5 separate incidents from different employees over 3 month period. Manager placed on administrative leave pending investigation completion.',
        'type' => 'Harassment',
        'priority' => 'High',
        'status' => $ongoing_status,
        'location' => 'Sales Department, Building C',
        'department' => 'HR',
        'date' => date('Y-m-d H:i:s', strtotime('-8 days'))
    ],
    [
        'title' => 'Database Backup Missing from Vault',
        'description' => 'Weekly database backup tape missing from secure vault. Last verified inventory 2026-02-04. Critical backup containing 6 months of transaction data. Vault access logs under review. Replacement backup in progress.',
        'type' => 'Theft',
        'priority' => 'Critical',
        'status' => $ongoing_status,
        'location' => 'Secure Data Vault, Building A Basement',
        'department' => 'IT',
        'date' => date('Y-m-d H:i:s', strtotime('-6 days'))
    ],
    [
        'title' => 'Safety Equipment Tampering Suspected',
        'description' => 'Fire extinguishers on 2nd floor found with tampered seals. 7 units affected. Maintenance department investigating potential safety hazard. All units marked out of service pending inspection and recertification.',
        'type' => 'Safety Concern',
        'priority' => 'High',
        'status' => $ongoing_status,
        'location' => 'Building A, Floor 2 Hallway',
        'department' => 'Facilities',
        'date' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ],
    [
        'title' => 'Potential Embezzlement in Expense Reports',
        'description' => 'Audit identified discrepancies in expense reports submitted by finance officer. Approximately $15,000 in questionable charges over 6 month period. Items include unauthorized hotel stays and personal purchases. Employee suspended pending investigation.',
        'type' => 'Policy Violation',
        'priority' => 'Critical',
        'status' => $ongoing_status,
        'location' => 'Finance Department',
        'department' => 'IT',
        'date' => date('Y-m-d H:i:s', strtotime('-5 days'))
    ],
    
    // RESOLVED STATUS (completed investigations)
    [
        'title' => 'Unauthorized Software Installation',
        'description' => 'Employee installed unlicensed software on work computer in violation of IT policy. Software contained malware that compromised 3 computers on network segment. Machine reimaged and employee received formal warning and compliance training.',
        'type' => 'Policy Violation',
        'priority' => 'Medium',
        'status' => $resolved_status,
        'location' => 'Marketing Department',
        'department' => 'IT',
        'date' => date('Y-m-d H:i:s', strtotime('-30 days'))
    ],
    [
        'title' => 'Water Damage from Burst Pipe',
        'description' => 'Burst water pipe in ceiling damaged equipment and documents in storage room. Leak discovered early morning by cleaning crew. Facilities contained damage, water remediation completed. Insurance claim filed and approved.',
        'type' => 'Safety Concern',
        'priority' => 'High',
        'status' => $resolved_status,
        'location' => 'Storage Room C, Floor 3',
        'department' => 'Facilities',
        'date' => date('Y-m-d H:i:s', strtotime('-45 days'))
    ],
    [
        'title' => 'Counterfeit Office Supplies Investigation',
        'description' => 'Investigation revealed that office supplies vendor was providing counterfeit toner cartridges. Approximately $3,500 in fraudulent purchases identified. Vendor contract terminated and legal action initiated. All toner supplies recalled and replaced.',
        'type' => 'Theft',
        'priority' => 'Medium',
        'status' => $resolved_status,
        'location' => 'Procurement Department',
        'department' => 'Operations',
        'date' => date('Y-m-d H:i:s', strtotime('-35 days'))
    ],
    [
        'title' => 'False Alarm - Intruder Alert System',
        'description' => 'After-hours motion detected security alarm triggered response. Investigation showed false alarm caused by employee working late who forgot to disable sensor. Employee documented in building security log and reminded of proper after-hours notification procedures.',
        'type' => 'Other',
        'priority' => 'Low',
        'status' => $resolved_status,
        'location' => 'Administration Building',
        'department' => 'Security',
        'date' => date('Y-m-d H:i:s', strtotime('-25 days'))
    ],
    [
        'title' => 'Missing Petty Cash Box - SOLVED',
        'description' => 'Petty cash box containing $800 missing from reception desk. Investigation revealed cleaning crew member mistakenly placed box in bin intended for disposal. Cash recovered intact. Procedure updated to secure cash boxes during after-hours cleaning.',
        'type' => 'Theft',
        'priority' => 'Medium',
        'status' => $resolved_status,
        'location' => 'Reception Desk, Lobby',
        'department' => 'Operations',
        'date' => date('Y-m-d H:i:s', strtotime('-40 days'))
    ],
    [
        'title' => 'Password Breach - Compromised Account Secured',
        'description' => 'Employee email account compromised and used to send phishing emails to vendors. Password likely obtained from personal email breach. Account secured, password reset, and employee completed security awareness training. Vendor notifications sent.',
        'type' => 'System Breach',
        'priority' => 'High',
        'status' => $resolved_status,
        'location' => 'Corporate Email System',
        'department' => 'IT',
        'date' => date('Y-m-d H:i:s', strtotime('-50 days'))
    ],
];

// Add incidents
$output = "<div style='background: white; padding: 30px; border-radius: 8px; max-width: 800px; margin: 20px auto;'>";
$output .= "<h2 style='color: #667eea; margin-bottom: 20px;'>📊 Adding More Sample Data...</h2>";
$output .= "<table style='width: 100%; border-collapse: collapse;'>";
$output .= "<tr style='background: #f0f0f0;'><th style='padding: 10px; text-align: left; border: 1px solid #ddd;'>Incident</th><th style='padding: 10px; text-align: left; border: 1px solid #ddd;'>Status</th></tr>";

foreach ($incidents as $inc) {
    // Check if incident exists
    $title = $conn->real_escape_string($inc['title']);
    $check = $conn->query("SELECT incident_id FROM incidents WHERE incident_title = '$title'");
    
    if ($check->num_rows === 0) {
        $desc = $conn->real_escape_string($inc['description']);
        $type_id = $types[$inc['type']] ?? 1;
        $priority_id = $priorities[$inc['priority']] ?? 2;
        $dept_id = $departments[$inc['department']] ?? 1;
        $location = $conn->real_escape_string($inc['location']);
        $status = $inc['status'];
        $date = $inc['date'];
        
        $sql = "INSERT INTO incidents (incident_title, description, incident_type_id, priority_id, status_id, reported_by, department_id, incident_date, location, created_at)
                VALUES ('$title', '$desc', $type_id, $priority_id, $status, $admin_id, $dept_id, '$date', '$location', NOW())";
        
        if ($conn->query($sql)) {
            $incident_id = $conn->insert_id;
            $added++;
            
            // Get status name
            $status_name = ['1' => 'Open', '2' => 'Ongoing', '3' => 'Resolved'][$status] ?? 'Open';
            
            // Assign to random investigator
            if (!empty($investigators)) {
                $inv_id = $investigators[array_rand($investigators)];
                $conn->query("INSERT INTO assignments (incident_id, assigned_to, assigned_by, assignment_status)
                             VALUES ($incident_id, $inv_id, $admin_id, 'active')");
            }
            
            $icon = $status_name === 'Open' ? '🔵' : ($status_name === 'Ongoing' ? '🟡' : '🟢');
            $output .= "<tr><td style='padding: 10px; border: 1px solid #ddd;'>{$inc['title']}</td>";
            $output .= "<td style='padding: 10px; border: 1px solid #ddd;'>$icon $status_name</td></tr>";
        }
    }
}

$output .= "</table>";
$output .= "<div style='margin-top: 30px; padding: 20px; background: #e8f5e9; border-radius: 8px; border-left: 4px solid #4caf50;'>";
$output .= "<h3 style='color: #2e7d32; margin-top: 0;'>✅ Success!</h3>";
$output .= "<p style='color: #333; margin: 5px 0;'><strong>Added $added new incidents</strong></p>";
$output .= "<p style='color: #666; font-size: 14px; margin: 10px 0;'>";
$output .= "The dashboard now shows:<br>";
$output .= "🔵 <strong>Open Cases:</strong> 3 incidents (need attention)<br>";
$output .= "🟡 <strong>Ongoing:</strong> 7 incidents (under investigation)<br>";
$output .= "🟢 <strong>Resolved:</strong> 6 incidents (completed)<br>";
$output .= "</p>";
$output .= "<p style='margin-top: 20px;'>";
$output .= "<a href='pages/dashboard.php' style='background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px;'>📊 View Dashboard</a>";
$output .= "<a href='pages/incidents.php' style='background: #764ba2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>📋 View All Incidents</a>";
$output .= "</p>";
$output .= "</div>";
$output .= "</div>";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add More Sample Data - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>
    <?php echo $output; ?>
</body>
</html>
