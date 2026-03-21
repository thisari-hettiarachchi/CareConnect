<?php 
include_once '../components/connect.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$fetch_profile = null;

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    // MySQLi prepared statement
    $select_profile = $conn->prepare("SELECT * FROM `admins` WHERE email = ?");
    $select_profile->bind_param("s", $email);
    $select_profile->execute();

    $result = $select_profile->get_result(); // get result set
    if ($result && $result->num_rows > 0) {
        $fetch_profile = $result->fetch_assoc();
    }
}
?>

<header>
    <div class="logo">
        <img src="../assets/Logo.png" width="200">
    </div>
    <div class="right">
        <div class="bx bxs-user" id="user-btn" style="cursor: pointer;"></div>
        <div class="toggle-btn"><i class="bx bx-menu"></i></div>
    </div>

    <div class="profile-detail">
        <?php if ($fetch_profile): ?>
            <img src="<?= !empty($fetch_profile['image']) && file_exists('../uploaded_files/' . $fetch_profile['image']) ? '../uploaded_files/' . $fetch_profile['image'] : '../assets/default.png'; ?>" class="logo-img" width="100">
            <p><?= $fetch_profile['username']; ?></p>
            <div class="flex-btn">
                <a href="profile.php" class="btn">Profile</a>
                <a href="../components/admin_logout.php" onclick="return confirm('Logout from this website?');" class="btn">Logout</a>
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
                <img src="<?= !empty($fetch_profile['image']) && file_exists('../uploaded_files/' . $fetch_profile['image']) ? '../uploaded_files/' . $fetch_profile['image'] : '../assets/default.png'; ?>" class="logo-img" width="100">
                <p><?= $fetch_profile['username']; ?></p>
            </div>
        <?php else: ?>
            <p>Profile not found.</p>
        <?php endif; ?>
        <h5>Menu</h5>
        <div class="navbar">
            <ul>
                <li><a href="dashboard.php"><i class="bx bxs-dashboard"></i> Dashboard</a></li>
                <li><a href="appointments.php"><i class="bx bxs-calendar-check"></i> Appointments</a></li>
                <li><a href="patient_account.php"><i class="bx bxs-user"></i> Patient Accounts</a></li>
                <li><a href="doctor_list.php"><i class="bx bxs-user-voice"></i> Doctor List</a></li>
                <li><a href="../components/admin_logout.php" onclick="return confirm('Logout from this website?');"><i class="bx bx-log-out"></i>Logout</a></li>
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