<?php
    include 'components/connect.php';

    if (!isset($_GET['doctor_id']) || !isset($_GET['date'])) {
        echo json_encode(['slots' => [], 'alternative_slots' => []]);
        exit;
    }

    $doctor_id = intval($_GET['doctor_id']);
    $selected_date = $_GET['date'];

    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected_date)) {
        echo json_encode(['slots' => [], 'alternative_slots' => []]);
        exit;
    }

    // Generate time slots
    $time_slots = [];
    for ($h = 9; $h <= 21; $h++) {
        $time = date("g:00", strtotime("$h:00"));
        $period = $h < 12 ? 'am' : 'pm';
        $time_slots[] = $time . ' ' . $period;
    }

    // Check booked slots and gather alternatives
    $slots_data = [];
    $alternative_slots = [];

    foreach ($time_slots as $slot) {
        $check = $conn->prepare("SELECT * FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=?");
        $check->execute([$doctor_id, $selected_date, $slot]);
        $booked = $check->rowCount() > 0;

        $slots_data[] = [
            'time' => $slot,
            'booked' => $booked
        ];

        if (!$booked) {
            $alternative_slots[] = $slot;
        }
    }

    echo json_encode([
        'slots' => $slots_data,
        'alternative_slots' => $alternative_slots
    ]);
?>
