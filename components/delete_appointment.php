<?php
    include '../components/connect.php';
    session_start();

    if (isset($_GET['type']) && isset($_GET['id'])) {
        $type = $_GET['type'];
        $id = $_GET['id'];

        if ($type === 'patient') {
            $delete = $conn->prepare("DELETE FROM patients WHERE patient_id = ?");
            $delete->execute([$id]);
            $_SESSION['success_msg'][] = "Patient deleted successfully";
            header("Location: ../adminPanel/patients.php");
            exit;
        } elseif ($type === 'appointment') {
            $delete = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ?");
            $delete->execute([$id]);
            $_SESSION['success_msg'][] = "Appointment deleted successfully";
            header("Location: ../adminPanel/appointments.php");
            exit;
        } else {
            header("Location: ../adminPanel/dashboard.php");
            exit;
        }
    } else {
        header("Location: ../adminPanel/dashboard.php");
        exit;
    }
?>
