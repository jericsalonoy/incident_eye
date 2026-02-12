<?php
/**
 * IncidentEye - Populate Sample Data
 * Run this from your browser: http://localhost/incident_eye/populate-sample-data.php
 * This script adds comprehensive test data for development
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'includes/config.php';

function addSampleData() {
    global $conn;
    
    try {
        // Get Admin ID
        $result = $conn->query("SELECT user_id FROM users WHERE role_id = (SELECT role_id FROM roles WHERE role_name = 'Admin') LIMIT 1");
        $admin = $result->fetch_assoc();
        $admin_id = $admin['user_id'];

        // Create Sample Investigators
        $investigators = [
            [
                'name' => 'John Detective',
                'email' => 'john.detective@incident.com',
                'phone' => '555-0101',
                'department' => 'Security'
            ],
            [
                'name' => 'Sarah Investigator',
                'email' => 'sarah.inv@incident.com',
                'phone' => '555-0102',
                'department' => 'Compliance'
            ],
            [
                'name' => 'Michael Security',
                'email' => 'michael.sec@incident.com',
                'phone' => '555-0103',
                'department' => 'Security'
            ],
            [
                'name' => 'Emily Risk',
                'email' => 'emily.risk@incident.com',
                'phone' => '555-0104',
                'department' => 'Risk Management'
            ]
        ];

        $investigator_ids = [];
        foreach ($investigators as $inv) {
            $check = $conn->query("SELECT user_id FROM users WHERE email = '{$inv['email']}'");
            if ($check->num_rows === 0) {
                $password_hash = password_hash('Password123!', PASSWORD_BCRYPT);
                $role_result = $conn->query("SELECT role_id FROM roles WHERE role_name = 'Investigator'");
                $role = $role_result->fetch_assoc();
                
                $dept_result = $conn->query("SELECT department_id FROM departments WHERE department_name = '{$inv['department']}'");
                $dept = $dept_result->fetch_assoc();
                
                $sql = "INSERT INTO users (full_name, email, phone, password_hash, role_id, department_id, status, created_at) 
                        VALUES ('{$conn->real_escape_string($inv['name'])}', '{$inv['email']}', '{$inv['phone']}', '{$password_hash}', {$role['role_id']}, {$dept['department_id']}, 'active', NOW())";
                $conn->query($sql);
                $investigator_ids[] = $conn->insert_id;
            } else {
                $user = $check->fetch_assoc();
                $investigator_ids[] = $user['user_id'];
            }
        }

        // Get incident types
        $types_result = $conn->query("SELECT type_id, type_name FROM incident_types");
        $type_ids = [];
        while ($row = $types_result->fetch_assoc()) {
            $type_ids[$row['type_name']] = $row['type_id'];
        }

        // Create Sample Incidents
        $incidents = [
            [
                'title' => 'Suspicious Activity in Server Room',
                'description' => 'Unauthorized person spotted accessing server room on third floor. Security footage captured individual wearing black hoodie.',
                'type' => 'System Breach',
                'location' => 'Building A - Server Room',
                'department' => 'IT',
                'priority' => 'Critical'
            ],
            [
                'title' => 'Confidential Document Missing',
                'description' => 'Three confidential project files missing from secure cabinet. Last seen during morning shift. Files contained client contract information.',
                'type' => 'Theft',
                'location' => 'Building B - Floor 2, Room 205',
                'department' => 'Legal',
                'priority' => 'High'
            ],
            [
                'title' => 'Facility Vandalism - Parking Lot',
                'description' => 'Multiple vehicles vandalized in parking lot. Graffiti found on walls. Estimated damage $5,000+.',
                'type' => 'Property Damage',
                'location' => 'Parking Lot B',
                'department' => 'Facilities',
                'priority' => 'Medium'
            ],
            [
                'title' => 'Verbal Altercation Between Employees',
                'description' => 'Two employees had heated argument in break room. Witnesses reported raised voices and offensive language. Potential harassment concern.',
                'type' => 'Verbal Threat',
                'location' => 'Building A - Break Room',
                'department' => 'HR',
                'priority' => 'Medium'
            ],
            [
                'title' => 'System Data Breach Attempt',
                'description' => 'Multiple failed login attempts detected on finance system. IP traced to external location. Security team implementing additional protections.',
                'type' => 'Unauthorized Access',
                'location' => 'Finance Department - Server',
                'department' => 'IT',
                'priority' => 'Critical'
            ],
            [
                'title' => 'Inventory Discrepancy',
                'description' => 'Significant shortage found in warehouse inventory during quarterly audit. 47 items unaccounted for. Investigation to determine if theft or accounting error.',
                'type' => 'Theft',
                'location' => 'Warehouse - Main Storage',
                'department' => 'Inventory',
                'priority' => 'High'
            ],
            [
                'title' => 'Equipment Damage in Lab',
                'description' => 'Expensive laboratory equipment damaged. Appears to be intentional. Repair cost estimated at $8,000. Video footage being reviewed.',
                'type' => 'Property Damage',
                'location' => 'Research Lab - Building C',
                'department' => 'Research',
                'priority' => 'High'
            ]
        ];

        $incident_ids = [];
        $priority_map = ['Low' => 1, 'Medium' => 2, 'High' => 3, 'Critical' => 4];
        
        foreach ($incidents as $inc) {
            $check = $conn->query("SELECT incident_id FROM incidents WHERE incident_title = '{$conn->real_escape_string($inc['title'])}'");
            if ($check->num_rows === 0) {
                $priority_id = $priority_map[$inc['priority']];
                
                $type_id = isset($type_ids[$inc['type']]) ? $type_ids[$inc['type']] : 1;
                $dept_result = $conn->query("SELECT department_id FROM departments WHERE department_name = '{$inc['department']}'");
                $dept = $dept_result->fetch_assoc();
                
                $sql = "INSERT INTO incidents (incident_title, description, incident_date, type_id, location, priority_level_id, department_id, reported_by, incident_status_id, created_at) 
                        VALUES ('{$conn->real_escape_string($inc['title'])}', '{$conn->real_escape_string($inc['description'])}', NOW(), $type_id, '{$conn->real_escape_string($inc['location'])}', $priority_id, {$dept['department_id']}, $admin_id, 1, NOW())";
                
                if ($conn->query($sql)) {
                    $incident_ids[] = $conn->insert_id;
                }
            } else {
                $existing = $check->fetch_assoc();
                $incident_ids[] = $existing['incident_id'];
            }
        }

        // Assign Investigators to Incidents
        for ($i = 0; $i < count($incident_ids); $i++) {
            $investigator_id = $investigator_ids[$i % count($investigator_ids)];
            $check = $conn->query("SELECT assignment_id FROM assignments WHERE incident_id = {$incident_ids[$i]}");
            if ($check->num_rows === 0) {
                $conn->query("INSERT INTO assignments (incident_id, assigned_to, assigned_by, assignment_date, notes) 
                            VALUES ({$incident_ids[$i]}, $investigator_id, $admin_id, NOW(), 'Automatically assigned for investigation')");
            }
        }

        // Create sample evidence files list (just database records - no actual files)
        $evidence_samples = [
            ['incident_index' => 0, 'name' => 'server-room-footage.mp4', 'type' => 'video/mp4'],
            ['incident_index' => 0, 'name' => 'access-log-2026-02-11.pdf', 'type' => 'application/pdf'],
            ['incident_index' => 1, 'name' => 'cabinet-inventory.xlsx', 'type' => 'application/vnd.ms-excel'],
            ['incident_index' => 1, 'name' => 'witness-statement.docx', 'type' => 'application/msword'],
            ['incident_index' => 2, 'name' => 'parking-lot-photos.jpg', 'type' => 'image/jpeg'],
            ['incident_index' => 2, 'name' => 'damage-assessment.pdf', 'type' => 'application/pdf'],
            ['incident_index' => 4, 'name' => 'failed-login-log.txt', 'type' => 'text/plain'],
            ['incident_index' => 4, 'name' => 'ip-location-analysis.pdf', 'type' => 'application/pdf'],
            ['incident_index' => 5, 'name' => 'inventory-audit-report.xlsx', 'type' => 'application/vnd.ms-excel'],
            ['incident_index' => 6, 'name' => 'lab-equipment-photos.jpg', 'type' => 'image/jpeg'],
        ];

        foreach ($evidence_samples as $evidence) {
            if (isset($incident_ids[$evidence['incident_index']])) {
                $incident_id = $incident_ids[$evidence['incident_index']];
                $check = $conn->query("SELECT evidence_id FROM evidence WHERE incident_id = $incident_id AND file_name = '{$evidence['name']}'");
                if ($check->num_rows === 0) {
                    $file_path = md5($evidence['name'] . time()) . '.tmp';
                    $conn->query("INSERT INTO evidence (incident_id, file_name, file_type, file_path, uploaded_by, uploaded_at) 
                                VALUES ($incident_id, '{$conn->real_escape_string($evidence['name'])}', '{$evidence['type']}', '$file_path', $admin_id, NOW())");
                }
            }
        }

        $output = '<div style="background: #f0f8ff; border: 2px solid #667eea; padding: 20px; border-radius: 8px; font-family: Arial, sans-serif; margin: 20px;">';
        $output .= '<h2 style="color: #667eea;">✓ Sample Data Successfully Added!</h2>';
        $output .= '<p style="color: #333; font-size: 16px;"><strong>Summary:</strong></p>';
        $output .= '<ul style="color: #555; font-size: 14px; line-height: 1.8;">';
        $output .= '<li>✓ Added ' . count($investigators) . ' Sample Investigators</li>';
        $output .= '<li>✓ Created ' . count($incident_ids) . ' Test Incidents</li>';
        $output .= '<li>✓ Added ' . count($evidence_samples) . ' Evidence Records</li>';
        $output .= '<li>✓ Assigned Investigators to All Incidents</li>';
        $output .= '</ul>';
        
        $output .= '<p style="color: #666; margin-top: 20px; font-size: 14px;">';
        $output .= '<strong>Test Account Credentials:</strong><br>';
        foreach ($investigators as $inv) {
            $output .= '📧 <code>' . $inv['email'] . '</code> | Password: <code style="background: #f0f0f0; padding: 2px 5px;">Password123!</code><br>';
        }
        $output .= '</p>';
        
        $output .= '<p style="color: #666; margin-top: 20px; font-size: 13px;">';
        $output .= '💡 <strong>What to Test:</strong> Click on any incident to test the professional auto-refresh feature. Upload evidence or assign a new investigator to see real-time updates!<br>';
        $output .= '<a href="pages/incidents.php" style="color: #667eea; text-decoration: none; font-weight: bold; display: inline-block; margin-top: 10px;">→ View Incidents List</a>';
        $output .= '</p>';
        $output .= '</div>';

        return $output;

    } catch (Exception $e) {
        return '<div style="background: #ffe0e0; border: 2px solid #cc0000; padding: 20px; border-radius: 8px; color: #cc0000;">' .
               '<h3>Error Adding Sample Data</h3><p>' . $e->getMessage() . '</p>' .
               '<p>' . $conn->error . '</p></div>';
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Generate Sample Data - IncidentEye</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI'; }
        .container-center { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 600px; }
        h1 { color: #667eea; margin-bottom: 30px; text-align: center; }
        .info-box { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #667eea; }
        .btn-primary { background: #667eea; border: none; padding: 12px 24px; font-size: 16px; }
        .btn-primary:hover { background: #764ba2; }
    </style>
</head>
<body>
    <div class="container-center">
        <h1><i class="fas fa-database"></i> Sample Data Generator</h1>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
            echo addSampleData();
        } else {
            ?>
            <div class="info-box">
                <p style="color: #333; margin: 0; font-size: 15px;">
                    <strong>This will create:</strong><br>
                    ✓ 4 test investigator accounts<br>
                    ✓ 7 realistic incidents with detailed descriptions<br>
                    ✓ 10 evidence records<br>
                    ✓ Pre-assigned investigators to incidents<br>
                </p>
            </div>

            <form method="POST">
                <button type="submit" name="confirm" value="1" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-plus-circle"></i> Generate Sample Data Now
                </button>
            </form>

            <p style="text-align: center; color: #999; font-size: 13px; margin-top: 20px;">
                This action is safe. You can run it multiple times without duplicating data.
            </p>
            <?php
        }
        ?>
    </div>
</body>
</html>
$harassment_type = $conn->query("SELECT incident_type_id FROM incident_types WHERE type_name = 'Harassment'")->fetch_assoc()['incident_type_id'];
$vandalism_type = $conn->query("SELECT incident_type_id FROM incident_types WHERE type_name = 'Vandalism'")->fetch_assoc()['incident_type_id'];
$safety_type = $conn->query("SELECT incident_type_id FROM incident_types WHERE type_name = 'Safety Concern'")->fetch_assoc()['incident_type_id'];
$policy_type = $conn->query("SELECT incident_type_id FROM incident_types WHERE type_name = 'Policy Violation'")->fetch_assoc()['incident_type_id'];

echo "Creating sample users...\n";

// Create sample users
$sample_users = [
    ['name' => 'John Detective', 'email' => 'john.detective@incidenteye.local', 'role' => $investigator_role, 'dept' => $security_dept],
    ['name' => 'Sarah Investigator', 'email' => 'sarah.investigator@incidenteye.local', 'role' => $investigator_role, 'dept' => $security_dept],
    ['name' => 'Mike IT', 'email' => 'mike.it@incidenteye.local', 'role' => $investigator_role, 'dept' => $it_dept],
    ['name' => 'Lisa Staff', 'email' => 'lisa.staff@incidenteye.local', 'role' => $staff_role, 'dept' => $admin_dept],
    ['name' => 'Tom Security', 'email' => 'tom.security@incidenteye.local', 'role' => $staff_role, 'dept' => $security_dept],
];

$user_ids = [$admin_user]; // Start with admin user

foreach ($sample_users as $user) {
    $check = $conn->query("SELECT user_id FROM users WHERE email = '{$user['email']}'");
    if ($check->num_rows == 0) {
        $hashed = password_hash('password123', PASSWORD_BCRYPT);
        $insert = "INSERT INTO users (full_name, email, password, role_id, department_id, status, phone) 
                   VALUES ('{$user['name']}', '{$user['email']}', '$hashed', {$user['role']}, {$user['dept']}, 'active', '+1-555-0100')";
        if ($conn->query($insert)) {
            $user_ids[] = $conn->insert_id;
            echo "✓ Created user: {$user['name']}\n";
        }
    } else {
        $user_ids[] = $check->fetch_assoc()['user_id'];
    }
}

echo "\nCreating sample incidents...\n";

// Sample incidents data
$sample_incidents = [
    [
        'title' => 'Unauthorized Server Access Attempt',
        'description' => 'Multiple failed login attempts detected on production server from unknown IP address. System logs show 47 attempts in 30 minutes from 192.168.1.100. Attempted access to database admin account.',
        'type' => $breach_type,
        'priority' => $critical_priority,
        'status' => $ongoing_status,
        'reported_by' => $user_ids[0],
        'department' => $it_dept,
        'location' => 'Server Room A, Building 2',
        'date' => date('Y-m-d H:i:s', strtotime('-5 days'))
    ],
    [
        'title' => 'Office Equipment Theft',
        'description' => 'Three laptops reported missing from the IT department storage room. Last inventory check was 2 weeks ago. Laptops were HP ProBook 650 G8 series with confidential company data. Badge access logs show unauthorized entry on 2026-02-09.',
        'type' => $theft_type,
        'priority' => $high_priority,
        'status' => $ongoing_status,
        'reported_by' => $user_ids[1],
        'department' => $security_dept,
        'location' => 'IT Department, Room 201',
        'date' => date('Y-m-d H:i:s', strtotime('-3 days'))
    ],
    [
        'title' => 'Employee Harassment Complaint',
        'description' => 'Employee in HR department filed complaint regarding ongoing workplace harassment by supervisor. Incident occurred over several weeks with inappropriate comments and exclusionary behavior in team meetings. Multiple witnesses have been identified.',
        'type' => $harassment_type,
        'priority' => $high_priority,
        'status' => $ongoing_status,
        'reported_by' => $user_ids[2],
        'department' => $admin_dept,
        'location' => 'HR Department',
        'date' => date('Y-m-d H:i:s', strtotime('-7 days'))
    ],
    [
        'title' => 'Vandalism in Parking Lot',
        'description' => 'Multiple employee vehicles damaged in company parking lot. Total of 5 vehicles affected with key scratches and broken mirrors. Occurred between 19:00 and 07:00. Security camera footage reviewed.',
        'type' => $vandalism_type,
        'priority' => $medium_priority,
        'status' => $resolved_status,
        'reported_by' => $user_ids[3],
        'department' => $security_dept,
        'location' => 'Main Parking Lot',
        'date' => date('Y-m-d H:i:s', strtotime('-10 days'))
    ],
    [
        'title' => 'Chemical Spill in Laboratory',
        'description' => 'Small chemical spill in chemistry lab discovered during morning inspection. Approximately 2 liters of acetone spilled on floor. Area immediately cordoned off. Safety data sheet consulted and proper disposal procedures followed.',
        'type' => $safety_type,
        'priority' => $high_priority,
        'status' => $resolved_status,
        'reported_by' => $user_ids[4],
        'department' => $security_dept,
        'location' => 'Chemistry Lab, Building 1',
        'date' => date('Y-m-d H:i:s', strtotime('-15 days'))
    ],
    [
        'title' => 'Data Backup Policy Violation',
        'description' => 'Department found to be storing confidential backup files on personal cloud storage instead of corporate secure servers. Files contained customer data and contract information. Policy review training mandatory.',
        'type' => $policy_type,
        'priority' => $high_priority,
        'status' => $resolved_status,
        'reported_by' => $user_ids[0],
        'department' => $it_dept,
        'location' => 'Finance Department',
        'date' => date('Y-m-d H:i:s', strtotime('-20 days'))
    ],
    [
        'title' => 'Suspicious Email Phishing Campaign',
        'description' => 'Employees received suspicious emails impersonating IT department requesting password changes. Total of 23 employees initially fell for the phishing attempt. No actual credentials compromised as initial requests were identified.',
        'type' => $breach_type,
        'priority' => $high_priority,
        'status' => $open_status,
        'reported_by' => $user_ids[2],
        'department' => $it_dept,
        'location' => 'Corporate Email System',
        'date' => date('Y-m-d H:i:s', strtotime('-4 days'))
    ],
    [
        'title' => 'Missing Confidential Documents',
        'description' => 'Several folders of confidential client contracts reported missing from secured filing cabinet in legal department. Last seen inventory 2026-02-05. Filing cabinet shows signs of forced entry with lock damaged. High-value contracts involved.',
        'type' => $theft_type,
        'priority' => $critical_priority,
        'status' => $ongoing_status,
        'reported_by' => $user_ids[1],
        'department' => $security_dept,
        'location' => 'Legal Department, Secure Room',
        'date' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
];

$incident_ids = [];

foreach ($sample_incidents as $incident) {
    $title = $conn->real_escape_string($incident['title']);
    $desc = $conn->real_escape_string($incident['description']);
    $insert = "INSERT INTO incidents (incident_title, description, incident_type_id, priority_id, status_id, reported_by, department_id, incident_date, location, created_at)
               VALUES ('$title', '$desc', {$incident['type']}, {$incident['priority']}, {$incident['status']}, {$incident['reported_by']}, {$incident['department']}, '{$incident['date']}', '{$incident['location']}', NOW())";
    
    if ($conn->query($insert)) {
        $id = $conn->insert_id;
        $incident_ids[] = $id;
        echo "✓ Created incident: {$incident['title']}\n";
    }
}

echo "\nCreating sample assignments...\n";

// Assign incidents to investigators
$assignments = [
    ['incident' => 0, 'investigator' => 1],
    ['incident' => 1, 'investigator' => 0],
    ['incident' => 2, 'investigator' => 1],
    ['incident' => 3, 'investigator' => 2],
    ['incident' => 4, 'investigator' => 2],
    ['incident' => 5, 'investigator' => 0],
    ['incident' => 6, 'investigator' => 2],
    ['incident' => 7, 'investigator' => 1],
];

foreach ($assignments as $assign) {
    $inc_id = $incident_ids[$assign['incident']] ?? null;
    $inv_id = $user_ids[$assign['investigator'] + 1] ?? null;
    
    if ($inc_id && $inv_id) {
        $insert = "INSERT INTO assignments (incident_id, assigned_to, assigned_by, assignment_status, notes)
                   VALUES ($inc_id, $inv_id, $admin_user, 'active', 'Assigned for investigation and analysis')";
        if ($conn->query($insert)) {
            echo "✓ Assigned incident #$inc_id to investigator\n";
        }
    }
}

echo "\nCreating sample evidence files...\n";

// Sample evidence
$evidence_samples = [
    ['incident' => 0, 'name' => 'server-access-logs-2026-02-06.pdf', 'type' => 'pdf', 'description' => 'Complete server access logs showing failed login attempts'],
    ['incident' => 0, 'name' => 'network-traffic-analysis.xlsx', 'type' => 'xlsx', 'description' => 'Network traffic analysis from security monitoring'],
    ['incident' => 1, 'name' => 'inventory-spreadsheet.xlsx', 'type' => 'xlsx', 'description' => 'Latest inventory record before theft'],
    ['incident' => 1, 'name' => 'badge-access-logs.pdf', 'type' => 'pdf', 'description' => 'Physical access badge logs for storage room'],
    ['incident' => 2, 'name' => 'witness-statement-1.docx', 'type' => 'docx', 'description' => 'Witness statement from coworker'],
    ['incident' => 2, 'name' => 'witness-statement-2.docx', 'type' => 'docx', 'description' => 'Witness statement from department head'],
    ['incident' => 3, 'name' => 'security-camera-footage-notes.txt', 'type' => 'txt', 'description' => 'Notes on security camera footage analysis'],
    ['incident' => 3, 'name' => 'incident-photos.pdf', 'type' => 'pdf', 'description' => 'Photos of vehicle damage'],
    ['incident' => 4, 'name' => 'chemical-msds.pdf', 'type' => 'pdf', 'description' => 'Material Safety Data Sheet for acetone'],
    ['incident' => 4, 'name' => 'cleanup-report.docx', 'type' => 'docx', 'description' => 'Chemical spill cleanup and disposal report'],
    ['incident' => 5, 'name' => 'cloud-storage-audit.xlsx', 'type' => 'xlsx', 'description' => 'Audit of unauthorized cloud storage accounts'],
    ['incident' => 5, 'name' => 'data-classification-policy.pdf', 'type' => 'pdf', 'description' => 'Corporate data classification policy'],
    ['incident' => 6, 'name' => 'phishing-email-headers.eml', 'type' => 'txt', 'description' => 'Email headers from phishing emails'],
    ['incident' => 6, 'name' => 'employee-report-list.xlsx', 'type' => 'xlsx', 'description' => 'List of employees who reported phishing emails'],
    ['incident' => 7, 'name' => 'filing-cabinet-inspection-photos.pdf', 'type' => 'pdf', 'description' => 'Photos of damaged filing cabinet lock'],
    ['incident' => 7, 'name' => 'contract-list.xlsx', 'type' => 'xlsx', 'description' => 'List of missing contracts with values'],
];

foreach ($evidence_samples as $evidence) {
    $inc_id = $incident_ids[$evidence['incident']] ?? null;
    
    if ($inc_id) {
        $name = $conn->real_escape_string($evidence['name']);
        $type = $conn->real_escape_string($evidence['type']);
        $desc = $conn->real_escape_string($evidence['description']);
        $file_path = "evidence_{$inc_id}_{$name}";
        
        $insert = "INSERT INTO evidence (incident_id, file_name, file_type, file_path, file_size, description, uploaded_by)
                   VALUES ($inc_id, '$name', '$type', '$file_path', 1024000, '$desc', $admin_user)";
        
        if ($conn->query($insert)) {
            echo "✓ Added evidence file: $name\n";
        }
    }
}

echo "\n=== Sample Data Population Complete! ===\n\n";
echo "✅ Created " . count($sample_incidents) . " sample incidents\n";
echo "✅ Created " . count($sample_users) . " sample users\n";
echo "✅ Created " . count($assignments) . " assignments\n";
echo "✅ Created " . count($evidence_samples) . " evidence entries\n\n";

echo "Sample User Credentials:\n";
echo "------------------------\n";
foreach ($sample_users as $user) {
    echo "Email: {$user['email']}\n";
    echo "Password: password123\n";
    echo "Role: " . ($user['role'] == $investigator_role ? 'Investigator' : 'Staff') . "\n\n";
}

echo "Next Steps:\n";
echo "-----------\n";
echo "1. Login with sample user credentials above\n";
echo "2. View the dashboard to see incident statistics\n";
echo "3. Go to Incidents page to see all sample incidents\n";
echo "4. Go to My Assignments to see your assigned cases\n";
echo "5. Go to Reports to see analytics\n";
echo "6. Go to Activity Logs to see system activity\n";

// Log this activity
log_activity('POPULATE_DATA', 'system', null, 'incidents', 'Sample data populated by admin');

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sample Data Populated</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px; background-color: #f5f7fa;">
    <div class="container" style="max-width: 600px;">
        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">✅ Sample Data Successfully Created!</h4>
            <p>The database has been populated with realistic sample incidents and data.</p>
            <hr>
            <p class="mb-0">
                <a href="pages/dashboard.php" class="btn btn-primary">Go to Dashboard</a>
                <a href="pages/incidents.php" class="btn btn-secondary">View Incidents</a>
                <a href="pages/reports.php" class="btn btn-info">View Reports</a>
            </p>
        </div>
    </div>
</body>
</html>
