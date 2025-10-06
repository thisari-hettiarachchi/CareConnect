<?php
    include '../components/connect.php';
    
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_lifetime', 86400); 
        ini_set('session.gc_maxlifetime', 86400);  
        session_set_cookie_params(86400);
        session_start(); 
    }

    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT a.*, 
                d.name AS doctor_name, d.specialty_id AS doctor_specialty,
                p.name AS patient_name, p.email AS patient_email
        FROM appointments a
        LEFT JOIN doctors d ON a.doctor_id = d.doctor_id
        LEFT JOIN patients p ON a.patient_id = p.patient_id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC"
    );

    $stmt->execute();
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <?php include '../components/admin_header.php'; ?>

        <section class="appoinments-containers">
            <h1 class="heading">All Appointments</h1>

            <div class="patient-appointments">
                <?php if (!$appointments): ?>
                    <p style="text-align:center;">No appointments scheduled yet.</p>
                <?php else: ?>
                    <div class="appointments-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Doctor</th>
                                    <th>Specialty</th>
                                    <th>Patient</th>
                                    <th>Email</th>
                                    <th>Date & Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($appointments as $index => $app): ?>
                                <?php
                                    $status = !empty($app['status']) ? htmlspecialchars($app['status']) : 'Pending';
                                    $doctor_name = htmlspecialchars($app['doctor_name'] ?? 'Not set');
                                    $doctor_specialty = htmlspecialchars($app['doctor_specialty'] ?? 'Not set');
                                    $patient_name = htmlspecialchars($app['patient_name'] ?? 'Not set');
                                    $patient_email = htmlspecialchars($app['patient_email'] ?? 'Not set');
                                    $app_datetime = (!empty($app['appointment_date']) && !empty($app['appointment_time']))
                                                    ? date("F j, Y, g:i A", strtotime($app['appointment_date'] . ' ' . $app['appointment_time']))
                                                    : 'Not set';
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $doctor_name ?></td>
                                    <td><?= $doctor_specialty ?></td>
                                    <td><?= $patient_name ?></td>
                                    <td><?= $patient_email ?></td>
                                    <td><?= $app_datetime ?></td>
                                    <td>
                                        <a href="../components/delete.php?type=appointment&id=<?= $appointment['appointment_id']; ?>" 
                                            class="btn btn-cancel" 
                                            onclick="return confirm('Are you sure you want to delete this appointment?');">
                                            <i class='bx bxs-trash'></i> Delete
                                        </a>
                                    </td>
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
