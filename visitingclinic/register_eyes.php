<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient Registration | KPJ Sibu Medical Centre</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #e9f1fa;
    }
    .navbar img {
  transition: transform 0.3s ease;
}
.navbar img:hover {
  transform: scale(1.05);
}

.btn {
  border-radius: 20px;
  font-weight: 500;
  transition: 0.3s ease;
}

.btn:hover {
  color: #fff !important;
}

    /* Header image section */
    .header-img {
      width: 100%;
      height: 220px;
      background: url("img/clinic.jpg") no-repeat center center/cover;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      position: relative;
    }

    .header-title {
      position: absolute;
      bottom: 15px;
      left: 30px;
      color: white;
      font-size: 1.8rem;
      font-weight: 600;
      background: rgba(0, 0, 0, 0.4);
      padding: 8px 16px;
      border-radius: 5px;
    }

    /* Main card */
    .register-card {
      max-width: 700px;
      margin: 60px auto;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    form {
      padding: 30px 40px;
    }

    label {
      font-weight: 500;
      color: #333;
    }

    input, textarea {
      border-radius: 8px !important;
      border: 1px solid #ccc !important;
      padding: 10px !important;
    }

    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 4px rgba(13,110,253,0.4);
    }

    .required {
      color: red;
    }

    .btn-primary {
      background-color: #0d6efd;
      border: none;
      border-radius: 8px;
      padding: 12px 0;
      font-weight: 600;
      transition: 0.3s;
      width: 100%;
    }

    .btn-primary:hover {
      background-color: #0b5ed7;
    }
    /* Header info bar */
    .top-bar {
      background-color: #0d6efd;
      color: white;
      font-size: 14px;
      padding: 6px 0;
    }

    /* Navbar */
    .navbar {
      background-color: #ffffff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .navbar-brand img {
      height: 50px;
      margin-right: 10px;
    }
    .navbar-nav .nav-link {
      color: #000 !important;
      font-weight: 500;
      margin-left: 10px;
      border-radius: 6px;
      padding: 8px 16px !important;
      transition: all 0.3s ease;
    }

    /* Hover dan klik (warna biru dalam petak) */
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      background-color: #0d6efd !important;
      color: white !important;
    }

    .navbar-nav .nav-link.text-danger:hover {
      background-color: #dc3545 !important;
      color: white !important;
    }

  </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="img/logo1.png" alt="Clinic Logo" style="height:50px; margin-right:10px;">
      <span class="fw-bold text-primary">Eyes Clinic</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="index_eyes.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="register_eyes.php">Register</a></li>
        <li class="nav-item"><a class="nav-link" href="dashboard_eyes.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="display_board_eyes.php">Display Board</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>


<!-- Main Form Card -->
<div class="register-card">
  <!-- Header with Image -->
  <div class="header-img">
    <div class="header-title">Patient Registration</div>
  </div>

  <!-- Registration Form -->
  <form action="process_registereyes.php" method="POST">
    <div class="mb-3">
      <label>Patient Name <span class="required">*</span></label>
      <input type="text" name="patient_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>IC Number <span class="required">*</span></label>
      <input type="text" name="ic_number" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Phone Number <span class="required">*</span></label>
      <input type="text" name="phone_number" class="form-control" required>
    </div>

    <div class="mb-4">
      <label>Address <span class="required">*</span></label>
      <textarea name="address" rows="3" class="form-control" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Generate Queue</button>
  </form>
</div>

</body>
</html>
