<?php
include 'components/connect.php'; // PDO connection

// Fetch doctors and join specialties
$stmt = $conn->prepare("
    SELECT d.*, s.name AS specialty_name 
    FROM doctors d
    LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
    ORDER BY d.name ASC
");
$stmt->execute();
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Top Doctors to Book</title>

</head>
<body>
<div class="container">
    <div class="header">
        <h1>Top Doctors to Book</h1>
        <p>Choose from our most experienced and highly-rated medical professionals</p>
    </div>

    <div class="doctors-grid">
        <?php foreach ($doctors as $doctor): 
            $availability_class = strtolower($doctor['availability']) === 'available' ? 'available' : 'not-available';

            if (!empty($doctor['image']) && file_exists("uploads/doctors/" . $doctor['image'])) {
                $doctor_image = "uploads/doctors/" . $doctor['image'];
            } else {
                $initials = strtoupper(substr($doctor['name'], 0, 1) . substr(explode(' ', $doctor['name'])[1] ?? '', 0, 1));
                $doctor_image = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%23e0e7ff'/%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='35' fill='%235F6FFF' font-weight='bold'%3E$initials%3C/text%3E%3C/svg%3E";
            }
        ?>
        <div class="doctor-card">
            <div class="doctor-image">
                <img src="<?php echo $doctor_image; ?>" alt="<?php echo htmlspecialchars($doctor['name']); ?>">
            </div>
            <span class="availability <?php echo $availability_class; ?>"><?php echo ucfirst($doctor['availability']); ?></span>
            <h3 class="doctor-name"><?php echo htmlspecialchars($doctor['name']); ?></h3>
            <p class="doctor-specialty"><?php echo htmlspecialchars($doctor['specialty_name']); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
