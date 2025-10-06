<?php
session_start();

// Restrict access to students only
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'student') {
    echo "Access denied.";
    exit();
}
?>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student About</title>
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
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</p>
    <p>This is the About section for student users.</p>
    <p>You can use this system to log your daily attendance, check your logs, and update your profile.</p>
  </div>
</body>
