<?php
include 'config.php';
session_start();

// Pastikan hanya admin boleh akses
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Nama admin
$adminName = isset($_SESSION['admin']) ? htmlspecialchars($_SESSION['admin']) : 'Admin';

// ===== Padam staff =====
if (isset($_POST['delete_staff'])) {
    $staff_id = $_POST['staff_id'];
    $delete = $connection1->query("DELETE FROM staff WHERE id='$staff_id'");

    if ($delete) {
        echo "<script>alert('Staff berjaya dipadam!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Ralat semasa memadam staff!');</script>";
    }
}

// ===== Kemaskini maklumat staff =====
if (isset($_POST['update_staff'])) {
    $staff_id = $_POST['staff_id'];
    $new_username = $_POST['new_username'];
    $new_password = $_POST['new_password'];

    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $connection1->query("UPDATE staff SET username='$new_username', password='$hashed_password' WHERE id='$staff_id'");
    } else {
        $update = $connection1->query("UPDATE staff SET username='$new_username' WHERE id='$staff_id'");
    }

    if ($update) {
        echo "<script>alert('Maklumat staff berjaya dikemaskini!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Ralat semasa kemaskini maklumat staff!');</script>";
    }
}

// ===== Fungsi carian =====
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $staffList = $connection1->query("SELECT * FROM staff WHERE role='staff' AND (username LIKE '%$search%' OR email LIKE '%$search%')");
} else {
    $staffList = $connection1->query("SELECT * FROM staff WHERE role='staff'");
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - Urus Staff</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #753a88, #cc2b5e);
        min-height: 100vh;
    }
    .top-bar {
        background-color: #0d6efd;
        color: white;
        font-size: 14px;
        padding: 6px 0;
        text-align: center;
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
    .container-dashboard {
        margin-top: 80px;
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        padding: 30px;
    }
    h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #0d6efd;
    }
    table {
        text-align: center;
        vertical-align: middle;
    }
    th {
        background-color: #0d6efd !important;
        color: #fff !important;
    }
    input[type="text"], input[type="password"] {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 6px;
        width: 100%;
    }
    button, .btn {
        border: none;
        padding: 6px 12px;
        color: #fff;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-primary {
        background-color: #0d6efd;
    }
    .btn-primary:hover {
        background-color: #0a58ca;
    }
    .btn-danger {
        background-color: #dc3545;
    }
    .btn-danger:hover {
        background-color: #bb2d3b;
    }
    .search-box {
        max-width: 300px;
    }
  </style>
</head>
<body>

<div class="top-bar">
  🏥 KPJ Sibu Medical Centre - Admin Portal
</div>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index_admin.php">
      <img src="img/logo1.png" alt="Clinic Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navMenu">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="index_admin.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Manage Staff</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container container-dashboard">
  <h2>Dashboard Admin – Urus Staff</h2>

  <div class="d-flex justify-content-between mb-3 flex-wrap">
    <a href="registerStaf.php" class="btn btn-success mb-2">
      ➕ Daftar Staff Baharu (Visiting Clinic)
    </a>
    <form method="GET" class="d-flex search-box">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control me-2" placeholder="Cari staff...">
      <button type="submit" class="btn btn-primary">Cari</button>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama (Username)</th>
          <th>Email</th>
          <th>Tindakan</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($staffList->num_rows > 0) { ?>
          <?php while ($row = $staffList->fetch_assoc()) { ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
              <form method="POST" class="d-flex flex-column flex-md-row gap-2">
                <input type="hidden" name="staff_id" value="<?= $row['id'] ?>">
                <input type="text" name="new_username" value="<?= htmlspecialchars($row['username']) ?>" required>
                <input type="password" name="new_password" placeholder="Kata laluan baru (jika perlu)">
                
                <button type="submit" name="update_staff" class="btn btn-primary btn-sm">Kemaskini</button>

                <button type="submit" name="delete_staff" class="btn btn-danger btn-sm"
                  onclick="return confirm('Adakah anda pasti ingin memadam staff ini?')">
                  Padam
                </button>
              </form>
            </td>
          </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td colspan="4">Tiada staff ditemui.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
