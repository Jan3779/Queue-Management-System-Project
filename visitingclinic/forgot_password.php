<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $query = $conn->query("SELECT * FROM staff WHERE email='$email'");

    if ($query->num_rows > 0) {
        $token = bin2hex(random_bytes(50));
        $conn->query("UPDATE staff SET reset_token='$token', reset_expiry=DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE email='$email'");

        // Hantar link reset (gunakan mail() atau PHPMailer)
        $reset_link = "http://localhost/VisitingClinic/reset_password.php?token=$token";
        $subject = "Reset Kata Laluan Anda";
        $message = "Klik pautan berikut untuk menetapkan semula kata laluan anda: $reset_link";
        $headers = "From: noreply@visitingclinic.com";

        if (mail($email, $subject, $message, $headers)) {
            echo "<script>alert('Pautan reset kata laluan telah dihantar ke emel anda!'); window.location='loginStaff.php';</script>";
        } else {
            echo "<script>alert('Ralat menghantar emel.');</script>";
        }
    } else {
        echo "<script>alert('Emel tidak dijumpai!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Lupa Kata Laluan</title>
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
a { text-decoration: none; color: #007bff; }
</style>
</head>
<body>
<div class="container">
  <h2>Lupa Kata Laluan</h2>
  <p>Masukkan emel anda untuk menerima pautan tetapan semula kata laluan.</p>
  <form method="POST">
    <input type="email" name="email" placeholder="Masukkan Emel Anda" required>
    <button type="submit" name="submit">Hantar Pautan Reset</button>
  </form>
  <p><a href="loginStaff.php">Kembali ke Login</a></p>
</div>
</body>
</html>
