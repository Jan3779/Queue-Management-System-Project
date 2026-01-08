<?php
session_start();
include 'config.php';

// ✅ Pastikan hanya admin boleh akses halaman ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access denied! Only admin can register staff.'); window.location='login.php';</script>";
    exit();
}

// ✅ Bila admin tekan butang daftar staf
if (isset($_POST['register'])) {
    $username = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $clinic = $_POST['clinic']; // Klinik dipilih dari dropdown

    // ✅ Pilih sambungan database ikut klinik
    if ($clinic === 'clinic_db') {
        $conn = $connection1;
    } elseif ($clinic === 'eyes_clinic') {
        $conn = $connection2;
    } elseif ($clinic === 'xray_db') {
        $conn = $connection3;
    } else {
        die("Invalid clinic selection.");
    }

    // ✅ Semak jika email sudah digunakan
    $check = $conn->query("SELECT * FROM staff WHERE email='$email'");
    if ($check && $check->num_rows > 0) {
        echo "<script>alert('This email is already registered in this clinic!');</script>";
    } else {
        // ✅ Simpan data ke database
        $sql = "INSERT INTO staff (username, email, password, role) 
                VALUES ('$username', '$email', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Staff registration successful!'); window.location='admin_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error during registration: " . addslashes($conn->error) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Registration</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      display: flex;
      height: 100vh;
      align-items: center;
      justify-content: center;
      background: url('img/CLINIC.jpg') no-repeat center center/cover;
      position: relative;
      overflow: hidden;
    }

    body::before {
      content: "";
      position: absolute;
      inset: 0;
      backdrop-filter: blur(8px);
      background: rgba(0, 0, 0, 0.3);
      z-index: 1;
    }

    .container {
      display: flex;
      width: 900px;
      height: 580px;
      background: white;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      border-radius: 15px;
      overflow: hidden;
      position: relative;
      z-index: 2;
    }

    .left {
      width: 50%;
      background: linear-gradient(to right, #cc2b5e, #753a88);
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    .left img {
      width: 80%;
      border-radius: 10px;
      opacity: 0.9;
      z-index: 1;
    }

    .left::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.35);
      z-index: 1;
    }

    .right {
      width: 50%;
      padding: 40px 45px;
      position: relative;
      z-index: 3;
      background-color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .right h2 {
      margin-bottom: 20px;
      font-size: 26px;
      font-weight: 600;
      color: #333;
      text-align: center;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      font-size: 14px;
      font-weight: 500;
      color: #555;
      margin-bottom: 4px;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
      transition: 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #753a88;
    }

    .btn {
      width: 100%;
      padding: 10px;
      margin-top: 8px;
      background: linear-gradient(to right, #cc2b5e, #753a88);
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn:hover {
      opacity: 0.9;
    }

    .signin-link {
      text-align: center;
      margin-top: 10px;
      font-size: 13px;
    }

    .signin-link a {
      text-decoration: none;
      color: #753a88;
      font-weight: 500;
    }

    .signin-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        width: 90%;
        height: auto;
      }
      .left {
        width: 100%;
        height: 200px;
      }
      .right {
        width: 100%;
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="left">
    <img src="img/nurse.png" alt="Staff Registration">
  </div>

  <div class="right">
    <h2>Register New Staff</h2>
    <form method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter staff full name..." required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="Enter staff email..." required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password..." required>
      </div>

      <div class="form-group">
        <label>Role</label>
        <select name="role" required>
          <option value="">-- Select Role --</option>
          <option value="staff">Staff</option>
          <option value="admin">Admin</option>
        </select>
      </div>

      <div class="form-group">
        <label>Clinic</label>
        <select name="clinic" required>
          <option value="">-- Select Clinic --</option>
          <option value="clinic_db">Visiting Clinic</option>
          <option value="eyes_clinic">Eyes Clinic</option>
          <option value="xray_db">X-Ray Clinic</option>
        </select>
      </div>

      <button type="submit" name="register" class="btn">Register Staff</button>

      <div class="signin-link">
        <p><a href="admin_dashboard.php">← Back to Dashboard</a></p>
      </div>
    </form>
  </div>
</div>

</body>
</html>
