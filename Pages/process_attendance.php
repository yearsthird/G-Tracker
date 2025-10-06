<?php
session_start();

date_default_timezone_set('Asia/Manila'); // or your local timezone


if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'student') {
    echo "Access denied.";
    exit();
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "g-trackerdb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname  = $_SESSION['fullname'];
    $school_id = $_SESSION['school_id'];
    $action    = $_POST['action'];

    //  Always use today's date from PHP
    $date = date("Y-m-d");

    if ($action === "login") {
        // 🔎 Check if already logged in today
        $check = $conn->prepare("SELECT id FROM attendance WHERE school_id = ? AND date = ?");
        $check->bind_param("ss", $school_id, $date);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            die("Error: You have already logged in today.");
        }
        $check->close();

        // Handle proof upload
        if (isset($_FILES['proof']) && $_FILES['proof']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "../Uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $fileTmpPath = $_FILES['proof']['tmp_name'];
            $fileName    = basename($_FILES['proof']['name']);
            $ext         = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = uniqid('proof_', true) . "." . $ext;
            $dest_path   = $target_dir . $newFileName;

            if (!move_uploaded_file($fileTmpPath, $dest_path)) {
                die("Error: Failed to upload proof.");
            }
        } else {
            die("Error: Proof is required for login.");
        }

        // ✅ Current login time
        $login_time = date("H:i:s");

        $stmt = $conn->prepare("
            INSERT INTO attendance (fullname, school_id, date, login_time, proof, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->bind_param("sssss", $fullname, $school_id, $date, $login_time, $newFileName);

        if ($stmt->execute()) {
            echo "Login recorded successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();

    } elseif ($action === "logout") {
        $summary = !empty($_POST['summary']) ? $_POST['summary'] : null;
        if (!$summary) {
            die("Error: Summary is required for logout.");
        }

        // ✅ Current logout time
        $logout_time = date("H:i:s");

        $stmt = $conn->prepare("
            UPDATE attendance 
            SET logout_time = ?, summary = ? 
            WHERE school_id = ? AND date = ? AND logout_time IS NULL
        ");
        $stmt->bind_param("ssss", $logout_time, $summary, $school_id, $date);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            echo "Logout recorded successfully.";
        } else {
            echo "Error: No matching login found for today, or already logged out.";
        }
        $stmt->close();
    } else {
        echo "Invalid action.";
    }
} else {
    echo "Invalid request method.";
}

$conn->close();
?>
