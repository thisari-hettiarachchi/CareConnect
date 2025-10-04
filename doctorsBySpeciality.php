<?php
    include 'components/connect.php';

    $specialty_id = isset($_GET['specialty_id']) ? intval($_GET['specialty_id']) : 0;

    $specialty_name = "All Specialties";
    if ($specialty_id > 0) {
        $stmt = $conn->prepare("SELECT name FROM specialties WHERE specialty_id = ?");
        $stmt->execute([$specialty_id]);
        $specialty = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($specialty) {
            $specialty_name = $specialty['name'];
        }
    }

    if ($specialty_id > 0) {
        $stmt = $conn->prepare("
            SELECT d.doctor_id, d.name AS doctor_name, d.fee, d.availability, d.image, s.name AS specialty_name
            FROM doctors d
            LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
            WHERE d.specialty_id = ?
            ORDER BY d.name ASC
        ");
        $stmt->execute([$specialty_id]);
        $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $conn->prepare("
            SELECT d.doctor_id, d.name AS doctor_name, d.fee, d.availability, d.image, s.name AS specialty_name
            FROM doctors d
            LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
            ORDER BY d.name ASC
        ");
        $stmt->execute();
        $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">

        <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>

        <?php include('components/user_header.php'); ?>

        <div class="banner">
            <div class="detail">
                <h1>Doctors</h1>
                <p>At CareConnect, we are dedicated to connecting you with quality healthcare services.<br>
                Our platform makes it easy to find trusted doctors, manage appointments,<br>
                and take control of your health, ensuring you receive care without compromise.<br>
                Your wellness is our priority every step of the way.</p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Doctors</span>
            </div>
        </div>

        <section class="doctors-section">
            <h1 class="heading">Doctors for <?= htmlspecialchars($specialty_name) ?></h1>

            <div class="doctors-grid">
                <?php if(!empty($doctors)) {
                    foreach($doctors as $doctor) { ?>
                        <div class="doctor-card">
                            <img src="uploaded_files/<?= htmlspecialchars($doctor['image']) ?>" alt="<?= htmlspecialchars($doctor['doctor_name']) ?>">
                            <h3><?= htmlspecialchars($doctor['doctor_name']) ?></h3>
                            <p><strong>Specialty:</strong> <?= htmlspecialchars($doctor['specialty_name']) ?></p>
                            <p><strong>Fee:</strong> $<?= htmlspecialchars($doctor['fee']) ?></p>
                            <p><strong>Availability:</strong> <?= htmlspecialchars($doctor['availability']) ?></p>
                            <a href="book_appointment.php?doctor_id=<?= $doctor['doctor_id'] ?>" class="book-btn">Book Now</a>
                        </div>
                <?php } } else { ?>
                    <p class="empty">No doctors found for this specialty.</p>
                <?php } ?>
            </div>
        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>

        <?php include('components/marquee.php'); ?>

        <?php include('components/footer.php'); ?>

        <script src="js/user.js"></script>
    </body>
</html>
