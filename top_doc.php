<?php
    include 'components/connect.php';

    $currentDay = date('l'); 

    $stmt = $conn->prepare("
        SELECT d.doctor_id, d.name AS doctor_name, d.availability, d.image, s.name AS specialty_name
        FROM doctors d
        LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE FIND_IN_SET(?, d.availability)
        ORDER BY d.created_at DESC
        LIMIT 6
    ");

    $stmt->bind_param("s", $currentDay);

    $stmt->execute();
    $result = $stmt->get_result();

    $doctors = [];
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
?>


<section class="doctors-section">
    <h1 class="heading">Top Doctors</h1>
    <div class="doctors-grid">
        <?php if (!empty($doctors)) : ?>
            <?php foreach ($doctors as $doctor) : 
                $imagePath = !empty($doctor['image']) && file_exists('uploaded_files/' . $doctor['image']) 
                    ? 'uploaded_files/' . $doctor['image'] 
                    : 'assets/default_doc.jpg';
            ?>
            <a href="doc_details.php?doctor_id=<?= urlencode($doctor['doctor_id']) ?>" class="doctor-card-link">
                <div class="doctor-card">
                    <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($doctor['doctor_name']) ?>">
                    <p class="availability available">Available Today</p>
                    <div class="doctor-info">
                        <h3>Dr. <?= htmlspecialchars($doctor['doctor_name']) ?></h3>
                        <p><?= htmlspecialchars($doctor['specialty_name']) ?></p>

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