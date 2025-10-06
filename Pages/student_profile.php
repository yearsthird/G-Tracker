<?php
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'student') {
    echo "Access denied.";
    exit();
}

require_once "../database.php"; // adjust path if needed

$school_id = $_SESSION['school_id'];

$stmt = $conn->prepare("
    SELECT fullname, school_id, school, email, course, year, company_name
    FROM users 
    WHERE school_id = ?
");
$stmt->bind_param("s", $school_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/Profile.css">
    <link rel="stylesheet" href="CSS/Pages.css">
    <link rel="stylesheet" href="CSS/Sidebar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <div class="page-header">
        <h1>Profile</h1>
    </div>

    <div class="profile-card">
    <h2>Personal Information</h2>
    <div class="profile-pic"></div>


    <div class="profile-container">
        <?php if ($student): ?>
            <div class="info-box name">
                <strong>Full Name:</strong> <?= htmlspecialchars($student['fullname']) ?>
            </div>
            <div class="info-box id">
                <strong>ID Number:</strong> <?= htmlspecialchars($student['school_id']) ?>
            </div>
            <div class="info-box school">
                <strong>School:</strong> <?= htmlspecialchars($student['school']) ?>
            </div>
            <div class="info-box contact">
                <strong>Email:</strong> <?= htmlspecialchars($student['email']) ?>
            </div>
            <div class="info-box course">
                <strong>Course:</strong> <?= htmlspecialchars($student['course']) ?>
            </div>
            <div class="info-box year">
                <strong>Year:</strong> <?= htmlspecialchars($student['year']) ?>
            </div>
            <div class="info-box company">
                <strong>Company:</strong> <?= htmlspecialchars($student['company_name']) ?>
            </div>
        <?php else: ?>
            <p>No profile information found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
