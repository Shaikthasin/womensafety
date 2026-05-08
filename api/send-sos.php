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

try {
    // Save SOS alert
    $stmt = $pdo->prepare("INSERT INTO sos_alerts (user_id, latitude, longitude, alert_status) VALUES (?, ?, ?, 'ACTIVE')");
    $stmt->execute([$user_id, $lat, $lng]);
    $alert_id = $pdo->lastInsertId();
    
    // Get emergency contacts
    $stmt = $pdo->prepare("SELECT * FROM emergency_contacts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $contacts = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'alert_id' => $alert_id, 'contacts_notified' => count($contacts)]);
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>