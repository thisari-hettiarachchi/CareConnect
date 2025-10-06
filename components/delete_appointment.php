<?php
include '../components/connect.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $delete = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ?");
    $delete->execute([$id]);

    $_SESSION['success_msg'][] = "Appointment deleted successfully";

    header("Location: ../adminPanel/appointments.php?deleted=1");
    exit;
} else {
    header("Location: ../adminPanel/appointments.php");
    exit;
}
?>
