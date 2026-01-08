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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>

  <style>
    /* ===== RESET ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    /* ===== BODY FLEX SETUP ===== */
    html, body {
      height: 100%;
    }

    body {
      display: flex;
      flex-direction: column;
      background-color: #f1f1f8;
      color: #333;
      min-height: 100vh;
    }

    main {
      flex: 1; /* isi ruang tengah supaya footer turun ke bawah */
    }

    /* ===== TOP BAR ===== */
    .top-bar {
      background-color: #0d6efd;
      color: white;
      font-size: 15px;
      padding: 8px 0;
      text-align: center;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    /* ===== NAVBAR ===== */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 50px;
      background-color: #f1f1f8;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .logo img {
      height: 70px; /* Besarkan logo */
      width: auto;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
      align-items: center;
    }

    nav ul li a {
      text-decoration: none;
      color: #333;
      font-size: 15px;
      font-weight: 500;
      transition: color 0.3s;
      background: #ffffff;
      padding: 8px 16px;
      border-radius: 25px;
      border: 1px solid #ccc;
    }

    nav ul li a:hover {
      background: #007bff;
      color: #fff;
      border-color: #007bff;
    }

    /* ===== GALLERY ===== */
    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      padding: 50px;
      justify-content: center;
    }

    .card {
      background: white;
      border-radius: 5px;
      overflow: hidden;
      text-decoration: none;
      color: inherit;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .card-text {
      text-align: center;
      padding: 15px;
    }

    .card-text h3 {
      font-size: 16px;
      font-weight: 600;
    }

    /* ===== FOOTER ===== */
    footer {
      background-color: #0d6efd;
      color: white;
      text-align: center;
      padding: 15px 0;
      font-size: 14px;
      margin-top: auto; /* pastikan footer sentiasa di bawah */
    }
  </style>
</head>
<body>

  <!-- ===== TOP BAR ===== -->
  <div class="top-bar">
    🏥 KPJ Sibu Medical Centre - Admin Portal
  </div>

  <!-- ===== NAVBAR ===== -->
  <header>
    <div class="logo">
      <a href="index.html">
        <img src="img/logo1.png" alt="Website Logo">
      </a>
    </div>
    <nav>
      <ul>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- ===== MAIN CONTENT ===== -->
  <main>
    <section class="gallery">
      <a href="admin_dashboard.php" class="card">
        <img src="img/clinic.jpg" alt="Clinic">
        <div class="card-text">
          <h3>Visiting Clinic</h3>
        </div>
      </a>

      <a href="thomas_manage.php" class="card">
        <img src="img/eyes.jpg" alt="Design 2">
        <div class="card-text">
          <h3>Eyes Clinic</h3>
        </div>
      </a>

      <a href="xray_manage.php" class="card">
        <img src="img/xray.jpg" alt="Design 3">
        <div class="card-text">
          <h3>Diagnostics & Imaging</h3>
        </div>
      </a>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer>
    &copy; <?= date("Y") ?> KPJ Sibu Medical Centre | Admin Portal
  </footer>

</body>
</html>
