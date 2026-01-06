<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['emp_id'])) {
    header("Location: emp_login.php");
    exit;
}

$emp_id = $_SESSION['emp_id'];

$sql = "SELECT * FROM employees WHERE emp_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Employee record not found");
}

$emp = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile | HRMS</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
body {
    background-image: url("d1.jpg");
    background-size: cover;
    font-family: Arial, sans-serif;
}

.profile-card {
    max-width: 800px;
    margin: 40px auto;
    background: rgba(255,255,255,0.35);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    color: #000;
}

.profile-img {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #2a5298;
}

.profile-name {
    font-size: 24px;
    font-weight: 600;
}

.profile-table th {
    width: 35%;
    font-weight: 600;
}

.badge-status {
    background: #28a745;
    color: #fff;
    padding: 6px 12px;
    border-radius: 12px;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="employee_dashboard.php">HRMS Dashboard</a>
        <div>
            <a href="employee_dashboard.php" class="btn btn-info btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm ml-2">Logout</a>
        </div>
    </div>
</nav>

<div class="profile-card">

    <div class="text-center">
        <img src="uploads/<?php echo $emp['photo'] ?: 'default.png'; ?>" class="profile-img">
        <div class="profile-name"><?php echo $emp['name']; ?></div>
        <span class="badge-status">Active Employee</span>
    </div>

    <hr>

    <table class="table table-borderless profile-table">
        <tr><th>Employee ID</th><td><?php echo $emp['emp_id']; ?></td></tr>
        <tr><th>Email</th><td><?php echo $emp['email']; ?></td></tr>
        <tr><th>Father's Name</th><td><?php echo $emp['father_name']; ?></td></tr>
        <tr><th>Designation</th><td><?php echo $emp['designation']; ?></td></tr>
        <tr><th>Mobile</th><td><?php echo $emp['mobile']; ?></td></tr>
        <tr><th>Date of Birth</th><td><?php echo $emp['dob']; ?></td></tr>
        
        <tr><th>Blood Group</th><td><?php echo $emp['blood_group']; ?></td></tr>
    </table>

    <div class="text-center mt-4">
        <a href="update_profile.php" class="btn btn-primary btn-sm">Edit Profile</a>
    </div>

</div>

</body>
</html>
