<?php
require_once '../config/config.php';
require_once '../config/db.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT sa.*, u.full_name, u.phone_number 
        FROM sos_alerts sa 
        JOIN users u ON sa.user_id = u.id 
        WHERE sa.alert_status = 'ACTIVE' 
        ORDER BY sa.created_at DESC 
        LIMIT 10
    ");
    $alerts = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'alerts' => $alerts]);
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>