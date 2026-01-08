<?php
include 'config.php';

// Get current serving
$current = $connection2->query("SELECT * FROM patient WHERE status='Being Served' ORDER BY register_time ASC LIMIT 1");
$current_patient = $current->fetch_assoc();

// Get waiting list
$waiting = $connection2->query("SELECT * FROM patient WHERE status='Waiting' ORDER BY register_time ASC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Display Board</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <meta http-equiv="refresh" content="5">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('img/bg-clinic.jpg') no-repeat center center fixed;
      background-size: cover;
      color: white;
    }

    /* Overlay gelap */
    body::before {
      content: "";
      position: fixed;
      top:0; left:0;
      width:100%; height:100%;
      background: rgba(0,0,0,0.6);
      z-index:-1;
    }

    /* Navbar */
    .navbar {
      background-color: rgba(255,255,255,0.95);
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .navbar-brand img {
      height: 50px;
      margin-right: 10px;
    }

    /* Header */
    .header-title {
      text-align: center;
      margin: 40px 0 30px;
      color: #ffc107;
    }
    .header-title h1 {
      font-weight: 700;
      font-size: 3rem;
      text-shadow: 0 2px 6px rgba(0,0,0,0.6);
    }

    /* Now Serving Card */
    .now-serving {
      background: linear-gradient(135deg, #0d6efd, #3a8dff);
      color: white;
      padding: 40px;
      border-radius: 15px;
      margin-bottom: 30px;
      text-align: center;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      transition: transform 0.3s;
    }
    .now-serving:hover {
      transform: scale(1.02);
    }
    .now-serving h1 {
      font-size: 6rem;
      font-weight: 700;
    }
    .now-serving p {
      font-size: 1.5rem;
      margin-top: 15px;
    }

    /* Waiting List */
    .waiting-card {
      background: rgba(255,255,255,0.95);
      color: #333;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
      padding: 20px;
    }
    .waiting-card h4 {
      font-weight: 600;
      margin-bottom: 20px;
    }
    .list-group-item {
      font-size: 1.5rem;
      text-align: center;
      border-radius: 8px;
      margin-bottom: 8px;
    }

    .queue-number.active {
      color: #dc3545;
      text-shadow: 0 0 25px rgba(220,53,69,0.8);
      transition: all 0.5s ease;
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
      if ('speechSynthesis' in window && number) {
        const digitsToWords = {
          '0': 'zero','1':'one','2':'two','3':'three','4':'four','5':'five',
          '6':'six','7':'seven','8':'eight','9':'nine'
        };
        let spokenNumber = number.split('').map(d=>digitsToWords[d]||'').join(' ');
        for (let i=0;i<3;i++){
          const msg = new SpeechSynthesisUtterance(spokenNumber);
          msg.lang = 'en-US';
          msg.rate = 0.6;
          msg.pitch = 1;
          msg.volume = 1;
          setTimeout(()=>{window.speechSynthesis.speak(msg)}, i*4000);
        }
      }
    }

    window.onload = function() {
      const currentNumber = "<?= $current_patient ? $current_patient['queue_number'] : '' ?>";
      if(currentNumber){ announceNumber(currentNumber); }
    };
 function toggleFullscreen() {
    const elem = document.documentElement;
    if (!document.fullscreenElement) {
      elem.requestFullscreen().catch(err => {
        alert('Fullscreen failed: ${err.message}');
      });
    }
  }

  // Optional: prevent accidental exit
  document.addEventListener("fullscreenchange", () => {
    if (!document.fullscreenElement) {
      console.log("Exited fullscreen");
      // You can optionally re-enter fullscreen here if needed
    }
  });
  
  </script>
</head>
<body>
  
    <!-- Fullscreen Button (kanan atas header) -->
 <button class="btn btn-outline-light fullscreen-btn" onclick="toggleFullscreen()">🖥️ Fullscreen</button>

 
 

 <div class="container mt-5 position-relative text-center">
  <!-- Header (tengah) -->
  <div class="header-title mb-0">
    <h1>🏥 Clinic Queue Display</h1>
  </div>

 
   

    <!-- Now Serving -->
    <?php if($current_patient): ?>
      <div class="now-serving">
        <h1 class="queue-number active"><?= $current_patient['queue_number'] ?></h1>
        <p><?= $current_patient['patient_name'] ?></p>
      </div>
    <?php else: ?>
      <div class="now-serving" style="background: #6c757d;">
        <h1>No patient being served</h1>
      </div>
    <?php endif; ?>

    <!-- Waiting List -->
    <div class="waiting-card">
      <h4>Next in Line</h4>
      <ul class="list-group">
        <?php while($row = $waiting->fetch_assoc()): ?>
          <li class="list-group-item"><?= $row['queue_number'] ?> - <?= $row['patient_name'] ?></li>
        <?php endwhile; ?>
        
      </ul>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
