<?php
// get_services.php - Get all services
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(['message' => 'Database connection failed']);
    exit();
}

try {
    $stmt = $db->prepare("SELECT * FROM services ORDER BY service_id");
    $stmt->execute();
    $services = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $services
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
?>