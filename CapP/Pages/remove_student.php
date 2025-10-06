<?php
session_start();
require_once "../database.php";

// Only supervisors can access
if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'supervisor') {
    echo "Access denied.";
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$added_id = (int)$_GET['id'];
$company_name = $_SESSION['company_name'] ?? '';

if ($company_name === '') {
    echo "Company not set in session.";
    exit();
}

// Delete only the row for this company
$stmt = $conn->prepare("DELETE FROM added_students WHERE id = ? AND company_name = ?");
$stmt->bind_param("is", $added_id, $company_name);
$stmt->execute();

// Redirect back through the sidebar page to keep the sidebar intact
$page = $_GET['page'] ?? "Pages/supervisor_students.php";
header("Location: ../supervisor_sidebar.php?page=" . urlencode($page));
exit();
