<?php
header('Content-Type: application/json');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // 1. HARDCODED "NO-DATABASE" CREDENTIALS
    // These are checked FIRST before any database connection is attempted.
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['admin_id'] = 999;
        $_SESSION['admin_name'] = 'System Administrator';
        $_SESSION['user_type'] = 'admin';
        echo json_encode(['success' => true, 'message' => 'Admin portal authorized', 'type' => 'admin']);
        exit;
    }

    if ($username === 'civic' && $password === 'civic') {
        $_SESSION['citizen_id'] = 888;
        $_SESSION['citizen_name'] = 'Barangay Citizen';
        $_SESSION['user_type'] = 'citizen';
        echo json_encode(['success' => true, 'message' => 'Citizen portal authorized', 'type' => 'citizen']);
        exit;
    }

    // 2. DATABASE FALLBACK
    // If the hardcoded credentials don't match, we attempt a DB connection.
    try {
        // Suppress errors visually if the DB file fails, so we can return nice JSON
        @include_once 'db_connect.php'; 
        
        if (!isset($pdo)) {
            throw new Exception("Database not configured or offline");
        }

        // Try Admin Database
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && $password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['user_type'] = 'admin';
            echo json_encode(['success' => true, 'message' => 'Admin portal authorized', 'type' => 'admin']);
            exit;
        }

        // Try Citizen Database
        $stmt = $pdo->prepare("SELECT * FROM citizens WHERE username = ?");
        $stmt->execute([$username]);
        $citizen = $stmt->fetch();

        if ($citizen && $password === $citizen['password']) {
            $_SESSION['citizen_id'] = $citizen['id'];
            $_SESSION['citizen_name'] = $citizen['full_name'];
            $_SESSION['user_type'] = 'citizen';
            echo json_encode(['success' => true, 'message' => 'Citizen portal authorized', 'type' => 'citizen']);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Invalid portal credentials']);

    } catch (Exception $e) {
        // If DB fails out (e.g. not created yet), we gracefully fall here.
        echo json_encode(['success' => false, 'message' => 'Invalid credentials or database offline. Try admin/admin or civic/civic.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Access Denied']);
}
?>
