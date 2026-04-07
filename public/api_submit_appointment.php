<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Generate unique Request ID: APT-[YEAR]-[RAND]
        $year = date('Y');
        $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $appointment_id = "APT-$year-$random";

        // Get Form Data
        $requester_name = $_POST['requester_name'] ?? 'Anonymous';
        $contact_number = $_POST['contact_number'] ?? 'N/A';
        $official_name = $_POST['official_name'] ?? 'Barangay Official';
        $appointment_date = $_POST['appointment_date'] ?? '';
        $appointment_time = $_POST['appointment_time'] ?? '';
        $purpose = $_POST['purpose'] ?? '';

        // Prepare SQL
        $stmt = $pdo->prepare("INSERT INTO appointments (appointment_id, requester_name, contact_number, official_name, appointment_date, appointment_time, purpose) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([$appointment_id, $requester_name, $contact_number, $official_name, $appointment_date, $appointment_time, $purpose]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Appointment request submitted successfully!',
                'request_id' => $appointment_id
            ]);
        } else {
            throw new Exception("Execution failed.");
        }

    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid Request Method']);
}
?>
