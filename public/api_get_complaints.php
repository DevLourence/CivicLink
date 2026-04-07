<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

try {
    // Fetch last 3 complaints for the public matrix
    $stmt = $pdo->query("SELECT ticket_id, category, description, status, created_at FROM complaints ORDER BY created_at DESC LIMIT 3");
    $complaints = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'data' => $complaints]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
