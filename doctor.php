<?php
    include 'components/connect.php';

    $specialtyFilter = $_GET['specialty'] ?? '';
    $feeFilter       = $_GET['fee'] ?? '';
    $dayFilter       = $_GET['day'] ?? '';

    $query = "SELECT doctor_id, name, specialty, availability, fee, image FROM doctors";

    $params = [];

    if (!empty($specialtyFilter)) {
        $query .= " AND specialty = ?";
        $params[] = $specialtyFilter;
    }

    if (!empty($feeFilter)) {
        $query .= " AND fee <= ?";
        $params[] = $feeFilter;
    }

    if (!empty($dayFilter)) {
        $query .= " AND FIND_IN_SET(?, availability)";
        $params[] = $dayFilter;
    }

    $query .= " ORDER BY name ASC";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $specialtyIcons = [
        "Cardiology"   => "bxs-heart",
        "Neurology"    => "bxs-brain",
        "Pediatrics"   => "bxs-baby-carriage",
        "Orthopedics"  => "bxs-bone",
        "Dermatology"  => "bxs-face",
        "Gynecology"   => "bxs-user-voice"
    ];
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect - Contact Page</title>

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
                <p>At CareConnect, we are dedicated to connecting you with quality healthcare services.<br>
                Our platform makes it easy to find trusted doctors, manage appointments,<br>
                and take control of your health, ensuring you receive care without compromise.<br>
                Your wellness is our priority every step of the way.</p>
                <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Doctors</span>
            </div>
        </div>

        <section class="doctors-section">
            <h1 class="heading">Our Doctors</h1>
            <div class="doctors-grid">
                <?php if (!empty($doctors)) : ?>
                    <?php foreach ($doctors as $doctor) : 
                        $imagePath = !empty($doctor['image']) && file_exists(__DIR__ . '../uploaded_files/' . $doctor['image']) 
                                    ? 'uploaded_files/' . $doctor['image'] 
                                    : 'assets/default_doc.jpg';
                    ?>
                    <a href="appointment.php?doctor_id=<?= urlencode($doctor['doctor_id']) ?>" class="doctor-card-link">
                        <div class="doctor-card">
                            <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($doctor['name']) ?>">
                            <p class="availability <?= strtolower($doctor['availability']) === 'unavailable' ? 'unavailable' : '' ?>">
                                <?= strtolower($doctor['availability']) === 'unavailable' ? 'Unavailable' : 'Available' ?>
                            </p>
                            <h3>Dr. <?= htmlspecialchars($doctor['name']) ?></h3>
                            <p><?= htmlspecialchars($doctor['specialty']) ?></p>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>No doctors found for the selected filters.</p>
                <?php endif; ?>
            </div>
        </section>


        <?php include('components/marquee.php'); ?>

        <?php include('components/footer.php'); ?>
    </body>
</html>
