<?php
ob_start();

include '../components/connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function unique_id() {
    return bin2hex(random_bytes(8)); 
}

$warning_msg = [];
$success_msg = [];

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $admin_id = unique_id();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $cpass = $_POST['cpass'] ?? '';

    /* ===== CHECK EXISTING EMAIL ===== */
    $stmt = $conn->prepare("SELECT admin_id FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $warning_msg[] = "Email is already registered.";

    } elseif ($pass !== $cpass) {

        $warning_msg[] = "Passwords do not match.";

    } else {

        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

        /* ===== INSERT ADMIN ===== */
        $stmt = $conn->prepare("INSERT INTO admins (admin_id, username, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $admin_id, $name, $email, $hashed_pass);

        if ($stmt->execute()) {
            $success_msg[] = "Successfully registered! Please login.";
            header("Location: login.php");
            exit;
        } else {
            $warning_msg[] = "Registration failed: " . $conn->error;
        }
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html>

    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>Admin registration page</title>

        <link rel="stylesheet" type="text/css" href="../css/admin.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
    </head>

    <body>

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

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('../components/alert.php'); ?>
    </body>
    
</html>