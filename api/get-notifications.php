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

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as unread FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$user_id]);
    $unread = $stmt->fetch();
    
    echo json_encode(['success' => true, 'unread_count' => $unread['unread']]);
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>