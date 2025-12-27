<?php
    include 'components/connect.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit_testimonial'])) {
        // Direct access: redirect back to home
        header('Location: home.php');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $feedback = trim($_POST['feedback'] ?? '');

    $error = null;
    if (empty($name) || empty($feedback)) {
        $error = 'Name and feedback are required.';
    }

    $imageFileName = 'testimonial.png';
    if (empty($error) && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $img = $_FILES['image'];
        if ($img['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg','jpeg','png','webp','gif'];
            $ext = strtolower(pathinfo($img['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $error = 'Invalid image format. Allowed: jpg, jpeg, png, webp, gif.';
            } elseif ($img['size'] > 2 * 1024 * 1024) {
                $error = 'Image too large. Max 2MB.';
            } else {
                $safeName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                $target = __DIR__ . DIRECTORY_SEPARATOR . 'uploaded_files' . DIRECTORY_SEPARATOR . $safeName;
                if (move_uploaded_file($img['tmp_name'], $target)) {
                    $imageFileName = $safeName;
                } else {
                    $error = 'Failed to upload image.';
                }
            }
        } else {
            $error = 'Error uploading image.';
        }
    }

    if ($error) {
        $_SESSION['error_msg'] = [$error];
        header('Location: home.php');
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO testimonials (name, title, feedback, image, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $title, $feedback, $imageFileName]);
        $_SESSION['success_msg'] = ['Thank you for your feedback!'];
    } catch (Exception $e) {
        $_SESSION['error_msg'] = ['Failed to save feedback.'];
    }

    header('Location: home.php');
    exit;

?>
