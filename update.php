<?php
include 'connect.php';

if (!isset($_GET['emp_id'])) {
    die("Employee ID not provided");
}

$emp_id = intval($_GET['emp_id']);

/* Fetch employee data */
$sql = "SELECT * FROM employees WHERE emp_id = $emp_id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Employee not found");
}

/* Assign values */
$name        = $row['name'];
$father_name = $row['father_name'];
$designation = $row['designation']; 
$dob         = $row['dob'];
$mobile      = $row['mobile'];
$blood_group = $row['blood_group'];
$email       = $row['email'];
$password    = $row['password'];


/* Update */
if (isset($_POST['submit'])) {

    $name        = $_POST['name'];
    $father_name = $_POST['father_name'];
    $designation=$_POST['designation'];
    $dob         = $_POST['dob'];
    $mobile      = $_POST['mobile'];
    $blood_group = $_POST['blood_group'];
    $email       = $_POST['email'];
    $password    = $_POST['password'];

    $update = "UPDATE employees SET
                name='$name',
                father_name='$father_name',
                dob='$dob',
                mobile='$mobile',
                blood_group='$blood_group',
                email='$email',
                password='$password'
              WHERE emp_id=$emp_id";

    if (mysqli_query($con, $update)) {
        header("Location: display.php");
        exit;
    } else {
        die("Update failed: " . mysqli_error($con));
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url("d1.jpg");
            background-size: cover;
            background-position: cover;
            background-repeat: no-repeat;
            color: #000000ff;
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            
        }

        .title {
        text-align: center;
        font-size: 24px;
        margin-bottom: 20px;
        color: black; /* Changed color to black */
    }
        .card {
            width: 100px;
            background-color: #1e213a;
            padding: 20px;
            border-radius: 10px;
            border-top: 4px solid #19d4ca;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        input {
            padding: 10px;
            border: none;
            background-color: transparent;
            border-bottom: 1px solid #ccc;
            color: #fff;
            transition: box-shadow 0.3s;
        }

        input:focus {
            box-shadow: 0 0 10px #19d4ca;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
        }

        .notvalid {
            color: red;
        }

        .valid {
            color: green;
        }

        .login-button,
        .register-link {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s, color 0.3s;
            text-decoration: none;
        }

        .login-button {
            background-color: transparent;
            color: #19d4ca;
        }

        .login-button:hover {
            background-color: #19d4ca;
            color: #fff;
            box-shadow: none;
        }

        .register-link {
            color: #ccc;
            background-color: transparent;
        }

        .register-link:hover {
            background-color: #19d4ca;
            color: #fff;
            box-shadow: none;
        }

        @media (max-width: 480px) {
            .card {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Human Resource Management System</a>
            
        </div>
    </nav>
    <div class="container">
    <div class="col-md-7 offset-md-2">
    <form method="post">

    <h3 class="text-center mb-4">Update Employee Data</h3>

    <div class="form-group">
        <label>Name</label>
        <input type="text" class="form-control" name="name" value="<?php echo $name; ?>" required>
    </div>

    <div class="form-group">
        <label>Father's Name</label>
        <input type="text" class="form-control" name="father_name" value="<?php echo $father_name; ?>">
    </div>
 <div class="form-group">
        <label>Designation</label>
        <input type="Designation" class="form-control" name="designation" value="<?php echo $designation; ?>">
    </div>

    <div class="form-group">
        <label>Date of Birth</label>
        <input type="date" class="form-control" name="dob" value="<?php echo $dob; ?>">
    </div>

    <div class="form-group">
        <label>Mobile</label>
        <input type="text" class="form-control" name="mobile" value="<?php echo $mobile; ?>">
    </div>

    <div class="form-group">
        <label>Blood Group</label>
        <select name="blood_group" class="form-control">
            <?php
            $groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
            foreach ($groups as $g) {
                $selected = ($blood_group == $g) ? 'selected' : '';
                echo "<option value='$g' $selected>$g</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" class="form-control" name="email" value="<?php echo $email; ?>">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="text" class="form-control" name="password" value="<?php echo $password; ?>">
    </div>

    <div class="text-center mt-3">
        <button type="submit" name="submit" class="btn btn-success px-4">Update</button>
        <a href="display.php" class="btn btn-secondary px-4">Back</a>
    </div>

</form>

</div>


  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
   
    </script>
</body>
</html>
