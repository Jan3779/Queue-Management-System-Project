<?php
// Konfigurasi sambungan ke pangkalan data 1
$host1 = "localhost";
$user1 = "root";
$pass1 = "";
$db1   = "clinic_db";

// Konfigurasi sambungan ke pangkalan data 2
$host2 = "localhost";
$user2 = "root";
$pass2 = "";
$db2   = "eyes_clinic";

// Konfigurasi sambungan ke pangkalan data 3
$host3 = "localhost";
$user3 = "root";
$pass3 = "";
$db3   = "xray_db";

// Cipta sambungan ke MySQL untuk setiap pangkalan data
$connection1 = new mysqli($host1, $user1, $pass1, $db1);
$connection2 = new mysqli($host2, $user2, $pass2, $db2);
$connection3 = new mysqli($host3, $user3, $pass3, $db3);

// Semak jika sambungan gagal
if ($connection1->connect_error) {
    die("Connection to visiting_clinic failed: " . $connection1->connect_error);
}
if ($connection2->connect_error) {
    die("Connection to eyes_clinic failed: " . $connection2->connect_error);
}
if ($connection3->connect_error) {
    die("Connection to xray failed: " . $connection3->connect_error);
}
?>