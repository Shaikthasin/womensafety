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
$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;

if($lat && $lng) {
    try {
        // Get or create active session
        $stmt = $pdo->prepare("SELECT id FROM location_sessions WHERE user_id = ? AND is_active = 1 ORDER BY started_at DESC LIMIT 1");
        $stmt->execute([$user_id]);
        $session = $stmt->fetch();
        
        if(!$session) {
            $token = bin2hex(random_bytes(32));
            $stmt = $pdo->prepare("INSERT INTO location_sessions (user_id, session_token, is_active) VALUES (?, ?, 1)");
            $stmt->execute([$user_id, $token]);
            $session_id = $pdo->lastInsertId();
        } else {
            $session_id = $session['id'];
        }
        
        // Save location
        $stmt = $pdo->prepare("INSERT INTO location_history (session_id, latitude, longitude) VALUES (?, ?, ?)");
        $stmt->execute([$session_id, $lat, $lng]);
        
        echo json_encode(['success' => true]);
    } catch(Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Invalid location data']);
}
?>