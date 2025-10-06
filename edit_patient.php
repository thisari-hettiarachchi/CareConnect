<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include 'components/connect.php';

    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit;
    }

    $email = $_SESSION['email'];

    try {
        $stmt = $conn->prepare("SELECT * FROM patients WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$patient) {
            $_SESSION['error'] = "Patient profile not found.";
            header('Location: profile.php');
            exit;
        }
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        $_SESSION['error'] = "An error occurred while fetching your profile.";
        header('Location: profile.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        $errors = [];
        
        if (empty($name)) {
            $errors[] = "Name is required.";
        }
        
        if (!empty($phone) && !preg_match('/^[0-9+\-\s()]{10,20}$/', $phone)) {
            $errors[] = "Please enter a valid phone number.";
        }
        
        $image_name = $patient['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            $file_type = $_FILES['image']['type'];
            $file_size = $_FILES['image']['size'];
            
            if (!in_array($file_type, $allowed_types)) {
                $errors[] = "Only JPG, PNG, and GIF images are allowed.";
            } elseif ($file_size > 5000000) { 
                $errors[] = "Image size should not exceed 5MB.";
            } else {
                $file_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = 'patient_' . uniqid() . '.' . $file_ext;
                $upload_path = 'uploaded_files/' . $image_name;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $errors[] = "Failed to upload image.";
                    $image_name = $patient['image'];
                } else {
                    if (!empty($patient['image']) && file_exists('uploaded_files/' . $patient['image'])) {
                        unlink('uploaded_files/' . $patient['image']);
                    }
                }
            }
        }
        
        $password_hash = $patient['password'];
        if (!empty($new_password)) {
            if (empty($current_password)) {
                $errors[] = "Current password is required to set a new password.";
            } elseif (!password_verify($current_password, $patient['password'])) {
                $errors[] = "Current password is incorrect.";
            } elseif (strlen($new_password) < 6) {
                $errors[] = "New password must be at least 6 characters.";
            } elseif ($new_password !== $confirm_password) {
                $errors[] = "New passwords do not match.";
            } else {
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            }
        }
        
        if (empty($errors)) {
            try {
                $update_stmt = $conn->prepare("
                    UPDATE patients 
                    SET name = ?, phone = ?, image = ?, password = ?
                    WHERE email = ?
                ");
                $update_stmt->execute([$name, $phone, $image_name, $password_hash, $email]);
                
                $_SESSION['success'] = "Profile updated successfully!";
                header('Location: profile.php');
                exit;
            } catch (PDOException $e) {
                error_log("Update error: " . $e->getMessage());
                $errors[] = "Failed to update profile. Please try again.";
            }
        }
    }

    $patient_image = (!empty($patient['image']) && file_exists('uploaded_files/' . $patient['image']))
        ? 'uploaded_files/' . htmlspecialchars($patient['image'])
        : 'assets/default.png';
    $patient_name = $patient['name'] ?? '';
    $patient_phone = $patient['phone'] ?? '';

    include('components/user_header.php');
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Edit Profile</title>

        <link rel="stylesheet" href="css/user.css">

        <link rel="shortcut icon" href="assets/Fav.png" type="image/png">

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
                        <img src="<?= $patient_image ?>" alt="Current Profile Picture" id="preview-image">
                        <span>Current Profile Picture</span>
                    </div>

                    <div class="form-group">
                        <label for="name"><i class='bx bxs-user'></i>Full Name *</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($patient_name) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email"><i class='bx bxs-envelope'></i>Email (Cannot be changed)</label>
                        <input type="email" id="email" value="<?= htmlspecialchars($email) ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label for="phone"><i class='bx bxs-phone'></i>Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($patient_phone) ?>" placeholder="Enter Phone Number">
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
                        <button type="submit" class="btn">
                            <i class='bx bxs-save'></i> Save Changes
                        </button>
                        <a href="profile.php" class="btn btn-cancel">
                            <i class='bx bxs-x-circle'></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        
        <script src="js/user.js"></script>

    </body>
</html>