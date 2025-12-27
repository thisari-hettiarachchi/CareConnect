<?php
    include 'components/connect.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $patient_id = null;
    if (isset($_SESSION['email'])) {
        $email = $_SESSION['email'];

        $query = $conn->prepare("SELECT patient_id FROM patients WHERE email = ?");
        $query->execute([$email]);
        if ($query->rowCount() > 0) {
            $fetch_patient = $query->fetch(PDO::FETCH_ASSOC);
            $patient_id = $fetch_patient['patient_id'];
        }
    }

    if (!isset($_GET['doctor_id'])) {
        echo $error_msg[] = "Doctor not selected!";
        exit;
    }
    $doctor_id = intval($_GET['doctor_id']);

    $docQuery = $conn->prepare("
        SELECT d.*, s.name AS specialty_name 
        FROM doctors d
        LEFT JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE d.doctor_id = ?
    ");
    $docQuery->execute([$doctor_id]);
    $doctor = $docQuery->fetch(PDO::FETCH_ASSOC);

    if (!$doctor) {
        echo $error_msg[] = "Doctor not found!";
        exit;
    }

    $available_days = !empty($doctor['availability']) ? explode(',', $doctor['availability']) : [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
        if (!$patient_id) {
            $error_msg[] = "Please login first to book an appointment.";
        } else {
            $appointment_date = $_POST['appointment_date'] ?? '';
            $appointment_time = $_POST['appointment_time'] ?? '';

            if (!empty($appointment_date) && !empty($appointment_time)) {
                $check = $conn->prepare("SELECT * FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=?");
                $check->execute([$doctor_id, $appointment_date, $appointment_time]);

                if ($check->rowCount() > 0) {
                    $error_msg[] = "This slot is already booked. Please choose another.";
                } else {
                    $insert = $conn->prepare("INSERT INTO appointments 
                        (patient_id, doctor_id, appointment_date, appointment_time, status)
                        VALUES (?, ?, ?, ?, 'Pending')");
                    $insert->execute([$patient_id, $doctor_id, $appointment_date, $appointment_time]);

                    $success_msg[] = "Appointment booked successfully!";
                }
            } else {
                $error_msg[] = "Please select a date and time.";
            }
        }
    }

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

    $time_slots = [];
    for ($h = 9; $h <= 21; $h++) {
        if ($h == 23) {
            $time_slots[] = "11:00 pm";
        } else {
            $time = date("g:00", strtotime("$h:00"));
            $period = $h < 12 ? 'am' : 'pm';
            $time_slots[] = $time . ' ' . $period;
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>CareConnect - Book Appointment</title>

        <link rel="stylesheet" type="text/css" href="css/user.css">
        <link rel="stylesheet" type="text/css" href="css/appointment.css">

        <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

        <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
    </head>

    <body>

        <?php include('components/user_header.php'); ?>

        <section class="appointment">
            <div class="container">
                <div class="doctor-card">
                    <div class="doctor-image-wrapper">
                        <?php
                            $doctor_image = !empty($doctor['image']) && file_exists('uploaded_files/' . $doctor['image']) 
                                ? 'uploaded_files/' . $doctor['image'] 
                                : 'assets/default_doc.jpg';
                            ?>
                            <img src="<?= $doctor_image; ?>" 
                                alt="Dr. <?= htmlspecialchars($doctor['name']); ?>" 
                                class="doctor-image"><div class="doctor-initials" style="display:none;">
                            <?= strtoupper(substr($doctor['name'], 0, 2)); ?>
                        </div>
                    </div>
                    <div class="doctor-info">
                        <h2 class="doctor-name">
                            Dr. <?= htmlspecialchars($doctor['name']); ?>
                            <i class='bx bxs-badge-check verified-badge'></i>
                        </h2>
                        <div class="doctor-credentials">
                            <span><?= htmlspecialchars($doctor['specialty_name'] ?? 'Not set'); ?></span>
                        </div>

                        
                        <div class="doctor-about">
                            <strong class="about-label">About <i class='bx bx-info-circle'></i></strong>
                            <p class="about-text">
                                <?= !empty($doctor['about']) ? htmlspecialchars($doctor['about']) : "No information available."; ?>
                            </p>
                        </div>


                        <div class="appointment-fee">
                            <strong>Appointment Fee:</strong> 
                            <span class="fee-amount">Rs.<?= number_format($doctor['fee'] ?? 50, 0); ?></span>
                        </div>
                    </div>
                </div>

                <div class="booking-section">
                    <div class="booking-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 class="booking-title">Booking slots</h3>
                        <div class="btn-group">
                            <a href="my_appointments.php" class="btn"><i class='bx bxs-calendar'></i> My Appointments</a>
                        </div>
                    </div>
                    
                    <form method="POST" id="bookingForm">
                        <div class="day-selector">
                            <?php foreach($days as $index => $day): ?>
                                <div class="day-option <?= $index === 0 ? 'selected' : '' ?>" 
                                     onclick="selectDay(this, '<?= $day['full_date']; ?>')"
                                     data-date="<?= $day['full_date']; ?>">
                                    <div class="day-name"><?= $day['day']; ?></div>
                                    <div class="day-date"><?= $day['date']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="time-slots">
                            <?php foreach($time_slots as $slot): ?>
                                <?php
                                $selectedDate = $_POST['appointment_date'] ?? $days[0]['full_date'];
                                $check = $conn->prepare("SELECT * FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=?");
                                $check->execute([$doctor_id, $selectedDate, $slot]);
                                $booked = $check->rowCount() > 0;
                                ?>
                                <div class="time-slot <?= $booked ? 'booked' : '' ?>" 
                                    onclick="<?= $booked ? '' : "selectTime(this, '$slot')" ?>"
                                    data-time="<?= $slot; ?>">
                                    <?= $slot; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <input type="hidden" name="appointment_date" id="appointment_date" value="<?= $days[0]['full_date'] ?? '' ?>" required>
                        <input type="hidden" name="appointment_time" id="appointment_time" required>

                        <button type="submit" name="book_appointment" class="book-btn" id="bookBtn" disabled>
                            Book an appointment
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <script>
            function selectDay(element, date) {
                document.querySelectorAll('.day-option').forEach(day => {
                    day.classList.remove('selected');
                });
                
                element.classList.add('selected');
                
                document.getElementById('appointment_date').value = date;
                
                document.getElementById('appointment_time').value = '';
                document.getElementById('bookBtn').disabled = true;
                document.querySelectorAll('.time-slot').forEach(slot => {
                    slot.classList.remove('selected');
                });
                
                const doctorId = new URLSearchParams(window.location.search).get('doctor_id');
                fetch('get_time_slots.php?doctor_id=' + doctorId + '&date=' + date)
                    .then(response => response.json())
                    .then(data => {
                        const timeSlotContainer = document.querySelector('.time-slots');
                        timeSlotContainer.innerHTML = '';
                        
                        data.slots.forEach(slot => {
                            const slotDiv = document.createElement('div');
                            slotDiv.className = 'time-slot' + (slot.booked ? ' booked' : '');
                            slotDiv.setAttribute('data-time', slot.time);
                            
                            if (!slot.booked) {
                                slotDiv.onclick = function() { selectTime(this, slot.time); };
                            }
                            
                            slotDiv.textContent = slot.time;
                            timeSlotContainer.appendChild(slotDiv);
                        });
                    });
            }
            
            function selectTime(element, time) {
                if (element.classList.contains('booked')) {
                    return;
                }
                
                document.querySelectorAll('.time-slot').forEach(slot => {
                    slot.classList.remove('selected');
                });
                
                element.classList.add('selected');
                
                document.getElementById('appointment_time').value = time;
                
                document.getElementById('bookBtn').disabled = false;
            }
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>

        <?php include('components/footer.php'); ?>

        <script src="js/count.js"></script>
        <script src="js/user.js"></script>
    </body>
</html>