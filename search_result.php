<!DOCTYPE html>
<html>
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect </title>

        <link rel="stylesheet" type="text/css" href="css/user.css">
        
        <link rel="shortcut icon" href="./assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>
    
    <body>

        <?php include('components/user_header.php'); ?>
        
        <section class="doctors-section" style="margin-top: 2rem;">
            <h1 class="heading">
                <?= isset($_GET['query']) ? "Search results for \"" . htmlspecialchars($_GET['query']) . "\"" : "All Doctors" ?>
            </h1>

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
                    <p class="empty">No doctors match for your search</p>
                <?php endif; ?>
            </div>
        </section>

                
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>
        
        <script src="js/user.js"></script>

        <?php include('components/footer.php'); ?>
    </body>
</html>
