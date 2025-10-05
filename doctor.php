<?php
    include 'components/connect.php';

    $specialtyFilter = $_GET['specialty'] ?? '';
    $feeFilter       = $_GET['fee'] ?? '';
    $dayFilter       = $_GET['day'] ?? '';

    $query = "SELECT d.doctor_id, d.name AS doctor_name, s.name AS specialty, 
                 d.availability, d.fee, d.image
          FROM doctors d
          LEFT JOIN specialties s ON d.specialty_id = s.specialty_id";

    $conditions = [];
    $params = [];

    if (!empty($specialtyFilter)) {
        $conditions[] = "s.name = ?";
        $params[] = $specialtyFilter;
    }

    if (!empty($dayFilter)) {
        $conditions[] = "FIND_IN_SET(?, d.availability)";
        $params[] = $dayFilter;
    }

    if (!empty($conditions)) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }

    $query .= " ORDER BY d.name ASC";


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
                        $isAvailable = !empty($doctor['availability']);
                    ?>
                    <a href="appointment.php?doctor_id=<?= urlencode($doctor['doctor_id']) ?>" class="doctor-card-link">
                        <div class="doctor-card">
                            <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($doctor['doctor_name']) ?>">
                            <p class="availability <?= $isAvailable ? '' : 'unavailable' ?>">
                                <?= $isAvailable ? 'Available' : 'Unavailable' ?>
                            </p>
                            <div class="doctor-info">
                                <h3>Dr. <?= htmlspecialchars($doctor['doctor_name']) ?></h3>
                                <p><?= htmlspecialchars($doctor['specialty']) ?></p>
                            </div>
                        </div>
                    </a>

                    <?php endforeach; ?>

                <?php else : ?>
                    <p class="empty">No doctors found for the selected filters.</p>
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
