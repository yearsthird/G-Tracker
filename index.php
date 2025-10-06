<?php
session_start();
include("database.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $school_id = filter_input(INPUT_POST, 'school_id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $fullname  = filter_input(INPUT_POST, 'fullname', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $password  = $_POST['password'];
    $usertype  = filter_input(INPUT_POST, 'usertype', FILTER_SANITIZE_SPECIAL_CHARS);

    if (empty($school_id) || empty($fullname) || empty($password) || empty($usertype)) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE school_id = ? AND fullname = ? AND usertype = ?");
        $stmt->bind_param("sss", $school_id, $fullname, $usertype);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['school_id'] = $user['school_id'];
                $_SESSION['school']    = $user['school'];
                $_SESSION['fullname']  = $user['fullname'];
                $_SESSION['usertype']  = $user['usertype'];
                $_SESSION['company_name'] = $user['company_name'];

                switch ($usertype) {
                    case "admin":
                        header("Location: admin_sidebar.php");
                        break;
                    case "student":
                        header("Location: student_sidebar.php");
                        break;
                    case "supervisor":
                        header("Location: supervisor_sidebar.php");
                        break;
                }
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No matching user found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="CSS/Index.css" />
  <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">
  <div class="left-panel">
    <img src="Icons/G.png" alt="G-Tracker Logo" class="logo">
  </div>

  <div class="right-panel">
    <div class="login-box">
      <form action="" method="post">
        <h2>Welcome!</h2>

        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <p class="inputbox-label">Full Name</p>
        <div class="input-box">
          <input type="text" name="fullname" required>
        </div>

        <p class="inputbox-label">School ID</p>
        <div class="input-box">
          <input type="text" name="school_id" required>
        </div>

        <p class="inputbox-label">Password</p>
        <div class="input-box">
          <input type="password" name="password" required>
        </div>  

        <p class="inputbox-label">Usertype</p>
        <div class="input-box select-box">
          <select name="usertype" required>
            <option value="" disabled selected hidden></option>
            <option value="student">Student</option>
            <option value="admin">Admin</option>
            <option value="supervisor">Supervisor</option>
          </select>
        </div>

        <div class="button-container">
          <button type="submit" class="submit">LOG IN</button>
        </div>
        <a class="inputbox-label" href="register.php">Register Here</a>
      </form>
    </div>
  </div>
</div>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>
