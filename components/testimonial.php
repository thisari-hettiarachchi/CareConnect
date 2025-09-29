<?php
    include 'components/connect.php';

    $patient_name = '';
    $patient_id = null;
    $can_add_testimonial = false;

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];
        $stmt = $conn->prepare("SELECT patient_id, name FROM patients WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $patient = $stmt->fetch(PDO::FETCH_ASSOC);
            $patient_name = $patient['name'];
            $patient_id = $patient['patient_id'];
            $can_add_testimonial = true; 
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_testimonial']) && $can_add_testimonial) {
        $name = $_POST['name'];
        $title = $_POST['title'];
        $feedback = $_POST['feedback'];
        $image = $_POST['image'] ?: './assets/default-user.png';

        $stmt = $conn->prepare("INSERT INTO testimonials (patient_id, name, title, feedback, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$patient_id, $name, $title, $feedback, $image]);
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM testimonials ORDER BY created_at DESC");
    $stmt->execute();
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<section class="testimonial">
    <div class="heading">
        <h1>Testimonials</h1>
    </div>

    <?php if ($can_add_testimonial): ?>
    <div id="feedbackFormPopup" class="popup-form">
        <div class="form-content">
            <span id="closeFormBtn" class="close-btn">&times;</span>
            <h2>Submit Your Feedback</h2>
            <form method="POST">
                <input type="text" name="name" value="<?= htmlspecialchars($patient_name) ?>" readonly>
                <input type="text" name="title" placeholder="Title / Role" required>
                <textarea name="feedback" placeholder="Your Feedback" required></textarea>
                <input type="file" name="image" accept="image/*">
                <button type="submit" name="submit_testimonial">Submit</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="testimonial_container">
        <div class="slide-row" id="slide">
            <?php foreach ($testimonials as $t): ?>
                <div class="slide-col">
                    <div class="user-text">
                        <p><?= htmlspecialchars($t['feedback']) ?></p>
                        <h2><?= htmlspecialchars($t['name']) ?></h2>
                        <p><?= htmlspecialchars($t['title']) ?></p>
                    </div>
                    <div class="user-img">
                        <img src="<?= htmlspecialchars($t['image'] ?: './assets/default-user.png') ?>" alt="Testimonial">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($can_add_testimonial): ?>
        <div class="add-feedback">
            <button id="openFormBtn">Add Your Feedback</button>
        </div>
    <?php else: ?>
        <p style="color: red;">Login as a patient to add your testimonial.</p>
    <?php endif; ?>
</section>
