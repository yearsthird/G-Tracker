<?php
session_start();
require_once "../database.php";

// Only supervisors can access
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}

if (!isset($_POST['school_id'])) {
    echo "No student selected.";
    exit();
}

$school_id = $_POST['school_id'];
$company_name = $_SESSION['company_name'];

// Check if already added
$check = $conn->prepare("SELECT * FROM added_students WHERE company_name = ? AND school_id = ?");
$check->bind_param("ss", $company_name, $school_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "already";
    exit();
}

// Insert student
$stmt = $conn->prepare("INSERT INTO added_students (company_name, school_id) VALUES (?, ?)");
$stmt->bind_param("ss", $company_name, $school_id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}
?>
