<?php 
include 'connect.php';

$emp_id = $_GET['emp_id'];
$month = $_GET['month'] ?? date('Y-m');

$query = "SELECT status, COUNT(*) total 
          FROM attendance 
          WHERE emp_id='$emp_id' 
          AND DATE_FORMAT(date,'%Y-%m')='$month'
          GROUP BY status";

$res = mysqli_query($con,$query);

$data = ['Present'=>0,'Absent'=>0,'Leave'=>0];
while($r = mysqli_fetch_assoc($res)){
    $data[$r['status']] = $r['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Monthly Attendance Report</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
body{
    background-image: url("e4.jpg");
    background-size: cover;
    background-repeat: no-repeat;
}

.report-card{
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
}
</style>
</head>

<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <span class="navbar-brand font-weight-bold">
        Human Resource Management System
    </span>
    <a href="display.php" class="btn btn-info btn-sm">
        Dashboard
    </a>
</nav>

<div class="container mt-5">

<div class="report-card">

<h4 class="text-center mb-4">Monthly Attendance Report</h4>

<form class="text-center mb-3">
    <input type="month" name="month" value="<?php echo $month; ?>" required>
    <input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>">
    <button class="btn btn-primary btn-sm ml-2">View</button>
</form>

<table class="table table-bordered text-center">
<tr class="bg-secondary text-white">
    <th>Present</th>
    <th>Absent</th>
    <th>Leave</th>
</tr>
<tr>
    <td><?php echo $data['Present']; ?></td>
    <td><?php echo $data['Absent']; ?></td>
    <td><?php echo $data['Leave']; ?></td>
</tr>
</table>

</div>

</div>

</body>
</html>
