<?php
    include 'components/connect.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit;
    }

    $email = $_SESSION['email'];

    $query = $conn->prepare("SELECT patient_id, name FROM patients WHERE email = ?");
    $query->execute([$email]);
    $patient = $query->fetch(PDO::FETCH_ASSOC);
    $patient_id = $patient['patient_id'];
    $patient_name = $patient['name'];

    $stmt = $conn->prepare("
        SELECT a.appointment_id, a.appointment_date, a.appointment_time, a.doctor_id, d.name AS doctor_name, s.name AS specialty_name
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $stmt->execute([$patient_id]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                        <th>Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($appointments as $app): ?>
                    <tr>
                        <td><?= htmlspecialchars($app['appointment_date']) ?></td>
                        <td><?= htmlspecialchars($app['appointment_time']) ?></td>
                        <td><?= htmlspecialchars($app['doctor_name']) ?></td>
                        <td><?= htmlspecialchars($app['specialty_name']) ?></td>
                        <td>
                            <button 
                                onclick="viewReceipt('<?= htmlspecialchars($app['appointment_id']) ?>', '<?= htmlspecialchars($app['doctor_name']) ?>', '<?= htmlspecialchars($app['specialty_name']) ?>', '<?= htmlspecialchars($app['appointment_date']) ?>', '<?= htmlspecialchars($app['appointment_time']) ?>')">
                                View Receipt
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>You have no appointments booked.</p>
            <?php endif; ?>

            <div id="receiptModal" class="modal">
                <div class="modal-content" id="receiptContent">
                    <span class="close" onclick="closeModal()">&times;</span>
                    <h2><i class='bx bx-receipt'></i> Appointment Receipt</h2>
                    <div id="receiptDetails"></div>
                    <button class="download-btn" onclick="downloadPDF()"><i class='bx bx-download'></i> Download PDF</button>
                </div>
            </div>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

            <script>
                let currentReceipt = {};

                function viewReceipt(appointmentId, doctorName, specialty, date, time) {
                    currentReceipt = { appointmentId, doctorName, specialty, date, time };

                    const detailsDiv = document.getElementById('receiptDetails');
                    detailsDiv.innerHTML = `
                        <p><strong><i class='bx bx-user'></i> Patient Name:</strong> <?= addslashes($patient_name) ?></p>
                        <p><strong><i class='bx bx-hash'></i> Appointment ID:</strong> ${appointmentId}</p>
                        <p><strong><i class='bx bx-user-voice'></i> Doctor:</strong> ${doctorName}</p>
                        <p><strong><i class='bx bx-briefcase'></i> Specialty:</strong> ${specialty}</p>
                        <p><strong><i class='bx bx-calendar'></i> Date:</strong> ${date}</p>
                        <p><strong><i class='bx bx-time'></i> Time:</strong> ${time}</p>
                        <p><strong><i class='bx bx-info-circle'></i> Note:</strong> Please arrive 10 minutes before your appointment.</p>
                    `;

                    document.getElementById('receiptModal').style.display = 'block';
                }

                function closeModal() {
                    document.getElementById('receiptModal').style.display = 'none';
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
                        doc.setGState(new doc.GState({ opacity: 0.1 }));
                        const logoWidth = 100;
                        const logoHeight = 100;
                        doc.addImage(img, 'PNG', pageWidth / 2 - logoWidth / 2, pageHeight / 2 - logoHeight / 2, logoWidth, logoHeight);
                        doc.setGState(new doc.GState({ opacity: 1 }));

                        const headerLogoWidth = 40;
                        const headerLogoHeight = 20;
                        doc.addImage(img, 'PNG', margin, margin, headerLogoWidth, headerLogoHeight);

                        doc.setTextColor(52, 152, 219);
                        doc.setFontSize(20);
                        doc.setFont(undefined, 'bold');
                        doc.text("CareConnect", margin + 65, margin + 10);

                        doc.setTextColor(100, 100, 100);
                        doc.setFontSize(10);
                        doc.setFont(undefined, 'normal');
                        doc.text("Professional Healthcare Services", margin + 65, margin + 18);

                        doc.setDrawColor(52, 152, 219);
                        doc.setLineWidth(1);
                        doc.line(margin, margin + 25, pageWidth - margin, margin + 25);

                        doc.setTextColor(52, 152, 219);
                        doc.setFontSize(16);
                        doc.setFont(undefined, 'bold');
                        doc.text("APPOINTMENT RECEIPT", pageWidth / 2, margin + 40, null, null, 'center');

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

                        y += 10;
                        doc.setFillColor(240, 248, 255);
                        doc.rect(margin, y, pageWidth - 2 * margin, 15, 'F');
                        doc.setTextColor(52, 152, 219);
                        doc.setFont(undefined, 'italic');
                        doc.text("Please arrive 10 minutes before your appointment.", margin + 5, y + 10);

                        y = pageHeight - 30;
                        doc.setDrawColor(52, 152, 219);
                        doc.line(margin, y, pageWidth - margin, y);
                        doc.setTextColor(100, 100, 100);
                        doc.setFontSize(9);
                        doc.text("Thank you for choosing CareConnect!", pageWidth / 2, y + 8, null, null, 'center');
                        doc.text(`Generated on ${new Date().toLocaleString()}`, pageWidth / 2, y + 14, null, null, 'center');

                        doc.save(`Appointment_${currentReceipt.appointmentId}.pdf`);
                    };

                    img.onerror = function() {
                        alert('Logo image not found. Please check assets/Logo.png');
                    };

                    img.src = logoUrl;
                }

                window.onclick = function(e) {
                    const modal = document.getElementById('receiptModal');
                    if (e.target === modal) modal.style.display = "none";
                }
            </script>

        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

        <?php include('components/alert.php'); ?>

        <?php include('components/footer.php'); ?>

        <script src="js/user.js"></script>
    </body>
</html>