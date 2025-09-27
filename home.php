<?php 
    include 'components/connect.php';

    if (isset($_COOKIE['patient_id'])) {
        $patient_id = $_COOKIE['patient_id'];
    }else{
        $patient_id = '';
    }


?>

<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect - Home Page</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">
        
        <link rel="shortcut icon" href="" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <section class="home">
            <div class="content">
                <h3>Empowering You to Take Control <br>of Your Health and Wellness</h3>
                <p>Connecting You to Quality Healthcare Services</p>
                <a href="doctors.php" class="btn">Find a Doctor</a>
            </div>
        </section>

        <section class="marquee-section">
            <div class="marquee-container">
                <div class="marquee-track" id="marquee">
                    <span class="marquee-item"><i class='bx bx-calendar'></i> Book Doctors Fast</span>
                    <span class="marquee-item"><i class='bx bx-user-check'></i> Find Specialists</span>
                    <span class="marquee-item"><i class='bx bx-laptop'></i> Online Consultations</span>
                    <span class="marquee-item"><i class='bx bx-time'></i> Appointment Reminders</span>
                    <span class="marquee-item"><i class='bx bx-plus-medical'></i> Emergency Services</span>
                    <span class="marquee-item"><i class='bx bx-capsule'></i> Prescription Refills</span>
                    <span class="marquee-item"><i class='bx bx-test-tube'></i> Lab Test Results</span>
                    <span class="marquee-item"><i class='bx bx-heart'></i> Expert Medical Care</span>
                </div>
            </div>
        </section>

        <?php include('speciality.php'); ?>

        <script src="js/user.js"></script>
    </body>
</html>