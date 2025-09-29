<?php
    include '../components/connect.php';
    if (session_status() === PHP_SESSION_NONE) session_start();

    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM doctors ORDER BY created_at DESC");
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Doctors</title>

        <link rel="stylesheet" href="../css/admin.css">
        <link rel="stylesheet" href="../css/doctor.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>
        <?php include '../components/admin_header.php'; ?>

        <section class="doctor-profile">
            <h1>All Doctors</h1>

            <?php if (!$doctors): ?>
                <p style="text-align:center;">No doctors found.</p>
            <?php else: ?>
                <div class="appointments-table">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Specialty</th>
                                <th>Clinic</th>
                                <th>Fee</th>
                                <th>Status</th>
                                <th>Joined On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($doctors as $index => $doc): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($doc['name']); ?></td>
                                <td><?= htmlspecialchars($doc['email']); ?></td>
                                <td><?= htmlspecialchars($doc['phone'] ?? 'Not set'); ?></td>
                                <td><?= htmlspecialchars($doc['specialty'] ?? 'Not set'); ?></td>
                                <td><?= htmlspecialchars($doc['clinic_name'] ?? 'Not set'); ?></td>
                                <td><?= isset($doc['fee']) ? 'Rs. ' . number_format($doc['fee']) : 'Not set'; ?></td>
                                <td><?= htmlspecialchars($doc['status']); ?></td>
                                <td><?= date("F j, Y", strtotime($doc['created_at'])); ?></td>
                                <td>
                                    <a href="edit_doctor.php?id=<?= $doc['doctor_id']; ?>" class="btn"><i class='bx bxs-edit'></i> Edit</a>

                                    <?php if ($doc['status'] !== 'Approved'): ?>
                                        <a href="update_doctor_status.php?id=<?= $doc['doctor_id']; ?>&status=Approved" class="btn btn-approve">Approve</a>
                                    <?php endif; ?>

                                    <?php if ($doc['status'] !== 'Rejected'): ?>
                                        <a href="update_doctor_status.php?id=<?= $doc['doctor_id']; ?>&status=Rejected" class="btn btn-cancel">Reject</a>
                                    <?php endif; ?>

                                    <a href="delete_doctor.php?id=<?= $doc['doctor_id']; ?>" class="btn btn-cancel" onclick="return confirm('Are you sure you want to delete this doctor?');"><i class='bx bxs-trash'></i> Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <script src="../js/admin.js"></script>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('../components/alert.php'); ?>

    </body>
</html>
