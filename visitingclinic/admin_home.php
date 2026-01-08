<?php
session_start();

// Semak jika pengguna belum login atau bukan admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Jika tiada nama admin diset (elak ralat undefined)
$adminName = isset($_SESSION['admin']) ? htmlspecialchars($_SESSION['admin']) : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>KPJ Sibu Medical Centre - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    .top-bar {
      background-color: #0d6efd;
      color: white;
      font-size: 14px;
      padding: 6px 0;
    }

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

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      background-color: #0d6efd !important;
      color: white !important;
    }

    .navbar-nav .nav-link.text-danger:hover {
      background-color: #dc3545 !important;
      color: white !important;
    }

    .hero {
      position: relative;
      background: url("img/doctor.jpeg") no-repeat center center/cover;
      height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.45);
    }
    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .hero p {
      font-size: 1.2rem;
      margin-top: 10px;
    }

    footer {
      background-color: #0d6efd;
      color: white;
      text-align: center;
      padding: 15px 0;
      font-size: 14px;
      margin-top: 60px;
    }
  </style>
</head>
<body>

<div class="top-bar text-center">
  <span>🏥 KPJ Sibu Medical Centre - Admin Portal</span>
</div>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="img/logo1.png" alt="Clinic Logo">
     
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="admin_home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Manage Staff</a></li>
      
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="hero-content">
    <h1>Welcome, <?= $adminName ?>!</h1>
    <p>Admin Dashboard for KPJ Sibu Medical Centre.</p>
  </div>
</section>

<footer>
  &copy; <?= date("Y") ?> KPJ Sibu Medical Centre | Admin Portal
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
