<?php
    include 'components/connect.php';

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $patient_id = unique_id();
        $name = $_POST['name'];
        $email = $_POST['email'];
        $pass = $_POST['pass'];
        $cpass = $_POST['cpass'];

        $stmt = $conn->prepare("SELECT * FROM patients WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_user) {
            $warning_msg[] = "Email is already registered.";
        } else {
            if ($pass !== $cpass) {
                $warning_msg[] = "Passwords do not match.";
            } else {
                $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO patients (patient_id, name, email, password) VALUES ( ?, ?, ?, ?)");
                $stmt->execute([$patient_id, $name, $email, $phone, $hashed_pass]);

                $success_msg[] = "Successfully registered! Please login.";
            }
        }
    }
?>


<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>User Registration Page</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">

        <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
    </head>

    <body>
        <section class="form-section">
            <div class="form-container">
                <form action="" method="post" enctype="multipart/form-data" class="register">
                    <h3>Register Now</h3>
                    <div class="flex">
                        <div class="col">
                            <div class="input-field">
                                <p>Your Name <span>*</span></p>
                                <input type="text" name="name" placeholder="Enter your name" maxlength="50" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Your Email <span>*</span></p>
                                <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
                            </div>
                        </div>
                        <div class="col">
                            <div class="input-field">
                                <p>Your Password <span>*</span></p>
                                <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
                            </div>
                            <div class="input-field">
                                <p>Your Password <span>*</span></p>
                                <input type="password" name="cpass" placeholder="Confirm your password" maxlength="50" required class="box">
                            </div>
                        </div>
                    </div>
                        <p class="link">Already have an account? <a href="login.php">Login</a></p>
                        <input type="submit" name="submit" value="register now" class="btn">
                </form>
            </div>
        </section>

        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>
    </body>
    
</html>