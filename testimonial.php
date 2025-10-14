<?php
    $stmt = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                        <img src="uploaded_files/<?= htmlspecialchars($row['image']) ?>" alt="Testimonial">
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
</section>
