<?php
require_once '../config/config.php';
require_once '../config/db.php';
session_start();

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

try {
    $stmt = $pdo->prepare("
        INSERT INTO incident_reports (user_id, incident_type, description, latitude, longitude, location_address, incident_date) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $user_id,
        $data['type'],
        $data['description'],
        $data['lat'] ?? null,
        $data['lng'] ?? null,
        $data['address'] ?? null
    ]);
    
    echo json_encode(['success' => true, 'message' => 'Incident reported successfully']);
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>