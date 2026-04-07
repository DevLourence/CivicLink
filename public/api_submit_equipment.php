<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Generate unique Request ID: EQP-[YEAR]-[RAND]
        $year = date('Y');
        $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $request_id = "EQP-$year-$random";

        // Get Form Data
        $requester_name = $_POST['requester_name'] ?? 'Anonymous';
        $contact_number = $_POST['contact_number'] ?? 'N/A';
        $equipment_type = $_POST['equipment_type'] ?? '';
        $quantity = $_POST['quantity'] ?? 1;
        $borrow_date = $_POST['borrow_date'] ?? '';
        $borrow_time = $_POST['borrow_time'] ?? '';
        $return_date = $_POST['return_date'] ?? '';
        $return_time = $_POST['return_time'] ?? '';
        $purpose = $_POST['purpose'] ?? '';

        // Prepare SQL
        $stmt = $pdo->prepare("INSERT INTO equipment_requests (request_id, requester_name, contact_number, equipment_type, quantity, borrow_date, borrow_time, return_date, return_time, purpose) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([$request_id, $requester_name, $contact_number, $equipment_type, $quantity, $borrow_date, $borrow_time, $return_date, $return_time, $purpose]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Equipment request submitted successfully!',
                'request_id' => $request_id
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
