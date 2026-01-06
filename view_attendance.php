<?php
include 'connect.php';
session_start();

// Check if employee or admin is logged in
if (!isset($_SESSION['emp_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: emp_login.php");
    exit;
}

// Determine which employee's attendance to view
if (isset($_GET['emp_id']) && isset($_SESSION['admin_id'])) {
    // Admin can view any employee
    $emp_id = intval($_GET['emp_id']);
} elseif (isset($_SESSION['emp_id'])) {
    // Employee views their own attendance
    $emp_id = $_SESSION['emp_id'];
} else {
    die("Employee ID not specified.");
}

// Fetch employee details
$stmt_emp = $con->prepare("SELECT name FROM employees WHERE emp_id=?");
$stmt_emp->bind_param("i", $emp_id);
$stmt_emp->execute();
$result_emp = $stmt_emp->get_result();
if ($result_emp->num_rows == 0) {
    die("Employee not found.");
}
$employee = $result_emp->fetch_assoc();

// Fetch attendance records
$stmt_att = $con->prepare("SELECT * FROM attendance WHERE emp_id=? ORDER BY date DESC");
$stmt_att->bind_param("i", $emp_id);
$stmt_att->execute();
$result_att = $stmt_att->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance | HRMS</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
body {
    background-image: url("d1.jpg");
    background-size: cover;
    background-position: center;
    font-family: Arial, sans-serif;
}

.navbar-brand {
    font-weight: bold;
}

.attendance-card {
    max-width: 1000px;
    margin: 50px auto;
    background: rgba(255, 255, 255, 0.35); /* transparent white */
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

.table th {
    background: rgba(0,0,0,0.7);
    color: #fff;
    text-align: center;
}

.table td {
    text-align: center;
    color: #000;
    font-weight: 500;
}

.status-present {
    color: #28a745;
    font-weight: 600;
}

.status-absent {
    color: #dc3545;
    font-weight: 600;
}

.status-leave {
    color: #ffc107;
    font-weight: 600;
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo isset($_SESSION['admin_id']) ? 'display.php' : 'employee_dashboard.php'; ?>">
            HRMS Dashboard
        </a>
        <div>
            <a href="<?php echo isset($_SESSION['admin_id']) ? 'display.php' : 'employee_dashboard.php'; ?>" class="btn btn-info btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm ml-2">Logout</a>
        </div>
    </div>
</nav>

<div class="attendance-card">
    <h4 class="text-center mb-4">
        Attendance of <?php echo htmlspecialchars($employee['name']); ?>
    </h4>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result_att->num_rows > 0) {
                while ($row = $result_att->fetch_assoc()) {
                    $statusClass = strtolower($row['status']); // present/absent/leave
                    echo "<tr>
                        <td>{$row['date']}</td>
                        <td>{$row['check_in']}</td>
                        <td>{$row['check_out']}</td>
                        <td class='status-{$statusClass}'>{$row['status']}</td>
                    </tr>";
                }
            } else {
                echo "<tr>
                        <td colspan='4' class='text-center text-danger'>
                            No attendance records found
                        </td>
                      </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
