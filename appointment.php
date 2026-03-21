<?php
include 'components/connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$patient_id = null;
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];

    $query = $conn->prepare("SELECT patient_id FROM patients WHERE email=?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();
    if ($result && $result->num_rows > 0) {
        $fetch_patient = $result->fetch_assoc();
        $patient_id = $fetch_patient['patient_id'];
    }
}

if (!isset($_GET['doctor_id'])) {
    $error_msg[] = "Doctor not selected!";
    exit;
}
$doctor_id = intval($_GET['doctor_id']);

// Get doctor info
$docQuery = $conn->prepare("
    SELECT d.*, s.name AS specialty_name 
    FROM doctors d
    LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
    WHERE d.doctor_id=?
");
$docQuery->bind_param("i", $doctor_id);
$docQuery->execute();
$doctorResult = $docQuery->get_result();
$doctor = $doctorResult->fetch_assoc();

if (!$doctor) {
    $error_msg[] = "Doctor not found!";
    exit;
}

$available_days = !empty($doctor['availability']) ? explode(',', $doctor['availability']) : [];

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    if (!$patient_id) {
        $error_msg[] = "Please login first to book an appointment.";
    } else {
        $appointment_date = $_POST['appointment_date'] ?? '';
        $appointment_time = $_POST['appointment_time'] ?? '';

        if (!empty($appointment_date) && !empty($appointment_time)) {
            $check = $conn->prepare("SELECT * FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=?");
            $check->bind_param("iss", $doctor_id, $appointment_date, $appointment_time);
            $check->execute();
            $checkResult = $check->get_result();

            if ($checkResult && $checkResult->num_rows > 0) {
                $error_msg[] = "This slot is already booked. Please choose another.";
            } else {
                $insert = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, 'Pending')");
                $insert->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $appointment_time);
                $insert->execute();
                $success_msg[] = "Appointment booked successfully!";
            }
        } else {
            $error_msg[] = "Please select a date and time.";
        }
    }
}

// Handle rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_rating'])) {
    if (!$patient_id) {
        $error_msg[] = "Please login first to submit a rating.";
    } else {
        $rating = intval($_POST['rating'] ?? 0);
        $review = trim($_POST['review'] ?? '');

        if ($rating >= 1 && $rating <= 5) {
            $checkRating = $conn->prepare("SELECT * FROM ratings WHERE doctor_id=? AND patient_id=?");
            $checkRating->bind_param("ii", $doctor_id, $patient_id);
            $checkRating->execute();
            $checkRatingResult = $checkRating->get_result();

            if ($checkRatingResult && $checkRatingResult->num_rows > 0) {
                $update = $conn->prepare("UPDATE ratings SET rating=?, review=? WHERE doctor_id=? AND patient_id=?");
                $update->bind_param("isii", $rating, $review, $doctor_id, $patient_id);
                $update->execute();
                $success_msg[] = "Rating updated successfully!";
            } else {
                $insert = $conn->prepare("INSERT INTO ratings (doctor_id, patient_id, rating, review) VALUES (?, ?, ?, ?)");
                $insert->bind_param("iiis", $doctor_id, $patient_id, $rating, $review);
                $insert->execute();
                $success_msg[] = "Rating submitted successfully!";
            }
        } else {
            $error_msg[] = "Please select a valid rating.";
        }
    }
}

// Prepare next 7 days for appointment
$days = [];
for ($i = 0; $i < 7; $i++) {
    $date = date("Y-m-d", strtotime("+$i day"));
    $dayName = date("l", strtotime($date));
    if (in_array($dayName, $available_days)) {
        $days[] = [
            'full_date' => $date,
            'day' => strtoupper(substr($dayName, 0, 3)),
            'date' => date("d", strtotime($date))
        ];
    }
}

// Prepare time slots
$time_slots = [];
for ($h = 9; $h <= 21; $h++) {
    $time = date("g:00", strtotime("$h:00"));
    $period = $h < 12 ? 'am' : 'pm';
    $time_slots[] = $time . ' ' . $period;
}

// Average rating
$avgRatingQuery = $conn->prepare("SELECT AVG(rating) AS avg_rating FROM ratings WHERE doctor_id=?");
$avgRatingQuery->bind_param("i", $doctor_id);
$avgRatingQuery->execute();
$avgResult = $avgRatingQuery->get_result();
$avgRating = 0;
if ($avgResult) {
    $avgRating = round($avgResult->fetch_assoc()['avg_rating'], 1);
}

// Get user's existing rating
$userRating = ['rating' => 0, 'review' => ''];
if ($patient_id) {
    $userRatingQuery = $conn->prepare("SELECT rating, review FROM ratings WHERE doctor_id=? AND patient_id=?");
    $userRatingQuery->bind_param("ii", $doctor_id, $patient_id);
    $userRatingQuery->execute();
    $userRatingResult = $userRatingQuery->get_result();
    if ($userRatingResult && $userRatingResult->num_rows > 0) {
        $userRating = $userRatingResult->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>CareConnect - Book Appointment</title>

        <link rel="stylesheet" href="css/user.css">

        <link rel="shortcut icon" href="assets/Fav.png" type="image/png">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">

    </head>

    <body>

        <?php include('components/user_header.php'); ?>

        <section class="appointment">
        <div class="container">

        <!-- Doctor Card -->
        <div class="doctor-card">
            <div class="doctor-image-wrapper">
                <?php
                $doctor_image = !empty($doctor['image']) && file_exists('uploaded_files/' . $doctor['image'])
                    ? 'uploaded_files/' . $doctor['image']
                    : 'assets/default_doc.jpg';
                ?>
                <img src="<?= $doctor_image; ?>" alt="Dr. <?= htmlspecialchars($doctor['name']); ?>" class="doctor-image">
            </div>
            <div class="doctor-info">
                <h2 class="doctor-name">
                    Dr. <?= htmlspecialchars($doctor['name']); ?>
                    <i class='bx bxs-badge-check verified-badge'></i>
                </h2>
                <div class="doctor-specialty-rating">
                    <div class="doctor-credentials">
                        <span><?= htmlspecialchars($doctor['specialty_name'] ?? 'Not set'); ?></span>
                    </div>
                    <div class="doctor-rating">
                        <?php
                        if($avgRating > 0){
                            $fullStars = floor($avgRating);
                            $halfStar = ($avgRating - $fullStars) >= 0.5 ? true : false;
                            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

                            for($i=0; $i<$fullStars; $i++){
                                echo '<i class="fas fa-star"></i>';
                            }
                            if($halfStar){
                                echo '<i class="fas fa-star-half-alt"></i>';
                            }
                            for($i=0; $i<$emptyStars; $i++){
                                echo '<i class="far fa-star"></i>';
                            }
                            echo " <span class='rating-value'>".$avgRating."</span>";
                        } else {
                            echo "No ratings yet";
                        }
                        ?>
                    </div>
                    <button id="addRatingBtn" class="addRatingBtn"><i class="bx bxs-star"></i> Add</button>
                </div>
                <div class="doctor-about">
                    <strong class="about-label">About <i class='bx bx-info-circle'></i></strong>
                    <p class="about-text"><?= !empty($doctor['about']) ? htmlspecialchars($doctor['about']) : "No information available."; ?></p>
                </div>
                <div class="appointment-fee">
                    <strong>Appointment Fee:</strong> <span class="fee-amount">Rs.<?= number_format($doctor['fee'] ?? 50,0); ?></span>
                </div>
                
            </div>
        </div>

        <!-- Booking Section -->
        <div class="booking-section">
            
            <h3 class="booking-title">Booking Slots</h3>
                
            <form method="POST" id="bookingForm">
                <div class="day-selector">
                    <?php foreach($days as $index => $day): ?>
                    <div class="day-option <?= $index===0?'selected':'' ?>" data-date="<?= $day['full_date']; ?>">
                        <div class="day-name"><?= $day['day']; ?></div>
                        <div class="day-date"><?= $day['date']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="time-slots">
                    <?php foreach($time_slots as $slot): ?>
                    <div class="time-slot" data-time="<?= $slot; ?>"><?= $slot; ?></div>
                    <?php endforeach; ?>
                </div>

                <input type="hidden" name="appointment_date" id="appointment_date" value="<?= $days[0]['full_date']??'' ?>" required>
                <input type="hidden" name="appointment_time" id="appointment_time" required>
                <button type="submit" name="book_appointment" class="book-btn" id="bookBtn" disabled>Book an appointment</button>
            </form>
        </div>

        <!-- Rating Popup -->
        <div id="ratingPopup" class="rating-popup">
            <div class="rating-content">
                <span class="close-popup">&times;</span>
                <h3>Rate this Doctor</h3>
                <form method="POST" id="ratingForm">
                    <div class="stars">
                        <?php for($i=1;$i<=5;$i++): ?>
                            <i class="fas fa-star star <?= $i <= $userRating['rating']?'selected':'' ?>" data-value="<?= $i ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="rating" id="ratingValue" value="<?= $userRating['rating']; ?>">
                    <button type="submit" class="btn">Submit Rating</button>
                </form>
            </div>
        </div>

        </div>
        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script src="js/user.js"></script>

        <script>
            const addRatingBtn = document.getElementById('addRatingBtn');
            const ratingPopup = document.getElementById('ratingPopup');
            const closePopup = document.querySelector('.close-popup');
            const stars = document.querySelectorAll('.star');
            const ratingValue = document.getElementById('ratingValue');
            const ratingForm = document.getElementById('ratingForm');

            // Rating popup logic
            addRatingBtn.addEventListener('click',()=>ratingPopup.style.display='flex');
            closePopup.addEventListener('click',()=>ratingPopup.style.display='none');
            window.addEventListener('click', e=>{if(e.target==ratingPopup)ratingPopup.style.display='none';});
            stars.forEach(star=>{
                star.addEventListener('mouseover', ()=>highlightStars(star.dataset.value));
                star.addEventListener('click', ()=>{ratingValue.value=star.dataset.value; highlightStars(star.dataset.value,true);});
            });
            function highlightStars(count,permanent=false){
                stars.forEach(star=>{
                    if(star.dataset.value<=count) star.classList.add('selected');
                    else if(!permanent) star.classList.remove('selected');
                });
            }
            ratingForm.addEventListener('submit', function(e){
                e.preventDefault();
                if(!ratingValue.value){
                    swal("Error","Please select a rating!","error");
                    return;
                }
                const formData = new FormData(ratingForm);
                formData.append('submit_rating', '1'); 
                fetch(window.location.href, {method:'POST',body:formData})
                .then(res=>res.text())
                .then(data=>{
                    swal("Success!","Rating submitted successfully!","success").then(()=>{
                        ratingPopup.style.display='none';
                        window.location.reload();
                    });
                }).catch(err=>{
                    swal("Error","Something went wrong. Try again!","error");
                });
            });

            // Booking slot logic
            let selectedDay = "<?= $days[0]['full_date'] ?? '' ?>";
            let selectedTime = "";

            function updateTimeSlots(date) {
                selectedDay = date;
                selectedTime = "";
                document.getElementById('appointment_date').value = date;
                document.getElementById('appointment_time').value = '';
                document.getElementById('bookBtn').disabled = true;

                const slots = document.querySelectorAll('.time-slot');
                slots.forEach(slot => {
                    slot.classList.remove('selected', 'booked');
                    const time = slot.dataset.time;
                    fetch(`get_time_slots.php?doctor_id=<?= $doctor_id; ?>&date=${date}`)
                        .then(res => res.json())
                        .then(data => {
                            const bookedSlot = data.slots.find(s => s.time === time);
                            if (bookedSlot && bookedSlot.booked) {
                                slot.classList.add('booked');
                                slot.onclick = null;
                            } else {
                                slot.onclick = () => selectTimeSlot(slot);
                            }
                        }).catch(err => console.error(err));
                });
            }

            function selectDay(element, date) {
                document.querySelectorAll('.day-option').forEach(d => d.classList.remove('selected'));
                element.classList.add('selected');
                updateTimeSlots(date);
            }

            function selectTimeSlot(element) {
                if (element.classList.contains('booked')) return;
                document.querySelectorAll('.time-slot').forEach(t => t.classList.remove('selected'));
                element.classList.add('selected');
                selectedTime = element.dataset.time;
                document.getElementById('appointment_time').value = selectedTime;
                document.getElementById('bookBtn').disabled = false;
            }

            document.querySelectorAll('.day-option').forEach(dayEl=>{
                dayEl.addEventListener('click', ()=>selectDay(dayEl, dayEl.dataset.date));
            });

            document.addEventListener('DOMContentLoaded', () => {
                updateTimeSlots(selectedDay);
            });
        </script>

        <?php include('components/alert.php'); ?>

        <?php include('components/footer.php'); ?>
    </body>
</html>
