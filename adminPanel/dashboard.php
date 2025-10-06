<?php
    include '../components/connect.php';

    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_lifetime', 86400); 
        ini_set('session.gc_maxlifetime', 86400);  
        session_set_cookie_params(86400);
        session_start(); 
    }

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if (!isset($_SESSION['email'])) {
        header("Location: login.php");
        exit();
    }

    $email = $_SESSION['email'];

    $stmt = $conn->prepare("SELECT admin_id, username FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        $admin_id = $admin['admin_id'];
        $admin_name = $admin['username'];
    } else {
        $admin_id = null;
        $admin_name = null;
    }
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect - Admin Dashboard</title>

        <link rel="stylesheet" type="text/css" href="../css/admin.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>
        <div class="main-container">
            <?php include '../components/admin_header.php'; ?>

            <section class="dashboard">
                <h1 class="heading">Admin Dashboard</h1>

                <div class="box_container">
                    <div class="box" onclick="window.location.href='patient_account.php'">
                        <?php $number_of_patients = $conn->query("SELECT COUNT(*) FROM `patients`")->fetchColumn(); ?>
                        <h3><?= $number_of_patients; ?></h3>
                        <p>Total Patients</p>
                    </div>

                    <div class="box" onclick="window.location.href='doctor_list.php'">
                        <?php $number_of_doctors = $conn->query("SELECT COUNT(*) FROM `doctors`")->fetchColumn(); ?>
                        <h3><?= $number_of_doctors; ?></h3>
                        <p>Total Doctors</p>
                    </div>
                </div>

                <div class="box_container">
                    <div class="box" onclick="window.location.href='appointments.php'">
                        <?php $number_of_appointments = $conn->query("SELECT COUNT(*) FROM `appointments`")->fetchColumn(); ?>
                        <h3><?= $number_of_appointments; ?></h3>
                        <p>Total Appointments</p>
                    </div>
                    <div class="box" onclick="window.location.href='appointments.php?status=canceled'">
                        <?php $number_of_canceled_appointments = $conn->query("SELECT COUNT(*) FROM `appointments` WHERE status = 'canceled'")->fetchColumn(); ?>
                        <h3><?= $number_of_canceled_appointments; ?></h3>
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
