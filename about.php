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

        <title>CareConnect - About Page</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">
        
        <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>About Us</h1>
                <p>At CareConnect, we are dedicated to connecting you with quality healthcare services.<br>
                Our platform makes it easy to find trusted doctors, manage appointments,<br>
                and take control of your health, ensuring you receive care without compromise.<br>
                Your wellness is our priority every step of the way.</p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>About Us</span>
            </div>
        </div>

        <section class="story">
            <div class="heading">
                <h1>Our Story</h1>
            </div>

            <div class="story-content">
                <img src="assets/story.png" alt="Story Image" class="story-image">
                
                <div class="story-container">
                    <div class="box">
                        <p>CareConnect is your trusted platform for connecting with quality healthcare services across Sri Lanka.<br>
                        From experienced doctors to specialized clinics, we make it easy for you to find the right care for you and your loved ones.<br>
                        Whether you need a routine checkup, specialist consultation, or health guidance, we’re here to support your wellness every step of the way.</p>

                        <p>Founded with a commitment to patient care and accessibility, CareConnect started as a small initiative to simplify healthcare connections.<br>
                        We have since partnered with trusted medical professionals and facilities to serve patients nationwide efficiently and reliably.</p>
                    </div>

                </div>
            </div>
        </section>
    
        <?php include('components/marquee.php'); ?>

        <section class="testimonial">
            <div class="heading">
                <h1>Testimonial</h1>
            </div>
            <div class="testimonial_container">
                <div class="slide-row" id="slide">
                    <div class="slide-col">
                        <div class="user-text">
                            <p>If you are looking for comfort and style, I highly recommend StepUp shoes! You won't regret it!</p>
                            <h2>Olivia</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="./assets/testimonial1.jpg" alt="Testimonial">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>I've been recommending StepUp to all my friends. The fit is perfect, and they're great for both everyday wear and active lifestyles.</p>
                            <h2>Deniel</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="./assets/testimonial2.jpg" alt="Testimonial">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>If you are looking for comfort and style, I highly recommend StepUp shoes! You won't regret it!</p>
                            <h2>Sophia</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="./assets/testimonial3.jpg" alt="Testimonial">
                        </div>
                    </div>
                    <div class="slide-col">
                        <div class="user-text">
                            <p>I've been recommending StepUp to all my friends. The fit is perfect, and they're great for both everyday wear and active lifestyles.</p>
                            <h2>Alexa</h2>
                            <p>Author</p>
                        </div>
                        <div class="user-img">
                            <img src="./assets/testimonial4.jpg" alt="Testimonial">
                        </div>
                    </div>
                </div>
            </div>
            <div class="indicator">
                <span class="btn1 active"></span>
                <span class="btn1"></span>
                <span class="btn1"></span>
                <span class="btn1"></span>
            </div>
        </section>

        
        <script src="js/user.js"></script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>

        <?php include('components/footer.php'); ?>
    </body>

</html>