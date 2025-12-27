<?php 
    include_once __DIR__ . '/connect.php';
    
    session_start();

    $fetch_profile = null;

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; 

        $select_profile = $conn->prepare("SELECT * FROM `patients` WHERE email = ?");
        $select_profile->execute([$email]);

        if ($select_profile->rowCount() > 0) {
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
        }
    }
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email']; 
        $stmt = $conn->prepare("SELECT patient_id FROM patients WHERE email = ?");
        $stmt->execute([$email]);
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($patient) {
            $patient_id = $patient['patient_id']; 
        } else {
            $patient_id = ''; 
        }
    } else {
        $patient_id = ''; 
    }

    
    if (isset($_GET['query'])) {
        $query = trim($_GET['query']);

        $stmt = $conn->prepare("
            SELECT d.doctor_id, d.name AS doctor_name, d.fee, d.availability, d.image, s.name AS specialty_name
            FROM doctors d
            LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
            WHERE d.name LIKE ?
            ORDER BY d.name ASC
        ");
        $stmt->execute(['%' . $query . '%']);
        $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $conn->prepare("
            SELECT d.doctor_id, d.name AS doctor_name, d.fee, d.availability, d.image, s.name AS specialty_name
            FROM doctors d
            LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
            ORDER BY d.name ASC
        ");
        $stmt->execute();
        $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
?>

<header>
    <section class="header">
        <a href="home.php" class="logo">
            <img src="assets/Logo.png" width="130px">
        </a>

        <?php $page = basename($_SERVER['PHP_SELF']); ?>
        <nav class="navbar">
            <a href="home.php" class="<?= $page == 'home.php' ? 'active' : '' ?>">Home</a>
            <a href="about.php" class="<?= $page == 'about.php' ? 'active' : '' ?>">About</a>
            <a href="doctor.php" class="<?= $page == 'doctor.php' ? 'active' : '' ?>">Doctors</a>
            <a href="contact.php" class="<?= $page == 'contact.php' ? 'active' : '' ?>">Contact</a>
        </nav>

        <form action="./search_result.php" method="get" class="search-form">
            <input type="text" name="query" placeholder="Search..." required>
            <button type="submit"><i class="bx bx-search"></i></button>
        </form>

        <div class="icons">
            <div class="bx bxs-user" id="user-btn" style="cursor: pointer;"></div>
        </div>

        <div class="profile-detail" id="profile-detail">
            <?php 
            if (isset($_SESSION['email']) && $fetch_profile) { 
            ?>
                <img src="<?= !empty($fetch_profile['image']) && file_exists('../uploaded_files/' . $fetch_profile['image']) ? '../uploaded_files/' . $fetch_profile['image'] : 'assets/default.png'; ?>" class="logo-img" width="100">

                <p><?= htmlspecialchars($fetch_profile['name']); ?></p>
                <div class="flex-btn">
                    <a href="profile.php?email=<?= urlencode($_SESSION['email']); ?>" class="btn">View Profile</a>
                    <a href="components/user_logout.php" onclick="return confirm('Logout from this website');" class="btn">Logout</a>
                </div>
            <?php } else { ?>
                <h3 style="margin-bottom: 1rem;">Please Login or Register</h3>
                <div class="flex-btn">
                    <a href="login.php" class="btn">Login</a>
                    <a href="register.php" class="btn">Register</a>
                </div>
            <?php } ?>
        </div>


    </section>
</header>