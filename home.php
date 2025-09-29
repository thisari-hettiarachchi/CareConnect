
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
                <a href="doctors.php" class="btn">Find a Doctor</a>
            </div>
        </section>
        
        <?php include('components/marquee.php'); ?>

        <?php include('speciality.php'); ?>

        <?php include('components/marquee.php'); ?>

        <section class="top-doctors">
            <h1 class="heading">Top Doctors to Book</h1> 
        
            <div class="doctors-grid">
                <?php
                include 'components/connect.php';

                $stmt = $conn->prepare("SELECT * FROM doctors WHERE status='Approved' ORDER BY created_at DESC LIMIT 6");
                $stmt->execute();
                $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($doctors):
                    foreach ($doctors as $doctor):
                        $doctor_image = (!empty($doctor['image']) && file_exists('uploaded_files/' . $doctor['image'])) 
                            ? 'uploaded_files/' . htmlspecialchars($doctor['image']) 
                            : 'assets/default_doctor.png';

                        $doctor_name = htmlspecialchars($doctor['name']);
                        $doctor_specialty = !empty($doctor['specialty']) ? htmlspecialchars($doctor['specialty']) : 'Not set';
                        $doctor_availability = !empty($doctor['availability']) ? htmlspecialchars($doctor['availability']) : 'Not set';
                ?>
                <div class="doctor-card">
                    <img src="<?= $doctor_image ?>" alt="<?= $doctor_name ?>">
                    <h3><?= $doctor_name ?></h3>
                    <p class="specialty"><i class='bx bx-medical-kit'></i> <?= $doctor_specialty ?></p>
                    <p class="availability"><i class='bx bxs-calendar-check'></i> <?= $doctor_availability ?></p>
                    <a href="user/book_appointment.php?doctor_id=<?= $doctor['doctor_id'] ?>" class="btn">Book Now</a>
                </div>
                <?php
                    endforeach;
                else:
                ?>
                <p>No doctors available at the moment.</p>
                <?php endif; ?>
            </div>
        </section>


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



        <script src="js/user.js"></script>

        <script src="js/count.js"></script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>

        <?php include('components/footer.php'); ?>
    </body>
</html>