<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') {
    echo "<p style='color:red;'>Access denied.</p>";
    exit;
}

$usertype     = trim($_POST['usertype'] ?? '');
$fullname     = trim($_POST['fullname'] ?? '');
$school_id    = trim($_POST['school_id'] ?? ''); // This will be the unique identifier for all users
$school       = trim($_POST['school'] ?? '');
$company_name = trim($_POST['company_name'] ?? '');
$password     = $_POST['password'] ?? '';

if (!$usertype || !$fullname || !$password) {
    echo "<p style='color:red;'>Please fill in all required fields.</p>";
    exit;
}

$hashed = password_hash($password, PASSWORD_DEFAULT);

// Check if school_id already exists in the users table
$check_stmt = $conn->prepare("SELECT school_id FROM users WHERE school_id = ?");
$check_stmt->bind_param("s", $school_id);
$check_stmt->execute();
$check_stmt->store_result();
if ($check_stmt->num_rows > 0) {
    echo "<p style='color:red;'>❌ Error: School ID '$school_id' already exists. Please use a unique ID.</p>";
    $check_stmt->close();
    exit;
}
$check_stmt->close();


// Prepare the INSERT statement for the 'users' table
$sql = "INSERT INTO users (fullname, school_id, password, usertype, school, company_name) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($usertype === "admin") {
    if (!$school_id || !$school) {
        echo "<p style='color:red;'>Admins must provide School ID and School.</p>";
        exit;
    }
    // For admin, company_name will be NULL or empty string
    $empty_company_name = ''; 
    $stmt->bind_param("ssssss", $fullname, $school_id, $hashed, $usertype, $school, $empty_company_name);

} elseif ($usertype === "supervisor") {
    if (!$company_name) {
        echo "<p style='color:red;'>Supervisors must provide Company Name.</p>";
        exit;
    }
    // For supervisor, school and school_id might be optional or default to empty/NULL
    // Assuming school_id is still required as a unique identifier for login
    $empty_school = ''; 
    $stmt->bind_param("ssssss", $fullname, $school_id, $hashed, $usertype, $empty_school, $company_name);

} else {
    echo "<p style='color:red;'>Invalid user type selected.</p>";
    exit;
}

if ($stmt->execute()) {
    echo "<p style='color:green;'>✅ " . ucfirst($usertype) . " account created successfully! (ID: $school_id)</p>";
} else {
    echo "<p style='color:red;'>❌ Error creating " . $usertype . " account: " . $stmt->error . "</p>";
}
$stmt->close();
?>