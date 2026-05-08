<?php
require_once '../config/config.php';
require_once '../config/db.php';
session_start();

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_GET['user_id'] ?? $_SESSION['user_id'];

try {
    // Get latest location from location_history
    $stmt = $pdo->prepare("
        SELECT lh.latitude, lh.longitude, lh.recorded_at 
        FROM location_history lh 
        JOIN location_sessions ls ON lh.session_id = ls.id 
        WHERE ls.user_id = ? 
        ORDER BY lh.recorded_at DESC 
        LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $location = $stmt->fetch();
    
    echo json_encode($location ?: ['lat' => null, 'lng' => null]);
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>