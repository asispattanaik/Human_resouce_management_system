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

/* Check today's attendance */
$sql = "SELECT * FROM attendance 
        WHERE emp_id='$emp_id' AND date='$today' AND status='Present'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('You must check-in first'); window.location='employee_dashboard.php';</script>";
    exit;
}

/* Already checked out */
if ($row['check_out'] != NULL) {
    echo "<script>alert('You have already checked out'); window.location='employee_dashboard.php';</script>";
    exit;
}

/* Update checkout */
$update = "UPDATE attendance 
           SET check_out='$current_time'
           WHERE emp_id='$emp_id' AND date='$today'";

if (mysqli_query($con, $update)) {
    echo "<script>alert('Checked Out Successfully'); window.location='employee_dashboard.php';</script>";
} else {
    echo "<script>alert('Check-out Failed');</script>";
}
?>
