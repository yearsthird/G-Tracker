<?php
// Prevent unauthorized access
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once "../database.php";

// Fetch all students with their total completed hours, last log, and status
$query = "
    SELECT 
        u.fullname, 
        u.school_id, 
        u.company_name,
        u.required_hours,
        IFNULL(SUM(
            CASE 
                WHEN TIMESTAMPDIFF(MINUTE, a.login_time, a.logout_time) >= 0 
                THEN TIMESTAMPDIFF(MINUTE, a.login_time, a.logout_time) / 60.0
                ELSE (1440 + TIMESTAMPDIFF(MINUTE, a.login_time, a.logout_time)) / 60.0
            END
        ), 0) AS total_hours,
        MAX(a.date) AS last_log,
        (SELECT summary FROM attendance a2 WHERE a2.school_id = u.school_id ORDER BY a2.date DESC LIMIT 1) AS latest_summary,
        CASE 
            WHEN IFNULL(SUM(
                CASE 
                    WHEN TIMESTAMPDIFF(MINUTE, a.login_time, a.logout_time) >= 0 
                    THEN TIMESTAMPDIFF(MINUTE, a.login_time, a.logout_time) / 60.0
                    ELSE (1440 + TIMESTAMPDIFF(MINUTE, a.login_time, a.logout_time)) / 60.0
                END
            ), 0) >= u.required_hours THEN 'Completed'
            WHEN MAX(a.date) < DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN 'Delayed'
            ELSE 'Active'
        END AS status
    FROM users u
    LEFT JOIN attendance a ON u.school_id = a.school_id
    WHERE u.usertype = 'student'
    GROUP BY u.school_id
    ORDER BY u.fullname
";

$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/Admin_Student.css">
    <link rel="stylesheet" href="CSS/Pages.css">
    <link rel="stylesheet" href="CSS/Sidebar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <div class="page-header">
        <h1>Student Monitoring</h1>
    </div>

    <div class="student-monitoring" role="region" aria-label="Student Monitoring Section">
        <div class="filter-group">
            <input type="text" id="searchInput" placeholder="Search name or company" aria-label="Search name or company">
            <select id="statusFilter" aria-label="Filter by status">
                <option value="All">All Status</option>
                <option value="Active">Active</option>
                <option value="Completed">Completed</option>
                <option value="Delayed">Delayed</option>
            </select>
        <button id="exportCsvBtn">Export CSV</button>
        </div>
        <table class="monitoring-table" aria-describedby="studentMonitoringDesc">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Company</th>
                    <th>Hours</th>
                    <th>Status</th>
        <th>Last Log</th>
        <th>Summary</th>
        <th>Actions</th>
                </tr>
            </thead>
            <tbody id="monitoringTableBody">
                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['fullname']) ?></td>
                    <td><?= htmlspecialchars($student['company_name']) ?></td>
                    <td><?= round($student['total_hours'], 2) ?> / <?= $student['required_hours'] ?></td>
                    <td>
                        <?php
                            $statusClass = '';
                            switch ($student['status']) {
                                case 'Active': $statusClass = 'status-active'; break;
                                case 'Completed': $statusClass = 'status-completed'; break;
                                case 'Delayed': $statusClass = 'status-delayed'; break;
                            }
                        ?>
                        <span class="status-badge <?= $statusClass ?>"><?= $student['status'] ?></span>
                    </td>
                <td><?= htmlspecialchars($student['last_log'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($student['latest_summary'] ?? 'N/A') ?></td>
                <td><button class="action-btn" onclick="openStudentDetails('<?= htmlspecialchars($student['school_id']) ?>')">Open</button></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>


    <script>
        function toggleAttendance(schoolId, button) {
            const attendanceRow = document.getElementById('attendance-' + schoolId);

            if (attendanceRow.style.display === 'none' || attendanceRow.style.display === '') {
                attendanceRow.style.display = 'table-row';
                const count = button.textContent.match(/\\d+/)[0];
                button.textContent = 'Hide Attendance (' + count + ')';
            } else {
                attendanceRow.style.display = 'none';
                const count = button.textContent.match(/\\d+/)[0];
                button.textContent = 'View Attendance (' + count + ')';
            }
        }

        function openStudentDetails(schoolId) {
            // Placeholder for opening student details, e.g., redirect or modal
            alert('Open details for student ID: ' + schoolId);
        }

        // Filtering and CSV export logic
        document.getElementById('applyFilterBtn').addEventListener('click', function() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const statusValue = document.getElementById('statusFilter').value;
            const tableBody = document.getElementById('monitoringTableBody');
            const rows = tableBody.getElementsByTagName('tr');
        });

        document.getElementById('resetFilterBtn').addEventListener('click', function() {
            document.getElementById('searchInput').value = '';
            document.getElementById('statusFilter').value = 'All';
            const rows = document.getElementById('monitoringTableBody').getElementsByTagName('tr');
            for (let row of rows) {
                row.style.display = '';
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('exportCsvBtn').addEventListener('click', function() {
                const rows = document.querySelectorAll('#monitoringTableBody tr');
                let csvContent = 'Student,Company,Hours,Status,Last Log,Summary\\n';

                rows.forEach(row => {
                    if (row.style.display === 'none') return;
                    const cols = row.querySelectorAll('td');
                    const rowData = [];
                    cols.forEach(col => {
                        // Escape commas and quotes
                        let text = col.textContent.replace(/"/g, '""');
                        if (text.includes(',') || text.includes('"')) {
                            text = '"' + text + '"';
                        }
                        rowData.push(text);
                    });
                    csvContent += rowData.join(',') + '\\n';
                });

                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'student_monitoring.csv';
                a.style.display = 'none';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            });
        });
    </script>

</body>
</html>
