<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$ticket_id = $_GET['id'] ?? '';

if (empty($ticket_id)) {
    echo json_encode(['success' => false, 'message' => 'Ticket ID is required']);
    exit;
}

try {
    // Check Complaints
    $stmt = $pdo->prepare("SELECT ticket_id, status, description, created_at, 'Grievance' as type FROM complaints WHERE ticket_id = ?");
    $stmt->execute([$ticket_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        // Check Equipment
        $stmt = $pdo->prepare("SELECT request_id as ticket_id, status, purpose as description, created_at, 'Equipment Request' as type FROM equipment_requests WHERE request_id = ?");
        $stmt->execute([$ticket_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$result) {
        // Check Documents
        $stmt = $pdo->prepare("SELECT request_id as ticket_id, status, purpose as description, created_at, 'Document Request' as type FROM document_requests WHERE request_id = ?");
        $stmt->execute([$ticket_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$result) {
        // Check Appointments
        $stmt = $pdo->prepare("SELECT appointment_id as ticket_id, status, purpose as description, created_at, 'Appointment' as type FROM appointments WHERE appointment_id = ?");
        $stmt->execute([$ticket_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if ($result) {
        echo json_encode(['success' => true, 'data' => $result]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ticket/Request ID not found.']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
