<?php
header('Content-Type: application/json');
require_once 'db_connect.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $type = $_POST['type'] ?? ''; // 'complaint', 'equipment', 'document', 'appointment'
    $status = $_POST['status'] ?? '';
    $notes = $_POST['notes'] ?? ''; // Optional: for internal admin notes if we add that column later

    if (empty($id) || empty($type) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit();
    }

    try {
        $table = '';
        $id_column = '';
        $id_val = ''; // To store the actual ID value to bind

        switch ($type) {
            case 'complaint':
                $table = 'complaints';
                $id_column = 'ticket_id';
                $id_val = $id;
                break;
            case 'equipment':
                $table = 'equipment_requests';
                $id_column = 'request_id';
                $id_val = $id;
                break;
            case 'document':
                $table = 'document_requests';
                $id_column = 'request_id';
                $id_val = $id;
                break;
            case 'appointment':
                $table = 'appointments';
                $id_column = 'appointment_id';
                $id_val = $id;
                break;
            default:
                throw new Exception("Invalid request type");
        }

        // Allowed statuses per type (Basic validation)
        // In a real app, we'd be more strict here based on the ENUMs
        
        $sql = "UPDATE $table SET status = ?, updated_at = NOW() WHERE $id_column = ?";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$status, $id_val]);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Update failed']);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid Request Method']);
}
?>
