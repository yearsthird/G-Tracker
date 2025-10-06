<?php
session_start();
if (!isset($_SESSION['fullname']) || $_SESSION['usertype'] !== 'student') {
    echo "Access denied.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance</title>    
    <link rel="stylesheet" href="CSS/Pages.css">
    <link rel="stylesheet" href="CSS/Sidebar.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>  
</head>
<style>
    /* Main container */
        .main-content {
            padding: 40px;
            background: #f9fafc;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            height: 100%;
            box-sizing: border-box;
        }

        /* Form container with gradient background */
        .attendance-form {
            background: linear-gradient(90deg, #d9f9d9, #a7c7ff);
            border-radius: 12px;
            padding: 30px 40px 40px 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            max-width: 380px;
            width: 100%;
            position: relative;
        }
        .main-content {
            margin-left: 250px;
            display: flex;
            justify-content: center;
        }

        /* G-Tracker logo container */
        .attendance-form .logo-container {
            position: absolute;
            top: 30px;
            right: 40px;
            text-align: center;
        }

        .attendance-form .logo-container img {
            width: 50px;
            height: 50px;
        }

        .attendance-form .logo-container .logo-title {
            font-weight: 700;
            color: #004a99;
            margin-top: 6px;
            font-size: 16px;
        }

        .attendance-form .logo-container .logo-subtitle {
            font-size: 12px;
            color: #4d688d;
        }

        /* Form title */
        .attendance-form h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
        }

        /* Input group styles */
        .form-group {
            margin-bottom: 18px;
            display: flex;
            align-items: center;
        }

        /* For label and input alignment */
        .form-group label {
            font-weight: 700;
            width: 110px;
            color: #4d4d4d;
        }

        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group textarea {
            flex-grow: 1;
            padding: 12px 15px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 14px;
            background-color: #fff;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.1);
            color: #666;
            outline: none;
            transition: box-shadow 0.3s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            font-weight: 700;
            color: #bdbdbd;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            box-shadow: 0 0 8px #7a53ff;
        }

        textarea {
            resize: none;
            height: 100px;
        }

        /* Upload photo button */
        .upload-btn-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            flex-grow: 1;
        }

        .upload-btn-wrapper button {
            background-color: #557bff;
            color: white;
            font-weight: 700;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 15px;
            transition: background-color 0.3s ease;
        }

        .upload-btn-wrapper button:hover {
            background-color: #2c55ff;
        }

        .upload-btn-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
        }

        /* Submit button */
        .submit-btn {
            background-color: #f8b62e;
            color: white;
            font-weight: 900;
            padding: 14px 35px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            letter-spacing: 1px;
            margin-top: 10px;
            transition: background-color 0.3s ease;
            float: right;
        }

        .submit-btn:hover {
            background-color: #d8961c;
        }

        /* Responsive */
        @media (max-width: 600px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                flex-direction: row;
                padding: 15px;
                overflow-x: auto;
                white-space: nowrap;
            }
            .sidebar nav a {
                margin: 0 10px;
                padding: 10px 12px;
                border-radius: 6px;
            }
            .main-content {
                padding: 20px;
                justify-content: center;
            }
            .attendance-form {
                max-width: 100%;
                padding: 25px 20px 30px 20px;
                position: static;
            }
            .attendance-form .logo-container {
                position: static;
                margin-bottom: 20px;
            }
        }
   
</style>
<body>
    <div class="page-header">
        <h1>Attendance</h1>
    </div>

    <main class="main-content">
    <form class="attendance-form" action="Pages/process_attendance.php" method="POST" enctype="multipart/form-data">
        <h2>Attendance Form</h2>
        
        <div class="form-group" style="margin-bottom: 10px;">
            <label for="fullname">Full Name:</label>
            <input type="text" name="fullname" placeholder="fullname" required 
            value="<?php echo htmlspecialchars($_SESSION['fullname']); ?>" />
        </div>
        
        <div class="form-group" style="margin-bottom: 10px;">
            <label for="fullname">School ID Number:</label>
            <input type="text" id="school_id" name="school_id" placeholder="student_id" required
            value="<?php echo htmlspecialchars($_SESSION['school_id']); ?>"/>
        </div>
        
        <div class="form-group" style="margin-bottom: 10px;">
            <label for="fullname">Date:</label>
            <input type="date" id="date" name="date" placeholder="date" required
            value="<?php echo date('Y-m-d'); ?>"/>
        </div>

        <div class="form-group" style="margin-bottom: 10px;">
            <label for="action">Select Action:</label>
            <select id="action" name="action" required>
                <option value="" disabled selected>-- Select Action --</option>
                <option value="login">Login</option>
                <option value="logout">Logout</option>
            </select>
        </div>

        <div class="form-group">
            <label>Proof :</label>
            <div class="upload-btn-wrapper">
                <button type="button">Upload Photo</button>
                <input type="file" name="proof" accept="image/*"/>
            </div>
        </div>

        <div class="form-group">
            <textarea name="summary" placeholder="Summary..." ></textarea>
        </div>

        <button type="submit" class="submit-btn">SUBMIT</button>
    </form>
</main>
<script>

document.addEventListener("DOMContentLoaded", function () {
        const actionSelect = document.getElementById("action");
        const proofInput = document.getElementById("proof");
        const summaryInput = document.getElementById("summary");

        function toggleRequirements() {
            if (actionSelect.value === "login") {
                proofInput.required = true;
                summaryInput.required = false;
            } else if (actionSelect.value === "logout") {
                proofInput.required = false;
                summaryInput.required = true;
            } else {
                proofInput.required = false;
                summaryInput.required = false;
            }
        }

        actionSelect.addEventListener("change", toggleRequirements);
    });
</script>
</html>