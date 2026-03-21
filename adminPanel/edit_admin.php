<?php
ob_start(); // جلوگیری از header error

include '../components/connect.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_lifetime', 86400); 
    ini_set('session.gc_maxlifetime', 86400);  
    session_set_cookie_params(86400);
    session_start(); 
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];

/* ===== FETCH ADMIN (NO get_result) ===== */
$stmt = $conn->prepare("SELECT admin_id, username, email, password, image FROM admins WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();

$stmt->bind_result($admin_id, $username_db, $email_db, $password_db, $image_db);

if (!$stmt->fetch()) {
    echo "<p>Admin profile not found.</p>";
    exit;
}
$stmt->close();

$admin = [
    'admin_id' => $admin_id,
    'username' => $username_db,
    'email' => $email_db,
    'password' => $password_db,
    'image' => $image_db
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username)) {
        $errors[] = "Username is required.";
    }

    /* ===== PASSWORD VALIDATION ===== */
    if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {

        if (!password_verify($current_password, $admin['password'])) {
            $errors[] = "Current password is incorrect.";
        }

        if (!empty($new_password) && strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters.";
        }

        if ($new_password !== $confirm_password) {
            $errors[] = "New passwords do not match.";
        }
    }

    /* ===== IMAGE UPLOAD ===== */
    $image_name = $admin['image'];

    if (!empty($_FILES['image']['name'])) {

        $image_tmp = $_FILES['image']['tmp_name'];
        $image_size = $_FILES['image']['size'];
        $image_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($image_ext, $allowed_ext)) {
            $errors[] = "Invalid image format.";
        } elseif ($image_size > 5 * 1024 * 1024) {
            $errors[] = "Image must be less than 5MB.";
        } else {

            $image_name = uniqid() . "." . $image_ext;
            $image_path = "../uploaded_files/" . $image_name;

            if (move_uploaded_file($image_tmp, $image_path)) {

                if (!empty($admin['image']) && file_exists("../uploaded_files/" . $admin['image'])) {
                    unlink("../uploaded_files/" . $admin['image']);
                }

            } else {
                $errors[] = "Failed to upload image.";
            }
        }
    }

    /* ===== UPDATE DATABASE ===== */
    if (empty($errors)) {

        if (!empty($new_password)) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_stmt = $conn->prepare(
                "UPDATE admins SET username = ?, password = ?, image = ? WHERE admin_id = ?"
            );
            $update_stmt->bind_param("sssi", $username, $hashed_password, $image_name, $admin['admin_id']);

        } else {

            $update_stmt = $conn->prepare(
                "UPDATE admins SET username = ?, image = ? WHERE admin_id = ?"
            );
            $update_stmt->bind_param("ssi", $username, $image_name, $admin['admin_id']);
        }

        if ($update_stmt && $update_stmt->execute()) {

            $_SESSION['success_msg'] = "Profile updated successfully!";
            header('Location: profile.php');
            exit;

        } else {
            $errors[] = "Database error: " . $conn->error;
        }

        $update_stmt->close();
    }

    if (!empty($errors)) {
        $_SESSION['error_msg'] = implode('<br>', $errors);
    }
}

/* ===== IMAGE PATH ===== */
$admin_image = (!empty($admin['image']) && file_exists('../uploaded_files/' . $admin['image']))
    ? '../uploaded_files/' . htmlspecialchars($admin['image'])
    : '../assets/default.png';

include('../components/admin_header.php');
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Edit Profile</title>

        <link rel="stylesheet" href="../css/admin.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
        
    </head>

    <body>
        <section class="edit-profile">
            <h1 class="heading">Edit My Profile</h1>
            
            <div class="edit-form-card">
                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><i class='bx bxs-error-circle'></i> <?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="current-image">
                        <img src="<?= $admin_image ?>" alt="Current Profile Picture" id="preview-image">
                        <span>Current Profile Picture</span>
                    </div>

                    <div class="form-group">
                        <label for="name"><i class='bx bxs-user'></i>Full Name *</label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($admin['username']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email"><i class='bx bxs-envelope'></i>Email (Cannot be changed)</label>
                        <input type="email" id="email" value="<?= htmlspecialchars($email) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="image"><i class='bx bxs-image'></i>Profile Picture</label>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                        <small>
                            Accepted formats: JPG, PNG, GIF (Max 5MB)
                        </small>
                    </div>

                    <div class="password-section">
                        <h3><i class='bx bxs-lock'></i> Change Password</h3>
                        <p>
                            Leave blank if you don't want to change your password
                        </p>

                        <div class="form-group">
                            <label for="current_password"><i class='bx bxs-key'></i>Current Password</label>
                            <input type="password" id="current_password" name="current_password" placeholder="Enter current password">
                        </div>

                        <div class="form-group">
                            <label for="new_password"><i class='bx bxs-lock-open'></i>New Password</label>
                            <input type="password" id="new_password" name="new_password" placeholder="Enter new password (min 6 characters)">
                        </div>

                        <div class="form-group">
                            <label for="confirm_password"><i class='bx bxs-lock-alt'></i>Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save"><i class='bx bxs-save'></i> Save Changes</button>
                        <a href="profile.php" class="btn-cancel"><i class='bx bxs-arrow-back'></i> Cancel</a>
                    </div>
                </form>
            </div>
        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('../components/alert.php'); ?>
        
        <script src="../js/admin.js"></script>
        
    </body>
</html>