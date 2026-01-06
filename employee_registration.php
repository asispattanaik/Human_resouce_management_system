<?php
include 'connect.php';

if (isset($_POST['submit'])) {

    $name = $_POST['username'];
    $father = $_POST['Father'];
    $designation = $_POST['designation'];
    $dob = $_POST['DOB'];
    $mobile = $_POST['MOBILE_NO'];
    $blood = $_POST['bloodgroup'];
    $email = $_POST['email'];
  $password = password_hash($_POST['Password'], PASSWORD_DEFAULT);



    // Upload photo
    $photo = $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];
    $folder = "uploads/".$photo;
    move_uploaded_file($tmp, $folder);

    $sql = "INSERT INTO employees 
            (name, father_name, designation, dob, mobile, blood_group, email, password, photo)
            VALUES 
            ('$name','$father','$designation','$dob','$mobile','$blood','$email','$password','$photo')";

    if (mysqli_query($con, $sql)) {
        header("Location: emp_login.php");
    } else {
        echo "Error: " . mysqli_error($con);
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
            background-image: url("e1.jpg");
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
            <a class="navbar-brand" href="index.php">Human Resource Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="btn btn-outline-success" href="index.php">HOME</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
    <div class="col-md-7 offset-md-2">
    <form method="post" action="#" enctype="multipart/form-data">

        <div class="col-md-8 offset-md-2">
            <h2>Employee Registration Form</h2>
            <div class="form-group">

            
                <label for="username">Name:</label>
                <input type="text" class="form-control" name="username" id="username" placeholder="Enter Name" required>
            </div>

            <div class="form-group">
                <label for="Father_name">Father's Name:</label>
                <input type="text" class="form-control" name="Father" id="Father_name" placeholder="Enter Father's Name">
            </div>
            <div class="form-group">
    <label>Employee Designation</label>
    <input type="text" class="form-control" name="designation" required>
</div>

            <div class="form-group">
                <label for="DOB">Date of Birth:</label>
                <input type="date" class="form-control" name="DOB" id="DOB" required>
            </div>

            <div class="form-group">
                <label for="Mobilenumber">Mobile Number:</label>
                <input type="text" class="form-control" name="MOBILE_NO" id="Mobilenumber" placeholder="Enter Mobile Number" required>
            </div>

            <div class="form-group">
                <label for="bloodgroup">Blood Group:</label>
                <select id="bloodgroup" name="bloodgroup" class="form-control" required>
                    <option selected disabled>Choose your Blood Group...</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email Address">
            </div>

            <div class="form-group">
                <label for="Password">Password:</label>
                <input type="password" class="form-control" name="Password" id="Password" placeholder="Enter Password">
            </div>

            <div class="form-group">
            <label>Profile Photo</label>
            <input type="file" name="photo" class="form-control-file"
                   accept="image/*"
                   onchange="loadPreview(event)" required>
        </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary mx-2" name="submit" style=margin:10px>Submit</button>
                <a href="emp_login.php" class="btn btn-primary mx-2" style="margin:10px">Login</a>
            </div>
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