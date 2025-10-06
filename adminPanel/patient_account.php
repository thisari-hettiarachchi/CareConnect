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

    $stmt = $conn->prepare("SELECT * FROM patients ORDER BY created_at DESC");
    $stmt->execute();
    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Admin Dashboard</title>

        <link rel="stylesheet" href="../css/admin.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>
        <?php include '../components/admin_header.php'; ?>

        <section class="admin-dashboard">
            <h1 class="heading">All Patients</h1>

            <div class="patients-accounts">

                <?php if (!$patients): ?>
                    <p style="text-align:center;">No patients found.</p>
                <?php else: ?>
                    <div class="appointments-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Joined On</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($patients as $index => $patient): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($patient['name']); ?></td>
                                    <td><?= htmlspecialchars($patient['email']); ?></td>
                                    <td><?= date("F j, Y", strtotime($patient['created_at'])); ?></td>
                                    <td>
                                        <a href="../components/delete.php?type=patient&id=<?= $patient['patient_id']; ?>" 
                                            class="btn btn-cancel" 
                                            onclick="return confirm('Are you sure you want to delete this patient?');">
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
