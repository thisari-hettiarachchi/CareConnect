<?php
include 'components/connect.php';

// Prepare and execute query
$stmt = $conn->prepare("SELECT * FROM specialties ORDER BY name ASC");
$stmt->execute();
$result = $stmt->get_result();

// Fetch all specialties into an array
$specialties = [];
while ($row = $result->fetch_assoc()) {
    $specialties[] = $row;
}

// Icons mapping
$icons = [
    "Cardiology"   => "bxs-heart",
    "Neurology"    => "bxs-brain",
    "Pediatrics"   => "bxs-baby-carriage",
    "Orthopedics"  => "bxs-bone",
    "Dermatology"  => "bxs-face",
    "Gynecology"   => "bxs-user-voice"
];
?>


<section class="specialty">
    <h1 class="heading">Find by Specialty</h1>
    <p>Browse our trusted medical specialists and book your appointment with ease. Get expert care from certified professionals.</p>
    
    <div class="box-container">
        <?php foreach($specialties as $row) { 
            $icon = isset($icons[$row['name']]) ? $icons[$row['name']] : "bxs-clinic"; 
        ?>
            <div class="box">
                <div class="icon-wrapper"><i class='bx <?php echo $icon; ?>'></i></div>
                <h3><?= htmlspecialchars($row['name']) ?></h3>
                <p class="specialty-description"><?= htmlspecialchars($row['description']) ?></p>
                <a href="doctorsBySpeciality.php?specialty_id=<?= $row['specialty_id'] ?>" class="book-btn">Book Appointment</a>
            </div>
        <?php } ?>
    </div>
</section>
