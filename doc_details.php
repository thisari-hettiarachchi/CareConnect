<?php
include 'components/connect.php';

if (!isset($_GET['doctor_id'])) {
    header('Location: doctors.php');
    exit;
}

$doctor_id = intval($_GET['doctor_id']);

// Fetch doctor details
$stmt = $conn->prepare("
    SELECT d.doctor_id, d.name, d.email, d.fee, d.availability, d.image, d.about, 
           s.name AS specialty_name
    FROM doctors d
    LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
    WHERE d.doctor_id = ?
    LIMIT 1
");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$doctor = $result->fetch_assoc();

if (!$doctor) {
    echo "<p class='empty'>Doctor not found.</p>";
    exit;
}

// Doctor image
$imagePath = (!empty($doctor['image']) && file_exists('uploaded_files/' . $doctor['image']))
    ? 'uploaded_files/' . htmlspecialchars($doctor['image'])
    : 'assets/default_doc.jpg';

// Available days
$daysList = [];
if (!empty($doctor['availability'])) {
    $daysList = array_map('trim', explode(',', $doctor['availability']));
}

// Fetch ratings
$ratingStmt = $conn->prepare("
    SELECT 
        IFNULL(AVG(rating), 0) AS avg_rating, 
        COUNT(*) AS total_ratings 
    FROM ratings 
    WHERE doctor_id = ?
");
$ratingStmt->bind_param("i", $doctor_id);
$ratingStmt->execute();
$ratingResult = $ratingStmt->get_result();
$ratingData = $ratingResult->fetch_assoc();

$avgRating = round($ratingData['avg_rating'], 1); // e.g., 4.2
$totalRatings = $ratingData['total_ratings'];     // e.g., 5
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dr. <?= htmlspecialchars($doctor['name']); ?> - Details</title>

    <link rel="stylesheet" type="text/css" href="css/user.css">
    <link rel="shortcut icon" href="assets/Fav.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <?php include('components/user_header.php'); ?>

    <div class="banner">
        <div class="detail">
            <h1>Doctor Details</h1>
            <p>Get to know your doctor before booking an appointment.</p>
            <span><a href="doctors.php">Doctors</a> <i class="bx bx-right-arrow-alt"></i> Doctor Details</span>
        </div>
    </div>

    <section class="doctor-details">
        <div class="doctor-image">
            <img src="<?= $imagePath ?>" alt="Dr. <?= htmlspecialchars($doctor['name']); ?>">
        </div>

        <div class="doctor-info">
            <div class="doctor-name-specialty">
                <h2>Dr. <?= htmlspecialchars($doctor['name']); ?></h2>
                <p class="specialty"><i class='bx bxs-certification'></i> <?= htmlspecialchars($doctor['specialty_name']); ?></p>
            </div>

            <!-- Ratings -->
            <div class="doctor_rating">
                <?php if ($totalRatings > 0): ?>
                    <span class="stars">
                        <?php 
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= floor($avgRating)) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif ($i - $avgRating < 1) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                        ?>
                    </span>
                    <span class="avg">(<?= $avgRating ?>)</span>
                <?php else: ?>
                    <span>No ratings yet</span>
                <?php endif; ?>
            </div>

            <div class="available-days">
                <strong>Available Days:</strong><br>
                <?php if (!empty($daysList)): ?>
                    <?php foreach ($daysList as $day): ?>
                        <span><?= htmlspecialchars($day); ?></span>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Not specified</p>
                <?php endif; ?>
            </div>

            <div class="doctor-email-fee">
                <p><strong>Email:</strong> <?= htmlspecialchars($doctor['email']); ?></p>
                <p><strong>Consultation Fee:</strong> Rs. <?= htmlspecialchars($doctor['fee']); ?></p>
            </div>            

            <?php if (!empty($doctor['about'])): ?>
                <p class="bio"><strong>About:</strong> <?= nl2br(htmlspecialchars($doctor['about'])); ?></p>
            <?php else: ?>
                <p class="bio"><strong>About:</strong> This doctor’s information will be updated soon.</p>
            <?php endif; ?>

            <div class="btn-group">
                <a href="appointment.php?doctor_id=<?= $doctor['doctor_id'] ?>" class="btn">
                    <i class='bx bxs-calendar'></i> Book Appointment
                </a>
                <a href="doctor.php" class="btn secondary">
                    <i class='bx bx-arrow-back'></i> Back
                </a>
            </div>
        </div>
    </section>

    <?php include('components/footer.php'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <?php include('components/alert.php'); ?>
    <script src="js/user.js"></script>
</body>
</html>