<?php
session_start();
require_once "../database.php";

// Only supervisors can access
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}

$company_name = $_SESSION['company_name'] ?? '';

// Get students for this company
$sql = "
    SELECT a.id AS added_id, u.school_id, u.fullname, u.company_name
    FROM added_students a
    JOIN users u ON a.school_id = u.school_id
    WHERE a.company_name = ?
    ORDER BY u.fullname
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $company_name);
$stmt->execute();
$result = $stmt->get_result();
?>

<h1>My Students</h1>

<a href="Pages/supervisor_all_students.php">View All Students</a>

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
            $added_id = (int)$row['added_id'];
            // Remove link now redirects back through the sidebar page
            $remove_url = "Pages/remove_student.php?id=$added_id&page=Pages/supervisor_students.php";
            $evaluate_url = "Pages/supervisor_evaluation.php?school_id=" . urlencode($row['school_id']);
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['school_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['fullname']) . "</td>";
            echo "<td>" . htmlspecialchars($row['company_name']) . "</td>";
            echo "<td>
                    <a href=\"$remove_url\" onclick=\"return confirm('Remove this student from your company list?');\">Remove</a> | 
                    <a href=\"$evaluate_url\">Evaluate</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No students added yet.</td></tr>";
    }
    ?>
</table>
