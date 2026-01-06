<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard | HRMS</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {    
      padding: 0;
      background-image: url('d1.jpg'); /* Replace with your image path */
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed; /* Makes background fixed for better visibility */
      color: white;
    }
        

        .dashboard-title {
            margin: 30px 0;
            text-align: center;
            font-weight: 600;
            color: #2a5298;
        }

        .card {
    background: rgba(255, 255, 255, 0.15); /* transparent glass effect */
    backdrop-filter: blur(8px);            /* smooth glass blur */
    -webkit-backdrop-filter: blur(8px);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    color: #ffffff;
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
}


        .card-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
        }

        .card-text {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>

<body>



<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">HRMS Dashboard</a>


        <div class="d-flex align-items-center">
            <!-- Date & Time -->
            <span class="navbar-text text-light mr-3" id="dateTime"></span>

            <!-- Dashboard Button -->
            <a href="employee_dashboard.php" class="btn btn-info btn-sm">
                Dashboard
            </a>
            <a href="mark_attendance.php" class="btn btn-success btn-sm">
    Mark Attendance
</a>
<a href="check_out.php" class="btn btn-danger btn-sm">
    Check Out
</a>


        </div>
    </div>
</nav>


<!-- Dashboard Title -->
<h3 class="dashboard-title">Employee Dashboard</h3>

<!-- Dashboard Cards -->
<div class="container">
    <div class="row">

        <!-- Profile -->
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-icon text-primary">👤</div>
                <h5 class="card-title">My Profile</h5>
                <p class="card-text">View and manage your personal and job details.</p>
                <a href="profile.php" class="btn btn-primary btn-sm">View Profile</a>
            </div>
        </div>

        <!-- Attendance -->
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-icon text-success">🕒</div>
                <h5 class="card-title">Attendance</h5>
                <p class="card-text">Check daily attendance and working hours.</p>
                <a href="view_attendance.php" class="btn btn-success btn-sm">View Attendance</a>
            </div>
        </div>

        <!-- Leave -->
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-icon text-warning">📅</div>
                <h5 class="card-title">Leave Management</h5>
                <p class="card-text">Apply and track your leave requests.</p>
                <a href="leave_manage.php" class="btn btn-warning btn-sm text-white">Apply Leave</a>
            </div>
        </div>

        <!-- Salary -->
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-icon text-danger">💰</div>
                <h5 class="card-title">Salary Details</h5>
                <p class="card-text">View salary slips and payment history.</p>
                <a href="#" class="btn btn-danger btn-sm">View Salary</a>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-icon text-info">🔔</div>
                <h5 class="card-title">Notifications</h5>
                <p class="card-text">Office announcements and updates.</p>
                <a href="#" class="btn btn-info btn-sm">View Updates</a>
            </div>
        </div>

        <!-- Logout -->
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-icon text-secondary">🚪</div>
                <h5 class="card-title">Logout</h5>
                <p class="card-text">Securely exit from your account.</p>
                <a href="index.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>

    </div>
</div>
<script>
  function updateDateTime() {
    const now = new Date();

    const options = {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    };

    document.getElementById('dateTime').innerHTML = now.toLocaleDateString('en-US', options);
  }

  setInterval(updateDateTime, 1000);
  updateDateTime();
</script>


<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>


</body>
</html>
