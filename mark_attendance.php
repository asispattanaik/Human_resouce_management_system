<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['emp_id'])) {
    header("Location: emp_login.php");
    exit;
}

$emp_id = $_SESSION['emp_id'];
$today = date('Y-m-d');
$current_time = date('H:i:s');

/* Check if already marked */
$check = mysqli_query($con, "SELECT * FROM attendance WHERE emp_id='$emp_id' AND date='$today'");
$alreadyMarked = mysqli_num_rows($check) > 0;

/* Mark attendance */
if (isset($_POST['mark']) && !$alreadyMarked) {

    $status = $_POST['status'];

    if ($status == 'Present') {
        $sql = "INSERT INTO attendance (emp_id, date, status, check_in)
                VALUES ('$emp_id', '$today', '$status', '$current_time')";
    } else {
        $sql = "INSERT INTO attendance (emp_id, date, status)
                VALUES ('$emp_id', '$today', '$status')";
    }

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Attendance Marked Successfully');</script>";
        header("Refresh:0");
    } else {
        echo "<script>alert('Failed to mark attendance');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance | HRMS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background-image: url("d1.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        /* Glass effect card */
        .card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .card h4,
        .card p,
        .card label {
            color: #000;
            font-weight: 600;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">
    <span class="navbar-brand">HRMS - Mark Attendance</span>
    <a href="employee_dashboard.php" class="btn btn-info btn-sm">Dashboard</a>
</nav>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-body text-center">

            <h4>Today's Attendance</h4>
            <p><strong>Date:</strong> <?php echo date('d M Y'); ?></p>

            <?php if ($alreadyMarked): ?>
                <div class="alert alert-success">
                    Attendance already marked for today ✔
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <select name="status" class="form-control" required>
                            <option value="">Select Status</option>
                            <option value="Present">Present</option>
                            <option value="Leave">Leave</option>
                            <option value="Absent">Absent</option>
                        </select>
                    </div>

                    <button type="submit" name="mark" class="btn btn-success btn-block">
                        Mark Attendance
                    </button>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
