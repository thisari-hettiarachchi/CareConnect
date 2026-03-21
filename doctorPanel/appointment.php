<?php
include '../components/connect.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];

/* ===== FETCH DOCTOR ===== */
$stmt = $conn->prepare("SELECT * FROM doctors WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();
$stmt->close();

if (!$doctor) {
    echo "<p>Doctor profile not found.</p>";
    exit;
}

/* ===== FETCH APPOINTMENTS ===== */
$stmt2 = $conn->prepare("
    SELECT a.*, 
           p.name AS patient_name, 
           p.email AS patient_email
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    WHERE a.doctor_id = ?
    ORDER BY a.appointment_date DESC
");

$stmt2->bind_param("s", $doctor['doctor_id']);
$stmt2->execute();
$result2 = $stmt2->get_result();

$appointments = [];
while ($row = $result2->fetch_assoc()) {
    $appointments[] = $row;
}

$stmt2->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Appointments</title>

        <link rel="stylesheet" href="../css/doctor.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>
        <?php include '../components/doctor_header.php'; ?>

        <section class="appoinments-containers">
            <h1 class="heading">My Appointments</h1>

            <div class="patient-appointments">
                <?php if (!$appointments): ?>
                    <p style="text-align:center;">No appointments scheduled yet.</p>
                <?php else: ?>
                    <div class="appointments-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($appointments as $index => $app): ?>
                                <?php
                                    $status = !empty($app['status']) ? htmlspecialchars($app['status']) : 'Pending';
                                    $patient_name = htmlspecialchars($app['patient_name'] ?? 'Not set');
                                    $patient_email = htmlspecialchars($app['patient_email'] ?? 'Not set');
                                    $patient_phone = htmlspecialchars($app['patient_phone'] ?? 'Not set');
                                    $app_datetime = !empty($app['appointment_date']) ? date("F j, Y, g:i A", strtotime($app['appointment_date'])) : 'Not set';
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $patient_name ?></td>
                                    <td><?= $patient_email ?></td>
                                    <td><?= $patient_phone ?></td>
                                    <td><?= $app_datetime ?></td>
                                    <td><?= $status ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <script src="../js/admin.js"></script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('../components/alert.php'); ?>

    </body>
</html>
