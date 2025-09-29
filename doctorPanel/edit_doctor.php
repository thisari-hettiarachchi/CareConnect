<?php
    include '../components/connect.php';
    if (session_status() === PHP_SESSION_NONE) session_start();

    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit;
    }

    $email = $_SESSION['email'];

    $stmt = $conn->prepare("
        SELECT d.*, s.name AS specialty_name 
        FROM doctors d 
        LEFT JOIN specialties s ON d.specialty_id = s.specialty_id 
        WHERE d.email = ? LIMIT 1
    ");
    $stmt->execute([$email]);
    $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        echo "<p>Doctor profile not found.</p>";
        exit;
    }

    $doctor_name       = $doctor['name'];
    $doctor_phone      = $doctor['phone'];
    $doctor_specialty  = $doctor['specialty_name'];
    $doctor_specialty_id = $doctor['specialty_id'];
    $doctor_availability = $doctor['availability'];
    $doctor_fee        = $doctor['fee'];
    $doctor_image      = $doctor['image'];

    $message = '';

    $specialties = $conn->query("SELECT specialty_id, name FROM specialties ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name        = trim($_POST['name']);
        $phone       = trim($_POST['phone']);
        $specialty_id = $_POST['specialty_id'] ?? null;
        $availability = isset($_POST['availability']) ? implode(',', $_POST['availability']) : '';
        $fee         = trim($_POST['fee']);
        $about       = trim($_POST['about']); 

        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $img_name = $_FILES['image']['name'];
            $img_tmp = $_FILES['image']['tmp_name'];
            $img_ext = pathinfo($img_name, PATHINFO_EXTENSION);
            $allowed_ext = ['jpg','jpeg','png','webp'];

            if (in_array(strtolower($img_ext), $allowed_ext)) {
                $new_img_name = uniqid() . '.' . $img_ext;
                move_uploaded_file($img_tmp, '../uploaded_files/' . $new_img_name);
                $doctor_image = $new_img_name;
            } else {
                $message = "Invalid image format. Only JPG, PNG, JPEG, and WEBP allowed.";
            }
        }

        if ($message == '') {
            $update = $conn->prepare("UPDATE doctors 
                SET name=?, phone=?, specialty_id=?, availability=?, fee=?, image=?, about=? 
                WHERE email=?");
            $update->execute([$name, $phone, $specialty_id, $availability, $fee, $doctor_image, $about, $email]);

            $message = "Profile updated successfully!";
            header("Location: profile.php");
            exit();
        }
    }


    $doctor_image_path = (!empty($doctor_image) && file_exists('../uploaded_files/' . $doctor_image))
        ? '../uploaded_files/' . htmlspecialchars($doctor_image)
        : '../assets/default_doctor.png';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Appointments</title>

        <link rel="stylesheet" href="../css/doctor.css">

        <link rel="shortcut icon" href="../assets/Fav.png" type="image/png">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>
        <?php include '../components/doctor_header.php'; ?>

        <section class="doctor-profile">
            <h1 class="heading">Edit Profile</h1>

            <div class="profile-card">
                <?php if($message) echo "<p style='color:green; margin-bottom:1rem;'>$message</p>"; ?>
                <img src="<?= $doctor_image_path ?>" alt="Doctor Image" class="profile-img">

                <form action="" method="POST" enctype="multipart/form-data" class="edit-profile-form">
                    <div class="profile-info-row">
                        <p><i class='bx bxs-user'></i> 
                            <input type="text" name="name" value="<?= htmlspecialchars($doctor_name); ?>" placeholder="Name" required>
                        </p>
                    </div>

                    <div class="profile-info-row">
                        <p><i class='bx bxs-phone'></i> 
                            <input type="text" name="phone" value="<?= htmlspecialchars($doctor_phone); ?>" placeholder="Phone">
                        </p>
                        <p>
                            <i class='bx bx-medical-kit'></i>
                            <select name="specialty_id" required>
                                <option value="">-- Select Specialty --</option>
                                <?php foreach ($specialties as $spec): ?>
                                    <option value="<?= $spec['specialty_id'] ?>" 
                                        <?= ($doctor_specialty_id == $spec['specialty_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($spec['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </p>
                    </div>

                    <div class="profile-info-row">
                        <p><i class='bx bxs-calendar-check'></i> Availability:</p>
                        <div class="availability-checkboxes">
                            <?php
                            $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
                            $selected_days = !empty($doctor_availability) ? explode(',', $doctor_availability) : [];
                            foreach ($days as $day) {
                                $checked = in_array($day, $selected_days) ? 'checked' : '';
                                echo "<label><input type='checkbox' name='availability[]' value='$day' $checked> $day</label>";
                            }
                            ?>
                        </div>

                        <p><i class='bx bx-wallet'></i> 
                            <input type="number" name="fee" value="<?= htmlspecialchars($doctor_fee); ?>" placeholder="Fee">
                        </p>
                    </div>

                    <div class="profile-info-row">
                        <p><i class='bx bxs-comment-detail'></i> About:
                            <input type="text" name="about" placeholder="Write something about yourself..." value="<?= !empty($doctor['about']) ? htmlspecialchars($doctor['about']) : ''; ?>">
                        </p>
                    </div>

                    <div class="profile-info-row">
                        <p><i class='bx bxs-image'></i> 
                            <input type="file" name="image" accept="image/*">
                        </p>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn"><i class='bx bxs-save'></i> Save Changes</button>
                        <a href="profile.php" class="btn cancel"><i class='bx bxs-arrow-back'></i> Cancel</a>
                    </div>
                </form>
            </div>
        </section>
        
        <script src="../js/admin.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
        
        <?php include('../components/alert.php'); ?>
    </body>
</html>
