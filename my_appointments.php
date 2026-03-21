<?php
include 'components/connect.php';

// Start session only if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];

// Fetch patient info
$patient_stmt = $conn->prepare("SELECT patient_id, name FROM patients WHERE email = ? LIMIT 1");
$patient_stmt->bind_param("s", $email);
$patient_stmt->execute();
$patient_result = $patient_stmt->get_result();
$patient = $patient_result->fetch_assoc();
$patient_stmt->close();

if (!$patient) {
    $_SESSION['message'] = "Patient profile not found.";
    $_SESSION['msg_type'] = "error";
    header('Location: profile.php');
    exit;
}

$patient_id = $patient['patient_id'];
$patient_name = $patient['name'];

// Handle delete appointment
if (isset($_POST['delete_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    $deleteStmt = $conn->prepare("DELETE FROM appointments WHERE appointment_id = ? AND patient_id = ?");
    $deleteStmt->bind_param("ii", $appointment_id, $patient_id);
    $deleteResult = $deleteStmt->execute();
    $deleteStmt->close();

    if ($deleteResult) {
        $_SESSION['message'] = 'Appointment deleted successfully!';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete appointment!';
        $_SESSION['msg_type'] = 'error';
    }

    header("Location: my_appointments.php");
    exit;
}

// Handle edit appointment
if (isset($_POST['update_appointment'])) {
    $appointment_id = $_POST['appointment_id'];
    $new_time = $_POST['appointment_time'];

    // Get current appointment details
    $currentStmt = $conn->prepare("SELECT appointment_date, doctor_id FROM appointments WHERE appointment_id = ? AND patient_id = ?");
    $currentStmt->bind_param("ii", $appointment_id, $patient_id);
    $currentStmt->execute();
    $currentResult = $currentStmt->get_result();
    $currentAppointment = $currentResult->fetch_assoc();
    $currentStmt->close();

    $appointment_date = $currentAppointment['appointment_date'];
    $doctor_id = $currentAppointment['doctor_id'];

    // Check if the new time is available
    $timeCheckStmt = $conn->prepare("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND appointment_id != ?");
    $timeCheckStmt->bind_param("issi", $doctor_id, $appointment_date, $new_time, $appointment_id);
    $timeCheckStmt->execute();
    $timeResult = $timeCheckStmt->get_result()->fetch_assoc();
    $timeCheckStmt->close();

    if ($timeResult['count'] > 0) {
        $_SESSION['message'] = 'This time slot is already booked. Please select another time.';
        $_SESSION['msg_type'] = 'error';
    } else {
        $updateStmt = $conn->prepare("UPDATE appointments SET appointment_time = ? WHERE appointment_id = ? AND patient_id = ?");
        $updateStmt->bind_param("sii", $new_time, $appointment_id, $patient_id);
        $updateResult = $updateStmt->execute();
        $updateStmt->close();

        if ($updateResult) {
            $_SESSION['message'] = 'Appointment updated successfully!';
            $_SESSION['msg_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to update appointment!';
            $_SESSION['msg_type'] = 'error';
        }
    }

    header("Location: my_appointments.php");
    exit;
}

// Fetch appointments
$stmt = $conn->prepare("
    SELECT a.appointment_id, a.appointment_date, a.appointment_time, a.doctor_id, d.name AS doctor_name, d.availability, s.name AS specialty_name
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.doctor_id
    JOIN specialties s ON d.specialty_id = s.specialty_id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CareConnect - My Appointment</title>

    <link rel="stylesheet" type="text/css" href="css/user.css">
    <link rel="shortcut icon" href="assets/Fav.png" type="image/svg+xml">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link href="https://unpkg.com/boxicons@2.1/css/boxicons.min.css" rel="stylesheet">
</head>
<body>

<?php include('components/user_header.php'); ?>

<section class="myappointment-section">
    <h1 class="heading">My Appointments</h1>

    <?php if(count($appointments) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Doctor</th>
                <th>Specialty</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($appointments as $app): ?>
            <tr>
                <td><?= htmlspecialchars($app['appointment_date']) ?></td>
                <td><?= htmlspecialchars($app['appointment_time']) ?></td>
                <td><?= htmlspecialchars($app['doctor_name']) ?></td>
                <td><?= htmlspecialchars($app['specialty_name']) ?></td>
                <td class="actions-cell">
                    <button class="receipt-btn" onclick="viewReceipt('<?= htmlspecialchars($app['appointment_id']) ?>', '<?= htmlspecialchars($app['doctor_name']) ?>', '<?= htmlspecialchars($app['specialty_name']) ?>', '<?= htmlspecialchars($app['appointment_date']) ?>', '<?= htmlspecialchars($app['appointment_time']) ?>')">
                        <i class='bx bx-receipt'></i> Receipt
                    </button>
                    <button class="edit-btn" onclick="openEditModal('<?= htmlspecialchars($app['appointment_id']) ?>', '<?= htmlspecialchars($app['appointment_date']) ?>', '<?= htmlspecialchars($app['appointment_time']) ?>', '<?= htmlspecialchars($app['doctor_id']) ?>')">
                        <i class='bx bx-edit'></i> Edit
                    </button>
                    <button class="delete-btn" onclick="deleteAppointment('<?= htmlspecialchars($app['appointment_id']) ?>')">
                        <i class='bx bx-trash'></i> Delete
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>You have no appointments booked.</p>
    <?php endif; ?>

    <!-- Receipt Modal -->
            <div id="receiptModal" class="modal">
                <div class="modal-content" id="receiptContent">
                    <span class="close" onclick="closeModal()">&times;</span>
                    <h2><i class='bx bx-receipt'></i> Appointment Receipt</h2>
                    <div id="receiptDetails"></div>
                    <button class="download-btn" onclick="downloadPDF()"><i class='bx bx-download'></i> Download PDF</button>
                </div>
            </div>

            <!-- Edit Modal -->
            <div id="editModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeEditModal()">&times;</span>
                    <h2><i class='bx bx-edit'></i> Edit Appointment</h2>

                    <div id="currentAppointmentInfo" style="padding: 1rem 1.5rem; background: var(--accent-lighter); border-radius: 10px; margin: 1rem 1.5rem 0;">
                        <p style="margin:0;padding:0.5rem 0;"><strong style="color: var(--main-color);">Current Appointment:</strong></p>
                        <p style="margin:0;padding:0.5rem 0;"><i class='bx bx-calendar'></i> <strong>Date:</strong> <span id="currentDate"></span></p>
                        <p style="margin:0;padding:0.5rem 0;"><i class='bx bx-time'></i> <strong>Time:</strong> <span id="currentTime"></span></p>
                    </div>

                    <form id="editForm" method="POST">
                        <input type="hidden" id="editAppointmentId" name="appointment_id">
                        <input type="hidden" id="doctorIdField" name="doctor_id">
                        
                        <div class="form-group">
                            <label for="editAppointmentDate">Date:</label>
                            <input type="text" id="editAppointmentDate" name="appointment_date" readonly>
                        </div>

                        <div class="form-group">
                            <label for="editAppointmentTime">New Time:</label>
                            <select id="editAppointmentTime" name="appointment_time">
                                <option value="">-- Select Time Slot --</option>
                            </select>
                            <small id="timeHint" style="color:#666;margin-top:0.3rem;display:block;">Loading available time slots...</small>
                        </div>

                        <button type="submit" name="update_appointment" class="submit-btn"><i class='bx bx-check'></i> Update Appointment</button>
                    </form>
                </div>
            </div>
</section>

    
        <script>
        let currentReceipt = {};

        function viewReceipt(appointmentId, doctorName, specialty, date, time) {
            currentReceipt = { appointmentId, doctorName, specialty, date, time };
            const detailsDiv = document.getElementById('receiptDetails');
            detailsDiv.innerHTML = `
                <p><strong>Patient Name:</strong> <?= addslashes($patient_name) ?></p>
                <p><strong>Appointment ID:</strong> ${appointmentId}</p>
                <p><strong>Doctor:</strong> ${doctorName}</p>
                <p><strong>Specialty:</strong> ${specialty}</p>
                <p><strong>Date:</strong> ${date}</p>
                <p><strong>Time:</strong> ${time}</p>
                <p><strong>Note:</strong> Please arrive 10 minutes before your appointment.</p>
            `;
            document.getElementById('receiptModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('receiptModal').style.display = 'none';
        }

        function openEditModal(appointmentId, date, time, doctorId) {
            document.getElementById('editAppointmentId').value = appointmentId;
            document.getElementById('doctorIdField').value = doctorId;
            document.getElementById('currentDate').textContent = date;
            document.getElementById('currentTime').textContent = time;
            document.getElementById('editAppointmentDate').value = date;

            fetchTimeSlots(doctorId, date);

            document.getElementById('editModal').style.display = 'block';
        }

        function fetchTimeSlots(doctorId, date) {
            const timeSelect = document.getElementById('editAppointmentTime');
            const timeHint = document.getElementById('timeHint');
            timeSelect.innerHTML = '<option value="">-- Select Time Slot --</option>';

            fetch(`get_time_slots.php?doctor_id=${doctorId}&date=${date}`)
                .then(res => res.json())
                .then(data => {
                    if (data.slots && data.slots.length > 0) {
                        const available = data.slots.filter(slot => !slot.booked);
                        if (available.length > 0) {
                            available.forEach(slot => {
                                const opt = document.createElement('option');
                                opt.value = slot.time;
                                opt.textContent = slot.time;
                                timeSelect.appendChild(opt);
                            });
                            timeHint.textContent = `${available.length} time slot(s) available`;
                        } else {
                            timeHint.textContent = 'No available time slots for this date';
                        }
                    } else {
                        timeHint.textContent = 'No time slots available';
                    }
                })
                .catch(err => {
                    console.error(err);
                    timeHint.textContent = 'Error loading time slots';
                });
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function deleteAppointment(appointmentId) {
            if(confirm('Are you sure you want to delete this appointment?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="appointment_id" value="${appointmentId}">
                    <input type="hidden" name="delete_appointment" value="1">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        window.onclick = function(e) {
            const receiptModal = document.getElementById('receiptModal');
            const editModal = document.getElementById('editModal');
            if (e.target === receiptModal) receiptModal.style.display = "none";
            if (e.target === editModal) editModal.style.display = "none";
        }

        function downloadPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            const pageWidth = doc.internal.pageSize.getWidth();
            const pageHeight = doc.internal.pageSize.getHeight();
            const margin = 20;
            let y = margin; 

            const logoUrl = 'assets/Logo.png';
            const img = new Image();

            img.onload = function() {
                // Background logo with opacity
                doc.setGState(new doc.GState({ opacity: 0.1 }));
                const logoWidth = 100;
                const logoHeight = 100;
                doc.addImage(img, 'PNG', pageWidth / 2 - logoWidth / 2, pageHeight / 2 - logoHeight / 2, logoWidth, logoHeight);
                doc.setGState(new doc.GState({ opacity: 1 }));

                // Header logo
                const headerLogoWidth = 40;
                const headerLogoHeight = 20;
                doc.addImage(img, 'PNG', margin, margin, headerLogoWidth, headerLogoHeight);

                // Header text
                doc.setTextColor(52, 152, 219);
                doc.setFontSize(20);
                doc.setFont(undefined, 'bold');
                doc.text("CareConnect", margin + 65, margin + 10);

                doc.setTextColor(100, 100, 100);
                doc.setFontSize(10);
                doc.setFont(undefined, 'normal');
                doc.text("Professional Healthcare Services", margin + 65, margin + 18);

                // Line
                doc.setDrawColor(52, 152, 219);
                doc.setLineWidth(1);
                doc.line(margin, margin + 25, pageWidth - margin, margin + 25);

                // Title
                doc.setTextColor(52, 152, 219);
                doc.setFontSize(16);
                doc.setFont(undefined, 'bold');
                doc.text("APPOINTMENT RECEIPT", pageWidth / 2, margin + 40, null, null, 'center');

                // Appointment details
                const details = [
                    { label: "Patient Name:", value: "<?= addslashes($patient_name) ?>" },
                    { label: "Appointment ID:", value: currentReceipt.appointmentId },
                    { label: "Doctor:", value: currentReceipt.doctorName },
                    { label: "Specialty:", value: currentReceipt.specialty },
                    { label: "Date:", value: currentReceipt.date },
                    { label: "Time:", value: currentReceipt.time }
                ];

                y = margin + 55;
                doc.setFontSize(11);

                details.forEach(d => {
                    doc.setTextColor(52, 152, 219);
                    doc.setFont(undefined, 'bold');
                    doc.text(d.label, margin, y);
                    doc.setTextColor(0, 0, 0);
                    doc.setFont(undefined, 'normal');
                    doc.text(d.value, margin + 60, y);
                    y += 10;
                });

                // Note box
                y += 10;
                doc.setFillColor(240, 248, 255);
                doc.rect(margin, y, pageWidth - 2 * margin, 15, 'F');
                doc.setTextColor(52, 152, 219);
                doc.setFont(undefined, 'italic');
                doc.text("Please arrive 10 minutes before your appointment.", margin + 5, y + 10);

                // Footer
                y = pageHeight - 30;
                doc.setDrawColor(52, 152, 219);
                doc.line(margin, y, pageWidth - margin, y);
                doc.setTextColor(100, 100, 100);
                doc.setFontSize(9);
                doc.text("Thank you for choosing CareConnect!", pageWidth / 2, y + 8, null, null, 'center');
                doc.text(`Generated on ${new Date().toLocaleString()}`, pageWidth / 2, y + 14, null, null, 'center');

                // Save PDF
                doc.save(`Appointment_${currentReceipt.appointmentId}.pdf`);
            };

            img.onerror = function() {
                alert('Logo image not found. Please check assets/Logo.png');
            };

            img.src = logoUrl;
        }
        </script>

    
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<?php include('components/alert.php'); ?>
<?php include('components/footer.php'); ?>
<script src="js/user.js"></script>

</body>
</html>