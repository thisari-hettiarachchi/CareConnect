<?php 
    include '../components/connect.php';
    session_start();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = trim($_POST['email'] ?? '');
        $pass = trim($_POST['pass'] ?? '');

        if (empty($email) || empty($pass)) {
            $error_msg[] = "Please fill both email and password.";
        } else {
            $sql = "SELECT email, password FROM doctors WHERE email = :email";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($pass, $row['password'])) {
                    $_SESSION['email'] = $row['email'];
                    setcookie("email", $row['email'], time() + (86400 * 30), "/"); 
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error_msg[] = "Invalid password. Please try again.";
                }
            } else {
                $warning_msg[] = "Email not found. Please register.";
            }
        }
    }
?>



<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>Doctor Login Page</title>

        <link rel="stylesheet" type="text/css" href="../css/doctor.css">
        
        <link rel="shortcut icon" href="../assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
    </head>

    <body>

        <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" class="login">
                <h3>Login Now</h3>
                    <div class="input-field">
                        <p>Your Email <span>*</span></p>
                        <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
                    </div>
                    <div class="input-field">
                        <p>Your Password <span>*</span></p>
                        <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
                    </div>
                        
                <p class="link">Don't have an account? <a href="register.php">Register Now</a></p>
                <input type="submit" name="submit" value="login now" class="btn">
            </form>
        </div>
        
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('../components/alert.php'); ?>
    </body>
    
</html>