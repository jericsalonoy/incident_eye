<?php
/**
 * IncidentEye - CLI Sample Data Generator
 * Run this from command line: php populate-cli.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "incident_eye";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

echo "✅ Connected to database\n";

// Get IDs
$admin_id = 1; // Default admin user ID

$open_status = 1;
$ongoing_status = 2;
$resolved_status = 3;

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
$result = $conn->query("SELECT user_id FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Investigator') AND status = 'active' LIMIT 5");
while ($row = $result->fetch_assoc()) {
    $investigators[] = $row['user_id'];
}

if (empty($investigators)) {
    echo "⚠️  No active investigators found. Creating one...\n";
    $password_hash = password_hash('investigator123', PASSWORD_BCRYPT);
    $conn->query("INSERT INTO users (full_name, email, password, role_id, department_id, status) 
                  VALUES ('Sample Investigator', 'investigator@incident.local', '$password_hash', 2, 1, 'active')");
    $investigators[] = $conn->insert_id;
    echo "✅ Created sample investigator\n";
}

// Sample Data
$incidents = [
    // OPEN
    ['title' => 'Suspicious USB Found in Cafeteria', 'desc' => 'An unknown USB drive was found on a table in the employee cafeteria. Device was immediately confiscated and quarantined per security protocol.', 'type' => 'System Breach', 'priority' => 'High', 'status' => $open_status, 'loc' => 'Cafeteria', 'dept' => 'Security', 'date' => date('Y-m-d H:i:s', strtotime('-1 day'))],
    ['title' => 'Unusual Network Activity Detected', 'desc' => 'Network monitoring tools detected unusual data transmission patterns from accounting department workstation. Large file transfers to external IP at 2 AM.', 'type' => 'System Breach', 'priority' => 'Critical', 'status' => $open_status, 'loc' => 'Accounting Dept', 'dept' => 'IT', 'date' => date('Y-m-d H:i:s', strtotime('-12 hours'))],
    ['title' => 'Employee Badge Not Deactivated After Termination', 'desc' => 'Former employee discovered gaining access to building after termination. Badge access logs show 3 unauthorized entries.', 'type' => 'Policy Violation', 'priority' => 'Medium', 'status' => $open_status, 'loc' => 'Main Entrance', 'dept' => 'Security', 'date' => date('Y-m-d H:i:s', strtotime('-18 hours'))],
    
    // ONGOING
    ['title' => 'Laptop Theft from Conference Room', 'desc' => 'Apple MacBook Pro stolen from locked conference room during lunch hours. Device contained client presentations and contracts. Tracking software activated.', 'type' => 'Theft', 'priority' => 'High', 'status' => $ongoing_status, 'loc' => 'Conference Room B', 'dept' => 'Operations', 'date' => date('Y-m-d H:i:s', strtotime('-4 days'))],
    ['title' => 'Harassment in Workplace - Ongoing Investigation', 'desc' => 'Multiple complaints filed against a department manager regarding unprofessional behavior. HR has documented 5 separate incidents from different employees. Manager placed on administrative leave.', 'type' => 'Harassment', 'priority' => 'High', 'status' => $ongoing_status, 'loc' => 'Sales Department', 'dept' => 'HR', 'date' => date('Y-m-d H:i:s', strtotime('-8 days'))],
    ['title' => 'Database Backup Missing from Vault', 'desc' => 'Weekly database backup tape missing from secure vault. Last verified inventory 2026-02-04. Critical backup containing 6 months of transaction data.', 'type' => 'Theft', 'priority' => 'Critical', 'status' => $ongoing_status, 'loc' => 'Data Vault', 'dept' => 'IT', 'date' => date('Y-m-d H:i:s', strtotime('-6 days'))],
    ['title' => 'Safety Equipment Tampering Suspected', 'desc' => 'Fire extinguishers on 2nd floor found with tampered seals. 7 units affected. All units marked out of service pending inspection.', 'type' => 'Safety Concern', 'priority' => 'High', 'status' => $ongoing_status, 'loc' => 'Building A Floor 2', 'dept' => 'Facilities', 'date' => date('Y-m-d H:i:s', strtotime('-3 days'))],
    ['title' => 'Potential Embezzlement in Expense Reports', 'desc' => 'Audit identified discrepancies in expense reports. Approximately $15,000 in questionable charges over 6 month period. Employee suspended pending investigation.', 'type' => 'Policy Violation', 'priority' => 'Critical', 'status' => $ongoing_status, 'loc' => 'Finance Department', 'dept' => 'IT', 'date' => date('Y-m-d H:i:s', strtotime('-5 days'))],
    ['title' => 'Unauthorized Data Export Detected', 'desc' => 'Large data export detected from HR system to external location. Files contained employee personal information and salary details. Access logs under review.', 'type' => 'System Breach', 'priority' => 'Critical', 'status' => $ongoing_status, 'loc' => 'HR Server Room', 'dept' => 'IT', 'date' => date('Y-m-d H:i:s', strtotime('-2 days'))],
    
    // RESOLVED
    ['title' => 'Unauthorized Software Installation', 'desc' => 'Employee installed unlicensed software on work computer. Software contained malware. Machine reimaged and employee received formal warning.', 'type' => 'Policy Violation', 'priority' => 'Medium', 'status' => $resolved_status, 'loc' => 'Marketing Dept', 'dept' => 'IT', 'date' => date('Y-m-d H:i:s', strtotime('-30 days'))],
    ['title' => 'Water Damage from Burst Pipe', 'desc' => 'Burst water pipe in ceiling damaged equipment and documents in storage room. Leak discovered early morning. Facilities contained damage and water remediation completed.', 'type' => 'Safety Concern', 'priority' => 'High', 'status' => $resolved_status, 'loc' => 'Storage Room', 'dept' => 'Facilities', 'date' => date('Y-m-d H:i:s', strtotime('-45 days'))],
    ['title' => 'Counterfeit Office Supplies Investigation', 'desc' => 'Investigation revealed office supplies vendor was providing counterfeit toner cartridges. Approximately $3,500 identified. Vendor contract terminated.', 'type' => 'Theft', 'priority' => 'Medium', 'status' => $resolved_status, 'loc' => 'Procurement', 'dept' => 'Operations', 'date' => date('Y-m-d H:i:s', strtotime('-35 days'))],
    ['title' => 'False Alarm - Intruder Alert System', 'desc' => 'After-hours motion detected. Investigation showed false alarm caused by employee working late who forgot to disable sensor.', 'type' => 'Other', 'priority' => 'Low', 'status' => $resolved_status, 'loc' => 'Admin Building', 'dept' => 'Security', 'date' => date('Y-m-d H:i:s', strtotime('-25 days'))],
    ['title' => 'Missing Petty Cash Box - SOLVED', 'desc' => 'Petty cash box containing $800 missing from reception desk. Investigation revealed cleaning crew member mistakenly placed box in disposal bin. Cash recovered intact.', 'type' => 'Theft', 'priority' => 'Medium', 'status' => $resolved_status, 'loc' => 'Reception', 'dept' => 'Operations', 'date' => date('Y-m-d H:i:s', strtotime('-40 days'))],
    ['title' => 'Password Breach - Compromised Account Secured', 'desc' => 'Employee email account compromised and used to send phishing emails. Password reset and security training completed. Vendor notifications sent.', 'type' => 'System Breach', 'priority' => 'High', 'status' => $resolved_status, 'loc' => 'Email System', 'dept' => 'IT', 'date' => date('Y-m-d H:i:s', strtotime('-50 days'))],
];

echo "\n📊 Adding sample incidents...\n";
echo str_repeat("-", 60) . "\n";

$added = 0;
foreach ($incidents as $inc) {
    $title = $conn->real_escape_string($inc['title']);
    $check = $conn->query("SELECT incident_id FROM incidents WHERE incident_title = '$title'");
    
    if ($check->num_rows === 0) {
        $desc = $conn->real_escape_string($inc['desc']);
        $type_id = $types[$inc['type']] ?? 1;
        $priority_id = $priorities[$inc['priority']] ?? 2;
        $dept_id = $departments[$inc['dept']] ?? 1;
        $loc = $conn->real_escape_string($inc['loc']);
        $status = $inc['status'];
        $date = $inc['date'];
        
        $sql = "INSERT INTO incidents (incident_title, description, incident_type_id, priority_id, status_id, reported_by, department_id, incident_date, location, created_at)
                VALUES ('$title', '$desc', $type_id, $priority_id, $status, $admin_id, $dept_id, '$date', '$loc', NOW())";
        
        if ($conn->query($sql)) {
            $incident_id = $conn->insert_id;
            $added++;
            
            // Assign to random investigator
            $inv_id = $investigators[array_rand($investigators)];
            $conn->query("INSERT INTO assignments (incident_id, assigned_to, assigned_by, assignment_status)
                         VALUES ($incident_id, $inv_id, $admin_id, 'active')");
            
            $status_name = ['1' => 'Open', '2' => 'Ongoing', '3' => 'Resolved'][$status] ?? 'Open';
            echo "✅ #{$incident_id} - {$inc['title']} [{$status_name}]\n";
        } else {
            echo "❌ Failed: {$inc['title']}\n";
        }
    } else {
        echo "⏭️  Skipped (exists): {$inc['title']}\n";
    }
}

echo str_repeat("-", 60) . "\n";
echo "\n🎉 COMPLETE!\n";
echo "✅ Added $added new incidents\n";
echo "✅ All incidents assigned to investigators\n\n";

// Count by status
$open = $conn->query("SELECT COUNT(*) as c FROM incidents WHERE status_id = 1")->fetch_assoc()['c'];
$ongoing = $conn->query("SELECT COUNT(*) as c FROM incidents WHERE status_id = 2")->fetch_assoc()['c'];
$resolved = $conn->query("SELECT COUNT(*) as c FROM incidents WHERE status_id = 3")->fetch_assoc()['c'];

echo "📊 Dashboard Stats:\n";
echo "   🔵 Open Cases: $open\n";
echo "   🟡 Ongoing: $ongoing\n";
echo "   🟢 Resolved: $resolved\n\n";

echo "✨ Now open your browser to see the updated dashboard!\n";
echo "   http://localhost/incident_eye/pages/dashboard.php\n";

$conn->close();
?>
