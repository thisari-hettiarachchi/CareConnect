<?php
    include '../components/connect.php';
    if (session_status() === PHP_SESSION_NONE) session_start();

    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit;
    }

    $email = $_SESSION['email'];

    $stmt = $conn->prepare("
        SELECT d.*, s.name AS specialty_name 
        FROM doctors d
        LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE d.email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        echo "<p>Doctor profile not found.</p>";
        exit;
    }

    $doctor_image = (!empty($doctor['image']) && file_exists('../uploaded_files/' . $doctor['image']))
        ? '../uploaded_files/' . htmlspecialchars($doctor['image'])
        : '../assets/default_doctor.png';

    $doctor_phone = !empty($doctor['phone']) ? htmlspecialchars($doctor['phone']) : 'Not set';
    $doctor_specialty = !empty($doctor['specialty_name']) ? htmlspecialchars($doctor['specialty_name']) : 'Not set';
    $doctor_availability = !empty($doctor['availability']) ? htmlspecialchars($doctor['availability']) : 'Not set';
    $doctor_fee = isset($doctor['fee']) && $doctor['fee'] != '' ? 'Rs. ' . number_format($doctor['fee']) : 'Not set';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Doctor Dashboard</title>

        <link rel="stylesheet" href="../css/doctor.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>

        <?php include '../components/doctor_header.php'; ?>

        <section class="doctor-profile">
            <h1 class="heading">My Profile</h1>
            
            <div class="profile-card">
                <img src="<?= $doctor_image ?>" alt="Doctor Image" class="profile-img">
                <h2><?= htmlspecialchars($doctor['name']); ?></h2>

                <div class="profile-info-row">
                    <p><i class='bx bxs-envelope'></i> <?= htmlspecialchars($doctor['email']); ?></p>
                    <p><i class='bx bxs-phone'></i> <?= $doctor_phone; ?></p>
                </div>

                <div class="profile-info-row">
                    <p><i class='bx bx-medical-kit'></i> <?= $doctor_specialty; ?></p>
                    <p><i class='bx bxs-calendar-check'></i> <?= $doctor_availability; ?></p>
                </div>

                <div class="profile-info-row">
                    <p><i class='bx bx-wallet'></i> <?= $doctor_fee; ?></p>
                    <p><i class='bx bxs-user-check'></i> Joined: <?= date("F j, Y", strtotime($doctor['created_at'])); ?></p>
                </div>

                <div class="profile-info-row">
                    <p><i class='bx bxs-comment-detail'></i> About: <?= !empty($doctor['about']) ? htmlspecialchars($doctor['about']) : 'Not set'; ?></p>
                </div>


                <div class="btn-group">
                    <a href="edit_doctor.php" class="btn"><i class='bx bxs-edit'></i> Edit Profile</a>
                </div>
            </div>
        </section>

        <script src="../js/admin.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        
        <?php include('../components/alert.php'); ?>

    </body>
</html>
