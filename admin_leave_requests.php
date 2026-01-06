<?php 
include 'connect.php';
session_start();

// Handle status update
if (isset($_GET['leave_id'], $_GET['status'])) {
    $leave_id = intval($_GET['leave_id']);
    $status = $_GET['status'];
    if (in_array($status, ['Pending','Approved','Rejected'])) {
        $stmt = $con->prepare("UPDATE leave_requests SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $leave_id);
        $stmt->execute();
        header("Location: admin_leave_requests.php");
        exit;
    }
}

// Fetch all leave requests with employee names
$sql = "SELECT lr.*, e.name, e.emp_id FROM leave_requests lr
        JOIN employees e ON lr.emp_id = e.emp_id
        ORDER BY lr.applied_on DESC";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave Requests | Admin | HRMS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("e8.jpg");
            background-size: cover;
            background-repeat: no-repeat;
        }

        .container {
            margin-top: 40px;
        }

        /* Table styling */
        .table-container {
            background: rgba(255, 255, 255, 0.85); /* white with transparency */
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        th {
            background: rgba(52, 58, 64, 0.9); /* dark header with transparency */
            color: #fff;
        }

        td {
            font-weight: 500;
        }

        .badge-pending { background: #ffc107; color: #000; }
        .badge-approved { background: #28a745; color: #fff; }
        .badge-rejected { background: #dc3545; color: #fff; }

        .btn-sm { margin-bottom: 2px; } /* spacing between buttons */
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="display.php">Human Resource Management System</a>
        <div>
            <a href="display.php" class="btn btn-info btn-sm">Employees</a>
            <a href="logout.php" class="btn btn-danger btn-sm ml-2">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <h3 class="mb-4 text-white">Employee Leave Requests</h3>

    <div class="table-container table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Leave Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Applied On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $status_class = "badge-" . strtolower($row['status']);
                    echo "<tr>";
                    echo "<td>{$row['emp_id']}</td>";
                    echo "<td>{$row['name']}</td>";
                    echo "<td>{$row['leave_type']}</td>";
                    echo "<td>{$row['from_date']}</td>";
                    echo "<td>{$row['to_date']}</td>";
                    echo "<td>{$row['reason']}</td>";
                    echo "<td><span class='badge $status_class'>{$row['status']}</span></td>";
                    echo "<td>{$row['applied_on']}</td>";
                    echo "<td>
                            <a href='?leave_id={$row['id']}&status=Pending' class='btn btn-warning btn-sm'>Pending</a>
                            <a href='?leave_id={$row['id']}&status=Approved' class='btn btn-success btn-sm'>Approve</a>
                            <a href='?leave_id={$row['id']}&status=Rejected' class='btn btn-danger btn-sm'>Reject</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='9' class='text-center text-danger'>No leave requests found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
