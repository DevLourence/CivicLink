<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Generate unique Ticket ID: TKT-[YEAR]-[RAND]
        $year = date('Y');
        $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $ticket_id = "TKT-$year-$random";

        // Get Form Data
        $full_name = $_POST['full_name'] ?? 'Anonymous';
        $contact = $_POST['contact_number'] ?? 'N/A';
        $category = $_POST['category'] ?? '';
        $location_coords = $_POST['location_coords'] ?? '';
        $description = $_POST['description'] ?? '';

        // Prepare SQL
        $stmt = $pdo->prepare("INSERT INTO complaints (ticket_id, full_name, contact_number, category, location_coords, description) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        
        $result = $stmt->execute([$ticket_id, $full_name, $contact, $category, $location_coords, $description]);

        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Ticket submitted successfully!',
                'ticket_id' => $ticket_id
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
