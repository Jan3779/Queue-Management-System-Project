<?php
include 'config.php';
session_start();

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $clinic = $_POST['clinic']; // Ambil pilihan klinik

    // Pilih sambungan pangkalan data ikut klinik staf
    if ($clinic === 'clinic_db') {
        $conn = $connection1;
    } elseif ($clinic === 'eyes_clinic') {
        $conn = $connection2;
    } elseif ($clinic === 'xray_db') {
        $conn = $connection3;
    } else {
        die("Invalid clinic selection.");
    }

    // Elak SQL Injection
    $username = $conn->real_escape_string($username);

    // ✅ 1️⃣ SEMAK DULU DALAM DATABASE UTAMA (clinic_db) UNTUK ADMIN
    $adminCheck = $connection1->query("SELECT * FROM staff WHERE (username='$username' OR email='$username') AND role='admin'");

    if ($adminCheck && $adminCheck->num_rows > 0) {
        $admin = $adminCheck->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['staff_id'] = $admin['id'];
            $_SESSION['staff'] = $admin['username'];
            $_SESSION['role'] = $admin['role'];
            $_SESSION['clinic'] = $clinic;

            echo "<script>alert('Welcome Admin!'); window.location='index_admin.php';</script>";
            exit;
        }
    }

    // ✅ 2️⃣ KALAU BUKAN ADMIN, SEMAK DALAM DATABASE KLINIK PILIHAN
    $result = $conn->query("SELECT * FROM staff WHERE username='$username' OR email='$username'");

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['staff_id'] = $row['id'];
            $_SESSION['staff'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['clinic'] = $clinic;

            if ($clinic === 'clinic_db') {
                echo "<script>alert('Welcome to Visiting Clinic!'); window.location='visit_home.php';</script>";
            } elseif ($clinic === 'eyes_clinic') {
                echo "<script>alert('Welcome to Eyes Clinic!'); window.location='index_eyes.php';</script>";
            } elseif ($clinic === 'xray_db') {
                echo "<script>alert('Welcome to X-Ray Clinic!'); window.location='xray_home.php';</script>";
            }
        } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('User not found!');</script>";
    }
}

// 🔍 SEMAK jika ada admin global dalam clinic_db
$admin_exists = false;
$checkAdmin = $connection1->query("SELECT * FROM staff WHERE role='admin' LIMIT 1");
if ($checkAdmin && $checkAdmin->num_rows > 0) {
    $admin_exists = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
      height: 100vh;
      background: url('img/medical.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: inherit;
      filter: blur(8px);
      transform: scale(1.1);
      z-index: -1;
    }

    .container {
      width: 900px;
      height: 500px;
      background-color: white;
      display: flex;
      border-radius: 20px;
      box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }

    .login-form {
      width: 50%;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .login-form h2 { margin-bottom: 15px; font-size: 28px; color: #1a1a1a; }
    .login-form p { font-size: 14px; color: #333; margin-bottom: 25px; }
    .input-box { position: relative; margin-bottom: 25px; }

    .input-box input, .input-box select {
      width: 100%; padding: 12px 40px;
      border: 1px solid #ccc; border-radius: 6px;
      outline: none; font-size: 14px;
    }

    .input-box i { position: absolute; top: 50%; left: 12px; transform: translateY(-50%); color: #777; }

    .login-form button {
      width: 100%; padding: 12px; border: none;
      background: linear-gradient(to right, #4facfe, #00f2fe);
      color: white; font-size: 16px; border-radius: 6px;
      cursor: pointer; transition: 0.3s ease; margin-bottom: 15px;
    }

    .login-form button:hover { opacity: 0.9; }

    .register-link { text-align: center; font-size: 13px; }
    .register-link a { color: #007bff; text-decoration: none; font-weight: 500; }
    .register-link a:hover { text-decoration: underline; }

    .illustration {
      width: 50%;
      background: url('img/mc.jpg') no-repeat center center;
      background-size: contain;
      background-color: #f5f9ff;
      display: flex; align-items: center; justify-content: center;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="login-form">
    <h2>Login</h2>
    <p>Welcome to the Clinics Management Portal</p>
    <form method="POST">
      <div class="input-box">
        <i class="fa fa-user"></i>
        <input type="text" name="username" placeholder="Username or Email" required>
      </div>
      <div class="input-box">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>

      <div class="input-box">
        <i class="fa fa-hospital"></i>
        <select name="clinic" required>
          <option value="" disabled selected>Select Clinic</option>
          <option value="clinic_db">Visiting Clinic</option>
          <option value="eyes_clinic">Eyes Clinic</option>
          <option value="xray_db">X-Ray Clinic</option>
        </select>
      </div>

      <button type="submit" name="login">Login</button>
    </form>

    <?php if (!$admin_exists): ?>
      <div class="register-link">
        <a href="register_admin.php">Register Admin</a>
      </div>
    <?php endif; ?>

  </div>

  <div class="illustration"></div>
</div>

</body>
</html>
