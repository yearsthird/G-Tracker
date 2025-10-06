<?php
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'student') {
    echo "Access denied.";
    exit();
}

require_once "../database.php";

$school_id = $_SESSION['school_id'];

// Get total completed hours from attendance table (handling overnight shifts)
$query = "
    SELECT SUM(
        CASE 
            WHEN TIMESTAMPDIFF(MINUTE, login_time, logout_time) >= 0 
            THEN TIMESTAMPDIFF(MINUTE, login_time, logout_time) / 60.0
            ELSE (1440 + TIMESTAMPDIFF(MINUTE, login_time, logout_time)) / 60.0
        END
    ) AS total_hours
    FROM attendance
    WHERE school_id = ? AND login_time IS NOT NULL AND logout_time IS NOT NULL
";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $school_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$total_hours = $row['total_hours'] ?? 0;
$stmt->close();

// Get required hours from users table
$query2 = "SELECT required_hours FROM users WHERE school_id = ?";
$stmt2 = $conn->prepare($query2);
$stmt2->bind_param("s", $school_id);
$stmt2->execute();
$result2 = $stmt2->get_result();
$row2 = $result2->fetch_assoc();
$required_hours = $row2['required_hours'] ?? 0;
$stmt2->close();

// Calculate progress percentage
$progress = 0;
if ($required_hours > 0) {
    $progress = min(100, ($total_hours / $required_hours) * 100);
}

// Fetch evaluations for this student
$queryEval = "
    SELECT e.attendance, e.performance, e.teamwork, e.comments, e.created_at, u.fullname AS supervisor_name
    FROM evaluations e
    JOIN users u ON e.supervisor_id = u.id
    WHERE e.school_id = ?
    ORDER BY e.created_at DESC
";
$stmtEval = $conn->prepare($queryEval);
$stmtEval->bind_param("s", $school_id);
$stmtEval->execute();
$resultEval = $stmtEval->get_result();
$evaluations = $resultEval->fetch_all(MYSQLI_ASSOC);
$stmtEval->close();

// Additional debug info for development (remove in production)
if (isset($_GET['debug'])) {
    echo "<pre>";
    echo "School ID: " . htmlspecialchars($school_id) . "\n";
    echo "Total Hours: " . htmlspecialchars($total_hours) . "\n";
    echo "Required Hours: " . htmlspecialchars($required_hours) . "\n";
    echo "Progress: " . round($progress, 2) . "%\n";
    echo "</pre>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/Pages.css">
    <link rel="stylesheet" href="CSS/Sidebar.css">
    <link rel="stylesheet" href="CSS/student_dashboard.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <div class="page-header">
        <h1>Dashboard</h1>
    </div>

    <div class="main-content">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h1>
        <div class="progress-card" role="region" aria-label="OJT Hours Progress">
            <h3>OJT HOURS</h3>
            <div class="hours"><?= $total_hours ?> / <?= $required_hours ?> hrs</div>
            <div class="progress-container" aria-label="Progress Bar">
                <div class="progress-bar" id="progress-bar"></div>
            </div>
            <div class="subtext"><?= round($progress, 2) ?>% complete &bull; Est. 15 weeks left</div>
        </div>

        <!-- Supervisor Evaluations Section -->
        <div class="evaluations-card" role="region" aria-label="Supervisor Evaluations">
            <h3>Supervisor Evaluations</h3>
            <?php if (empty($evaluations)): ?>
                <p>No evaluations yet.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($evaluations as $eval): ?>
                        <li>
                            <strong><?= htmlspecialchars($eval['supervisor_name']) ?></strong>
                            (<?= htmlspecialchars($eval['created_at']) ?>)<br>
                            Attendance: <?= (int)$eval['attendance'] ?>/10 &bull; 
                            Performance: <?= (int)$eval['performance'] ?>/10 &bull; 
                            Teamwork: <?= (int)$eval['teamwork'] ?>/10 <br>
                            <?php if (!empty($eval['comments'])): ?>
                                <em><?= nl2br(htmlspecialchars($eval['comments'])) ?></em>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const progressBar = document.getElementById("progress-bar");
            const progressValue = <?= $progress ?>;
            // Animate the progress bar width from 0 to progressValue
            let width = 0;
            const interval = setInterval(() => {
                if (width >= progressValue) {
                    clearInterval(interval);
                } else {
                    width++;
                    progressBar.style.width = width + "%";
                }
            }, 10);
        });
    </script>
</body>
</html>
