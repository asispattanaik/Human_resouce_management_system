<?php
include 'connect.php';
session_start();

// Check if admin or employee
$is_admin = $_SESSION['admin_id'] ?? false;
$emp_id = $_SESSION['emp_id'] ?? 1; // fallback for testing

// Handle leave apply (employee only)
if (!$is_admin && isset($_POST['apply_leave'])) {
    $type = $_POST['leave_type'];
    $from = $_POST['from_date'];
    $to = $_POST['to_date'];
    $reason = $_POST['reason'];

    $stmt = $con->prepare("INSERT INTO leave_requests (emp_id, leave_type, from_date, to_date, reason, status, applied_on) VALUES (?, ?, ?, ?, ?, 'Pending', NOW())");
    $stmt->bind_param("issss", $emp_id, $type, $from, $to, $reason);
    $stmt->execute();
}

// Handle admin approve/reject
if ($is_admin && isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    if (in_array($action, ['Approved', 'Rejected'])) {
        $stmt = $con->prepare("UPDATE leave_requests SET status=? WHERE id=?");
        $stmt->bind_param("si", $action, $id);
        $stmt->execute();
    }
}

// Fetch leaves
if ($is_admin) {
    $leave_sql = "SELECT lr.*, e.name FROM leave_requests lr
                  JOIN employees e ON lr.emp_id = e.emp_id
                  ORDER BY lr.applied_on DESC";
} else {
    $leave_sql = "SELECT * FROM leave_requests WHERE emp_id='$emp_id' ORDER BY applied_on DESC";
}

$leave_result = mysqli_query($con, $leave_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave Management | HRMS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-image: url("d1.jpg");
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .leave-card {
            max-width: 1000px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }
        label { font-weight: 600; color: #000; }
        th { background: rgba(0,0,0,0.8); color: #fff; }
        td { color: #000; font-weight: 500; }
        .badge-pending { background: #ffc107; color: #000; }
        .badge-approved { background: #28a745; color: #fff; }
        .badge-rejected { background: #dc3545; color: #fff; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="employee_dashboard.php">HRMS Dashboard</a>
        <div>
            <a href="employee_dashboard.php" class="btn btn-info btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-danger btn-sm ml-2">Logout</a>
        </div>
    </div>
</nav>

<div class="leave-card">

    <h4 class="text-center mb-4">Leave Management</h4>

    <!-- Employee Leave Apply -->
    <?php if (!$is_admin): ?>
    <form method="POST" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <label>Leave Type</label>
                <select name="leave_type" class="form-control" required>
                    <option value="">Select</option>
                    <option>Casual Leave</option>
                    <option>Sick Leave</option>
                    <option>Earned Leave</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>From Date</label>
                <input type="date" name="from_date" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>To Date</label>
                <input type="date" name="to_date" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>Reason</label>
                <input type="text" name="reason" class="form-control" required>
            </div>
        </div>
        <div class="text-center mt-3">
            <button type="submit" name="apply_leave" class="btn btn-primary">Apply Leave</button>
        </div>
    </form>
    <?php endif; ?>

    <!-- Leave History / Admin View -->
    <h5 class="mb-3"><?php echo $is_admin ? "All Leave Requests" : "My Leave Requests"; ?></h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <?php if ($is_admin) echo "<th>Employee</th>"; ?>
                    <th>Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Applied On</th>
                    <?php if ($is_admin) echo "<th>Action</th>"; ?>
                </tr>
            </thead>
            <tbody>
            <?php
            if (mysqli_num_rows($leave_result) > 0) {
                while ($row = mysqli_fetch_assoc($leave_result)) {
                    $status_class = "badge-" . strtolower($row['status']);
                    echo "<tr>";
                    if ($is_admin) echo "<td>{$row['name']}</td>";
                    echo "<td>{$row['leave_type']}</td>";
                    echo "<td>{$row['from_date']}</td>";
                    echo "<td>{$row['to_date']}</td>";
                    echo "<td>{$row['reason']}</td>";
                    echo "<td><span class='badge $status_class'>{$row['status']}</span></td>";
                    echo "<td>{$row['applied_on']}</td>";

                    // Admin actions
                    if ($is_admin) {
                        if ($row['status'] === 'Pending') {
                            echo "<td>
                                <a href='?action=Approved&id={$row['id']}' class='btn btn-success btn-sm'>Approve</a>
                                <a href='?action=Rejected&id={$row['id']}' class='btn btn-danger btn-sm'>Reject</a>
                              </td>";
                        } else {
                            echo "<td>-</td>";
                        }
                    }
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='" . ($is_admin ? 8 : 6) . "' class='text-center text-danger'>No leave requests found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
