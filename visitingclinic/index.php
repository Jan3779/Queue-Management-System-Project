<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Management - Homepage</title>

    <!-- Link Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            margin: 0;
            background: url('img/healthfamily.png') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            position: relative;
        }

        /* Overlay blur keseluruhan */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(6px);
            background-color: rgba(255, 255, 255, 0.6);
            z-index: 0;
        }

        .header, .content, footer {
            position: relative;
            z-index: 1;
        }

        .content {
            flex: 1;
        }

        /* Header putih dengan garis abstrak di kiri dan kanan */
        .header {
            position: relative;
            background-color: white;
            padding: 40px 0;
            border-bottom: 3px solid #02406aff;
            overflow: hidden;
        }

        /* Garis abstrak kiri */
        .header::before {
            content: "";
            position: absolute;
            top: 0;
            left: -50px;
            width: 250px;
            height: 100%;
            background: radial-gradient(circle at right, rgba(2, 64, 106, 0.25), transparent 70%);
            transform: skewY(-10deg);
            z-index: 0;
        }

        /* Garis abstrak kanan */
        .header::after {
            content: "";
            position: absolute;
            top: 0;
            right: -50px;
            width: 250px;
            height: 100%;
            background: radial-gradient(circle at left, rgba(102, 51, 105, 0.25), transparent 70%);
            transform: skewY(10deg);
            z-index: 0;
        }

        .header img, .system-logo {
            position: relative;
            z-index: 1;
        }

        .system-logo {
            font-weight: bold;
            font-size: 28px;
            color: #663369;
        }

        .module-card {
            border: none;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            transition: 0.3s;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.95);
        }

        .module-card:hover {
            transform: scale(1.03);
        }

        .module-card img {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            height: 120px;
            object-fit: cover;
        }

        .module-title {
            font-weight: bold;
            color: #663369fd;
            text-align: center;
            padding: 10px 0;
        }

        footer {
            background-color: #0d6efd;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 14px;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .system-logo {
                font-size: 22px;
            }

            .header img {
                width: 80%;
            }

            .module-card img {
                height: 100px;
            }

            .header::before, .header::after {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header text-center">
        <img src="img/logo.jpg" width="500" alt="Logo">
        <h2 class="system-logo mt-2">Queue Management System (QMS)</h2>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container mt-4">
            <div class="row g-4 justify-content-center">
                <?php
                // Senarai modul
                $modules = [
                    ["Eyes Clinic", "img/eyes.jpg", "login.php?module=eyes"],
                    ["Visiting Clinic", "img/visitclinic.jpg", "login.php?module=visit"],
                    [" Diagnostics & Imaging", "img/xray.jpg", "login.php?module=imaging"],
                    
                ];

                foreach ($modules as $mod) {
                    echo '
                    <div class="col-12 col-md-3">
                        <a href="'.$mod[2].'" style="text-decoration: none; color: inherit;">
                            <div class="card module-card text-center">
                                <img src="'.$mod[1].'" alt="'.$mod[0].'">
                                <div class="card-body">
                                    <p class="module-title">'.$mod[0].'</p>
                                </div>
                            </div>
                        </a>
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; <?= date("Y") ?> KPJ Sibu Medical Centre | All Rights Reserved
        <div style="text-align: right; margin: 10px;">
  <a href="index_admin.php" 
     style="color: gray; text-decoration: none; font-weight: bold;"
     onmousedown="this.style.color='red';" 
     onmouseup="this.style.color='gray';">
     Admin Login
  </a>
</div>

    </footer>

    <!-- Bootstrap Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
