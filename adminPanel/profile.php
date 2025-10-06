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

    $email = $_SESSION['email'];

    $stmt = $conn->prepare("
        SELECT * 
        FROM admins 
        WHERE email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
        echo "<p>Admin profile not found.</p>";
        exit;
    }

    $admin_image = (!empty($admin['image']) && file_exists('../uploaded_files/' . $admin['image']))
        ? '../uploaded_files/' . htmlspecialchars($admin['image'])
        : '../assets/default.png';


?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Admin Profile</title>

        <link rel="stylesheet" href="../css/admin.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>
    <body>

        <?php include '../components/admin_header.php'; ?>

        <section class="admin-profile">
            <h1 class="heading">My Profile</h1>
            
            <div class="profile-card">
                <img src="<?= $admin_image ?>" alt="Admin Image" class="profile-img">
                <h2><?= htmlspecialchars($admin['username']); ?></h2>
                <p class="role-badge"><i class='bx bxs-shield'></i> Administrator</p>

                <div class="profile-info-row">
                    <p><i class='bx bxs-envelope'></i> <?= htmlspecialchars($admin['email']); ?></p>
                </div>

                <div class="profile-info-row">
                    <p><i class='bx bxs-user-check'></i> Joined: <?= date("F j, Y", strtotime($admin['created_at'])); ?></p>
                </div>

                <div class="btn-group">
                    <a href="edit_admin.php" class="btn"><i class='bx bxs-edit'></i> Edit Profile</a>
                </div>
            </div>
        </section>

        <script src="../js/admin.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        
        <?php include('../components/alert.php'); ?>

    </body>
</html>
