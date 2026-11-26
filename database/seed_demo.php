<?php
/**
 * Idempotent Demo Data Seeder for Mar Ephraem Digital Solutions
 * - Preserves all existing users (including Admin, Dena D, Austin J).
 * - Adds Prasad (ADMIN), Ajitha (TEAM_MEMBER), Jino (TEAM_MEMBER) if missing.
 * - Seeds 4 Clients, 5 Projects, key Modules, and the 11 Aster Software QA/Bug Sheet entries.
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';

$db = Database::getConnection();

// 1. Ensure Users exist (leave existing users untouched)
$usersToEnsure = [
    [
        'name' => 'Prasad',
        'email' => 'prasad@marsolutions.local',
        'role' => 'ADMIN',
        'category' => 'STAFF',
        'mobile' => '9876543201',
        'gender' => 'MALE',
    ],
    [
        'name' => 'Ajitha',
        'email' => 'ajitha@marsolutions.local',
        'role' => 'TEAM_MEMBER',
        'category' => 'STAFF',
        'mobile' => '9876543202',
        'gender' => 'FEMALE',
    ],
    [
        'name' => 'Jino',
        'email' => 'jino@marsolutions.local',
        'role' => 'TEAM_MEMBER',
        'category' => 'STAFF',
        'mobile' => '9876543203',
        'gender' => 'MALE',
    ],
];

$findUserByNameOrEmail = $db->prepare("SELECT id, name FROM users WHERE email = :email OR name = :name LIMIT 1");
$insertUser = $db->prepare(
    "INSERT INTO users (name, email, mobile_number, gender, date_of_joining, category, password, role, status)
     VALUES (:name, :email, :mobile, :gender, :doj, :category, :password, :role, 'ACTIVE')"
);

foreach ($usersToEnsure as $u) {
    $findUserByNameOrEmail->execute(['email' => $u['email'], 'name' => $u['name']]);
    if (!$findUserByNameOrEmail->fetch()) {
        $insertUser->execute([
            'name' => $u['name'],
            'email' => $u['email'],
            'mobile' => $u['mobile'],
            'gender' => $u['gender'],
            'doj' => '2026-01-10',
            'category' => $u['category'],
            'password' => password_hash('password', PASSWORD_DEFAULT),
            'role' => $u['role'],
        ]);
    }
}

// Build user lookup map by first name / full name
$userMap = [];
foreach ($db->query("SELECT id, name FROM users")->fetchAll() as $row) {
    $full = strtolower(trim($row['name']));
    $first = explode(' ', $full)[0];
    $userMap[$full] = (int) $row['id'];
    if (!isset($userMap[$first])) {
        $userMap[$first] = (int) $row['id'];
    }
}

// 2. Ensure Clients exist
$clientsData = [
    [
        'client_name' => 'Marthandam People Development Nidhi',
        'address' => 'Marthandam, Tamil Nadu',
        'contact_person' => 'MPDN Office',
        'contact_email' => 'info@mpdnnidhi.local',
        'contact_phone' => '04651-270100',
    ],
    [
        'client_name' => 'Thuckalay Nidhi Ltd.',
        'address' => 'Thuckalay, Tamil Nadu',
        'contact_person' => 'Thuckalay Nidhi Office',
        'contact_email' => 'info@thuckalaynidhi.local',
        'contact_phone' => '04651-250200',
    ],
    [
        'client_name' => 'Aster Public Development Foundation',
        'address' => 'Kanyakumari District, Tamil Nadu',
        'contact_person' => 'Aster Administration',
        'contact_email' => 'info@asterfoundation.local',
        'contact_phone' => '04651-260300',
    ],
    [
        'client_name' => 'Mar Ephraem',
        'address' => 'Malankara Hills, Elavuvilai, Marthandam',
        'contact_person' => 'College Administration',
        'contact_email' => 'office@marephraem.edu.in',
        'contact_phone' => '04651-271111',
    ],
];

$findClient = $db->prepare("SELECT id FROM clients WHERE client_name = :name LIMIT 1");
$insertClient = $db->prepare(
    "INSERT INTO clients (client_name, address, contact_person, contact_email, contact_phone)
     VALUES (:client_name, :address, :contact_person, :contact_email, :contact_phone)"
);

$clientIds = [];
foreach ($clientsData as $c) {
    $findClient->execute(['name' => $c['client_name']]);
    $existingId = $findClient->fetchColumn();
    if ($existingId) {
        $clientIds[$c['client_name']] = (int) $existingId;
    } else {
        $insertClient->execute($c);
        $clientIds[$c['client_name']] = (int) $db->lastInsertId();
    }
}

// 3. Ensure 5 Projects exist
$projectsData = [
    [
        'client' => 'Marthandam People Development Nidhi',
        'project_code' => 'PRJ-MPDN',
        'project_name' => 'MPDN Nidhi Software',
        'description' => 'A specialized software solution for managing Nidhi company operations, including member-related activities and financial transactions.',
        'status' => 'IN_PROGRESS',
        'priority' => 'HIGH',
        'progress_percentage' => 85.00,
        'tech_stack' => 'PHP, MySQL, Bootstrap, JavaScript',
    ],
    [
        'client' => 'Thuckalay Nidhi Ltd.',
        'project_code' => 'PRJ-THUC',
        'project_name' => 'Thuckalay Nidhi Software',
        'description' => 'A financial services management system designed to facilitate Nidhi business operations, account management, and related financial activities.',
        'status' => 'IN_PROGRESS',
        'priority' => 'HIGH',
        'progress_percentage' => 80.00,
        'tech_stack' => 'PHP, MySQL, Bootstrap, JavaScript',
    ],
    [
        'client' => 'Aster Public Development Foundation',
        'project_code' => 'PRJ-ASTE',
        'project_name' => 'Aster Software',
        'description' => 'An integrated software solution focused on supporting financial administration, organizational operations, and institutional management activities.',
        'status' => 'IN_PROGRESS',
        'priority' => 'URGENT',
        'progress_percentage' => 65.00,
        'tech_stack' => 'PHP, MySQL, Chart.js, Bootstrap',
    ],
    [
        'client' => 'Mar Ephraem',
        'project_code' => 'PRJ-MIS',
        'project_name' => 'MIS Software',
        'description' => 'A College Management Information System designed to manage institutional information, administrative records, and various college-related operations.',
        'status' => 'IN_PROGRESS',
        'priority' => 'MEDIUM',
        'progress_percentage' => 90.00,
        'tech_stack' => 'PHP, MySQL, AdminLTE, jQuery',
    ],
    [
        'client' => 'Mar Ephraem',
        'project_code' => 'PRJ-COE',
        'project_name' => 'COE Software',
        'description' => 'An examination management system designed to support the Controller of Examinations in managing examination processes and related academic activities.',
        'status' => 'IN_PROGRESS',
        'priority' => 'HIGH',
        'progress_percentage' => 55.00,
        'tech_stack' => 'PHP, MySQL, Bootstrap 5, DataTables',
    ],
];

$findProject = $db->prepare("SELECT id FROM projects WHERE project_code = :code OR project_name = :name LIMIT 1");
$insertProject = $db->prepare(
    "INSERT INTO projects (client_id, project_code, project_name, project_type, director, staff_coordinator, project_manager, description, start_date, status, priority, progress_percentage, tech_stack, payment_status)
     VALUES (:client_id, :project_code, :project_name, 'ACTIVE', 'Prasad', 'Jino', 'Austin J', :description, '2026-01-15', :status, :priority, :progress_percentage, :tech_stack, 'PARTIAL')"
);

$projectIds = [];
foreach ($projectsData as $p) {
    $findProject->execute(['code' => $p['project_code'], 'name' => $p['project_name']]);
    $existingId = $findProject->fetchColumn();
    if ($existingId) {
        $projectIds[$p['project_name']] = (int) $existingId;
    } else {
        $insertProject->execute([
            'client_id' => $clientIds[$p['client']],
            'project_code' => $p['project_code'],
            'project_name' => $p['project_name'],
            'description' => $p['description'],
            'status' => $p['status'],
            'priority' => $p['priority'],
            'progress_percentage' => $p['progress_percentage'],
            'tech_stack' => $p['tech_stack'],
        ]);
        $projectIds[$p['project_name']] = (int) $db->lastInsertId();
    }
}

// 4. Ensure Modules exist
$modulesByProject = [
    'MPDN Nidhi Software' => ['Share', 'EQNO Accounts Transfer', 'User Settings'],
    'Thuckalay Nidhi Software' => ['Savings Deposit', 'Fixed Deposit', 'Recurring Deposit', 'Mortgage Loan'],
    'Aster Software' => ['Jewel Loan', 'Current Savings', 'Savings Account', 'Reports', 'Personal Loan', 'Daily Savings'],
    'MIS Software' => ['Students', 'Staff', 'Attendance', 'Time Table', 'Course File'],
    'COE Software' => ['Degree Master Directory', 'Elective Course Rules', 'Admin Dashboard'],
];

$findModule = $db->prepare("SELECT id FROM modules WHERE project_id = :pid AND module_name = :mname LIMIT 1");
$insertModule = $db->prepare(
    "INSERT INTO modules (project_id, module_name, status, progress_percentage)
     VALUES (:pid, :mname, 'IN_PROGRESS', 60.00)"
);

foreach ($modulesByProject as $projName => $mods) {
    $pid = $projectIds[$projName] ?? null;
    if (!$pid) continue;
    foreach ($mods as $mName) {
        $findModule->execute(['pid' => $pid, 'mname' => $mName]);
        if (!$findModule->fetchColumn()) {
            $insertModule->execute(['pid' => $pid, 'mname' => $mName]);
        }
    }
}

// 5. Seed the 11 Bug / QA Sheet entries under Aster Software (only if not already present)
$asterProjectId = $projectIds['Aster Software'] ?? null;
$bugsData = [
    [
        'module' => 'Jewel Loan',
        'page' => 'aster-jewel-loan-account-list.php',
        'input' => 'Click on any row',
        'expected' => 'Show details in a popup',
        'actual' => 'Popup displayed with no data',
        'status' => 'PASS',
        'severity' => 'HIGH',
        'priority' => 'CRITICAL',
        'tested_by' => 'prasad',
        'reported_to' => null,
        'fixed_by' => 'prasad',
        'remarks' => 'Issue fixed',
    ],
    [
        'module' => 'Jewel Loan',
        'page' => 'aster-jewel-loan-closed-accounts.php',
        'input' => 'Click on the link',
        'expected' => 'Show closed accounts details',
        'actual' => 'Error',
        'status' => 'PASS',
        'severity' => 'HIGH',
        'priority' => 'CRITICAL',
        'tested_by' => 'prasad',
        'reported_to' => null,
        'fixed_by' => 'prasad',
        'remarks' => 'Issue fixed',
    ],
    [
        'module' => 'Current Savings',
        'page' => 'create-current-sd-account.php',
        'input' => null,
        'expected' => 'Success message should be displayed',
        'actual' => 'Success msg is not displaying',
        'status' => 'FAIL',
        'severity' => 'LOW',
        'priority' => 'CRITICAL',
        'tested_by' => 'ajitha',
        'reported_to' => null,
        'fixed_by' => null,
        'remarks' => null,
    ],
    [
        'module' => 'Current Savings',
        'page' => 'sd-current-payment.php',
        'input' => null,
        'expected' => 'Available balance should match bank summary (48,479.00)',
        'actual' => 'While withdraw it shows Available Balance : ₹ 65079.00, but bank summary has 48,479.00',
        'status' => 'FAIL',
        'severity' => 'HIGH',
        'priority' => 'HIGH',
        'tested_by' => 'ajitha',
        'reported_to' => null,
        'fixed_by' => null,
        'remarks' => null,
    ],
    [
        'module' => 'Savings Account',
        'page' => 'create-current-sd-account.php',
        'input' => 'click amount',
        'expected' => 'Payment modes (cheque, rtgs, upi) amount field should take only numbers',
        'actual' => 'Payment modes (cheque, rtgs, upi ) amount field should be taking only numbers',
        'status' => 'FAIL',
        'severity' => 'LOW',
        'priority' => 'LOW',
        'tested_by' => 'dena',
        'reported_to' => 'ajitha',
        'fixed_by' => null,
        'remarks' => null,
    ],
    [
        'module' => 'Reports',
        'page' => 'ast-cashbook-report.php',
        'input' => null,
        'expected' => 'Fetch only transaction method 1',
        'actual' => 'Fetches all transaction types instead of transaction method 1',
        'status' => 'FAIL',
        'severity' => 'CRITICAL',
        'priority' => 'CRITICAL',
        'tested_by' => 'austin',
        'reported_to' => 'prasad',
        'fixed_by' => null,
        'remarks' => null,
    ],
    [
        'module' => 'Personal Loan',
        'page' => 'pl-account-list.php',
        'input' => 'click on row',
        'expected' => 'pop up should display row details',
        'actual' => 'pop up displayed with no data',
        'status' => 'PASS',
        'severity' => 'HIGH',
        'priority' => 'CRITICAL',
        'tested_by' => 'dena',
        'reported_to' => 'jino',
        'fixed_by' => 'jino',
        'remarks' => 'Issue Fixed',
    ],
    [
        'module' => 'Jewel Loan',
        'page' => 'aster-jewel-loan-receipt.php',
        'input' => 'Select D-Number with Loan Date within 15 days (e.g., 20/11/2026)',
        'expected' => 'Display 15-day policy notice pop-up; activate [15 Days] button; default Interest Till date to 05/12/2026 (Loan Date + 15 days); advance LastPaidDate to 05/12/2026 so Due Date calculates only remaining 15 days.',
        'actual' => 'Pop-up was absent; defaulted date to Today (20/11/2026), causing LastPaidDate to remain unadvanced; re-charged 15 days on re-visit and charged 30 full days on Due Date (45 days total).',
        'status' => 'FAIL',
        'severity' => 'HIGH',
        'priority' => 'HIGH',
        'tested_by' => 'austin',
        'reported_to' => 'dena',
        'fixed_by' => null,
        'remarks' => null,
    ],
    [
        'module' => 'Personal Loan',
        'page' => 'aster-pl-reciept.php',
        'input' => null,
        'expected' => 'Excess amount should be cleared once receipts are deleted',
        'actual' => 'once the receipts are deleted the excess amount still remains',
        'status' => 'FAIL',
        'severity' => 'CRITICAL',
        'priority' => 'HIGH',
        'tested_by' => 'dena',
        'reported_to' => 'jino',
        'fixed_by' => null,
        'remarks' => null,
    ],
    [
        'module' => 'Daily Savings',
        'page' => 'aster-savings-daily.php, sd-daily-reciept.php',
        'input' => 'click amount',
        'expected' => 'Payment modes (cheque, rtgs, upi) amount field should take only numbers',
        'actual' => 'Payment modes (cheque, rtgs, upi ) amount field should be taking only numbers',
        'status' => 'FAIL',
        'severity' => 'LOW',
        'priority' => 'LOW',
        'tested_by' => 'dena',
        'reported_to' => 'jino',
        'fixed_by' => null,
        'remarks' => null,
    ],
    [
        'module' => 'Daily Savings',
        'page' => 'aster-daily-open-closed-accounts.php, sd-daily-reciept.php',
        'input' => null,
        'expected' => 'Amount given to customer on opening closed account should not update receipt table',
        'actual' => 'once the closed account is opened, the amount given to the customer is updated in the receipt table, which shouldn\'t be happening',
        'status' => 'FAIL',
        'severity' => 'MEDIUM',
        'priority' => 'MEDIUM',
        'tested_by' => 'dena',
        'reported_to' => 'jino',
        'fixed_by' => null,
        'remarks' => null,
    ],
];

$findBug = $db->prepare("SELECT id FROM bug_reports WHERE module_name = :mod AND page_name = :pg AND actual_results = :act LIMIT 1");
$insertBug = $db->prepare(
    "INSERT INTO bug_reports
     (project_id, module_name, page_name, input_data, expected_results, actual_results,
      execution_status, bug_severity, bug_priority, tested_by_id, reported_to_id, fixed_by_id, remarks, created_by)
     VALUES
     (:project_id, :module_name, :page_name, :input_data, :expected_results, :actual_results,
      :execution_status, :bug_severity, :bug_priority, :tested_by_id, :reported_to_id, :fixed_by_id, :remarks, :created_by)"
);

foreach ($bugsData as $b) {
    $findBug->execute(['mod' => $b['module'], 'pg' => $b['page'], 'act' => $b['actual']]);
    if (!$findBug->fetchColumn()) {
        $testedById = $b['tested_by'] ? ($userMap[$b['tested_by']] ?? null) : null;
        $reportedToId = $b['reported_to'] ? ($userMap[$b['reported_to']] ?? null) : null;
        $fixedById = $b['fixed_by'] ? ($userMap[$b['fixed_by']] ?? null) : null;
        $insertBug->execute([
            'project_id' => $asterProjectId,
            'module_name' => $b['module'],
            'page_name' => $b['page'],
            'input_data' => $b['input'],
            'expected_results' => $b['expected'],
            'actual_results' => $b['actual'],
            'execution_status' => $b['status'],
            'bug_severity' => $b['severity'],
            'bug_priority' => $b['priority'],
            'tested_by_id' => $testedById,
            'reported_to_id' => $reportedToId,
            'fixed_by_id' => $fixedById,
            'remarks' => $b['remarks'],
            'created_by' => $testedById,
        ]);
    }
}

echo "Demo data seeded successfully.\n";
