<?php
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard</title>
    <link rel="stylesheet" href="CSS/Pages.css">
    <link rel="stylesheet" href="CSS/Sidebar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <div class="page-header">
    <h1>Dashboard</h1>
    </div>

    <!-- Welcome Message -->
    <p>Welcome, Supervisor <?= htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username']); ?>!</p>
</body>
</html>
