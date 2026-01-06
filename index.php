<!DOCTYPE html>
<html>
<head>
  <!-- Add Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('h1.jpg'); /* Replace with your image path */
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed; /* Makes background fixed for better visibility */
      color: white;
    }
    .navbar-dark .navbar-nav .nav-link {
      color: rgba(255, 255, 255, 0.8);
    }
    .navbar-dark .navbar-nav .nav-link:hover {
      color: #fff;
    }
    .content-section {
      padding: 50px 0;
      background-color: rgba(0, 0, 0, 0.4); /* Reduced opacity for more background visibility */
      margin: 20px 0;
      border-radius: 10px; /* Rounded corners for separation */
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); /* Shadow for depth */
    }
    .hero-section {
      text-align: center;
      padding: 100px 0;
      background-color: rgba(0, 0, 0, 0.3); /* Lighter overlay for hero */
      margin-bottom: 20px;
      border-radius: 10px;
    }
    .hero-section h1 {
      font-size: 3rem;
      margin-bottom: 20px;
    }
    .hero-section p {
      font-size: 1.2rem;
    }
    .card {
      background-color: rgba(255, 255, 255, 0.1); /* Semi-transparent cards */
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth hover effect */
    }
    .card:hover {
      transform: translateY(-10px); /* Lift on hover */
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.5);
    }
    .btn-custom {
      transition: background-color 0.3s ease;
    }
    .btn-custom:hover {
      background-color: #0056b3;
    }
    .accordion .card-header {
      background-color: rgba(255, 255, 255, 0.1);
    }
    .footer {
      background-color: rgba(0, 0, 0, 0.8);
      padding: 20px 0;
      margin-top: 20px;
    }
  </style>
</head>
<body>
    
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Human Resource Management System</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" role="button"
     data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Login
  </a>

  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="loginDropdown">
    <a class="dropdown-item" href="emp_login.php">👤 Employee Login</a>
<a class="dropdown-item" href="Login.php">🛠 Admin Login</a>

  </div>
</li>

       <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="registerDropdown"
     role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Register
  </a>

  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="registerDropdown">
    <a class="dropdown-item" href="employee_registration.php">👤 Employee Registration</a>
<a class="dropdown-item" href="Registration.php">🛠 Admin Registration</a>
  </div>
</li>

      </ul>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <h1>Welcome to Our HRMS</h1>
      <p>Streamline your human resources processes with our comprehensive management system. Empower your workforce and drive organizational success.</p>
      <a href="employee_registration.php" class="btn btn-primary btn-lg btn-custom">Get Started</a>
    </div>
  </section>

  <!-- About Section -->
  <section class="hero-section">
    <div class="container">
      <div class="row">
        <div class="col-md-15">
          <h2>About Us</h2>
          <p>Our Human Resource Management System (HRMS) is designed to simplify and optimize HR operations for businesses of all sizes. From employee onboarding to performance tracking, It's a smart, centralized platform designed to manage recruitment, attendance, leave, employee records, and office updates with ease. It helps organizations automate HR processes, reduce manual work, and make better workforce decisions all from one intuitive dashboard. With a focus on data security and compliance, our system ensures that your HR data is protected and accessible only to authorized personnel.</p>
          <button class="btn btn-outline-light" data-toggle="modal" data-target="#aboutModal">Learn More</button>
        </div>
        <div class="col-md-6">
          <img src="https://via.placeholder.com/500x300?text=About+HRMS" alt="About HRMS" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </section>

  <!-- Modal for About -->
  <div class="modal fade" id="aboutModal" tabindex="-1" role="dialog" aria-labelledby="aboutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="aboutModalLabel">More About Us</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Our HRMS leverages cutting-edge technology to provide real-time insights into workforce dynamics. Whether you're managing a small team or a large enterprise, our scalable solutions adapt to your needs, ensuring productivity and employee satisfaction.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Company Goals Section -->
  <section class="content-section">
    <div class="container">
      <h2 class="text-center mb-4">Our Goals</h2>
      <div class="accordion" id="goalsAccordion">
        <div class="card">
          <div class="card-header" id="headingOne">
            <h5 class="mb-0">
              <button class="btn btn-link text-white" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Efficiency
              </button>
            </h5>
          </div>
          <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#goalsAccordion">
            <div class="card-body">
              Automate routine HR tasks to save time and reduce errors, allowing your team to focus on strategic initiatives.
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header" id="headingTwo">
            <h5 class="mb-0">
              <button class="btn btn-link text-white" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                Employee Engagement
              </button>
            </h5>
          </div>
          <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#goalsAccordion">
            <div class="card-body">
              Foster a positive work environment by providing tools for feedback, recognition, and professional development.
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header" id="headingThree">
            <h5 class="mb-0">
              <button class="btn btn-link text-white" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                Compliance & Security
              </button>
            </h5>
          </div>
          <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#goalsAccordion">
            <div class="card-body">
              Ensure adherence to labor laws and data protection regulations with built-in compliance features and robust security measures.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="content-section">
    <div class="container">
      <h2 class="text-center mb-4">Key Features</h2>
      <div id="featuresCarousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="card">
              <div class="card-body text-center">
                <h5 class="card-title">Employee Database Management</h5>
                <p class="card-text">Centralized storage and easy access to employee information.</p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="card">
              <div class="card-body text-center">
                <h5 class="card-title">Payroll and Benefits Administration</h5>
                <p class="card-text">Automated payroll processing and benefits tracking.</p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="card">
              <div class="card-body text-center">
                <h5 class="card-title">Recruitment and Onboarding Tools</h5>
                <p class="card-text">Streamlined hiring processes and seamless onboarding experiences.</p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="card">
              <div class="card-body text-center">
                <h5 class="card-title">Performance Appraisal and Training</h5>
                <p class="card-text">Tools for evaluating performance and managing training programs.</p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="card">
              <div class="card-body text-center">
                <h5 class="card-title">Reporting and Analytics Dashboard</h5>
                <p class="card-text">Comprehensive reports and insights for data-driven decisions.</p>
              </div>
            </div>
          </div>
        </div>
        <a class="carousel-control-prev" href="#featuresCarousel" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#featuresCarousel" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer text-white text-center">
    <div class="container">
      <p>&copy; 2025 Human Resource Management System. All rights reserved @Asis Pattanaik</p>
      <p>Contact us: <a href="mailto:info@hrms.com" class="text-white">info@hrms.com</a></p>
    </div>
  </footer>

  <!-- Add Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>