<?php
session_start();
require_once "../database.php";

// Only supervisors can access
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}

$company_name = $_SESSION['company_name'];

// Fetch all students
$sql = "SELECT school_id, fullname, company_name FROM users WHERE usertype = 'student'";
$result = $conn->query($sql);

// Prepare check statement once
$check = $conn->prepare("SELECT id FROM added_students WHERE company_name = ? AND school_id = ?");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Students</title>
    <link rel="stylesheet" href="../CSS/supervisor_all_students.css">
    <script>
        function addStudent(schoolId, btn) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "add_student.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onload = function () {
                if (xhr.status === 200) {
                    if (xhr.responseText === "success") {
                        btn.outerHTML = "Already Added";
                    } else {
                        alert(xhr.responseText);
                    }
                }
            };
            xhr.send("school_id=" + encodeURIComponent(schoolId));
        }
    </script>
</head>
<body>
    <h1>All Students</h1>

    <!-- Button to redirect to supervisor_students.php -->
    <p>
        <p>
    <a href="../supervisor_sidebar.php?page=Pages/supervisor_students.php">
        <button>View My Added Students</button>
    </a>
</p>

    </p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>School ID</th>
            <th>Full Name</th>
            <th>Company</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['school_id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($row['company_name']) . "</td>";

                // Check if already added
                $check->bind_param("ss", $company_name, $row['school_id']);
                $check->execute();
                $res = $check->get_result();

                if ($res->num_rows > 0) {
                    echo "<td>Already Added</td>";
                } else {
                    echo "<td><button onclick=\"addStudent('" . htmlspecialchars($row['school_id']) . "', this)\">Add Student</button></td>";
                }

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No students found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
