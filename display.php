<?php  
include 'connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee Profiles | HRMS</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
body {
    background-image: url("e8.jpg");
    background-size: cover;
    background-repeat: no-repeat;
    font-family: Arial, sans-serif;
}

.page-title {
    text-align: center;
    margin: 25px;
    font-weight: 600;
    color: #fff;
}

/* Transparent white table container */
.table-container {
    width: 95%;
    margin: auto;
    background: rgba(255, 255, 255, 0.85); /* white with transparency */
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

/* Table header with slight transparency */
.table th {
    background: rgba(42, 82, 152, 0.9); /* dark blue with transparency */
    color: #fff;
    text-align: center;
}

/* Table cells */
.table td {
    text-align: center;
}

/* Buttons spacing */
.btn-sm {
    margin: 2px;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <span class="navbar-brand">HRMS Dashboard</span>
    <div>
        <a href="admin_leave_requests.php" class="btn btn-info btn-sm ml-2">Leave Requests</a>
        <a href="employee_registration.php" class="btn btn-success btn-sm">+ Add Employee</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<h3 class="page-title">Employee Profile Management</h3>

<div class="table-container">
<table class="table table-bordered table-hover">

<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Father</th>
    <th>Designation</th>
    <th>DOB</th>
    <th>Mobile</th>
    <th>Blood</th>
    <th>Email</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php 
$sql = "SELECT * FROM employees";
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['emp_id']; ?></td>
    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
    <td><?php echo htmlspecialchars($row['father_name']); ?></td>
    <td><?php echo htmlspecialchars($row['designation']); ?></td>
    <td><?php echo $row['dob']; ?></td>
    <td><?php echo htmlspecialchars($row['mobile']); ?></td>
    <td><?php echo htmlspecialchars($row['blood_group']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><span class="badge badge-success">Active</span></td>

    <td>
        <!-- Edit Employee -->
        <a href="update.php?emp_id=<?php echo $row['emp_id']; ?>" 
           class="btn btn-primary btn-sm">
            Edit
        </a>

        <!-- Delete Employee -->
        <a href="delete.php?emp_id=<?php echo $row['emp_id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure you want to delete this employee?');">
            Delete
        </a>

        <!-- View Attendance -->
        <a href="view_attendance.php?emp_id=<?php echo $row['emp_id']; ?>" 
           class="btn btn-info btn-sm">
            Attendance
        </a>

        <!-- Monthly Report -->
        <a href="monthly_attendance_admin.php?emp_id=<?php echo $row['emp_id']; ?>" 
           class="btn btn-warning btn-sm">
            Monthly Report
        </a>
    </td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='10' class='text-center'>No records found</td></tr>";
}
?>

</tbody>
</table>
</div>

</body>
</html>
