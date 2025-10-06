<?php
session_start();
require_once "../database.php";

// Only supervisors can access
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}

// Fetch all attendance records
$sql = "SELECT school_id, fullname, login_time, logout_time, proof, summary, date, created_at 
        FROM attendance 
        ORDER BY date DESC, login_time DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supervisor - Attendance Records</title>
    <link rel="stylesheet" href="CSS/supervisor_attendance.css">
</head>
<body>
    <h1>All Student Attendance Records</h1>

    <table>
        <thead>
            <tr>
                <th>School ID</th>
                <th>Full Name</th>
                <th>Login Time</th>
                <th>Logout Time</th>
                <th>Proof</th>
                <th>Summary</th>
                <th>Date</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['school_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($row['login_time']); ?></td>
                        <td><?php echo htmlspecialchars($row['logout_time']); ?></td>
                        <td>
                            <?php if (!empty($row['proof'])): ?>
                                <a href="../Uploads/<?php echo htmlspecialchars($row['proof']); ?>" target="_blank">View</a>
                            <?php else: ?>
                                No proof
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['summary']); ?></td>
                        <td><?php echo htmlspecialchars($row['date']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">No attendance records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
