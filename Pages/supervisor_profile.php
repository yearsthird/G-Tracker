<?php
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}

require_once "../database.php"; // adjust path if needed

$school_id = $_SESSION['school_id'];

// Fetch supervisor profile from database
$stmt = $conn->prepare("
    SELECT fullname, school_id, school, email 
    FROM users 
    WHERE school_id = ?
");
$stmt->bind_param("s", $school_id);
$stmt->execute();
$result = $stmt->get_result();
$supervisor = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Profile</title>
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

    <?php if ($supervisor): ?>
        <p><strong>Full Name:</strong> <?= htmlspecialchars($supervisor['fullname']) ?></p>
        <p><strong>ID Number:</strong> <?= htmlspecialchars($supervisor['school_id']) ?></p>
        <p><strong>School:</strong> <?= htmlspecialchars($supervisor['school']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($supervisor['email']) ?></p>
    <?php else: ?>
        <p>No profile information found.</p>
    <?php endif; ?>
</body>
</html>
