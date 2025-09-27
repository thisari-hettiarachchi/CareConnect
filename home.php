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

        <section class="specialty">
            <h1 class="heading">Find by Speciality</h1>
            <p>Browse our trusted medical specialists and book your appointment with ease. Get expert care from certified professionals.</p>
            
            <div class="box-container">
                <div class="box">
                    <div class="icon-wrapper"><i class='bx bxs-heart'></i></div>
                    <h3>Cardiology</h3>
                    <p class="specialty-description">Expert heart care and cardiovascular treatments from experienced cardiologists.</p>
                    <button class="book-btn">Book Appointment</button>
                </div>

                <div class="box">
                    <div class="icon-wrapper"><i class='bx bxs-brain'></i></div>
                    <h3>Neurology</h3>
                    <p class="specialty-description">Comprehensive brain and nervous system care with advanced diagnostic tools.</p>
                    <button class="book-btn">Book Appointment</button>
                </div>

                <div class="box">
                    <div class="icon-wrapper"><i class='bx bxs-baby-carriage'></i></div>
                    <h3>Pediatrics</h3>
                    <p class="specialty-description">Specialized medical care for infants, children, and adolescents.</p>
                    <button class="book-btn">Book Appointment</button>
                </div>

                <div class="box">
                    <div class="icon-wrapper"><i class='bx bxs-bone'></i></div>
                    <h3>Orthopedics</h3>
                    <p class="specialty-description">Advanced bone, joint, and musculoskeletal system treatments and surgery.</p>
                    <button class="book-btn">Book Appointment</button>
                </div>

                <div class="box">
                    <div class="icon-wrapper"><i class='bx bxs-face'></i></div>
                    <h3>Dermatology</h3>
                    <p class="specialty-description">Complete skin, hair, and nail care with cosmetic and medical treatments.</p>
                    <button class="book-btn">Book Appointment</button>
                </div>

                <div class="box">
                    <div class="icon-wrapper"><i class='bx bxs-user-voice'></i></div>
                    <h3>Gynecology</h3>
                    <p class="specialty-description">Comprehensive women's health services and reproductive care.</p>
                    <button class="book-btn">Book Appointment</button>
                </div>
            </div>
        </section>

        <script src="js/user.js"></script>
    </body>
</html>