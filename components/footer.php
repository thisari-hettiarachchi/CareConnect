<?php
    include 'components/connect.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $patient_id = null;
    $email = '';

    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];

        $query = $conn->prepare("SELECT patient_id FROM patients WHERE email = ?");
        $query->bind_param("s", $email);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            $fetch_user = $result->fetch_assoc();
            $patient_id = $fetch_user['patient_id'];
        }
    }

    $warning_msg = [];
    $success_msg = [];

    // ✅ Subscribe
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && !isset($_POST['unsubscribe'])) {
        $form_email = trim($_POST['email']); 
        if (filter_var($form_email, FILTER_VALIDATE_EMAIL)) {
            $check_subscription = $conn->prepare("SELECT * FROM newsletter WHERE email = ?");
            $check_subscription->bind_param("s", $form_email);
            $check_subscription->execute();
            $subscription_result = $check_subscription->get_result();

            if ($subscription_result->num_rows > 0) {
                $update_subscription = $conn->prepare("UPDATE newsletter SET status = 'subscribed' WHERE email = ?");
                $update_subscription->bind_param("s", $form_email);
                $update_subscription->execute();
                $success_msg[] = "Thank you for subscribing!";
            } else {
                $insert_subscription = $conn->prepare("INSERT INTO newsletter (patient_id, email, status) VALUES (?, ?, 'subscribed')");
                $insert_subscription->bind_param("is", $patient_id, $form_email);
                $insert_subscription->execute();
                $success_msg[] = "Thank you for subscribing!";
            }

            $email = $form_email;
        } else {
            $warning_msg[] = "Invalid email address.";
        }
    }

    // ✅ Unsubscribe
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['unsubscribe']) && isset($_POST['email'])) {
        $form_email = trim($_POST['email']);
        $update_newsletter = $conn->prepare("UPDATE newsletter SET status = 'unsubscribed' WHERE email = ?");
        $update_newsletter->bind_param("s", $form_email);
        $update_newsletter->execute();
        $success_msg[] = "You have been unsubscribed.";
        $email = '';
    }

    $is_subscribed = false;
    if (!empty($email)) {
        $query = $conn->prepare("SELECT * FROM newsletter WHERE email = ? AND status = 'subscribed'");
        $query->bind_param("s", $email);
        $query->execute();
        $subscription_result = $query->get_result();
        $is_subscribed = $subscription_result->num_rows > 0;
    }
?>

<section class="newsletter">
    <div class="content">
        <span>Stay Connected with CareConnect</span>
        <h1>Subscribe to Our Health Updates</h1>
        <p>
            Get the latest health tips, appointment reminders, special health programs, and updates from CareConnect directly to your inbox.<br>
            Stay informed about new doctors, services, and health awareness campaigns. <br>
            Join our community today and take charge of your health!
        </p>

        <?php if (!empty($warning_msg)): ?>
            <p class="warning"><?php echo implode('<br>', $warning_msg); ?></p>
        <?php endif; ?>

        <?php if ($is_subscribed): ?>
            <p class="success"><?php echo !empty($success_msg) ? implode('<br>', $success_msg) : 'You are already subscribed!'; ?></p>
            <a href="#" class="btn"><i class='bx bxs-bell-ring'></i> Already Subscribed</a>
            <form method="POST" action="">
                <input type="hidden" name="email" value="<?= htmlspecialchars($email); ?>">
                <button type="submit" name="unsubscribe" class="btn">Unsubscribe</button>
            </form>
        <?php else: ?>
            <form method="POST" action="">
                <div class="input-field">
                    <input type="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars($email); ?>" required>
                    <button class="btn" type="submit"><i class='bx bxs-bell bx-tada'></i> Subscribe</button>
                </div>
            </form>
        <?php endif; ?>

        <p>No spam, just important health updates</p>
    </div>
</section>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-about">
            <img src="assets/Logo.png" alt="CareConnect Logo" width="150">
            <h3>CareConnect</h3>
        </div>

        <div class="footer-links">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="doctor.php">Doctors</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </div>

        <div class="footer-contact">
            <h4>Contact Us</h4>
            <p><i class="bx bxs-phone"></i> +94 123 456 789</p>
            <p><i class="bx bxs-envelope"></i> info@careconnect.com</p>
            <p><i class="bx bxs-map"></i> Colombo, Sri Lanka</p>
        </div>

        <div class="footer-social">
            <h4>Follow Us</h4>
            <a href="#"><i class="bx bxl-facebook"></i></a>
            <a href="#"><i class="bx bxl-twitter"></i></a>
            <a href="#"><i class="bx bxl-instagram"></i></a>
            <a href="#"><i class="bx bxl-linkedin"></i></a>
        </div>
    </div>

    <div class="footer-bottom" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <p style="margin: 0;">&copy; <?= date("Y") ?> CareConnect. All rights reserved.</p>
        <div style="display: flex; gap: 10px;">
            <a href="doctorPanel/register.php" class="book-btn">Become a Doctor</a>
            <a href="adminPanel/register.php" class="book-btn">Become an Admin</a>
        </div>
    </div>
</footer>