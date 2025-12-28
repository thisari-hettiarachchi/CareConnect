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
?>

<section class="doctors-section">
    <h1 class="heading">Top Doctors</h1>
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