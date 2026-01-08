<?php
include 'config.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $query = $conn->query("SELECT * FROM staff WHERE reset_token='$token' AND reset_expiry > NOW()");

    if ($query->num_rows == 0) {
        echo "<script>alert('Token tidak sah atau tamat tempoh!'); window.location='loginStaff.php';</script>";
        exit();
    }

    if (isset($_POST['reset'])) {
        $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $conn->query("UPDATE staff SET password='$new_password', reset_token=NULL, reset_expiry=NULL WHERE reset_token='$token'");
        echo "<script>alert('Kata laluan berjaya ditetapkan semula!'); window.location='loginStaff.php';</script>";
    }
} else {
    header("Location: loginStaff.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Tetapkan Semula Kata Laluan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
body {
  background: #f0f8ff;
  font-family: 'Poppins', sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.container {
  background: #fff;
  padding: 30px 40px;
  border-radius: 12px;
  box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
  text-align: center;
  width: 400px;
}
input {
  width: 100%;
  padding: 10px;
  margin: 12px 0;
  border: 1px solid #ccc;
  border-radius: 6px;
}
button {
  background: linear-gradient(to right, #4facfe, #00f2fe);
  color: white;
  padding: 10px;
  border: none;
  width: 100%;
  border-radius: 6px;
  cursor: pointer;
}
</style>
</head>
<body>
<div class="container">
  <h2>Tetapkan Semula Kata Laluan</h2>
  <form method="POST">
    <input type="password" name="password" placeholder="Masukkan Kata Laluan Baharu" required>
    <button type="submit" name="reset">Reset Kata Laluan</button>
  </form>
</div>
</body>
</html>
