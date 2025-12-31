<?php
// api/services.php - Endpoint untuk layanan
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

// Handle preflight OPTIONS request
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($method === 'GET') {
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
        echo json_encode(['message' => 'Terjadi kesalahan server']);
    }
} else {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed']);
}
?>