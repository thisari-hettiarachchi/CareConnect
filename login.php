<?php 
    include 'components/connect.php';

    session_start();

    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
    ini_set('display_errors', '1');

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $pass = isset($_POST['pass']) ? trim($_POST['pass']) : '';
        $error_msg = [];

        if (empty($email) || empty($pass)) {
            $error_msg[] = "Please fill both email and password.";
        } else {
            // Fixed mysqli prepared statement
            $sql = "SELECT patient_id, email, password FROM patients WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                
                if ($pass === $row['password']) {
                    $_SESSION['email'] = $row['email'];

                    setcookie('email', $row['email'], time() + (86400 * 30), "/"); 
                    setcookie('patient_id', $row['patient_id'], time() + (86400 * 30), "/"); 
                    
                    header("Location: index.php");
                    exit();
                } else {
                    $error_msg[] = "Invalid password. Please try again.";
                }
            } else {
                $warning_msg[] = "Email not found. Please register.";
            }
        }

        if (isset($_COOKIE['email'])) {
            echo "Cookie value: " . $_COOKIE['email']; 
        } else {
            echo "Cookie not set";
        }
        
    }
?>



<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>User login page</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">
        
        <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
    </head>

    <body>
        <section class="form-section">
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
        </section>

        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>
        
    </body>
    
</html>