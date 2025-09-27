<?php 
    include 'components/connect.php';

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $patient_id = unique_id();
        $name = $_POST['name'];
        $email = $_POST['email'];
        $pass = $_POST['pass'];
        $cpass = $_POST['cpass'];

        $stmt = $conn->prepare("SELECT * FROM patient WHERE email = ?");
        $stmt->execute([$email]);
        $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_user) {
            $warning_msg[] = "Email is already registered.";
        } else {
            if ($pass !== $cpass) {
                $warning_msg[] = "Passwords do not match.";
            } else {
                $stmt = $conn->prepare("INSERT INTO patient (patient_id, name, email, password) VALUES ( ?, ?, ?, ?)");
                $stmt->execute([$patient_id, $name, $email, $phone, $pass]);
                $success_msg[] = "Successfully registered! Please login.";
            }
        }
    }
?>


<form action="components/register_process.php" method="post" class="register-form">
    <h3>Register Now</h3>
    <div class="input-field">
        <p>Your Name <span>*</span></p>
        <input type="text" name="name" placeholder="Enter your name" maxlength="50" required class="box">
    </div>
    <div class="input-field">
        <p>Your Email <span>*</span></p>
        <input type="email" name="email" placeholder="Enter your email" maxlength="50" required class="box">
    </div>
    <div class="input-field">
        <p>Password <span>*</span></p>
        <input type="password" name="pass" placeholder="Enter your password" maxlength="50" required class="box">
    </div>
    <div class="input-field">
        <p>Confirm Password <span>*</span></p>
        <input type="password" name="cpass" placeholder="Confirm your password" maxlength="50" required class="box">
    </div>
    <input type="submit" value="Register Now" class="btn">
    <p class="link">Already have an account? <a href="#" id="switch-to-login">Login Now</a></p>
</form>