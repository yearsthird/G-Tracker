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
    <title>Admin About</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/Pages.css">
    <link rel="stylesheet" href="CSS/Sidebar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alfa+Slab+One&family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>
    <div class="page-header">
        <h1>About</h1>
    </div>

    <div class="page-content">
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['fullname']); ?></strong>.  
        This section contains information about the admin panel and system features.</p>
    </div>
</body>
</html>
