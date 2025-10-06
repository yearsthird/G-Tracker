<?php
session_start();
require_once "../database.php";

// Only supervisors can access
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}

if (!isset($_GET['school_id']) || empty($_GET['school_id'])) {
    echo "Invalid request.";
    exit();
}

$student_school_id = $_GET['school_id'];

// Get supervisor id from session
$supervisor_school_id = $_SESSION['school_id'] ?? null;
$stmt = $conn->prepare("SELECT id FROM users WHERE school_id = ? AND usertype = 'supervisor' LIMIT 1");
$stmt->bind_param("s", $supervisor_school_id);
$stmt->execute();
$stmt->bind_result($supervisor_id);
$stmt->fetch();
$stmt->close();

if (empty($supervisor_id)) {
    echo "Supervisor not found.";
    exit();
}

// Fetch student info
$stmt = $conn->prepare("SELECT fullname, company_name FROM users WHERE school_id = ? LIMIT 1");
$stmt->bind_param("s", $student_school_id);
$stmt->execute();
$stmt->bind_result($student_fullname, $student_company);
$stmt->fetch();
$stmt->close();

if (empty($student_fullname)) {
    echo "Student not found.";
    exit();
}

$errors = [];
$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $attendance  = (int)($_POST['attendance'] ?? 0);
    $performance = (int)($_POST['performance'] ?? 0);
    $teamwork    = (int)($_POST['teamwork'] ?? 0);
    $comments    = trim($_POST['comments'] ?? '');

    if ($attendance < 1 || $attendance > 10) $errors[] = "Attendance must be 1–10.";
    if ($performance < 1 || $performance > 10) $errors[] = "Performance must be 1–10.";
    if ($teamwork < 1 || $teamwork > 10) $errors[] = "Teamwork must be 1–10.";

    if (empty($errors)) {
        // Check if supervisor already evaluated this student this week
        $stmt = $conn->prepare("
            SELECT id 
            FROM evaluations 
            WHERE school_id = ? 
              AND supervisor_id = ? 
              AND YEARWEEK(created_at, 1) = YEARWEEK(NOW(), 1)
            LIMIT 1
        ");
        $stmt->bind_param("si", $student_school_id, $supervisor_id);
        $stmt->execute();
        $stmt->bind_result($existing_id);
        $stmt->fetch();
        $stmt->close();

        if (!empty($existing_id)) {
            // Update evaluation for this week
            $stmt = $conn->prepare("
                UPDATE evaluations 
                SET attendance = ?, performance = ?, teamwork = ?, comments = ?, created_at = NOW()
                WHERE id = ?
            ");
            $stmt->bind_param("iiisi", $attendance, $performance, $teamwork, $comments, $existing_id);
            if ($stmt->execute()) {
                $success_msg = "✅ Weekly evaluation updated successfully!";
            } else {
                $error_msg = "❌ Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            // Insert new weekly evaluation
            $stmt = $conn->prepare("
                INSERT INTO evaluations (school_id, supervisor_id, attendance, performance, teamwork, comments) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("siiiis", $student_school_id, $supervisor_id, $attendance, $performance, $teamwork, $comments);
            if ($stmt->execute()) {
                $success_msg = "✅ New weekly evaluation submitted!";
            } else {
                $error_msg = "❌ Database error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Evaluate Student</title>
    <link rel="stylesheet" href="../CSS/supervisor_evaluation.css">
</head>
<body>
<div class="container">
    <h1><?php echo htmlspecialchars($student_fullname); ?> (<?php echo htmlspecialchars($student_school_id); ?>)</h1>
    <p>Company: <?php echo htmlspecialchars($student_company); ?></p>

    <?php if (!empty($success_msg)): ?>
        <div class="success"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_msg)): ?>
        <div class="error"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Attendance (1-10):</label>
        <input type="number" name="attendance" min="1" max="10" required>

        <label>Performance (1-10):</label>
        <input type="number" name="performance" min="1" max="10" required>

        <label>Teamwork (1-10):</label>
        <input type="number" name="teamwork" min="1" max="10" required>

        <label>Comments:</label>
        <textarea name="comments" rows="4"></textarea>

        <button type="submit">Submit Evaluation</button>
    </form>

    <a href="../supervisor_sidebar.php?page=Pages/supervisor_students.php" class="back-link">⬅ Back to My Students</a>
</div>
</body>
</html>
