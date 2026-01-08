<?php
include 'config.php';

// Ambil nombor giliran terakhir untuk tarikh hari ini
$sql = "
    SELECT MAX(CAST(SUBSTRING(queue_number, 2) AS UNSIGNED)) AS last_num
    FROM patient
    WHERE DATE(register_time) = CURDATE()
";
$result = $connection3->query($sql);
$row = $result->fetch_assoc();

// Jika ada nombor hari ini → tambah 1, kalau tiada → mula dari 1
$last_num = $row['last_num'] ? $row['last_num'] + 1 : 1;

// Format nombor giliran: A0001, A0002, ...
$queue_number = 'A' . str_pad($last_num, 4, '0', STR_PAD_LEFT);

// Masukkan ke dalam database dengan status 'Waiting'
$stmt = $connection3->prepare("
    INSERT INTO patient (queue_number, status, register_time)
    VALUES (?, 'Waiting', NOW())
");
$stmt->bind_param("s", $queue_number);
$stmt->execute();

// Redirect ke halaman cetakan slip giliran
header("Location: print_queue_xray.php?queue=" . $queue_number);
exit;
?>
