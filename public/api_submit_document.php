<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Generate unique Request ID: DOC-[YEAR]-[RAND]
        $year = date('Y');
        $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $request_id = "DOC-$year-$random";

        // Get Form Data
        $requester_name = $_POST['requester_name'] ?? 'Anonymous';
        $contact_number = $_POST['contact_number'] ?? 'N/A';
        $document_type = $_POST['document_type'] ?? '';
        $purpose = $_POST['purpose'] ?? '';

        // Prepare SQL
        $stmt = $pdo->prepare("INSERT INTO document_requests (request_id, requester_name, contact_number, document_type, purpose) 
                               VALUES (?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([$request_id, $requester_name, $contact_number, $document_type, $purpose]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Document request submitted successfully!',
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
