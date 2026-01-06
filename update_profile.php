<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['emp_id'])) {
    header("Location: emp_login.php");
    exit;
}

$emp_id = $_SESSION['emp_id'];

/* Fetch employee data */
$sql = "SELECT * FROM employees WHERE emp_id='$emp_id'";
$result = mysqli_query($con, $sql);
$emp = mysqli_fetch_assoc($result);

if (!$emp) {
    echo "<script>alert('Employee record not found'); window.location='employee_dashboard.php';</script>";
    exit;
}

/* Update profile */
if (isset($_POST['update'])) {

    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $mobile = $_POST['mobile'];
    $father = $_POST['father'];
    $dob    = $_POST['dob'];
    $blood  = $_POST['blood'];

    /* Photo upload */
    if (!empty($_FILES['photo']['name'])) {

        $photoName = time() . "_" . $_FILES['photo']['name'];
        $photoTmp  = $_FILES['photo']['tmp_name'];
        $uploadDir = "uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $photoPath = $uploadDir . $photoName;
        move_uploaded_file($photoTmp, $photoPath);

        $update = "UPDATE employees SET
                    name='$name',
                    email='$email',
                    mobile='$mobile',
                    father_name='$father',
                    dob='$dob',
                    blood_group='$blood',
                    photo='$photoPath'
                  WHERE emp_id='$emp_id'";
    } else {

        $update = "UPDATE employees SET
                    name='$name',
                    email='$email',
                    mobile='$mobile',
                    father_name='$father',
                    dob='$dob',
                    blood_group='$blood'
                  WHERE emp_id='$emp_id'";
    }

    if (mysqli_query($con, $update)) {
        echo "<script>alert('Profile Updated Successfully'); window.location='profile.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile | HRMS</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background-image: url("d1.jpg");
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
        }

        .profile-card {
            max-width: 800px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        }

        .profile-img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #2a5298;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="employee_dashboard.php">HRMS Dashboard</a>
        <div>
            <a href="profile.php" class="btn btn-info btn-sm">Back</a>
            <a href="logout.php" class="btn btn-danger btn-sm ml-2">Logout</a>
        </div>
    </div>
</nav>

<!-- Update Form -->
<div class="profile-card">
    <h4 class="text-center mb-4">Update Profile</h4>

    <form method="POST" enctype="multipart/form-data">

        <div class="text-center mb-3">
            <img src="<?php echo htmlspecialchars($emp['PHOTO'] ?? 'uploads/default.png'); ?>"
                 class="profile-img"
                 alt="Profile Photo">
        </div>

        <div class="form-group">
            <label>Change Profile Photo</label>
            <input type="file" name="photo" class="form-control-file" accept="image/*">
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="<?php echo htmlspecialchars($emp['NAME'] ?? ''); ?>"
                       required>
            </div>

            <div class="form-group col-md-6">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?php echo htmlspecialchars($emp['EMAIL'] ?? ''); ?>"
                       required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Mobile</label>
                <input type="text"
                       name="mobile"
                       class="form-control"
                       value="<?php echo htmlspecialchars($emp['MOBILE_NO'] ?? ''); ?>"
                       required>
            </div>

            <div class="form-group col-md-6">
                <label>Father's Name</label>
                <input type="text"
                       name="father"
                       class="form-control"
                       value="<?php echo htmlspecialchars($emp['FATHER'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Date of Birth</label>
                <input type="date"
                       name="dob"
                       class="form-control"
                       value="<?php echo htmlspecialchars($emp['DOB'] ?? ''); ?>">
            </div>

            <div class="form-group col-md-6">
                <label>Blood Group</label>
                <input type="text"
                       name="blood"
                       class="form-control"
                       value="<?php echo htmlspecialchars($emp['BLOOD_GRP'] ?? ''); ?>">
            </div>
        </div>

        <button type="submit" name="update" class="btn btn-primary btn-block">
            Update Profile
        </button>
    </form>
</div>


</body>
</html>
