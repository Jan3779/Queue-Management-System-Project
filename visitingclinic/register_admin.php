<?php
include 'config.php';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Admin sentiasa disimpan dalam clinic_db
    $conn = $connection1;

    // Semak jika sudah ada admin
    $checkAdmin = $conn->query("SELECT * FROM staff WHERE role='admin'");
    if ($checkAdmin->num_rows > 0) {
        echo "<script>alert('Admin already exists!'); window.location='login.php';</script>";
        exit;
    }

    $check = $conn->query("SELECT * FROM staff WHERE username='$username' OR email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Username or email already exists!');</script>";
    } else {
        $query = "INSERT INTO staff (username, email, password, role) VALUES ('$username', '$email', '$password', 'admin')";
        if ($conn->query($query)) {
            echo "<script>alert('Admin registered successfully!'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Registration failed! Please try again.');</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
    body {
      height: 100vh;
      background: url('img/medical.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    form {
      background: rgba(255,255,255,0.95);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
      width: 400px;
    }

    h2 { text-align: center; margin-bottom: 20px; }

    input, select, button {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    button {
      background: linear-gradient(to right, #4facfe, #00f2fe);
      color: white; border: none; font-size: 16px; cursor: pointer;
    }

    button:hover { opacity: 0.9; }

    a {
      display: block;
      text-align: center;
      color: #007bff;
      margin-top: 10px;
      text-decoration: none;
    }

    a:hover { text-decoration: underline; }
  </style>
</head>
<body>

<form method="POST">
  <h2>Register Admin</h2>
  <input type="text" name="username" placeholder="Username" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <select name="clinic" required>
    <option value="" disabled selected>Select Clinic</option>
    <option value="clinic_db">Visiting Clinic</option>
    <option value="eyes_clinic">Eyes Clinic</option>
    <option value="xray_db">X-Ray Clinic</option>
  </select>
  <button type="submit" name="register">Register</button>
  <a href="login.php">Back to Login</a>
</form>

</body>
</html>
