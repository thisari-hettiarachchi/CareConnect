<?php
    session_start();
    include 'components/connect.php';

    $patient_id = null;
    $patient_email = '';

    if (isset($_COOKIE['email'])) {
        $patient_email = $_COOKIE['email'];

        $query = $conn->prepare("SELECT patient_id FROM patients WHERE email = ?");
        $query->execute([$patient_email]);

        if ($query->rowCount() > 0) {
            $fetch_patient = $query->fetch(PDO::FETCH_ASSOC);
            $patient_id = $fetch_patient['patient_id'];
        } else {
            $patient_email = '';
            $patient_id = null;
        }
    }

    if (isset($_POST['send_message'])) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $subject = htmlspecialchars($_POST['subject']);
        $message = htmlspecialchars($_POST['message']);

        $insert_message = $conn->prepare(
            "INSERT INTO `message` (patient_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)"
        );

        try {
            $insert_message->execute([$patient_id, $name, $email, $subject, $message]);

            if ($insert_message->rowCount() > 0) {
                $_SESSION['success_msg'] = "Message Sent Successfully";
            } else {
                $_SESSION['warning_msg'] = "Failed to Send Message";
            }
        } catch (PDOException $e) {
            $_SESSION['warning_msg'] = "Database Error: " . $e->getMessage();
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    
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
                <h1>Contact Us</h1>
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

        <div class="contact">
            <div class="contact-us">
                <h1 class="heading">Speak with Us</h1>
                <div class="contact-container">
                    <div class="box">
                        <div class="icon"><div class="icon-box"><i class='bx bxs-location-plus'></i></div></div>
                        <div class="detail">
                            <h4>Address</h4>
                            <span>10/A, Liberty Plaza, Kollupitiya</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon"><div class="icon-box"><i class='bx bxs-phone-call'></i></div></div>
                        <div class="detail">
                            <h4>Call Us</h4>
                            <span>01202548369</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon"><div class="icon-box"><i class='bx bxs-envelope'></i></div></div>
                        <div class="detail">
                            <h4>Mail Us</h4>
                            <span>careconnect@gmail.com</span>
                        </div>
                    </div>
                    <div class="box">
                        <div class="icon"><div class="icon-box"><i class='bx bx-globe'></i></div></div>
                        <div class="detail">
                            <h4>Website</h4>
                            <span>www.careconnect.com</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-message">
                <h1 class="heading">Get in Touch</h1>
                <div class="contact-form-container">
                    <form action="" method="post" class="register">
                        <div class="input-field">
                            <label>Name<sup>*</sup></label>
                            <input type="text" class="box" name="name" required placeholder="Enter your name">
                        </div>
                        <div class="input-field">
                            <label>Email<sup>*</sup></label>
                            <input type="text" class="box" name="email" required placeholder="Enter your email" 
                                value="<?php echo htmlspecialchars($patient_email); ?>" 
                                <?php echo !empty($patient_email) ? 'readonly' : ''; ?>>
                        </div>
                        <div class="input-field">
                            <label>Subject<sup>*</sup></label>
                            <input type="text" class="box" name="subject" required placeholder="Enter your reason">
                        </div>
                        <div class="input-field">
                            <label>Message<sup>*</sup></label>
                            <textarea class="box" name="message" cols="30" rows="4" required placeholder="Enter message"></textarea>
                        </div>
                        <button type="submit" name="send_message" class="btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>

        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>

        <?php include('components/footer.php'); ?>

        <script src="js/user.js"></script>
    </body>
</html>
