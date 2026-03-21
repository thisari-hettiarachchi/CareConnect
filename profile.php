<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'components/connect.php'; // Your $conn is MySQLi

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];

// Fetch patient info using MySQLi
$stmt = $conn->prepare("SELECT * FROM patients WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$patient = $result->fetch_assoc();

if (!$patient) {
    die("Patient not found for email: " . htmlspecialchars($email));
}

// Set patient info
$patient_image = (!empty($patient['image']) && file_exists('uploaded_files/' . $patient['image']))
    ? 'uploaded_files/' . htmlspecialchars($patient['image'])
    : 'assets/default.png';
$patient_name = $patient['name'] ?? 'Unknown User';
$patient_email = $patient['email'] ?? $email;
$patient_phone = $patient['phone'] ?? 'Not set';
$patient_created = $patient['created_at'] ?? date('Y-m-d H:i:s');

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {

    $feedback = trim($_POST['feedback']);
    $title = !empty($_POST['title']) ? trim($_POST['title']) : "Author";

    if (!is_dir('uploaded_files')) {
        mkdir('uploaded_files', 0755, true);
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img_name = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploaded_files/" . $img_name);
    } else {
        $img_name = "default.png";
    }

    $stmt = $conn->prepare("INSERT INTO testimonials (patient_id, name, title, feedback, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $patient['patient_id'], $patient_name, $title, $feedback, $img_name);
    if ($stmt->execute()) {
        $_SESSION['success_msg'][] = "Feedback submitted successfully!";
        header("Location: profile.php");
        exit;
    } else {
        $_SESSION['error_msg'][] = "Failed to submit feedback. Please try again.";
    }
}

include('components/user_header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CareConnect - Patient Profile</title>
<link rel="stylesheet" href="css/user.css">
<link rel="shortcut icon" href="../assets/Fav.png" type="image/png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<section class="patient-profile">
    <h1 class="heading">My Profile</h1>
    
    <div class="profile-card">
        <img src="<?= $patient_image ?>" alt="Patient Image" class="profile-img">
        <h2><?= htmlspecialchars($patient_name); ?></h2>

        <div class="profile-info-row">
            <p><i class='bx bxs-envelope'></i> <?= htmlspecialchars($patient_email); ?></p>
        </div>

        <div class="profile-info-row">
            <p><i class='bx bxs-phone'></i> <?= htmlspecialchars($patient_phone); ?></p>
        </div>

        <div class="profile-info-row">
            <p><i class='bx bxs-user-check'></i> Joined: <?= date("F j, Y", strtotime($patient_created)); ?></p>
        </div>

        <div class="btn-group">
            <a href="edit_patient.php" class="btn"><i class='bx bxs-edit'></i> Edit Profile</a>
            <a href="my_appointments.php" class="btn"><i class='bx bxs-calendar'></i> My Appointments</a>
            <button id="openForm" class="btn"><i class='bx bxs-comment-detail'></i> Add Feedback</button>
        </div>

        <div class="popup-form" id="popupForm">
            <div class="form-content">
                <span class="close-btn" id="closeForm">&times;</span>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="text" name="title" placeholder="Title (optional)">
                    <input type="text" name="name" placeholder="Name">
                    <textarea name="feedback" placeholder="Your Feedback" rows="4" required></textarea>
                    <input type="file" name="image" accept="image/*">
                    <button type="submit" name="submit_feedback">Submit Feedback</button>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<?php include('components/alert.php'); ?>
<script src="js/user.js"></script>

</body>
</html>