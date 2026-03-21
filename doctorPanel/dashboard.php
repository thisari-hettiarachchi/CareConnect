<?php
include '../components/connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
ini_set('display_errors', '1');

$session_email = $_SESSION['doctor_email'] ?? $_SESSION['email'] ?? null;

if (!$session_email) {
    header("Location: login.php");
    exit();
}

/* ===== FETCH DOCTOR ===== */
$stmt = $conn->prepare("
    SELECT d.doctor_id, d.name, d.image, d.created_at, s.name AS specialty_name
    FROM doctors d
    LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
    WHERE d.email = ?
    LIMIT 1
");

$stmt->bind_param("s", $session_email);
$stmt->execute();

$stmt->bind_result($doctor_id, $doctor_name, $doctor_image_db, $doctor_created, $doctor_specialty);
$stmt->fetch();
$stmt->close();

if (!$doctor_id) {
    header("Location: login.php");
    exit();
}

/* ===== IMAGE PATH ===== */
$fsImagePath = __DIR__ . '/../uploaded_files/' . ($doctor_image_db ?? '');

$doctor_image = (!empty($doctor_image_db) && file_exists($fsImagePath))
    ? '../uploaded_files/' . rawurlencode($doctor_image_db)
    : '../assets/default_doctor.png';

/* ===== APPOINTMENT COUNTS ===== */
$total = $upcoming = $completed = $canceled = 0;

if (!empty($doctor_id)) {

    $q = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ?");
    $q->bind_param("s", $doctor_id);
    $q->execute();
    $q->bind_result($total);
    $q->fetch();
    $q->close();

    $q = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'upcoming'");
    $q->bind_param("s", $doctor_id);
    $q->execute();
    $q->bind_result($upcoming);
    $q->fetch();
    $q->close();

    $q = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'completed'");
    $q->bind_param("s", $doctor_id);
    $q->execute();
    $q->bind_result($completed);
    $q->fetch();
    $q->close();

    $q = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND status = 'canceled'");
    $q->bind_param("s", $doctor_id);
    $q->execute();
    $q->bind_result($canceled);
    $q->fetch();
    $q->close();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect - Doctor Dashboard</title>

        <link rel="stylesheet" type="text/css" href="../css/doctor.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>
        <div class="main-container">
            <?php include '../components/doctor_header.php'; ?>

            <section class="dashboard">
                <h1 class="heading">Welcome Dr. <?= htmlspecialchars($doctor_name ?? ''); ?></h1>

                <div class="profile-box" style="text-align:center; margin-bottom:1.5rem;">
                    <img src="<?= $doctor_image; ?>" alt="Doctor Profile" width="120" style="border-radius:50%; margin-bottom:1rem;">
                    <h2><?= htmlspecialchars($doctor_name ?? ''); ?></h2>
                    <p><?= htmlspecialchars($doctor_specialty ?? 'General Physician'); ?></p>
                </div>


                <div class="box_container">
                    <div class="box" onclick="window.location.href='appointment.php'">
                        <h3><?= $total; ?></h3>
                        <p>Total Appointments</p>
                    </div>

                    <div class="box" onclick="window.location.href='appointment.php?status=upcoming'">
                        <h3><?= $upcoming; ?></h3>
                        <p>Upcoming Appointments</p>
                    </div>
                </div>

                <div class="box_container">
                    <div class="box" onclick="window.location.href='appointment.php?status=completed'">
                        <h3><?= $completed; ?></h3>
                        <p>Completed Appointments</p>
                    </div>

                    <div class="box" onclick="window.location.href='appointment.php?status=canceled'">
                        <h3><?= $canceled; ?></h3>
                        <p>Canceled Appointments</p>
                    </div>
                </div>
            </section>
        </div>
        
        <script src="../js/admin.js"></script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('../components/alert.php'); ?>

    </body>
</html>
