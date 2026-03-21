<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once __DIR__ . '/connect.php';

$session_email = $_SESSION['doctor_email'] ?? $_SESSION['email'] ?? null;

$fetch_profile = null;

if ($session_email) {

    /* ===== MYSQLI FIX ===== */
    $select_profile = $conn->prepare("SELECT doctor_id, name, email, image FROM doctors WHERE email = ? LIMIT 1");
    $select_profile->bind_param("s", $session_email);
    $select_profile->execute();

    $result = $select_profile->get_result();

    if ($result->num_rows > 0) {
        $fetch_profile = $result->fetch_assoc();
    }

    $select_profile->close();
}

/* ===== IMAGE FUNCTION (UNCHANGED) ===== */
function doctor_image_url($imageName) {
    $fsPath = __DIR__ . '/../uploaded_files/' . ($imageName ?? '');
    if (!empty($imageName) && file_exists($fsPath)) {
        return '../uploaded_files/' . rawurlencode($imageName);
    }
    return '../assets/default_doctor.png';
}
?>

<header>
    <div class="logo">
        <img src="../assets/Logo.png" width="200" alt="CareConnect Logo">
    </div>

    <div class="right">
        <div class="bx bxs-user" id="user-btn" style="cursor: pointer;"></div>
        <div class="toggle-btn"><i class="bx bx-menu"></i></div>
    </div>

    <div class="profile-detail">
        <?php if ($fetch_profile): ?>
            <img src="<?= doctor_image_url($fetch_profile['image']); ?>" class="logo-img" width="100" alt="Profile">
            <p><?= htmlspecialchars($fetch_profile['name'] ?? ''); ?></p>
            <div class="flex-btn">
                <a href="profile.php" class="btn">Profile</a>
                <a href="../components/doctor_logout.php" onclick="return confirm('Logout from this website?');" class="btn">Logout</a>
            </div>
        <?php else: ?>
            <p>Profile not found.</p>
        <?php endif; ?>
    </div>
</header>

<div class="sidebar-container">
    <div class="sidebar">
        <?php if ($fetch_profile): ?>
            <div class="profile">
                <img src="<?= doctor_image_url($fetch_profile['image']); ?>" class="logo-img" width="100" alt="Profile">
                <p><?= htmlspecialchars($fetch_profile['name'] ?? ''); ?></p>
            </div>
        <?php else: ?>
            <p>Profile not found.</p>
        <?php endif; ?>

        <h5>Menu</h5>
        <div class="navbar">
            <ul>
                <li><a href="dashboard.php"><i class="bx bxs-dashboard"></i> Dashboard</a></li>
                <li><a href="appointment.php"><i class="bx bxs-calendar-check"></i> My Appointments</a></li>
                <li><a href="patients.php"><i class="bx bxs-user"></i> My Patients</a></li>
                <li><a href="profile.php"><i class="bx bxs-user-detail"></i> My Profile</a></li>
                <li><a href="../components/doctor_logout.php" onclick="return confirm('Logout from this website?');"><i class="bx bx-log-out"></i> Logout</a></li>
            </ul>
        </div>

        <h5>Find Us</h5>
        <div class="social-links">
            <i class="bx bxl-facebook"></i>
            <i class="bx bxl-instagram-alt"></i>
            <i class="bx bxl-linkedin"></i>
            <i class="bx bxl-twitter"></i>
        </div>
    </div>
</div>
