<?php
include 'components/connect.php';

$currentDay = date('l'); 

$stmt = $conn->prepare("
    SELECT d.doctor_id, d.name AS doctor_name, d.availability, d.image, s.name AS specialty_name
    FROM doctors d
    LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
    WHERE FIND_IN_SET(:day, d.availability)
    ORDER BY d.created_at DESC
    LIMIT 6
");
$stmt->execute([':day' => $currentDay]);
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

$currentPage = basename($_SERVER['PHP_SELF'], ".php");
$prevPageUrl = $_SERVER['HTTP_REFERER'] ?? '';
$prevPageName = '';

if ($prevPageUrl) {
    $prevFile = basename(parse_url($prevPageUrl, PHP_URL_PATH), ".php");
    $prevPageName = ucfirst(str_replace('_', ' ', $prevFile));
}

$currentPageName = ucfirst(str_replace('_', ' ', $currentPage));
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CareConnect - Doctors Page</title>
    <link rel="stylesheet" type="text/css" href="css/user.css">
    <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<?php include('components/user_header.php'); ?>

<div class="banner">
    <div class="detail">
        <h1>Doctors</h1>
        <p>At CareConnect, we connect you with trusted doctors and quality healthcare services.  
        Easily manage appointments and take charge of your health.</p>
        <span>
            <?php if($prevPageName): ?>
                <a href="<?php echo $prevPageUrl; ?>"><?php echo $prevPageName; ?> <i class="bx bx-right-arrow-alt"></i></a>
            <?php endif; ?>
            <?php echo $currentPageName; ?>
        </span>
    </div>
</div>

<section class="doctors-section">
    <h1 class="heading">Our Doctors</h1>
    <div class="doctors-grid">
        <?php if (!empty($doctors)) : ?>
            <?php foreach ($doctors as $doctor) : 
                $imagePath = !empty($doctor['image']) && file_exists('uploaded_files/' . $doctor['image']) 
                    ? 'uploaded_files/' . $doctor['image'] 
                    : 'assets/default_doc.jpg';

                // Fetch ratings for each doctor
                $ratingStmt = $conn->prepare("
                    SELECT IFNULL(AVG(rating), 0) AS avg_rating, COUNT(*) AS total_ratings
                    FROM ratings
                    WHERE doctor_id = ?
                ");
                $ratingStmt->execute([$doctor['doctor_id']]);
                $ratingData = $ratingStmt->fetch(PDO::FETCH_ASSOC);
                $avgRating = round($ratingData['avg_rating'], 1);
                $totalRatings = $ratingData['total_ratings'];
            ?>
            <a href="doc_details.php?doctor_id=<?= urlencode($doctor['doctor_id']) ?>" class="doctor-card-link">
                <div class="doctor-card">
                    <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($doctor['doctor_name']) ?>">
                    <p class="availability available">Available Today</p>
                    <div class="doctor-info">
                        <h3>Dr. <?= htmlspecialchars($doctor['doctor_name']) ?></h3>
                        <p><?= htmlspecialchars($doctor['specialty_name']) ?></p>

                        <!-- Ratings -->
                        <div class="doctor-rating">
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
                                <span>(<?= $avgRating ?> / 5)</span>
                            <?php else: ?>
                                <span>No ratings yet</span>
                            <?php endif; ?>
                        </div>

                        <a href="appointment.php?doctor_id=<?= $doctor['doctor_id'] ?>" class="book-btn">Book Now</a>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="empty">No doctors available today</p>
        <?php endif; ?>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<?php include('components/alert.php'); ?>
<?php include('components/marquee.php'); ?>
<?php include('components/footer.php'); ?>
<script src="js/user.js"></script>

</body>
</html>
