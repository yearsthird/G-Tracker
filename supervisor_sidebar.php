<?php
session_start();

// Redirect to login if not logged in or wrong usertype
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'supervisor') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Supervisor Dashboard</title>
  <link rel="stylesheet" href="CSS/Sidebar.css" />
  <link rel="stylesheet" href="CSS/Pages.css" />
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>

<input type="checkbox" id="check" />
<label for="check" id="open">
  <img src="Icons/hamburger.svg" alt="Menu" id="btn" width="30" height="30" />
  <img src="Icons/close.svg" alt="Close" id="cancel" width="10" height="10" />
</label>

<div class="sidebar">
  <header>&nbsp;</header>
  <ul>
    <li><a href="#" data-page="Pages/supervisor_profile.php"><img src="Icons/Profile.svg" width="20"> Profile</a></li>
    <li><a href="#" data-page="Pages/supervisor_dashboard.php"><img src="Icons/Dashboard.svg" width="23"> Dashboard</a></li>
    <li><a href="#" data-page="Pages/supervisor_students.php"><img src="Icons/User.svg" width="20"> Students</a></li>
    <li><a href="#" data-page="Pages/supervisor_attendance.php"><img src="Icons/User.svg" width="20"> Attendance</a></li>
    <li><a href="#" data-page="Pages/supervisor_about.php"><img src="Icons/About.svg" width="20"> About</a></li>
    <li><a href="logout.php"><img src="Icons/Logout.svg" width="20"> Logout</a></li>
  </ul>
  <img src="Icons/G.png" class="sidebar-footer-img" alt="Logo">
</div>

<div class="overlay" id="overlay"></div>

<div class="main-content" id="main-content"></div>

<script>
  window.addEventListener('DOMContentLoaded', () => {
    // Check if ?page= is set in URL
    const urlParams = new URLSearchParams(window.location.search);
    const page = urlParams.get('page') || "Pages/supervisor_dashboard.php";

    fetch(page)
      .then(res => res.text())
      .then(data => {
        document.getElementById('main-content').innerHTML = data;
      });
  });

  // Sidebar link click handler (AJAX load)
  document.querySelectorAll('.sidebar a[data-page]').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const page = this.getAttribute('data-page');

      // Update URL without reloading
      window.history.pushState({}, "", "?page=" + page);

      fetch(page)
        .then(response => response.text())
        .then(data => {
          document.getElementById('main-content').innerHTML = data;
        })
        .catch(error => {
          document.getElementById('main-content').innerHTML = "<p>Error loading content.</p>";
          console.error(error);
        });
    });
  });
</script>


</body>
</html>
