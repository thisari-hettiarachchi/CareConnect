<?php
    include '../components/connect.php';
    session_start();

    if (isset($_GET['type']) && isset($_GET['id'])) {
        $type = $_GET['type'];
        $id = $_GET['id'];

        switch ($type) {
            case 'patient':
                $delete = $conn->prepare("DELETE FROM patients WHERE patient_id = ?");
                $delete->execute([$id]);
                $_SESSION['success_msg'][] = "Patient deleted successfully";
                header("Location: ../adminPanel/patients.php");
                exit;

            case 'appointment':
                $delete = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ?");
                $delete->execute([$id]);
                $_SESSION['success_msg'][] = "Appointment deleted successfully";
                header("Location: ../adminPanel/appointments.php");
                exit;

            case 'doctor':
                $delete = $conn->prepare("DELETE FROM doctors WHERE doctor_id = ?");
                $delete->execute([$id]);
                $_SESSION['success_msg'][] = "Doctor deleted successfully";
                header("Location: ../adminPanel/doctors.php");
                exit;

            default:
                header("Location: ../adminPanel/dashboard.php");
                exit;
        }
    } else {
        header("Location: ../adminPanel/dashboard.php");
        exit;
    }
?>
