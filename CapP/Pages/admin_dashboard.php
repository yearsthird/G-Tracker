<?php
// Prevent unauthorized access
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'admin') {
    echo "Access denied.";
    exit();
}

include_once '../database.php';

// Queries to fetch counts
$activeStudents = 0;
$completed = 0;
$partnerCompanies = 0;
$reportsPending = 0;

try {
    // Active Students count
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE usertype='student'");
    $row = $result->fetch_assoc();
    $activeStudents = $row['count'];

try {
    // Active Students count
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE usertype='student'");
    $row = $result->fetch_assoc();
    $activeStudents = $row['count'];

    // Completed count - students who completed required hours
    $completedQuery = "
        SELECT COUNT(*) as count FROM (
            SELECT u.id, u.required_hours, 
                IFNULL(SUM(TIMESTAMPDIFF(MINUTE, a.login_time, a.logout_time))/60, 0) as total_hours
            FROM users u
            LEFT JOIN attendance a ON u.school_id = a.school_id
            WHERE u.usertype = 'student'
            GROUP BY u.id, u.required_hours
            HAVING total_hours >= u.required_hours
        ) as completed_students
    ";
    $result = $conn->query($completedQuery);
    $row = $result->fetch_assoc();
    $completed = $row['count'];

    // Partner Companies count (distinct company_name) for students only
    $result = $conn->query("SELECT COUNT(DISTINCT company_name) as count FROM users WHERE usertype='student'");
    $row = $result->fetch_assoc();
    $partnerCompanies = $row['count'];

    // Reports Pending Review count
    $result = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE proof IS NULL OR proof='' OR summary IS NULL OR summary=''");
    $row = $result->fetch_assoc();
    $reportsPending = $row['count'];
} catch (Exception $e) {
    // Handle query errors gracefully
    $activeStudents = $completed = $partnerCompanies = $reportsPending = 0;
}

    // Partner Companies count (distinct company_name) for students only
    $result = $conn->query("SELECT COUNT(DISTINCT company_name) as count FROM users WHERE usertype='student'");
    $row = $result->fetch_assoc();
    $partnerCompanies = $row['count'];

    // Reports Pending Review count
    $result = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE proof IS NULL OR proof='' OR summary IS NULL OR summary=''");
    $row = $result->fetch_assoc();
    $reportsPending = $row['count'];
} catch (Exception $e) {
    // Handle query errors gracefully
    $activeStudents = $completed = $partnerCompanies = $reportsPending = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/Admin_Dashboard.css">
    <link rel="stylesheet" href="CSS/Pages.css">
    <link rel="stylesheet" href="CSS/Sidebar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&amp;family=Archivo+Black&amp;display=swap" rel="stylesheet">
</head>
<body>
    <div class="page-header">
        <h1>Dashboard</h1>
    </div>

    <!-- Welcome Message -->
    <div class="main-content">
        <h1>Welcome, Admin <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h1>

        <div class="dashboard-containers">
            <div class="dashboard-container">
                <div class="dashboard-title">ACTIVE STUDENTS</div>
                <div class="dashboard-number"><?php echo $activeStudents; ?></div>
                <div class="dashboard-subtitle">this term</div>
            </div>
            <div class="dashboard-container">
                <div class="dashboard-title">COMPLETED</div>
                <div class="dashboard-number"><?php echo $completed; ?></div>
                <div class="dashboard-subtitle">certified</div>
            </div>
            <div class="dashboard-container">
                <div class="dashboard-title">PARTNER COMPANIES</div>
                <div class="dashboard-number"><?php echo $partnerCompanies; ?></div>
                <div class="dashboard-subtitle">active MOUs</div>
            </div>
            <div class="dashboard-container">
                <div class="dashboard-title">REPORTS PENDING REVIEW</div>
                <div class="dashboard-number"><?php echo $reportsPending; ?></div>
                <div class="dashboard-subtitle">timesheets / logs</div>
            </div>
        </div>
    </div>
</body>
</html>
