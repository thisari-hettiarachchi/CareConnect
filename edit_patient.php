<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'components/connect.php'; // Make sure connect.php uses OO MySQLi

if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];
$error_msg = [];
$success_msg = [];

// Fetch patient
$stmt = $conn->prepare("SELECT * FROM patients WHERE email=? LIMIT 1");
if ($stmt) {
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    $stmt->close();
    if (!$patient) {
        die("Patient profile not found.");
    }
} else {
    die("Database error: " . $conn->error);
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate inputs
    if (empty($name)) $error_msg[] = "Name is required.";
    if (!empty($phone) && !preg_match('/^[0-9+\-\s()]{10,20}$/', $phone)) {
        $error_msg[] = "Invalid phone number.";
    }

    // Handle profile image
    $image_name = $patient['image'];
    if (!empty($_FILES['image']['name'])) {
        $upload_dir = __DIR__ . '/uploaded_files/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg','jpeg','png','gif'];

        if (!in_array($file_ext, $allowed_ext)) {
            $error_msg[] = "Invalid image format. Only JPG, PNG, GIF allowed.";
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error_msg[] = "Image too large. Max size 5MB.";
        } else {
            $image_name = 'patient_' . uniqid() . '.' . $file_ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name)) {
                // Delete old image
                if (!empty($patient['image']) && file_exists($upload_dir . $patient['image'])) {
                    unlink($upload_dir . $patient['image']);
                }
            } else {
                $error_msg[] = "Failed to upload image.";
            }
        }
    }

    // Handle password change
    $password_hash = $patient['password'];
    if (!empty($new_password)) {
        if (empty($current_password)) $error_msg[] = "Current password required.";
        elseif (!password_verify($current_password, $patient['password'])) $error_msg[] = "Current password incorrect.";
        elseif (strlen($new_password) < 6) $error_msg[] = "New password must be at least 6 characters.";
        elseif ($new_password !== $confirm_password) $error_msg[] = "Passwords do not match.";
        else $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    }

    // Update database if no errors
    if (empty($error_msg)) {
        $update_stmt = $conn->prepare("UPDATE patients SET name=?, phone=?, image=?, password=? WHERE email=?");
        $update_stmt->bind_param("sssss", $name, $phone, $image_name, $password_hash, $email);
        if ($update_stmt->execute()) {
            $_SESSION['success_msg'][] = "Profile updated successfully!";
            header('Location: profile.php');
            exit;
        } else {
            $error_msg[] = "Failed to update profile. Please try again.";
        }
    }
}

// Prepare variables for form
$patient_image = (!empty($patient['image']) && file_exists(__DIR__ . '/uploaded_files/' . $patient['image']))
    ? 'uploaded_files/' . $patient['image']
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
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview-image');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</head>
<body>
<section class="edit-profile">
    <h1 class="heading">Edit My Profile</h1>
    
    <div class="edit-form-card">
        <?php if (!empty($error_msg)): ?>
            <div class="error-messages">
                <ul>
                    <?php foreach ($error_msg as $error): ?>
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
                <small>Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
            </div>

            <div class="password-section">
                <h3><i class='bx bxs-lock'></i> Change Password</h3>
                <p>Leave blank if you don't want to change your password</p>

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
<?php include('components/alert.php'); ?>
<script src="js/user.js"></script>
</body>
</html>