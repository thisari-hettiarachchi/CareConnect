<?php
include '../components/connect.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];

/* ================= FETCH DOCTOR ================= */
$stmt = $conn->prepare("SELECT * FROM `doctors` WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();

if (!$doctor) {
    echo "<p>Doctor profile not found.</p>";
    exit;
}

/* ================= FETCH PATIENTS ================= */
$stmt2 = $conn->prepare(
    "SELECT p.patient_id, p.name, p.email, p.phone, COUNT(a.appointment_id) AS appointments_count
     FROM patients p
     JOIN appointments a ON p.patient_id = a.patient_id
     WHERE a.doctor_id = ?
     GROUP BY p.patient_id
     ORDER BY p.name ASC"
);
$stmt2->bind_param("i", $doctor['doctor_id']);
$stmt2->execute();
$result2 = $stmt2->get_result();

$patients = [];
while ($row = $result2->fetch_assoc()) {
    $patients[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - My Patients</title>

        <link rel="stylesheet" href="../css/doctor.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>
    <body>
        <?php include '../components/doctor_header.php'; ?>

        <section class="doctor-dashboard">
            <h1 class="heading">My Patients</h1>

            <div class="patients-accounts">
                <?php if (!$patients): ?>
                    <p style="text-align:center;">No patients found yet.</p>
                <?php else: ?>
                    <div class="appointments-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Patient Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Appointments</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($patients as $index => $p): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($p['name'] ?? 'Not set') ?></td>
                                    <td><?= htmlspecialchars($p['email'] ?? 'Not set') ?></td>
                                    <td><?= htmlspecialchars($p['phone'] ?? 'Not set') ?></td>
                                    <td><?= $p['appointments_count'] ?></td>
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
