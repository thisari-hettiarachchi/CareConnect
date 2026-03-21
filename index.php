<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect - Home Page</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">
        
        <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <section class="home">
            <div class="content">
                <h3>Empowering You to Take Control <br>of Your Health and Wellness</h3>
                <p>Connecting You to Quality Healthcare Services</p>
                <a href="doctor.php" class="btn">Find a Doctor</a>
            </div>
        </section>
        
        <?php include('components/marquee.php'); ?>

        <?php include('speciality.php'); ?>

        <?php include('components/marquee.php'); ?>

        


        <section class="stats-section">
            <div class="stats-grid">
                <div class="stat-item" data-target="50000" data-suffix="K+">
                <h3>0</h3>
                <p>Happy Patients</p>
                </div>
                <div class="stat-item" data-target="2500" data-suffix="+">
                <h3>0</h3>
                <p>Verified Doctors</p>
                </div>
                <div class="stat-item" data-target="4.9" data-suffix="/5" data-decimal="true">
                <h3>0</h3>
                <p>Average Rating</p>
                </div>
                <div class="stat-item" data-target="1000000" data-suffix="M+" data-format="M">
                <h3>0</h3>
                <p>Appointments Booked</p>
                </div>
            </div>
        </section>

        
        <?php include('top_doc.php'); ?>

        <script src="js/user.js"></script>

        <script src="js/count.js"></script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>
        
        <?php include('components/footer.php'); ?>
    </body>
</html>