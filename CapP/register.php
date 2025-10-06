<?php
session_start();
include("database.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usertype     = filter_input(INPUT_POST, 'usertype', FILTER_SANITIZE_SPECIAL_CHARS);
    $fullname     = filter_input(INPUT_POST, 'fullname', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $school       = filter_input(INPUT_POST, 'school', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $school_id    = filter_input(INPUT_POST, 'school_id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email        = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password     = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];
    $course       = filter_input(INPUT_POST, 'course', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $year         = filter_input(INPUT_POST, 'year', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $company_name = filter_input(INPUT_POST, 'company_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $ojt_adviser  = filter_input(INPUT_POST, 'ojt_adviser', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $required_hrs = filter_input(INPUT_POST, 'required_hours', FILTER_SANITIZE_NUMBER_INT);

    if (
        !$usertype || !$fullname || !$school || !$school_id || !$email || !$password ||
        !$confirm_pass || !$course || !$year || !$company_name || !$ojt_adviser || !$required_hrs
    ) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_pass) {
        $error = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
            (fullname, school, school_id, password, usertype, email, course, year, company_name, ojt_adviser, required_hours)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param(
                "ssssssssssi",
                $fullname,
                $school,
                $school_id,
                $hashed_password,
                $usertype,
                $email,
                $course,
                $year,
                $company_name,
                $ojt_adviser,
                $required_hrs
            );

            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                $error = "Registration failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link rel="stylesheet" href="CSS/Register.css">
<title>Register</title>
</head>
<body>

<div class="container">
  
  <!-- Left side: Logo -->
  <div class="left-side">
    <div class="logo">
      <img src="Icons/G.png" alt="Logo">
    </div>
  </div>

  <!-- Right side: Form -->
  <div class="right-side">
    <div class="form-container">
      <h2>Create Account</h2>

      <?php if (!empty($error)): ?>
        <div class="error-message" style="color: red; margin-bottom: 10px;">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form action="" method="POST" autocomplete="off" id="registerForm">
        
        <!-- Step 1 -->
        <div class="form-step active">
          <h3>Student Info</h3>
          <label>School ID:
            <input type="text" name="school_id" required>
          </label>
          <label>Full Name:
            <input type="text" name="fullname" required>
          </label>
          <label>School:
            <input type="text" name="school" required>
          </label>
          <label>Course:
            <input type="text" name="course" required>
          </label>
          <label>Year:
            <select name="year" required>
              <option value="" disabled selected hidden></option>
              <option value="1st Year">1st Year</option>
              <option value="2nd Year">2nd Year</option>
              <option value="3rd Year">3rd Year</option>
              <option value="4th Year">4th Year</option>
              <option value="5th Year">5th Year</option>
            </select>
          </label>
          <label>Email:
            <input type="email" name="email" required>
          </label>
          <label>Password:
            <input type="password" name="password" autocomplete="new-password" required>
          </label>
          <label>Re-enter Password:
            <input type="password" name="confirm_password" autocomplete="new-password" required>
          </label>
          <button type="button" class="next-btn">Next</button>
        </div>

        <!-- Step 2 -->
        <div class="form-step">
          <h3>Company Info</h3>
          <label>Company Name:
            <input type="text" name="company_name" required>
          </label>
          <label>OJT Adviser:
            <input type="text" name="ojt_adviser" required>
          </label>
          <label>Required Hours:
            <input type="number" name="required_hours" min="1" required>
          </label>
          <label>Usertype:
            <select name="usertype" required>
              <option value="" disabled selected hidden></option>
              <option value="student">Student</option>
              <option value="admin">Admin</option>
              <option value="supervisor">Supervisor</option>
            </select>
          </label>
          <div class="buttons">
            <button type="button" class="prev-btn">Back</button>
            <button type="submit">Register</button>
          </div>
        </div>

      </form>

      <p class="login-text">Already have an account? <a href="index.php">Login here</a></p>
    </div>
  </div>

</div>

<script>
const steps = document.querySelectorAll(".form-step");
document.querySelector(".next-btn").addEventListener("click", () => {
  steps[0].classList.remove("active");
  steps[1].classList.add("active");
});
document.querySelector(".prev-btn").addEventListener("click", () => {
  steps[1].classList.remove("active");
  steps[0].classList.add("active");
});
</script>

</body>
</html>
