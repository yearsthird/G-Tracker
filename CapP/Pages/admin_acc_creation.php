<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Account</title>
<link rel="stylesheet" href="CSS/admin_acc_creation.css">
</head>
<body>
<div class="form-container">
    <h1>Create Account</h1>

    <div id="message"></div>

    <form id="createForm">
        <label>User Type *</label>
        <select name="usertype" required>
            <option value="">-- Select User Type --</option>
            <option value="admin">Admin</option>
            <option value="supervisor">Supervisor</option>
        </select>

        <label>Full Name *</label>
        <input type="text" name="fullname" placeholder="Enter full name" required>

        <label>School ID (Admins only)</label>
        <input type="text" name="school_id" placeholder="Required for Admins">

        <label>School (Admins only)</label>
        <input type="text" name="school" placeholder="Required for Admins">

        <label>Company Name (Supervisors only)</label>
        <input type="text" name="company_name" placeholder="Required for Supervisors">

        <label>Password *</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit">Create Account</button>
    </form>
</div>

<script>
document.getElementById("createForm").addEventListener("submit", function(e) {
    e.preventDefault(); // stop full reload

    const form = e.target;
    const formData = new FormData(form);

    fetch("Pages/admin_acc_creation_action.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("message").innerHTML = data;
        form.reset();
    })
    .catch(err => {
        document.getElementById("message").innerHTML = "<p style='color:red;'>Error: " + err.message + "</p>";
    });
});
</script>
</body>
</html>
