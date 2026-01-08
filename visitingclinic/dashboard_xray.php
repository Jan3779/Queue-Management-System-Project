<?php
include 'config.php';

// Handle NEXT button
if (isset($_POST['next'])) {
    $connection3->query("UPDATE patient 
                  SET status='Being Served' 
                  WHERE status='Waiting' 
                  ORDER BY register_time ASC LIMIT 1");
}

// Handle MARK SERVED button
if (isset($_POST['served'])) {
    $connection3->query("UPDATE patient 
                  SET status='Served' 
                  WHERE status='Being Served' 
                  ORDER BY register_time ASC LIMIT 1");
}

// Get current serving
$current = $connection3->query("SELECT * FROM patient WHERE status='Being Served' ORDER BY register_time ASC LIMIT 1");
$current_patient = $current->fetch_assoc();

// Get waiting list
$waiting = $connection3->query("SELECT * FROM patient WHERE status='Waiting' ORDER BY register_time ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Clinic Queue Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6fa;
    }

    /* Navbar */
    .navbar {
      background-color: #ffffff;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .navbar-brand img {
      height: 50px;
      margin-right: 10px;
    }

    /* Header */
    .dashboard-header {
      text-align: center;
      margin-bottom: 30px;
    }
    .dashboard-header h2 {
      font-weight: 700;
      color: #0d6efd;
    }
    .dashboard-header p {
      color: #6c757d;
    }

    /* Now Serving Card */
    .now-serving {
      background: linear-gradient(135deg, #0d6efd, #3a8dff);
      color: white;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      margin-bottom: 30px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .now-serving h3 {
      font-size: 2.5rem;
      font-weight: 700;
    }
    .now-serving p {
      font-size: 1.2rem;
      margin-top: 10px;
    }

    /* Buttons */
    .queue-btn {
      padding: 12px 25px;
      font-size: 1.1rem;
      border-radius: 10px;
      margin-right: 15px;
      transition: all 0.3s;
    }
    .queue-btn:hover {
      transform: scale(1.05);
    }

    /* Waiting List */
    .waiting-list .card {
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
      margin-bottom: 15px;
    }
    .waiting-list .card-body {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
     /* Navbar */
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

    /* Hover dan klik (warna biru dalam petak) */
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
      background-color: #0d6efd !important;
      color: white !important;
    }

    .navbar-nav .nav-link.text-danger:hover {
      background-color: #dc3545 !important;
      color: white !important;
    }

  </style>
  <script>
    function announceNumber(number) {
      if ('speechSynthesis' in window) {
        const digitsToWords = {
          '0': 'zero', '1': 'one', '2': 'two', '3': 'three',
          '4': 'four', '5': 'five', '6': 'six', '7': 'seven',
          '8': 'eight', '9': 'nine'
        };
        let spokenNumber = number.split('').map(d => digitsToWords[d] || '').join(' ');
        for (let i = 0; i < 3; i++) {
          const msg = new SpeechSynthesisUtterance();
          msg.lang = 'en-US';
          msg.rate = 0.6;
          msg.pitch = 1;
          msg.volume = 1;
          msg.text = spokenNumber;
          setTimeout(() => { window.speechSynthesis.speak(msg); }, i * 4000);
        }
      }
    }

    function handleNext(event) {
      const currentNumber = "<?= $current_patient ? $current_patient['queue_number'] : '' ?>";
      if (currentNumber) {
        setTimeout(() => announceNumber(currentNumber), 800);
      }
    }
  </script>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img src="img/logo1.png" alt="Clinic Logo">
        <span class="fw-bold text-primary">X-Ray Clinic</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navMenu">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="register_xray.php">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="dashboardboard_xray.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="displayboard_xray.php">Display Board</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="dashboard-header">
      <h2>Clinic Queue Dashboard</h2>
      <p>Manage your patients efficiently and professionally</p>
    </div>

    <!-- Now Serving -->
    <?php if ($current_patient): ?>
      <div class="now-serving">
        <h3>Queue #: <?= $current_patient['queue_number'] ?></h3>
        <p><?= $current_patient['patient_name'] ?></p>
      </div>
      <script>
        announceNumber("<?= $current_patient['queue_number'] ?>");
      </script>
    <?php else: ?>
      <div class="now-serving" style="background: #6c757d;">
        <h3>No patient being served</h3>
      </div>
    <?php endif; ?>

    <!-- Buttons -->
    <form method="POST" class="mb-4" onsubmit="handleNext(event)">
      <button type="submit" name="next" class="btn btn-primary queue-btn">Next</button>
      <button type="submit" name="served" class="btn btn-success queue-btn">Mark Served</button>
    </form>

    <!-- Waiting List -->
    <h4 class="mb-3">Waiting List</h4>
    <div class="waiting-list">
      <?php while ($row = $waiting->fetch_assoc()): ?>
        <div class="card">
          <div class="card-body">
            <span>Queue #: <?= $row['queue_number'] ?></span>
            <span><?= $row['patient_name'] ?></span>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
