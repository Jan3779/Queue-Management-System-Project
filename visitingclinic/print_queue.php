<?php
include 'config.php';

// Ambil patient terbaru yang status 'Waiting'
$result = $connection1->query("SELECT * FROM patient WHERE status='Waiting' ORDER BY register_time DESC LIMIT 1");
$patient = $result->fetch_assoc();

// Nombor giliran
$queue = $patient ? $patient['queue_number'] : 'UNKNOWN';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Queue Slip</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  @media print {
    @page { size: 80mm auto; margin: 5mm; }
    body { -webkit-print-color-adjust: exact; }
    .no-print { display: none; }
  }

  body {
    width: 80mm;
    margin: 0 auto;
    text-align: center;
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
  }

  .ticket {
    border: 2px dashed #333;
    padding: 15px;
    margin-top: 20px;
    border-radius: 10px;
    background: white;
  }

  .ticket img {
    height: 60px;
    margin-bottom: 10px;
  }

  .queue-number {
    font-size: 4rem;
    font-weight: bold;
    color: #007bff;
  }

  .barcode {
    margin-top: 15px;
  }

  .btn-custom {
    width: 80%;
    margin: 5px auto;
  }
</style>
</head>
<body onload="window.print()">

  <!-- 🔹 Queue Slip -->
  <div class="ticket mt-3">
    <!-- Logo KPJ -->
    <img src="img/logo1.png" alt="KPJ Logo">

    <h4 class="fw-bold">🏥 Visiting Clinic</h4>
    <hr>
    <p>Your Queue Number</p>
    <div class="queue-number"><?= htmlspecialchars($queue) ?></div>

    <div class="barcode">
      <svg id="barcode"></svg>
    </div>
    <hr>
    <p><small>Please wait for your number to be called.</small></p>
  </div>

  <!-- 🔹 Buttons (tidak akan dicetak) -->
  <div class="text-center mt-3 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-custom">🖨️ Print Slip</button>
    <a href="visit_home.php" class="btn btn-danger btn-custom">🚪 Exit</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
  <script>
    JsBarcode("#barcode", "<?= $queue ?>", {
      format: "CODE128",
      displayValue: true,
      lineColor: "#000",
      width: 2,
      height: 50
    });
  </script>

</body>
</html>
