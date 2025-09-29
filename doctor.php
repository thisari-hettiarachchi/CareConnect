<?php
    include 'components/connect.php';

    $specialtyFilter = $_GET['specialty'] ?? '';
    $feeFilter       = $_GET['fee'] ?? '';
    $dayFilter       = $_GET['day'] ?? '';

    $query = "SELECT doctor_id, name, email, phone, specialty, availability, fee, image 
            FROM doctors WHERE 1";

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
            <p>Find trusted doctors, filter by specialty, consultation fee, and availability.</p>
            <span><a href="home.php">Home <i class="bx bx-right-arrow-alt"></i></a>Doctors</span>
        </div>
        </div>

        <section class="filter-section">
        <form method="get" class="filter-form">
            <select name="specialty">
            <option value="">All Specialties</option>
            <?php foreach ($specialtyIcons as $specialty => $icon) : ?>
                <option value="<?= $specialty ?>" <?= $specialtyFilter === $specialty ? 'selected' : '' ?>>
                <?= $specialty ?>
                </option>
            <?php endforeach; ?>
            </select>

            <input type="number" name="fee" placeholder="Max Fee (Rs)" value="<?= htmlspecialchars($feeFilter) ?>">

            <select name="day">
            <option value="">All Days</option>
            <option value="Monday" <?= $dayFilter === 'Monday' ? 'selected' : '' ?>>Monday</option>
            <option value="Tuesday" <?= $dayFilter === 'Tuesday' ? 'selected' : '' ?>>Tuesday</option>
            <option value="Wednesday" <?= $dayFilter === 'Wednesday' ? 'selected' : '' ?>>Wednesday</option>
            <option value="Thursday" <?= $dayFilter === 'Thursday' ? 'selected' : '' ?>>Thursday</option>
            <option value="Friday" <?= $dayFilter === 'Friday' ? 'selected' : '' ?>>Friday</option>
            <option value="Saturday" <?= $dayFilter === 'Saturday' ? 'selected' : '' ?>>Saturday</option>
            <option value="Sunday" <?= $dayFilter === 'Sunday' ? 'selected' : '' ?>>Sunday</option>
            </select>

            <button type="submit">Apply Filters</button>
        </form>
        </section>

        <section class="doctors-section">
        <h1 class="section-title">Our Doctors</h1>
        <div class="doctors-grid">
            <?php if (!empty($doctors)) : ?>
            <?php foreach ($doctors as $doctor) : 
                $imagePath = !empty($doctor['image']) && file_exists(__DIR__ . '/uploaded_files/' . $doctor['image']) 
                ? 'uploaded_files/' . $doctor['image'] 
                : 'assets/default.png';
                $iconClass = $specialtyIcons[$doctor['specialty']] ?? 'bxs-user';
            ?>
                <div class="doctor-card">
                <i class="bx <?= $iconClass ?> icon"></i>
                <img src="<?= htmlspecialchars($imagePath) ?>" alt="Doctor">
                <h3><?= htmlspecialchars($doctor['name']) ?></h3>
                <p><strong>Specialty:</strong> <?= htmlspecialchars($doctor['specialty']) ?></p>
                <p><strong>Fee:</strong> Rs <?= htmlspecialchars($doctor['fee']) ?></p>
                <p><strong>Available Days:</strong> <?= htmlspecialchars($doctor['availability']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($doctor['email']) ?></p>
                <p><strong>Phone:</strong> <?= htmlspecialchars($doctor['phone']) ?></p>
                <p class="availability <?= strtolower($doctor['availability']) === 'unavailable' ? 'unavailable' : '' ?>">
                    <?= htmlspecialchars($doctor['availability']) ?>
                </p>
                <a href="appointment.php?doctor_id=<?= urlencode($doctor['doctor_id']) ?>" class="book-btn">Book Appointment</a>
                </div>
            <?php endforeach; ?>
            <?php else : ?>
            <p>No doctors found for the selected filters.</p>
            <?php endif; ?>
        </div>
        </section>

        <?php include('components/marquee.php'); ?>

        <?php include('components/footer.php'); ?>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/user.js"></script>

        <?php include('components/alert.php'); ?>
    </body>
</html>
