<?php
// Prevent unauthorized access
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'admin') {
    echo "Access denied.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <div class="main-content">
        <h2>Profile Information</h2>
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
        <p><strong>School:</strong> <?php echo htmlspecialchars($_SESSION['school'] ?? 'Not set'); ?></p>
        <p><strong>User Type:</strong> <?php echo htmlspecialchars($_SESSION['usertype']); ?></p>
        <p><strong>School ID:</strong> <?php echo htmlspecialchars($_SESSION['school_id'] ?? 'Not set'); ?></p>
    </div>
</body>
</html>
