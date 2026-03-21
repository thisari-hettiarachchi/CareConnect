<?php
// Fetch testimonials using mysqli
$stmt = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");

$testimonials = [];
if ($stmt) {
    while ($row = $stmt->fetch_assoc()) {
        $testimonials[] = $row;
    }
}
?>
<section class="testimonial"> 
    <h1 class="heading">Testimonial</h1>

    <div class="testimonial_container">
        <div class="slide-row" id="slide">
            <?php foreach($testimonials as $row): ?>
                <div class="slide-col">
                    <div class="user-text">
                        <p><?= htmlspecialchars($row['feedback']) ?></p>
                        <h2><?= htmlspecialchars($row['name']) ?></h2>
                        <p><?= htmlspecialchars($row['title']) ?></p>
                    </div>
                    <div class="user-img">
                        <?php
                            $imgPath = !empty($row['image']) && file_exists('uploaded_files/' . $row['image'])
                                ? 'uploaded_files/' . htmlspecialchars($row['image'])
                                : 'uploaded_files/testimonial.png';
                        ?>
                        <img src="<?= $imgPath ?>" alt="Testimonial">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="indicator">
        <?php
        $total = count($testimonials);
        for($i=0; $i<$total; $i++){
            echo '<span class="btn1'.($i==0?' active':'').'"></span>';
        }
        ?>
    </div>

    <button id="openForm" class="btn add-feed">Add Feedback</button>
</section>

<!-- Feedback Popup Form -->
<div id="popupForm" class="popup-form" style="display:none;">
    <div class="popup-inner">
        <button id="closeForm" class="close-btn">&times;</button>
        <form id="testimonialForm" method="POST" action="add_testimonial.php" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Your name" required>
            <input type="text" name="title" placeholder="Your title">
            <textarea name="feedback" placeholder="Your feedback" required></textarea>
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="submit_testimonial">Submit Feedback</button>
        </form>
    </div>
</div>